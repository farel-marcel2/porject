@extends('layouts.app')
@section('title', 'Edit Siswa')

@section('content')
<div class="page-heading"><div><p class="eyebrow">DATA SISWA</p><h1>Edit Data Siswa</h1></div></div>
<div class="card form-card">
    <div class="form-card-header"><div class="form-icon"><i class="bi bi-pencil-square"></i></div><div><h2>Edit Informasi Siswa</h2><p>Perbarui data {{ $siswa->nama_lengkap }}</p></div></div>
    <form action="{{ route('siswas.update', $siswa) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-card-body">
            @include('siswas._form', ['siswa' => $siswa])
        </div>
        <div class="form-card-footer">
            <a href="{{ route('siswas.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary-purple"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
