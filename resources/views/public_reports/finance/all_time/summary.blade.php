@extends('layouts.public_reports')

@section('subtitle', __('report.all_time'))

@section('content-report')
@if ($showBudgetSummary)
    @include('public_reports.finance._public_periode_summary')
@endif

@include('public_reports.finance._public_content_categorized_accordion')

<div class="px-4 px-sm-0">
    @include('public_reports.finance._footer_summary')
</div>
@endsection

@section('styles')
    {{ Html::style(url('css/plugins/jquery.datetimepicker.css')) }}
@endsection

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
