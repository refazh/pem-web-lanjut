<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> --}}
    <title>Tambah Produk</title>
</head>

<body>
    <div class="container mt-4">

        <h1>Edit Produk</h1>
        <a class='btn btn-secondary' href="{{ route('products.index') }}">Kembali</a>
        <p></p>
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <p><input type="text" name="name" value="{{ old('name', $product->name) }}" required></p>
            <p>
                <textarea name="description">{{ old('description', $product->description) }}</textarea>
            </p>
            <p><input type="number" name="price" value="{{ old('price', $product->price) }}" required></p>
            <p><input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required></p>
            <button type="submit" class='btn btn-success'>Update</button>
            </for>

    </div>
</body>

</html>
