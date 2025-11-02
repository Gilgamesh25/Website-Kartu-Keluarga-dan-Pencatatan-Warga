@extends('layouts.app')

@section('title', 'Edit Data Warga')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Edit Data Warga</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('citizens.update', $citizen->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Keluarga *</label>
                        <select class="form-control @error('family_id') is-invalid @enderror" name="family_id" required>
                            <option value="">Pilih Keluarga</option>
                            @foreach($families as $family)
                            <option value="{{ $family->id }}" {{ (old('family_id', $citizen->family_id) == $family->id) ? 'selected' : '' }}>
                                {{ $family->nomor_kk }} - {{ $family->alamat }}
                            </option>
                            @endforeach
                        </select>
                        @error('family_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" class="form-control" name="nomor_induk" value="{{ old('nomor_induk', $citizen->nomor_induk) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" name="nama_lengkap" value="{{ old('nama_lengkap', $citizen->nama_lengkap) }}" required>
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hubungan dalam Keluarga *</label>
                        <select class="form-control @error('hubungan_keluarga') is-invalid @enderror" name="hubungan_keluarga" required>
                            <option value="">Pilih Hubungan</option>
                            <option value="Kepala Keluarga" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Kepala Keluarga' ? 'selected' : '' }}>Kepala Keluarga</option>
                            <option value="Istri" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Istri' ? 'selected' : '' }}>Istri</option>
                            <option value="Anak" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Anak' ? 'selected' : '' }}>Anak</option>
                            <option value="Menantu" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Menantu' ? 'selected' : '' }}>Menantu</option>
                            <option value="Cucu" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Cucu' ? 'selected' : '' }}>Cucu</option>
                            <option value="Orang Tua" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Orang Tua' ? 'selected' : '' }}>Orang Tua</option>
                            <option value="Mertua" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Mertua' ? 'selected' : '' }}>Mertua</option>
                            <option value="Famili Lain" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Famili Lain' ? 'selected' : '' }}>Famili Lain</option>
                            <option value="Pembantu" {{ old('hubungan_keluarga', $citizen->hubungan_keluarga) == 'Pembantu' ? 'selected' : '' }}>Pembantu</option>
                        </select>
                        @error('hubungan_keluarga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin *</label>
                        <select class="form-control @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin" required>
                            <option value="">Pilih</option>
                            <option value="L" {{ old('jenis_kelamin', $citizen->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $citizen->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir *</label>
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" name="tempat_lahir" value="{{ old('tempat_lahir', $citizen->tempat_lahir) }}" required>
                            @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir *</label>
                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir" value="{{ old('tanggal_lahir', $citizen->tanggal_lahir) }}" required>
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Agama *</label>
                        <select class="form-control @error('agama') is-invalid @enderror" name="agama" required>
                            <option value="">Pilih Agama</option>
                            <option value="Islam" {{ old('agama', $citizen->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ old('agama', $citizen->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ old('agama', $citizen->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ old('agama', $citizen->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ old('agama', $citizen->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ old('agama', $citizen->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                        @error('agama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pendidikan</label>
                        <input type="text" class="form-control" name="pendidikan" value="{{ old('pendidikan', $citizen->pendidikan) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" name="pekerjaan" value="{{ old('pekerjaan', $citizen->pekerjaan) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Perkawinan</label>
                        <select class="form-control" name="status_perkawinan">
                            <option value="">Pilih</option>
                            <option value="Kawin" {{ old('status_perkawinan', $citizen->status_perkawinan) == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                            <option value="Belum Kawin" {{ old('status_perkawinan', $citizen->status_perkawinan) == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                            <option value="Cerai Hidup" {{ old('status_perkawinan', $citizen->status_perkawinan) == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                            <option value="Cerai Mati" {{ old('status_perkawinan', $citizen->status_perkawinan) == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kewarganegaraan</label>
                        <select class="form-control" name="kewarganegaraan">
                            <option value="WNI" {{ old('kewarganegaraan', $citizen->kewarganegaraan) == 'WNI' ? 'selected' : '' }}>WNI</option>
                            <option value="WNA" {{ old('kewarganegaraan', $citizen->kewarganegaraan) == 'WNA' ? 'selected' : '' }}>WNA</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" class="form-control" name="nama_ayah" value="{{ old('nama_ayah', $citizen->nama_ayah) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" class="form-control" name="nama_ibu" value="{{ old('nama_ibu', $citizen->nama_ibu) }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('citizens.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


