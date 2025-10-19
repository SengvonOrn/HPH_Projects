<?php require_once ("conn.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<body>
      <a href="uploads.php">&#8592;</a>
      <?php
      
      $sql = "SELECT * FROM imges ORDER BY id DESC";
      $res = mysqli_query($conn, $sql);
       if(mysqli_num_rows($res)){
            while($imges = mysqli_fetch_assoc($res)){ ?>
            <div class="alb">
                  <img src="uploads/<?=$imges['image']?>">

            </div>

            
            <?php } }?>
      
</body>
</html>