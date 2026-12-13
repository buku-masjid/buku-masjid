@php
    $groupedByMonth = $groupedTransactions->flatten(1)
        ->groupBy(function ($transaction) {
            return \Carbon\Carbon::parse($transaction->date)->format('Y-m');
        })
        ->sortKeysDesc();
@endphp

<div class="accordion accordion-flush">
    <div class="d-none d-sm-block">
        <div class="row pe-5 py-3" style="padding-left: 1.25rem">
            <div class="col-auto d-none"></div>
            <div class="col bm-fade fs-3 fw-bold rounded">{{ __('transaction.transaction') }}</div>
            <div class="col-2 p-0 bm-fade fs-3 fw-bold rounded text-end d-none d-lg-block">{{ __('transaction.income') }}</div>
            <div class="col-2 p-0 bm-fade fs-3 fw-bold rounded text-end d-none d-lg-block">{{ __('transaction.spending') }}</div>
        </div>
    </div>

    @forelse ($groupedByMonth as $monthKey => $monthTransactions)
        @php
            $monthDate = \Carbon\Carbon::parse($monthKey.'-01');
            $firstDate = \Carbon\Carbon::parse($monthTransactions->min('date'));
            $lastDate = \Carbon\Carbon::parse($monthTransactions->max('date'));
            $monthId = str_replace('-', '_', $monthKey);
            $transactionsByCategoryId = $monthTransactions->groupBy('category_id')->sortKeys();
        @endphp
        <div class="accordion-item card mb-2">
            <div class="accordion-header {{ $loop->first ? 'border-bottom period-header-open' : '' }}">
                <button class="accordion-button fs-2 bm-txt-primary {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#month_number_{{ $monthId }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                    {{ $monthDate->isoFormat('MMMM Y') }} &nbsp;<span class="text-dark fs-5">({{ $firstDate->isoFormat('D') }} - {{ $lastDate->isoFormat('D MMM Y') }})</span>
                </button>
            </div>
            <div id="month_number_{{ $monthId }}" class="period-collapse pe-lg-4 accordion-collapse collapse {{ $loop->first ? 'show' : '' }}">
                <div class="accordion-body pt-0">
                    <div class="accordion accordion-flush transaction">
                        @foreach ($transactionsByCategoryId as $categoryId => $transactions)
                            @php
                                $firstTrasaction = $transactions->first();
                                $category = $firstTrasaction->category;
                                $categoryKey = $categoryId ?: 'uncategorized';
                            @endphp
                            <div class="accordion-item">
                                <div class="p-0 collapsed" data-bs-toggle="collapse" data-bs-target="#month_category_{{ $monthId }}_{{ $categoryKey }}" aria-expanded="false">
                                    <div class="row">
                                        <div class="col-auto d-sm-none d-flex align-items-center">
                                            @if ($firstTrasaction->in_out)
                                                <i class="ti icon fe-bold bm-txt-primary">&#xea13;</i>
                                            @else
                                                <i class="ti icon fe-bold bm-txt-out">&#xea24;</i>
                                            @endif
                                        </div>
                                        <div class="col">
                                            <div class="row">
                                                <div class="col col-cat">{{ $category ? $category->name : __('category.uncategorized') }}</div>
                                                <div class="col-lg-2 col-cat col-num bm-txt-primary fw-bold">
                                                    {{ ($firstTrasaction->in_out) ? config('money.currency_code') : '' }} {{ ($firstTrasaction->in_out) ? format_number($transactions->sum('amount')) : '' }}
                                                </div>
                                                <div class="col-lg-2 col-cat col-num bm-txt-out fw-bold">
                                                    {{ ($firstTrasaction->in_out) ? '' : config('money.currency_code') }} {{ ($firstTrasaction->in_out) ? '' : format_number($transactions->sum('amount')) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if (optional($category)->report_visibility_code == App\Models\Category::REPORT_VISIBILITY_PUBLIC || is_null($category))
                                    <div id="month_category_{{ $monthId }}_{{ $categoryKey }}" class="accordion-collapse collapse">
                                        <div class="accordion-body {{ ($firstTrasaction->in_out) ? 'transaction-list' : 'transaction-list-out' }} mb-0">
                                            @foreach ($transactions as $transaction)
                                                <div class="row py-2 py-lg-0">
                                                    <div class="col-auto py-lg-2 date align-items-center d-flex">{{ $transaction->date }}</div>
                                                    <div class="col-lg me-1 py-lg-2">
                                                        @if ($isTransactionFilesVisible)
                                                            <span class="float-end">
                                                                @livewire('public-books.files-indicator', ['transaction' => $transaction])
                                                            </span>
                                                        @endif
                                                        {!! nl2br(htmlentities($transaction->description)) !!}
                                                    </div>
                                                    <div class="col-lg-2 py-lg-2 px-lg-0 bm-txt-primary col-num">
                                                    {{ ($firstTrasaction->in_out) ? config('money.currency_code') : '' }}{{ ($transaction->in_out) ? format_number($transaction->amount) : '' }}
                                                    </div>
                                                    <div class="col-lg-2 py-lg-2 px-lg-0 bm-txt-out col-num">
                                                    {{ ($firstTrasaction->in_out) ? '' : config('money.currency_code') }}{{ ($transaction->in_out) ? '' : format_number($transaction->amount) }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card mb-2">
            <div class="p-4 text-center bm-txt-primary">{{ __('transaction.empty') }}</div>
        </div>
    @endforelse
</div>

@include('public_reports.finance._period_accordion_assets')
