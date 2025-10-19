<?php
include 'includes/class-autoload.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<body>
      <?php
      // $test = new Test();
      // $test->getUsers();
      // $test->getUserStmt(1, 'Sengvun');
      // $test->addUser("test", "messages");
      //  $test->deleteUser(2);
      // $test->updateUser(1, "Car", "Vanda");

      //================> MVC===========>

      $user = new UserViews();
      $user->showUser("vanda");


      // $create = new UserController();
      // $create->createUser("vanda", "sokin");

      //====================================>

      ?>
      
</body>
</html>