@extends('layouts.app')

@section('title', 'Manajemen Antrean')

@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li>
  <li><span>Layanan</span></li>
  <li aria-current="page">Manajemen Antrean</li>
@endsection

@section('content')
<div id="antrean-scheduler-v2"></div>

<script>
  window.polisAntrean = @json($polis);
  window.antreansV2 = @json($antreans);
  window.shiftsV2 = @json($shifts);
  window.doktersByShiftV2 = @json($doktersByShift);
</script>
@vite('resources/js/app.js')
@endsection
