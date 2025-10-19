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
<div class="containers">
       <?php
    //print_r($_POST)
         
    If(isset($_POST['submit'])){

        $fullName = $_POST['fullname'];
        $Email = $_POST['Email'];
        $password = $_POST['password'];
        $repeat_password = $_POST['repeat_password'];
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        

        $error = array();

        if(empty($fullName) OR empty($Email) OR empty($password) OR empty($repeat_password)){
            array_push($error, 'All fields are required');
        }
        if(!filter_var($Email, FILTER_VALIDATE_EMAIL)){
            array_push($error,'Email is not valid');
        }
        if(strlen($password) < 8){
            array_push($error,'password must be at least 8 characters');
        }
        if($password !== $repeat_password){
            array_push($error,'Password does not match');
        }

//========Authenticat Email user===============>

        require_once "database.php";
        $sql = "SELECT * FROM user_login WHERE  email = '$Email'";
        $result =  mysqli_query($conn, $sql);
        $rowCount = mysqli_num_rows($result);
        if($rowCount > 0){
            array_push($error, 'Email already exists');
        }

//=======================>     

        if(count($error) > 0){
            foreach($error as $errors){
                echo "<div class='alert alert-danger'> $errors </div>";
        }
       }
       else{
        // we will insert the data into database
    
        $sql = "INSERT INTO  user_login (full_name, email, password) VALUES(?, ?, ?)";
         $stsm = mysqli_stmt_init($conn);
         
        $prepareStmt = mysqli_stmt_prepare($stsm, $sql);
        if($prepareStmt){
            mysqli_stmt_bind_param($stsm, "sss",$fullName,  $Email,  $passwordHash);
            
            mysqli_stmt_execute($stsm);
            echo "<div class='alert-success'>You are registered successfull</div>";
            // header("Location: user_form.php");

        }else{
            die("Something went wrong ");
        }
       }
       $_SESSION['seng'] = $fullName;
       echo $_SESSION["seng"];

      }
   
     
    ?>
       <div class="brand-logo"></div>
            <div class="brand-title">khcode</div>
        <form class="inputs" action="user_form.php" method="post" >
            <label>Full Name</label>
            <input type="text" placeholder="Full Name"   name="fullname"  />
            <label>EMAIL</label>
            <input type="email" placeholder="example@test.com"   name="Email" />
            <label>PASSWORD</label>
            <input type="password" placeholder="Min 6 charaters long"  name="password"/>
            <label>Repeat Password</label>
            <input type="password" placeholder="Repeat Password"  name="repeat_password"/>
            <button type="submit" name="submit" class="mt-5 rounded">LOGIN</button>
       </form>
       <div>
          <p>Already Register <a href="login.php">Login</a></p>
       </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
</body>
</html>