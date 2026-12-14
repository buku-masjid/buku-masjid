@extends('layouts.reports')

@php
    $reportTitleWithPeriod = get_report_title_with_period(
        auth()->activeBook()->report_titles['finance_detailed'] ?? __('report.finance_detailed'),
        $startDate->format('Y-m-d'),
        $endDate->format('Y-m-d')
    );
@endphp

@section('subtitle', $reportTitleWithPeriod)

@section('content-report')

@if (request('action') && request('book_id') && request('nonce'))
    @include('reports.finance._edit_report_title_form', [
        'reportType' => 'detailed',
        'existingReportTitle' => __('report.finance_detailed'),
    ])
@endif

<div class="page-header mt-0">
    <h1 class="page-title mb-4">
        {{ $reportTitleWithPeriod }}

        @can('update', auth()->activeBook())
            <a href="{{ route('reports.finance.detailed', request()->all() + ['action' => 'change_report_title', 'book_id' => auth()->activeBook()->id, 'nonce' => auth()->activeBook()->nonce]) }}"
                id="change_report_title"
                class="btn btn-success btn-sm ms-3"
                title="{{ __('book.change_report_title') }}">
                <i class="ti ti-edit"></i>
            </a>
        @endcan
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
                {{ link_to_route('reports.finance.detailed', __('app.reset'), [], ['class' => 'btn']) }}
                @include('reports.finance._export_pdf_split_button', [
                'pdfRoute' => 'reports.finance.detailed_pdf',
                'pdfParams' => ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d'), 'bank_account_id' => request('bank_account_id'), 'report_periode_code' => $reportPeriode],
            ])
            </div>
            <div class="col-auto">
                @livewire('prev-week-button', ['routeName' => 'reports.finance.detailed', 'buttonClass' => 'btn'])
                @livewire('next-week-button', ['routeName' => 'reports.finance.detailed', 'buttonClass' => 'btn'])
            </div>
        </div>
        {{ Form::close() }}
    </div>
</div>

@php
    $lastWeekDate = null;
@endphp
@foreach($groupedTransactions as $weekNumber => $weekTransactions)
<div class="card table-responsive mb-2">
    @php
        $lastWeekDate = $lastWeekDate ?: $lastMonthDate;
    @endphp
    <div class="card-header">
        <h3 class="card-title">
            {{ __('time.week') }} {{ $weekNumber + 1 }}
            <span class="small">({{ $weekLabels[$weekNumber] }})</span>
        </h3>
    </div>
    @include('reports.finance._internal_content_detailed')
    @php
        $lastWeekDate = Carbon\Carbon::parse($weekTransactions->last()->last()->date);
    @endphp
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
