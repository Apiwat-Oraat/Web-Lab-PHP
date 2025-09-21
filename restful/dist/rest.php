<?php 
  header("Access-Control-Allow-Origin: *");
  header("Content-Type: application/json; charset=UTF-8");

  $method = $_SERVER['REQUEST_METHOD'];

  if ($method == "GET") {
    $json = file_get_contents('film.json');
    echo $json;
  }
?>