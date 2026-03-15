<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CardCraft Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="assets/css/dashboard.css" />

</head>

<body>
    <div class="dashboard">
        <!-- Sidebar -->

        <!-- Main Content -->
        <main class="main-content">
            <!-- Dashboard Content -->
            <div class="content">
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon blue">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <span class="stat-change">+12%</span>
                        </div>
                        <p class="stat-label">Total Products</p>
                        <p class="stat-value">224</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon green">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <span class="stat-change">+8%</span>
                        </div>
                        <p class="stat-label">Active Products</p>
                        <p class="stat-value">224</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon purple">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <span class="stat-change">+5%</span>
                        </div>
                        <p class="stat-label">InActive Products</p>
                        <p class="stat-value">0</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon orange">
                                <i class="fas fa-users"></i>
                            </div>

                            <!-- NEW CUSTOMERS IN LAST 7 DAYS -->
                            <span class="stat-change">+<?= $new_last_week; ?></span>
                        </div>

                        <p class="stat-label">Total Customers</p>

                        <!-- TOTAL CUSTOMERS -->
                        <p class="stat-value"><?= $total_customers; ?></p>
                    </div>

                </div>
                <div class="card">
                    <h1 class="recent">Recent Orders</h1>
                    <div class="container-fluid mt-4">
                        <div class="table-container">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S No.</th>
                                        <th>Order ID</th>
                                        <th>Customer Details</th>
                                        <th>Product Name</th>
                                        <th>Total Price</th>
                                        <th>Order Date</th>
                                        <th>Send Files</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>In Production</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Delivered</span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>5</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h1 class="recent">Today Demo Orders</h1>
                    <div class="container-fluid mt-4">
                        <div class="table-container">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S No.</th>
                                        <th>Order ID</th>
                                        <th>Customer Details</th>
                                        <th>Product Name</th>
                                        <th>Total Price</th>
                                        <th>Order Date</th>
                                        <th>Send Files</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>In Production</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Delivered</span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>5</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h1 class="recent">Pending Demo Orders</h1>
                    <div class="container-fluid mt-4">
                        <div class="table-container">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S No.</th>
                                        <th>Order ID</th>
                                        <th>Customer Details</th>
                                        <th>Product Name</th>
                                        <th>Total Price</th>
                                        <th>Order Date</th>
                                        <th>Send Files</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>In Production</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Delivered</span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>5</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h1 class="recent">Today Confirm Orders</h1>
                    <div class="container-fluid mt-4">
                        <div class="table-container">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S No.</th>
                                        <th>Order ID</th>
                                        <th>Customer Details</th>
                                        <th>Product Name</th>
                                        <th>Total Price</th>
                                        <th>Order Date</th>
                                        <th>Send Files</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>In Production</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Delivered</span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>5</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Pending</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td class="order-id">#WC-1234</td>
                                        <td>Rahul & Priya</td>
                                        <td>Wedding Card</td>
                                        <td class="amount">₹15,500</td>
                                        <td>10/10/2025</td>
                                        <td><button type="button" class="btn btn-danger">Send Files</button></td>
                                        <td>
                                            <span>Approved</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>







            </div>
        </main>
    </div>
</body>

</html>