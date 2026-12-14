@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">RINGKASAN SEKOLAH</p>
        <h1>Selamat datang, Admin <span>👋</span></h1>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card violet">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div><span>Total Siswa</span><strong>{{ $jumlahSiswa }}</strong></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card blue">
            <div class="stat-icon"><i class="bi bi-person-standing"></i></div>
            <div><span>Laki-laki</span><strong>{{ $jumlahLaki }}</strong></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card pink">
            <div class="stat-icon"><i class="bi bi-person-standing-dress"></i></div>
            <div><span>Perempuan</span><strong>{{ $jumlahPerempuan }}</strong></div>
        </div>
    </div>
</div>

<div class="card panel-card">
    <div class="card-header panel-header">
        <div>
            <h2>Siswa Terbaru</h2>
            <p>Data yang baru ditambahkan</p>
        </div>
        <a href="{{ route('siswas.index') }}" class="btn btn-light-purple">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table student-table mb-0">
            <thead><tr><th>Siswa</th><th>Nomor Induk</th><th>Jenis Kelamin</th><th>Email</th><th></th></tr></thead>
            <tbody>
            @forelse($siswaTerbaru as $siswa)
                <tr>
                    <td><div class="student-name"><div class="student-avatar">{{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}</div><strong>{{ $siswa->nama_lengkap }}</strong></div></td>
                    <td><span class="code-pill">{{ $siswa->nomor_induk }}</span></td>
                    <td>{{ $siswa->jenis_kelamin }}</td>
                    <td>{{ $siswa->email }}</td>
                    <td><a href="{{ route('siswas.show', $siswa) }}" class="icon-btn"><i class="bi bi-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty-state"><i class="bi bi-inboxes"></i><p>Belum ada data siswa.</p><a href="{{ route('siswas.create') }}" class="btn btn-primary-purple">Tambah siswa pertama</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
