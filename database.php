<?php

$servername = "localhost"; // Database address 
$username = "root"; // Database username
$password = ""; // Database password
$dbname = "sixsports"; // Database name
// Connect MySQL
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
 if (!$conn) {
     die(mysqli_connect_error());
 }

// } else {
//      echo ("Successful connect!");
// }
?>