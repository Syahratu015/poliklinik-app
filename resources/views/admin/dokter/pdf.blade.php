<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Dokter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #e5e7eb;
            text-align: center;
        }

        td:first-child {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>DATA DOKTER</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $index => $dokter)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $dokter->nama }}</td>
                    <td>{{ $dokter->email }}</td>
                    <td>{{ $dokter->no_ktp ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->alamat ?? '-' }}</td>
                    <td>{{ $dokter->poli->nama_poli ?? 'Belum Dipilih' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada data dokter
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
