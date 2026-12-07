<?php


// $variable = ["Mohamed"];

// echo "Welcome $variable[0]";


##loop

// for ($i=0; $i < -1 ; $i++) { 
//     # code...
//     echo "Hello $i <br />";
// }


// $i = 0;


// while($i < -1){
//     echo "Hello $i <br />";

//     $i++;
// }

// $i = 0;

// do{
//     echo "Hello $i <br />";
//     $i++;
// }while($i < -1);


## Array


$frineds = ["ali", "mohamed", "ahmed"];


// var_dump($frineds);


$numbers = array(1,10,20,40);

$numbers[4]= 100;
$numbers[count($numbers)]= 200;

$numbers_v2 = [500,1,600];

## array functions

array_push($numbers,400);
array_unshift($numbers,400);
array_pop($numbers);
array_shift($numbers);
$numbers_after_slice = array_slice($numbers,1,2);
array_splice($numbers,3,1,500);
$result = array_reverse($numbers);
$sum = array_sum($numbers);
$merged = array_merge($numbers,$numbers_v2);
$diff = array_diff($numbers,$numbers_v2);



// var_dump($numbers);

// echo "<br />";
// echo "<br />";

// sort($numbers,SORT_REGULAR);
// asort($numbers);
// sort($numbers);


// var_dump($numbers);



// Associative Array


// $friend_row = ["id"=>1,"name"=>"ali","age"=>20];


// foreach ($friend_row as $key => $value) {
//     # code...
//     echo "$key <====> $value <br />";
// }


$friend_table = [
    ["id"=>1,"name"=>"ali","age"=>20],
    ["id"=>2,"name"=>"moamen","age"=>15],
];


// foreach ($friend_table as $row) {
//     # code...
//     foreach ($row as $key => $value) {
//         # code...
//         echo "$key <====> $value <br />";
//     }

//     echo "================================== <br />";
// }


// foreach ($friend_table as $row) {
//     # code...
//     if ($row['age'] > 17) {
//         # code...
//         echo $row['name']. "<br />";
//     }
// }








