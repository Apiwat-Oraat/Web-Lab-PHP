<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

  <?php 
  $geeting = new HelloWorld();
  $geeting->world = "Nop9";
  echo $geeting->say_hello_html()
  ?>
  <?php
  class HelloWorld{
    public $world = "World";

    
    function say_hello_html(){
      return "<h2>Hello,".$this->world."!</h2>";
    }
  } 
  ?>
</body>
</html>