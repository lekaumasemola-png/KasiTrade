<?php

session_start();

include 'php/db_connect.php';

if(!isset($_SESSION['user_id'])){
    die("Please login first.");
}

$product_id = $_GET['id'];

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM products
        WHERE product_id = ?
        AND user_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $product_id,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

$product = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Edit Product</h2>

<form action="php/update_product.php" method="POST">

<input
type="hidden"
name="product_id"
value="<?php echo $product['product_id']; ?>">

<div class="mb-3">

<label>Product Name</label>

<input
type="text"
name="product_name"
class="form-control"
value="<?php echo $product['product_name']; ?>"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
required><?php echo $product['description']; ?></textarea>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="<?php echo $product['price']; ?>"
required>

</div>

<div class="mb-3">

<label>Location</label>

<input
type="text"
name="location"
class="form-control"
value="<?php echo $product['location']; ?>"
required>

</div>

<button class="btn btn-primary">
Update Product
</button>

</form>

</div>

</body>
</html>