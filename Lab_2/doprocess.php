<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>

<body>
  <pre>
  <?php
  print_r($GLOBALS);
  echo "<br>";
  // print_r($_POST);
  echo $_POST['data3'];
  echo $_POST['pass'];
  echo $_POST['data1'];


  ?>
  <h1><?php echo $_POST['data3']; ?></h1>
  <input type="text" value="<?php echo $_POST['data3']; ?>" >
  <input type="text" value="<?php echo $_POST['data3']; ?>" disabled>
  <textarea name="" id="" cols="30" rows="10" value="<?php echo $_POST['data3']; ?>"></textarea>
  </pre>

</body>

</html>