<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUK</title>
</head>
<body>
   {{$kategori}}

   <?php
    print_r($stok);
    ?>
{{ $items['nama'] }}
   
{{-- TUGAS 1 - CARD --}}
<h1>Card Katalog Item</h1>

<div>
    @foreach($items as $item)
        <x-card-item
            namaItem="{{ $item['nama'] }}"
            harga="{{ $item['harga'] }}"
            stok="{{ $item['stok'] }}"
        />
    @endforeach
</div>
</body>
</html>