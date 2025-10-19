<?php
session_start();
if(isset($_SESSION["customer"])){
  header("Location: ../index1.php");
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <section
      id="bg-color"
      class="container w-25 text-center p-3 rounded-3 container-fluid sticky-top"
    >
      <h3 class="fs-1">Register</h3>


      <?php
      if(isset($_POST["submit"])){
        $userName = $_POST['userName'];
        $userEmail = $_POST['email'];
        $password = $_POST['password'];
        $sex = $_POST['sex'];
        $customer = "customer";
        $repeat_Password = $_POST['repeat_password'];
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
     
        $error = array();
        if(empty($userName) || empty($userEmail) || empty($password) || empty($repeat_Password) || empty($sex)){ 
        array_push($error);
        }
        if(!filter_var($userEmail, FILTER_VALIDATE_EMAIL)){
          array_push($error, "Invalid email address");
        }if(strlen($password)<8){
          array_push($error, "Password must be at least 8 characters");
        }
        if($password !== $repeat_Password){
          array_push($error, "Passwords do not match");
        }
        require_once ("../../dataseconnect.php");
        $sql = "SELECT * FROM customer WHERE cus_email = ?";
        $stmt = mysqli_stmt_init($conn);
        if(mysqli_stmt_prepare($stmt, $sql)){
          mysqli_stmt_bind_param($stmt, "s", $userEmail);
          mysqli_stmt_execute($stmt);
          mysqli_stmt_store_result($stmt);
          if(mysqli_stmt_num_rows($stmt)>0){
            array_push($error, "Email already exists");
          }
        }else{
          array_push($error, "Database Error");
        }
        if(count($error)>0){
          foreach($error as $errors){
            echo "<div class='alert alert-danger'>$errors</div>";
          }
        }else{
           
          $sql = "INSERT INTO customer (cus_name, cus_email, password, cus_sex, role) VALUES (?, ?, ?, ?, ?)";
    
         if(mysqli_stmt_prepare($stmt, $sql)){
          mysqli_stmt_bind_param($stmt, "sssss", $userName,  $userEmail, $passwordHash, $sex, $customer);
         if(mysqli_stmt_execute($stmt)){
            echo "<div class='alert alert-success'>You are registered successfull</div>";
            // session_start(); 
            session_regenerate_id(true); // Prevent session fixation
              $_SESSION["customer"] = $userEmail; 
            header("Location: ../index1.php");
         }else{
            echo "<div class='alert alert-danger'>Error occurred during registration</div>";
         }

         }else{
          echo "<div class='alert alert-danger'>Failed to prepare statement</div>";
         }
      }


     mysqli_stmt_close($stmt);
      mysqli_close($conn);

      }
      ?>










      <form action="Register.php" class="text-center" method="post">
        <div class="mb-3">
          <label for="name" class="form-label">User name</label>
          <input type="text" name="userName" class="form-control" id="name" />
        </div>
        <div class="mb-3">
          <label for="Email" class="form-label">Email Adress</label>
          <input type="email" name="email" class="form-control" id="email"  />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="password"  />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Confirm Password</label>
          <input type="password" name="repeat_password" class="form-control" id="password"  />
        </div>
        <div class="mb-3 d-flex align-items-center">
           <h4>Gender</h4>
          <div class="ms-4">
            <label for="name" class="form-label lead">Male</label>
            <input type="radio" name="sex" value="Male"  class="m-1"/>
          </div>
          <div class="ms-2">
            <label for="name" class="form-label lead">Female</label>
            <input type="radio" name="sex" value="Female"  class="m-1" />         
          </div>     
        </div>
        <div class="mb-3 d-flex flex-column gap-3 justify-content-between">
          <button type="submit" name="submit" class="btn btn-primary">Create User Account</button>

          <p class="fs-6">
            Already an Account
            <a href="Cust_login.php" class="text-primary ms-2"
              ><span>Login</span></a
            >
          </p>
        </div>
      </form>
    </section>
  </body>
</html>
