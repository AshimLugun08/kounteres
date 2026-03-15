<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-3">
                <div class="card shadow">

                    <!-- Header -->
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title" style="color:white;">Orders List</h3>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive text-dark">
                            <table class="table table-bordered table-striped" id="ordersTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th>S. No.</th>
                                        <th>Order ID</th>
                                        <th>User ID</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (!empty($orders)) :
                                        $i = 1;
                                        foreach ($orders as $row) : ?>

                                            <tr>
                                                <td><?= $i++; ?></td>

                                                <td>
                                                    <strong><?= $row['order_no']; ?></strong>
                                                </td>

                                                <td><?= $row['user_id']; ?></td>

                                                <td class="text-success font-weight-bold">
                                                    ₹ <?= number_format($row['total_amount'], 2); ?>
                                                </td>

                                                <td>
                                                    <?php if ($row['order_status'] == 'Pending'): ?>
                                                        <span class="badge badge-warning">Pending</span>
                                                    <?php elseif ($row['order_status'] == 'Completed'): ?>
                                                        <span class="badge badge-success">Completed</span>
                                                    <?php elseif ($row['order_status'] == 'Cancelled'): ?>
                                                        <span class="badge badge-danger">Cancelled</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-info"><?= $row['order_status']; ?></span>
                                                    <?php endif; ?>
                                                </td>

                                                <td><?= date('d-m-Y', strtotime($row['created_at'])); ?></td>

                                                <td class="text-center">
                                                    <div class="btn-group">

                                                        <!-- View -->
                                                        <a href="<?= base_url('adminpanel/manage/view_order/' . $row['id']); ?>"
                                                            class="btn btn-sm"
                                                            style="background-color:#3498db; color:white;">
                                                            <i class="fas fa-eye"></i>
                                                        </a>

                                                        <!-- Delete -->
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger ml-1 delete-btn"
                                                            data-id="<?= $row['id']; ?>">
                                                            <i class="fas fa-trash"></i>
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>

                                        <?php endforeach;
                                    else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <h5 class="text-muted">No Orders Found.</h5>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>