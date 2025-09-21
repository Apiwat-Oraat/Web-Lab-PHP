<?php 
  $products = array(
    "D0001" => "CDROM",  "D0002" => "HARDDISK",
    "D0003" => "FLOOPYDISK", "F0001" => "FLASHDRIVE"
  );
  $products["S0001"] = "SOLIDSTATEDRIVE";

?>

<table align="center">
  <tr><td>
    <table align="center">
      <tr><td>
        <table align="center" width="400" border="1">
          <tr><th>รหัสสินค้า</th><th>ชื่อสินค้า</th></tr>
          <?php 
            foreach($products as $key => $value){
              echo "<tr><td align='center'> $key </td><td> $value </td><tr>";
            }
          ?>
        </table>
        </td></td>
        <table align="center" with="400" border="1">
            <tr><th>ลำดับ</th><th>รหัสสินค้า</th></tr>

            <?php 
            $n =1;
            foreach($products as $value){
              echo"<tr><td align='center'> $n </td><td> $value </td><tr>";
              $n++;
            }
            ?>
        </table>
      </td></tr>
    </table>
