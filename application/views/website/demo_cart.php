<main class="main">
    <div class="container mb-80 mt-50">
        <div class="row">
            <div class="col-lg-8 mb-40">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-top: 20px;">
                        <strong>Wait!</strong> <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top: 20px;">
                        <strong>Success!</strong> <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <h1 class="heading-2 mb-10">Your Demo Cart</h1>
                <div class="d-flex justify-content-between">
                    <h6 class="text-body">
                        There are <span class="text-brand"><?php echo count($demo_items); ?></span> products in your demo cart
                    </h6>
                    <h6 class="text-body">
                        <a href="<?php echo base_url('website/clear_demo_cart'); ?>" class="text-muted">
                            <i class="fi-rs-trash mr-5"></i>Clear Cart
                        </a>
                    </h6>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="table-responsive shopping-summery">
                    <table class="table table-wishlist">
                        <thead>
                            <tr class="main-heading">
                                <th class="custome-checkbox start pl-30">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                    <label class="form-check-label" for="selectAll"></label>
                                </th>
                                <th scope="col" colspan="2">Product Details</th>
                                <th scope="col">Price</th>
                                <th scope="col" class="end">Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($demo_items)): ?>
                                <?php foreach ($demo_items as $item): ?>
                                    <tr class="pt-30">
                                        <td class="custome-checkbox pl-30">
                                            <input class="form-check-input" type="checkbox" name="item_ids[]" value="<?php echo $item['id']; ?>">
                                        </td>
                                        <td class="image product-thumbnail pt-40">
                                            <img src="<?php echo base_url($item['image']); ?>" alt="<?php echo $item['product_name']; ?>">
                                        </td>
                                        <td class="product-des product-name">
                                            <h6 class="mb-5">
                                                <a class="product-name mb-10 text-heading" href="<?php echo base_url('website/shopproductright/' . $item['product_id']); ?>">
                                                    <?php echo $item['product_name']; ?> (ID: #<?php echo $item['product_id']; ?>)
                                                </a>
                                            </h6>
                                        </td>
                                        <td class="price" data-title="Price">
                                            <h4 class="text-brand">₹ <?php echo number_format($item['price'], 2); ?></h4>
                                        </td>
                                        <td class="action text-center" data-title="Remove">
                                            <a href="<?php echo base_url('website/remove_demo/' . $item['id']); ?>" class="text-body">
                                                <i class="fi-rs-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center pt-50 pb-50">
                                        <h4>Your demo cart is empty!</h4>
                                        <a href="<?php echo base_url('website/shop'); ?>" class="btn mt-20">Go to Shop</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="divider-2 mb-30"></div>
                <div class="cart-action d-flex justify-content-between">
                    <a href="<?php echo base_url('website/shop'); ?>" class="btn">
                        <i class="fi-rs-arrow-left mr-10"></i>Continue Shopping
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="border p-md-4 cart-totals ml-30">
                    <div class="table-responsive">
                        <table class="table no-border">
                            <tbody>
                                <?php
                                $total = 0;
                                if (!empty($demo_items)) {
                                    foreach ($demo_items as $item) {
                                        // Fixed: Changed to array notation ['price']
                                        $total += $item['price'];
                                    }
                                }
                                ?>
                                <tr>
                                    <td class="cart_total_label">
                                        <h6 class="text-muted">Total Items</h6>
                                    </td>
                                    <td class="cart_total_amount">
                                        <h4 class="text-brand text-end"><?php echo count($demo_items); ?></h4>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cart_total_label">
                                        <h6 class="text-muted">Total Value</h6>
                                    </td>
                                    <td class="cart_total_amount">
                                        <h4 class="text-brand text-end">₹ <?php echo number_format($total, 2); ?></h4>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <a href="<?php echo base_url('website/checkout'); ?>" class="btn mb-20 w-100">
                        Proceed To CheckOut<i class="fi-rs-sign-out ml-15"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>