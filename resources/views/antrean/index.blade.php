@extends('layouts.app')

@section('title', 'Antrean Pasien')

@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li>
  <li><span>Registrasi</span></li>
  <li aria-current="page">Antrean</li>
@endsection

@section('content')
<div class="page-header">
  <div class="page-block">
    <div class="page-header-title">
      <h2 class="mb-0">Antrean Pasien</h2>
    </div>
  </div>
</div>

<div id="antrean-scheduler"></div>

<script>
  window.antreans = @json($antreans);
  window.dokters = @json($dokters);
</script>
@vite('resources/js/app.js')
@endsection
