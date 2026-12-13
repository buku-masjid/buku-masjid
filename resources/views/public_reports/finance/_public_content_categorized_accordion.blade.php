@php
    $incomeTransactions = $groupedTransactions->get(1);
    $spendingTransactions = $groupedTransactions->get(0);
    $sortedIncomeCategories = $incomeCategories->sortBy('id')->values();
    $sortedSpendingCategories = $spendingCategories->sortBy('id')->values();

    $hasAnyContent = $sortedIncomeCategories->isNotEmpty()
        || $sortedSpendingCategories->isNotEmpty()
        || ($incomeTransactions && $incomeTransactions->where('category_id', null)->isNotEmpty())
        || ($spendingTransactions && $spendingTransactions->where('category_id', null)->isNotEmpty());
@endphp

@if ($hasAnyContent)
    @include('public_reports.finance._public_content_categorized_section', [
        'inOut' => 1,
        'categories' => $sortedIncomeCategories,
        'transactions' => $incomeTransactions,
        'isTransactionFilesVisible' => $isTransactionFilesVisible,
    ])

    @include('public_reports.finance._public_content_categorized_section', [
        'inOut' => 0,
        'categories' => $sortedSpendingCategories,
        'transactions' => $spendingTransactions,
        'isTransactionFilesVisible' => $isTransactionFilesVisible,
    ])
@else
    <div class="card mb-2">
        <div class="p-4 text-center bm-txt-primary">{{ __('transaction.empty') }}</div>
    </div>
@endif

@include('public_reports.finance._period_accordion_assets')
