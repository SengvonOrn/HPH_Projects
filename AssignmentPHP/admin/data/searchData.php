<?php
session_start();
require_once "../../dataseconnect.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['input'])) {
    $input = trim($_POST['input']);
    $getId = $_SESSION['user_Id'];

    if (empty($getId)) {
        die("User not logged in.");
    }
    if (!empty($input)) {
        $sql = "SELECT i.in_Id, i.confirm, i.order_name, i.order_qty, i.order_price, i.order_Total, p.p_Images 
                FROM invoice i 
                JOIN product p ON i.p_Id = p.p_Id 
                WHERE i.cus_Id = ? AND i.order_name LIKE ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $searchTerm = "%" . $input . "%";
            $stmt->bind_param("is", $getId, $searchTerm);
        } else {
            die("Error preparing statement: " . $conn->error);
        }
    } else {
        $sql = "SELECT i.in_Id, i.confirm, i.order_name, i.order_qty, i.order_price, i.order_Total,i.cus_Id, p.p_Images 
                FROM invoice i 
                JOIN product p ON i.p_Id = p.p_Id 
                WHERE i.cus_Id = ? 
                ORDER BY i.p_Id DESC";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $getId);
        } else {
            die("Error preparing statement: " . $conn->error);
        }
    }
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            ?>
            <form action="confirm.php" method="post">
                <table class="table table-bordered m-0 table-striped" style="table-layout:  fixed; width: 100%;  font-size: 14px;">
                    <tbody>
                    <tr>
                        <td><?php echo htmlspecialchars($row['in_Id']); ?></td>
                        <td><?php echo htmlspecialchars($row['order_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['order_qty']); ?></td>
                        <td>$ <?php echo htmlspecialchars($row['order_price']); ?></td>
                        <td>$ <?php echo htmlspecialchars($row['order_Total']); ?></td>
                        <td>
                            <img src="../uploads/<?php echo htmlspecialchars($row['p_Images']); ?>" alt="Product Image" style="width: 40px; height: 40px;">
                            <?php if ($row['confirm'] === "confirm") { ?>
                                <button type="button" class="btn ms-3 p-2 text-white badge bg-dark">Ready</button>   
                            <?php } else { ?>
                               
                                <button name="submit" type="submit" class="btn ms-3 p-2 text-white badge bg-success">confirm</button>
                            <?php } ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </form>
            <?php
        }
    } else {
        echo "<tr><td colspan='6'>No records found.</td></tr>";
    }

    $stmt->close();
} else {
    echo "<tr><td colspan='6'>Invalid request.</td></tr>";
}
?>
