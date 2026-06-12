<?php

include 'php/db_connect.php';

$user_query = "SELECT COUNT(*) AS total_users FROM users";
$user_result = $conn->query($user_query);
$user_count = $user_result->fetch_assoc();

$product_query = "SELECT COUNT(*) AS total_products FROM products";
$product_result = $conn->query($product_query);
$product_count = $product_result->fetch_assoc();

$category_query = "SELECT COUNT(*) AS total_categories FROM categories";
$category_result = $conn->query($category_query);
$category_count = $category_result->fetch_assoc();

?>

<!DOCTYPE html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>KasiTrade Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
        }

        /* SIDEBAR */

        .sidebar{
            position: fixed;
            width: 260px;
            height: 100vh;
            background-color: #111827;
            padding-top: 20px;
        }

        .sidebar h2{
            color: white;
            text-align: center;
            margin-bottom: 40px;
            font-weight: bold;
        }

        .sidebar a{
            display: block;
            color: #d1d5db;
            padding: 15px 25px;
            text-decoration: none;
            transition: 0.3s;
            font-size: 16px;
        }

        .sidebar a:hover{
            background-color: orange;
            color: black;
        }

        .sidebar i{
            margin-right: 10px;
        }

        /* MAIN CONTENT */

        .main-content{
            margin-left: 260px;
            padding: 30px;
        }

        /* TOPBAR */

        .topbar{
            background-color: white;
            padding: 20px 30px;
            border-radius: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.05);
        }

        .topbar input{
            width: 300px;
            border-radius: 10px;
        }

        /* DASHBOARD CARDS */

        .dashboard-card{
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .dashboard-card:hover{
            transform: translateY(-5px);
        }

        .dashboard-card i{
            font-size: 40px;
            margin-bottom: 15px;
        }

        .dashboard-card h2{
            font-size: 35px;
            margin-top: 10px;
        }

        /* CHART SECTION */

        .chart-section{
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.05);
        }

        /* TABLE SECTION */

        .table-section{
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.05);
        }

        /* PROFILE */

        .admin-profile{
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-profile img{
            width: 45px;
            height: 45px;
            border-radius: 50%;
        }

        /* MOBILE */

        @media(max-width: 768px){

            .sidebar{
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content{
                margin-left: 0;
            }

            .topbar{
                flex-direction: column;
                gap: 15px;
            }

            .topbar input{
                width: 100%;
            }

        }

    </style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>KasiTrade Admin</h2>

    <a href="#">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="#">
        <i class="bi bi-people-fill"></i>
        Users
    </a>

    <a href="#">
        <i class="bi bi-box-seam"></i>
        Products
    </a>

    <a href="#">
        <i class="bi bi-tags-fill"></i>
        Categories
    </a>

    <a href="#">
        <i class="bi bi-graph-up-arrow"></i>
        Analytics
    </a>

    <a href="#">
        <i class="bi bi-flag-fill"></i>
        Reports
    </a>

    <a href="#">
        <i class="bi bi-gear-fill"></i>
        Settings
    </a>

    <a href="#">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">

        <div>
            <h3>Dashboard Overview</h3>
            <p>Welcome back, Admin</p>
        </div>

        <input
        type="text"
        class="form-control"
        placeholder="Search...">

        <div class="admin-profile">

            <img src="https://i.pravatar.cc/100">

            <div>
                <strong>Admin</strong>
                <br>
                Administrator
            </div>

        </div>

    </div>

    <!-- DASHBOARD CARDS -->
    <div class="row g-4">

        <!-- USERS -->
        <div class="col-md-3">

            <div class="dashboard-card">

                <i class="bi bi-people-fill text-primary"></i>

                <h5>Total Users</h5>

                <h2><?php echo $user_count['total_users']; ?></h2>

                <p class="text-success">
                    +12% this month
                </p>

            </div>

        </div>

        <!-- PRODUCTS -->
        <div class="col-md-3">

            <div class="dashboard-card">

                <i class="bi bi-box-seam text-success"></i>

                <h5>Total Products</h5>

                <h2><?php echo $product_count['total_products']; ?></h2>

                <p class="text-success">
                    +8% this month
                </p>

            </div>

        </div>

        <!-- SALES -->
        <div class="col-md-3">

            <div class="dashboard-card">

                <i class="bi bi-currency-rand text-warning"></i>

                <h5>Total Categories</h5>

<h2><?php echo $category_count['total_categories']; ?></h2>

                <p class="text-success">
                    +18% this month
                </p>

            </div>

        </div>

        <!-- REPORTS -->
        <div class="col-md-3">

            <div class="dashboard-card">

                <i class="bi bi-flag-fill text-danger"></i>

                <h5>Reports</h5>

                <h2>24</h2>

                <p class="text-danger">
                    Needs attention
                </p>

            </div>

        </div>

    </div>

    <!-- CHART -->
    <div class="chart-section">

        <h4 class="mb-4">Monthly Sales Analytics</h4>

        <canvas id="salesChart"></canvas>

    </div>

    <!-- TABLE -->
    <div class="table-section">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4>Recent Users</h4>

            <button class="btn btn-warning">
                Add User
            </button>

        </div>

        <table class="table table-hover">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>Sipho Mokoena</td>
                    <td>sipho@gmail.com</td>

                    <td>
                        <span class="badge bg-success">
                            Active
                        </span>
                    </td>

                    <td>Seller</td>

                    <td>

                        <button class="btn btn-primary btn-sm">
                            Edit
                        </button>

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </td>

                </tr>

                <tr>
                    <td>2</td>
                    <td>Ayanda Khumalo</td>
                    <td>ayanda@gmail.com</td>

                    <td>
                        <span class="badge bg-success">
                            Active
                        </span>
                    </td>

                    <td>Buyer</td>

                    <td>

                        <button class="btn btn-primary btn-sm">
                            Edit
                        </button>

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </td>

                </tr>

                <tr>
                    <td>3</td>
                    <td>John Smith</td>
                    <td>john@gmail.com</td>

                    <td>
                        <span class="badge bg-warning text-dark">
                            Pending
                        </span>
                    </td>

                    <td>Seller</td>

                    <td>

                        <button class="btn btn-primary btn-sm">
                            Edit
                        </button>

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

<!-- CHART JS -->
<script>

    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'May',
                'Jun'
            ],

            datasets: [{

                label: 'Sales',

                data: [
                    12000,
                    19000,
                    15000,
                    22000,
                    30000,
                    25000
                ],

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,

            scales: {

                y: {
                    beginAtZero: true
                }

            }

        }

    });

</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>