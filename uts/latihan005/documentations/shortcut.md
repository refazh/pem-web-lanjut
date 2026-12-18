# SHORTCUT / CHEAT SHEET UTS — Offline

> Proyek: Transaksi & Item (Laravel 13 · PHP 8.3 · Bootstrap 5.3.8 · jQuery 3.7.1)
> Semua snippet di bini bisa diketik ulang dari nol tanpa internet.

---

## 0. STRUKTUR PROYEK (wajib tahu)

```
latihan005/
├── routes/web.php                          ← daftar semua URL/route
├── app/Http/Controllers/
│   ├── Controller.php                      ← induk (abstract, kosong)
│   ├── ItemController.php                  ← CRUD items
│   └── TransactionController.php           ← transaksi
├── resources/views/
│   ├── items/index.blade.php               ← halaman item (modal add/edit)
│   └── transactions/{index,create,show,rekapDetail}.blade.php
├── database/migrations/                    ← struktur tabel
└── storage/logs/laravel.log                ← log error
```

### Skema Database (3 tabel)

| Tabel | Kolom |
|---|---|
| **items** | `id`, `name`, `description` (nullable), `price` decimal(12,2), `stock` int, `created_at`, `updated_at` |
| **transactions** | `id`, `invoice_number` (unique), `description` (nullable), `transaction_date` date, `total_amount` decimal(12,2), timestamps |
| **transaction_details** | `id`, `transaction_id` FK→transactions, `item_id` FK→items, `price`, `quantity`, `subtotal`, timestamps |

### Route yang ada di proyek ini

```php
Route::get('items', [ItemController::class, 'index']);
Route::post('items', [ItemController::class, 'store']);
Route::put('items', [ItemController::class, 'update']);
Route::delete('items', [ItemController::class, 'destroy']);

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::get('/transactions/detail', [TransactionController::class, 'rekapDetail'])->name('transactions.rekapDetail');
Route::get('/transactions/show/{id}', [TransactionController::class, 'show'])->name('transactions.show');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
```

---

## 1. VS CODE — Shortcut Keyboard (Windows)

### Navigasi & File

| Shortcut | Fungsi |
|---|---|
| `Ctrl+P` | Buka file cepat (ketik nama file) |
| `Ctrl+Shift+P` | Command palette — cari semua perintah |
| `Ctrl+G` | Lompat ke baris tertentu (ketik nomornya) |
| `F12` | Lompat ke definisi fungsi/variabel |
| `Alt+←` | Kembali ke posisi kursor sebelumnya |
| `Ctrl+B` | Buka/tutup sidebar file |
| `` Ctrl+` `` | Buka/tutup terminal bawaan |

### Edit cepat (paling sering dipakai saat UTS)

| Shortcut | Fungsi |
|---|---|
| `Ctrl+/` | Komentar / batal komentar baris (PHP `//`, HTML `<!-- -->`) |
| `Shift+Alt+↓` | Duplikat baris ke bawah |
| `Alt+↑` / `Alt+↓` | Pindahkan baris ke atas / ke bawah |
| `Ctrl+Shift+K` | Hapus seluruh baris |
| `Ctrl+D` | Pilih kata berikutnya (ulangi untuk pilih banyak → ketik = ganti semua) |
| `Ctrl+Alt+↓` | Tambah kursor di baris bawah (multi-kursor) |
| `F2` | Rename variabel/fungsi di semua tempat sekaligus |
| `Shift+Alt+F` | Format dokumen otomatis |
| `Ctrl+H` | Cari & ganti di file |
| `Ctrl+F` | Cari di file |
| `Ctrl+Z` / `Ctrl+Shift+Z` | Undo / Redo |

### Saat mengetik (IntelliSense / saran kode)

| Shortcut | Fungsi |
|---|---|
| `Ctrl+Space` | Munculkan saran kode |
| `Tab` / `Enter` | Terima saran yang sedang disorot |
| `Esc` | Tutup saran |

---

## 2. HTML — Shortcut

### ✨ EMMET — ketik singkatan lalu tekan `Tab` (HTML jadi instan!)

> **Setelan penting** (sekali saja): buka Settings → cari `emmet.triggerExpansionOnTab` → aktifkan.
> Kalau Emmet mati di file `.blade.php`: Settings → cari `emmet.includeLanguages` → tambah `"blade": "html"`.

**Scaffold halaman:**

| Ketik + Tab | Hasil |
|---|---|
| `!` | HTML5 lengkap (doctype + head + meta + body) |
| `html:5` | sama dengan `!` |

**Elemen, kelas, id:**

| Ketik + Tab | Hasil |
|---|---|
| `div` | `<div></div>` |
| `.container` | `<div class="container"></div>` |
| `#main` | `<div id="main"></div>` |
| `button.btn.btn-success` | `<button class="btn btn-success"></button>` |
| `input:text` · `input:number` · `input:date` · `input:password` | input sesuai tipe |
| `a[href="#"]` | `<a href="#"></a>` |
| `table.table.table-striped` | `<table class="table table-striped"></table>` |
| `script:src` | `<script src=""></script>` |
| `select>option*3` | dropdown 3 opsi |

**Operator Emmet:**

- `>` = anak (nested) · `+` = saudara (sejajar) · `*n` = ulangi n kali
- `.` = kelas · `#` = id · `[attr=x]` = atribut

| Ketik + Tab | Hasil |
|---|---|
| `div.mb-3>label+input.form-control` | div berisi label + input (sejajar) |
| `ul>li*5` | daftar 5 item |
| `div.row.g-2>.col-md-2*6` | 6 kolom (baris form pilih item transaksi) |
| `table>thead>tr>th*6+tbody#cartBody>tr*3>td*6` | tabel keranjang 6 kolom, 3 baris |
| `form.form>input.form-control*2+button.btn` | form dengan 2 input + tombol |

**Contoh nyata — form tanggal di `create.blade.php`:**

Ketik lalu `Tab`:
```
div.mb-3>label[for=tanggal]+input.form-control#tanggal[type=date]
```
Hasilnya:
```html
<div class="mb-3">
    <label for="tanggal"></label>
    <input class="form-control" id="tanggal" type="date">
</div>
```

### Struktur halaman kosong

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Judul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-3"> ... </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</body>
</html>
```

### Form

```html
<form action="/items" method="POST">
    <label for="nama">Nama:</label>
    <input type="text" class="form-control" id="nama" name="nama" placeholder="..." required>
    <select name="kategori"><option value="1">A</option></select>
    <textarea name="ket" rows="3"></textarea>
    <button type="submit" class="btn btn-primary">Kirim</button>
</form>
```

### Tipe input yang sering dipakai

| Tipe | Fungsi |
|---|---|
| `type="text"` | teks bebas |
| `type="number"` | angka (ada panah ↑↓) |
| `type="date"` | pemilih tanggal → value `2026-11-03` |
| `type="password"` | kata sandi |
| `type="hidden"` | nilai tersembunyi (biasanya `_token`) |
| `readonly` | terlihat, tidak bisa diedit |
| `disabled` | abu-abu, tidak bisa diklik |

### Tabel

```html
<table class="table table-striped">
  <thead><tr><th>Judul</th></tr></thead>
  <tbody><tr><td>Isi</td></tr></tbody>
</table>
```

### Atribut penting

- `id` → untuk JS/jQuery (`#id`) — **unik**
- `name` → yang dikirim ke server saat form submit
- `class` → untuk CSS/Bootstrap
- `colspan="6"` → sel melebar menutupi 6 kolom (baris "data kosong")
- `data-bs-toggle="modal" data-bs-target="#modalId"` → membuka modal Bootstrap
- `data-bs-dismiss="modal"` → menutup modal
- `onclick="fungsi(...)"` → menjalankan JS saat diklik

### Bootstrap 5 kelas favorit

```
Layout : container, mt-3 mb-3, row g-2, col-md-2/3/6, text-end, text-center, d-flex justify-content-between
Tombol : btn btn-primary / success / danger / warning / secondary, btn-sm, w-100
Input  : form-control, form-label, mb-3
Tabel  : table, table-striped, table-bordered
Alert  : alert alert-success / danger, alert-dismissible fade show
Modal  : modal fade → modal-dialog modal-lg → modal-content → modal-header/body/footer
Badge  : badge bg-info
```

---

## 3. PHP — Shortcut

### Dasar

```php
$nama = "Budi";                    // variabel (diawali $)
$umur = 20;
$aktif = true;
$a = 5 + 3;                        // 8
echo "Halo $nama";                 // tampilkan
$x = null;                         // kosong

// Komentar
// satu baris
/* multi
   baris */
```

### Array

```php
$angka = [10, 20, 30];             // array index (0,1,2)
$ orang = ['nama' => 'Budi', 'umur' => 20];   // assoc
echo $angka[0];                    // 10
$angka[] = 40;                     // tambah di akhir
count($angka);                     // jumlah elemen
```

### Loop

```php
foreach ($daftar as $item) { echo $item; }
foreach ($daftar as $i => $item) { echo $i; }   // dapat index-nya
for ($i = 1; $i <= 10; $i++) { ... }
```

### Fungsi

```php
function hitung($a, $b) {
    return $a + $b;
}
$total = hitung(5, 3);             // 8
```

### String & Number (paling sering muncul)

```php
strlen("abc")            // 3
strtoupper("budi")       // "BUDI"
strtolower("BUDI")       // "budi"
trim("  budi  ")         // "budi"  (hapus spasi awal/akhir)
str_replace("a","o","bapa") // "bopo"
explode(",", "a,b,c")    // ["a","b","c"]  → pecah jadi array
implode(", ", ["a","b"]) // "a, b"         → gabung array jadi string
number_format(1500000, 0, ',', '.')  // "1.500.000"  ← FORMAT RUPIAH
date('Y-m-d')            // "2026-11-03"
date('d-m-Y H:i')        // "03-11-2026 14:30"
strtotime("2026-11-03")   // timestamp (untuk konversi tanggal)
```

### Superglobal (data dari user)

```php
$_GET['nama']            // dari URL ?nama=budi
$_POST['nama']           // dari form POST
$_REQUEST                // GET + POST
```

### Di proyek Laravel, data masuk lewat Request:

```php
public function store(Request $request)
{
    $request->nama;                    // ambil 1 field
    $request->all();                   // semua field (array)
}
```

### Array shape (PHPDoc, gaya proyek ini)

```php
/**
 * @param array<int, array{id: int, qty: int}> $items
 */
```

---

## 4. LARAVEL — Shortcut

### Artisan (ketik di terminal)

```bash
php artisan serve                      # jalanin server localhost:8000
php artisan make:controller NamaController --no-interaction
php artisan make:model Nama -m         # model + migration
php artisan migrate                    # jalankan migration
php artisan route:list                 # lihat semua route
php artisan tinker                     # konsol PHP interaktif
php artisan view:clear                 # bersihkan cache view
php artisan config:clear
vendor/bin/pint --dirty --format agent # format kode PHP
```

### Route (routes/web.php)

```php
use App\Http\Controllers\ItemController;

Route::get('/items', [ItemController::class, 'index']);           // tanpa nama
Route::get('/items', ...)->name('items.index');                   // dengan nama
Route::post('/items', ...);   Route::put(...);   Route::delete(...);
Route::get('/show/{id}', [C::class, 'show'])->name('x.show');     // parameter
```

**3 cara buat link di view:**

```php
route('transactions.index')        // dari nama route  → /transactions
url('/transactions')               // dari path        → http://localhost/.../transactions
href="/transactions"               // path absolut     → HATI-HATI kalau app di subdirektori!
```

> ⚠️ Proyek ini dijalankan di subdirektori `http://localhost/pem-web-lanjut/uts/latihan005`
> → pakai `route()` atau `url()`, **jangan** `href="/..."` polos (bisa 404).

### Controller — kerangka CRUD (pola proyek ini, pakai Query Builder)

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    // LIST
    public function index()
    {
        $items = DB::table('items')->get();
        return view('items.index', ['items' => $items]);
    }

    // CREATE (dipanggil AJAX, balas JSON)
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        DB::table('items')->insert([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Berhasil!']);
    }

    // READ satu
    public function show($id)
    {
        $item = DB::table('items')->where('id', $id)->first();
        if (! $item) abort(404, 'Tidak ditemukan');
        return view('items.show', ['item' => $item]);
    }

    // UPDATE
    public function update(Request $request)
    {
        DB::table('items')->where('id', $request->id)->update([
            'name' => $request->name,
            'updated_at' => now(),
        ]);
        return response()->json(['status' => true, 'message' => 'Diperbarui!']);
    }

    // DELETE
    public function destroy(Request $request)
    {
        DB::table('items')->where('id', $request->id)->delete();
        return response()->json(['status' => true, 'message' => 'Dihapus!']);
    }
}
```

> Ganti `compact('a','b')` → `['a' => $a, 'b' => $b]` (permintaan dosen).

### Validation (kunci nilai!)

```php
$request->validate([
    'tanggal'  => 'required|date',
    'keterangan' => 'nullable|string|max:255',   // boleh kosong
    'items'    => 'required|array|min:1',
    'items.*.id'   => 'required|exists:items,id',   // * = setiap elemen array
    'items.*.qty'  => 'required|numeric|min:1',
]);
// Kalau gagal → otomatis redirect balik + error (untuk form biasa)
// Untuk AJAX → pakai Validator::make() dan balas 422:
$validator = Validator::make($request->all(), [...]);
if ($validator->fails()) {
    return response()->json(['errors' => $validator->errors()], 422);
}
```

### Response

```php
return view('nama.view', ['x' => $x]);                    // render blade
return response()->json(['status' => 'success'], 200);    // balasan JSON
abort(404, 'pesan');                                      // halaman 404
```

### Query Builder (DB::table) — pola di proyek ini

```php
DB::table('items')->get();                          // SELECT * (koleksi)
DB::table('items')->where('id', $id)->first();      // SELECT ... LIMIT 1 (objek)
DB::table('items')->where('stock', '>', 0)->get();
DB::table('items')->orderBy('name', 'asc')->get();
DB::table('items')->count();                        // SELECT COUNT(*)

// JOIN (dipakai di show & rekapDetail)
DB::table('transaction_details')
    ->join('items', 'transaction_details.item_id', '=', 'items.id')
    ->select('transaction_details.*', 'items.name as item_name')
    ->where('transaction_details.transaction_id', $id)
    ->get();

// INSERT (kembalikan id baru → dipakai untuk transaksi)
$id = DB::table('transactions')->insertGetId([...]);
DB::table('items')->insert([...]);

// UPDATE / DELETE / decrement stok
DB::table('items')->where('id', $id)->update(['name' => 'X', 'updated_at' => now()]);
DB::table('items')->where('id', $id)->delete();
DB::table('items')->where('id', $id)->decrement('stock', $qty);   // stok -= qty

// TRANSACTION (wajib untuk simpan 2 tabel sekaligus)
DB::beginTransaction();
try {
    // ... insert ...
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    return response()->json(['message' => $e->getMessage()], 500);
}
```

### Blade (template PHP di view)

```php
{{ $variabel }}                          // echo (auto-escape, aman XSS)
{!! $html !!}                            // echo mentah (hati-hati)
{{ number_format($harga, 0, ',', '.') }} // Rp 1.500.000
{{ date('Y-m-d') }}                      // tanggal hari ini

@if ($x == 1) ... @elseif ... @else ... @endif
@unless($x) ... @endunless
@isset($x) ... @endisset

@for ($i = 1; $i <= 10; $i++) ... @endfor
@foreach ($items as $i => $item) ... @endforeach

@forelse ($items as $item)
    <tr>...</tr>
@empty
    <tr><td>Tidak ada data</td></tr>
@endforelse

@csrf                                   // <input type="hidden" name="_token">
@method('PUT')                          // spoofing method untuk form biasa
```

---

## 5. AJAX + jQuery (paling sering dipakai di proyek ini)

### Selector & aksi dasar

```js
$("#id").val()                 // ambil isi input
$("#id").val("baru")           // set isi input
$("#id").text() / .text("x")   // isi tag (teks)
$("#id").html() / .html("<b>x")// isi tag (HTML)
$("#id").prop("disabled", true)// set property
$("#id").show() / .hide() / .toggle(cond)
$("#id").click(function(){})   // event klik
$("#id").on("input", function(){})
$("meta[name='csrf-token']").attr("content")   // ambil token dari <meta>
$(this).val()                  // input yang sedang di-handle
```

### Meta CSRF (WAJIB ada di <head> halaman yang pakai AJAX)

```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### Pola 1 — AJAX + FormData + _token (dipakai di items/index.blade.php)

```js
$("#save").click(function() {
    var formData = new FormData();
    formData.append('name', $("#name").val());
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    $.ajax({
        type: 'POST',
        url: 'items',
        data: formData,
        processData: false,   // cegah jQuery ubah FormData jadi string
        contentType: false,   // biarkan browser set header multipart
        success: function(response) { alert('Berhasil!'); },
        error: function() { alert('Gagal!'); }
    });
});
```

### Pola 2 — AJAX + header X-CSRF-TOKEN (dipakai di transactions/create)

```js
$.ajax({
    type: "POST",
    url: "/transactions",
    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
    data: {
        tanggal: $("#tanggal").val(),
        keterangan: $("#keterangan").val(),
        items: cart        // array objek → Laravel baca jadi items[0][id], items[0][qty]...
    },
    success: function() { alert("Berhasil!"); },
    error: function() { alert("Gagal menyimpan!"); }
});
```

> jQuery otomatis mengubah `{ items: [{id:1, qty:2}] }` jadi `items[0][id]=1&items[0][qty]=2`
> → **tidak perlu loop FormData manual**.

### PUT / DELETE via AJAX

```js
$.ajax({ type: 'PUT',  url: 'items', data: data, ... });   // update
$.ajax({ type: 'DELETE', url: 'items', data: data, ... }); // hapus
// data tetap perlu _token (atau header X-CSRF-TOKEN)
```

---

## 6. FORMAT ANGKA (biar tidak manual)

```php
// PHP (Blade)
number_format(1500000, 0, ',', '.')   // → "1.500.000"
"Rp " . number_format($total, 0, ',', '.')
```

```js
// JavaScript
(1500000).toLocaleString('id-ID')     // → "1.500.000"
"Rp " + total.toLocaleString('id-ID')
```

> Simpan angka mentah di database/variabel — format **hanya saat menampilkan**.

---

## 7. ERROR UMUM & SOLUSI (pengalaman proyek ini)

| Gejala | Penyebab | Solusi |
|---|---|---|
| **419 Page Expired** | Token CSRF tidak terkirim | Tambah `headers: {"X-CSRF-TOKEN": $('meta...').attr("content")}` atau `formData.append('_token', ...)` |
| **404 padahal route ada** | App jalan di subdirektori, link `/xxx` terlalu atas | Pakai `route()` / `url('/xxx')` |
| **"Route [x] not defined"** | Nama route salah atau belum didaftarkan | Cek `php artisan route:list` |
| **500 tapi log kosong** | Error di view (properti tidak ada) | Cek `storage/logs/laravel.log` |
| **422 + errors JSON** | Validasi gagal — **bukan bug**, data tidak jadi masuk | Baca `errors` di balasan |
| **Undefined property: stdClass::$x** | Query tidak select kolom itu / kolom tidak ada | Tambah `select(...)` atau cek migrasi |
| **Angka tampil `1500000`** | Lupa format | `number_format` / `toLocaleString` |
| **Syntax error di blade** | Kurang `@endforeach` / `@endif` | Cek pasangan tiap `@` |

---

## 8. CHECKLIST UTS (kerjakan berurutan)

1. `php artisan serve` → buka `http://localhost:8000` (atau URL subdirektori proyek)
2. Buat route dulu di `routes/web.php` → `php artisan route:list` untuk verifikasi
3. Buat method di Controller → `return view(..., ['nama' => $var])`
4. Buat view Blade → terima dengan `{{ $nama }}` + `@foreach`
5. Untuk simpan data: tambah `@csrf` (form biasa) **atau** header `_token` (AJAX)
6. Validasi input sebelum insert (`$request->validate` atau `Validator::make`)
7. Simpan 2+ tabel → bungkus `beginTransaction / commit / rollBack`
8. Cek error → `storage/logs/laravel.log`
9. Format angka → `number_format` (PHP) / `toLocaleString` (JS)
10. Selesai → `vendor/bin/pint --dirty --format agent` biar rapi

---

## 9. ATURAN CODING YANG DIMINTA DOSEN

- ❌ Tidak pakai `compact('a', 'b')` → ✅ pakai `['a' => $a, 'b' => $b]`
- ✅ Selalu pakai `route()` atau `url()` untuk link (bukan path absolut manual)
- ✅ Kurung wajib `{}` untuk if/for meskipun 1 baris (PHP)
- ✅ Tipe balik & parameter eksplisit: `function hitung(int $a): int`
- ✅ Komentar pakai `//` atau blok `/** ... */`
