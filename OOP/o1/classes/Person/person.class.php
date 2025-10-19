<?php

// class Person {
//      protected $first = "sengvun"; // use only inheritance to other class or class members
//      private $last = "alwestern";
//      private $age = 35;

// }

// class Pet extends Person {
//       public function owner() {
//             $a = $this->first;

//             return $a;
//       }
// }

// //====================================>
// class Person2 {
//       public $name;
//       public $eyesColor;
//       public $age;

//       public function setName($name){
//             $this->name = $name;


//             return $name;
//       }

//       public function calculate($age){
//             return $this->age * 2;
//       }

// }

// //================constructure============================>

// class Person3 {

//       private $name;
//       private $eyesColor;
//       private $age;

//       public function __construct($name, $eyesColor, $age){
//             $this->name = $name;
//             $this->eyesColor = $eyesColor;
//             $this->age = $age;

//       }

//       // Method access independent __construct function

//       public function setName($name){
//             $this->name = $name;
//       }
//       public function getName(){
//             // return [
//             //     'name' => $this->name,
//             //     'eyesColor' => $this->eyesColor,
//             //     'age' => $this->age
//             // ];
//             return "Eyes: $this->eyesColor, Age: $this->age";
//         }
        
// }

//====================================static==========ojb====================>

// class Person4 {
//       public static $count = 1;
//       public $name;
//       public $eyesColor;
//       public $age;

//       public function __construct($name, $eyesColor, $age, $count) {
//             $this->name = $name;
//             $this->eyesColor = $eyesColor;
//             $this->age = $age;
//             self::$count += $count;
//       }
//       public function setCount(){
//             return self::$count;
//       }

//       public static function getCount($count){
//             return self::$count = $count;
//       }

// }

//====================================getter and setter====================>
namespace Person;



class Person {
      private string $name;
      private int $age;
  

      public function getName($name) {
          return $this->name = $name;
      }
      public function setAge($age) {
          return $this->age = $age;
      }
}

