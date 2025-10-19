<?php
include "../../dataseconnect.php";

if (isset($_GET['order_Id'])) {
    $_Order_Id = $_GET['order_Id'];

    // First, delete from `orderproduct`
    $sql1 = "DELETE FROM orderproduct WHERE order_Id = '$_Order_Id'";

    if ($conn->query($sql1) === TRUE) {
        // Then, delete from `invoice`
        $sql2 = "DELETE FROM invoice WHERE in_Id= '$_Order_Id'";

        if ($conn->query($sql2) === TRUE) {
            header("Location: ../index1.php");
        } else {
            echo "Error deleting record from invoice: " . $conn->error;
        }
    } else {
        echo "Error deleting record from orderproduct: " . $conn->error;
    }
}


$conn->close();
?>
