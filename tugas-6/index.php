<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Penjualan Januari–Juni</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="text-center mb-4">Grafik Penjualan Januari – Juni</h3>

    <div class="card shadow-sm p-3 mb-4">
        <canvas id="lineChart"></canvas>
    </div>

    <div class="card shadow-sm p-3">
        <h5 class="mb-3">Tabel Data Penjualan</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Bulan</th>
                    <th>Jumlah Penjualan</th>
                </tr>
            </thead>
            <tbody id="tableBody"></tbody>
        </table>
    </div>
</div>

<script>
    // Data Penjualan
    const bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni"];
    const penjualan = [120, 150, 180, 160, 200, 250];

    // ------------------ Grafik Line Chart ------------------ //
    const ctx = document.getElementById("lineChart").getContext("2d");

    new Chart(ctx, {
        type: "line",
        data: {
            labels: bulan,
            datasets: [{
                label: "Penjualan",
                data: penjualan,
                borderWidth: 2,
                borderColor: "blue",
                backgroundColor: "rgba(0, 123, 255, 0.2)",
                tension: 0.3,
                pointRadius: 5,
                pointBackgroundColor: "blue"
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // ------------------ Tampilkan Data ke Tabel ------------------ //
    const tableBody = document.getElementById("tableBody");

    bulan.forEach((b, i) => {
        tableBody.innerHTML += `
            <tr>
                <td>${b}</td>
                <td>${penjualan[i]}</td>
            </tr>
        `;
    });
</script>

</body>
</html>
