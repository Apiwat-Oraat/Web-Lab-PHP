<pre>
  <?php 
    $target_dir = "uploads_file/";
    print_r($_FILES);
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOK = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
  ?>
</pre>