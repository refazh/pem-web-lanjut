<!DOCTYPE html>
<html>
    <body>
        <h1>Hitung Luas & Keliling Bangun Datar Persegi</h1>
        <form action="luaskeliling/hitungluaskeliling" method="POST">
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Persegi" required>
            <button type="submit">Hitung Luas & Keliling</button>
        </form>

        <form action="luaskeliling/hitungluas" method="POST">
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Persegi" required>
            <button type="submit">Hitung Luas</button>
        </form>

        <form action="luaskeliling/hitungkeliling" method="POST">
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Persegi" required>
            <button type="submit">Hitung Keliling</button>
        </form>
    </body>
</html>