<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <form action="<?php echo base_url('admin/product/updateimage'); ?>" method="post" enctype="multipart/form-data">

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
                                            <input type="hidden" name="id" value="<?php echo $imagedetail['id']; ?>">
                                            <input type="hidden" name="img_position" value="<?php echo $img_position; ?>">
                                            <input type="hidden" name="prod_id" value="<?php echo $product_id; ?>">
                                            <?php echo form_submit(array('name' => 'saveimage', 'value' => 'Save Changes', 'class' => 'form-control btn btn-success')); ?>
                                        </div>
                                        <div class="col-md-4"></div>
                                    </div>
                                </form>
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