<?php
include('../dataseconnect.php');

if (isset($_POST['input'])) {
    $input = $_POST["input"];

    // Build the SQL query based on input
    if (!empty($input)) {
        $sql = "SELECT DISTINCT 
                    a.ad_Id, a.cus_Id, a.Datetime, a.street, a.homnumber, 
                    a.phonenumber, a.payamount, a.username, a.commant, 
                    p.p_Images,
                    c.cus_name,
                     i.confirm
                FROM address a
                JOIN product p ON a.p_Id = p.p_Id 
                JOIN invoice i ON p.p_Id = i.p_Id
                JOIN customer c ON a.cus_Id = c.cus_Id
                WHERE c.cus_name LIKE ?";
        $stmt = $conn->prepare($sql);
        $searchTerm = "%" . $input . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT DISTINCT 
        a.ad_Id, a.cus_Id, a.Datetime, a.street, a.homnumber, 
        a.phonenumber, a.payamount, a.username, a.commant, 
        p.p_Images, 
        c.cus_name,
        i.confirm
    FROM address a
    JOIN product p ON a.p_Id = p.p_Id 
    JOIN invoice i ON p.p_Id = i.p_Id 
    JOIN customer c ON a.cus_Id = c.cus_Id
    ORDER BY a.ad_Id DESC
    "; 
        $result = $conn->query($sql);
    }
    if ($result && $result->num_rows > 0) {
        echo '<table class="table table-bordered table-striped">
                <tbody>';
        while ($row = $result->fetch_assoc()) {
            echo '<tr>
                    <td style="width: 5%; font-size: 13px;">' . htmlspecialchars($row["ad_Id"]) . '</td>
                    <td style="width: 10%; font-size: 13px;">' . htmlspecialchars($row["cus_name"]) . '</td>
                    <td style="width: 5%; font-size: 13px;">' . htmlspecialchars($row["username"]) . '</td>
                    <td style="width: 5%; font-size: 13px;">' . htmlspecialchars($row["homnumber"]) . '</td>
                    <td style="width: 10%; font-size: 13px;">' . htmlspecialchars($row["phonenumber"]) . '</td>
                    <td style="width: 7%; font-size: 13px;">$' . htmlspecialchars($row["payamount"]) . '</td>
                    <td style="width: 6%; font-size: 13px;"> Street ' . htmlspecialchars($row["street"]) . '</td>
                    <td style="width: 8%; font-size: 13px;">' . htmlspecialchars($row["Datetime"]) . '</td>
                    <td style="width: 10%; font-size: 13px;">' . htmlspecialchars($row["commant"]) . '</td>
                    <td style="width: 20%; font-size: 13px;">
                    <img src="uploads/' . htmlspecialchars($row["p_Images"]) . '" alt="Product Image" style="width: 50px; height: auto;">';
            if ($row['confirm'] === "confirm") {
                echo '<a href="data/data.php?user_Id=' . htmlspecialchars($row['cus_Id']) . '" class="btn btn-success ms-3">Complete</a>
                      <a href="upadet&delete/delete.php?user_Id=' . htmlspecialchars($row['ad_Id']) . '" class="btn btn-danger ms-3">Delete</a>';
            } else {
                echo '<a href="data/data.php?user_Id=' . htmlspecialchars($row['cus_Id']) . '" class="btn btn-primary ms-3">Check</a>';
            }

            echo '</td>
                </tr>';
        }
        echo '</tbody>
            </table>';
    } else {
        echo "<p>No users found.</p>";
    }
} else {
    echo "<p>Input not provided.</p>";
}

// Close the database connection
mysqli_close($conn);
