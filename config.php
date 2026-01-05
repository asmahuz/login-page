<?php

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'users_db';

$con = mysqli_connect($host, $user, $password, $database);

// Check connection
if (! $con) {
  die("Conncetion Failed");
}

?>