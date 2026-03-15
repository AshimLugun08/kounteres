<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">All Venue Services</h6>
            <a href="<?= base_url('adminpanel/Home/add_venue'); ?>" class="btn btn-sm btn-primary">+ Add New</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Venue Name</th>
                            <th>Type</th>
                            <th>Price (Disc.)</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($all_venues)): foreach ($all_venues as $v): ?>
                                <tr>
                                    <td><?= $v['id']; ?></td>
                                    <td><?= $v['venue_name']; ?></td>
                                    <td><?= $v['venue_type']; ?></td>
                                    <td>₹<?= $v['discounted_price']; ?></td>
                                    <td><?= $v['capacity']; ?></td>
                                    <td>
                                        <span class="badge badge-<?= ($v['status'] == 1) ? 'success' : 'danger'; ?>">
                                            <?= ($v['status'] == 1) ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                        <a href="#" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No venues found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>