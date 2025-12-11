<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Nilai Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f4f4; padding: 20px; }
        .hasil-box {
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 5px solid #0d6efd;
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="text-center mb-4">Program Penilaian Ujian</h3>

    <div class="card">
        <div class="card-body">
            <label>Nilai Ujian 1</label>
            <input type="number" id="n1" class="form-control mb-2" placeholder="0 - 100">

            <label>Nilai Ujian 2</label>
            <input type="number" id="n2" class="form-control mb-2" placeholder="0 - 100">

            <label>Nilai Ujian 3</label>
            <input type="number" id="n3" class="form-control mb-3" placeholder="0 - 100">

            <button class="btn btn-primary w-100" onclick="hitung()">Hitung Nilai</button>
            <button class="btn btn-secondary w-100 mt-2" onclick="resetData()">Reset</button>
        </div>
    </div>

    <div id="hasil" class="hasil-box" style="display:none;">
        <p><strong>Rata-rata:</strong> <span id="rataText"></span></p>
        <p><strong>Predikat:</strong> <span id="predikatText"></span></p>
        <p><strong>Keterangan:</strong> <span id="ketText"></span></p>
        <p><strong>Status:</strong> <span id="statusText"></span></p>
    </div>
</div>

<script>
function hitung() {
    // ambil nilai dari input
    var a = parseFloat(document.getElementById("n1").value);
    var b = parseFloat(document.getElementById("n2").value);
    var c = parseFloat(document.getElementById("n3").value);

    // cek apakah kosong
    if (isNaN(a) || isNaN(b) || isNaN(c)) {
        alert("Semua nilai harus diisi!");
        return;
    }

    // cek rentang nilai
    if (a < 0 || a > 100 || b < 0 || b > 100 || c < 0 || c > 100) {
        alert("Nilai harus antara 0 sampai 100");
        return;
    }

    // hitung rata-rata
    var rata = (a + b + c) / 3;

    // tentukan predikat
    var predikat = "";
    var keterangan = "";
    if (rata >= 85) {
        predikat = "A";
        keterangan = "Sangat Baik";
    } else if (rata >= 70) {
        predikat = "B";
        keterangan = "Baik";
    } else if (rata >= 55) {
        predikat = "C";
        keterangan = "Cukup";
    } else {
        predikat = "D";
        keterangan = "Kurang";
    }

    // tentukan status
    var status = (rata >= 55) ? "LULUS" : "TIDAK LULUS";

    // tampilkan hasil
    document.getElementById("hasil").style.display = "block";
    document.getElementById("rataText").innerHTML = rata.toFixed(2);
    document.getElementById("predikatText").innerHTML = predikat;
    document.getElementById("ketText").innerHTML = keterangan;
    document.getElementById("statusText").innerHTML = status;
}

function resetData() {
    document.getElementById("n1").value = "";
    document.getElementById("n2").value = "";
    document.getElementById("n3").value = "";
    document.getElementById("hasil").style.display = "none";
}
</script>

</body>
</html>
