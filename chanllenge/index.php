<?php

function say_hello() {
    echo "Hello";
}

function say_Hello_user($user){
    echo "Welcome $user";
}

function sum($a, $b) {
    return $a + $b;
}

say_hello();
say_Hello_user("Walid");
$reult = sum(5,9);
echo $reult;
