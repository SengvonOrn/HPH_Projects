<?php
$localhost = "127.0.0.1:4306";

$db_server = $localhost;
$db_user = "root";
$db_pass = ''; 
$db_name = "users";

$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

if ($conn) {
    echo "Connection successfully";
} else {
    echo "Connection failed: ";
}
