<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
    {{-- Emmet: .container.mt-3>h2+... --}}
    <div class="container mt-3">
        <h2>Form Transaksi</h2>
        {{-- Emmet: (.mb-3>label[for]+input.form-control)*2 --}}
        <!-- Input Tanggal & Keterangan -->
        <div class="mb-3">
            <label for="tanggal">Tanggal:</label>
            <input type="date" class="form-control" id="tanggal" value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label for="keterangan">Keterangan:</label>
            <input type="text" class="form-control" id="keterangan">
        </div>

        {{-- Emmet: .mb-3>.row.g-2>.col-md-${input}+... --}}
        <!-- Input Pilih Item Sementara -->
        <div class="mb-3">
            <div class="row g-2">
                <div class="col-md-2">
                    <input type="text" class="form-control" id="id_item" data-bs-toggle="modal"
                        data-bs-target="#itemModal" readonly>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" id="name_item" readonly>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" id="price_item" readonly>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control text-end" id="qty_item" value="1" min="1">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control text-end" id="subtotal_item" value="0" readonly>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-success" id="btnAddCart">+</button>
                </div>
            </div>
        </div>

        {{-- Emmet: table.table.table-striped#cartTable --}}
        {{-- Header: thead>tr>th*6 --}}
        {{-- Body: tbody#cartBody>tr#emptyCartRow>td // colspan="6"--}}
        {{-- Foot: tfoot>tr>th*2 --}}

        <!-- Tabel Keranjang Transaksi -->
        <table class="table table-striped" id="cartTable">
            <thead>
                <tr>
                    <th>Aksi</th>
                    <th>No</th>
                    <th>Nama Item</th>
                    <th>Harga (Rp)</th>
                    <th>Qty</th>
                    <th>Subtotal (Rp)</th>
                </tr>
            </thead>

            tbody#cartBody>tr#emptyCartRow>td 
            <tbody id="cartBody">
                <tr id="emptyCartRow">
                    <td colspan="6">
                        Belum ada item dipilih. Klik ID Item di atas.
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Grand Total (Rp):</th>
                    <th id="grandTotalText">0</th>
                </tr>
            </tfoot>
        </table>

        {{-- Emmet: .text-end>button.btn.btn-primary#btnSubmitTransaction --}}
        <!-- Tombol Simpan -->
        <div class="text-end">
            <button type="button" class="btn btn-primary" id="btnSubmitTransaction" disabled>Simpan Transaksi</button>
        </div>
    </div>

    {{-- Emmet: .modal.fade#itemModal>.modal-dialog.modal-lg>.modal-content --}}
    <!-- MODAL PILIH ITEM -->
    <div class="modal fade" id="itemModal" aria-labelledby="itemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                    {{-- Emmet: .modal-header>h5.modal-title#itemModalLabel+button.btn-close --}}
                    <div class="modal-header">
                        <h5 class="modal-title" id="itemModalLabel">Pilih Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    {{-- Emmet: .modal-body>(.mb-3>input.form-control#searchItemInput)+table.table.table-striped#itemTable --}}
                    <div class="modal-body">
                        <!-- Input Pencarian -->
                    <div class="mb-3">
                        <input type="text" class="form-control" id="searchItemInput">
                    </div>

                    {{-- Emmet: table.table.table-striped#itemTable>thead>tr>th*5--}}
                    {{-- Emmet: tbody#itemListBody>tr>td*5--}}

                
                    <!-- Tabel Daftar Barang -->
                    <table class="table table-striped" id="itemTable">
                        <thead>
                            <tr>
                                <th>Aksi</th>
                                <th>ID</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody id="itemListBody">
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-dismiss="modal"
                                            onclick="pilihan('{{ $item->id }}', '{{ addslashes($item->name) }}',{{ $item->price }})">Pilih</button>
                                    </td>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>{{ $item->stock }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi memasukkan item yang dipilih dari modal ke form
        function pilihan(id, name, price) {
            $("#id_item").val(id);
            $("#name_item").val(name);
            $("#price_item").val(price);
            $("#qty_item").val(1);
            $("#subtotal_item").val(price);
        }
        let cart = [];
        $(document).ready(function() {
            // Hitung otomatis subtotal saat qty diubah
            $("#qty_item").on("input change", function() {
                $("#subtotal_item").val((parseInt($(this).val()) || 0) * (parseFloat($("#price_item").val()) || 0));
            });
            // Pencarian Barang di Modal
            $("#searchItemInput").on("keyup", function() {
                let value = $(this).val().toLowerCase();
                $("#itemListBody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
            // Tambahkan Barang ke Keranjang (+)
            $("#btnAddCart").click(function() {
                let id = $("#id_item").val();
                let qty = parseInt($("#qty_item").val()) || 0;
                let price = parseFloat($("#price_item").val());
                // Jika barang sudah ada di keranjang, qty-nya ditambah
                let item = cart.find(i => i.id == id);
                if (item) item.qty += qty;
                else cart.push({ id: id, name: $("#name_item").val(), price: price, qty: qty });
                // Reset input item
                $("#id_item, #name_item, #price_item").val("");
                $("#qty_item").val(1);
                $("#subtotal_item").val(0);
                renderCart();
            });
            // Fungsi Render Tabel Keranjang & Hitung Grand Total
            function renderCart() {
                $(".cart-row").remove();
                let grandTotal = 0;
                cart.forEach((item, index) => {
                    let subtotal = item.qty * item.price;
                    grandTotal += subtotal;
                    $("#cartBody").append(
                        '<tr class="cart-row">' +
                        '<td><button class="btn btn-danger btn-sm" onclick="removeFromCart(' + index + ')">Hapus</button></td>' +
                        '<td>' + (index + 1) + '</td>' +
                        '<td>' + item.name + '</td>' +
                        '<td>Rp ' + item.price.toLocaleString('id-ID') + '</td>' +
                        '<td>' + item.qty + '</td>' +
                        '<td>Rp ' + subtotal.toLocaleString('id-ID') + '</td>' +
                        '</tr>'
                    );
                });
                $("#emptyCartRow").toggle(cart.length == 0);
                $("#grandTotalText").text(cart.length ? "Rp " + grandTotal.toLocaleString('id-ID') : "0");
                $("#btnSubmitTransaction").prop("disabled", cart.length == 0);
            }
            // Fungsi Hapus Barang dari Keranjang
            window.removeFromCart = function(index) {
                cart.splice(index, 1);
                renderCart();
            };
            // Simpan Transaksi via AJAX
            $("#btnSubmitTransaction").click(function() {
                if (cart.length == 0) return alert("Keranjang belanja kosong!");
                $.ajax({
                    url: "http://localhost/pem-web-lanjut/uts/latihan005/transactions",
                    type: "POST",
                    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                    data: {
                        tanggal: $("#tanggal").val(),
                        keterangan: $("#keterangan").val(),
                        items: cart
                    },
                    success: function() {
                        alert("Transaksi berhasil disimpan!");
                        window.location.href = "http://localhost/pem-web-lanjut/uts/latihan005/transactions";
                    },
                    error: function() {
                        alert("Gagal menyimpan transaksi!");
                    }
                });
            });
        });
    </script>
</body>

</html>
