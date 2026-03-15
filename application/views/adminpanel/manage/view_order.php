<div class="container-fluid">

    <div class="card">
        <div class="card-header bg-danger text-white">
            <h4>Order Details</h4>
        </div>

        <div class="card-body">

            <tbody>

                <?php if (!empty($items)) { ?>

                    <?php foreach ($items as $item) { ?>

                        <tr>

                            <td>
                                <img src="<?= base_url('uploads/products/' . $item->image) ?>" width="60">
                            </td>

                            <td><?= $item->product_name ?></td>

                            <td><?= $item->qty ?></td>

                            <td>₹ <?= $item->price ?></td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="4">No products found</td>
                    </tr>

                <?php } ?>

            </tbody>


            <h5 class="mt-4">Products</h5>

            <table class="table table-striped">
                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($items)) { ?>

                            <?php foreach ($items as $item) { ?>

                                <tr>

                                    <td>
                                        <img src="<?= base_url('uploads/products/' . $item->image) ?>" width="60">
                                    </td>

                                    <td><?= $item->product_name ?></td>

                                    <td><?= $item->qty ?></td>

                                    <td>₹ <?= $item->price ?></td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="4">No products found</td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>





        </div>
    </div>

</div>