<?php
session_start();
if(isset($_SESSION["user"])){
  header("Location: dashboard.php");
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
  <body class="min-vh-100">
    <section
      id="bg-color"
      class="container w-25 text-center p-3 rounded-3 sticky-top"
    >
      <h3 class="fs-1">Register</h3>
    <!-- -------------------------------- -->
<?php
if (isset($_POST['submit'])) {
    $userName = $_POST['userName'];
    $phoneNumber = $_POST['phoneNumber'];
    $userEmail = $_POST['email'];
    $password = $_POST['password'];
    $repeat_Password = $_POST['repeat_password'];
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $error = array();
    if (empty($userName) || empty($phoneNumber) || empty($userEmail) || empty($password) || empty($repeat_Password)) {
        array_push($error, "All fields are required.");
    }
    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        array_push($error, "Invalid email address.");
    }
    if (strlen($password) < 8) {
        array_push($error, "Password must be at least 8 characters.");
    }
    if ($password !== $repeat_Password) {
        array_push($error, "Passwords do not match.");
    }

    require_once "../dataseconnect.php";
    // Check if email already exists
    $sql = "SELECT * FROM user_login WHERE userEmail = ?";
    $stmt = mysqli_stmt_init($conn);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $userEmail);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            array_push($error, "Email already exists.");
        }
    } else {
        array_push($error, "Database error during email validation.");
    }
    // Handle errors
    if (count($error) > 0) {
        foreach ($error as $errors) {
            echo "<div class='alert alert-danger'>$errors</div>";
        }
    } else {
        // Insert user into database
        $sql = "INSERT INTO user_login (userName, userPhone, userEmail, userPass) VALUES (?, ?, ?, ?)";
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssss", $userName, $phoneNumber, $userEmail, $passwordHash);
            if (mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>You are registered successfully.</div>";
                $_SESSION["user"] = $userEmail;
                header("location: dashboard.php");
            } else {
                echo "<div class='alert alert-danger'>Error occurred during registration.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Failed to prepare statement.</div>";
        }
    }
    // Close statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
    <!-- -------------------------------- -->
      <form action="Register.php" method="post" class="text-center">
        <div class="mb-3">
          <label for="name" class="form-label">User name</label>
          <input type="text" class="form-control" name="userName"  required/>
        </div>
        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="text" class="form-control" name="phoneNumber"  required/>
        </div>
        <div class="mb-3">
          <label for="Email" class="form-label">Email Adress</label>
          <input type="email" class="form-control" name="email" />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" name="password"  />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Confirm Password</label>
          <input type="password" class="form-control" name="repeat_password" />
        </div>
        <div class="mb-3 d-flex flex-column gap-3 justify-content-between">
          <button type="submit" name="submit" class="btn btn-primary">Create User Account</button>

          <p class="fs-6">
            Already an Account
            <a href="Login.php" class="text-primary ms-2"
              ><span>Login</span></a
            >
          </p>
        </div>
      </form>
    </section>
  </body>
</html>
