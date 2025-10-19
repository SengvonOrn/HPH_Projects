<?php
if (isset($_POST["Update"])) {
    $getID = $_POST["providerID"];
    $p_name = $_POST["p_name"];
    $p_qty = $_POST["p_quantity"];
    $p_price = $_POST["p_price"];
    $p_cate = $_POST["p_category"];
    $p_des = $_POST["p_description"];

    // Calculate total price
    $p_price_int = floatval($p_price);
    $p_qty_double = floatval($p_qty);
    $total_price = $p_price_int * $p_qty_double;

    $file = $_FILES["file"];
    $fileName = $file["name"];
    $file_tmp = $file["tmp_name"];
    $file_size = $file["size"];
    $file_error = $file["error"];

    $error = [];

    // Validate inputs
    if (empty($p_name)) $error[] = "Product name is required.";
    if (empty($p_qty)) $error[] = "Product quantity is required.";
    if (empty($p_price)) $error[] = "Product price is required.";
    if (empty($p_cate)) $error[] = "Product category is required.";
    if (empty($p_des)) $error[] = "Product description is required.";

    // Validate file upload
    if ($file_error === 0) {
        if ($file_size > 225000) {
            $error[] = "File is too large. Maximum allowed size is 225KB.";
        } else {
            $img_ex = pathinfo($fileName, PATHINFO_EXTENSION);
            $img_ex_lc = strtolower($img_ex);
            $allowed_exs = ["jpg", "jpeg", "png"];
            if (!in_array($img_ex_lc, $allowed_exs)) {
                $error[] = "Invalid file format. Only JPG, JPEG, and PNG are allowed.";
            }
        }
    } else {
        $error[] = "File upload error. Please try again.";
    }

    // Display errors if any
    if (!empty($error)) {
        foreach ($error as $err) {
            echo "<div class='alert alert-danger'>$err</div>";
        }
    } else {
        include('../../../dataseconnect.php');

        // Handle file upload
        $new_img_name = uniqid("IMG-", true) . '.' . $img_ex_lc;
        $img_upload_path = '../../uploads/' . $new_img_name;
         move_uploaded_file($file_tmp, $img_upload_path);
        

        // Fetch the old image file name from the database
        $oldImageQuery = "SELECT p_Images FROM product WHERE p_Id = ?";
        $oldStmt = $conn->prepare($oldImageQuery);
        $oldStmt->bind_param("i", $getID);
        $oldStmt->execute();
        $oldResult = $oldStmt->get_result();
        $oldRow = $oldResult->fetch_assoc();
        $oldImagePath = '../../uploads/' . $oldRow['p_Images'];

        // Delete the old image if it exists and is not the default placeholder
        if (!empty($oldRow['p_Images']) && file_exists($oldImagePath) && $oldRow['p_Images'] !== '../../images/upload_area.png') {
            unlink($oldImagePath);
        }
        //=============================>

        // Update the product details in the database
        $sql = "UPDATE product SET p_name=?, p_category=?, p_price=?, p_quantity=?, p_decs=?, p_total=?, p_Images=? WHERE p_Id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $p_name, $p_cate, $p_price, $p_qty, $p_des, $total_price, $new_img_name, $getID);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Update successful.</div>";
            header("Location: ../update.php");
            exit;
        } else {
            echo "<div class='alert alert-danger'>Error updating record: " . $stmt->error . "</div>";
        }
        $stmt->close();
    }
}

if (isset($_POST["back"])) {
    header("Location:../../admin.php");
    exit;
}
?>
