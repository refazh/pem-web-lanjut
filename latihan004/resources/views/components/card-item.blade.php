@props(['namaItem', 'harga', 'stok'])

<div class="card">
    <h3>{{ $namaItem }}</h3>
    <p>Harga: Rp {{ number_format($harga, 0, ',', '.') }}</p>

    @if($stok > 0)
        <p>Stok: {{ $stok }} unit</p>
    @else
        <p>Stok: Habis</p>
    @endif
</div>
</body>
</html>

