<main class="main">
    <div class="container text-center my-5 py-5">
        <div class="card p-5 shadow-sm border-0">
            <i class="fi-rs-check-circle text-success" style="font-size: 80px;"></i>
            <h1 class="mt-4">Order Successful!</h1>
            <p class="lead">Your order has been placed. Our team will contact you shortly.</p>
            <div class="mt-4">
                <a href="<?php echo base_url('website/index'); ?>" class="btn btn-primary">
                    Continue Shopping
                </a>
                <a href="<?= base_url('website/orders') ?>" class="btn btn-danger">
                    View My Orders
                </a>
            </div>
        </div>
    </div>
</main>