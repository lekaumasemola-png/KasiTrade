<?php

session_start();

include 'db_connect.php';

if(!isset($_SESSION['user_id'])){
    die("Please login first.");
}

$product_id = $_POST['product_id'];
$product_name = $_POST['product_name'];
$description = $_POST['description'];
$price = $_POST['price'];
$location = $_POST['location'];

$user_id = $_SESSION['user_id'];

$sql = "UPDATE products
SET
product_name = ?,
description = ?,
price = ?,
location = ?
WHERE product_id = ?
AND user_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssdsii",
    $product_name,
    $description,
    $price,
    $location,
    $product_id,
    $user_id
);

if($stmt->execute()){

    header("Location: ../my-products.php");
    exit();

}else{

    echo "Error updating product.";

}

?>