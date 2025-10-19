<?php
include('../dataseconnect.php');
if(isset($_POST['input'])){
   $input = $_POST["input"];
   if (!empty($input)) {
      $sql = "SELECT * FROM product WHERE p_name LIKE ?";
      $stmt = $conn->prepare($sql);
      $searchTerm = "%" . $input . "%";
      $stmt->bind_param("s", $searchTerm);
      $stmt->execute();
      $result = $stmt->get_result();
  } else {
      $sql = "SELECT * FROM product ORDER BY p_Id DESC";
      $result = $conn->query($sql);
  }
//=======================>
if($result && $result->num_rows >= 0)
{
      while($row = $result->fetch_assoc()){?>
      <table class="table table-bordered table-striped" style="table-layout:  fixed; width: 100%;  font-size: 14px;">
                  <tbody>
                    <tr>
                        <td style="width: 5%;"><?php echo htmlspecialchars($row["p_Id"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_name"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_category"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_price"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_quantity"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_total"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_quantity"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_decs"]); ?></td>                
                        <td style="width: 16%;">
                        <img
                        src="<?php echo htmlspecialchars(!empty($row['p_Images']) ? 'uploads/' . $row['p_Images'] : 'no'); ?>"
                        width="40"
                        height="40"
                        class="rounded-3"
                        alt="product" />
                        <div class="d-inline-flex ms-3">
                        <a href="upadet&delete/delete.php?productId=<?php echo htmlspecialchars($row['p_Id']) ?>" class="text-decoration-none bg-danger link-light p-1 rounded-3">Delete</a>
                        <a href="upadet&delete/update.php?productId=<?php echo htmlspecialchars($row['p_Id']) ?>" class="text-decoration-none ms-2 bg-primary link-light p-1 rounded-3">Update</a>
                        </div>                    
                        </td>              
                    </tr>
                  </tbody>
      </table>
<?php } 
}else {
      echo "<p>No users found.</p>";
}
}?>


