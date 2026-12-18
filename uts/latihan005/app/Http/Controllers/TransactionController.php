<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = DB::table('transactions')->get();

        return view('Transactions.index', ['transactions' => $transactions]);
    }

    public function create()
    {
        $items = DB::table('items')->get();

        return view('Transactions.create', ['items' => $items]);
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:items,id', // Sesuaikan nama tabel barang di DB Anda
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);
        // 2. Jalankan Database Transaction
        try {
            DB::beginTransaction();
            // Hitung Grand Total di sisi server
            $grandTotal = 0;
            foreach ($request->items as $item) {
                $grandTotal += $item['qty'] * $item['price'];
            }
            // Simpan Data Header Transaksi dan Ambil ID yang Baru Dibuat
            $invoiceNumber = 'TRX-'.date('YmdHis');
            $transactionId = DB::table('transactions')->insertGetId([
                'invoice_number' => $invoiceNumber,
                'transaction_date' => $request->tanggal,
                'description' => $request->keterangan,
                'total_amount' => $grandTotal,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            // Simpan Detail Transaksi dan Update Stok Barang
            foreach ($request->items as $item) {
                DB::table('transaction_details')->insert([
                    'transaction_id' => $transactionId, // Menggunakan $transactionId hasil insertGetId
                    'item_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['qty'] * $item['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                // Pengurangan stok barang di database
                DB::table('Items')->where('id', $item['id'])->decrement('stock', $item['qty']);
            }
            DB::commit();

            return response()->json(
                [
                    'status' => 'success',
                    'message' => 'Transaksi berhasil disimpan!',
                    'data' => [
                        'id' => $transactionId,
                        'invoice_number' => $invoiceNumber,
                        'total_amount' => $grandTotal,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ],
                500,
            );
        }
    }

    public function show($id)
    {
        // 1. Ambil data header transaksi
        $transaction = DB::table('transactions')->where('id', $id)->first();
        if (! $transaction) {
            abort(404, 'Transaksi tidak ditemukan');
        }
    // 2. Ambil data detail transaksi dengan JOIN tabel items
        $details = DB::table('transaction_details as td')
            ->join('items as i', 'td.item_id', '=', 'i.id')
            ->select(
                'td.*',
                'i.name as item_name'
            )
            ->where('td.transaction_id', $id)
            ->get();
        // 3. Return view
        return view('Transactions.show', ['transaction' => $transaction, 'details' => $details]);
    }

    public function rekapDetail()
    {
        $details = DB::table('transaction_details as td')
        ->join('transactions as t', 't.id', '=', 'td.transaction_id')
        ->join('items as i', 'i.id', '=', 'td.item_id')
        ->select(
            't.invoice_number',
            't.transaction_date',
            'td.item_id',
            'i.name as item_name',
            'i.description',
            'td.price',
            'td.quantity',
            'td.subtotal'
        )
        ->orderBy('t.invoice_number', 'desc')
        ->get();

        return view('Transactions.rekapDetail', ['details' => $details]);
    }
}
