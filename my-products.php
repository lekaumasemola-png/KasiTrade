<?php

session_start();

include 'php/db_connect.php';

if(!isset($_SESSION['user_id'])){
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM products WHERE user_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>

<title>My Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>


        <nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            KasiTrade
        </a>

        <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

           <ul class="navbar-nav ms-auto">

    <li class="nav-item">
        <a class="nav-link" href="index.php">
            Home
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="products.php">
            Products
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="add-product.php">
            Add Product
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="my-products.php">
            My Products
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="php/logout.php">
            Logout
        </a>
    </li>
    <li class="nav-item">
    <a class="nav-link" href="seller-orders.php">
        My Sales
    </a>
</li>

</ul>

        </div>

    </div>

</nav>

<div class="container mt-5">

<h2>My Products</h2>

<table class="table">

<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Location</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['product_name']; ?></td>

<td>R<?php echo $row['price']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>

<a
href="edit-product.php?id=<?php echo $row['product_id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>

<a
href="php/delete_product.php?id=<?php echo $row['product_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this product?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>