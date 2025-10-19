<?php
session_start();
if(!isset($_SESSION["customer"])){
  header("Location: ./customLog/Cust_login.php");
}
require_once "../dataseconnect.php"; // Include database connection
if (!isset($_SESSION["customer"])) {
    echo "<script>alert('User not logged in.');</script>";
}
$user = $_SESSION["customer"]; 
$sql = "SELECT cus_Id FROM customer WHERE cus_email = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $custId = $row['cus_Id'];
    } else {
        echo "Customer not found.";
        exit;
    }
    $stmt->close();
} else {
    echo "Error preparing SQL statement: " . $conn->error;
    exit;
}
?>

<!-- ============= -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <!-- ======= -->
<section class="content_show showing">
<div class="container mt-5 bg-white rounded-3  w-75 overflow-hidden">
<div class="d-flex  align-items-center justify-content-end">
  <button class="btn btn-primary  hideme">Back</button>
</div>
  <div class="table-responsive">
  <form action="module/pushingOrder.php" method="post">
  <section class="custom-header d-flex justify-content-evenly">
    <header class="d-flex flex-column">  
    <div class="w-100">
                <h4 class="mb-4">Cart Total</h4>
                <div class="d-flex justify-content-between">
                    <span>SubTotal</span>
                    <span>$
                        <?php
                        $sql = "SELECT SUM(order_Total) AS subtotal FROM orderproduct WHERE cus_Id = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $custId);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $subtotal = 0;
                        if ($row = $result->fetch_assoc()) {
                            $subtotal = $row['subtotal'];
                        }
                        echo $subtotal;
                       
                        ?>
                    </span>
                </div>
                <hr />
                <div class="d-flex justify-content-between">
                    <span>Delivery</span>
                    <span>$0.5</span>
                </div>
                <hr />
                <div class="d-flex justify-content-between">
                    <span><b>Payment</b></span>
                    <span>
                      <b> $
                        <?php
                        $sql = "SELECT SUM(order_Total) AS subtotal FROM orderproduct WHERE cus_Id = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $custId);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $subtotal = 0;
                        $addDelvery = 0.50;
                        if ($row = $result->fetch_assoc()) {
                            $subtotal = $row['subtotal'] + $addDelvery;
                            ?>
                            <input type="hidden" name="Totalpayment" value="<?php echo  $subtotal  ?>">
                            
                            <?php
                        }
                        echo $subtotal;
                      
                        ?></b>
                    </span>
                </div>
                <hr />
      </div>
    <div class="custom-overflow">
        <table class="table table-bordered table-hover table-striped align-middle">
          <thead class="table-dark">
            <tr class="text-10">
              <th>Title</th>
              <th>Name</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
              <th>Images</th>
              <th>Remove</th>
            </tr>
          </thead>
          <tbody>
    <?php
    $sql = "SELECT o.order_name, o.order_price, o.order_qty, o.order_Total, p.p_Images, o.order_Id 
            FROM orderproduct o 
            JOIN product p ON o.p_Id = p.p_Id 
            WHERE o.cus_Id = ?";
              if ($stmt = $conn->prepare($sql)) {
                  $stmt->bind_param("i", $custId);
                  $stmt->execute();
                  $result = $stmt->get_result();
              } else {
                  echo "Error preparing SQL statement: " . $conn->error;
                  exit;
              }
              $counter = 0;
              if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) { ?>
                      <tr class="text-8">
                          <td style="width: 8%;" class="ps-4"><?php echo ++$counter; ?></td>
                          <input type="hidden" name="order_id[]" value="<?php echo $row['order_Id']; ?>">

                          <td><?php echo htmlspecialchars($row['order_name']); ?></td>
                          <input type="hidden" name="order_n[]" value="<?php echo htmlspecialchars($row['order_name']); ?>">

                          <td>$<?php echo number_format($row['order_price'], 2); ?></td>
                          <input type="hidden" name="order_p[]" value="<?php echo $row['order_price']; ?>">

                          <td><?php echo $row['order_qty']; ?></td>
                          <input type="hidden" name="order_q[]" value="<?php echo $row['order_qty']; ?>">

                         

                          <td>$<?php echo number_format($row['order_Total'], 2); ?></td>
                          <input type="hidden" name="order_t[]" value="<?php echo $row['order_Total']; ?>">
                          <td>
                              <img src="../admin/uploads/<?php echo htmlspecialchars($row['p_Images']); ?>" alt="Product Image" style="width: 30px; height: 30px;" class="rounded-3">
                          
                          </td>

                          <td><a href="module/delete.php?order_Id=<?php echo $row['order_Id']; ?>" class="bg-danger text-decoration-none text-white rounded-3 p-1">Remove</a></td>
                      </tr>
                  <?php }
              } else {
                  // No rows found
                  echo "<tr class='text-center'><td colspan='12' class='text-info'>Add Your Order!</td></tr>";
              }
              ?>
          </tbody>
        </table>
      </div>
    </header>
    <div class="d-flex justify-content-center">
        <div class="d-lg-flex container  gap-5 w-100">
            <div class="w-100 d-flex flex-column align-items-center">
                <h4 class="mb-4">Please set Your address</h4>
                <div class="d-flex flex-column gap-3 w-75">
                    <label>City</label>
                    <input type="text" name="cust_name" class="form-control" required/>
                    <div class="d-flex gap-2">
                        <div>
                            <label class="mb-2">Street</label>
                            <input type="text" name="street" class="form-control"  required/>
                        </div>
                        <div>
                            <label class="mb-2">Home</label>
                            <input type="text" name="home" class="form-control"  required/>
                        </div>
                    </div>
                    <label>Your Phone Number</label>
                    <input type="text" name="phone" class="form-control"  required/>
                    <label>Comment</label>
                    <textarea name="commant" style="height: 100px" class="form-control"></textarea>
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </div>
    </section>
    </form>
  </div>
</div> 
</section>
<!-- === -->
<section class="content_show showing_ptofile">
<div class="container mt-5 bg-white rounded-3  w-50 overflow-hidden">
    <div class="d-flex align-items-center justify-content-between p-3 bg-light border-bottom">
      <h3 class="m-0">Profile Account</h3>
      <button class="btn btn-primary hideme_profile">Back</button>
    </div>
    <div class="p-4">
      <!-- Profile Picture -->
      <div class="text-center mb-4">
        <img src="#" alt="Profile Picture" class="rounded-circle" width="150" height="150">
        <h5 class="mt-3">John Doe</h5>
        <p class="text-muted">johndoe@example.com</p>
      </div>
           <!-- Profile Details -->
           <div class="mb-3">
        <h6 class="fw-bold">Account Details</h6>
        <ul class="list-unstyled">
          <li><strong>Username:</strong> johndoe</li>
          <li><strong>Email:</strong> johndoe@example.com</li>
          <li><strong>Phone:</strong> +1 234 567 890</li>
          <li><strong>Address:</strong> 123 Main Street, City, Country</li>
        </ul>
      </div>
      <div class="d-flex justify-content-end">
        <a href="editProfile.php" class="btn btn-warning text-white">Edit Profile</a>
      </div>
</div> 
</section>
<!-- ============ -->
    <section id="navBarSticky">
      <nav class="align-items-center cust-bg-nav px-5">
        <div class="d-flex justify-content-between py-2">
          <a href="#" class="text-uppercase cust-a-m d-none d-lg-block"
            >POS MyProject</a
          >
          <div
            class="d-flex custom-search align-items-center gap-1 px-2 mx-2 mx-lg-0"
          >
            <span class="cus-icon-s"
              ><i class="fa-brands fa-product-hunt"></i
            ></span>
            <input
                id="live_search"
                class="me-2 cus-btn-input"
                type="text"
                placeholder="searching"
                autocomplete="off"
            />
            <span class="cus-btn-s">Search</span>
          </div>
          <div class="d-flex align-items-center gap-3">
            <!-- ========== -->
            <div class="cus-btn-s d-none d-xl-block mycheck">
              <a href="#/customerRegister.php" class="text-light">
                <span
                  ><i class="fa-solid fa-bag-shopping"></i
                  ><span class="ms-2">
                  Chart
                  </span></span
                >
              </a>
            </div>
            <!-- -========== -->
            <div class="cus-btn-s d-none d-xl-block">
              <?php
              if(isset($_SESSION["customer"])){
                echo '<a href="customLog/Logout.php" class="text-light"><span>Log Out</span></a>';
              }else{
                ' <a href="customLog/Cust_login.php" class="text-light">
                    <span>Sign In</span>
                   </a>';

                } 
                ?>     
            </div>
            <div class="cus-btn-s d-none d-xl-block mycheck_profile">

            <?php
              if(isset($_SESSION["customer"])){
                echo 
                 '
                <a href="#" class="text-light">
                <span>
                  <span>Profile</span>
                </span>
                 </a>
                ';
              }else{
                '<a href="customLog/Register.php" class="text-light">
                <span>
                  <span>Sign Up</span>
                </span>
                 </a>
                ';
                } 
                ?>
            </div>

            <div id="show_aside" class="cus-btn-s d-block d-xl-none">
              <a href="#" class="text-light">
                <span><i class="fa-solid fa-bars"></i></span>
              </a>
            </div>
          </div>
        </div>
      </nav>
    </section>
    <!-- AsideBar -->
    <section id="togglebar" class="togglebar custom-aside-bar">
      <aside>
        <div class="p-3">
          <div class="d-flex justify-content-between">
            <h4 class="fs-6 text-light">Market Place</h4>
            <span id="hideSide" class="cus-btn-s"
              ><i class="fa-solid fa-arrow-left"></i
            ></span>
          </div>
          <div class="my-4 d-flex cus-btn-s">
            <span class="fs-4 cus-aside-icon"
              ><i class="fa-brands fa-slack"></i
            ></span>
            <div
              class="d-inline-flex w-100 justify-content-center align-items-center"
            >
              <span>Dashboard</span>
            </div>
          </div>
          <ul class="d-flex flex-column ms-2 p-0 gap-4">
            <li>
              <a href="#" class="text-light"
                ><span class="fs-5 cus-aside-icon-2"
                  ><i class="fa-solid fa-diamond"></i> </span
                ><span class="ms-3">Project</span></a
              >
            </li>
            <li>
              <a href="#" class="text-light"
                ><span class="fs-5 cus-aside-icon-2"
                  ><i class="fa-solid fa-box-archive"></i> </span
                ><span class="ms-3">Active Bids</span></a
              >
            </li>
            <li>
              <a href="#" class="text-light"
                ><span class="fs-5 cus-aside-icon-2"
                  ><i class="fa-solid fa-heart"></i> </span
                ><span class="ms-3">Favoriths</span></a
              >
            </li>
          </ul>
        </div>
        <div class="p-3">
          <h4 class="fs-6 mb-4 text-light">Market Place</h4>
          <ul class="d-flex flex-column ms-2 p-0 gap-4">
            <li>
              <a href="#" class="text-light"
                ><span class="fs-5 cus-aside-icon-2"
                  ><i class="fa-solid fa-diamond"></i> </span
                ><span class="ms-3">Project</span></a
              >
            </li>
            <li>
              <a href="#" class="text-light"
                ><span class="fs-5 cus-aside-icon-2"
                  ><i class="fa-solid fa-box-archive"></i> </span
                ><span class="ms-3">Active Bids</span></a
              >
            </li>
            <li>
              <a href="#" class="text-light"
                ><span class="fs-5 cus-aside-icon-2"
                  ><i class="fa-solid fa-heart"></i> </span
                ><span class="ms-3">Favoriths</span></a
              >
            </li>
            <li>
              <a href="customLog/Logout.php" class="cus-btn-s p-2">
                <span>Logout</span>
                <span><i class="fa-solid fa-right-from-bracket"></i></span>
              </a>
            </li>
          </ul>
        </div>
      </aside>
    </section>
    <!-- Header -->
    <section id="header" class="w-100 pt-2">
      <header>
        <div>
          <div id="content">
            <section
              class="position-relative d-flex justify-content-center align-items-center mx-4 contain-slider"
            >
              <article class="position-relative overflow-hidden bg-primary">
                <img class="active" src="images/noodle.jpg" alt="0" />
                <img class="active" src="images/berger.jpg" alt="0" />
                <img class="active" src="images/donut.jpg" alt="0" />
              </article>

              <div
                class="wraper_btn position-absolute d-flex justify-content-center justify-content-between"
              >
                <span class="btn_next"
                  ><i class="fa-solid fa-chevron-left"></i
                ></span>
                <span class="btn_after">
                  <i class="fa-solid fa-chevron-right"></i
                ></span>
              </div>
              <div id="description" class="position-absolute d-flex text-light">
                <h3>Discover, Collect, Sell and Create your owns</h3>
              </div>

              <div id="discover" class="position-absolute d-flex">
                <span>Discover Your Order!</span>
              </div>
              <div id="my_dot" class="dot-contener">
                <div class="box active" attr="0"></div>
                <div class="box" attr="1"></div>
                <div class="box" attr="2"></div>
                <div class="box" attr="3"></div>
              </div>
            </section>
          </div>
        </div>
      </header>

      <!-- ==== -->
        <div id="searchresult" class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-1 mx-2">
        </div>
      <!-- ======= -->
          <footer class="h-75 bg-dark mt-5 pt-3 ps-4">
              <div class="d-flex text-light">
                  <a href="#" class="text-uppercase cust-a-m d-none d-lg-block">POS MyProject</a>
              </div>
              <div>
                  <div class="d-flex gap-3 mt-3">
                      <a href="#" class="text-light text-decoration-none">About</a>
                      <a href="#" class="text-light text-decoration-none">Help</a>
                      <a href="#" class="text-light text-decoration-none">Contact</a>
                      <a href="#" class="text-light text-decoration-none">Privacy</a>
                      <a href="#" class="text-light text-decoration-none">Terms</a>
                  </div>
              </div>
              <div class="pt-5 pb-2">
                  <span class="text-light">Copyright © 2022 POS MyProject. All rights reserved.</span>
              </div>
          </footer> 
    </section>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="index.js"></script>
  </body>
</html>
