<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> --}}
    <title>Tambah Karyawan</title>
</head>

<body>
    <div class="container mt-4">

        <h1>Edit Karyawan</h1>
        <a class='btn btn-secondary' href="{{ route('employees.index') }}">Kembali</a>
        <p></p>
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')
            <p><input type="text" name="id" value="{{ old('id', $employee->id) }}" required readonly></p>
            <p><input type="text" name="name" value="{{ old('name', $employee->name) }}" required></p>
            <p>
                <textarea name="alamat">{{ old('alamat', $employee->alamat) }}</textarea>
            </p>
            <p><input type="text" name="telp" value="{{ old('telp', $employee->telp) }}" required></p>
            <p><input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan) }}" required></p>
            <button type="submit" class='btn btn-success'>Update</button>
            </for>

    </div>
</body>

</html>
