<?php
if(isset($_POST["Save"])){
      $p_name = $_POST["p_name"];
      $p_qty = $_POST["p_quantity"];
      $p_cate = $_POST['p_category']; 
      $p_desc = $_POST["p_description"];
      $p_price = $_POST["p_price"];
      $file = $_FILES["file"];
      $fileName = $_FILES["file"]["name"];
      $file_tmp = $_FILES["file"]["tmp_name"];
      $file_size = $_FILES["file"]["size"];
      $file_error = $_FILES["file"]["error"];
      //==============>
      $p_price_int = floatval($p_price);   
      $p_qty_double = floatval($p_qty);
      $total = 0;
      $total = $p_price_int * $p_qty_double;
      // print_r($file);
      //=============>
      $error = array();
      if(empty($p_name) || empty($p_qty) || empty($p_cate) || empty($p_desc) || empty($p_price)){
            array_push($error, "All feilds are required.");
            header("Location: admin.php"); 
      }if(count($error) > 0){
            foreach($error as $errors){
                  echo "<div class='alert alert-danger'>$errors</div>";
            }
      }else{
            include('../dataseconnect.php');
            if($file_error === 0){
                  if($file_size > 300097){
                        echo "<div class='alert alert-danger'>File is too big bro! </div>";                 
                  }else{
                        $img_ex = pathinfo($fileName, PATHINFO_EXTENSION);
                        $img_ex_lc = strtolower($img_ex);
                        $allowed_exs = array("jpg", "jpeg", "png");
                        if(in_array($img_ex_lc, $allowed_exs)){
                              $new_img_name = uniqid("IMG-", true).'.'.$img_ex_lc;
                              $img_upload_path = 'uploads/'.$new_img_name;
                              move_uploaded_file( $file_tmp, $img_upload_path);
                              //=======Uploading=======>
                              $sql = "INSERT INTO product(p_name, p_category, p_price, p_quantity, p_total, p_Images, p_decs ) VALUES (?, ?, ?, ?, ?, ?, ?)";
                              if($stmt = mysqli_prepare( $conn, $sql)){
                                         mysqli_stmt_bind_param( $stmt, "sssssss", $p_name,  $p_cate,  $p_price, $p_qty, $total,  $new_img_name,$p_desc  );
                                     if(mysqli_stmt_execute( $stmt)){
                                          // ==== 
                                                   
                                          // ======
                                          header("Location: admin.php");                                      
                                     }else{
                                          echo "<div class='alert alert-danger'>Error  update: ".mysqli_stmt_error($stmt)."</div>";
                                     }
                              }else{
                                     echo "<div class='alert alert-danger'>Failed to prepare statement.</div>";
                              }
                              mysqli_close($conn);
                             
                        }else{
                              echo "You can only upload JPEG, JPG, or PNG files.";

                        }                  
                  }
            }else{
                  echo "Error  file!";
                 
            }
            

      }
}