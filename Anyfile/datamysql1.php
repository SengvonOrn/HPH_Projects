<?php

$db_server = "localhost";
$db_user = "root";
$db_pass = 'seng#12$$von'; // Replace with your MySQL root password
$db_name = "pos";

// Attempt to establish a connection
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);


if (isset($_POST['save'])) {
      $sql = "INSERT INTO stock(stock_name, stock_date, stock_in, stock_out) VALUES ('Pizza', '2024-11-20', 5, 4)";
      if ($conn->query($sql) === TRUE) {
          echo "Insert Successsfully";
      } else {
          echo "Insert not successfully";
      }
  }

  if(isset($_POST['select'])){
      $sql = "SELECT * FROM stock";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
          // output data of each row
          while($row = $result->fetch_assoc()) {
              echo "Name: ". $row["stock_name"]. " - Date: ". $row["stock_date"]. " - In: ". $row["stock_in"]. " - Out: ". $row["stock_out"]. "<br>";
          }
      } else {
          echo "0 results";
      }
  }
  if(isset($_POST['update'])){
      $sql = "UPDATE stock SET stock_in=6 WHERE stock_name='Pizza'";
      if ($conn->query($sql) === TRUE) {
          echo "Update Successsfully";
      } else {
          echo "Update not successfully";
      } 

  }
  
  if(isset($_POST['delete'])){
      $sql = "DELETE FROM stock WHERE stock_id=5";
      if ($conn->query($sql) === TRUE) {
          echo "Delete Successsfully";
      } else {
          echo "Delete not successfully";
      }
  }
  




?>
<form method = "post">
    <button name="save" type="submit"> INSERT </button>
    <button name="select" type="submit"> select </button>
    <button name="update" type="submit"> update </button>
    <button name="delete" type="submit"> delete </button>
</form>