<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header" style="background-color:#cb5c5c;">
                <h3 class="card-title" style="color:white;">Product List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>SKU</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        foreach ($products as $p) { ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $p->sku; ?></td>
                                <td><?php echo $p->name; ?></td>
                                <td><?php echo $p->category_name; ?></td>
                                <!-- <td><?php echo $p->category; ?></td> -->
                                <td><?php echo $p->sale_price; ?></td>
                                <td><?php echo $p->status; ?></td>
                                <td>
                                    <a href="<?php echo base_url('adminpanel/manage/edit_product/' . $p->id); ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="<?php echo base_url('adminpanel/manage/delete_product/' . $p->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    <a href="<?= base_url('adminpanel/manage/view_product/' . $p->id); ?>" class="btn btn-info btn-sm">View</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>