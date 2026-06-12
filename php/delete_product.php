<?php

session_start();

include 'db_connect.php';

if(!isset($_SESSION['user_id'])){
    die("Please login first.");
}

$product_id = $_GET['id'];

$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM products
        WHERE product_id = ?
        AND user_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $product_id,
    $user_id
);

if($stmt->execute()){

    header("Location: ../my-products.php");
    exit();

}else{

    echo "Error deleting product.";

}

?>