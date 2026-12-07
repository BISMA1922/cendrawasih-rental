@extends('layouts.app')
@section('title', 'Ubah Kendaraan')

@section('content')
<div class="card">
    <div class="card-header">Ubah Data · {{ $kendaraan->nama_lengkap }} ({{ $kendaraan->plat_nomor }})</div>
    <div class="card-body">
        <form method="POST" action="{{ route('kendaraan.update', $kendaraan) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('kendaraan._form')
        </form>
    </div>
</div>
@endsection
