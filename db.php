<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "geeksforgeeks";

    // CREATE CONNECTION
    $conn = new mysqli($servername, $username, $password, $dbname);

    // CHECK CONNECTION
    if ($conn->connect_error) {  
      die("Connection failed: " . $conn->connect_error);
    }
  
?>