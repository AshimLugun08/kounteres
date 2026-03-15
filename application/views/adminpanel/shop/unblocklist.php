<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- /.card-header -->
                   
                    <!-- <div class="card-header">
                        <div class="row">
                            <div class="col-md-4">
                                <a href='<?php echo base_url('admin/shop/addshop'); ?>'>
                                    <button class="btn btn-primary"><i class='fas fa-plus'></i> Add Shop</button>
                                </a>
                                <a href='<?php echo base_url("admin/shop/editshop/"); ?>' class='btn btn-success btn-sm hoverable'>
                                    <i class='fas fa-plus'></i> My Shop

                                </a>
                            </div>
                            <div class="col-md-8"></div>
                        </div>
                    </div> -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table data-table">
                                    <thead>
                                        <tr>
                                            <th style="background: #3f8ab9; color: white;">#</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Shop Name</th>
                                            <th style="background: #3f8ab9; color: white;">Pincode</th>
                                            <th style="background: #3f8ab9; color: white;">Address</th>
                                            <th style="background: #3f8ab9; color: white;">Login Username</th>
                                            <th style="background: #3f8ab9; color: white;">Password</th>
                                            <th style="background: #3f8ab9; color: white;">District</th>
                                            <th style="background: #3f8ab9; color: white;">State</th>
                                           <!--  <th>Status</th> -->
                                            <th style="background: #3f8ab9; color: white;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($unblockshoplist)) {
                                            $i = 0;
                                            foreach ($unblockshoplist as $list) {
                                                $i++;
                                                $state = $this->db->get_where("area", array('id' => $list['state_id']))->row_array();
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo ucfirst($list['name']); ?></td>
                                                    <td><?php echo $list['pincode']; ?></td>
                                                    <td><?php echo $list['shop_address']; ?></td>
                                                    <td><?php echo $list['username']; ?></td>
                                                    <td><?php echo $list['password']; ?></td>
                                                    <td><?php echo $list['district_name']; ?></td>
                                                    <td>
                                                        <?php echo $state['name']; ?>
                                                    </td>
                                                   <!--  <td>
                                                        <?php if($list['block']==0){ ?>
                                                            <a href="<?php echo base_url("admin/shop/block_shop/$list[id]"); ?>" class="btn btn-sm btn-success">Active</a>
                                                        <?php }else{ ?>
                                                            <a href="<?php echo base_url("admin/shop/approve_shop/$list[id]"); ?>" class="btn btn-sm btn-danger">Deactive</a>
                                                        <?php } ?>
                                                    </td> -->
                                                        <td width='10%'>
                                                      <!--   <?php if($role=='1'){ ?>
                                                        <a href='<?php echo base_url("admin/shop/editshop/$list[id]"); ?>' class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                            <i class='fas fa-edit'></i>
                                                        </a>
                                                        <?php } ?>
                                                        <a href='<?php echo base_url("admin/shop/viewshop/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="View Detail">
                                                            <i class='fas fa-eye'></i>
                                                        </a> -->
                                                        <!--  -->
                                                        <a href='<?php echo base_url("admin/shop/unblockshop/$list[id]"); ?>' class='btn btn-danger btn-sm hoverable' data-deleteid="<?php echo $list['id']?>" data-table="shop" data-container="body" data-toggle="popover" data-placement="top" data-content="Unblock">Unblock
                                                            <i class='fas fa-trash'></i>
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
<script>
    $(document).ready(function(e) {
        $('.hider').hide();
        $('.shower').show();
        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
        });
        $('.my_checker').change(function() {
            var pid = $(this).val();
            var status = $(this).is(':checked');
            var that = $(this);
            console.log(status);

            if (status == true) {
                var prompt = confirm('Please Confirm Do You Really Want to Plublish Product');
            } else if (status == false) {
                var prompt = confirm('Please Confirm Do You Really Want to Unpublish Product');
            }
            if (prompt) {
                $.ajax({
                    url: "<?php echo base_url('admin/product/publishproduct'); ?>",
                    method: "POST",
                    data: {
                        id: pid,
                        status: status
                    },
                    success: function(data) {
                        //location.reload();
                        if (status == true) {
                            // hide delete
                            that.closest('tr').find('.unblock_d').addClass('hider').hide();
                            that.closest('tr').find('.unblock_d').removeClass('shower');
                        } else if (status == false) {
                            // show delete
                            that.closest('tr').find('.unblock_d').addClass('shower').show();
                            that.closest('tr').find('.unblock_d').removeClass('hider');
                        }
                    }
                });
            } else {
                if (status) {
                    $(this).prop('checked', false);
                } else {
                    $(this).prop('checked', true);
                }
                return false;
            }
        });

        $('.unblock_d').click(function(e) {
            debugger;
            var table = $(this).data('table');
            var id = $(this).data('deleteid');
            //alert(dlt);
            var prompt = confirm("Are you Sure? You want to unblock.");
            if (prompt) {
                $.ajax({
                    url: "<?php echo base_url('admin/masterkey/unblock_delete_status'); ?>",
                    method: "POST",
                    data: {
                        table: table,
                        id: id
                    },
                    success: function(data) {
                        if (data) {
                            location.reload();
                        }
                    }
                });
            } else {
                return false;
            }
        });

        var table = $('.data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }],
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            "language": {
                "info": "_START_-_END_ of _TOTAL_ entries",
                searchPlaceholder: "Search"
            },
        });
    });
</script>