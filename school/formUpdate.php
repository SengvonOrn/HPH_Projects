<?php
include("redisterconn.php");
if (isset($_GET['id'])) {
    $id = $_GET['id']; 
    $sql = "SELECT * FROM tbl_a17 WHERE id = '$id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (isset($_POST['update'])) {
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $sex = $_POST['sex'];
            $day = $_POST['day'];
            $month = $_POST['month']; 
            $year = $_POST['year'];  
            $db = $year . '-' . $month . '-' . $day;
            // $dob = $row['dob'];
            $address = $_POST['address'];
            $languages = implode(",", $_POST['language']); 
            // $updateSql = "UPDATE tbl_a17 SET firstName='$firstName' and lastName = '$lastName' WHERE id='$id'";     
            $updateSql = "UPDATE tbl_a17 SET firstName='$firstName', lastName='$lastName', sex = '$sex', dob= '$db', adress = '$address', languages = '$languages'  WHERE id='$id'";

            if ($conn->query($updateSql) === TRUE) {
                  // header("Location: demoredidter.php");
                echo "Record updated successfully.<br>";
            } else {
                echo "Error updating record: " . $conn->error;
            }
        }
    } else {
        echo "No record found with ID: $id";
     
      //   $db = explode("-", $dob);
      //   $y = $add[0];
      //   $m = $add[1];
      //   $d = $add[2];
      //   echo $d;

    }
} 

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <style>

            body{
                  background: blue;
                  display: flex;
                  flex-direction: row;
                  justify-content: center;
                  align-items: center;
                  height: 100vh;
                  font-family: sans-serif;
            }
            h2{
                  color: white;
                  text-align: center;
            }
            .content{
                  background: gray;
                  padding: 10px 15px;
                  border-radius: 15px;
                  width: 500px;

            }
            .firt{
                  display: flex;
                  justify-content: space-evenly;
                  align-items: center;
                  margin-top: 20px;
            }

            .firt > label{
               
                  color: white;
                  font-size: 20px;
            }
            .firt input{
                  width: 70%;
                  padding: 10px 3px;
                  border: 1px solid white;
                  border-radius: 10px;
                  outline: none;
                  font-size: 18px;


            }
            .firt .rdio{
                  display: flex;
            }
            .rdio_content{
                  display: flex;
                  justify-content: space-between;
                  width: 300px;
                  margin-left: 18px;
                  margin-top: 10px;
                  color: white;
                  font-size: 18px;
            }
            .select_content{
                  display: flex;
                  justify-content: space-between;
                  width: 450px;
                  margin-left: 18px;
                  margin-top: 15px;
                  color: white;
                  font-size: 18px;
            }
            .select_content .w{
                  width: 60px;
            }
            .address{
                  display: flex;
                  justify-content: space-between;
                  margin-top: 15px;
                  width: 95%;
                  margin-left: 18px;
                  margin-top: 15px;
                  color: white;
                  font-size: 18px;
                 

            }
            textarea{
                  width: 350px;
                  border-radius: 10px;
                  height: 120px;
                  padding: 10px 5px;
                  resize: none;
                  overflow: hidden;
            }
            .checkbox{
                  display: flex;
                  flex-direction: column;
            }
            .checkcontent{
                  display: flex;
                  width: 210px;
                  margin-top: 15px;
                  justify-content: space-between;
                  color: white;
                  margin-left: 18px;
                  
            }
            .btn-style{
                  display: flex;
                  justify-content: center;
                  margin-top: 15px;
                  gap: 18px;
            }
            button{
                  border-radius: 5px;
                  font-weight: 500;
                  outline: none;
                  border: 1px solid transparent;
                  cursor: pointer;
            }
      
         
      </style>

</head>
<body>
<section class="main_content">
      <h2>Update Form Form</h2>
      <div class="content">
       <form action="" method="post">
            <div class="firt">
             <label>FirstName:</label>
             <input type="text" placeholder="firstname" name="firstName">
            </div>
            <div class="firt">
             <label>lastName:</label>
             <input type="text" placeholder="lastname" name="lastName" value="sengvon">




            </div>
            <!-- ------------------- -->
            <div class="rdio_content">
             <label>Sex:</label>
             <div>
                  <input type="radio" name="sex" value="M">Male
                  <input type="radio" name="sex" value="F">Female
             </div>
            </div>
            <!-- ---------------- -->
            <div class="select_content">
             <label>Date Of Birth:</label>
             <div class="center">
                  <label >Day</label>
                  <select name="day">
                  <?php
                         $day = 10;
                         for ($i = 1; $i <= $day; $i++) {
                              echo "<option name='day' value= '$i'> $i </option>"; 
                         }
                        // for ($i = 1; $i <= 31; $i++){
                        //       echo '<option value = "' . $i . '" ' . ($i == $d ? "selected" : "") .' > ' . $i . '</option>';
                        // }
                        ?>                       
                  </select>
                  <label >Month</label>
                  <select class="w" name="month">
                        <?php
                         $month = 12;
                         for ($i = 1; $i <= $month; $i++) {
                              echo "<option name='month' value= '$i'> $i </option>"; 
                         }
                        ?>
                  </select>
                  <label >Year</label>
                  <select class="w" name="year">
                     <?php
                        $current_yaer = date("Y");
                        for ($i = $current_yaer; $i > 2010; $i--) {
                              echo "<option name='year' value= '$i'> $i </opendir>";
                        }
                        ?>
                  </select>
             </div>
            </div>
           <!-- ------------------->
            <div class="address">
                  <label>Address</label>
                  <div class="textarea">
                    <textarea name="address"></textarea>
                  </div>
            </div>
            <!-- ------------ -->
            <div class="checkcontent">
            <label>Language</label>   
                  <div class="checkbox"> 
                        <div>
                        <input  name="language[]" type="checkbox" value="khmer">
                        <span>Khmer</span>
                        </div>
                        <div>
                        <input  name="language[]" type="checkbox" value="English">
                        <span>English</span>
                        </div>
                        <div>
                        <input name="language[]" type="checkbox"  value="Japen">
                        <span>Japen</span>
                        </div>
                        <div>
                        <input  name="language[]" type="checkbox" value="Chines">
                        <span>Chines</span>
                        </div>    
                  </div>
            </div>
            <!-- -------------- -->
            <div class="btn-style">           
                  <button name="update" type="submit">Update</button>
            </div>
       </form>
      </div>
</section>
<section class="table_content">
<div>
 <h1>My Table</h1>
 <?php
  
 ?>
</div>
</section>
</body>
</html>




<!-- $updateFields = [];

if (!empty($firstName)) {
    $updateFields[] = "firstName='$firstName'";
}

if (!empty($lastName)) {
    $updateFields[] = "lastName='$lastName'";
}

if (!empty($sex)) {
    $updateFields[] = "sex='$sex'";
}

if (!empty($dob)) {
    $updateFields[] = "dob='$dob'";
}

if (!empty($address)) {
    $updateFields[] = "address='$address'";
}

if (!empty($languages)) {
    $updateFields[] = "languages='$languages'";
}

// Ensure there are fields to update
if (!empty($updateFields)) {
    $updateSql = "UPDATE tbl_a17 SET " . implode(", ", $updateFields) . " WHERE id='$id'";
    
    // Execute the query using your preferred database interaction method
    // e.g., mysqli_query($connection, $updateSql);
} else {
    echo "No fields to update.";
} -->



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
      $sql = "SELECT * FROM product";
      $result = $conn->query($sql);
  }
//=======================>
if($result && $result->num_rows > 0)
{
      while($row = $result->fetch_assoc()){?>
      <table class="table table-bordered table-striped" style="table-layout: fixed; width: 100%;">
                  <tbody>
                    <tr>
                        <td style="width: 5%;"><?php echo htmlspecialchars($row["p_Id"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_name"]); ?></td>
                        <td style="width: 15%;"><?php echo htmlspecialchars($row["p_category"]); ?></td>
                        <td style="width: 15%;"><?php echo htmlspecialchars($row["p_price"]); ?></td>
                        <td style="width: 10%;"><?php echo htmlspecialchars($row["p_quantity"]); ?></td>
                        <td style="width: 15%;"><?php echo htmlspecialchars($row["p_total"]); ?></td>
                        <td style="width: 15%;"><?php echo htmlspecialchars($row["p_quantity"]); ?></td>
                        <td style="width: 15%;"><?php echo htmlspecialchars($row["p_decs"]); ?></td>                
                        <td style="width: 15%;">
                        <img
                        src="<?php echo htmlspecialchars(!empty($row['p_Images']) ? 'uploads/' . $row['p_Images'] : 'no'); ?>"
                        width="40"
                        height="40"
                        alt="product" />
                        </td>              
                    </tr>
                  </tbody>
      </table>
<?php } 
}else {
      echo "<p>No users found.</p>";
}
}?>