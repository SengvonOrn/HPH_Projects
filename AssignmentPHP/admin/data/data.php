<?php
if(isset($_GET['user_Id'])){
      $_user_id = $_GET['user_Id'];
      session_start();
      $_SESSION['user_Id'] = $_user_id;
}else{
  header("Location: ../admin.php");
  exit();  
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Orders Dashboard</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="../admin.css">

    <style>
      .sidebar a {
        text-decoration: none;
        color: #000;
        padding: 10px 15px;
        display: block;
      }
  
      .table-status {
        text-transform: capitalize;
      }
      .status-delivered {
        color: green;
        font-weight: bold;
      }
      .status-pending {
        color: orange;
        font-weight: bold;
      }
      .main_cus{
      height: 560px;
      background-color: gray;
      overflow: hidden;
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand text-bool" href="#">POS Managemant</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link text-white btnClick" href="../admin.php">Back</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <div class="container-fluid">
      <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 sidebar d-none pt-5 bg-dark d-md-block">
          <a href="#" class="btnClick text-white">Dashboard</a>
          <a href="#" class="btnClick text-white my-3">Products</a>
          <a href="#" class="btnClick text-white">Category</a>
        </nav>
        <main class="col-md-10 ms-sm-auto px-md-4">
          <div class="d-flex justify-content-between align-items-center m-3">
            
              
              <?php
                  require_once "../../dataseconnect.php"; // Ensure this file is properly included and accessible
                  if (isset($_SESSION['user_Id'])) {
                      $stmt = $conn->prepare("SELECT cus_name, cus_email FROM customer WHERE cus_Id = ?");
                      $stmt->bind_param("s", $_SESSION['user_Id']);
                      $stmt->execute();
                      $result = $stmt->get_result();

                      if ($result && $result->num_rows > 0) {
                          while ($row = $result->fetch_assoc()) { 
                            ?>  
                          <div class="text-white">   
                            <h3> Customer :  <?php echo $row['cus_name'] ?> </h3>
                            <span><?php echo $row['cus_email'] ?></span>   
                            </div>                    
                            <?php
                          }
                      } else {
                          echo "No customer found.";
                      }
                      $stmt->close();
                  } else {
                      echo "User ID not set in session.";
                  }
                  ?>
            
            <input
              id="live_search"
              type="text"
              class="form-control w-25"
              autocomplete="off"
              placeholder="Search by invoice no"
            />
          </div>
          <div class="main_cus custom-overflow">
          <table class="table table-bordered table-striped" style="table-layout: fixed; width: 100%; font-size: 14px; font-weight: 500; margin:0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
                <th>Item</th>
              </tr>
            </thead>    
          </table>
          <div  id="searchresult" class="w-100 custom-overflow">       
            </div>
          </div>
        </main>
      </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="data.js"></script> 
</body>
</html>

