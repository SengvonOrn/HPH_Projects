<?php
include("./conn.php");
$commantNewCount = $_POST['commandNewCount'];

$sql = "select * from commands LIMIT $commantNewCount";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0){
  while($row = mysqli_fetch_assoc($result)){
    echo "<p>". $row["author"]. "</p>";
    echo "<p>". $row["messages"]. "</p>";

  }
}
