<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Keluarga</title>
    <style>
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none; }
        }
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f0f0f0;
        }
        .kk-container {
            background: white;
            max-width: 210mm;
            margin: 0 auto;
            padding: 0;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .kk-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .kk-header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }
        .kk-header .subtitle {
            font-size: 14px;
            margin-top: 5px;
        }
        .kk-content {
            padding: 20px;
        }
        .section-title {
            background: #e3f2fd;
            padding: 8px;
            font-weight: bold;
            margin: 15px 0 10px 0;
            border-left: 4px solid #2196F3;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 5px;
            font-size: 12px;
            vertical-align: top;
        }
        .info-table td.label {
            width: 150px;
            font-weight: bold;
        }
        .info-table td.value {
            border-bottom: 1px dotted #ccc;
        }
        .members-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }
        .members-table th {
            background: #2196F3;
            color: white;
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .members-table td {
            padding: 6px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .members-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 11px;
            color: #666;
        }
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="no-print" style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #2196F3; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
            🖨️ Cetak
        </button>
    </div>

    <div class="kk-container">
        <!-- Header -->
        <div class="kk-header">
            <h1>KARTU KELUARGA</h1>
            <div class="subtitle">
                Keputusan Kepala Badan Pusat Statistik Republik Indonesia<br>
                No. Kep. 83/I/VI/2021
            </div>
        </div>

        <!-- Content -->
        <div class="kk-content">
            <!-- Family Data -->
            <div class="section-title">DATA KELUARGA</div>
            <table class="info-table">
                <tr>
                    <td class="label">No. KK</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->nomor_kk }}</td>
                </tr>
                <tr>
                    <td class="label">Alamat</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->alamat }}</td>
                </tr>
                <tr>
                    <td class="label">RT/RW</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->rt }}/{{ $family->rw }}</td>
                </tr>
                <tr>
                    <td class="label">Kelurahan/Desa</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->kelurahan_desa }}</td>
                </tr>
                <tr>
                    <td class="label">Kecamatan</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->kecamatan }}</td>
                </tr>
                <tr>
                    <td class="label">Kabupaten/Kota</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->kabupaten_kota }}</td>
                </tr>
                <tr>
                    <td class="label">Provinsi</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->provinsi }}</td>
                </tr>
                @if($family->kode_pos)
                <tr>
                    <td class="label">Kode Pos</td>
                    <td class="value">:</td>
                    <td class="value">{{ $family->kode_pos }}</td>
                </tr>
                @endif
            </table>

            <!-- Members Data -->
            <div class="section-title">DATA ANGGOTA KELUARGA</div>
            <table class="members-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Hubungan</th>
                        <th>JK</th>
                        <th>Tempat/Tgl Lahir</th>
                        <th>Agama</th>
                        <th>Pendidikan</th>
                        <th>Pekerjaan</th>
                        <th>Status Kawin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($family->citizens as $index => $citizen)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $citizen->nomor_induk ?? '-' }}</td>
                        <td style="text-align: left;">{{ $citizen->nama_lengkap }}</td>
                        <td>{{ $citizen->hubungan_keluarga }}</td>
                        <td>{{ $citizen->jenis_kelamin }}</td>
                        <td>{{ $citizen->tempat_lahir }}<br>{{ date('d-m-Y', strtotime($citizen->tanggal_lahir)) }}</td>
                        <td>{{ $citizen->agama }}</td>
                        <td>{{ $citizen->pendidikan ?? '-' }}</td>
                        <td>{{ $citizen->pekerjaan ?? '-' }}</td>
                        <td>{{ $citizen->status_perkawinan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Signature -->
            <div class="signature">
                <div class="signature-box"></div>
                <div class="signature-box">
                    <p>Kepala Keluarga</p>
                    <br><br><br>
                    <p>({{ $family->citizens->where('hubungan_keluarga', 'Kepala Keluarga')->first()->nama_lengkap ?? '' }})</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Kartu Keluarga ini dikeluarkan berdasarkan data yang tercatat</p>
            <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>


