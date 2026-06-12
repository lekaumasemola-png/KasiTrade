<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>KasiTrade Products</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        /* NAVBAR */
        .navbar{
            background-color: #0d1b2a;
        }

        .navbar-brand{
            font-size: 28px;
            font-weight: bold;
            color: white;
        }

        .nav-link{
            color: white !important;
        }

        /* PAGE TITLE */
        .page-title{
            background-color: white;
            padding: 40px 0;
            margin-bottom: 30px;
            text-align: center;
        }

        /* FILTERS */
        .filter-box{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        /* PRODUCT CARD */
        .product-card{
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .product-card:hover{
            transform: translateY(-5px);
        }

        .product-card img{
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-info{
            padding: 15px;
        }

        .price{
            color: green;
            font-size: 20px;
            font-weight: bold;
        }

        footer{
            background-color: #0d1b2a;
            color: white;
            padding: 20px 0;
            margin-top: 50px;
            text-align: center;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->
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

<!-- PAGE TITLE -->
<section class="page-title">

    <div class="container">

        <h1>Browse Products</h1>

        <p>
            Buy and sell products safely in your community.
        </p>

    </div>

</section>

<!-- PRODUCTS SECTION -->
<div class="container">

    <!-- FILTERS -->
    <div class="filter-box">

        <div class="row">

            <div class="col-md-4 mb-3">

                <input type="text"
                class="form-control"
                placeholder="Search products...">

            </div>

            <div class="col-md-4 mb-3">

                <select class="form-select">

                    <option>All Categories</option>
                    <option>Clothing</option>
                    <option>Phones</option>
                    <option>Electronics</option>
                    <option>Cars</option>

                </select>

            </div>

            <div class="col-md-4 mb-3">

                <button class="btn btn-warning w-100">
                    Search
                </button>

            </div>

        </div>

    </div>

    <!-- PRODUCT GRID -->

<div class="row g-4">

<?php include 'php/get_products.php'; ?>

</div>

<!-- FOOTER -->
<footer>

    <p>
        © 2026 KasiTrade. All Rights Reserved.
    </p>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>