<?php
session_start();
require_once "../../dataseconnect.php";
if(isset($_POST['submit'])){
 $getId = $_SESSION['user_Id'];
 $confirm = "confirm";
 $sql = "UPDATE invoice SET confirm = '$confirm' WHERE  cus_Id = '$getId' ";
 $result = mysqli_query($conn, $sql);
      if($result){
        header("Location: data.php");
      }else{
        echo "Error updating record: ". mysqli_error($conn);
      }
}




