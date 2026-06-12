<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>KasiTrade</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        /* Navbar */
        .navbar{
            background-color: #0d1b2a;
        }

        .navbar-brand{
            color: white;
            font-size: 28px;
            font-weight: bold;
        }

        .navbar-brand:hover{
            color: orange;
        }

        .nav-link{
            color: white !important;
        }

        .search-bar{
            width: 400px;
        }

        /* Hero Section */
        .hero{
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1200');
            background-size: cover;
            background-position: center;
            height: 500px;
            color: white;
            display: flex;
            align-items: center;
        }

        .hero h1{
            font-size: 55px;
            font-weight: bold;
        }

        .hero p{
            font-size: 20px;
        }

        /* Categories */
        .category-card{
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .category-card:hover{
            transform: translateY(-5px);
        }

        .category-icon{
            font-size: 40px;
            color: orange;
        }

        /* Product Cards */
        .product-card{
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .product-card:hover{
            transform: scale(1.02);
        }

        .product-card img{
            height: 220px;
            object-fit: cover;
        }

        .price{
            color: green;
            font-size: 20px;
            font-weight: bold;
        }

        /* Features Section */
        .feature-box{
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
        }

        /* Footer */
        footer{
            background-color: #0d1b2a;
            color: white;
            padding: 30px 0;
        }

        footer a{
            color: white;
            text-decoration: none;
        }

        footer a:hover{
            color: orange;
        }

    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">KasiTrade</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <form class="d-flex mx-auto">
                <input class="form-control search-bar" type="search" placeholder="Search products...">
            </form>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="login.html">Login</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="register.html">Register</a>
                </li>
            </ul>

        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <h1>Buy & Sell Easily in Your Community</h1>

                <p>
                    Connecting township buyers and sellers safely.
                </p>

                <a href="products.php" class="btn btn-warning btn-lg me-2">
                    Shop Now
                </a>

                <a href="add-product.php" class="btn btn-outline-light btn-lg">
                    Sell Product
                </a>
            </div>

        </div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="container my-5">

    <h2 class="text-center mb-4">Browse Categories</h2>

    <div class="row g-4">

        <div class="col-md-2">
            <div class="category-card">
                <i class="bi bi-bag-fill category-icon"></i>
                <h5>Clothing</h5>
            </div>
        </div>

        <div class="col-md-2">
            <div class="category-card">
                <i class="bi bi-phone-fill category-icon"></i>
                <h5>Phones</h5>
            </div>
        </div>

        <div class="col-md-2">
            <div class="category-card">
                <i class="bi bi-laptop-fill category-icon"></i>
                <h5>Electronics</h5>
            </div>
        </div>

        <div class="col-md-2">
            <div class="category-card">
                <i class="bi bi-car-front-fill category-icon"></i>
                <h5>Cars</h5>
            </div>
        </div>

        <div class="col-md-2">
            <div class="category-card">
                <i class="bi bi-house-fill category-icon"></i>
                <h5>Furniture</h5>
            </div>
        </div>

        <div class="col-md-2">
            <div class="category-card">
                <i class="bi bi-controller category-icon"></i>
                <h5>Gaming</h5>
            </div>
        </div>

    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="container my-5">

    <h2 class="text-center mb-4">Featured Products</h2>

    <div class="row g-4">

        <!-- PRODUCT 1 -->
        <div class="col-md-3">
            <div class="product-card">

                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=800"
                     class="img-fluid">

                <div class="p-3">

                    <h5>Nike Sneakers</h5>

                    <p class="price">R850</p>

                    <p>
                        <i class="bi bi-geo-alt-fill"></i>
                        Soweto
                    </p>

                    <a href="products.php" class="btn btn-warning w-100">
                        View Product
                    </a>

                </div>

            </div>
        </div>

        <!-- PRODUCT 2 -->
        <div class="col-md-3">
            <div class="product-card">

                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=800"
                     class="img-fluid">

                <div class="p-3">

                    <h5>iPhone 13</h5>

                    <p class="price">R12 000</p>

                    <p>
                        <i class="bi bi-geo-alt-fill"></i>
                        Cape Town
                    </p>

                    <a href="products.php" class="btn btn-warning w-100">
                        View Product
                    </a>

                </div>

            </div>
        </div>

        <!-- PRODUCT 3 -->
        <div class="col-md-3">
            <div class="product-card">

                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=800"
                     class="img-fluid">

                <div class="p-3">

                    <h5>VW Polo</h5>

                    <p class="price">R145 000</p>

                    <p>
                        <i class="bi bi-geo-alt-fill"></i>
                        Durban
                    </p>

                    <a href="products.php" class="btn btn-warning w-100">
                        View Product
                    </a>

                </div>

            </div>
        </div>

        <!-- PRODUCT 4 -->
        <div class="col-md-3">
            <div class="product-card">

                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=800"
                     class="img-fluid">

                <div class="p-3">

                    <h5>Sofa Set</h5>

                    <p class="price">R4 500</p>

                    <p>
                        <i class="bi bi-geo-alt-fill"></i>
                        Pretoria
                    </p>

                    <a href="products.php" class="btn btn-warning w-100">
                        View Product
                    </a>

                </div>

            </div>
        </div>

    </div>

</section>

<!-- FEATURES -->
<section class="container my-5">

    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-box">

                <i class="bi bi-shield-check display-4 text-success"></i>

                <h4 class="mt-3">Secure Payments</h4>

                <p>
                    Safe and secure transactions for all users.
                </p>

            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box">

                <i class="bi bi-person-check display-4 text-primary"></i>

                <h4 class="mt-3">Verified Sellers</h4>

                <p>
                    Trusted sellers with verified profiles.
                </p>

            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box">

                <i class="bi bi-chat-dots display-4 text-warning"></i>

                <h4 class="mt-3">Fast Communication</h4>

                <p>
                    Connect directly with buyers and sellers.
                </p>

            </div>
        </div>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <div class="container">

        <div class="row">

            <div class="col-md-4">
                <h5>KasiTrade</h5>

                <p>
                    South Africa's trusted township marketplace.
                </p>
            </div>

            <div class="col-md-4">
                <h5>Quick Links</h5>

                <p><a href="index.php">Home</a></p>
                <p><a href="products.php">Products</a></p>
                <p><a href="login.html">Contact</a></p>
            </div>

            <div class="col-md-4">
                <h5>Follow Us</h5>

                <i class="bi bi-facebook me-3"></i>
                <i class="bi bi-instagram me-3"></i>
                <i class="bi bi-twitter-x"></i>
            </div>

        </div>

        <hr>

        <p class="text-center">
            © 2026 KasiTrade. All Rights Reserved.
        </p>

    </div>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>