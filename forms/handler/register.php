<?php

// strtolower
// strtoupper

if (strtolower($_SERVER['REQUEST_METHOD']) === 'post') {
    # code...
    if (isset($_POST['username'])) {
        # code...
        $username =  trim(htmlspecialchars($_POST['username']));

        if (empty($username)) {
            # code...
            echo "username is required <br />";
        }else{

        echo $username."<br />";
} 
        
    }

    if (isset($_POST['emailaddress'])) {
        # code...
        $mail = trim(htmlspecialchars($_POST['emailaddress']));
        if (empty($mail)) {
            # code...
            echo "emial address is required <br />";

        } elseif (! filter_var($mail,FILTER_VALIDATE_EMAIL)) {
            # code...
            echo "emial address is not vaild <br />";

        }else{
            echo $mail."<br />";
        }
        
    }

    if (isset($_POST['age'])) {
        # code...
        $age = trim(htmlspecialchars($_POST['age']));

        if (empty($age)) {
            # code...
            echo "age is required <br />";

        }elseif (filter_var($age,FILTER_VALIDATE_INT) === false) {
            # code...
            echo "age must to be integer <br />";

        }else {
            # code...
            echo $_POST['age']."<br />";
        }
    }

    if (isset($_POST['password'])) {
        # code...
        $password = trim(htmlspecialchars($_POST['password']));

        if (empty($password)) {
            # code...
            echo "Password is required"."<br>";
        }elseif (strlen($password) < 8) {
            # code...
            echo "password must contain at least 8 charcters"."<br>";
        }else {
            
            echo password_hash($password,1) ."<br>";
            
        }
    }
} else {
    # code...
    header("location:../index.php",true,301);
}
