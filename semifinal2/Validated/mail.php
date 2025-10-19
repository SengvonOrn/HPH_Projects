<?php
$errorEmpty = false;
$errorEmail = false;

if (isset($_POST["submit"])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $message = $_POST['message'];

    if (empty($name) || empty($email) || empty($message) || empty($gender)) {
        echo "<span class='form-error'>All fields are required!</span>";
        $errorEmpty = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<span class='form-error'>Invalid email address!</span>";
        $errorEmail = true;
    } else {
        echo "<span class='form-success'>Form submitted successfully!</span>";
    }
} else {
    echo "<span class='form-error'>An error occurred!</span>";
}
?>

<script>

        $("#mail-name, #mail-email, #mail-message, #mail-gender").removeClass("input-error");

        var errorEmpty = "<?php echo $errorEmpty; ?>";
        var errorEmail = "<?php echo $errorEmail; ?>";

        if (errorEmpty === true) {
            $("#mail-name, #mail-email, #mail-message, #mail-gender").addClass("input-error");
        }
        if (errorEmail === true) {
            $("#mail-email").addClass("input-error");
        }

        if (errorEmpty === false && errorEmail === false) {
            $("#mail-name, #mail-email, #mail-message, #mail-gender").val("");
        }
</script>
