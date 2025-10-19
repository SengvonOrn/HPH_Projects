
<?php




// include 'include/person.inc.php';

include 'include/autholoader.inc.php';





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



// $person3 = new Person3("John Doe", "Helo", 30);
// $info = $person3->getName();
// print_r($info);

//==============================>

// $person4 = new Person4('John Doe', "Helo", 90, 20);

//    echo $person4->setCount();

//   echo Person4::$count;
//   Person4::getCount(10);
//   echo Person4::$count;

//=============classes==================>
$person = new Person\Person();
$house = new House("Green Villa", "New York");

echo $person->getName("person");
echo $person->setAge(12);
echo $house->getAddress();



?>

</body>
</html>