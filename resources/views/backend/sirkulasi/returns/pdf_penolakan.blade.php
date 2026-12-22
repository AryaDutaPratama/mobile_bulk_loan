<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Penolakan Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            margin: 0;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #fee2e2;
            color: #b91c1c;
            font-weight: bold;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .catatan {
            font-style: italic;
            color: #b91c1c;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Laporan Riwayat Penolakan Peminjaman Buku</h2>
        <p>Tanggal Dicetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">ID Pengajuan</th>
                <th width="20%">Nama Peminjam</th>
                <th width="20%">Instansi</th>
                <th width="12%">Tgl Ditolak</th>
                <th width="28%">Catatan Penolakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rejectedRequests as $index => $reject)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        <strong>REQ-{{ str_pad($reject->loan_request_id, 4, '0', STR_PAD_LEFT) }}</strong>
                    </td>
                    <td>{{ $reject->nama_lengkap }}</td>
                    <td>{{ $reject->nama_instansi ?: 'Individu / Pribadi' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($reject->updated_at)->format('d/m/Y') }}</td>
                    <td class="catatan">
                        "{{ $reject->alasan_penolakan ?? 'Tidak ada catatan' }}"
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px;">
                        Tidak ada data penolakan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
