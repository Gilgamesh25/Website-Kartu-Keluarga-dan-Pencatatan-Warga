@extends('layouts.app')

@section('title', 'Data Keluarga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Keluarga</h2>
            <a href="{{ route('families.create') }}" class="btn btn-primary">Tambah Keluarga</a>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No KK</th>
                            <th>Alamat</th>
                            <th>Kelurahan/Desa</th>
                            <th>Kecamatan</th>
                            <th>Jumlah Anggota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($families as $family)
                        <tr>
                            <td>{{ $family->nomor_kk }}</td>
                            <td>{{ $family->alamat }}</td>
                            <td>{{ $family->kelurahan_desa }}</td>
                            <td>{{ $family->kecamatan }}</td>
                            <td>{{ $family->citizens->count() }}</td>
                            <td>
                                <a href="{{ route('families.show', $family->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                <a href="{{ route('families.edit', $family->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('families.destroy', $family->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                                <a href="{{ route('families.print', $family->id) }}" class="btn btn-sm btn-success" target="_blank">Cetak KK</a>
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




