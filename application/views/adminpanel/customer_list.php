<?php
// echo PRE;
// print_r($customers);die;
?>
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header" style="background-color:#cb5c5c;">
                <h3 class="card-title" style="color:white;">Customer List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        foreach ($customers as $p) { ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $p->name; ?></td>
                                <td><?php echo $p->username; ?></td>
                                <td><?php echo $p->mobile; ?></td>
                                <td><?php echo $p->email; ?></td>
                                <td><?php echo $p->vp; ?></td>
                                <td>
                                   

                                    <?php if ($p->status == 1) : ?>
                                        <!-- ACTIVE → Show Inactive Button -->
                                        <a href="<?= base_url('adminpanel/manage/toggle_status/' . $p->id . '/2'); ?>" class="btn btn-warning btn-sm">
                                            Inactive
                                        </a>
                                    <?php else : ?>
                                        <!-- INACTIVE → Show Active Button -->
                                        <a href="<?= base_url('adminpanel/manage/toggle_status/' . $p->id . '/1'); ?>" class="btn btn-success btn-sm">
                                            Active
                                        </a>
                                    <?php endif; ?>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>