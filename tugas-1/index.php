<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            width: 60%;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        .highlight {
            background: #ffe28a;
            font-weight: bold;
        }

        .info-box {
            background: #eef6ff;
            border-left: 5px solid #007bff;
            padding: 10px;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Produk</h2>

    <div id="output"></div>

    <h3>Informasi Produk</h3>
    <div id="info" class="info-box"></div>
</div>

<script>
    // Array produk (static)
    const produkList = [
        { nama: "Mouse Wireless", harga: 75000, stok: 20 },
        { nama: "Keyboard Mechanical", harga: 350000, stok: 10 },
        { nama: "Flashdisk 64GB", harga: 120000, stok: 35 },
        { nama: "Monitor 24 Inch", harga: 1500000, stok: 5 },
        { nama: "Charger HP", harga: 50000, stok: 50 }
    ];

    // Urutkan berdasarkan harga (ASC)
    produkList.sort((a, b) => a.harga - b.harga);

    function tampilkanProduk() {
        let html = `
            <table>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
        `;

        produkList.forEach(p => {
            html += `
                <tr>
                    <td>${p.nama}</td>
                    <td>Rp ${p.harga.toLocaleString()}</td>
                    <td>${p.stok}</td>
                </tr>
            `;
        });

        html += "</table>";
        document.getElementById("output").innerHTML = html;

        tampilkanInfoProduk();
    }

    function tampilkanInfoProduk() {
        const termurah = produkList[0];
        const termahal = produkList[produkList.length - 1];

        document.getElementById("info").innerHTML = `
            <p><strong>Produk Termurah:</strong> ${termurah.nama} (Rp ${termurah.harga.toLocaleString()})</p>
            <p><strong>Produk Termahal:</strong> ${termahal.nama} (Rp ${termahal.harga.toLocaleString()})</p>
        `;
    }

    // Tampilkan saat halaman dibuka
    tampilkanProduk();
</script>

</body>
</html>
