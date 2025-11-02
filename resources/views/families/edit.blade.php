@extends('layouts.app')

@section('title', 'Edit Data Keluarga')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Edit Data Keluarga</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('families.update', $family->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nomor KK * (Minimal 16 digit)</label>
                        <input type="text" class="form-control @error('nomor_kk') is-invalid @enderror" name="nomor_kk" value="{{ old('nomor_kk', $family->nomor_kk) }}" placeholder="Masukkan 16 digit Nomor KK" required>
                        <small class="form-text text-muted">Contoh: 3201021234567890</small>
                        @error('nomor_kk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat *</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat" required>{{ old('alamat', $family->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">RT</label>
                            <input type="text" class="form-control" name="rt" value="{{ old('rt', $family->rt) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">RW</label>
                            <input type="text" class="form-control" name="rw" value="{{ old('rw', $family->rw) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" class="form-control" name="kode_pos" value="{{ old('kode_pos', $family->kode_pos) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelurahan/Desa *</label>
                        <input type="text" class="form-control @error('kelurahan_desa') is-invalid @enderror" name="kelurahan_desa" value="{{ old('kelurahan_desa', $family->kelurahan_desa) }}" required>
                        @error('kelurahan_desa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kecamatan *</label>
                        <input type="text" class="form-control @error('kecamatan') is-invalid @enderror" name="kecamatan" value="{{ old('kecamatan', $family->kecamatan) }}" required>
                        @error('kecamatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kabupaten/Kota *</label>
                        <input type="text" class="form-control @error('kabupaten_kota') is-invalid @enderror" name="kabupaten_kota" value="{{ old('kabupaten_kota', $family->kabupaten_kota) }}" required>
                        @error('kabupaten_kota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Provinsi *</label>
                        <input type="text" class="form-control @error('provinsi') is-invalid @enderror" name="provinsi" value="{{ old('provinsi', $family->provinsi) }}" required>
                        @error('provinsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('families.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

