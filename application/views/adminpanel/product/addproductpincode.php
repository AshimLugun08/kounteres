<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 col-lg-4">
                        <?php echo form_open_multipart('adminpanel/masterkey/addpincode'); ?>


                        <div class="form-group row">


                            <label class="col-sm-12 col-md-4 col-form-label">State <span
                                    class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-8 selectpicker">
                                <?php $user = $this->Master_model->areadetailss();

echo form_dropdown('state"state"', $user, set_value('state'), 'class="form-control input-sm required Select1 " id="state_id" '); ?>
                            </div>
                            <div class="col-md-2"></div>

                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-4 col-form-label">District <span
                                    class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-8 ">
                                <select name="district" id="viewlist" class="form-control select2">
                                </select>
                            </div>
                            <div class="col-md-2"></div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-4 col-form-label">See Available Pincodes <span
                                    class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-8 selectpicker ">
                                <select id="viewpincode" class="form-control select3">
                                </select>
                            </div>
                            <div class="col-md-2"></div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-4 col-form-label">New Pincode <span
                                    class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-8 selectpicker ">
                                <input name="pincode" type="number" max="999999" class="form-control ">
                            </div>
                            <div class="col-md-2"></div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4"></div>
                            <div class="col-md-4">

                                <input type="submit" class="btn btn-success btn-sm form-control"
                                    id="exampleFormControlInput1" value="Save">

                            </div>
                            <div class="col-md-4"></div>
                        </div>
                        <php echo form_close(); ?>
                    </div>
                    <div class="col-md-1 col-lg-1"></div>
                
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

    // $('body').on('click', '.my_delete', function(e) {
    //     var table = $(this).data('table');
    //     var id = $(this).data('deleteid');
    //     //alert(dlt);
    //     var prompt = confirm("Are you Sure? You want to delete.");
    //     if (prompt) {
    //         $.ajax({
    //             url: "<?php echo base_url('admin/masterkey/delete_status'); ?>",
    //             method: "POST",
    //             data: {
    //                 table: table,
    //                 id: id
    //             },
    //             success: function(data) {
    //                 if (data) {
    //                     location.reload();
    //                 }
    //             }
    //         });
    //     } else {
    //         return false;
    //     }
    // });
    $('body').on('change', '.Select1', function() {
        // alert('hi');
        var state_id = $('#state_id').val();
        // alert(state_id);
        $.ajax({
            url: "<?php echo base_url('adminpanel/masterkey/districtlistbyid'); ?>",
            method: "POST",
            data: {
                state_id: state_id,
            },
            success: function(data) {
                // alert($data)
                $('#viewlist').html(data);

            }
        });
    })

    $('body').on('change', '.select2', function() {
        var id = $('.select2').val();
        // alert(id);
        // alert(state_id);
        $.ajax({
            url: "<?php echo base_url('adminpanel/masterkey/pincodelistbyid'); ?>",
            method: "POST",
            data: {
                idd: id,
            },
            success: function(data) {
                $('#viewpincode').html(data);

            }
        });
    })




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