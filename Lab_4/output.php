<pre>
  <?php 
    session_start();
    $key = $_POST["key"];
    echo $key;
    if ($key=="ins") {
      $data = $_POST["data"];
      $_SESSION["mydata"][] = $data;
      $data = $_SESSION["mydata"];
      print_r($data);
    }else if($key=="del"){
      unset($_SESSION["mydata"][$_POST["remove"]]);
      $data = $_SESSION["mydata"];
      print_r($data);
    }else if($key=="replace"){
      $base = $_SESSION["mydata"];
      $replacements = array($_POST["replace"] =>$_POST["value"]);
      $_SESSION["mydata"] = array_replace($base, $replacements);
      $data = $_SESSION["mydata"];
      print_r($data);
    }else if($key == "clear"){
      session_destroy();
    }
  ?>
</pre>

<a href="form.php">insert new data</a>