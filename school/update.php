$order = $_POST["order_id"];
      $order_nam = $_POST["order_n"];
      $order_p = $_POST["order_p"];
      $order_q = $_POST["order_q"];
      $order_to = $_POST["order_t"];

      //==>

      $cust_name = $_POST["cust_name"];
      $Street = $_POST["Street"];
      $home = $_POST["home"];
      $phone = $_POST["phone"];
      $commant = $_POST["commant"];
      //==>
      $Totalpayment = $_POST["Totalpayment"];
      session_start();

      $user = $_SESSION["user"];

      echo $cust_name. " ". $Street . " ".$home. ". $phone. " . ".$commant. ";

      print_r($order);
      print_r( $order_nam);
      print_r( $order_p);
      print_r(  $order_q);
      print_r(  $order_to);

      echo $user;
      echo   $Totalpayment;