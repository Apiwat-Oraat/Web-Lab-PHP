<h2>Test for PDO Available Driver</h2>
<?php 
  foreach (PDO::getAvailableDrivers() as $driver) {
   echo $driver . "<br>";
  }
?>

<?php 
  $dsn ='mysql:host=localhost;dbname=user;charset=utf8';
  $username = 'root';
  $password = '';
  $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

  try{
    $pdo = new PDO($dsn, $username, $password, $options);
    echo $pdo->query('SELECT version()') -> fetchColumn()."<br>";
    echo $pdo->query('SELECT database()') -> fetchColumn()."<br>";
  }
  catch(PDOException $e){
    echo 'Connection failed: '.$e->getMessage();
  }
?>