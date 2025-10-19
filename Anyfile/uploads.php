
<?php
    if(isset($_POST["submit"])){
      require_once ("conn.php");

        $file = $_FILES["file"];

        $fileName = $_FILES["file"]["name"];
        $fileTmpName = $_FILES["file"]["tmp_name"];
        $fileSize = $_FILES["file"]["size"];
        $fileError = $_FILES["file"]["error"];
        
        if($fileError === 0){
            if($fileSize > 125000){ // Check file size
                echo "File is too big!";
            } else {
                $img_ex = pathinfo($fileName, PATHINFO_EXTENSION);
                $img_ex_lc = strtolower($img_ex);  // Convert to lowercase
                $allowed_exs = array("jpg", "jpeg", "png"); // Allowed file extensions

                if(in_array($img_ex_lc, $allowed_exs)){
                    $new_img_name = uniqid("IMG-", true).'.'.$img_ex_lc;
                    $img_upload_path = 'uploads/'.$new_img_name;
                    move_uploaded_file($fileTmpName, $img_upload_path); // Use $fileTmpName here

                    // insert into database table for uploaded files
                    $sql = "INSERT INTO imges(image) VALUES ('$new_img_name')";
                    mysqli_query($conn, $sql);
                    header("Location: Views.php");
                   
                    


                } else {
                   $em = "You are not allowed to";
                    echo "You can only upload JPG, JPEG, or PNG files!";
                }
            }
        } else {
            echo "Error uploading file!";
            exit();
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<body>
      <?php if(isset($_GET['error'])):?>
      <p><?php echo $_GET['error']; ?></p>
      <?php endif ?>

      <form action="uploads.php" method="post" enctype="multipart/form-data">

         
            <input type="file" name="file">
             <button type="submit" name="submit">uploading</button>
            
      </form>  
</body>
</html>