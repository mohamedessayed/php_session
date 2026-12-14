<?php



if (isset($_GET['submit'])) {
    # code...
    if (isset($_GET['keyword'])) {
    # code...
    $userInput = $_GET['keyword'];
    echo $userInput;
}
} else {
    # code...
    header("location:../index.php");
}



