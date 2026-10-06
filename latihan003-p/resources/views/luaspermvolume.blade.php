<!DOCTYPE html>
<html>
    <body>
        <h1>Hitung Luas Permukaan & Volume Bangun Ruang</h1>
        <h2>Kubus</h2>
        <form>
            @csrf
            <input type="number" name="sisi" placeholder="Sisi Kubus" required>
            <br>
            <button type="submit" formaction="luaspermvolume/hitungluaskubus" formmethod="POST">Hitung Luas Permukaan</button>
            <button type="submit" formaction="luaspermvolume/hitungvolumekubus" formmethod="POST">Hitung Volume</button>
        </form>

        <h2>Balok</h2>
        <form>
            @csrf
            <input type="number" name="panjang" placeholder="Panjang Balok" required>
            <input type="number" name="lebar" placeholder="Lebar Balok" required>
            <input type="number" name="tinggi" placeholder="Tinggi Balok" required>
            <br>
            <button type="submit" formaction="luaspermvolume/hitungluasbalok" formmethod="POST">Hitung Luas Permukaan</button>
            <button type="submit" formaction="luaspermvolume/hitungvolumebalok" formmethod="POST">Hitung Volume</button>
        </form>
        <h2>Tabung</h2>
        <form>
            @csrf
            <input type="number" name="jari_jari" placeholder="Jari-jari Tabung" required>
            <input type="number" name="tinggi" placeholder="Tinggi Tabung" required>
            <br>
            <button type="submit" formaction="luaspermvolume/hitungluastabung" formmethod="POST">Hitung Luas Permukaan</button>
            <button type="submit" formaction="luaspermvolume/hitungvolumetabung" formmethod="POST">Hitung Volume</button>
        </form>
    </body>
</html>