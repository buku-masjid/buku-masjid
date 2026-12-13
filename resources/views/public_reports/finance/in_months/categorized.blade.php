@extends('layouts.public_reports')

@section('subtitle', __('report.categorized_transactions'))

@section('content-report')
@include('public_reports.finance._public_content_categorized_accordion')
@endsection
