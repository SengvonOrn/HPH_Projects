<?php
session_start();
if(isset($_SESSION["user"])){
  header('Location:  dashboard.php');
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
    <section id="bg-color" class="container w-25 p-3 rounded-3">
      <div class="profiles"></div>
<!-- -------------------------------------- -->
<?php
if (isset($_POST['login'])) {
    $Email = $_POST['email'];
    $userPass = $_POST['userPass'];
    require_once "../dataseconnect.php";

    // Use prepared statements to prevent SQL injection
    // Corrected the query and removed the extra comma
    // $stmt = $conn->prepare("SELECT * FROM user_login WHERE userEmail = ? AND role = 'admin'  or role = 'super_man'");
    $stmt = $conn->prepare("SELECT * FROM user_login WHERE userEmail = ? AND (role = 'admin' OR role = 'super_man')");

    // Bind the email parameter
    $stmt->bind_param("s", $Email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // Verify the password
        if (password_verify($userPass, $user["userPass"])) {
            session_start();
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION["user"] = $Email;              
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Invalid email or password!</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Invalid email or password!</div>";
    }

    // Close the statement
    $stmt->close();
}
?>

<!-- ------------------------------------- -->
      <form action="Login.php" method="post">
        <div class="mb-3">
          <label class="form-label">Email address</label>
          <input
            name="email"
            type="email"
            class="form-control"
            placeholder="Enter your email"
            required
          />
        </div>
        <div class="mb-3">
          <label  class="form-label">Password</label>
          <input
            name="userPass"
            type="password"
            class="form-control"
            placeholder="Enter your password"
            required
          />
        </div>
        <div class="d-flex flex-grow-1 justify-content-between">
          <div>
            <input type="checkbox" required />
            <label class="ms-3 lh-sm">Remenber me</label>
          </div>
          <div>
            <span>Forget Password</span>
          </div>
        </div>
        <div class="mb-3">
          <button type="submit" name="login" class="btn btn-primary text-center w-100 mt-3">LOGIN</button>
          <p class="fs-6 text-center mt-3">
            No Account
            <a href="Register.php" class="text-primary ms-2"
              ><span>Create Account</span></a
            >
          </p>
        </div>
      </form>
    </section>
  </body>
</html>
