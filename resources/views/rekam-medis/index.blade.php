@extends('layouts.app')

@section('title', 'Rekam Medis')

@section('breadcrumb')
  <li><a href="{{ route('dashboard') }}">Home</a></li>
  <li aria-current="page">Rekam Medis</li>
@endsection

@section('content')
<div class="page-header">
    <div class="page-block">
        <div class="page-header-title">
            <h2 class="mb-0">Rekam Medis</h2>
        </div>
        <button id="backToVisits" type="button" hidden class="text-primary-500">← Kembali ke pasien hari ini</button>
    </div>
</div>

@include('rekam-medis.partials.patient-detail')
@include('rekam-medis.partials.today-visits')

@include('rekam-medis.partials.create-modal')
@include('rekam-medis.partials.detail-modal')
@vite('resources/js/features/rekam-medis/index.js')
@endsection
