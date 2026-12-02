@extends('layouts.app')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center text-center py-4 my-4">
    <h1 class="text-danger display-1">
        <strong>404</strong>
    </h1>
    <p class="text-secondary">Halaman tidak ditemukan</p>
    <a href="{{ url('/') }}" class="btn btn-outline-primary">Kembali ke halaman utama</a>
</div>
@endsection