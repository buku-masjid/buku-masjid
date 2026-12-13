@php
    $uncategorizedTransactions = $transactions ? $transactions->where('category_id', null) : collect();
    $sectionHasContent = $categories->isNotEmpty() || $uncategorizedTransactions->isNotEmpty();
    $currency = config('money.currency_code');
    $inOutColor = $inOut ? 'bm-txt-primary' : 'bm-txt-out';
    $bodyClass = $inOut ? 'transaction-list' : 'transaction-list-out';
    $isFirstItem = true;
@endphp

@if ($sectionHasContent)
    <div class="page-header mt-5 mb-2">
        <h2 class="page-title">{{ $inOut ? __('transaction.income') : __('transaction.spending') }}</h2>
    </div>

    <div class="accordion accordion-flush">
        @foreach ($categories as $category)
            @php
                $categoryTransactions = $transactions ? $transactions->where('category_id', $category->id) : collect();
                $isFirst = $isFirstItem;
                $isFirstItem = false;
            @endphp
            @include('public_reports.finance._public_content_categorized_item', [
                'itemId' => 'category_'.$inOut.'_'.$category->id,
                'isFirst' => $isFirst,
                'isPublic' => $category->report_visibility_code == App\Models\Category::REPORT_VISIBILITY_PUBLIC,
                'name' => $category->name,
                'nameClass' => '',
                'transactions' => $categoryTransactions,
                'inOutColor' => $inOutColor,
                'bodyClass' => $bodyClass,
                'currency' => $currency,
                'isTransactionFilesVisible' => $isTransactionFilesVisible,
            ])
        @endforeach

        @if ($uncategorizedTransactions->isNotEmpty())
            @php
                $isFirst = $isFirstItem;
                $isFirstItem = false;
            @endphp
            @include('public_reports.finance._public_content_categorized_item', [
                'itemId' => 'category_'.$inOut.'_uncategorized',
                'isFirst' => $isFirst,
                'isPublic' => true,
                'name' => __('transaction.no_category'),
                'nameClass' => 'text-danger',
                'transactions' => $uncategorizedTransactions,
                'inOutColor' => $inOutColor,
                'bodyClass' => $bodyClass,
                'currency' => $currency,
                'isTransactionFilesVisible' => $isTransactionFilesVisible,
            ])
        @endif
    </div>
@endif
