<?php
$data = array();
$data["name"] = "Apiwat A";
$data["course"] = "Web Applicatoin";
$data["addr"] = "Thailand";

print "Count:" . count($data) . "<br>";
if (is_array($data)) {
  echo '$data is an array' . "<br>";
} else {
  echo '$data is not an array' . "<br>";
}

echo isset($data['name']) ? "name is set" . "<br>" : "name is not set" . "<br>";
echo isset($data['addr']) ? "addr is set" . "<br>" : "addr is not set" . "<br>";

?>

<pre>
<?php
$data["topic"] = "PHP JS";
print_r($data);

ksort($data);  //"เรียงตามลำดับตัวอักษรของคีย์ ตามคีย์จากน้อยไปมาก" pass by reference 
print_r($data);

asort($data);  //สำหรับ string จะเรียงแบบ A → Z ตามรหัสตัวอักษร คีย์จะไม่เปลี่ยนตำแหน่งหรือหายไป
print_r($data);


sort($data);  // key จะหายไป ถูกแทนที่ด้วย index
print_r($data);
?>

</pre>