@extends('layouts.app')
@section('title', 'Tambah Pelanggan')

@section('content')
<div class="card" style="max-width: 900px">
    <div class="card-header">Form Pelanggan Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('pelanggan.store') }}">
            @include('pelanggan._form')
        </form>
    </div>
</div>
@endsection
