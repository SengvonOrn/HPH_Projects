<?php

$db_server = "localhost";
$db_root = "root";
$db_passwd = "seng#12\$\$von";
$db_name = "province";
$conn = mysqli_connect($db_server, $db_root, $db_passwd, $db_name);
if($conn){
      echo "Connected successfully";
}





