<section class="content">
    <div class="container-fluid">
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-dark text-white">
                <h3 class="card-title"><i class="fas fa-envelope-open-text mr-2"></i> Vendor Enquiries</h3>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>S.No</th>
                                <th>Vendor</th>
                                <th>Customer Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Function Date</th>
                                <th>Guests</th>
                                <th>Rooms</th>
                                <th>Posted Date</th>
                                <th width="150">Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($enquiries)) {
                                $i = 1;
                                foreach ($enquiries as $row) { 
                                    // Status Logic: 0 = Pending (Yellow), 1 = Confirmed (Green)
                                    $statusLabel = ($row->status == 1) ? 'Confirmed' : 'Pending';
                                    $btnClass = ($row->status == 1) ? 'btn-success' : 'btn-warning';
                                ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><strong><?= $row->vendor_name ?></strong></td>
                                        <td><?= $row->name ?></td>
                                        <td><?= $row->phone ?></td>
                                        <td><?= $row->email ?></td>
                                        <td><span class="badge badge-info"><?= date('d M Y', strtotime($row->function_date)) ?></span></td>
                                        <td><?= $row->guests ?></td>
                                        <td><?= $row->room ?></td>
                                        <td><small><?= date('d/m/Y H:i', strtotime($row->created_at)) ?></small></td>
                                        
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm <?= $btnClass ?> dropdown-toggle shadow-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <?= $statusLabel ?>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="<?= base_url('adminpanel/manage/update_enquiry_status/' . $row->id . '/0') ?>">
                                                        <i class="fas fa-clock text-warning mr-2"></i> Set to Pending
                                                    </a>
                                                    <a class="dropdown-item" href="<?= base_url('adminpanel/manage/update_enquiry_status/' . $row->id . '/1') ?>">
                                                        <i class="fas fa-check-circle text-success mr-2"></i> Set to Confirmed
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <a href="<?= base_url('adminpanel/manage/view_vendor_enquiry/' . $row->id) ?>" class="btn btn-primary btn-sm shadow-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">No Enquiries Found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(function () {
        $('.dropdown-toggle').dropdown();
    });
</script>