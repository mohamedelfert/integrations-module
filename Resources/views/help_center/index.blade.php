@extends('8x.layouts.main')
@section('title', __('main.help_center'))

@section('content')
    @include('integrations::help_center.index-content')
@endsection

@push('footer-scripts')
    @include('integrations::help_center.index-scripts')
@endpush