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
    {{-- Emmet: .container.mt-3>h2+a.btn.btn-success.btn-sm+table.table.table-striped --}}
    <div class="container mt-3">
        <h2>Rekap Detail Transaksi</h2>
        <a href="http://localhost/pem-web-lanjut/uts/latihan005/transactions" class="btn btn-success btn-sm">Kembali</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Transaction Date</th>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody id="TransactionTableBody">
                @foreach ($details as $detail)
                    <tr>
                        <td>{{ $detail->invoice_number }}</td>
                        <td>{{ $detail->transaction_date }}</td>
                        <td>{{ $detail->item_id }}</td>
                        <td>{{ $detail->item_name }}</td>
                        <td>{{ $detail->description }}</td>
                        <td>{{ $detail->price }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
