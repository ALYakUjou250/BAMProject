<?php
// modules/home.php
?>

<div class="page-header">
    <h2><i class="bi bi-house-door"></i> Dashboard</h2>
    <p class="text-muted mb-0">Welcome to your Retail Management System</p>
</div>

<style>
    .quick-action-card {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        text-decoration: none;
        display: block;
        color: inherit;
    }
    
    .quick-action-card:hover {
        border-color: #3b82f6;
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        text-decoration: none;
    }
    
    .quick-action-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #3b82f6;
    }
    
    .quick-action-card:hover .quick-action-icon {
        transform: scale(1.1);
        transition: transform 0.3s ease;
    }
    
    .quick-action-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }
    
    .quick-action-desc {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }
    
    .stats-card {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 12px;
        padding: 1.5rem;
        color: white;
        margin-bottom: 1rem;
    }
    
    .stats-card h3 {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
    }
    
    .stats-card p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.95rem;
    }
    
    .stats-icon {
        font-size: 2.5rem;
        opacity: 0.3;
    }
</style>

<!-- Quick Stats Section -->
<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3>
                        <?php
                        try {
                            $orders_result = $conn->query("SELECT COUNT(*) as total FROM orders WHERE DATE(order_date) = CURDATE()");
                            $orders = $orders_result ? $orders_result->fetch_assoc() : null;
                            echo $orders['total'] ?? 0;
                        } catch (Exception $e) {
                            echo "0";
                        }
                        ?>
                    </h3>
                    <p>Today's Orders</p>
                </div>
                <i class="bi bi-cart-check stats-icon"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3>
                        <?php
                        try {
                            // Try different possible table names
                            $tables_to_try = ['products', 'product', 'product_items', 'items'];
                            $total = 0;
                            foreach ($tables_to_try as $table) {
                                $result = @$conn->query("SELECT COUNT(*) as total FROM $table");
                                if ($result) {
                                    $row = $result->fetch_assoc();
                                    $total = $row['total'];
                                    break;
                                }
                            }
                            echo $total;
                        } catch (Exception $e) {
                            echo "0";
                        }
                        ?>
                    </h3>
                    <p>Total Products</p>
                </div>
                <i class="bi bi-box-seam stats-icon"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h3>
<?php
try {
    // Count products with stock < 50
    $low_stock_result = $conn->query("SELECT COUNT(*) AS total_low FROM products WHERE stock_quantity < 50");
    $low_stock = $low_stock_result ? $low_stock_result->fetch_assoc() : null;
    echo $low_stock['total_low'] ?? 0;
} catch (Exception $e) {
    echo "0";
}
?>
</h3>
<p>Low Stock Items</p>

                </div>
                <i class="bi bi-exclamation-triangle stats-icon"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3>
                        <?php
                        try {
                            $customers_result = @$conn->query("SELECT COUNT(*) as total FROM customers");
                            $customers = $customers_result ? $customers_result->fetch_assoc() : null;
                            echo $customers['total'] ?? 0;
                        } catch (Exception $e) {
                            echo "0";
                        }
                        ?>
                    </h3>
                    <p>Total Customers</p>
                </div>
                <i class="bi bi-people stats-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<h4 class="mb-3 mt-4"><i class="bi bi-lightning-charge"></i> Quick Actions</h4>
<div class="row g-3 mb-4">
    <div class="col-md-4 col-sm-6">
        <a href="index.php?page=create_order" class="quick-action-card">
            <i class="bi bi-cart-plus quick-action-icon"></i>
            <h5 class="quick-action-title">Create New Order</h5>
            <p class="quick-action-desc">Process a new sale transaction</p>
        </a>
    </div>
    
    <div class="col-md-4 col-sm-6">
        <a href="index.php?page=add_product_item" class="quick-action-card">
            <i class="bi bi-box-seam quick-action-icon"></i>
            <h5 class="quick-action-title">Add Product</h5>
            <p class="quick-action-desc">Add new products to inventory</p>
        </a>
    </div>
    
    <div class="col-md-4 col-sm-6">
        <a href="index.php?page=add_stocks" class="quick-action-card">
            <i class="bi bi-plus-circle quick-action-icon"></i>
            <h5 class="quick-action-title">Update Stock</h5>
            <p class="quick-action-desc">Manage inventory levels</p>
        </a>
    </div>
    
    <div class="col-md-4 col-sm-6">
        <a href="index.php?page=view_orders" class="quick-action-card">
            <i class="bi bi-receipt quick-action-icon"></i>
            <h5 class="quick-action-title">View Orders</h5>
            <p class="quick-action-desc">Check order history and status</p>
        </a>
    </div>
    
    <div class="col-md-4 col-sm-6">
        <a href="index.php?page=add_customer" class="quick-action-card">
            <i class="bi bi-person-plus quick-action-icon"></i>
            <h5 class="quick-action-title">Add Customer</h5>
            <p class="quick-action-desc">Register new customers</p>
        </a>
    </div>
    
    <div class="col-md-4 col-sm-6">
        <a href="index.php?page=view_stocks" class="quick-action-card">
            <i class="bi bi-clipboard-data quick-action-icon"></i>
            <h5 class="quick-action-title">View Inventory</h5>
            <p class="quick-action-desc">Check stock levels and details</p>
        </a>
    </div>
</div>

<!-- Recent Activity Section -->
<h4 class="mb-3 mt-4"><i class="bi bi-clock-history"></i> Recent Orders</h4>
<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $recent_orders = @$conn->query("
                    SELECT o.order_id, o.order_date, o.total_amount, 
                           c.customer_name, o.status
                    FROM orders o
                    LEFT JOIN customers c ON o.customer_id = c.customer_id
                    ORDER BY o.order_date DESC
                    LIMIT 5
                ");
                
                if ($recent_orders && $recent_orders->num_rows > 0) {
                    while ($order = $recent_orders->fetch_assoc()) {
                        $status_badge = 'bg-success';
                        if (isset($order['status'])) {
                            if ($order['status'] == 'pending') $status_badge = 'bg-warning';
                            if ($order['status'] == 'cancelled') $status_badge = 'bg-danger';
                        }
                        
                        echo "<tr>";
                        echo "<td><strong>#" . htmlspecialchars($order['order_id']) . "</strong></td>";
                        echo "<td>" . htmlspecialchars($order['customer_name'] ?? 'Walk-in') . "</td>";
                        echo "<td>" . date('M d, Y', strtotime($order['order_date'])) . "</td>";
                        echo "<td>₱" . number_format($order['total_amount'], 2) . "</td>";
                        echo "<td><span class='badge {$status_badge}'>" . ucfirst($order['status'] ?? 'completed') . "</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center text-muted py-4'>No recent orders found</td></tr>";
                }
            } catch (Exception $e) {
                echo "<tr><td colspan='5' class='text-center text-muted py-4'>Unable to load recent orders</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>