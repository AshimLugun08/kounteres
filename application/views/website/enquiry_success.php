<style>
    body {
        background: #f8f9fa;
        font-family: fangsong;
    }

    .success-card {
        background: #fff;
        border-radius: 10px;
        padding: 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .success-icon {
        font-size: 70px;
        color: #28a745;
    }

    .success-title {
        font-size: 28px;
        font-weight: 600;
        margin-top: 15px;
    }

    .success-text {
        color: #6b7280;
        font-size: 15px;
        margin-top: 8px;
    }

    .btn-home {
        background: #e91e1e;
        color: #fff;
        padding: 10px 22px;
        border-radius: 30px;
        margin-top: 20px;
    }

    .btn-home:hover {
        background: #c31414;
        color: #fff;
    }
</style>



<div class="container">

    <div class="row justify-content-center align-items-center" style="height:80vh;">

        <div class="col-md-6">

            <div class="success-card">

                <div class="success-icon">
                    ✔
                </div>

                <div class="success-title">
                    Enquiry Sent Successfully
                </div>

                <p class="success-text">
                    Thank you for your enquiry. The vendor will contact you shortly regarding availability and pricing.
                </p>

                <a href="<?php echo base_url(); ?>" class="btn btn-home">
                    Back to Home
                </a>

            </div>

        </div>

    </div>

</div>