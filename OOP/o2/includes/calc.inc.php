<?php
declare(strict_types = 1);
include 'autholoader.inc.php';

try{
      $oper = $_POST["oper"];
      $um1 = $_POST["num1"];
      $num2 = $_POST["num2"];

      $calc = new Calc($oper, (int)$um1, (int)$num2);

      echo "Result is:  " . $calc->calculator() . "<br/>";

}catch(Exception $e){
    echo "Error: " . $e->getMessage();  
}

//================================>
// interfaces

interface PaymentInterface {
      public function payNow();
      public function paymentProcess();  
  }

  interface LoginInterface {
      public function loginFirst();
      public function paymentProcess();  
  }
  
//  =============>

  class Paypal implements PaymentInterface, LoginInterface {
      public function loginFirst() {
          echo "Logging in to Paypal...<br>";
      } 
      public function payNow() {
          echo "Paying via Paypal...<br>";
      }
  

    //   ============>

      public function paymentProcess() {
          $this->loginFirst();
          $this->payNow();
      }
  }

// =====================>

  class BankTransfer implements PaymentInterface, LoginInterface {
      public function loginFirst() {
          echo "Logging in to BankTransfer login...<br>";
      }
  
      public function payNow() {
          echo "Paying via BankTransfer payNow...<br>";
      }
  
      public function paymentProcess() {
          $this->loginFirst();
          $this->payNow();
      }
  }


  class Visa implements PaymentInterface {
      public function payNow() {
          echo "Paying via Visa...<br>";
      }
  
      public function paymentProcess() {
          $this->payNow();
      }
  }
  
  class Cash implements PaymentInterface {
      public function payNow() {
          echo "Paying via Cash...<br>";
      }
  
      public function paymentProcess() {
          $this->payNow();
      }
  }
//   =======================>
  class BuyProduct {
      public function buy(PaymentInterface $payType) {
          $payType->paymentProcess();
       
          
      }

      public function onlinePay(LoginInterface $payType) {
            $payType->paymentProcess();
      }
  }
  
  // Example Usage
  $payType = new Paypal();  
  
  $buyProduct = new BuyProduct();
  
  $buyProduct->buy($payType); 

  $buyProduct->onlinePay($payType);
  