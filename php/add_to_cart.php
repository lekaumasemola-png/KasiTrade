<?php

session_start();

include 'db_connect.php';

$user_id = $_SESSION['user_id'];

$product_id = $_GET['id'];

$sql = "INSERT INTO cart (user_id, product_id, quantity)
        VALUES (?, ?, 1)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $user_id,
    $product_id
);

if ($stmt->execute()) {

    header("Location: ../cart.php");
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>