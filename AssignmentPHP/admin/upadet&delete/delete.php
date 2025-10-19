<?php
require_once "../../dataseconnect.php";
if (isset($_GET['productId'])) {
    $productId = $_GET['productId'];

    // Fetch the old image file name from the database before deleting the record
    $oldImageQuery = "SELECT p_Images FROM product WHERE p_Id = ?";
    $oldStmt = $conn->prepare($oldImageQuery);
    $oldStmt->bind_param("i", $productId);
    $oldStmt->execute();
    $oldResult = $oldStmt->get_result();

    if ($oldResult->num_rows > 0) {
        $oldRow = $oldResult->fetch_assoc();
        $oldImagePath = '../uploads/' . $oldRow['p_Images'];

        // Delete the old image if it exists and is not the default placeholder
        if (!empty($oldRow['p_Images']) && file_exists($oldImagePath) && $oldRow['p_Images'] !== 'upload_area.png') {
            unlink($oldImagePath);
        }
    }
    // Now delete the record from the database
    $sql = "DELETE FROM product WHERE p_Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $productId);

    if ($stmt->execute()) {
        header("Location: ../admin.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Failed to delete product.</div>";
    }

    $stmt->close();
}

//==============================>

if (isset($_GET['user_Id'])) {
    $cu_id = intval($_GET['user_Id']); 
    $sql = "DELETE FROM address WHERE ad_Id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // Bind the parameter and execute the query
        $stmt->bind_param("i", $cu_id);

        if ($stmt->execute()) {
            echo "<p>Record with ID " . htmlspecialchars($cu_id) . " deleted successfully.</p>";
            header("Location: ../admin.php");
        } else {
            echo "<p>Error deleting record: " . $stmt->error . "</p>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "<p>Error preparing statement: " . $conn->error . "</p>";
    }
} else {
    echo "<p>User ID not provided.</p>";
}

// Close the database connection
$conn->close();

?>


