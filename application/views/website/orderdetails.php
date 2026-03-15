<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart | E-commerce</title>
    <?php include 'toplink.php' ?>
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/animate.min.css') ?>" />
    <style>
        .order-status {
            font-size: 1.1rem;
            font-weight: 500;
        }

        .tracking-step {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .tracking-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #0d6efd;
            margin-right: 10px;
        }

        .tracking-step.completed .tracking-dot {
            background: #198754;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php' ?>
    <!-------------------------------------------------------------- RESTURANT PRODUCT LIST ------------------------------------------------------------------------------->
    <main class="main">
        <div class="container my-5">
            <h2 class="mb-4">Order Details</h2>
            <!-- Order Summary -->
            <?php //print_r($orderHistory); die; 
            //  print_r($_SESSION['details']); die;
            ?>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Order ID:</strong> #<?php echo $orderHistory['order_no'] ?>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <?php
                            $status = $orderHistory['delivery_status'];
                            $statusText = '';
                            $statusClass = '';

                            if ($orderHistory['status'] == 0) {
                                $statusText = 'Cancelled';
                                $statusClass = 'bg-danger';
                            } else {
                                switch ($status) {
                                    case 1:
                                        $statusText = 'Received';
                                        $statusClass = 'bg-secondary';
                                        break;
                                    case 2:
                                        $statusText = 'Dispatched';
                                        $statusClass = 'bg-info';
                                        break;
                                    case 3:
                                        $statusText = 'Out for Delivery';
                                        $statusClass = 'bg-warning text-dark';
                                        break;
                                    case 4:
                                        $statusText = 'Delivered';
                                        $statusClass = 'bg-success';
                                        break;
                                    default:
                                        $statusText = 'Unknown';
                                        $statusClass = 'bg-dark';
                                        break;
                                }
                            }

                            ?>
                            <span class="order-status badge px-3 py-2 <?php echo $statusClass; ?>" style="font-size:1rem;">
                                <?php echo $statusText; ?>
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Order Date:</strong> <?php echo date('d M Y', strtotime($orderHistory['added_on'])) ?>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <strong>Payment:</strong> <?php echo $orderHistory['payment_method'] == '1' ? 'Online' : 'C.O.D' ?>
                        </div>
                    </div>
                    <div>
                        <strong>Shipping Address:</strong>
                        <div>
                            <?php $customer = $this->db->get_where('customer_detail', array('id' => $_SESSION['details']['detail_id']))->row_array();
                            // print_r($customer); die;
                            ?>
                            <?php echo $customer['name'] ?><br>
                            <?php echo $orderHistory['delivery_address'] ?>,<br>
                            <?php echo $orderHistory['delivery_state'] ?>, <?php echo $orderHistory['delivery_district'] ?>, <?php echo $orderHistory['delivery_pincode'] ?><br>
                            Phone: +91- <?php echo $customer['mobile'] ?><br>
                            Email: <?php echo $_SESSION['details']['username'] ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product List -->
            <div class="card mb-4">
                <div class="card-header">
                    <strong>Products</strong>
                </div>
                <ul class="list-group list-group-flush">

                    <?php //print_r($orderHistory['order_product']); 
                    ?>
                    <?php
                    $total_price = 0;
                    $total_mrp = 0;
                    $total_discount = 0;
                    foreach ($orderHistory['order_product'] as $product) {
                        $image = json_decode($product['image']);
                        //print_r($image);
                        $total_price += $product['price'] * $product['quantity'];
                        $total_mrp += $product['mrp'] * $product['quantity'];
                        $total_discount += ($product['mrp'] - $product['price']) * $product['quantity'];
                    ?>
                        <?php
                        $attr = $this->db->get_where('attribute', array('id' => $product['attr_id']))->row_array();
                        $products = $this->db->get_where('product', array('id' => $product['pid']))->row_array();
                        // print_r($products); die;
                        // $product = $this->db->get_where('product', array('id' => $item['pid']))->row_array();
                        // echo print_r($attr); die;
                        ?>
                        <li class="list-group-item d-flex align-items-center" style="cursor:pointer;" 
                                            onclick="window.location.href='<?php echo base_url('website/shopproductgrocery?product_id=' . $products['id'] . '&category=' . $products['cat_id'] . '&subcategory=' . $products['subcat_id']); ?>'">
                            <img src="<?php echo api_url($image[0]); ?>" class="product-img me-3" alt="Product Image">
                            <div class="flex-grow-1">
                                <div><strong><?php echo $product['product_name'] ?></strong></div>
                                <div><?php echo $attr['name']; ?> : <?php echo $product['attr_value_name'] ?></div>
                                <div>Qty: <?php echo $product['quantity'] ?></div>
                                <div>Price: ₹<?php echo $product['price'] ?></div>
                            </div>
                            <div>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </div>

            <!-- Tracking Section -->
            <!-- <div class="card mb-4">
                <div class="card-header">
                    <strong>Order Tracking</strong>
                </div>
                <div class="card-body">
                    <div class="tracking-step completed">
                        <div class="tracking-dot"></div>
                        <div>
                            <strong>Order Placed</strong><br>
                            2024-06-10 10:00 AM
                        </div>
                    </div>
                    <div class="tracking-step completed">
                        <div class="tracking-dot"></div>
                        <div>
                            <strong>Shipped</strong><br>
                            2024-06-11 02:00 PM
                        </div>
                    </div>
                    <div class="tracking-step completed">
                        <div class="tracking-dot"></div>
                        <div>
                            <strong>Out for Delivery</strong><br>
                            2024-06-12 09:00 AM
                        </div>
                    </div>
                    <div class="tracking-step completed">
                        <div class="tracking-dot"></div>
                        <div>
                            <strong>Delivered</strong><br>
                            2024-06-12 04:30 PM
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Order Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <strong>Order Summary</strong>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span>M.R.P</span>
                        <span>₹ <?php echo $total_mrp ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Discount</span>
                        <span>- ₹ <?php echo $total_discount; ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Price</span>
                        <span>₹ <?php echo $total_price ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Delivery Fee</span>
                        <span>₹ <?php echo $orderHistory['order_total'] - $total_price ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>₹ <?php echo $orderHistory['order_total']; ?></span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mb-4 text-end">
                <?php if ($orderHistory['delivery_status'] <= 2 && $orderHistory['status'] != 0) { ?>
                    <a href="<?php echo base_url('website/cancelorder?order_id=' . $orderHistory['id']); ?>" class="btn btn-danger btn-sm" style="background: red;">Cancel Order</a>
                <?php } ?>
                <!-- <button class="btn btn-danger">Cancel Order</button>
                <button class="btn btn-primary">Download Invoice</button> -->
            </div>
        </div>
</body>

</html>