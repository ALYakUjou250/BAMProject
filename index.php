<?php
// Determine which page to load
$page = $_GET['page'] ?? 'home';

// List of allowed pages
$allowed_pages = [
    'home',
    'add_customer',
    'create_order',
    'add_product_item',
    'add_supplier',
    'view_orders',
    'add_stocks',
    'view_stocks'
];

// Include DB connection
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Retail Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --success-color: #10b981;
            --hover-bg: #f8fafc;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f1f5f9;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 600;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            margin: 0 0.2rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
            transform: translateY(-1px);
        }
        
        .nav-link.active {
            background-color: rgba(255,255,255,0.2);
        }
        
        .main-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .content-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 2rem;
            min-height: 400px;
        }
        
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .page-header h2 {
            color: #1e293b;
            font-weight: 600;
            margin: 0;
        }
        
        footer {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%) !important;
            margin-top: 4rem;
            padding: 1.5rem 0;
            font-size: 0.9rem;
        }
        
        /* Responsive adjustments */
        @media (max-width: 991px) {
            .nav-link {
                margin: 0.2rem 0;
            }
            
            .navbar-nav {
                padding-top: 1rem;
            }
        }
        
        /* Utility classes */
        .icon-lg {
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php?page=home">
        <i class="bi bi-shop icon-lg"></i>
        <span>Retail Management</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link <?= $page === 'home' ? 'active' : '' ?>" href="index.php?page=home">
                <i class="bi bi-house-door"></i> Home
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'create_order' ? 'active' : '' ?>" href="index.php?page=create_order">
                <i class="bi bi-cart-plus"></i> New Order
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'view_orders' ? 'active' : '' ?>" href="index.php?page=view_orders">
                <i class="bi bi-receipt"></i> Orders
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'add_product_item' ? 'active' : '' ?>" href="index.php?page=add_product_item">
                <i class="bi bi-box-seam"></i> Products
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'view_stocks' ? 'active' : '' ?>" href="index.php?page=view_stocks">
                <i class="bi bi-clipboard-data"></i> Inventory
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'add_customer' ? 'active' : '' ?>" href="index.php?page=add_customer">
                <i class="bi bi-person-plus"></i> Customers
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'add_supplier' ? 'active' : '' ?>" href="index.php?page=add_supplier">
                <i class="bi bi-truck"></i> Suppliers
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="main-container">
    <div class="content-card">
        <?php
        $file = "modules/$page.php";

        if (in_array($page, $allowed_pages) && file_exists($file)) {
            include $file;
        } else {
            echo '<div class="text-center py-5">';
            echo '<i class="bi bi-exclamation-triangle text-warning" style="font-size: 4rem;"></i>';
            echo '<h3 class="text-danger mt-3">Page Not Found</h3>';
            echo '<p class="text-muted">The page you are looking for does not exist.</p>';
            echo '<a href="index.php?page=home" class="btn btn-primary mt-3"><i class="bi bi-house-door"></i> Go to Home</a>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<!-- Footer -->
<footer class="text-white text-center">
    <div class="container">
        <p class="mb-0">
            <i class="bi bi-shop"></i> &copy; <?= date("Y") ?> Retail Management System. All rights reserved.
        </p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>