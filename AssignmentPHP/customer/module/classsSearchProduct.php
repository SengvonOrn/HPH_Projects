<?php
include("../../dataseconnect.php");
if (isset($_POST["input"])) {
    $input = $_POST["input"];    
    // Prepare the SQL query
    if (!empty($input)) {
        $sql = "SELECT * FROM product WHERE p_name LIKE ?";
        $stmt = $conn->prepare($sql);
        $searchTerm = '%' . $input . '%';
        $stmt->bind_param("s", $searchTerm);
      
      } else {
        $sql = "SELECT * FROM product ORDER BY p_Id DESC";
        $stmt = $conn->prepare($sql);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) { 
            $productId = $row['p_Id'];
            ?>                     
                     <form   action="module/addProduct.php"  method="post" enctype="multipart/form-data">
                          <div>
                              <div class="bg-dark col text-light rounded-2 mt-3">
                                  <img id="img-menu"
                                    src="<?php echo htmlspecialchars(!empty($row['p_Images']) ? '../admin/uploads/' . $row['p_Images'] : 'no'); ?>"
                                    alt="product" class="rounded-top"
                                    />
                                     
                                    <!-- === -->
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($productId); ?>" />
                                    <input type="hidden" name="order_name" value="<?php echo htmlspecialchars($row["p_name"]); ?>" />
                                    <input type="hidden" name="order_price" value="<?php echo htmlspecialchars($row["p_price"]); ?>" />
                                    <input type="hidden" name="order_qty" id="hidden_order_qty_<?php echo $productId; ?>" value="0" />
                                    <!-- === -->
                                  <div class="mt-2">
                                      <div class="d-flex align-items-center justify-content-between">
                                          <h5><?php echo htmlspecialchars($row["p_name"]); ?></h5>
                                          <div id="cust-btn-order" class="d-flex align-items-center">
                                              <span id="btn"  class="btn-order-1  position-absolute" data-product-id="<?php echo $productId; ?>" onclick="updateQuantity(-1, '<?php echo $productId; ?>')">
                                                  <img src="images/remove_icon_red.png"
                                                       alt="Remove" />
                                              </span>
                                              <span id="order_qty_<?php echo $productId; ?>" class="number-amount px-1 mx-1 text-center position-absolute">0</span>
                                              <span id="btn" class="btn-order-2 position-absolute" onclick="updateQuantity(1, '<?php echo $productId; ?>')">
                                                  <img src="images/add_icon_green.png" alt="Add" />
                                              </span>
                                          </div>
                                      </div>
                                      <p class="font">
                                          <?php echo htmlspecialchars($row["p_decs"]); ?>
                                          <span>
                                              <img src="images/rating_starts.png" width="80" height="15" alt="Rating" />
                                          </span>
                                      </p>
                                      <div class="d-flex align-items-center justify-content-between">
                                          <button  name="submit" type="submit" class="cus-btn-s border-0 btn-order">Add to Chat</button>
                                          <span name="order_price" class="text-light fs-4 me-2">$<?php echo htmlspecialchars($row["p_price"]); ?></span>
                                      </div>
                                  </div>
                              </div>
                          </div> 
                     </form>
        <?php }
    } else {
        echo "<p>No products found.</p>";
    }
    
    $stmt->close();
} else {
    echo "<p>Invalid request.</p>";
}
?>
