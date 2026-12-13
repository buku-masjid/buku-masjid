@extends('layouts.public_reports')

@section('subtitle', __('report.monthly'))

@section('content-report')

@if ($showBudgetSummary)
    @include('public_reports.finance._public_periode_summary')
@endif

@include('public_reports.finance._public_content_monthly')

<div class="px-4 px-sm-0">
    @include('public_reports.finance._footer_summary')
</div>
@endsection
