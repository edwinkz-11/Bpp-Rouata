@extends('layouts.public')

@section('title', 'Peta Wilayah')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
@endpush

@section('content')
@include('partials.page-header', ['title' => 'Peta Wilayah', 'subtitle' => 'Lokasi Kecamatan Routa di Google Maps dan rute perjalanan menuju Routa.'])
@include('partials.gmaps')
@include('partials.rute-akses')
@endsection

@push('scripts')
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('js/rute-peta.js') }}"></script>
@endpush
