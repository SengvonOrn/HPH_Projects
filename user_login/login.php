<?php
session_start();
if(isset($_SESSION["user"])){
      header("Location: userdashboard.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <link rel="stylesheet" href="style.css">
      <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />  
       
</head>
<body>
      <div class="containe w-25 mt-5">
      <?php
      //  print_r($_POST)
      if(isset($_POST["login"])){
            $Email = $_POST['Email'];
            $password = $_POST['password'];
            require_once "database.php";
            $sql = "SELECT * FROM user_login WHERE email = '$Email'";
            $result = mysqli_query($conn,$sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if($user){
                  if(password_verify($password,$user["password"])){
                        session_start();
                        $_SESSION["user"] = "yes";
                        header("Location: userdashboard.php");
                        die();
                  }else {
                        echo "<div class='alert alert-danger'>Password Does Not Exist</div>"; 

                  }

            }else{
                 echo "<div class='alert alert-danger'>Email Does Not Exist</div>"; 
            }
        }
       ?>
         <form action="login.php" method="post" class="d-flex flex-column gap-3">
            <div class="form-group"> 
               <input type="text" class="form-control" placeholder="Enter email" name="Email">
            </div>
            <div class="form-group">
               <input type="password" class="form-control" placeholder="Enter password" name="password">
            </div>
            <div class="form-btn">
                  <button type="submit" name="login" class="btn btn-primary">Login</button>
                  
            </div>
         </form>
         <div>
          <p>Not register get <a href="user_form.php">Register</a></p>
         </div>
      </div>
</body>
</html>