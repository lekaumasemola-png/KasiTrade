<?php

include 'php/db_connect.php';

$product_id = $_GET['id'];

$sql = "SELECT * FROM products WHERE product_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $product_id);

$stmt->execute();

$result = $stmt->get_result();

$product = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $product['product_name']; ?></title>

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

</ul>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <div class="row">

        <div class="col-md-6">

            <img
            src="uploads/<?php echo $product['image']; ?>"
            class="img-fluid rounded">

        </div>

        <div class="col-md-6">

            <h2>
                <?php echo $product['product_name']; ?>
            </h2>

            <h3 class="text-success">
                R<?php echo $product['price']; ?>
            </h3>

            <p>
                <?php echo $product['description']; ?>
            </p>

            <p>
                <strong>Location:</strong>
                <?php echo $product['location']; ?>
            </p>


        <a href="php/add_to_cart.php?id=<?php echo $product['product_id']; ?>"
            class="btn btn-success me-2">
                Add to Cart
            </a>

            <a href="#"
            class="btn btn-warning">
                Buy Now
            </a>



        </div>

    </div>

</div>

</body>
</html>