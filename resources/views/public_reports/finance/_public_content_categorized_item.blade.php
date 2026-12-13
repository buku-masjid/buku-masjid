<div class="accordion-item card mb-2">
    <div class="accordion-header {{ $isFirst ? ' period-header-open' : '' }}">
        <button class="accordion-button fs-3 py-2  bm-txt-primary {{ $isFirst ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $itemId }}" aria-expanded="{{ $isFirst ? 'true' : 'false' }}">
            <span class="d-flex flex-grow-1 justify-content-between align-items-center pe-3">
                <span>{{ $name }}</span>
                <span class="{{ $inOutColor }} fw-bold text-nowrap">{{ $currency }} {{ format_number($transactions->sum('amount')) }}</span>
            </span>
        </button>
    </div>
    @if ($isPublic)
        <div id="{{ $itemId }}" class="period-collapse accordion-collapse collapse px-3 pb-3 {{ $isFirst ? 'show' : '' }}">
            <div class="accordion-body {{ $bodyClass }} mb-0">
                @foreach ($transactions as $transaction)
                    <div class="row py-2 py-lg-0">
                        <div class="col-auto py-lg-2 date align-items-center d-flex">{{ $transaction->date }}</div>
                        <div class="col-lg me-1 py-lg-2">
                            @if ($isTransactionFilesVisible)
                                <span class="float-end">
                                    @livewire('public-books.files-indicator', ['transaction' => $transaction])
                                </span>
                            @endif
                            {!! $transaction->date_alert !!} {!! nl2br(htmlentities($transaction->description)) !!}
                        </div>
                        <div class="col-lg-2 py-lg-2 px-lg-0 text-end {{ $inOutColor }} col-num">{{ $currency }} {{ format_number($transaction->amount) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
