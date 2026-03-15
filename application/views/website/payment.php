<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complete Your Payment | Sinfokart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
      <?php include 'toplink.php' ?>
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #f8fafc 100%);
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .sinfokart-header {
            background: #0d6efd;
            color: #fff;
            padding: 18px 0;
            box-shadow: 0 2px 8px rgba(13,110,253,0.08);
        }
        .sinfokart-header .navbar-brand {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .payment-container {
            max-width: 500px;
            margin: 48px auto 32px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 32px rgba(13,110,253,0.10);
            padding: 40px 28px 32px 28px;
        }
        .order-summary {
            background: #f1f5f9;
            border-radius: 10px;
            padding: 20px 18px;
            margin-bottom: 28px;
            border-left: 4px solid #0d6efd;
        }
        .btn-pay {
            background: linear-gradient(90deg, #0d6efd 60%, #2563eb 100%);
            color: #fff;
            font-weight: 700;
            border-radius: 8px;
            padding: 14px 0;
            width: 100%;
            font-size: 1.15rem;
            box-shadow: 0 2px 8px rgba(13,110,253,0.08);
            transition: background 0.2s;
        }
        .btn-pay:hover {
            background: linear-gradient(90deg, #2563eb 60%, #0d6efd 100%);
        }
        .secure-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.98rem;
            color: #64748b;
            margin-top: 12px;
        }
        .secure-badge svg {
            color: #22c55e;
        }
        .sinfokart-footer {
            background: #0d6efd;
            color: #fff;
            text-align: center;
            padding: 16px 0 10px 0;
            font-size: 1rem;
            letter-spacing: 0.5px;
            position: fixed;
            width: 100%;
            left: 0;
            bottom: 0;
            z-index: 10;
        }
        @media (max-width: 600px) {
            .payment-container {
                padding: 24px 8px 18px 8px;
                margin: 24px 4px 60px 4px;
            }
            .sinfokart-header .navbar-brand {
                font-size: 1.3rem;
            }
        }
    </style>

    <style>
    @media(max-width:430px) {
        .tab-content {
            display: flex;
            justify-content: space-around;
        }

        .hero-slider-1 .single-hero-slider {
            height: 146px !important;
        }
        .home-slider .hero-slider-1 {
        height: 153px !important;
    }
    }
    @media (max-width: 990px) {
    .container, .container-sm {
        max-width: -webkit-fill-available !important;
    }
}

@media only screen and (max-width: 1024px) {
    .header-style-1 .search-style-2 form {
        max-width: 100%;
    }
}

@media only screen and (min-width: 992px) and (max-width: 1199px) {
    .hero-slider-1 {
        height: auto;
    }
}
</style>
</head>
<body>
<!-- Header -->
<?php include 'navbar.php' ?>

<!-- Payment Container -->
<div class="payment-container">
    <h3 class="mb-4 text-center" style="color:#0d6efd;">Complete Your Payment</h3>
    <div class="order-summary mb-3">
        <?php 
        $customer_detail = $this->db->get_where('customer_detail', ['id' => $customer['detail_id']])->row_array();
        //print_r($customer_detail); die; ?>
        <h5 class="mb-2" style="color:#2563eb;">Order #<?= htmlspecialchars($order_id) ?></h5>
        <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($customer_detail['name']) ?></p>
        <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($customer_detail['email']) ?></p>
        <p class="mb-0"><strong>Amount:</strong> <span class="text-success fs-5">₹<?= number_format($amount, 2) ?></span></p>
    </div>
    <button id="rzp-button" class="btn btn-pay mb-2">Pay Now</button>
    <div class="text-center secure-badge">
        <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 0c-.69 0-1.37.07-2 .21C3.13.58 1.5 2.42 1.5 4.5v3.09c0 3.07 2.13 5.93 6.5 8.41 4.37-2.48 6.5-5.34 6.5-8.41V4.5c0-2.08-1.63-3.92-4.5-4.29C9.37.07 8.69 0 8 0zm0 1c.62 0 1.23.06 1.81.18C12.37 1.5 13.5 3.02 13.5 4.5v3.09c0 2.7-1.91 5.13-5.5 7.36-3.59-2.23-5.5-4.66-5.5-7.36V4.5c0-1.48 1.13-3 3.69-3.32C6.77 1.06 7.38 1 8 1zm-1 4a1 1 0 1 1 2 0v2a1 1 0 1 1-2 0V5z"/>
        </svg>
        Secured by Razorpay
    </div>
</div>

<!-- Footer -->
<?php include 'footer.php'; ?>
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="<?php echo file_url('assets/imgs/banner/logo.png') ?>" style="width:20%;" alt="" />
                </div>
            </div>
        </div>
    </div>
    <?php include 'footerlink.php' ?>

<!-- Razorpay JS -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.getElementById('rzp-button').onclick = function(e) {
        var options = {
            "key": "rzp_live_yJ7IRS7b8QVRsn",
            "amount": "<?= intval($amount * 100) ?>", // Amount in paise
            "currency": "INR",
            "name": "<?= htmlspecialchars($customer['name']) ?>",
            "description": "Order #<?= htmlspecialchars($order_id) ?>",
            "order_id": "<?= htmlspecialchars($razorpay_order_id) ?>",
            "handler": function (response) {
                // Send payment details to server for verification and order processing
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = "<?= site_url('website/payment_success') ?>";

                var fields = {
                    'razorpay_payment_id': response.razorpay_payment_id,
                    'razorpay_order_id': response.razorpay_order_id,
                    'razorpay_signature': response.razorpay_signature
                };

                for (var key in fields) {
                    if (fields.hasOwnProperty(key)) {
                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = fields[key];
                        form.appendChild(input);
                    }
                }

                document.body.appendChild(form);
                form.submit();
            },
            "prefill": {
                "name": "<?= htmlspecialchars($customer['name']) ?>",
                "email": "<?= htmlspecialchars($customer['email']) ?>"
            },
            "theme": {
                "color": "#0d6efd"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
        e.preventDefault();
    }
</script>
</body>
</html>
