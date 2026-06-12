<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.html");
    exit();

}

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - KasiTrade</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="index.html">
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
        <a class="nav-link" href="index.html">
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

    <h2 class="mb-4">Add New Product</h2>

    <form action="php/add_product.php"
      method="POST"
      enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input
                type="text"
                name="product_name"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="description"
                class="form-control"
                rows="4"
                required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input
                type="number"
                step="0.01"
                name="price"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input
                type="text"
                name="location"
                class="form-control"
                required>
        </div>

        <div class="mb-3">

    <label class="form-label">
        Category
    </label>

    <select
        name="category_id"
        class="form-select"
        required>

        <option value="">
            Select Category
        </option>

        <?php

        include 'php/db_connect.php';

        $sql = "SELECT * FROM categories";

        $result = $conn->query($sql);

        while($row = $result->fetch_assoc()){

            echo "<option value='".$row['category_id']."'>"
            .$row['category_name'].
            "</option>";

        }

        ?>

    </select>

</div>
        <div class="mb-3">
    <label class="form-label">Product Image</label>

    <input
        type="file"
        name="image"
        class="form-control"
        accept="image/*"
        required>
</div>

        <button type="submit" class="btn btn-warning">
            Add Product
        </button>

    </form>

</div>

</body>
</html>