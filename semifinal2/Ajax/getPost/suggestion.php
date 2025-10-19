<?php
$existingNames = array("Deni Alwestern", "hello", "world", "sengvun", "seng");

if (isset($_POST["suggestion"])) {
    $name = $_POST['suggestion'];
    if(!empty($name)){
      foreach ($existingNames as $existingName) {
            if (stripos($existingName, $name) !== false) {
                echo htmlspecialchars($existingName) . "<br/>";
            }
        }
    }
}
