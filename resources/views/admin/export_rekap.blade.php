<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000000;
            padding: 6px 8px;
        }

        th {
            background-color: #d9ead3;
            font-weight: bold;
            text-align: center;
        }

        .no-border td {
            border: none;
            padding: 2px 0;
        }

        .text-center {
            text-align: center;
            mso-number-format: "\@";
        }
    </style>
</head>

<body>
    <table class="no-border">
        <tr>
            <td colspan="8" style="font-size: 15px; font-weight: bold;">REKAP KEHADIRAN PERANGKAT DESA</td>
        </tr>
        <tr>
            <td colspan="8" style="font-size: 13px; font-weight: bold;">{{ strtoupper($namaKantor) }}</td>
        </tr>
        <tr>
            <td colspan="8">{{ $judulPeriode }}</td>
        </tr>
        <tr>
            <td colspan="8">&nbsp;</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th>Jam Masuk</th>
                <th>Jarak Masuk</th>
                <th>Jam Pulang</th>
                <th>Jarak Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($absensis as $index => $a)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ date('d-m-Y', strtotime($a->tanggal)) }}</td>
                    <td>{{ $a->user->name ?? '-' }}</td>
                    <td>{{ $a->user->jabatan ?? '-' }}</td>
                    <td class="text-center">{{ $a->jam_masuk ?? '-' }}</td>
                    <td class="text-center">{{ $a->jarak_masuk !== null ? $a->jarak_masuk . ' m' : '-' }}</td>
                    <td class="text-center">{{ $a->jam_pulang ?? '-' }}</td>
                    <td class="text-center">{{ $a->jarak_pulang !== null ? $a->jarak_pulang . ' m' : '-' }}</td>
                    <td class="text-center">
                        {{ $a->jam_masuk && $a->jam_pulang ? 'Lengkap' : 'Masuk' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data kehadiran pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
