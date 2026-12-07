@extends('layouts.app')
@section('title', 'Ubah Pelanggan')

@section('content')
<div class="card" style="max-width: 900px">
    <div class="card-header">Ubah Data · {{ $pelanggan->nama }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('pelanggan.update', $pelanggan) }}">
            @method('PUT')
            @include('pelanggan._form')
        </form>
    </div>
</div>
@endsection
