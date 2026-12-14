@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
<div class="page-heading"><div><p class="eyebrow">DATA SISWA</p><h1>Tambah Siswa Baru</h1></div></div>
<div class="card form-card">
    <div class="form-card-header"><div class="form-icon"><i class="bi bi-person-plus-fill"></i></div><div><h2>Informasi Siswa</h2><p>Lengkapi semua data berikut</p></div></div>
    <form action="{{ route('siswas.store') }}" method="POST">
        @csrf
        <div class="form-card-body">
            @include('siswas._form')
        </div>
        <div class="form-card-footer">
            <a href="{{ route('siswas.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary-purple"><i class="bi bi-check-lg"></i> Simpan Data</button>
        </div>
    </form>
</div>
@endsection
