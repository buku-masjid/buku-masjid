<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Carbon\Carbon;
use Facades\App\Helpers\Setting;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    protected function resolveReportPeriodeCode(Request $request): string
    {
        $requestedPeriode = $request->get('report_periode_code');

        if (in_array($requestedPeriode, Book::getConstants('REPORT_PERIODE'), true)) {
            return $requestedPeriode;
        }

        return auth()->activeBook()->report_periode_code;
    }

    protected function resolveReportPaperFormat(Request $request): string
    {
        $requestedFormat = $request->get('paper_format');

        if (in_array($requestedFormat, ['A4', 'Legal'])) {
            return $requestedFormat;
        }

        return Setting::for(auth()->activeBook())->get('report_paper_format', config('pdf.format')) ?: 'A4';
    }

    protected function determineBudgetSummaryVisibility(Request $request, Book $book): bool
    {
        if (!$book->budget) {
            return false;
        }

        $reportPeriodeCode = $this->resolveReportPeriodeCode($request);

        if ($reportPeriodeCode == Book::REPORT_PERIODE_IN_MONTHS) {
            $startDate = $this->getStartDate($request)->format('Y-m-d');
            $endDate = $this->getEndDate($request)->format('Y-m-d');
            $expextedStartDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $expextedEndDate = Carbon::now()->endOfMonth()->format('Y-m-d');

            return $expextedStartDate == $startDate && $expextedEndDate == $endDate;
        }

        if ($reportPeriodeCode == Book::REPORT_PERIODE_IN_WEEKS) {
            $startDate = $this->getStartDate($request)->format('Y-m-d');
            $endDate = $this->getEndDate($request)->format('Y-m-d');
            $startDayInteger = constant('\Carbon\Carbon::'.strtoupper($book->start_week_day_code));
            $expextedStartDate = Carbon::now()->startOfWeek($startDayInteger)->format('Y-m-d');
            $endDayInteger = constant('\Carbon\Carbon::'.strtoupper($book->start_week_day_code));
            $expextedEndDate = Carbon::now()->endOfWeek($endDayInteger)->subDay()->format('Y-m-d');

            return $expextedStartDate == $startDate && $expextedEndDate == $endDate;
        }

        if ($reportPeriodeCode == Book::REPORT_PERIODE_ALL_TIME) {
            return true;
        }

        return false;
    }

    protected function getStartDate(Request $request): Carbon
    {
        $book = auth()->activeBook();
        $reportPeriodeCode = $this->resolveReportPeriodeCode($request);
        if (in_array($reportPeriodeCode, ['all_time'])) {
            if ($startDate = parse_date_input($request->get('start_date'))) {
                return $startDate;
            } else {
                $firstTransaction = $book->transactions()->first();
                if (is_null($firstTransaction)) {
                    return Carbon::now()->subDays(30);
                }

                return Carbon::parse($firstTransaction->date);
            }
        }
        if (in_array($reportPeriodeCode, ['in_weeks'])) {
            if ($startDate = parse_date_input($request->get('start_date'))) {
                return $startDate;
            } else {
                $startDayInteger = constant('\Carbon\Carbon::'.strtoupper($book->start_week_day_code));

                return Carbon::now()->startOfWeek($startDayInteger);
            }
        }

        if ($request->has('year') && $request->has('month')) {
            $validYearMonth = parse_year_month_input($request->get('year'), $request->get('month'));

            if (!is_null($validYearMonth)) {
                [$year, $month] = $validYearMonth;

                if ($month == '00') {
                    return Carbon::parse($year.'-01-01');
                }

                return Carbon::parse($year.'-'.$month.'-01');
            }
        }

        $yearMonth = $this->getYearMonth();

        return Carbon::parse($yearMonth.'-01');
    }

    protected function getEndDate(Request $request): Carbon
    {
        $book = auth()->activeBook();
        $reportPeriodeCode = $this->resolveReportPeriodeCode($request);
        if (in_array($reportPeriodeCode, ['in_weeks'])) {
            if ($endDate = parse_date_input($request->get('end_date'))) {
                return $endDate;
            } else {
                $endDayInteger = constant('\Carbon\Carbon::'.strtoupper($book->start_week_day_code));

                return Carbon::now()->addDay()->endOfWeek($endDayInteger)->subDay();
            }
        }
        if ($endDate = parse_date_input($request->get('end_date'))) {
            return $endDate;
        }

        if ($request->has('year') && $request->has('month')) {
            $validYearMonth = parse_year_month_input($request->get('year'), $request->get('month'));

            if (!is_null($validYearMonth)) {
                [$year, $month] = $validYearMonth;

                if ($month == '00') {
                    if ($year == Carbon::now()->format('Y')) {
                        return Carbon::now();
                    }

                    return Carbon::parse($year.'-12-31');
                }

                if ($year.'-'.$month == Carbon::now()->format('Y-m')) {
                    return now();
                }

                return Carbon::parse(Carbon::parse($year.'-'.$month.'-10')->format('Y-m-t'));
            }
        }

        $yearMonth = $this->getYearMonth();

        if ($yearMonth == Carbon::now()->format('Y-m')) {
            return now();
        }

        return Carbon::parse($yearMonth.'-01')->endOfMonth();
    }

    /**
     * Return [startDate, endDate] after checking them against the book bounds.
     *
     * A range outside the bounds results in a 404, so bots cannot crawl the
     * report of any period forever.
     */
    protected function getValidatedDateRange(Request $request): array
    {
        $startDate = $this->getStartDate($request);
        $endDate = $this->getEndDate($request);

        [$minAllowedStart, $maxAllowedEnd] = get_report_date_bounds(auth()->activeBook());

        if ($startDate->lt($minAllowedStart) || $endDate->lt($minAllowedStart)
            || $startDate->gt($maxAllowedEnd) || $endDate->gt($maxAllowedEnd)) {
            abort(404);
        }

        return [$startDate, $endDate];
    }

    protected function getWeekLabelsByDateRange(string $startDate, string $endDate, string $startWeekDay)
    {
        $dateRangePerWeek = get_date_range_per_week($startDate, $endDate, $startWeekDay);

        $dateRanges = [];
        foreach ($dateRangePerWeek as $weekNumber => $weekDateRanges) {
            $dateRangeText = get_date_range_text($weekDateRanges[0], end($weekDateRanges));
            $dateRanges[$weekNumber] = $dateRangeText;
        }

        return $dateRanges;
    }
}
