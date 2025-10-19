<?php
include "conn.php"; // connection
$username = $_POST['user']; 
$password = $_POST['pass'];
$confirmpassword = $_POST['confirmpass'];
$email = $_POST['email']; 
// =================>
 if($password !== $confirmpassword) {   echo "<script>alert('Password and confirmed password not same!'); ";
 die("window.history.go(-1);</script>"); } 

 //===============>
//write the insert sql query
 $sql = "Insert into users_log (User_Name, User_Password, User_Email, User_Last_login ) VALUES ('$username','".md5($password)."','$email','".date("Y-m-d H:i:s")."');";

//to check the query executed or not
 mysqli_query($conn, $sql);
 if(mysqli_affected_rows($conn) <=0) 
 {   
    die ("<script>alert('Unable to register! \\nPlease Try Again!');window.history.go(-1);</script>");
 }

 //==================>

 echo "<script>
       alert('Register Successfully!Please login now!');
       window.history.go(-1);         
       </script>";
 echo "<script> window.location.href='login.html';</script>"; 
?>


