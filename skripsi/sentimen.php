<?php
include 'config.php';
include 'sidebar.php';
// Ambil data sentimen dari database
$raw = $conn->query("SELECT sentimen, COUNT(*) as total FROM komentar GROUP BY sentimen");
$data_all = [];
while ($row = $raw->fetch_assoc()) {
    $label = $row['sentimen'] ?? 'Tidak Diketahui';
    $data_all[] = ['sentimen' => $label, 'jumlah' => (int)$row['total']];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Analisis Sentimen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & amCharts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>

  <style>
    body {
      padding-top: 56px;
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    } 
    .content {
      margin-left: 240px;
      padding: 30px;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(253, 7, 7, 0.08);
      padding: 30px;
      max-width: 760px;
      margin: auto;
    }
    #chartdiv {
      width: 100%;
      height: 400px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark fixed-top">
  <a class="navbar-brand" href="#">Analisis Sentimen</a>
</nav>

<!-- Main Content -->
<div class="content">
  <div class="card">
    <h4 class="mb-4 text-center">Analisis Sentimen Komentar</h4>
    <div id="chartdiv"></div>
  </div>
</div>

<!-- Chart Script -->
<script>
am5.ready(function() {
  var root = am5.Root.new("chartdiv");
  root.setThemes([am5themes_Animated.new(root)]);

  var chart = root.container.children.push(
    am5percent.PieChart.new(root, {
      layout: root.verticalLayout
    })
  );

  var series = chart.series.push(
    am5percent.PieSeries.new(root, {
      valueField: "jumlah",
      categoryField: "sentimen",
      legendLabelText: "{category}",
      legendValueText: "{value}"
    })
  );

  series.data.setAll(<?= json_encode($data_all); ?>);

  var legend = chart.children.push(
    am5.Legend.new(root, {
      centerX: am5.percent(50),
      x: am5.percent(50),
      layout: root.horizontalLayout
    })
  );
  legend.data.setAll(series.dataItems);

  series.appear(1000, 100);
  chart.appear(1000, 100);
});
</script>

</body>
</html>
