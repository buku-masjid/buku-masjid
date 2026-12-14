@extends('layouts.reports')

@php
    $reportTitleWithPeriod = get_report_title_with_period(
        auth()->activeBook()->report_titles['finance_categorized'] ?? __('report.finance_categorized'),
        $startDate->format('Y-m-d'),
        $endDate->format('Y-m-d')
    );
@endphp

@section('subtitle', $reportTitleWithPeriod)

@section('content-report')

@if (request('action') && request('book_id') && request('nonce'))
    @include('reports.finance._edit_report_title_form', [
        'reportType' => 'categorized',
        'existingReportTitle' => __('report.categorized_transactions'),
    ])
@endif

<div class="page-header my-0">
    <h1 class="page-title mb-4">
        {{ $reportTitleWithPeriod }}

        @if (!request('action'))
            @can('update', auth()->activeBook())
                <a href="{{ route('reports.finance.categorized', request()->all() + ['action' => 'change_report_title', 'book_id' => auth()->activeBook()->id, 'nonce' => auth()->activeBook()->nonce]) }}"
                    id="change_report_title"
                    class="btn btn-success btn-sm ms-3"
                    title="{{ __('book.change_report_title') }}">
                    <i class="ti ti-edit"></i>
                </a>
            @endcan
        @endif
    </h1>
    <div class="page-options d-flex mb-3">
        {{ Form::open(['method' => 'get']) }}
        <div class="row g-2">
            <div class="col-auto">
                {{ Form::label('date_range', __('report.view_date_range_label'), ['class' => 'form-label mt-2']) }}
            </div>
            <div class="col-auto">
                {{ Form::text('start_date', $startDate->format('Y-m-d'), ['class' => 'date-select form-control', 'style' => 'width:100px']) }}
            </div>
            <div class="col-auto">
                {{ Form::text('end_date', $endDate->format('Y-m-d'), ['class' => 'date-select form-control', 'style' => 'width:100px']) }}
            </div>
            <div class="col-auto">
                {{ Form::select('bank_account_id', $bankAccounts, request('bank_account_id'), ['placeholder' => __('transaction.origin_destination'), 'class' => 'form-control', 'style' => 'width:115px']) }}
            </div>
            <div class="col-auto">
                {{ Form::submit(__('report.view_report'), ['class' => 'btn btn-info']) }}
                {{ link_to_route('reports.finance.categorized', __('app.reset'), [], ['class' => 'btn']) }}
                @include('reports.finance._export_pdf_split_button', [
                'pdfRoute' => 'reports.finance.categorized_pdf',
                'pdfParams' => ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'bank_account_id' => request('bank_account_id'), 'report_periode_code' => $reportPeriode],
            ])
            </div>
            <div class="col-auto">
                @livewire('prev-week-button', ['routeName' => 'reports.finance.categorized', 'buttonClass' => 'btn'])
                @livewire('next-week-button', ['routeName' => 'reports.finance.categorized', 'buttonClass' => 'btn'])
            </div>
        </div>
        {{ Form::close() }}
    </div>
</div>

<div class="page-header mt-0 mb-2">
    <h2 class="page-title">{{ __('transaction.income') }}</h2>
</div>

@if ($groupedTransactions->has(1) && !$groupedTransactions[1]->where('category_id', null)->isEmpty())
    <h4 class="mt-0 text-danger">~{{ __('transaction.no_category') }}~</h4>
    <div class="card table-responsive mb-2">
        @include('reports.finance._internal_content_categorized', [
            'hasGroupedTransactions' => $groupedTransactions->has(1),
            'transactions' => $groupedTransactions[1]->where('category_id', null),
            'categoryName' => __('transaction.no_category'),
        ])
    </div>
@endif

@foreach($incomeCategories->sortBy('id')->values() as $key => $incomeCategory)
<h4 class="mt-0">{{ $incomeCategory->name }}</h4>
<div class="card table-responsive mb-2">
    @include('reports.finance._internal_content_categorized', [
        'hasGroupedTransactions' => $groupedTransactions->has(1),
        'transactions' => $groupedTransactions[1]->where('category_id', $incomeCategory->id),
        'categoryName' => $incomeCategory->name,
    ])
</div>
@endforeach

<div class="page-header mt-0 mb-2">
    <h2 class="page-title">{{ __('transaction.spending') }}</h2>
</div>

@if ($groupedTransactions->has(0) && !$groupedTransactions[0]->where('category_id', null)->isEmpty())
    <h4 class="mt-0 text-danger">~{{ __('transaction.no_category') }}~</h4>
    <div class="card table-responsive mb-2">
        @include('reports.finance._internal_content_categorized', [
            'hasGroupedTransactions' => $groupedTransactions->has(0),
            'transactions' => $groupedTransactions[0]->where('category_id', null),
            'categoryName' => __('transaction.no_category'),
        ])
    </div>
@endif

@foreach($spendingCategories->sortBy('id')->values() as $key => $spendingCategory)
<h4 class="mt-0">{{ $spendingCategory->name }}</h4>
<div class="card table-responsive mb-2">
    @include('reports.finance._internal_content_categorized', [
        'hasGroupedTransactions' => $groupedTransactions->has(0),
        'transactions' => $groupedTransactions[0]->where('category_id', $spendingCategory->id),
        'categoryName' => $spendingCategory->name,
    ])
</div>
@endforeach
@endsection

@push('styles')
    {{ Html::style(url('css/plugins/jquery.datetimepicker.css')) }}
@endpush

@push('scripts')
    {{ Html::script(url('js/plugins/jquery.datetimepicker.js')) }}
<script>
(function () {
    $('.date-select').datetimepicker({
        timepicker: false,
        format: 'Y-m-d',
        closeOnDateSelect: true,
        scrollInput: false,
        dayOfWeekStart: 1,
        scrollMonth: false,
    });
})();
</script>
@endpush
