<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <?php


  class Student
  {
    private $STD_Id;
    private $STD_Name;
    private $STD_Surname;
    private $STD_Score;

    public function setID($STD_Id){
      $this->STD_Id = $STD_Id;
    }
    public function getID(){
      return $this->STD_Id;
    }
    public function setName($STD_Name){
      $this->STD_Name = $STD_Name;
    }
    public function getName(){
      return $this->STD_Name;
    }
    public function setSurname($STD_Surname){
      $this->STD_Surname = $STD_Surname;
    }
    public function getSurname(){
      return $this->STD_Surname;
    }
    public function setScore($STD_Score){
      $this->STD_Score = $STD_Score;
    }
    public function getScore(){
      return $this->STD_Score;
    }
  }

  $student1 = new Student();
  $student2 = new Student();
  $student3 = new Student();

  $student1->setID("6706021410419");
  $student1->setName("Aphiwat");
  $student1->setSurname("On-at");
  $student1->setScore(100);

  $student2->setID("6706021410420");
  $student2->setName("Natthapong");
  $student2->setSurname("DEEKUB");
  $student2->setScore(65);

  $student3->setID("6706021410421");
  $student3->setName("Pattharapon");
  $student3->setSurname("SANGWONG");
  $student3->setScore(40);


  function getGrade($score) {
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

  ?>

  <table border="1" cellpadding="5" cellspacing="0">
    <tr>
      <th>รหัสนักศึกษา</th>
      <th colspan="2" align="center">ชื่อ-นามสกุล</th>
      <th colspan="2" align="center">คะแนนที่ได้</th>
    </tr>
    <tr>
      <td><?php echo $student1->getID(); ?></td>
      <td><?php echo $student1->getName(); ?></td>
      <td><?php echo $student1->getSurname(); ?></td>
      <td><?php echo $student1->getScore(); ?></td>
      <td><?php echo getGrade($student1->getScore()); ?></td>
    </tr>
    <tr>
      <td><?php echo $student2->getID(); ?></td>
      <td><?php echo $student2->getName(); ?></td>
      <td><?php echo $student2->getSurname(); ?></td>
      <td><?php echo $student2->getScore(); ?></td>
      <td><?php echo getGrade($student2->getScore()); ?></td>
      
    </tr>
    <tr>
      <td><?php echo $student3->getID(); ?></td>
      <td><?php echo $student3->getName(); ?></td>
      <td><?php echo $student3->getSurname(); ?></td>
      <td><?php echo $student3->getScore(); ?></td>
      <td><?php echo getGrade($student2->getScore()); ?></td>
     
    </tr>
    <tr>
   
  </table>


</body>


</html>