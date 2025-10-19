<?php
if (isset($_POST["submit"])) {
    require_once "../../dataseconnect.php"; // Include database connection
    session_start();


    // Ensure the user is logged in
    if (!isset($_SESSION["customer"])) {
        echo "User not logged in.";
        header("Location: ../customLog/Cust_login.php");
      
        exit;
    }
    else{       
$user = $_SESSION["customer"];
    // Fetch the customer ID using the session email
$sql = "SELECT cus_Id FROM customer WHERE cus_email = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $custId = $row['cus_Id']; // Store the customer ID
    } else {
        echo "Customer not found.";
        exit;
    }
    $stmt->close();
} else {
    echo "Error preparing SQL statement: " . $conn->error;
    exit;
}

// Delete the order from `orderproduct` table
$sql = "DELETE FROM orderproduct WHERE cus_Id = ?";
if ($stmt = $conn->prepare($sql)) {
$stmt->bind_param("i", $custId);
if ($stmt->execute()) {
    echo "Order deleted successfully.";
} else {
    echo "Error deleting order: " . $stmt->error;
}
$stmt->close();
} else {
echo "Error preparing SQL statement: " . $conn->error;
exit;
}

// Update the last row in the `invoice` table
$username = $_POST['cust_name'];
$street = $_POST['street'];
$home = $_POST['home'];
$phone = $_POST['phone'];
$commant = $_POST['commant'];
$Totalpayment = $_POST['Totalpayment'];
date_default_timezone_set("Asia/Phnom_Penh");
$myTime = date("Y-m-d H:i:s"); 
$p_Id = $_SESSION["p_Id"];
$sql = " INSERT INTO address (Datetime, street, homnumber, phonenumber, commant, payamount, cus_Id, p_Id, username) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
if ($stmt = $conn->prepare($sql)) {
$stmt->bind_param("sssssssss", $myTime,  $street, $home, $phone, $commant, $Totalpayment, $custId, $p_Id, $username );
if ($stmt->execute()) {
    echo "Last row updated successfully.";
    header("Location: ../index1.php");
} else {
    echo "Error occurred during the update: " . $stmt->error;
}
$stmt->close();
} else {
echo "Failed to prepare SQL statement: " . $conn->error;
}

// Close the database connection
$conn->close();


    }

}














