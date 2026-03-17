<?php
include 'config.php'; 
include 'sidebar.php';

// Ambil komentar dari database
$komentar = [];
$result = $conn->query("SELECT komentar FROM komentar LIMIT 100");
while ($row = $result->fetch_assoc()) {
    $komentar[] = $row['komentar'];
}

$gabungKomentar = implode("\n", $komentar);
$insight = "";

// Kirim ke GPT (gunakan API OpenAI atau endpoint Anda sendiri)
if (!empty($gabungKomentar)) {
    $apiKey = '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';
    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            "Authorization: Bearer $apiKey"
        ],
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            "model" => "gpt-4",
            "messages" => [
                ["role" => "system", "content" => "Beri insight atau pola utama dari komentar berikut dalam bahasa Indonesia."],
                ["role" => "user", "content" => $gabungKomentar]
            ],
            "temperature" => 0.7
        ])
    ]);

    $response = curl_exec($ch);
    $data = json_decode($response, true);
    $insight = $data['choices'][0]['message']['content'] ?? "Gagal mendapatkan insight.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Insight Komentar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { padding-top: 56px; background-color: #f8f9fa; }
    .content { margin-left: 240px; padding: 30px; }
    .card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark fixed-top">
  <a class="navbar-brand" href="#">Insight Komentar</a>
</nav>

<div class="content">
  <div class="card">
    <h4 class="mb-3">AI Insight</h4>
    <pre><?= htmlspecialchars($insight); ?></pre>
  </div>
</div>

</body>
</html>
