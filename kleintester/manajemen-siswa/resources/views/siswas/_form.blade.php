@php($data = $siswa ?? null)
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nomor Induk <span>*</span></label>
        <input type="text" name="nomor_induk" value="{{ old('nomor_induk', $data?->nomor_induk) }}" class="form-control @error('nomor_induk') is-invalid @enderror" placeholder="Contoh: SIW001" required>
        @error('nomor_induk')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap <span>*</span></label>
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $data?->nama_lengkap) }}" class="form-control @error('nama_lengkap') is-invalid @enderror" placeholder="Masukkan nama lengkap" required>
        @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Jenis Kelamin <span>*</span></label>
        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
            <option value="">Pilih jenis kelamin</option>
            <option value="Laki-laki" @selected(old('jenis_kelamin', $data?->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
            <option value="Perempuan" @selected(old('jenis_kelamin', $data?->jenis_kelamin) === 'Perempuan')>Perempuan</option>
        </select>
        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Tempat Lahir <span>*</span></label>
        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $data?->tempat_lahir) }}" class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Contoh: Jakarta" required>
        @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal Lahir <span>*</span></label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $data?->tanggal_lahir) }}" class="form-control @error('tanggal_lahir') is-invalid @enderror" required>
        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Nomor Telepon <span>*</span></label>
        <input type="tel" name="nomor_telepon" value="{{ old('nomor_telepon', $data?->nomor_telepon) }}" class="form-control @error('nomor_telepon') is-invalid @enderror" placeholder="08xxxxxxxxxx" required>
        @error('nomor_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Email <span>*</span></label>
        <input type="email" name="email" value="{{ old('email', $data?->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Alamat <span>*</span></label>
        <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" placeholder="Masukkan alamat lengkap" required>{{ old('alamat', $data?->alamat) }}</textarea>
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
