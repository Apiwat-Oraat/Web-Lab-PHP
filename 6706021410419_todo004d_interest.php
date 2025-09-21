<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <h1>คำนวณดอกเบี้ย</h1>
  <form action="" method="get">
    <label for="amount">กรุณากรอกจำนวนเงินฝาก:</label>
    <input type="number" id="amount" name="amount" required> <br>
    <label for="years">ระยะเวลา (ปี):</label>
    <input type="number" id="years" name="years" required> <br>
    <button type="submit">คำนวณ</button>
  </form>
<br>
  <?php
  $amout = ($_GET['amount']) ?? 0; // ใช้ค่าเริ่มต้นเป็น 0 หากไม่ได้รับค่า
  $years = ($_GET['years'])   ?? 0; // ใช้ค่าเริ่มต้นเป็น 0 หากไม่ได้รับค่า

  for ($i=0; $i < $years ; $i++) { 
    $interest = $amout * 0.015; 
    $amout += $interest; // เพิ่มดอกเบี้ยเข้าไปในยอดเงิน
    echo "ปีที่ " . ($i + 1) . ": ยอดเงินฝากรวม " . number_format($amout, 2) . " บาท<br>";
  }
  ?>
</body>

</html>