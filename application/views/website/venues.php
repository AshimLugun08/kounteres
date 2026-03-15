<div class="container mt-5">

    <h3>Venues</h3>

    <div class="row">

        <?php foreach ($venues as $v) { ?>

            <div class="col-md-4">

                <div class="card mb-3">

                    <div class="card-body">

                        <h5><?= $v['venue_name'] ?></h5>

                        <p>Capacity : <?= $v['capacity'] ?></p>

                        <p>Price : ₹<?= $v['base_price'] ?></p>

                        <a href="<?= base_url('website/book_venue/' . $v['id']) ?>"
                            class="btn btn-danger">

                            Book Now

                        </a>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>