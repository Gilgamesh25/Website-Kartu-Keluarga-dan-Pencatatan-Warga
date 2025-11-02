@extends('layouts.app')

@section('title', 'Data Warga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Warga</h2>
            <a href="{{ route('citizens.create') }}" class="btn btn-primary">Tambah Warga</a>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>No KK</th>
                            <th>Hubungan</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citizens as $citizen)
                        <tr>
                            <td>{{ $citizen->nomor_induk ?? '-' }}</td>
                            <td>{{ $citizen->nama_lengkap }}</td>
                            <td>{{ $citizen->family->nomor_kk }}</td>
                            <td>{{ $citizen->hubungan_keluarga }}</td>
                            <td>{{ $citizen->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>
                                <a href="{{ route('citizens.show', $citizen->id) }}" class="btn btn-sm btn-info">Lihat</a>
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
                            <td colspan="6" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection




