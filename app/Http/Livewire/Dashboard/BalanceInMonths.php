<?php

namespace App\Http\Livewire\Dashboard;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class BalanceInMonths extends Component
{
    public $balanceInMonthsSummary;
    public $isLoading = true;
    public $isForPrint = false;
    public $book;
    public $startDate;
    public $endDate;
    public $startingBalance;

    public function render()
    {
        if ($this->isForPrint) {
            $this->getBalanceInMonthsSummary();
        }

        return view('livewire.dashboard.balance_in_months');
    }

    public function getBalanceInMonthsSummary()
    {
        $this->balanceInMonthsSummary = $this->calculateBalanceInMonthsSummary();
        $this->startingBalance = $this->book->getBalance(Carbon::parse($this->startDate)->subDay()->format('Y-m-d'));
        $this->isLoading = false;
    }

    private function calculateBalanceInMonthsSummary()
    {
        $cacheKey = 'calculateBalanceInMonthsSummary_'.$this->startDate->format('Y-m-d').'_'.$this->endDate->format('Y-m-d');
        $duration = now()->addSeconds(10);

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $transactionSummaryInMonths = $this->getMonthlyTransactionSummary(
            $this->startDate->format('Y-m-d'),
            $this->endDate->format('Y-m-d'),
            $this->book->id
        );
        $monthNames = collect(get_months());
        $spansMultipleYears = $this->startDate->format('Y') != $this->endDate->format('Y');

        $summary = collect();
        $cursor = Carbon::parse($this->startDate)->startOfMonth();
        $lastMonth = Carbon::parse($this->endDate)->startOfMonth();

        while ($cursor->lte($lastMonth)) {
            $yearMonth = $cursor->format('Y-m');
            $monthName = $monthNames->get($cursor->format('m'));
            if ($spansMultipleYears) {
                $monthName .= ' '.$cursor->format('Y');
            }

            $monthStart = $cursor->copy()->startOfMonth();
            $monthEnd = $cursor->copy()->endOfMonth();
            $rangeStart = Carbon::parse($this->startDate);
            $rangeEnd = Carbon::parse($this->endDate);

            $row = [
                'month_name' => $monthName,
                'start_date' => ($monthStart->lt($rangeStart) ? $rangeStart : $monthStart)->format('Y-m-d'),
                'end_date' => ($monthEnd->gt($rangeEnd) ? $rangeEnd : $monthEnd)->format('Y-m-d'),
                'spending' => 0,
                'income' => 0,
                'balance' => 0,
            ];
            if (isset($transactionSummaryInMonths[$yearMonth])) {
                $row['spending'] = $transactionSummaryInMonths[$yearMonth]->spending;
                $row['income'] = $transactionSummaryInMonths[$yearMonth]->income;
                $row['balance'] = $transactionSummaryInMonths[$yearMonth]->balance;
            }

            $summary->put($yearMonth, $row);
            $cursor->addMonth();
        }

        Cache::put($cacheKey, $summary, $duration);

        return $summary;
    }

    private function getMonthlyTransactionSummary($startDate, $endDate, $bookId)
    {
        $rawQuery = 'MONTH(date) as month';
        $rawQuery .= ', YEAR(date) as year';
        $rawQuery .= ', count(`id`) as count';
        $rawQuery .= ', sum(if(in_out = 1, amount, 0)) AS income';
        $rawQuery .= ', sum(if(in_out = 0, amount, 0)) AS spending';

        $reportQuery = DB::table('transactions')->select(DB::raw($rawQuery))
            ->whereBetween('date', [$startDate, $endDate])
            ->where('book_id', $bookId);

        $reportsData = $reportQuery->orderBy('year', 'ASC')
            ->orderBy('month', 'ASC')
            ->groupBy(DB::raw('YEAR(date)'))
            ->groupBy(DB::raw('MONTH(date)'))
            ->get();

        $reports = [];
        foreach ($reportsData as $report) {
            $key = $report->year.'-'.str_pad($report->month, 2, '0', STR_PAD_LEFT);
            $reports[$key] = $report;
            $reports[$key]->balance = $report->income - $report->spending;
        }

        return collect($reports);
    }
}
