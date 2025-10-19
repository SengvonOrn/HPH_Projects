<?php
session_start();

if (isset($_POST["submit"])) {
    require_once "../../dataseconnect.php"; // Ensure this file has correct connection details

    // Retrieve and sanitize user input
    $productId = $_POST['product_id'] ?? '';
    $orderName = $_POST['order_name'] ?? '';
    $orderPrice = $_POST['order_price'] ?? 0;
    $orderQuantity = $_POST['order_qty'] ?? 0;

    $_SESSION["p_Id"] = $productId;

    // Images ==============================>


    // Calculate the total price
    $totalPrice = $orderPrice * $orderQuantity;

    // Get customer email from session
    $custemail = $_SESSION["customer"];

    // Check for empty input fields and validate
    $errors = [];
    if (empty($orderQuantity)) {
        $errors[] = "Quantity field is required.";
    }
    if (!empty($errors)) {
        // Display all errors
        foreach ($errors as $error) {
            echo "<div class='alert alert-danger'>$error</div>";
        }
        return; // Stop further execution if there are validation errors
    }
    // Get customer ID using prepared statement
    $sql = "SELECT cus_Id FROM customer WHERE cus_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $custemail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $cus_Id = $row["cus_Id"]; // Customer ID for order tracking

        // Insert into `orderproduct` table
        $sql = "INSERT INTO orderproduct (p_Id, order_name, order_price, order_qty, cus_Id, order_Total) VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssddid", $productId, $orderName, $orderPrice, $orderQuantity, $cus_Id, $totalPrice);
        if ($stmt->execute()) {
            // Optionally insert into `invoice` table
            $orderImages = ""; // Define this properly if it's used
            $confirm = "notconfirm";
            $sql = "INSERT INTO invoice (p_Id, order_name, order_price, order_qty, order_images, cus_Id, order_Total, confirm) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssddsids", $productId, $orderName, $orderPrice, $orderQuantity, $orderImages, $cus_Id, $totalPrice, $confirm);

            if ($stmt->execute()) {
                header("Location: ../index1.php");
                echo "<div class='alert alert-success'>Invoice created successfully.</div>";       
            } else {
                echo "<div class='alert alert-danger'>Error occurred during the invoice: " . $stmt->error . "</div>";
            }

            // Redirect after successful operations
            // header("Location: ../index1.php");
        } else {
            echo "<div class='alert alert-danger'>Error occurred during the order: " . $stmt->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>No customer found with this email.</div>";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
