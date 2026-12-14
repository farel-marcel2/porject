@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="page-heading action-heading">
    <div><p class="eyebrow">DAFTAR SISWA</p><h1>Kelola Data Siswa</h1></div>
    <a href="{{ route('siswas.create') }}" class="btn btn-primary-purple"><i class="bi bi-plus-lg"></i> Tambah Siswa</a>
</div>

<div class="card panel-card">
    <div class="card-header panel-header index-header">
        <div><h2>Semua Siswa</h2><p>{{ $siswas->total() }} data ditemukan</p></div>
        <form action="{{ route('siswas.index') }}" method="GET" class="search-form">
            <i class="bi bi-search"></i>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau nomor induk...">
        </form>
    </div>

    <div class="table-responsive">
        <table class="table student-table mb-0">
            <thead><tr><th>Siswa</th><th>Nomor Induk</th><th>Jenis Kelamin</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($siswas as $siswa)
                <tr>
                    <td><div class="student-name"><div class="student-avatar">{{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}</div><strong>{{ $siswa->nama_lengkap }}</strong></div></td>
                    <td><span class="code-pill">{{ $siswa->nomor_induk }}</span></td>
                    <td><span class="gender-badge {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'male' : 'female' }}">{{ $siswa->jenis_kelamin }}</span></td>
                    <td>{{ $siswa->email }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('siswas.show', $siswa) }}" class="icon-btn view" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('siswas.edit', $siswa) }}" class="icon-btn edit" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('siswas.destroy', $siswa) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data {{ $siswa->nama_lengkap }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn delete" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty-state"><i class="bi bi-search"></i><p>Tidak ada data yang cocok.</p><a href="{{ route('siswas.index') }}" class="btn btn-light-purple">Tampilkan semua</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($siswas->hasPages())<div class="pagination-wrap">{{ $siswas->links() }}</div>@endif
</div>
@endsection
