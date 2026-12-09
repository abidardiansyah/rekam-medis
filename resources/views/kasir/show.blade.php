@extends('layouts.app')
@section('title', 'Pembayaran kunjungan')
@section('breadcrumb')
<li><a href="{{ route('dashboard') }}">Home</a></li>
<li><a href="{{ route('kasir.index') }}">Kasir</a></li>
<li aria-current="page">Pembayaran kunjungan</li>
@endsection
@include('kasir.assets')
@section('content')
<div class="kw"><a class="kw-btn" href="{{ route('kasir.index') }}"><i class="ti ti-arrow-left"></i> Antrean Kasir</a>
@if($errors->any()) <p class="kw-error" role="alert">{{ $errors->first() }}</p> @endif
<div class="kw-detail">@include('kasir.detail')</div></div>
@endsection
