<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<style>
      body{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
      }
  
</style>
<body>
      
<div>
      <form action="radio.php" method="post">
            <input type="radio" name="credit_cart" value="Male"> Male <br>
            <input type="radio" name="credit_cart" value="Female"> Female <br>
            <input type="radio" name="credit_cart" value="interested"> Interested <br>
            <input type="submit" name="confirm" value="confirm">
      </form>

</div>

      
</body>
</html>

<?php

if(isset($_POST['confirm'])){

      if(isset($_POST["credit_cart"])){
            $credit_cart = $_POST['credit_cart'];
            echo "You selected: ". $credit_cart;
            
      }else{
            echo "You didn't select any gender.";
      }


    
}
?>