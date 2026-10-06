<!DOCTYPE html>
<html>

<head>
    <title>Diskon Belanja</title>
</head>

<body>
    <h1>Menghitung Diskon Belanja</h1>
    <form action="diskon/hitungdiskon" method="POST">
        @csrf
        {{-- <input type="text" name="kode" placeholder="Kode Produk" required><br>
        <input type="text" name="produk" placeholder="Nama Produk" required><br> --}}
        <input type="number" name="harga" placeholder="Total Belanja" required><br>
        <input type="number" name="diskon" placeholder="Diskon (%)" required><br>

        <button type="submit">Hitung Diskon</button>

    </form>

</body>

</html>
