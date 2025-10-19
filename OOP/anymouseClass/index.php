<?php

// Regullar Class


include_once "class/simpleClass.class.php";
$ojb = new simpleClass();
$ojb->helloWolrd();

// anymous class

$newObj = new class(){
      public function helloWolrd(){
            echo "Hello world";
      }
};

$newObj->helloWolrd();