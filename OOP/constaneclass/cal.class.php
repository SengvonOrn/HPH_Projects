<?php
// scop Resolution Operator (::)

// first class =>

class FirstClass{
      const EXAMPLE = "You can't change this.";
      public static function test(){
            $testting = "world";


            echo self::EXAMPLE;



            return $testting;
      }
}

// $a = FirstClass::test();
// echo $a;


// seceond class

class SecondaryClass extends FirstClass{
      // property
      public static $staticeProperty = " A statice propery";

      // Method
      public static function anotherTest(){
            echo parent::EXAMPLE;
            echo self::$staticeProperty;

            return null;
      }
}


$b = SecondaryClass::anotherTest(); 
echo $b;