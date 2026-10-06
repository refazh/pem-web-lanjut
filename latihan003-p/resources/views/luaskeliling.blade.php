<!DOCTYPE html>
<html>
    <body>
        <h1>Hitung Luas & Keliling Bangun Datar</h1>
        <h2>Persegi</h2>
        <form>
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Persegi" required>
            <br>
            <button type="submit" formaction="luaskeliling/hitungluaspersegi" formmethod="POST">Hitung Luas</button>
            <button type="submit" formaction="luaskeliling/hitungkelilingpersegi" formmethod="POST">Hitung Keliling</button>
        </form>

        <h2>Lingkaran</h2>
        <form>
            @csrf
            <input type="number" name="jari_jari" placeholder="Jari-jari Lingkaran" required>
            <br>
            <button type="submit" formaction="luaskeliling/hitungluaslingkaran" formmethod="POST">Hitung Luas</button>
            <button type="submit" formaction="luaskeliling/hitungkelilinglingkaran" formmethod="POST">Hitung Keliling</button>
        </form>
    </body>
</html>