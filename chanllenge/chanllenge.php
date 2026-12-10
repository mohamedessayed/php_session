<?php


#  Accept an array of grades and return the student's average.

function calculateAverage($grades) {
    $total = array_sum($grades);
    $count = count($grades);

    if ($count === 0 ) {
        # code...
        return 0;
    }

    return $total/$count;

}

# Accept the average and return a letter grade using these rules:

function getGrade($average) {
    return match (true) {
        $average >= 90 =>'A' ,
        $average >= 80 =>'B' ,
        $average >= 70 =>'C' ,
        $average >= 60 =>'D' ,
        default =>'F' ,
    };
}

#Accept the average and return whether the student passed (a score of 60 or higher is a pass)

function isPassed($average) {
    return $average >= 60;
}

# Display the student's name, average, letter grade, and pass/fail status.

function displayStudentResult($student) {
    $average = calculateAverage($student['grades']);
    $grade = getGrade($average);
    $status = isPassed($average) ? "Pass" : "Fail";

    echo "Student: ".$student['name']. "<br>";
    echo "Average: ".$average. "<br>";
    echo "Grade: ".$grade. "<br>";
    echo "Status: ".$status. "<br>";
    echo "...................................................". "<br>";

}

# Bonus Challenge

function getTopStudent($students){

    $high_average = -1;
    $top_student = null;

    foreach ($students as $student) {
        # code...
        $average = calculateAverage($student['grades']);
        
        if ($average > $high_average) {
            # code...
            $high_average = $average;
            $top_student = $student['name'];
        }
    }

    return $top_student;
    
}

#problem solve

$students = [
    [
    "name" => "Ahmed",
    "grades" => [90, 85, 95]
    ],
    [
    "name" => "Mohamed",
    "grades" => [50, 60, 55]
    ],
    [
    "name" => "Ali",
    "grades" => [70, 75, 80]
    ]
];

foreach ($students as $student) {
    # code...
    displayStudentResult($student);
}

echo "Top Student: ". getTopStudent($students);