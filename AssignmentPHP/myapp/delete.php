<?php
require_once "../dataseconnect.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'])) {
    $userId = $_POST['userId'];

    // Check the role of the logged-in user from the session
    $sql = "SELECT role FROM user_login WHERE userEmail = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $_SESSION["user"]);
        $stmt->execute();
        $result = $stmt->get_result();
        $currentUser = $result->fetch_assoc();

        if ($currentUser) {
            // Check if the logged-in user is a 'super_man'
            if ($currentUser['role'] === 'super_man') {
                // Allow super_man to delete any user
                $deleteSql = "DELETE FROM user_login WHERE userId = ?";
                if ($deleteStmt = $conn->prepare($deleteSql)) {
                    $deleteStmt->bind_param("i", $userId);
                    


                    if ($deleteStmt->execute()) {
                        echo "<div class='alert alert-success'>User deleted successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Error deleting user: " . $deleteStmt->error . "</div>";
                    }
                    $deleteStmt->close();
                } else {
                    echo "<div class='alert alert-danger'>Failed to prepare delete statement.</div>";
                }
            } elseif ($currentUser['role'] === 'admin') {
                // Admins are not allowed to delete users
                echo "<div class='alert alert-danger'>Admins are not allowed to delete users.</div>";
            } else {
                echo "<div class='alert alert-danger'>You do not have permission to delete users.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Logged-in user not found.</div>";
        }

        $stmt->close();
    } else {
        echo "<div class='alert alert-danger'>Failed to prepare role check statement.</div>";
    }

    // Redirect to dashboard
    header("Location: dashboard.php");
    exit();
}

$conn->close();
?>
