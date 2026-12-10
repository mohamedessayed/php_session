<?php


$status_code = 301;

$meesage = match ($status_code) {
    200 => "ok",
    404 => "not found" ,
    500 => "server error" ,
    default => "unkown status"
};

// echo $meesage;


$user_type = "super_admin";

$class_name = match ($user_type) {
    "admin" => "text-primary" ,
    "modartor" => "text-warning",
    "user" => "text-info",
    default => "text-secondary"
};

echo $class_name;