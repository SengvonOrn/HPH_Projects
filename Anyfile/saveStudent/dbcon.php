<?php
$password = "seng#12\$\$von";
$con = mysqli_connect("localhost", "root", $password, "savestudend");


if(!$con){
    die('Connection Failed'. mysqli_connect_error());
}

?>