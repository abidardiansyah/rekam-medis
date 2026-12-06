@extends('layouts.app')

@section('title', 'Antrean Pasien')

@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li>
  <li><span>Registrasi</span></li>
  <li aria-current="page">Antrean</li>
@endsection

@section('content')
<x-page-overview title="Antrean Pasien"
    subtitle="Ringkasan pasien dalam antrean hari ini."
    :stats="['Menunggu' => $antreans->where('status','menunggu')->count(), 'Dipanggil' => $antreans->where('status','dipanggil')->count(), 'Dokter bertugas' => $dokters->count()]" />

<div id="antrean-scheduler"></div>

<script>
  window.antreans = @json($antreans);
  window.dokters = @json($dokters);
</script>
@vite('resources/js/app.js')
@endsection
