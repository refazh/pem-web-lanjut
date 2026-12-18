<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Transaksi - {{ $transaction->invoice_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-3">
        <h2>Detail Transaksi</h2>
        <div class="mb-3 no-print">
            <button onclick="window.print()" class="btn btn-success btn-sm">Cetak</button>
            <a href="{{ route('transactions.index') }}"><button type="button"
                    class="btn btn-secondary btn-sm">Kembali</button></a>
        </div>

        <!-- Informasi Header Transaksi -->
        <table class="table table-sm" style="width: auto;">
            <tr>
                <td class="fw-bold" style="width: 140px;">No. Invoice</td>
                <td>: {{ $transaction->invoice_number }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Tanggal</td>
                <td>: {{ date('d-m-Y', strtotime($transaction->transaction_date)) }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Keterangan</td>
                <td>: {{ $transaction->description ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Dibuat Pada</td>
                <td>: {{ date('d-m-Y H:i', strtotime($transaction->created_at)) }}</td>
            </tr>
        </table>

        <!-- Tabel Detail Item Transaksi -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Item</th>
                    <th>Harga Satuan (Rp)</th>
                    <th>Qty</th>
                    <th>Subtotal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($details as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $detail->item_name }}</td>
                        <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Tidak ada item dalam transaksi ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Grand Total:</th>
                    <th class="text-end">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</body>

</html>
