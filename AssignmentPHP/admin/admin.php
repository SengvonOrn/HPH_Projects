<?php
session_start();
if(!isset($_SESSION["user"])){
  header("Location: ../myapp/dashboard");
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
    <link rel="stylesheet" href="admin.css" />
  </head>
<body>                                        
  <!-- =========== -->
    <section class="position-sticky top-0 z-dex-1">
      <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid justify-content-between">
          <div>
            <a href="#" class="text-uppercase fs-3 text-bool ms-3"
              >POS MyProject</a
            >
          </div>
          <!-- ----method searching-one--- -->
          <div   class="justify-content-center py-2 overflow-hidden toggle_input_one_search">
            <div 
              class="bg-light px-3 d-flex align-items-center rounded-pill overflow-hidden border-custom-search"
            >
              <div class="user-search-icon">
                <span><i class="fa-regular fa-user"></i></span>
              </div>
              <input
               
                class="custom-input bg-light live_search"
                type="text"
                placeholder="searching"
                autocomplete="off"
              />
              <span class="btn-search"> Search </span>
            </div>
          </div>
          <!-- -----searching two------ -->
          <div   class="justify-content-center py-2 overflow-hidden toggle_input_two_search hid_input_two">
            <div 
              class="bg-light px-3 d-flex align-items-center rounded-pill overflow-hidden border-custom-search"
            >
              <div class="user-search-icon">
                <span><i class="fa-regular fa-user"></i></span>
              </div>
              <input
              
                class="custom-input bg-light live_search_two"
                type="text"
                placeholder="searching"
                autocomplete="off"
              />
              <span class="btn-search"> Search </span>
            </div>
          </div>
          <!-- ----------- -->
          <div class="d-flex">
            <button
              id="toggle-sibar"
              class="custom-nav-btn d-lg-none"
              type="submit"
            >
              <span><i class="fa-solid fa-bars"></i></span>
            </button>
            <a href="#" id="toggle_sms" class="navbar-brand me-4 d-none d-lg-block">
              <span class="custom-message"
                ><i class="fa-regular fa-bell"></i
              ></span>
              <div class="text-10px d-inline-flex">
                Message
              </div>
            </a>
            <a class="d-flex text-decoration-none">
                <div id="custom-profile" href="#" class="d-none d-lg-block">
                  <?php
                   require_once "../dataseconnect.php";
                   $sql = "SELECT images FROM user_login WHERE userEmail = '".$_SESSION["user"]."'";
                   $result = $conn->query($sql);
                   if($result ->num_rows>0){
                    while($row = $result ->fetch_assoc()){?>
                      <img 
                      src="<?php echo htmlspecialchars(!empty($row['images']) ? '../myapp/uploads/' . $row['images'] : 'images/9334176.jpg'); ?>"
                      width="40"
                      height="40"
                      alt="user" />  
                      
                    <?php     } } ?>
                    <img src="images/9334176.jpg" width="40" height="40" alt="user" />
                </div> 
                <div class="d-flex text-white ms-1 position-relative">
                <h4 class="pt-2 lead">            
                  <?php
                    require_once "../dataseconnect.php";
                    $sql = " SELECT userName FROM user_login WHERE userEmail = '".$_SESSION["user"]."'";
                    $result = $conn->query($sql);

                    if($result->num_rows>0){
                      while($row = $result->fetch_assoc()){
                        echo $row["userName"];
                        
                       }
                     }                                    
                  ?>
                  <sup class="rounded-1 msm-cust">1</sup>
                  </h4>
                </div>
                
            </a>

          </div>
        </div>
      </nav>
    </section>
    <!-- == button event ASIDEBAR====== -->
     <section class="position-fixed justify-content-end  z-dex-1  w-25 h-100 asideBar2 togglesms">
      <div class="text-light p-3">
      <ul class="d-flex bg-black justify-content-between list-unstyled p-2 rounded-3">
        <li><a href="#" class="text-light text-decoration-none">Product name</a></li>
        <li><a href="#" class="text-light text-decoration-none"><i class="fa-regular fa-bell"></i></a></li>
      </ul>
      </div>
     </section>
     <!-- == -->
     <section class="d-flex position-fixed z-dex-1 asideBar asideBartoggle">
       <div class="bg-dark w-100 h-100 px-3">
        <div class="d-flex justify-content-between w-100">
          <a href="#" class="navbar-brand text-light me-4">
            <span class="custom-message"
              ><i class="fa-regular fa-bell"></i
            ></span>
            <div class="text-10px d-inline-flex">
              Message
              <sub><span class="msm-cust">1</span></sub>
            </div>
          </a>
          <div>
            <button id="hideAsibar" class="custom-nav-btn">
              <span><i class="fa-solid fa-arrow-left"></i></span>
            </button>
          </div>
        </div>
        <div class="d-flex flex-column w-100 align-items-center">
          <a href="#" class="navbar-brand">
            <div id="custom-profile-2">
              <img
                src="images/seng.png"
                alt=""
                width="77"
                height="77"
                class="d-inline-block align-text-top"
              />
            </div>
          </a>
          <h4 class="text-light fs-6 border-2 border-bottom">sengvon orn</h4>
        </div>
        <div
          class="d-flex justify-content-center py-2 overflow-hidden mt-2"
        ></div>
      </div>
    </section>

    <!-- Header -->
    <section class="d-flex w-h position-fixed">
      <div class="w-25 mx-lg-3 d-flex flex-column align-items-center">
        <div class="w-100 mt-4 btnClick">
          <a href="#" class="nav-link text-light"
            ><span class="me-1 lead"
              ><i class="fa-brands fa-product-hunt"></i
            ></span>
            Add Item
          </a>
        </div>
        <div class="w-100 mt-4 btnClick">
          <a href="#" class="nav-link text-light">
            <span class="me-1 lead"><i class="fa-solid fa-list"></i></span>
            List Item
          </a>
        </div>
        <div class="w-100 mt-4 btnClick">
          <a href="#" class="nav-link text-light">
            <span class="me-1 lead"
              ><i class="fa-solid fa-arrow-up-wide-short"></i
            ></span>
            Order Item
          </a>
        </div>
        <div class="w-100 mt-4 btnClick">
          <a href="../myapp/dashboard.php" class="nav-link text-light">
            <span class="me-1 lead"
              ><i class="fa-solid fa-gauge"></i></i
            ></span>
            dashbord
          </a>
        </div>
      </div>
      <!--======Data======= -->
      <div class="custom-w-h overflow-hidden position-relative">
        <div>
          <div id="addItem" class="w-100 h-100 g-position-1 show">
            <form  action="classPusing.php" method="post" enctype="multipart/form-data"
              class="d-flex bg-light gap-5 w-100 h-100 justify-content-evenly text-custom"
            >
              <div class="d-flex flex-column gap-5">
                <div>
                  <h4>Upload Product</h4>
                  <label for="img" class="custom-img">
                    <img
                      id="preview"
                      src="images/upload_area.png"
                      width="150"
                      alt="Image Preview"
                    />
                  </label>
                  <input
                    name="file"
                    type="file"
                    id="img"
                    accept="image/*"
                    style="display: none"
                  />
                </div>
                <div>
                  <label> Product Name </label>
                  <input  name="p_name" type="text" class="form-control" />
                </div>
                <div>
                  <label>Product category </label>
                  <select  name="p_category" class="form-select" aria-label="Default select example">
                  <option  selected>selection</option>
                  <?php
                  $category = array('Ice cream', 'Food', 'Noodle', 'Cake', 'Sangwich', 'Berger');    
                  foreach ($category as $cat) {?>
                    <option  name="p_category" value="<?php echo $cat;?>"><?php echo $cat;?></option>
                  <?php }?> 
                </select>
                </div>
                <div>
                  <label> Product Quantity </label>
                  <input  name="p_quantity" type="number" class="form-control" />
                </div>
                <div>
                  <label> Product Price </label>
                  <input  name="p_price" type="number" class="form-control" step="0.01" inputmode="decimal" />
                </div>
              </div>
              <div class="w-50">
                <h4>Descriptions</h4>
                <textarea              
                  name="p_description"
                  class="form-control h-50"
                  placeholder="Leave a comment here"
                ></textarea>
                <div class="d-flex gap-3 mt-2">
                  <button name="Save" id="btn_save" type="submit" class="btn btn-primary">Save</button>
                </div>
              </div>
            </form>
          </div>
          <!-- List Item -->
          <div id="ListItem" class="w-100 h-100 g-position-2">
            <div
             class="d-flex flex-column w-100 h-100 bg-light overflow-hidden"
            >
              <table class="table table-bordered table-striped" style="table-layout: fixed; width: 100%; font-size: 14px; font-weight: 500; margin:0">
                <thead>
                  <tr>
                    <th style="width: 5%;">P_Id</th>
                    <th style="width: 10%;">P_Name</th>
                    <th style="width: 10%;">P_Category</th>
                    <th style="width: 10%;">P_Price</th>
                    <th style="width: 10%;">P_Quantity</th>
                    <th style="width: 10%;">P_Total_Price</th>
                    <th style="width: 10%;">P_Total_Qty</th>
                    <th style="width: 10%;">P_desc</th>
                    <th style="width: 16%;">P_Images</th>                    
                  </tr>
                </thead>
              </table>
              <div id="searchresult" class="w-100 custom-overflow">
              </div>
            </div>
          </div>
          <!--  ==List order== -->
            <div id="Order" class="w-100 h-100 g-position-3">
              <div
                class="d-flex flex-column h-100 bg-light w-100 overflow-hidden"
              >
                <table  class="table table-bordered table-striped" style="table-layout: fixed; width: 100%; font-size: 14px; font-weight: 500; margin:0">
                  <thead>
                    <tr>
                      <th style="width: 5%; font-size: 15px;">ID</th>
                      <th style="width: 8%; font-size: 15px;">Name</th>
                      <th style="width: 5%; font-size: 15px;">City</th>
                      <th style="width: 5%; font-size: 15px; ">Home</th>
                      <th style="width: 10%; font-size: 15px;">Phone</th>
                      <th style="width: 7%; font-size: 15px;">Payment</th>
                      <!-- ====== -->
                      <th style="width: 6%; font-size: 15px;">Street</th>
                      <th style="width: 8%; font-size: 15px;">Date</th>
                      <th style="width: 10%; font-size: 15px;">Command</th>
            
                      <th style="width: 20%; font-size: 15px;">Item</th>
                    </tr>
                  </thead>
                </table>
                <div id="searchresult_two"  class="w-100 custom-overflow">
                </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="admin.js"></script>
  </body>
</html>
