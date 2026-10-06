<!DOCTYPE html>
<html>
    <body>
        <h1>Hitung Luas Permukaan & Volume Bangun Ruang Kubus</h1>
        <form action="luaspermvolume/hitungluaspermvolume" method="POST">
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Kubus" required>
            <button type="submit">Hitung Luas Permukaan & Volume</button>
        </form>

        <form action="luaspermvolume/hitungluas" method="POST">
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Kubus" required>
            <button type="submit">Hitung Luas Permukaan</button>
        </form>

        <form action="luaspermvolume/hitungvolume" method="POST">
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Kubus" required>
            <button type="submit">Hitung Volume</button>
        </form>
    </body>
</html>