<?php
session_start();
session_destroy();
// header("Location: editeUser.php");
if(isset($_GET["userId"])){
      $_SESSION["userId"] = $_GET["userId"];
      echo $_SESSION["userId"];
      
}
?>
//===========
//  session_start(); 
//          require_once "dataseconnect.php";
//             if(isset($_GET["userId"])){
//               $userId = intval($_GET["userId"]); // Sanitize userId to prevent SQL injection 
//               $sql = "SELECT * FROM user_login WHERE userId = $userId";
//               $result = $conn->query($sql);
//               if($result->num_rows > 0){
//                 $row = $result->fetch_assoc();
//                 if(isset($_POST["update"])){
//                   $nameUpdate = $_POST['YourName'];
//                   $updateSql = "UPDATE user_login SET userName = '$nameUpdate' WHERE userId = $userId";
               
//                   if($conn->query($updateSql) == TRUE){
//                     echo "Recording successful";
  
//                   }else{
//                     echo "Recording failed";
//                   }
  
  
//                 } 

//               }else{
//                 echo "Recording failed";
//               }
//             }
          
//          if(isset($_POST["cancel"])){  
//           $_SESSION["user"] = "yes";    
//           header("Location: dashboard.php");

//          }
// // ==================
// $number = 6;
// echo $userId;
// if (isset($_POST['update'])) {
//     $userName = trim($_POST['YourName']); 
//     $error = [];

//     if (count($error) > 0) {
//         foreach ($error as $errors) {
//             echo "<div class='alert alert-danger'>$errors</div>";
//         }
//     } else {
//         require_once "dataseconnect.php";
//         $sql = "UPDATE user_login SET userName = ? WHERE userId = ?";
//         if ($stmt = mysqli_prepare($conn, $sql)) {
//             mysqli_stmt_bind_param($stmt, "si", $userName,  $number );
//             if (mysqli_stmt_execute($stmt)) {
//                 echo "<div class='alert alert-success'>Update successful.</div>";
//             } else {
//                 echo "<div class='alert alert-danger'>Error occurred during the update: " . mysqli_stmt_error($stmt) . "</div>";
//             }
//             mysqli_stmt_close($stmt);
//         } else {
//             echo "<div class='alert alert-danger'>Failed to prepare statement.</div>";
//         }
//         mysqli_close($conn);
//     }
// }
///-------------


<?php
// Connect to the database
require_once "dataseconnect.php";
$sql = "SELECT * FROM user_login";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) { ?>                    
          <div id="searchresult"  class="d-flex align-items-center justify-content-between custom-bg-user">
              <div class="p-2 ms-2">
                  <a href="#" class="text-dark d-flex align-items-center gap-2">
                      <div class="user-icon">
                       <img
                        src="<?php echo htmlspecialchars(!empty($row['images']) ? 'uploads/' . $row['images'] : '9334176.jpg'); ?>"
                        width="40"
                        height="40"
                        alt="user" />
                      </div>
                      <div class="d-flex position-relative">
                          <h4 class="pt-2 fontSize">
                              <?php echo $row['userName']; ?>
                              <sup class="rounded-1 message">New</sup>
                          </h4>
                      </div>
                  </a>
              </div>
              <div class="d-flex gap-1 me-1">
                   <form action="delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        <input type="hidden" name="userId" value="<?php echo $row['userId']; ?>">
                        <button type="submit" class="custom-btn delete" style="border: none; font-weight:bold">
                            <span>Delete</span>
                         </button>
                   </form>
                  <a href="editeUser.php?userId=<?php echo $row['userId']; ?>" class="custom-btn update">
                      <span>Update</span>
                  </a>
              </div>
          </div>
    <?php }
} else {
  echo "<p>No users found.</p>";
}
?>