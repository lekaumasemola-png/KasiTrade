<?php
session_start();
if(!isset($_SESSION['user_id'])){
    die("Please login first.");
}

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $category_id = $_POST['category_id'];

    $image_name = $_FILES['image']['name'];
$temp_name = $_FILES['image']['tmp_name'];

$target = "../uploads/" . $image_name;

if(move_uploaded_file($temp_name, $target)){
    echo "Image uploaded successfully.<br>";
} else {
    echo "Image upload failed.<br>";
}

    // Use the registered user
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO products
(
    user_id,
    category_id,
    product_name,
    description,
    price,
    location,
    image
)
    VALUES
(?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iissdss",
        $user_id,
        $category_id,
        $product_name,
        $description,
        $price,
        $location,
        $image_name
);

    if ($stmt->execute()) {

        echo "Product added successfully!<br><br>";
        echo "<a href='../products.php'>View Products</a>";

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
}

$conn->close();

?>