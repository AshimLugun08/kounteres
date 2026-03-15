<!DOCTYPE html>
<html>

<head>
    <title>Vendor Listings</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">

</head>

<body>

    <div class="container mt-5">

        <h2><?= ucfirst($category) ?> Vendors</h2>

        <div class="row">

            <?php if (!empty($vendors)) { ?>

                <?php foreach ($vendors as $v) { ?>

                    <div class="col-md-4 mb-4">

                        <div class="card p-3 shadow">

                            <h4><?= $v->business_name ?></h4>

                            <p><b>Owner:</b> <?= $v->owner_name ?></p>

                            <p><b>Phone:</b> <?= $v->phone ?></p>

                            <p><b>Location:</b> <?= $v->address ?></p>

                            <p><?= $v->description ?></p>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No vendors found.</p>

            <?php } ?>

        </div>

    </div>

</body>

</html>