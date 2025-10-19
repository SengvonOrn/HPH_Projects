<?php
 include("redisterconn.php");
//Insert=======================================>
if (isset($_POST['save'])) {
      $firstName = $_POST['firstName'];
      $lastName = $_POST['lastName'];
      $sex = $_POST['sex'];
      $day = $_POST['day'];
      $month = $_POST['month']; 
      $year = $_POST['year'];  
      $db = $year . '-' . $month . '-' . $day;
      $address = $_POST['address'];
      $languages = implode(",", $_POST['language']); 
      $sql = "INSERT INTO tbl_a17(firstName, lastName, sex, dob, Adress, languages) VALUES ('$firstName', ' $lastName',' $sex', '$db', '$address', '$languages' )";
      $conn->query($sql) === TRUE;
      echo "<script> alert('Register Successfully!Please login now!');</script>";
      header("Location: demoredidter.php");
    //   die();
  }
  //Update===>
  if(isset($_POST["update"])) {
  $firstName = $_POST['firstName'];
  $sql = "UPDATE tbl_a17 SET firstName='$firstName' WHERE id=58";
   $conn->query($sql);
  }
  //Delete===>
  if(isset($_POST['delet'])) {
      $delet_user = $_POST["users"];
      $sql = "DELETE FROM tbl_a17 WHERE id='$delet_user'";
      $conn->query($sql);
}
//Select All=======================================>
$sql = "SELECT * FROM tbl_a17";
$result = $conn->query($sql);
// =================================================>
if ($result->num_rows > 0) {

    echo "<table border='1'>";
    echo "<tr>
             <th>ID</th> <th>First Name</th> <th>Last Name</th> <th>Sex</th>
             <th>Date of Birth</th> <th>Address</th> <th>Languages</th>
          </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] .        "</td>";
        echo "<td>" . $row['firstName'] . "</td>";
        echo "<td>" . $row['lastName'] .  "</td>";
        echo "<td>" . $row['sex'] .       "</td>";
        echo "<td>" . $row['dob'] .       "</td>";
        echo "<td>" . $row['adress'] .    "</td>";
        echo "<td>" . $row['languages'] . "</td>";
        echo "<td>" . "<a href='formUpdate.php ?id=" . $row['id'] . "'>Update</a> " . "<a href='delete.php ?id=" . $row['id'] . "'>delet</a>" . "</td>";
        echo "</tr>";
    

    }
    echo "</table>";
    } 
    else {
    echo "No records found.";
    }
  $conn->close();
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Safely access the posted value
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    echo htmlspecialchars($name); // Escape output to prevent XSS
}

?>

<form method="post">
  <input type="text" value="sengvon" name="name">
  <button type="submit">Submit</button>
</form>
