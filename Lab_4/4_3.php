<?php 
  define("MaxStudent",10);
  for ($n=0; $n < MaxStudent; $n++) {
    $score[$n] = rand(0,3); 
    # code...
  }
?>

<center><font size="5">Election Report</font></center>;
<table align="center">
  <tr><td>
    <table border="1" align="center">
      <tr><td align="center" width="90">Student No.</td>
        <td align="center" width="90">Score</td></tr>
        <?php 
          for ($n=0; $n < MaxStudent ; $n++) { 
            echo '<tr><td aling="center" width="90">' .($n+1) .'</td>';
            echo '<td aling="center" width="90">' .$score[$n] .'</td></tr>';
            # code...
          }
        ?>
        </td></tr></table>
</td><td>
  <table border="1" align="center">
    <tr><th colspan='2'>==Result==</th></tr>

    <?php 
    foreach (count_vote($score,MaxStudent) as $key => $value) {
      echo "<tr><td>".$key."</td><th>".$value."</th></tr>";
      # code...
    }
    ?>
    </td></tr>
  </table>
</td></tr>
</table>

<?php 
  function count_vote($data,$max){
    $count = [0,0,0,0];
    for ($n=0; $n < $max ; $n++) { 
      $count[$data[$n]]++;
      # code...
    }
    return ($count);
  }
?>