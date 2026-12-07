<?php


$students = [
"Ahmed" => [85, 90, 78],
"Mohamed" => [60, 75, 80],
"Sara" => [95, 92, 98],
"Ali" => [40, 55, 50],
"Mona" => [88, 85, 90]
];

$averages = [];
$pass = [];
$fail = [];


echo "Student Averages: <br />";


foreach ($students as $name => $grades) {
    # code...
    $average = array_sum($grades) / count($grades);

    $averages[$name] = $average;

    echo "$name: ". number_format($average,2) ."<br />";

    if ($average >= 60) {
        # code...
        array_push($pass,$name);
    } else {
        array_push($fail,$name);
    }

}

$highest = max($averages);
$lowest = min($averages);


$highest_student = array_search($highest,$averages);
$lowest_student = array_search($lowest,$averages);


echo "<br> Highest Average: <br>";
echo "$highest_student - ". number_format($highest,2);

echo "<br> Lowest Average: <br>";
echo "$lowest_student - ". number_format($lowest,2);

echo "<br> Passed Students: <br>";
echo implode(', ',$pass);

echo "<br> Failed Students: <br>";
echo implode(', ',$fail);

echo "<br> Ranking: <br>";

arsort($averages);

$rank = 1;

foreach ($averages as $name => $average) {
    # code...

    echo "$rank. $name - " . number_format($average,2) . "<br >";
    $rank ++;
}




