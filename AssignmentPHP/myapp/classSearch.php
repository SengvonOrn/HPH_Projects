<?php
require_once "../dataseconnect.php";
if (isset($_POST["input"])) {
    $input = $_POST["input"];
    if (!empty($input)) {
        $sql = "SELECT * FROM user_login WHERE userName LIKE ?";
        $stmt = $conn->prepare($sql);
        $searchTerm = "%" . $input . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT * FROM user_login";
        $result = $conn->query($sql);
    }
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) { ?>
            <div>
                <div class="d-flex align-items-center justify-content-between custom-bg-user gap-2">
                    <div class="p-2 ms-2">
                        <a href="#" class="text-dark d-flex align-items-center gap-2">
                            <div class="user-icon">
                                <img
                                    src="<?php echo htmlspecialchars(!empty($row['images']) ? 'uploads/' . $row['images'] : 'images/9334176.jpg'); ?>"
                                    width="40"
                                    height="40"
                                    alt="user" />
                            </div>
                            <div class="d-flex position-relative">
                                <h4 class="pt-2 fontSize text-dark">
                                    <?php echo htmlspecialchars($row['userName']); ?>
                                    <sup class="rounded-1 message">New</sup>
                                </h4>
                            </div>
                        </a>
                    </div>
                    <div class="d-flex gap-1 me-1">
                        <form action="delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                            <input type="hidden" name="userId" value="<?php echo htmlspecialchars($row['userId']); ?>">
                            <button type="submit" class="custom-btn delete" style="border: none; font-weight:bold">
                                <span>Delete</span>
                            </button>
                        </form>
                        <a href="editeUser.php?userId=<?php echo htmlspecialchars($row['userId']); ?>" class="custom-btn update">
                            <span>Update</span>
                        </a>
                    </div>
                </div>
            </div>
        <?php }
    } else {
        echo "<p>No users found.</p>";
    }
}
?>
