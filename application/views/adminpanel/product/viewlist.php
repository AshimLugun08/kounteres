<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <h5 style="color:black">Note: Last time On-off of best selling product(column) will be shown on top !</h5>
                                <table class="table data-table">
                                    <thead>
                                        <tr>
                                            <th style="background: #3f8ab9; color: white;">#</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Product Name</th>
                                            <!-- <th class="no-sort">Product Category</th> -->
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Prod.Category</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Prod. Sucategory</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Added By</th>
                                            <!-- <th style="background: #3f8ab9; color: white;">MRP</th>
                                <th style="background: #3f8ab9; color: white;">Offer Price</th>
                                <th style="background: #3f8ab9; color: white;">Discount</th> -->
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Image</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Publish</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Best Selling Product</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($productlist)) {
                                            $i = 0;
                                            foreach ($productlist as $list) {
                                                $i++;
                                                $path = (array)json_decode($list['path'], true);
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $list['product_name']; ?></td>
                                                    <!-- <td><php echo $list['catname'];?></td> -->
                                                    <td><?php echo $list['subcatname']; ?></td>
                                                    <td><?php echo $list['lowcatname']; ?></td>
                                                    <td><?php echo $list['shop_name'] ?></td>
                                                    <!-- <td><php echo $list['attr_pricevalue'];?></td>
                                <td><php echo $list['attr_offerpricevalue'];?></td>
                                <td><php echo $list['attr_discount'].'%';?></td> -->
                                                    <td><?php if (!empty($path)) { ?><img src="<?php echo file_url($path['0']); ?>" alt='product_img' width='50px' height='50px' /><?php } ?></td>
                                                    <td>
                                                        <label class="switch">
                                                            <input type="checkbox" class="my_checker check" <?php if ($list['publish_status'] == '0') {
                                                                                                                echo '';
                                                                                                            } else {
                                                                                                                echo 'checked';
                                                                                                            } ?> value="<?php echo $list['id']; ?>">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <label class="switch">
                                                            <input type="checkbox" class="my_checker2 check" <?php if ($list['bstselling_status'] == '0') {
                                                                                                                    echo '';
                                                                                                                } else {
                                                                                                                    echo 'checked';
                                                                                                                } ?> value="<?php echo $list['id']; ?>">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </td>
                                                    <td width='10%'>
                                                        <a href='<?php echo base_url("admin/product/addimage/$list[id]"); ?>' class='btn btn-warning btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Add Images">
                                                            <i class="far fa-images"></i>
                                                        </a>

                                                        <!-- <a href='<?php echo base_url("admin/product/productdetail/$list[id]"); ?>' class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Add More Details">
                                    <i class='fas fa-plus'></i>
                                </a> -->
                                                        <a href='<?php echo base_url("admin/product/editproduct/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                            <i class='fas fa-edit'></i>
                                                        </a>
                                                        <a href='#' data-table='product' data-deleteid='<?php echo $list['id']; ?>' class='btn btn-danger btn-sm hoverable my_delete <?php if ($list['publish_status'] == '0') {
                                                                                                                                                                                            echo 'shower';
                                                                                                                                                                                        } else {
                                                                                                                                                                                            echo 'hider';
                                                                                                                                                                                        } ?>' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete">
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
        {elapsed_time}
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
                            that.closest('tr').find('.my_delete').addClass('hider').hide();
                            that.closest('tr').find('.my_delete').removeClass('shower');
                        } else if (status == false) {
                            // show delete
                            that.closest('tr').find('.my_delete').addClass('shower').show();
                            that.closest('tr').find('.my_delete').removeClass('hider');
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
        $('.my_checker2').change(function() {
            var pid = $(this).val();
            var status = $(this).is(':checked');
            var that = $(this);
            console.log(status);

            if (status == true) {
                var prompt = confirm('Please Confirm Do You Really Want to Plublish as Best Selling Product');
            } else if (status == false) {
                var prompt = confirm('Please Confirm Do You Really Want to Unpublish from Best selling Product');
            }
            if (prompt) {
                $.ajax({
                    url: "<?php echo base_url('admin/product/publishproductbestsell'); ?>",
                    method: "POST",
                    data: {
                        id: pid,
                        status: status
                    },
                    success: function(data) {
                        //location.reload();
                        if (status == true) {
                            // hide delete
                            that.closest('tr').find('.my_delete').addClass('hider').hide();
                            that.closest('tr').find('.my_delete').removeClass('shower');
                        } else if (status == false) {
                            // show delete
                            that.closest('tr').find('.my_delete').addClass('shower').show();
                            that.closest('tr').find('.my_delete').removeClass('hider');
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
        $('body').on('click', '.my_delete', function(e) {
            var table = $(this).data('table');
            var id = $(this).data('deleteid');
            //alert(dlt);
            var prompt = confirm("Are you Sure? You want to delete.");
            if (prompt) {
                $.ajax({
                    url: "<?php echo base_url('admin/masterkey/delete_status'); ?>",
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
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ],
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