<style>
    body {
        background: #f5f5f5;
    }

    .vendor-card {
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .vendor-img {
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
    }

    .btn-enquiry {
        background: #ff6a00;
        color: white;
        border: none;
    }

    .btn-enquiry:hover {
        background: #e85d00;
    }
</style>
<div class="container mt-5 mb-5">

    <div class="row">

        <!-- Vendor Details -->

        <div class="col-md-8">

            <div class="card vendor-card p-4">

                <h2 class="mb-3"><?= $vendor->business_name ?></h2>

                <hr>

                <div class="row">

                    <div class="col-md-6">

                        <p><strong>Owner Name:</strong> <?= $vendor->owner_name ?></p>

                        <p><strong>Email:</strong> <?= $vendor->email ?></p>

                    </div>

                    <div class="col-md-6">

                        <p><strong>Phone:</strong> <?= $vendor->phone ?></p>

                        <p><strong>Category:</strong> <?= $vendor->vendor_type ?></p>
                       
                    </div>

                </div>

                <div class="mt-3">

                    <p>
                        <?= isset($vendor->description) ? $vendor->description : 'Professional vendor providing quality services.' ?>
                    </p>

                </div>

                <div class="mt-4">
                    <a href="<?= base_url('website/send_enquiry/' . $vendor->id) ?>" class="btn btn-primary">
                        Send Enquiry
                    </a>

                   

                </div>

            </div>

        </div>

        <!-- Vendor Sidebar -->

        <div class="col-md-4">

            <div class="card vendor-card p-3 text-center">

                <img src="<?= base_url('assets/imgs/shop/shop2.jpg') ?>"
                    class="img-fluid vendor-img mb-3">

                <h4><?= $vendor->business_name ?></h4>

                <p class="text-muted"><?= $vendor->vendor_type ?></p>

                <hr>

                <p>

                    <strong>Contact Vendor</strong>

                    <br>

                    <?= $vendor->phone ?>

                </p>

                <a href="<?= base_url('website/vendors/' . $vendor->vendor_type) ?>"
                    class="btn btn-outline-dark btn-sm">

                    View Similar Vendors

                </a>

            </div>

        </div>

    </div>

</div>