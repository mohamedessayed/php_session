<?php

// strtolower
// strtoupper

if (strtolower($_SERVER['REQUEST_METHOD']) === 'post') {
    # code...
    if (isset($_POST['username'])) {
        # code...
        echo $_POST['username']."<br />";
    }

    if (isset($_POST['emailaddress'])) {
        # code...
        echo $_POST['emailaddress']."<br />";
    }

    if (isset($_POST['password'])) {
        # code...
        echo $_POST['password']."<br />";
    }
} else {
    # code...
    header("location:../index.php",true,301);
}
