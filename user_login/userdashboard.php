<?php
session_start();
if(!isset($_SESSION["user"])){
      header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>User</title>
      <link rel="stylesheet" href="style.css">  
      <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" /> 
</head>
<body>
      <div class="container">
            <h1>Welcome User dashboard</h1>
            <a href="logout.php" class="btn btn-warning"> Logouy </a>
      </div>   
</body>
</html>