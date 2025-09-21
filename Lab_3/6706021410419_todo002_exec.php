
<?php
$HomeWork = $_GET["HomeWork"];
$Midterm = $_GET["Midterm"];
$final = $_GET["Final"];
$Total_Score = $HomeWork + $Midterm + $final;

  function calGrade($score) {
    if ($score >= 90) {
      return 'A';
    } elseif ($score >= 80) {
      return 'B';
    } elseif ($score >= 70) {
      return 'C';
    } elseif ($score >= 60) {
      return 'D';
    } else {
      return 'F';
    }
  }

echo "<h2>ข้อมูลคะแนน</h2>";
echo "Homework : " . $HomeWork . "<br>";
echo "Midterm : ".$Midterm . "<br>";
echo "Final : " .$final . "<br>";
echo "Total Score : " .$Total_Score . "<br>";
echo "Result Grade : " .calGrade($Total_Score) . "<br>";
?>

<br>
<button onclick="history.back()">Go Back</button>