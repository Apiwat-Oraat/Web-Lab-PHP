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


echo "<h2>ข้อมูลผู้ใช้ใส่มา</h2>";
echo "Number 1 : " . $num1 . "<br>";
echo "Number 2 : " . $num2 . "<br>";
echo "Operator : " . $oper . "<br>";
?>

<?php
echo "result : <i>";
if ($oper == "+") {
  echo ($num1 + $num2) . "<br>";
} elseif ($oper == "-") {
  echo ($num1 - $num2) . "<br>";
} elseif ($oper == "*") {
  echo ($num1 * $num2) . "<br>";
} elseif ($oper == "/") {
  if ($num2 != 0) {
    echo ($num1 / $num2) . "<br>";
  } else {
    echo "ไม่สามารถหารด้วยศูนย์ได้<br>";
  }
} elseif ($oper == "%") {
  if ($num2 != 0) {
    echo ($num1 % $num2) . "<br>";
  } else {
    echo "ไม่สามารถหารด้วยศูนย์ได้<br>";
  }
} else {
  echo "ตัวดำเนินการไม่ถูกต้อง<br>";
}

?>