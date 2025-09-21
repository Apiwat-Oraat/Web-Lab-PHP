<?php
class Person
{
  public $name;
  public $age;
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }

  public function cal($age){
      if ($age == 21) {
        return "ไปเกณฑ์ทหารซะ";
      }elseif ($age < 21) {
        return "ยังไม่ถึงเวลาเกณฑ์ทหาร";
      } else {
        return "ผ่านการเกณฑ์ทหารมาแล้ว";
      }
  }
}

$a = new Person();
$b = new Person();

$a->cal(21);
echo "อายุของคุณคือ ".$a->cal(21)."<br>";
?>

<pre>
  <?php
  var_dump($a);  //ลงรายละเอียดมากกว่า print_r
  var_dump($b);
  print_r($a);

  
  ?>
</pre>