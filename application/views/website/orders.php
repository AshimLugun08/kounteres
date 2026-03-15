<section>
    <div class="container">


        <div class="card">

            <h3 class="mb-4">My Orders</h3>

            <?php if (!empty($cartcontentlist)) { ?>

                <?php foreach ($cartcontentlist as $i => $order) { ?>

                    <div class="card shadow-sm mb-4 order-card">

                        <div class="card-body">

                            <div class="row align-items-center">

                                <div class="col-md-8">

                                    <h6 class="mb-1">
                                        Order ID :
                                        <strong><?= $order['order_no'] ?></strong>
                                    </h6>

                                    <p class="mb-1 text-muted">
                                        Placed On :
                                        <?= date('d M Y', strtotime($order['created_at'])) ?>
                                    </p>

                                    <p class="mb-0">
                                        Total :
                                        <strong class="text-danger">
                                            ₹<?= number_format($order['total_amount'], 2) ?>
                                        </strong>
                                    </p>

                                </div>

                                <div class="col-md-4 text-md-end">

                                    <?php if ($order['order_status'] == "Pending") { ?>

                                        <span class="badge bg-warning text-dark">Pending</span>

                                    <?php } elseif ($order['order_status'] == "Delivered") { ?>

                                        <span class="badge bg-success">Delivered</span>

                                    <?php } else { ?>

                                        <span class="badge bg-secondary">
                                            <?= $order['order_status'] ?>
                                        </span>

                                    <?php } ?>

                                    <br>

                                    <button class="btn btn-sm btn-primary mt-2"
                                        data-toggle="collapse"
                                        data-target="#order<?= $i ?>">

                                        View Details

                                    </button>

                                    <?php if ($order['order_status'] == "Pending") { ?>

                                        <a href="<?= base_url('website/cancel_order/' . $order['order_id']) ?>"
                                            class="btn btn-sm btn-danger mt-2">

                                            Cancel

                                        </a>

                                    <?php } ?>

                                </div>

                            </div>

                        </div>


                        <div id="order<?= $i ?>" class="collapse">

                            <div class="card-body border-top">

                                <?php
                                $orderitems = $this->Website_model
                                    ->get_order_items($order['order_id']);
                                ?>

                                <?php foreach ($orderitems as $item) { ?>

                                    <div class="row align-items-center mb-3">

                                        <div class="col-md-2">

                                            <img src="<?= base_url($item['image']) ?>"
                                                class="img-fluid rounded product-img">

                                        </div>

                                        <div class="col-md-6">

                                            <h6 class="mb-1"><?= $item['product_name'] ?></h6>

                                            <p class="mb-0 text-muted">
                                                Qty : <?= $item['qty'] ?>
                                            </p>

                                        </div>

                                        <div class="col-md-4 text-md-end">

                                            <strong class="text-danger">
                                                ₹<?= number_format($item['price'], 2) ?>
                                            </strong>

                                        </div>

                                    </div>

                                    <hr>

                                <?php } ?>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="card p-4 text-center">
                    No Orders Found
                </div>

            <?php } ?>
        </div>

    </div>

</section>
<style>
    .orders-section {
        background: #f5f6fa;
    }

    .order-card {
        border-radius: 10px;
        border: none;
    }

    .product-img {
        height: 70px;
        object-fit: cover;
    }

    .badge {
        padding: 6px 10px;
        font-size: 13px;
    }

    .btn {
        border-radius: 6px;
    }
</style>