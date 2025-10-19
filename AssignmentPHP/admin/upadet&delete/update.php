<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="upadate.css" />
    <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="card">
      <div class="d-flex justify-content-center">
        <form
          action="module/pushUpdate.php"
          method="post"
          enctype="multipart/form-data"
          class="d-flex justify-content-center flex-column"
        >
          <div class="d-flex flex-column text-start w-100">
             <?php
             require_once "../../dataseconnect.php";
             
             if(isset($_GET["productId"])){
              $productId = intval($_GET["productId"]);
              $sql = "SELECT * FROM product WHERE p_Id = ?";
              $stmt = $conn ->prepare($sql);
              $stmt ->bind_param("i", $productId);
              $stmt ->execute();
              $result = $stmt ->get_result();
              if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){ 
                  $imagePath = !empty($row["p_Images"]) ? "../uploads/" . htmlspecialchars($row["p_Images"]) : "../images/upload_area.png";
              
                  ?>
                  <i class="d-flex align-items-center flex-column">
                  <h4>Upload Product</h4>
                  <label for="img" class="custom-img">
                    <img
                      id="preview"
                      src="<?php echo $imagePath ?>"
                      width="150"
                      height="150"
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
                  
                </i>
            <?php }
            }else{
              echo "No product found";
                          
            }
            $stmt->close();
            } else{
              ?>
              <div class="d-flex align-items-center flex-column">
                <h4>Upload Product</h4>
                <label for="img" class="custom-img">
                  <img
                    id="preview"
                    src="../images/upload_area.png"
                    width="150"
                    height="150"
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
                <?php 
            } ?>

             <?php
             if(isset($_GET["productId"]))
             $productId = intval($_GET["productId"]);?>
             <input type="hidden" name="providerID" value="<?php echo $productId ; ?>">
            <?php
             ?>
            <div>
              <label> Product Name </label>
              <input name="p_name" type="text" class="form-control" />
            </div>
            <div class="d-flex gap-2">
              <div>
                <label> Product Quantity </label>
              
                <input name="p_quantity" type="text" class="form-control" />
              </div>
              <div>
                <label> Product Price </label>
                <input name="p_price" type="text" class="form-control"/>
              </div>
            </div>
            <div>
              <label>Product category </label>
              <select
                name="p_category"
                class="form-select"
                aria-label="Default select example"
              >
                <option selected>selection</option>
                <?php
                  $category = array('Ice cream', 'Food', 'Noodle', 'Cake', 'Sangwich', 'Berger');    
                  foreach ($category as $cat) {?>
                <option name="p_category" value="<?php echo $cat;?>">
                  <?php echo $cat;?>
                </option>
                <?php }?>
              </select>
            </div>
          </div>
          <div class="w-100 ms-2">
            <h4>Descriptions</h4>
            <textarea
              name="p_description"
              class="form-control"
              placeholder="Leave a comment here"
            ></textarea>
            <div class="d-flex gap-3 mt-2">
              <button name="Clear" type="submit" class="btn btn-danger">
                clear
              </button>
              <button name="Update" type="submit" class="btn btn-success">
                Update
              </button>
              <button name="back" type="submit" class="btn btn-info">
                back
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
    <script src="upadte.js"></script>
  </body>
</html>
