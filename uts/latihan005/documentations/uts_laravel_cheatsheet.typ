#set page(
  paper: "a4",
  flipped: false,
  margin: (top: 1.5cm, bottom: 1.5cm, left: 1.5cm, right: 1.5cm),
  header: context {
    let page_num = counter(page).get().first()
    if page_num > 1 [
      #grid(
        columns: (1fr, 1fr),
        align(left)[#text(
          size: 8pt,
          fill: rgb("#64748b"),
          font: "Arial",
        )[*UTS Pemrograman Web Lanjut* — Cheat Sheet Template]],
        align(right)[#text(size: 8pt, fill: rgb("#64748b"), font: "Arial")[Page #page_num]],
      )
      #line(length: 100%, stroke: 0.4pt + rgb("#cbd5e1"))
    ]
  },
  footer: context {
    let page_num = counter(page).get().first()
    align(center)[#text(size: 8pt, fill: rgb("#94a3b8"))[- #page_num -]]
  },
)

#set text(
  font: "Arial",
  size: 9pt,
  fill: rgb("#1e293b"),
  lang: "id",
)

#set par(justify: true, leading: 0.55em)

// Custom styling functions
#let section-title(title, icon: "📌") = {
  v(10pt)
  rect(
    width: 100%,
    fill: rgb("#1e3a8a"),
    radius: 4pt,
    inset: (x: 10pt, y: 6pt),
  )[
    #text(fill: white, weight: "bold", size: 10.5pt)[#icon #h(4pt) #title]
  ]
  v(3pt)
}

#let sub-section(title) = {
  v(6pt)
  text(fill: rgb("#1e40af"), weight: "bold", size: 9.5pt)[▶ #title]
  v(2pt)
}

#let tip-box(body, title: "TIPS PENTING") = {
  rect(
    width: 100%,
    fill: rgb("#fef3c7"),
    stroke: (left: 3pt + rgb("#d97706")),
    radius: (right: 4pt),
    inset: (x: 8pt, y: 6pt),
  )[
    #text(weight: "bold", fill: rgb("#92400e"), size: 8.5pt)[⚡ #title: ]
    #text(fill: rgb("#78350f"), size: 8.5pt)[#body]
  ]
}

#let note-box(body, title: "CATATAN") = {
  rect(
    width: 100%,
    fill: rgb("#eff6ff"),
    stroke: (left: 3pt + rgb("#2563eb")),
    radius: (right: 4pt),
    inset: (x: 8pt, y: 6pt),
  )[
    #text(weight: "bold", fill: rgb("#1e40af"), size: 8.5pt)[ℹ️ #title: ]
    #text(fill: rgb("#1e3a8a"), size: 8.5pt)[#body]
  ]
}

#let warn-box(body, title: "PERINGATAN UJIAN") = {
  rect(
    width: 100%,
    fill: rgb("#fee2e2"),
    stroke: (left: 3pt + rgb("#dc2626")),
    radius: (right: 4pt),
    inset: (x: 8pt, y: 6pt),
  )[
    #text(weight: "bold", fill: rgb("#991b1b"), size: 8.5pt)[⚠️ #title: ]
    #text(fill: rgb("#7f1d1d"), size: 8.5pt)[#body]
  ]
}

// -------------------------------------------------------------
// HEADER TITLE
// -------------------------------------------------------------
#align(center)[
  #text(size: 17pt, weight: "bold", fill: rgb("#0f172a"))[CHEATSHEET UJIAN: LARAVEL FROM SCRATCH]

  #v(-4pt)
  #text(size: 10pt, weight: "medium", fill: rgb("#475569"))[
    Panduan Langkah Demi Langkah Pembuatan Proyek Web (*Laragon + MySQL / SQLite*)
  ]

  #v(2pt)
  #rect(fill: rgb("#f1f5f9"), radius: 4pt, inset: (x: 10pt, y: 4pt))[
    #text(size: 8pt, fill: rgb("#334155"))[
      *Target Proyek:* Latihan005 (Item & Transaksi) | *PHP:* 8.2/8.3 | *Laravel:* 11/12
    ]
  ]
]

#v(4pt)

// -------------------------------------------------------------
// BAGIAN 1: SETUP PROYEK & LARAGON
// -------------------------------------------------------------
#section-title("BAGIAN 1: SETUP AWAL & KONFIGURASI LARAGON", icon: "🚀")

Saat ujian, jika diminta membuat proyek Laravel dari nol di Laragon:

#sub-section("1.1 Pembuatan Proyek (Terminal / CMD di C:\\laragon\\www)")
```bash
composer create-project laravel/laravel my-app
cd C:\laragon\www\pem-web-lanjut\uts
composer create-project laravel/laravel latihan005
cd latihan005
```

#sub-section("1.2 Pindahkan index.php & .htaccess (Akses Tanpa /public)")
Secara default, Laravel dijalankan lewat folder `public/`. Agar bisa diakses langsung via URL Laragon seperti `http://localhost/pem-web-lanjut/uts/latihan005/`:
+ *Copy/Move* file `public/index.php` ke *root folder* proyek (`latihan005/index.php`).
+ *Copy/Move* file `public/.htaccess` ke *root folder* proyek (`latihan005/.htaccess`).
+ *Edit* file `index.php` di root untuk menyesuaikan path relatif:

#grid(
  columns: (1fr, 1fr),
  gutter: 10pt,
  [
    *Before*

    ```php
    // SEBELUM (di folder public):
    // require __DIR__.'/../vendor/autoload.php';
    // $app = require_once __DIR__.'/../bootstrap/app.php';

    ```
  ],
  [
    *After*
    ```php
      // SESUDAH (di folder root latihan005):
    if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
        require $maintenance;
    }
    require __DIR__.'/vendor/autoload.php';
    $app = require_once __DIR__.'/bootstrap/app.php';
    $app->handleRequest(Request::capture());
    ```
  ],
)
#warn-box(
  [
    Perhatikan path `__DIR__.'/vendor/autoload.php'` dan `__DIR__.'/bootstrap/app.php'`. Jangan sampai masih tertinggal `../` karena posisi file sudah berada di root!
  ],
  title: "Kunci Sukses Pindah index.php",
)

#v(3pt)
#sub-section("1.3 Konfigurasi .env (Database MySQL & SQLite)")

#grid(
  columns: (1fr, 1fr),
  gutter: 10pt,
  [
    *Opsi A: Menggunakan MySQL (Default Laragon)*
    ```ini
    APP_NAME=latihan005
    APP_ENV=local
    APP_KEY=base64:... (otomatis)
    APP_DEBUG=true
    APP_URL=http://localhost/pem-web-lanjut/uts/latihan005

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=latihan005
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    _Catatan: Buat database `latihan005` via HeidiSQL / phpMyAdmin terlebih dahulu._
  ],
  [
    *Opsi B: Menggunakan SQLite (Praktis & Mandiri)*
    ```ini
    APP_NAME=latihan005
    APP_ENV=local
    APP_DEBUG=true
    APP_URL=http://localhost/pem-web-lanjut/uts/latihan005

    DB_CONNECTION=sqlite
    # Kosongkan atau hapus baris DB_HOST, 
    # DB_PORT, DB_DATABASE, DB_USERNAME, dll
    ```
    _File database otomatis dicari di `database/database.sqlite`. Buat file kosong jika belum ada:_
    ```bash
    # PowerShell / Bash:
    type nul > database\database.sqlite
    ```
  ],
)

#v(3pt)
#sub-section("1.4 Generate Key & Migrasi Database")
```bash
php artisan key:generate
php artisan migrate
```
#pagebreak()
// -------------------------------------------------------------
// BAGIAN 2: MIGRATION & MODEL (SKEMA DATA)
// -------------------------------------------------------------
#section-title("BAGIAN 2: DATABASE MIGRATION & TABEL", icon: "🗄️")

Proyek ini membutuhkan 3 tabel utama: `items`, `transactions`, dan `transaction_details`.

#sub-section("2.1 Perintah Membuat Migration")
```bash
php artisan make:migration create_items_table
php artisan make:migration create_transaction_table
php artisan make:migration create_transaction_details_table
```

#sub-section("2.2 Isi File Migration")

#grid(
  columns: (1fr, 1fr),
  gutter: 8pt,
  [
    *1. create_items_table.php*
    ```php
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 12, 2);
        $table->integer('stock');
        $table->timestamps();
    });
    ```

    *2. create_transaction_table.php*
    ```php
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_number')->unique();
        $table->text('description')->nullable();
        $table->date('transaction_date');
        $table->decimal('total_amount', 12, 2);
        $table->timestamps();
    });
    ```
  ],
  [
    *3. create_transaction_details_table.php*
    ```php
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();

            // Foreign keys dengan cascade delete (opsional, disesuaikan kebutuhan)
            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->cascadeOnDelete();

            // Jika adal tabel 'items', akan menambahkan foreign key ke tabel tersebut
            $table->foreignId('item_id')
                ->constrained('items')
                ->cascadeOnDelete();

            $table->decimal('price', 12, 2);
            $table->integer('quantity');
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    ```
    #tip-box([
      Jalankan `php artisan migrate:fresh` jika ingin mereset dan mengulang migrasi dari awal tanpa sisa data lama.
    ])
  ],
)

// -------------------------------------------------------------
// BAGIAN 3: ROUTING (routes/web.php)
// -------------------------------------------------------------
#section-title("BAGIAN 3: ROUTING (routes/web.php)", icon: "🌐")

File routing: `C:\laragon\www\pem-web-lanjut\uts\latihan005\routes\web.php`

#sub-section("3.1 Kode Lengkap routes/web.php")
#raw(read("../routes/web.php"), lang: "php", block: true)

#pagebreak()
// -------------------------------------------------------------
// BAGIAN 4: CONTROLLERS (app/Http/Controllers)
// -------------------------------------------------------------
#section-title("BAGIAN 4: CONTROLLER (app/Http/Controllers)", icon: "⚙️")

Gunakan perintah Artisan untuk men-generate file controller:
```bash
php artisan make:controller ItemController
php artisan make:controller TransactionController
```

#sub-section("4.1 ItemController.php — CRUD Berbasis Query Builder & AJAX JSON")
Lokasi: `app/Http/Controllers/ItemController.php`

#raw(read("../app/Http/Controllers/ItemController.php"), lang: "php", block: true)

#pagebreak()

#sub-section("4.2 TransactionController.php — Form Transaksi & Database Transaction")
Lokasi: `app/Http/Controllers/TransactionController.php`

#raw(read("../app/Http/Controllers/TransactionController.php"), lang: "php", block: true)

#pagebreak()

// -------------------------------------------------------------
// BAGIAN 5: BLADE VIEWS (resources/views)
// -------------------------------------------------------------
#section-title("BAGIAN 5: BLADE VIEWS (resources/views)", icon: "🎨")

Struktur views:
```
resources/views/
├── items/
│   └── index.blade.php              ← Master Item (Tabel, Modal Tambah/Edit, AJAX)
└── transactions/
    ├── index.blade.php              ← Daftar Transaksi + Tombol Aksi
    ├── create.blade.php             ← Form Transaksi Dinamis Multi-Baris
    ├── show.blade.php               ← Nota / Detail Transaksi Tertentu
    └── rekapDetail.blade.php        ← Rekap Keseluruhan Item Terjual
```

#sub-section("5.1 items/index.blade.php — Master Item (CRUD AJAX & Modal)")
Lokasi: `resources/views/items/index.blade.php`

#raw(read("../resources/views/items/index.blade.php"), lang: "html", block: true)

#pagebreak()

#sub-section("5.2 transactions/index.blade.php — Daftar Transaksi Master")
Lokasi: `resources/views/transactions/index.blade.php`

#raw(read("../resources/views/transactions/index.blade.php"), lang: "html", block: true)

#pagebreak()

#sub-section("5.3 transactions/create.blade.php — Form Input Transaksi Dinamis Multi-Item")
Lokasi: `resources/views/transactions/create.blade.php`

#raw(read("../resources/views/transactions/create.blade.php"), lang: "html", block: true)


#sub-section("5.4 transactions/show.blade.php — Nota / Detail Transaksi")
Lokasi: `resources/views/transactions/show.blade.php`

#raw(read("../resources/views/transactions/show.blade.php"), lang: "html", block: true)


#sub-section("5.5 transactions/rekapDetail.blade.php — Rekapitulasi Detail Transaksi")
Lokasi: `resources/views/transactions/rekapDetail.blade.php`

#raw(read("../resources/views/transactions/rekapDetail.blade.php"), lang: "html", block: true)

#pagebreak()

// -------------------------------------------------------------
// BAGIAN 6: CHECKLIST & TROUBLESHOOTING
// -------------------------------------------------------------
#section-title("BAGIAN 6: CHECKLIST & TROUBLESHOOTING CEPAT", icon: "🛠️")

#grid(
  columns: (1fr, 1fr),
  gutter: 10pt,
  [
    *Checklist Langkah Ujian:*
    ```bash
    // SERVER
    php artisan serve -port=8000

    // CONTROLLER
    php artisan make:controller ItemController
    php artisan make:controller ItemController --resource
    php artisan make:controller ItemController --api
    php artisan make:controller Admin/ItemController

    // MIGRATION
    php artisan make:migration create_items_table
    php artisan make:migration create_items_table --create=items
    php artisan make:migration add_stock_to_items_table --table=items
    php artisan migrate
    php artisan migrate:rollback
    php artisan migrate:refresh
    php artisan migrate:fresh
    php artisan migrate:status

    // VIEW
    php artisan make:view items.index // Laravel 10+ (atau buat manual di resources/views/)

    // SEEDER & FACTORY
    php artisan make:seeder ItemSeeder
    php artisan make:factory ItemFactory
    php artisan db:seed
    php artisan db:seed --class=ItemSeeder

    // CLEAR CACHE
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear

    // OPTIMASI (PRODUCTION)
    php artisan optimize
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache

    // UTILITY
    php artisan route:list
    php artisan tinker

    ```
  ],
  [
    *Solusi Masalah Umum (Troubleshooting):*
    - *Error 419 Page Expired:* Tambahkan `@csrf` pada tag `<form>` atau kirim header `X-CSRF-TOKEN` pada AJAX request.
    - *Error 404 Not Found saat klik URL:* Pastikan modul Rewrite aktif di Apache Laragon dan file `.htaccess` sudah berada di root.
    - *Error Class/View Not Found:* Jalankan perintah `composer dump-autoload` di terminal.
    - *Error Access Denied Database:* Pastikan MySQL Laragon sudah di-start (Start All) dan user `root` tanpa password di `.env`.
    - *SQLite driver missing:* Pastikan ekstensi `pdo_sqlite` aktif di `php.ini` Laragon (klik kanan Laragon -> PHP -> Quick Settings -> pdo_sqlite).
  ],
)
