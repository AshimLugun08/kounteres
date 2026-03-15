<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-12 mt-3">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Demo Details</h3>
                    </div>


                    <div class="card-body">

                        <table class="table table-bordered">

                            <tr>
                                <th>Product Image</th>
                                <td>
                                    <img src="<?= base_url($demo['image']) ?>" width="120">
                                </td>
                            </tr>

                            <tr>
                                <th>Product Name</th>
                                <td><?= $demo['product_name'] ?></td>
                            </tr>

                            <tr>
                                <th>Price</th>
                                <td>₹ <?= $demo['price'] ?></td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge badge-warning">
                                        Demo Booked
                                    </span>
                                </td>
                            </tr>

                        </table>

                        <a href="<?= base_url('adminpanel/manage/booked_demos') ?>"
                            class="btn btn-secondary">

                            Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>