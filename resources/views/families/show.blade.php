@extends('layouts.app')

@section('title', 'Detail Keluarga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Detail Keluarga</h2>
            <div>
                <a href="{{ route('families.edit', $family->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('families.print', $family->id) }}" class="btn btn-success" target="_blank">Cetak KK</a>
                <a href="{{ route('families.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Data Keluarga</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>No KK:</strong> {{ $family->nomor_kk }}</p>
                        <p><strong>Alamat:</strong> {{ $family->alamat }}</p>
                        <p><strong>RT/RW:</strong> {{ $family->rt }}/{{ $family->rw }}</p>
                        <p><strong>Kelurahan/Desa:</strong> {{ $family->kelurahan_desa }}</p>
                        <p><strong>Kecamatan:</strong> {{ $family->kecamatan }}</p>
                        <p><strong>Kabupaten/Kota:</strong> {{ $family->kabupaten_kota }}</p>
                        <p><strong>Provinsi:</strong> {{ $family->provinsi }}</p>
                        <p><strong>Kode Pos:</strong> {{ $family->kode_pos }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Anggota Keluarga</h5>
                        <a href="{{ route('citizens.create') }}?family_id={{ $family->id }}" class="btn btn-sm btn-primary">Tambah Anggota</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Hubungan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($family->citizens as $citizen)
                                <tr>
                                    <td>{{ $citizen->nama_lengkap }}</td>
                                    <td>{{ $citizen->hubungan_keluarga }}</td>
                                    <td>
                                        <a href="{{ route('citizens.edit', $citizen->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('citizens.destroy', $citizen->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">Tidak ada anggota</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




