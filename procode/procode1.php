<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      
</head>
<body  style="background: gray;">
      <form action="index.php" method="post">
            <label>Enter a counter</label>
            <input type="text" name="country">
            <input type="submit">
      </form>
     
</body>
</html>

<?php
// isset() = Return TRUE if a variable is declared and not null
// empty() = Return TRUE if a variable is not declared, false

// $username = "Sengcode";
// $username = null;
// echo isset($username);
// if(isset($username)){
// echo "variable set";
// }else{
//  echo "variable not set";
// }
//===>
$username = "Sengcode";
// $username = null;
// $username = false;
if(empty($username)){
echo "variable is empty";
}else{
 echo "variable not empty";
}



//=============================================================>
// associate array = An array made of key => value pairs =>

// $capition = array("Japan" => "Tokyo", 
//                   "SouthKorea"=>"Seour", 
//                   "USA"=> "Vasinton",
//                   "Cambodia"=> "Phnom Penh");


//  $capition["aa"] = "born done";
// $capition["born done"] = "done";
// array_pop($capition)....
// array_sift($capition)...

// foreach($capition as $key => $value){
//       echo "{$key} - {$value} <br/>";
// }
//==>
// $key = array_keys($capition);
// foreach($key as $key){
//       echo "{$key} <br/>";
// }
// //==>
// $value = array_values($capition);
// foreach($value as $value){
//       echo "{$value} <br/>";
// }
//==>
// $capition = array_flip($capition);
// foreach($capition as $key => $value){
//       echo "{$key} = {$value} <br/>";
// }
//==>
// $capition = array_reverse($capition);
// foreach($capition as $key => $value){
//       echo "{$key} = {$value} <br/>";
// }
// echo count($capition)
// $capital = $_POST['country'];
// $capital =  $capition[$_POST["country"]];
// echo $capital

// ----------------------------------------->

// $food = array("a", "b", "c");
// // $food[0] = 'g';
// // array_push($food, "oooo", "kkk");
// // array_pop($food);
// // array_shift($food);
// $food = array_reverse($food);
// // foreach($food  as $food){
// //       echo $food . "<br/>";
// // }
// echo count($food)


// --------------------------------------->

// $radius = $_POST['radius'];
// $circumference = null;
// $area = null;
// $valumn = null;



// $circumference = 2 * pi() * $radius;

// $circumference = round($circumference, 2);

// $area = pi() * pow($radius, 2);

// $area = round($area, 2);

// $valumn = 4/3 * pi() * pow($radius, 3);
// $valumn = round($valumn);


// echo" Circumference: = {$circumference} cm <br> ";
// echo" Area: = {$area} cm^2 <br> ";
// echo" Valumn = {$valumn}cm^3  <br>";


//--------------------------------------------------------->
  // $total = abs($x);
      // $total = round($x);
      // $total = floor($x);
      // $total = ceil($x);
      // $total = sqrt($x);
      //------------------
      // $total = pow($x, $y);
      // $total = max($x, $y, $z);
      // $total = min($x, $y, $z);
      // $total = pi();
      // $total = rand(1, 6); 

?>
