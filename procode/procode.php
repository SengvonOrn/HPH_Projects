<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <style>

      body{
            display: flex;
            flex-direction: column;
            place-items: center;
            height: 100vh;
      }
            form{
            display: flex;
            flex-direction: column;
           

            }
      </style>
</head>
<body>
      <form action="procode.php" method="post">
            <label> User name</label>
            <input type="text" name="username"><br>
            <label >password:</label>
            <input type="password" name="password"><br>
            <input type="submit" name="login" value="Log in"><br>
      </form>
      
</body>
</html>
<?php
foreach($_POST as $key => $value){
      echo "{$key}: {$value} <br/>";  // 
}

if(isset($_POST['login'])){
     $username = $_POST["username"];
     $password = $_POST["password"];
    if(empty($username)){
      echo "Please enter your username";

    }
    elseif (empty($password)) {
      echo "Please enter your password";
    }
    else{
      echo "Hello {$username}  <br/> {$password}";
    }
}
?>