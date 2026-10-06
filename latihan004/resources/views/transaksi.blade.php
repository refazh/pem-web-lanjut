<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Transaksi</title>

    <style>

        .baris-ganjil {
            background-color: #f5f5f5;
        }

        .baris-genap {
            background-color: white;
        }
    </style>
</head>

<body>

    <h1>Rekap Transaksi</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Nama Item</th>
                <th>Jumlah</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $data)
                <tr class="{{ $loop->odd ? 'baris-ganjil' : 'baris-genap' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data['id'] }}</td>
                    <td>{{ $data['nama'] }}</td>
                    <td>{{ $data['jumlah'] }}</td>
                    <td>Rp {{ number_format($data['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>