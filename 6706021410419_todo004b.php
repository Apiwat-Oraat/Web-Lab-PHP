<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>

  <?php
  function number_rand()
  {
    $rand = rand(1, 100);
    return $rand;
  }
  $numberrand = number_rand();

  ?>

  <h1>Looping Example</h1>
  <p>This is an example of a PHP loop.</p>

  <form action="" method="get">
    <label for="numberInput">Enter a number:</label>
    <input type="number" id="numberInput" name="numberInput" value="<?php echo $numberrand; ?>" required>

    <button type="submit">Submit</button>
  </form>


    <?php


    $number = ($_GET['numberInput']);
    if ($number <= 0) {
      echo "<h1>กรุณาใส่ตัวเลขที่มากกว่า 0<h1>";
      exit;
    } else {
      echo "สูตรคูณแม่ : " . $number . "<br>";
    }
    for ($i = 0; $i <= 12; $i++) {
      $number1 = $i * $number;

      echo "<table border='1' cellpadding='5' cellspacing='0' style='width: 200px; text-align: center;'>
                <tr>
                <td>$number  x  $i  =  $number1</td>
                </tr>
                </table>";
    }
    ?>
</body>

</html>