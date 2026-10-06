<!DOCTYPE html>
<html>
    <body>
        <h1>Form Karyawan</h1>
        <form action="formkaryawan/insertkaryawan" method="POST">
            @csrf
            <input type="text" name="kode" placeholder="Kode" required>
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="number" name="umur" placeholder="Umur" required>
            <button type="submit">Save</button>
        </form>
    </body>
    </html>