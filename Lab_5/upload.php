<pre>
<?php
$target_dir = "uploads/";
print_r($_FILES);
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);  //เป็นฟังก์ชันที่ดึงเฉพาะชื่อไฟล์จาก path ที่มีทั้งหมด ซึ่งมีประโยชน์ในการป้องกันผู้ไม่หวังดีป้อน path ที่ไม่ถูกต้อง
$uploadOK = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
?>
</pre>

<?php
if (isset($_POST["submit"])) {
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if ($check !== false) {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOK = 1;
  } else {
    echo "File is not an image.";
    $uploadOK = 0;
  }
}

if (file_exists($target_file)) {
  echo "Sorry, file already exists.";
  $uploadOK = 0;
}
if ($_FILES["fileToUpload"]["size"] > 500000) {
  echo "Sorry, your file is too large.";
  $uploadOK = 0;
}
if (
  $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
  && $imageFileType != "gif"
) {
  echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
  $uploadOK = 0;
}
if ($uploadOK == 0) {
  echo "Sorry, your file was not uploaded.";
} else {
  if (move_uploaded_file(
    $_FILES["fileToUpload"]["tmp_name"],
    $target_file
  )) {
    echo "Succes: upload completed<br>";
    echo "The file" . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . "has been uploaded.";
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
}



?>