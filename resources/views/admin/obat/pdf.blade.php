
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Obat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e5e7eb;
        }

        td.center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>DATA OBAT</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($obats as $index => $obat)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kemasan ?? '-' }}</td>
                    <td>Rp {{ number_format($obat->harga ?? 0, 0, ',', '.') }}</td>
                    <td class="center">{{ $obat->stok ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">Belum ada data obat</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
