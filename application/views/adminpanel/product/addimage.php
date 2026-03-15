<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
            

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <form action="<?php echo base_url('admin/product/saveimage'); ?>" method="post" enctype="multipart/form-data">


                                    <div class="form-group row">
                                        <label class="col-sm-12 col-md-4 col-form-label">Select Image <span class='text-danger'></span></label>
                                        <div class="col-sm-12 col-md-6">
                                            <?php echo form_upload(array('name' => 'image', 'class' => 'form-control', 'id' => 'image')); ?>
                                        </div>
                                        <div class="col-md-2"></div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-4"></div>
                                        <div class="col-md-4">
                                        <input type="hidden" name="prod_imgid" value="<?php echo $prod_imgid; ?>">
                                            <input type="hidden" name="prod_id" value="<?php echo $prod_id; ?>">
                                            <input type="hidden" name="added_on" value="<?php echo date("Y-m-d H:m:s"); ?>">
                                            <?php echo form_submit(array('name' => 'saveimage', 'value' => 'Save Image', 'class' => 'form-control btn btn-success')); ?>
                                        </div>
                                        <div class="col-md-4"></div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-6 table-responsive">
                                <table class="table data-table stripe hover nowrap table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="no-sort">Image</th>
                                            <th class="no-sort">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($imagelist)) {
                                            $i = 0;
                                            foreach($imagelist as $list) {
                                        
                                                $i++;
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>

                                                    <td width='20%'>
                                                        <img src="<?php echo base_url().$list ?>" width="100%" alt='image' />
                                                    </td>
                                                    <td>

                                                        <a href='<?php echo base_url("adminpanel/product/editimage/".$prod_imgid."/".$i."/".$prod_id); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                            <i class='fas fa-edit'></i>
                                                        </a>
                                                        <a  onclick="return confirm('Are you Sure want to delete Image??');" href='<?php echo base_url("adminpanel/product/deleteimage/".$prod_imgid."/".$i."/".$prod_id); ?>' class='btn btn-danger btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete image">
                                                            <i class='fas fa-trash'></i>
                                                        </a>

                                                    </td>
                                                </tr>
                                        <?php }
                                        } ?>
                                    </tbody>
                                </table>
                                <!-- <php print_r('hii');die; ?> -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).ready(function(e) {
        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });

        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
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