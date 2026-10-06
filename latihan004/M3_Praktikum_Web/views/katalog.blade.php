@extends('layouts.main')
@section('title', 'Katalog Item Penjualan - Praktikum')
@section('content')
    <h2>Katalog Item - Praktikum </h2>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Item</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Diskon (%)</th>
                <th>Bersih</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            @if ($item['diskon_persen'] > 20)
                 <tr class="table-danger">
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['nama_item'] }}</td>
                    <td>{{ $item['kategori'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>{{ $item['diskon_persen'] }}%</td>
                    <td>Rp {{ number_format($item['harga'] - ($item['harga'] * $item['diskon_persen'] / 100), 0, ',', '.') }}</td>
                </tr>
            @else
                 <tr>
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['nama_item'] }}</td>
                    <td>{{ $item['kategori'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>{{ $item['diskon_persen'] }}%</td>
                    <td>Rp {{ number_format($item['harga'] - ($item['harga'] * $item['diskon_persen'] / 100), 0, ',', '.') }}</td>
                </tr>
            @endif
               
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data item dalam katalog
                        ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 20px;">
        <p><strong>Total Jenis Item:</strong> {{ count($items) }}</p>
    </div>
@endsection
