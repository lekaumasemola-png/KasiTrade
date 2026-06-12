<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "kasitrade";


$conn = new mysqli(
    "sql206.infinityfree.com",
    "if0_42100152",
    "mamazala12",
    "if0_42100152_kasitrade"
);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>