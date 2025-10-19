<?php
//===============================>
$localhost = "127.0.0.1:4306";

$db_server = $localhost;
$db_user = "root";
$db_pass = ''; // Replace with your MySQL root password
$db_name = "a17_database";

// Attempt to establish a connection

// try{
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);


// }catch(mysqli_sql_exception){
//     echo "Connection failed: ";

// }

// if ($conn) {
//     echo "Connection successfully";
// } else {
//     echo "Connection failed: ";
// }

if (isset($_POST['save'])) {
    $sql = "INSERT INTO tbl_a17(firstName, lastName, sex, dob, Adress, language) VALUES ('Kane', 'Lee','M', '2004-07-12', 'Cam', 'Khm' )";
    if ($conn->query($sql) === TRUE) {
        echo "Insert Successsfully";
    } else {
        echo "Insert not successfully";
    }
}
?>

<form method = "post">
    <button name="save" type="submit"> INSERT </button>

</form>

