@extends('layouts.app')
@section('title', 'Detail Siswa')

@section('content')
<div class="page-heading action-heading"><div><p class="eyebrow">DATA SISWA</p><h1>Detail Siswa</h1></div><a href="{{ route('siswas.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a></div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card profile-card">
            <div class="profile-cover"></div>
            <div class="profile-avatar">{{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}</div>
            <h2>{{ $siswa->nama_lengkap }}</h2>
            <span class="code-pill">{{ $siswa->nomor_induk }}</span>
            <div class="profile-actions">
                <a href="{{ route('siswas.edit', $siswa) }}" class="btn btn-primary-purple"><i class="bi bi-pencil"></i> Edit Data</a>
                <form action="{{ route('siswas.destroy', $siswa) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger-soft"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card detail-card">
            <div class="detail-header"><h2>Informasi Lengkap</h2></div>
            <div class="detail-grid">
                <div class="detail-item"><span>Jenis Kelamin</span><strong>{{ $siswa->jenis_kelamin }}</strong></div>
                <div class="detail-item"><span>Tempat Lahir</span><strong>{{ $siswa->tempat_lahir }}</strong></div>
                <div class="detail-item"><span>Tanggal Lahir</span><strong>{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') }}</strong></div>
                <div class="detail-item"><span>Nomor Telepon</span><strong>{{ $siswa->nomor_telepon }}</strong></div>
                <div class="detail-item"><span>Email</span><strong>{{ $siswa->email }}</strong></div>
                <div class="detail-item full"><span>Alamat</span><strong>{{ $siswa->alamat }}</strong></div>
            </div>
        </div>
    </div>
</div>
@endsection
