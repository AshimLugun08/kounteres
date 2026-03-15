<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Manage Vendors</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="<?= base_url('adminpanel/manage/add_vendor') ?>" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add New Vendor
                </a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h3 class="card-title">Vendor List</h3>
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 50px">#</th>
                                    <th>Business Name</th>
                                    <th>Category</th> <th>Owner</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($vendors)) {
                                    $i = 1;
                                    foreach ($vendors as $row) { ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><strong><?= $row->business_name ?></strong></td>
                                            
                                            <td>
                                                <span class="badge badge-info"><?= $row->category ?? 'No Category' ?></span>
                                            </td>

                                            <td><?= $row->owner_name ?></td>
                                            <td><?= $row->phone ?></td>
                                            <td><?= $row->email ?></td>

                                            <td class="text-center">
                                                <?php if ($row->status == 1) { ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php } else { ?>
                                                    <span class="badge badge-danger">Inactive</span>
                                                <?php } ?>
                                            </td>

                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="<?= base_url('adminpanel/manage/edit_vendor/' . $row->id) ?>" 
                                                       class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <a href="<?= base_url('adminpanel/manage/delete_vendor/' . $row->id) ?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Are you sure you want to delete this vendor?')"
                                                       title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No vendors found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .card-title { font-weight: 600; }
    .table th { border-top: none; }
    .badge { padding: 0.5em 0.8em; }
</style>