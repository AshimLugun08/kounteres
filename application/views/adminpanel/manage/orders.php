<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-12 mt-3">


                <div class="card shadow">


                    <div class="card-header" style="background:#cb5c5c;">
                        <h3 class="card-title text-white">Orders List</h3>
                    </div>



                    <div class="card-body">

                        <div class="table-responsive">


                            <table class="table table-bordered table-hover table-striped">


                                <thead class="bg-light">

                                    <tr>

                                        <th>S.No</th>
                                        <th>Order ID</th>
                                        <th>User ID</th>
                                        <th>User Name</th>
                                        <th>Address</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>

                                    </tr>

                                </thead>


                                <tbody>


                                    <?php if (!empty($orders)) {

                                        $i = 1;

                                        foreach ($orders as $row) { ?>



                                            <tr>

                                                <td><?= $i++; ?></td>

                                                <td>#<?= $row['order_no'] ?? $row['id']; ?></td>

                                                <td><?= $row['user_id']; ?></td>

                                                <td>
                                                    <strong><?= $row['full_name']; ?></strong><br>
                                                    <small><?= $row['mobile']; ?></small>
                                                </td>

                                                <td>
                                                    <?= $row['address']; ?><br>
                                                    <small><?= $row['pincode']; ?></small>
                                                </td>

                                                <td class="text-success font-weight-bold">
                                                    ₹ <?= number_format($row['total_amount'], 2); ?>
                                                </td>


                                                <td>
                                                    <span class="badge badge-warning">
                                                        <?= $row['order_status'] ?? 'Pending'; ?>
                                                    </span>
                                                </td>


                                                <td>
                                                    <?= date('d-m-Y', strtotime($row['created_at'])); ?>
                                                </td>


                                                <td>

                                                    <a href="<?= base_url('adminpanel/manage/view_order/' . $row['id']) ?>"
                                                        class="btn btn-primary btn-sm">

                                                        <i class="fas fa-eye"></i>

                                                    </a>

                                                    <a href="<?= base_url('adminpanel/manage/delete_order/' . $row['id']) ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Are you sure to delete this order?');">

                                                        <i class="fas fa-trash"></i>
                                                    </a>


                                                   
                                                </td>


                                            </tr>


                                    <?php }
                                    } ?>


                                </tbody>

                            </table>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>


</section>