<pre>
  <?php
  print_r($_REQUEST); 
  $data = $_REQUEST["Color"];
  foreach ($data as $key => $value) {
    echo "<button style = 'background:{$value}; color: white; padding: 10px; margin: 5px;'>$value</button>";
  }
  ?>
</pre>