<?php
include 'config.php';
include 'sidebar.php';

$komentar = [];
$emojiCounts = [];
$result = $conn->query("SELECT komentar FROM komentar");
while ($row = $result->fetch_assoc()) {
  $komentar[] = $row['komentar'];

  // Ekstrak emoji dari komentar
  preg_match_all('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u', $row['komentar'], $matches);
  foreach ($matches[0] as $emoji) {
    if (!isset($emojiCounts[$emoji])) $emojiCounts[$emoji] = 0;
    $emojiCounts[$emoji]++;
  }
}
arsort($emojiCounts); // Urutkan berdasarkan jumlah
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Topic Analysis</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- amCharts 5 -->
  <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/wc.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      padding-top: 56px;
    }
    .content {
      margin-left: 240px;
      padding: 30px;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      background-color: #fff;
      padding: 30px;
    }
    .card h4 {
      font-weight: 600;
      margin-bottom: 24px;
      text-align: center;
    }
    #chartdiv {
      width: 100%;
      height: 500px;
    }
    .emoji-card {
      height: 500px;
      overflow-y: auto;
      font-size: 32px;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      gap: 12px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark fixed-top">
  <a class="navbar-brand" href="#">Topik Analisis</a>
</nav>

<!-- Main Content -->
<div class="content">
  <div class="row">
    <!-- WordCloud -->
    <div class="col-md-6">
      <div class="card">
        <h4>Kata yang Sering Muncul dalam Komentar</h4>
        <div id="chartdiv"></div>
      </div>
    </div>

    <!-- Emoji Card -->
    <div class="col-md-6">
      <div class="card">
        <h4>Emoji yang Sering Muncul</h4>
        <div class="emoji-card">
          <?php
            $counter = 0;
            foreach ($emojiCounts as $emoji => $count) {
              echo "<span title='Dipakai $count kali'>$emoji</span>";
              if (++$counter >= 100) break;
            }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const komentarText = <?= json_encode(implode(' ', $komentar)); ?>;

  function getWordFrequency(text) {
    const stopwords = new Set(['yang','dan','ini','itu','dari','ke','di','untuk','saya','kamu','aja','kok','tapi','juga','the','with','https','http']);
    const words = text
      .toLowerCase()
      .replace(/https?:\/\/\S+/g, '')
      .replace(/[^\w\s]/g, '')
      .split(/\s+/)
      .filter(w => w.length > 2 && !stopwords.has(w));

    const counts = {};
    words.forEach(word => {
      counts[word] = (counts[word] || 0) + 1;
    });

    return Object.entries(counts).map(([tag, value]) => ({ tag, value }));
  }

  const wordData = getWordFrequency(komentarText)
    .sort((a, b) => b.value - a.value)
    .slice(0, 100);

  am5.ready(function() {
    var root = am5.Root.new("chartdiv");
    root.setThemes([ am5themes_Animated.new(root) ]);

    var series = root.container.children.push(
      am5wc.WordCloud.new(root, {
        categoryField: "tag",
        valueField: "value",
        maxFontSize: am5.percent(15),
        minFontSize: am5.percent(5),
        maxWords: 100
      })
    );

    series.data.setAll(wordData);
  });
</script>

</body>
</html>
