<?php
include("./conn.php");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />
    <script src="jquery-3.7.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  </head>
  <body>

  <div id="commands">
    <?php
    $sql = "select * from commands LIMIT 2";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
      while($row = mysqli_fetch_assoc($result)){
        echo "<p>". $row["author"]. "</p>";
        echo "<p>". $row["messages"]. "</p>";
      }
    }
    ?>
  </div>
  <button class="btn btn-dark" id="btn-more">
      Show more command
  </button>






<div>
<div id="test">
      <h1>First content</h1>
    </div>
    <button id="btn" class="btn btn-primary mt-3">Click to change</button>
</div>
    <!-- Change to .js or add type="module" if using .mjs -->
    <script src="bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js"></script>
    <script src="index.js"></script>
  </body>
</html>
