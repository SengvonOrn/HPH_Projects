<?php

$db_server = "localhost";
$db_user = "root";
$db_pass = 'seng#12$$von'; // Replace with your MySQL root password
$db_name = "businessdb";
// Attempt to establish a connection
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
if (isset($_POST['save'])) {
      $sql = "INSERT INTO student(id, stu_name, stu_age, stu_date) VALUES (2, 'seng', '22', '2004-07-12')";
      if ($conn->query($sql) === TRUE) {
          echo "Insert Successsfully";
      } else {
          echo "Insert not successfully";
      }
  }

?>

<form method = "post">
    <button name="save" type="submit"> INSERT </button>
</form>
