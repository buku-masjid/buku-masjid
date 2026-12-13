@php
    $budgetIncomeTotal = $groupedTransactions->has(1) ? $groupedTransactions[1]->sum('amount') : 0;
    $budgetDiff = auth()->activeBook()->budget - ($lastMonthBalance + $budgetIncomeTotal);
    $reportPeriodeCode = auth()->activeBook()->report_periode_code;
    $isBudgetShortage = $budgetDiff > 0;
    $currency = config('money.currency_code');
@endphp

<div class="row g-2 my-2">
    <div class="col-lg border-end border-1">
        <div class="mb-2 border-0 h-100 text-center fg-secondary">
            {{ __('report.current_'.$reportPeriodeCode.'_budget') }}
            <h2 class="bm-txt-netral fw-bolder">{{ $currency }} {{ format_number(auth()->activeBook()->budget) }}</h2>
        </div>
    </div>
    <div class="col-lg border-end border-1">
        <div class="mb-2 border-0 h-100 text-center">
            {{ __('report.current_periode_income_total') }}
            <h2 class="bm-txt-primary fw-bolder">{{ $currency }} {{ format_number($lastMonthBalance + $budgetIncomeTotal) }}</h2>
        </div>
    </div>
    <div class="col-lg">
        <div class="mb-2 border-0 h-100 text-center">
            {{ $isBudgetShortage ? __('report.current_periode_budget_remaining') : __('report.current_periode_budget_excess') }}
            <h2 class="{{ $isBudgetShortage ? 'bm-txt-out' : 'bm-txt-primary' }} fw-bolder">{{ $currency }} {{ format_number(abs($budgetDiff)) }}</h2>
        </div>
    </div>
</div>
