@extends('layouts.app')

@section('title', 'Rekam Medis')

@section('breadcrumb')
  <li><a href="{{ route('dashboard') }}">Home</a></li>
  <li aria-current="page">Rekam Medis</li>
@endsection

@section('content')
<x-page-overview title="Rekam Medis"
    subtitle="Ringkasan kunjungan pasien dan pelayanan hari ini."
    :stats="$overviewStats">
    <button id="backToVisits" type="button" hidden class="text-primary-500">← Kembali ke pasien hari ini</button>
</x-page-overview>

@include('rekam-medis.partials.patient-detail')
@include('rekam-medis.partials.today-visits')

@include('rekam-medis.partials.create-modal')
@include('rekam-medis.partials.detail-modal')
@vite('resources/js/features/rekam-medis/index.js')
@endsection
