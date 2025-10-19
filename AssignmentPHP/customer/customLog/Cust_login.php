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
    <section id="bg-color" class="container w-25 p-3 rounded-3">
      <div class="profiles"></div>
      <?php
        if (isset($_POST['login'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            require_once "../../dataseconnect.php";

            // Use prepared statements to prevent SQL injection
            $stmt = $conn->prepare("SELECT * FROM customer WHERE cus_email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            if ($user) {
                // Verify password
                if (password_verify($password, $user["password"])) {             
                  // session_start(); 
                  session_regenerate_id(true); // Prevent session fixation
                    $_SESSION["customer"] = $email;              
                    header("Location: ../index1.php");
                    exit();
                } else {
                    echo "<div class='alert alert-danger'>Invalid  password!</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Invalid email or password!</div>";
            }

        }
        ?>
      <form action="Cust_login.php" method="post">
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
          <label for="Password" class="form-label">Password</label>
          <input
            name="password"
            type="password"
            class="form-control"
            placeholder="Enter your password"
            required
          />
        </div>
        <div class="d-flex flex-grow-1 justify-content-between">
          <div>
            <input type="checkbox" />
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
