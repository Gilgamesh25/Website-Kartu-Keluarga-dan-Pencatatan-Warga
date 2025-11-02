@extends('layouts.app')

@section('title', 'Detail Warga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Detail Warga</h2>
            <div>
                <a href="{{ route('citizens.edit', $citizen->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('citizens.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Informasi Pribadi</h5>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>NIK:</strong> {{ $citizen->nomor_induk ?? '-' }}</p>
                        <p><strong>Nama Lengkap:</strong> {{ $citizen->nama_lengkap }}</p>
                        <p><strong>Jenis Kelamin:</strong> {{ $citizen->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        <p><strong>Tempat Lahir:</strong> {{ $citizen->tempat_lahir }}</p>
                        <p><strong>Tanggal Lahir:</strong> {{ $citizen->tanggal_lahir }}</p>
                        <p><strong>Agama:</strong> {{ $citizen->agama }}</p>
                        <p><strong>Pendidikan:</strong> {{ $citizen->pendidikan ?? '-' }}</p>
                        <p><strong>Pekerjaan:</strong> {{ $citizen->pekerjaan ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status Perkawinan:</strong> {{ $citizen->status_perkawinan ?? '-' }}</p>
                        <p><strong>Kewarganegaraan:</strong> {{ $citizen->kewarganegaraan }}</p>
                        <p><strong>Nama Ayah:</strong> {{ $citizen->nama_ayah ?? '-' }}</p>
                        <p><strong>Nama Ibu:</strong> {{ $citizen->nama_ibu ?? '-' }}</p>
                        <p><strong>Hubungan dalam Keluarga:</strong> {{ $citizen->hubungan_keluarga }}</p>
                        <p><strong>No KK:</strong> {{ $citizen->family->nomor_kk }}</p>
                        <p><strong>Alamat:</strong> {{ $citizen->family->alamat }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


