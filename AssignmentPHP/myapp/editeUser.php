<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <script
      src="https://kit.fontawesome.com/07d72eb7ff.js"
      crossorigin="anonymous"
    ></script>
    <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="editUser.css" />
  </head>
  <body>
    <section id="bg-color" class="container w-25 p-3 rounded-3">
      <form action="" method="post" enctype="multipart/form-data">
        <!-- --==Profie Edite select userId from Update dashboard==-- -->
        <div class="d-flex justify-content-center">
          <div
            id="border"
            class="bg-primary d-flex justify-content-center position-relative"
          >     
          <?php
            require_once "../dataseconnect.php";
            if (isset($_GET["userId"])) {
                $userId = intval($_GET["userId"]); 
                $sql = "SELECT images FROM user_login WHERE userId = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $imagePath = !empty($row['images']) ? 'uploads/' . htmlspecialchars($row['images']) : 'images/9334176.jpg';
                        
                        ?>
                       
                        <div class="profiles">
                            <img
                                id="preview"
                                src="<?php echo $imagePath; ?>"
                                width="100"
                                height="100"
                                alt="Profile Picture"
                            />
                        </div>
                        <label id="editeUser" class="bg-danger position-absolute" for="img">
                        <img src="images/camera.png" width="20" alt="Image Preview" />
                        </label>
                        <input
                          name="file"
                          type="file"
                          id="img"
                          accept="image/*"
                          style="display: none"
                        />
                        <?php
                    }
                } else {
                    echo "<p class='text-danger'>No users found.</p>";
                }
                $stmt->close();
            } else {
                echo "<p class='text-danger'>No user ID provided.</p>";
            }
            ?>
          </div>
        </div>     
        <!-- ---=========All data profile insert for update=======---- -->
         <div>
         <?php
          // session_start();
          if(isset($_GET["userId"])){
            $userId = intval($_GET["userId"]);
          if(isset($_POST["update"])){
            $userName = trim($_POST["YourName"]);
            $position = trim($_POST["position"]);
            $sex = $_POST["sex"];
            $dob = $_POST["dob"];
            $userPhone = trim($_POST["phonNumber"]);
            // ----------------->
            $file =$_FILES["file"];
            $fileName = $_FILES["file"]["name"];
            $file_tmp = $_FILES["file"]["tmp_name"];
            $file_size = $_FILES["file"]["size"];
            $file_error = $_FILES["file"]["error"];
            //------------------->
            $error = [];
            if (empty($userName) || empty($position) || empty($sex) || empty($dob) || empty(  $userPhone)) {
              $error[] = "Name cannot be empty.";
            }
            if(count($error)> 0){
              foreach($error as $errors){
                echo "<div class='alert alert-danger'>$errors</div>";
              }
            }else{
              require_once "../dataseconnect.php";
              
              //------------------------- Prepare Images Update----------------------->
              if($file_error === 0){ // 0 = not error != error by print_r($file);
                if($file_size > 225000){
                  echo "<div class='alert alert-danger'> File is too big bro! </div>";
                }else{
                  $img_ex = pathinfo($fileName, PATHINFO_EXTENSION);
                  $img_ex_lc = strtolower($img_ex);
                  $allowed_exs = array("jpg", "jpeg", "png");
                  if(in_array($img_ex_lc, $allowed_exs)){
                    $new_img_name = uniqid("IMG-", true).'.'.$img_ex_lc;
                    $img_upload_path = 'uploads/'.$new_img_name;                   
                    move_uploaded_file( $file_tmp, $img_upload_path);
                    // =============================================================.
                      // Fetch the old image file name from the database
                      $oldImageQuery = "SELECT images FROM user_login WHERE userId = ?";
                      $oldStmt = $conn->prepare($oldImageQuery);
                      $oldStmt->bind_param("i", $userId);
                      $oldStmt->execute();
                      $oldResult = $oldStmt->get_result();
                      $oldRow = $oldResult->fetch_assoc();
                      $oldImagePath = 'uploads/' . $oldRow['images'];

                      // Delete the old image if it exists and is not the default placeholder
                      if (!empty($oldRow['images']) && file_exists($oldImagePath) && $oldRow['images'] !== 'images/9334176.jpg') {
                          unlink($oldImagePath);
                      }
                    // --------------------Update all Datail-------------------------->
                    
                    $sql = "UPDATE user_login SET userName =?, positions =?, gender =?, dob =?, images =?, userPhone =?  WHERE userId =?";
                    if($stmt = mysqli_prepare($conn, $sql)){
                      mysqli_stmt_bind_param($stmt, "ssssssi", $userName, $position, $sex, $dob, $new_img_name, $userPhone, $userId);
                    if(mysqli_stmt_execute( $stmt)){
                      echo "<div class='alert alert-success'>Update successful.</div>";

                    }else{
                      echo "<div class='alert alert-danger'>Error  update: ".mysqli_stmt_error($stmt)."</div>";
                    }
                    mysqli_stmt_close($stmt);
                    }else{
                      echo "<div class='alert alert-danger'>Failed to prepare statement.</div>";
                    }
                    mysqli_close($conn);
                    //-------------------------------------------------->
            
                  }else{
                    echo "You can only upload JPEG, JPG, or PNG files.";
                  }
                }           
              }else{
                echo "Error: $file_error";
              }
          // ---------------------------------->

            }
          }
          }
          if (isset($_POST["cancel"])) {
            $_SESSION["user"] = "yes";
            header("Location: dashboard.php");
            exit();
          }
          ?>
       </div>

        <!-- ---=====================user form====================---- -->

        <div class="mb-3">
          <label class="form-label">Your Name</label>
         <input type="text" name="YourName" class="form-control"  placeholder="Enter your name"/> 
   
        </div>
        <div class="mb-3">
          <label  class="form-label">Positions</label>
          <input
            type="text"
            class="form-control"
            name="position"
            placeholder="Enter your positions"
          />
        </div>

        <div class="d-flex gap-4 align-items-center">
          <label>Gander</label>
          <div class="d-flex">
            <input type="radio" name="sex" value="Male"/>
            <label class="ms-1 lh-sm">Male</label>
            <input class="ms-3" type="radio" name="sex" value="Female"/>
            <label class="ms-1 lh-sm">Female</label>
          </div>
        </div>
        <div class="mt-3 mb-3">
          <label>Date Of Birth</label>
          <input class="ms-2" type="date" name="dob"/>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input
            name="phonNumber"
            type="text"
            class="form-control"
            placeholder="Enter your phone"
          />
        </div>
        <div class="d-flex flex-grow-1 justify-content-between">
          <div>
            <input type="checkbox"/>
            <label class="ms-3 lh-sm">Remenber me</label>
          </div>
          <div>
            <a href="#">
              <span>Forget Password</span>
            </a>
          </div>
        </div>
        <div class="mb-3">
          <button  name="update" type="submit" class="btn btn-primary text-center w-100 mt-3">Update</button>
          <p class="fs-6 text-center mt-3">
            You want back          
              <button style="height: 20px; background: white" class="text-primary  ms-2 border-0  border-bottom border-2 border-primary" type="submit" name="cancel">    
                  back?
              </button>        
          </p>
        </div>
      </form>
    </section>
    <script src="edite.js"></script>
  </body>
</html>


