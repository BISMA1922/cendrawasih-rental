@extends('layouts.app')
@section('title', 'Tambah Kendaraan')

@section('content')
<div class="card">
    <div class="card-header">Form Kendaraan Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('kendaraan.store') }}" enctype="multipart/form-data">
            @include('kendaraan._form')
        </form>
    </div>
</div>
@endsection
