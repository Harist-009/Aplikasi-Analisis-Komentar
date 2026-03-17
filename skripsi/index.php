<?php
include 'config.php';
include 'navbar.php';
include 'sidebar.php'; // Pindah ke bagian body bawah agar layout stabil
include 'auth_check.php';
// Ambil data untuk grafik
$query1 = $conn->query("SELECT kategori, COUNT(*) AS total FROM komentar GROUP BY kategori ORDER BY total DESC");
$kategoriLabels = [];
$kategoriTotal = [];
while ($row = $query1->fetch_assoc()) {
    $kategoriLabels[] = $row['kategori'];
    $kategoriTotal[] = $row['total'];
}

$tanggalResult = $conn->query("SELECT DISTINCT DATE(tanggal) as tgl FROM komentar ORDER BY tgl ASC");
$tanggalList = [];
while ($row = $tanggalResult->fetch_assoc()) {
    $tanggalList[] = $row['tgl'];
}

$kategoriResult = $conn->query("SELECT DISTINCT kategori FROM komentar ORDER BY kategori ASC");
$kategoriList = [];
while ($row = $kategoriResult->fetch_assoc()) {
    $kategoriList[] = $row['kategori'];
}

$kategoriPerTanggal = [];
foreach ($kategoriList as $kategori) {
    $dataPerKategori = [];
    foreach ($tanggalList as $tgl) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM komentar WHERE kategori = ? AND DATE(tanggal) = ?");
        $stmt->bind_param("ss", $kategori, $tgl);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $dataPerKategori[] = (int)$result['total'];
    }
    $kategoriPerTanggal[] = [
        "label" => $kategori,
        "data" => $dataPerKategori,
        "fill" => false
    ];
}

$totalKomentarQuery = $conn->query("SELECT COUNT(*) AS total FROM komentar");
$totalKomentar = $totalKomentarQuery->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Komentar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { padding-top: 56px; font-family: 'Segoe UI', sans-serif; }
    .main-content {
      margin-left: 240px;
      padding: 20px;
    }
    .chart-container {
      margin-bottom: 30px;
    }
  </style>
</head>
<body>

<!-- Navbar -->


<!-- Sidebar -->
<?php include 'sidebar.php'; ?>

<!-- Konten Utama -->
<div class="main-content">
  <h3>Dashboard Komentar</h3>

  <!-- Card Total Komentar -->
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card border-primary">
        <div class="card-body text-center">
          <h5 class="card-title">Total Komentar</h5>
          <h2 class="card-text"><?= $totalKomentar; ?></h2>
        </div>
      </div>
    </div>
  </div>

  <!-- Grafik -->
  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header text-center">Jumlah Komentar per Kategori</div>
        <div class="card-body">
          <canvas id="kategoriChart" height="300"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header text-center">Jumlah Kategori Komentar per Tanggal</div>
        <div class="card-body">
          <canvas id="tanggalKategoriChart" height="300"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Script Chart.js -->
<script>
const kategoriLabels = <?= json_encode($kategoriLabels); ?>;
const kategoriData = <?= json_encode($kategoriTotal); ?>;
const tanggalLabels = <?= json_encode($tanggalList); ?>;
const kategoriLineDatasets = <?= json_encode($kategoriPerTanggal); ?>;

function generateColors(count) {
  const colors = [];
  for (let i = 0; i < count; i++) {
    const r = Math.floor(Math.random() * 200);
    const g = Math.floor(Math.random() * 200);
    const b = Math.floor(Math.random() * 200);
    colors.push(`rgba(${r}, ${g}, ${b}, 0.7)`);
  }
  return colors;
}
const backgroundColors = generateColors(kategoriLabels.length);
const borderColors = backgroundColors.map(c => c.replace('0.7', '1'));

// Bar Chart
const ctx1 = document.getElementById('kategoriChart').getContext('2d');
new Chart(ctx1, {
  type: 'bar',
  data: {
    labels: kategoriLabels,
    datasets: [{
      label: 'Total Komentar',
      data: kategoriData,
      backgroundColor: backgroundColors,
      borderColor: borderColors,
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: true, position: 'bottom' }
    },
    scales: {
      y: { beginAtZero: true }
    }
  }
});

// Line Chart
const ctx2 = document.getElementById('tanggalKategoriChart').getContext('2d');
new Chart(ctx2, {
  type: 'line',
  data: {
    labels: tanggalLabels,
    datasets: kategoriLineDatasets
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: true, position: 'bottom' }
    },
    scales: {
      y: { beginAtZero: true }
    }
  }
});
</script>

</body>
</html>
