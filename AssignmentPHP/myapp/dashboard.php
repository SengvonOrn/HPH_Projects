<?php
session_start();
if(!isset($_SESSION["user"])){
  header("Location: Login.php");
}
?>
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
    <link rel="stylesheet" href="dashbord.css" />
  </head>
  <body>
    <div class="d-flex vh-100 text-light">
      <!--==================AsideBar============ -->
      <div
        id="add_event_toggle"
        class="width bg-black overflow-hidden flex-column d-none d-lg-flex"
      >
        <div
          class="py-3 d-flex justify-content-between align-items-center px-4 border_custom mb-2"
        >
        <h3 class="text-bool text-uppercase">POS MyProject</h3>
          <div id="hideMenu" class="cus-btn-s">
            <a  class="text-light" href="#">
             <span><i class="fa-solid fa-arrow-left"></i></span>
            </a>
          </div>
        </div>
        <div>
          <!-- box 1 -->
          <div class="mx-2 text-center mt-1 d-flex flex-column gap-3 mb-4">
            <div class="py-2 custom-bg-1 btnClick">
              <span><i class="fa-solid fa-list"></i></span>
              <b>List Product</b>
            </div>
            <div class="py-2 custom-bg-2 btnClick">
              <span> <i class="fa-solid fa-arrow-up-wide-short"></i></span>
              <b>List Order</b>
            </div>
          </div>
          <!-- box 2 -->
          <p class="ms-3">User</p>
          <div class="mx-2 d-flex flex-column gap-2">
              <div class="text-start py-2 btnClick px-4"> 
                  <a href="createUser.php" class="text-light">
                  <span class="me-1 fs-5"
                  ><i class="fa-regular fa-user"></i
                  ></span>
                  Create user
                  </a>  
            </div>
            <div>
              <a href="#">
                <div class="text-light fs-6 p-2 px-4 bg-hover rounded-1">
                  <span class="me-1 fs-5"><i class="fa-solid fa-user-check"></i></span>
                  Check user
                </div>
              </a>
              <a href="#">
                <div class="text-light fs-6 p-2 px-4 bg-hover rounded-1">
                  <span class="me-1 fs-5">
                    <i class="fa-solid fa-wrench"></i>
                  </span>
                  Settings
                </div>
              </a>
            </div>
          </div>
          <!-- box 3 -->
          <p class="ms-3 mt-4">Reviews</p>
          <div class="mx-2 d-flex flex-column gap-2">
            <div class="d-flex flex-column gap-2">
              <a href="../admin/admin.php">
                <div class="text-light  p-2 px-4  btnClick">
                  <span class="me-1 fs-5"
                    ><i class="fa-regular fa-eye"></i
                  ></span>
                    Product Pushing
                </div>
              </a>
              <a href="#">
                <div class="text-light fs-6 p-2 px-4 bg-hover rounded-1">
                  <span class="me-1 fs-5">
                    <i class="fa-solid fa-download"></i>
                  </span>
                  Order Count
                </div>
              </a>
              <a href="#">
                <div class="text-light fs-6 p-2 px-4 bg-hover rounded-1">
                  <span class="me-1 fs-5">
                    <i class="fa-regular fa-circle-down"></i>
                  </span>
                  Summary
                </div>
              </a>
              <a href="#">
                <div class="text-light fs-6 p-2 px-4 bg-hover rounded-1">
                  <span class="me-1 fs-5">
                    <i class="fa-solid fa-diagram-project"></i>
                  </span>
                  Estimation
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
      <!-- ================navbar================ -->
      <div class="w-100">
        <nav
          class="bg-black py-2 px-lg-2 d-flex align-items-center justify-content-between"
        >
          <!-- icon_menu show sidebar -->
          <div id="show-sidebar">
            <a class="cus-btn-s d_lg_none" href="#">
              <span class="fs-4"><i class="fa-solid fa-bars"></i></span>
            </a>
          </div>
          <!-- profile_user and Logout -->
          <ul class="nav align-items-center justify-content-lg-end">
            <li class="nav-item">
              <a
                class="nav-link text-dark d-flex align-items-center gap-1"
                href="#"
              >
                <div class="user-icon">
                  <?php
                   require_once "../dataseconnect.php";
                   $sql = "SELECT images FROM user_login WHERE userEmail = '".$_SESSION["user"]."'";
                   $result = $conn->query($sql);
                   if($result ->num_rows>0){
                    while($row = $result ->fetch_assoc()){?>
                      <img 
                      src="<?php echo htmlspecialchars(!empty($row['images']) ? 'uploads/' . $row['images'] : 'images/9334176.jpg'); ?>"
                      width="40"
                      height="40"
                      alt="user" />  
                    <?php   } } ?>
                  <img src="images/9334176.jpg" width="40" height="40" alt="user" />
                </div>
                <div class="d-flex position-relative">
                <h4 class="pt-2 fontSize text-uppercase">            
                  <?php
                    require_once "../dataseconnect.php";
                    $sql = "SELECT userName FROM user_login WHERE userEmail = '".$_SESSION["user"]."'";
                    $result = $conn->query($sql);

                    if($result->num_rows>0){
                      while($row = $result->fetch_assoc()){
                        echo $row["userName"];
                        
                       }
                     }                                    
                  ?>
                  <sup class="rounded-1 message">1</sup>
                  </h4>
                </div>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-light cus-btn-s rounded-3" href="Logout.php">
                <i class="fa-solid fa-sign-out-alt"></i>
                Logout
              </a>
            </li>
          </ul>
        </nav>
        <!--=============== Main Header =========-->
        <div>
          <div class="d-flex justify-content-center my-4 overflow-hidden">
            <div
              class="bg-light w-50 px-3 d-flex align-items-center rounded-pill overflow-hidden"
            >
              <div class="user-search-icon">
                <span><i class="fa-regular fa-user"></i></span>
              </div>
              <!-- --====-- -->
              <input
                id="live_search"
                class="custom-input bg-light"
                type="text"
                placeholder="searching"
                autocomplete="off"
              />
              <!------==== -->
              <span class="cus-btn-s"> Search </span>
            </div>
          </div>
          <!--=============Menu events and user showing =======-->
          <div class="bg-light mx-3 pt-3 rounded-1 overflow-hidden">         
            <!-- Animation text -->
            <div class="main-contain">
              <div>
                <h3 id="text-generate" class="mt-4 text-center">
                  UserManagement
                </h3>
              </div>     
            </div>
            <!--------------- box user header-------------------->
            <div
              class="mt-4 d-flex flex-column custom-scroll  box-user-h gap-2 rounded-1"
            >
              <!--show user from database-->
              <div id="searchresult" class="gap-2 d-flex flex-column">

              </div>
             </div>      
          </div>
        </div>
        <!-- ----------------------------------- -->
        <div>
      </div>
      </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="index.js"></script>
  </body>
</html>
