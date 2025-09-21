<pre>
  <?php
  // var_dump($GLOBALS);

  // print_r($_GLOBALS);
  ?>
</pre>

<?php
$num1 = $_GET["number1"];
$num2 = $_GET["number2"];
$oper = $_GET["operator"];

echo $num1 . "<br>";
echo $num2 . "<br>";
echo $oper . "<br>";
?>

<?php
  echo "result:<i>";
  if ($oper == "+") {
    echo "ผลบวกของสองจำนวนคือ".($num1 + $num2) . "<br>";
  } elseif ($oper == "-") {
    echo "ผลลบของสองจำนวนคือ".($num1 - $num2) . "<br>";
  } elseif ($oper == "*") {
    echo "ผลคูณของสองจำนวนคือ".($num1 * $num2) . "<br>";
  } elseif ($oper == "/") {
    if ($num2 != 0) {
      echo "ผลหารของสองจำนวนคือ".($num1 / $num2) . "<br>";
    } else {
      echo "ไม่สามารถหารด้วยศูนย์ได้<br>";
    }
  } else {
    echo "ตัวดำเนินการไม่ถูกต้อง<br>";
  }
  // echo "ผลบวกของสองจำนวนคือ".($num1 + $num2) . "<br>";
  // echo "ผลลบของสองจำนวนคือ".($num1 - $num2) . "<br>";
  // echo "ผลคูณของสองจำนวนคือ".($num1 * $num2) . "<br>";
  // echo "ผลหารของสองจำนวนคือ".($num1 / $num2) . "<br>";
  // echo "ผลหารเอาเศษของสองจำนวนคือ".($num1 % $num2) . "<br><i>";

  
?>