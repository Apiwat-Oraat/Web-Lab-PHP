<?php 
  $letters[0] = 'A'; $letters[1] = 'B'; $letters[2] = 'C';
  $letters[4] = 'E'; $letters[3] = 'D'; $letters[5] = 'F';
?>
<font color="red"><b>Used foreach access to array</b></font><br>

<?php 
  $txt="";
  foreach($letters as $char){ $txt = $txt.$char.",";}
  $txt =substr($txt,0,-2);
  echo $txt;
?>

<br><font color="red"><b>Used for access to array</b></font><br>

<?php 
  $max = count($letters);
  $txt="";
  for ($n = 0; $n < $max; $n++) {$txt = $txt.$letters[$n].",";}
  $txt =substr($txt,0,-2);
  echo $txt;
?>