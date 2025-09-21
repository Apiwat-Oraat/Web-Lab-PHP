<h2>Test for PDO Available</h2>

<?php 
  foreach (PDO::getAvailableDrivers() as $driver) {
    echo $driver."<br>";
  }
?>

<?php 
  $dsn = "mysql:host=localhost;dbname=employees;charset=utf8";
  $username = "Admin_pipo";
  $password = "TrhWY0r_KXVSvAD-";
  $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

  try {
    $pdo = new PDO($dsn, $username, $password, $options);
    echo $pdo->query('select version()')->fetchColumn()."<br>";
    echo $pdo->query('select database()')->fetchColumn()."<br>";
  } catch (PDOException $e){
    echo "Connection failed: " . $e->getMessage();
  }
?>