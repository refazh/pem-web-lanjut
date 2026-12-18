<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
    {{-- Emmet: .container.mt-3>h2+(a.btn.btn-success.btn-sm*3)+table.table.table-striped --}}
    <div class="container mt-3">
        <h2>Transactions</h2>
        <a href="http://localhost/pem-web-lanjut/uts/latihan005/transactions/create" class="btn btn-success btn-sm">Tambah</a>
        <a href="http://localhost/pem-web-lanjut/uts/latihan005/transactions" class="btn btn-success btn-sm">Rekap</a>
        <a href="http://localhost/pem-web-lanjut/uts/latihan005/transactions/detail" class="btn btn-success btn-sm">Detail</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Aksi</th>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="TransactionTableBody">
                @foreach ($transactions as $transaction)
                    <tr>
                        <td>
                            <a href="http://localhost/pem-web-lanjut/uts/latihan005/transactions/show/{{ $transaction->id }}" class="btn btn-warning btnsm">View</a>
                        </td>
                        <td>{{ $transaction->id }}</td>
                        <td>{{ $transaction->invoice_number }}</td>
                        <td>{{ $transaction->transaction_date }}</td>
                        <td>Rp {{ $transaction->total_amount }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
