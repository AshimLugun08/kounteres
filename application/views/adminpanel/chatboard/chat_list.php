<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- /.card-header -->
                   
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-4">
                                <!-- <a href='<?php echo base_url('admin/manufacturer/add_manufacturer'); ?>'>
                                    <button class="btn btn-primary"><i class='fas fa-plus'></i> Add New</button>
                                </a> -->
                                <!-- <a href='<?php echo base_url("admin/shop/editshop/"); ?>' class='btn btn-success btn-sm hoverable'>
                                    <i class='fas fa-plus'></i> My Shop

                                </a> -->
                            </div>
                            <div class="col-md-8"></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table data-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="no-sort">User Detail</th>
                                            <th>Shop Detail</th>
                                            <th>Reply</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($chat)) {
                                            $i = 0;
                                            foreach ($chat as $list) {
                                                $i++;
                                                $us = $this->db->get_where("customer_detail", array('id' => $list['sender_id']))->row_array();
                                                 $uss = $this->db->get_where("shopdetail", array('id' => $list['sender_id']))->row_array();
                                                 
                                               
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php if(!empty($us['name'])) {echo ucfirst($us['name']);} ?></td>
                                                   
                                                    
                                                    <td><?php if(!empty($uss['username'])) {echo ucfirst($us['name']);} ?></td>
                                              
                                                   <td><a class="btn btn-sm btn-info"  href="<?=base_url('admin/chatboard/chat/'.$list['sender_id'])?>">Reply</a></td>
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

        $('.my_delete').click(function(e) {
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