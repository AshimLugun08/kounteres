<section class="checkout-section py-5">
    <div class="container">

        <?php
        $customerdata    = $customerdata ?? [];
        $cartcontentlist = $cartcontentlist ?? [];
        $addresslist     = $addresslist ?? [];
        $pmethod         = $pmethod ?? [];
        ?>

        <h3 class="mb-4">Checkout</h3>

        <form method="post" action="<?= base_url('website/place_order'); ?>">

            <div class="row">

                <!-- LEFT SIDE -->
                <div class="col-lg-8">

                    <!-- PRODUCTS -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Products</h5>
                        </div>

                        <div class="card-body">

                            <?php
                            $total = 0;

                            if (!empty($cartcontentlist)):
                                foreach ($cartcontentlist as $item):

                                    $price = $item['price'];
                                    $qty   = $item['quantity'];
                                    $subtotal = $price * $qty;
                                    $total += $subtotal;
                            ?>

                                    <div class="row align-items-center border-bottom pb-3 mb-3">

                                        <div class="col-md-2">
                                            <img src="<?= base_url($item['image']); ?>"
                                                class="img-fluid rounded"
                                                style="height:80px;object-fit:cover;">
                                        </div>

                                        <div class="col-md-7">
                                            <h6 class="mb-1"><?= $item['product_name']; ?></h6>
                                            <small class="text-muted">Qty: <?= $qty ?></small>
                                        </div>

                                        <div class="col-md-3 text-end">
                                            <strong class="text-danger">
                                                ₹<?= number_format($subtotal, 2); ?>
                                            </strong>
                                        </div>

                                    </div>

                            <?php
                                endforeach;
                            else:
                                echo "<p>Your cart is empty.</p>";
                            endif;
                            ?>

                        </div>
                    </div>


                    <!-- DELIVERY ADDRESS -->
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-light">
                            <h5 class="mb-0">Delivery Address</h5>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text"
                                        name="full_name"
                                        class="form-control"
                                        value="<?= $customerdata['name'] ?? '' ?>"
                                        required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="text"
                                        name="mobile"
                                        class="form-control"
                                        value="<?= $customerdata['mobile_no'] ?? '' ?>"
                                        required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email"
                                        name="email"
                                        class="form-control"
                                        value="<?= $customerdata['email'] ?? '' ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pincode</label>
                                    <input type="text"
                                        name="pincode"
                                        class="form-control"
                                        maxlength="6"
                                        required>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Full Address</label>
                                    <textarea name="address"
                                        class="form-control"
                                        rows="3"
                                        placeholder="House No, Street, Area"
                                        required></textarea>
                                </div>

                            </div>

                            <!-- SAVED ADDRESSES -->
                            <?php if (!empty($addresslist)): ?>

                                <hr>
                                <h6 class="mb-3">Saved Addresses</h6>

                                <?php foreach ($addresslist as $addr): ?>

                                    <div class="form-check border rounded p-2 mb-2">

                                        <input class="form-check-input"
                                            type="radio"
                                            name="address_id"
                                            value="<?= $addr['id']; ?>">

                                        <label class="form-check-label">
                                            <?= $addr['address']; ?>,
                                            <?= $addr['district_name'] ?? ''; ?>,
                                            <?= $addr['state_name'] ?? ''; ?>
                                            - <?= $addr['pincode']; ?>
                                        </label>

                                    </div>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </div>
                    </div>

                </div>


                <!-- RIGHT SIDE -->
                <div class="col-lg-4">

                    <div class="card shadow-sm sticky-top" style="top:100px">

                        <div class="card-header bg-light">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-2">
                                <span>Product Total</span>
                                <strong>₹<?= number_format($total, 2); ?></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Delivery Charge</span>
                                <span class="text-success">FREE</span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-3">
                                <h6>Total</h6>
                                <h5 class="text-danger">₹<?= number_format($total, 2); ?></h5>
                            </div>


                            <!-- PAYMENT METHOD -->
                            <h6 class="mb-2">Payment Method</h6>

                            <?php if (!empty($pmethod)): ?>

                                <?php foreach ($pmethod as $method): ?>

                                    <?php if ($method['active_status'] == 1): ?>

                                        <div class="form-check mb-1">

                                            <input class="form-check-input"
                                                type="radio"
                                                name="payment_method"
                                                value="<?= $method['id']; ?>"
                                                required>

                                            <label class="form-check-label">

                                                <?= $method['id'] == 1 ? 'Online Payment' : 'Cash On Delivery'; ?>

                                            </label>

                                        </div>

                                    <?php endif; ?>

                                <?php endforeach; ?>

                            <?php endif; ?>


                            <button type="submit"
                                class="btn btn-danger w-100 mt-3">
                                PLACE ORDER
                            </button>

                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>
</section>


<style>
    .checkout-section {
        background: #f5f6fa;
    }

    .card {
        border-radius: 10px;
        border: none;
    }

    .card-header {
        font-weight: 600;
    }

    .form-label {
        font-weight: 500;
    }

    .btn-danger {
        border-radius: 6px;
        font-weight: 600;
    }
</style>