<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Belanja Sederhana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f2f2f2;
            padding: 20px;
        }
        .card {
            border-radius: 8px;
        }
        table th, table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="text-center mb-4">Kalkulator Belanja Sederhana</h3>

    <div class="row">
        <!-- Form Input -->
        <div class="col-md-4">
            <div class="card p-3 mb-3">
                <h5>Tambah Item</h5>

                <div class="mb-2">
                    <label>Nama Item</label>
                    <input type="text" id="nama" class="form-control">
                </div>

                <div class="mb-2">
                    <label>Qty</label>
                    <input type="number" id="qty" class="form-control" min="1">
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" id="harga" class="form-control" min="100">
                </div>

                <button class="btn btn-primary w-100" onclick="tambahItem()">Tambah</button>
            </div>

            <div class="card p-3">
                <h6>Info Diskon</h6>
                <p>Diskon 10% untuk total belanja di atas <b>Rp 500.000</b></p>
            </div>
        </div>

        <!-- Tabel Item -->
        <div class="col-md-8">
            <div class="card p-3 mb-3">
                <h5>Daftar Belanja</h5>

                <table class="table table-bordered mt-2">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBody">
                        <tr>
                            <td colspan="6" class="text-center">Belum ada item</td>
                        </tr>
                    </tbody>
                </table>

                <button class="btn btn-danger btn-sm" onclick="hapusSemua()">Hapus Semua</button>
            </div>

            <!-- Ringkasan -->
            <div class="card p-3">
                <h5>Ringkasan</h5>

                <p>Total Belanja : <b id="total">Rp 0</b></p>
                <p>Diskon : <b id="diskon">Rp 0</b></p>
                <p>Total Bayar : <b id="totalBayar">Rp 0</b></p>

                <button class="btn btn-success w-100" onclick="hitung()">Hitung Total</button>
            </div>
        </div>

    </div>
</div>


<script>
// Array untuk menyimpan item (versi sederhana)
let daftar = [];

// Fungsi tambah item
function tambahItem() {
    let nama = document.getElementById("nama").value;
    let qty  = document.getElementById("qty").value;
    let harga = document.getElementById("harga").value;

    if (nama === "" || qty === "" || harga === "") {
        alert("Semua field harus diisi!");
        return;
    }

    let item = {
        nama: nama,
        qty: parseInt(qty),
        harga: parseInt(harga)
    };

    daftar.push(item);
    tampilkanData();

    // reset input
    document.getElementById("nama").value = "";
    document.getElementById("qty").value = "";
    document.getElementById("harga").value = "";
}

// Tampilkan ke tabel
function tampilkanData() {
    let tabel = document.getElementById("tabelBody");
    tabel.innerHTML = "";

    if (daftar.length === 0) {
        tabel.innerHTML = `<tr><td colspan="6" class="text-center">Belum ada item</td></tr>`;
        return;
    }

    daftar.forEach((item, index) => {
        let subtotal = item.qty * item.harga;

        tabel.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.nama}</td>
                <td>${item.qty}</td>
                <td>Rp ${item.harga.toLocaleString("id-ID")}</td>
                <td>Rp ${subtotal.toLocaleString("id-ID")}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="hapusItem(${index})">Hapus</button>
                </td>
            </tr>
        `;
    });
}


// Hapus satu item
function hapusItem(i) {
    daftar.splice(i, 1);
    tampilkanData();
}

// Hapus semua item
function hapusSemua() {
    daftar = [];
    tampilkanData();
    hitung();
}

// Hitung total
function hitung() {
    let total = 0;

    daftar.forEach(item => {
        total += item.qty * item.harga;
    });

    let diskon = 0;
    if (total > 500000) {
        diskon = total * 0.10;
    }

    let totalBayar = total - diskon;

    document.getElementById("total").innerText = "Rp " + total.toLocaleString("id-ID");
document.getElementById("diskon").innerText = "Rp " + diskon.toLocaleString("id-ID");
document.getElementById("totalBayar").innerText = "Rp " + totalBayar.toLocaleString("id-ID");

}

</script>

</body>
</html>
