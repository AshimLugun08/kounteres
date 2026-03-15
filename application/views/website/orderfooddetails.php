<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart | E-commerce</title>
    <?php include 'toplink.php' ?>
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/animate.min.css') ?>" />
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($this->session->web_msg)) { ?>
                swal('SinfoKart!', '<?php echo $this->session->web_msg; ?>', 'success');
            <?php } else if (isset($this->session->web_err_msg)) { ?>
                swal('Opps!', '<?php echo $this->session->web_err_msg; ?>', 'error');
            <?php } ?>
        });
    </script>
</head>

<body>
    <?php include 'navbar.php' ?>
    <!-------------------------------------------------------------- RESTURANT PRODUCT LIST ------------------------------------------------------------------------------->
    <main class="main">
        <section class="order-history section-padding position-relative">
            <div class="container">
                <div class="section-title style-2 wow animate__animated animate__fadeIn text-center">
                    <h3 class="mb-2">My Orders</h3>
                </div>
                <div class="order-history-content">
                    <?php if (!empty($orderHistory)) { ?>
                        <?php foreach ($orderHistory as $order) { //print_r($order); die; 
                        ?>
                            <div class="order-card border rounded mb-4 p-4 shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h5 class="fw-bold">Order ID: <?php echo $order['order_no']; ?></h5>
                                        <p class="mb-1 text-muted">Date: <?php echo date('d M Y', strtotime($order['added_on'])); ?></p>
                                        <p class="mb-1 text-muted">Total: <span class="fw-bold text-success">₹ <?php echo $order['order_total']; ?></span></p>
                                        <p class="mb-1 text-muted">Status:
                                            <span class="badge bg-<?php
                                                                    if ($order['status'] == 1) {
                                                                        switch ($order['delivery_status']) {
                                                                            case 1:
                                                                                echo 'info';
                                                                                break;
                                                                            case 2:
                                                                                echo 'primary';
                                                                                break;
                                                                            case 3:
                                                                                echo 'warning';
                                                                                break;
                                                                            case 4:
                                                                                echo 'success';
                                                                                break;
                                                                            default:
                                                                                echo 'secondary';
                                                                        }
                                                                    ?>">
                                                <?php
                                                                        switch ($order['delivery_status']) {
                                                                            case 1:
                                                                                echo 'Received';
                                                                                break;
                                                                            case 2:
                                                                                echo 'Dispatch';
                                                                                break;
                                                                            case 3:
                                                                                echo 'Out for Delivery';
                                                                                break;
                                                                            case 4:
                                                                                echo 'Delivered';
                                                                                break;
                                                                            default:
                                                                                echo 'Unknown';
                                                                        }
                                                                    } else { ?>
                                                <span class="badge bg-danger" style="color: white; background: red;">Cancelled</span>
                                            <?php }
                                            ?>
                                            </span>
                                        </p>
                                        <p class="mb-1 text-muted">Delivery Address:
                                            <span class="fw-bold"><?php echo $order['delivery_address']; ?>, <?php echo $order['delivery_state'] ?> - <?php echo $order['delivery_pincode'] ?></span>
                                        </p>
                                    </div>
                                    <div>
                                        <a href="<?php echo base_url('website/orderdetails?order_id=' . $order['id']); ?>" class="btn btn-primary btn-sm">View Details</a>
                                        <?php if ($order['delivery_status'] <= 2 && $order['status'] != 0) { ?>
                                            <a href="<?php echo base_url('website/cancelorder?order_id=' . $order['id']); ?>" class="btn btn-danger btn-sm" style="background: red;">Cancel Order</a>
                                        <?php } ?>

                                    </div>
                                </div>
                                <hr>
                                <div class="order-items">
                                    <?php foreach ($order['order_product'] as $item) {
                                        $image = json_decode($item['image']); ?>
                                        <?php
                                        $attr = $this->db->get_where('attribute', array('id' => $item['attr_id']))->row_array();
                                        // echo print_r($attr); die;
                                        $product = $this->db->get_where('product', array('id' => $item['pid']))->row_array();
                                        // print_r($product); die;
                                        ?>
                                        <div class="d-flex align-items-center mb-3 order-item-card" 
                                            style="cursor:pointer;" 
                                            onclick="window.location.href='<?php echo base_url('website/shopproductgrocery?product_id=' . $product['id'] . '&category=' . $product['cat_id'] . '&subcategory=' . $product['subcat_id']); ?>'">
                                            <img src="<?php echo api_url($image[0]); ?>" alt="<?php echo $item['name']; ?>" class="img-fluid rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                            <div class="ms-3">
                                               <h6 class="mb-1 fw-bold"><?php echo $item['product_name']; ?></h6>
                                               <p class="mb-0 text-muted"><?php echo $attr['name']; ?> : <?php echo $item['attr_value_name'] ?></p>
                                               <p class="mb-0 text-muted">
                                                  Qty: <?php echo $item['quantity']; ?> | 
                                                  Price: <span class="fw-bold text-success">₹ <?php echo $item['price']; ?></span> &nbsp; 
                                                  <s><span>₹ <?php echo $item['mrp']; ?></span></s> &nbsp; 
                                                  ( <span class="fw-bold text-danger">
                                                     <?php echo round((($item['mrp'] - $item['price']) / $item['mrp']) * 100, 2); ?>%
                                                  </span> )
                                               </p>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="text-center">
                            <p class="text-muted">No orders found.</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
    <?php include 'footerlink.php' ?>
</body>

</html>