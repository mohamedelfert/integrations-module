@extends('8x.layouts.main')
@section('title', trans('integrations::google.google_accounts'))

@section('content')
    @include('integrations::google.index-content')
@endsection

@push('footer-scripts')
    @include('integrations::google.index-scripts')
@endpush