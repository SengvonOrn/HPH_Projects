<?php
abstract class Visa {
      public function visaPayment() {
            echo "Processing Visa payment...";
      }
      abstract public function getPayment();

      
}