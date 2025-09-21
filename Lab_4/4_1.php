<?php
date_default_timezone_set("Asia/Bangkok");
$now = new DateTime();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>Format Time</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #e0f2f1;
      padding: 30px;
    }

    h1 {
      color: #00796b;
    }

    .container {
      max-width: 600px;
      margin: auto;
    }

    .time-box {
      padding: 15px 20px;
      margin-bottom: 10px;
      color: white;
      font-weight: bold;
      border-radius: 8px;
    }

    .b1 { background-color: #0288d1; }
    .b2 { background-color: #03a9f4; }
    .b3 { background-color: #00bcd4; }
    .b4 { background-color: #26c6da; }
    .b5 { background-color: #4db6ac; }
    .b6 { background-color: #81c784; }
    .b7 { background-color: #aed581; }
    .b8 { background-color: #fff176; color: #333; }
    .b9 { background-color: #ffd54f; color: #333; }
    .b10 { background-color: #ffb74d; color: #333; }

    .label {
      font-size: 0.95rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Format Time</h1>
    <p><strong>วันนี้วันที่</strong> <?= $now->format('d-M-Y') ?>, <strong>เวลา:</strong> <?= $now->format('H:i:s') ?></p>

    <div class="time-box b1">บรรทัดที่ 1: <?= $now->format('F d, Y, h:i a') ?></div>
    <div class="time-box b2">บรรทัดที่ 2: วันที่ <?= $now->format('d') ?> เดือน <?= $now->format('F') ?> ปี ค.ศ. <?= $now->format('Y') ?> เวลา <?= $now->format('h.i น.') ?></div>
    <div class="time-box b3">บรรทัดที่ 3: <?= $now->format('m.d.y') ?></div>
    <div class="time-box b4">บรรทัดที่ 4: <?= $now->format('d, m, Y') ?></div>
    <div class="time-box b5">บรรทัดที่ 5: <?= $now->format('Ymd') ?></div>
    <div class="time-box b6">บรรทัดที่ 6: <?= time() ?> <?= $now->getTimestamp() ?> <?= $now->format('e') ?> <?= $now->format('jS') ?> <?= $now->format('ha') ?> <?= $now->format('H') ?></div>
    <div class="time-box b7">บรรทัดที่ 7: It is the <?= $now->format('jS') ?> day.</div>
    <div class="time-box b8">บรรทัดที่ 8: <?= $now->format('H:i:s') ?></div>
    <div class="time-box b9">บรรทัดที่ 9: <?= $now->format(DateTime::ATOM) ?></div>
    <div class="time-box b10">บรรทัดที่ 10: <?= $now->format(DateTime::RFC2822) ?></div>
  </div>
</body>
</html>
