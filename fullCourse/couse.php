<?php
$localhost = "localhost";
$db_server = "root";
$db_pas = "";
$db_name = "db_connect";
$conn = mysqli_connect($localhost,$db_server, $db_pas, $db_name );
if(!$conn){
      echo "Error connecting";
}else{
      echo "Connected successfully";
}

?>