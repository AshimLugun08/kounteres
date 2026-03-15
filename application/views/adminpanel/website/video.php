
<section class="content">
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-md-12">
         
                <div class="card" style="border:1px solid #428bca">
                    <div class="card-header" style="background-color:#2f7c89">
                        <h3 class="card-title" style="color:#fff;"><?php echo $title; ?></h3>
                    </div>
                    <!-- <div class="card-body">
                        <div class="row">
                            <div class="col-md-2 col-lg-4">
                                <?php echo form_open_multipart('adminpanel/website/savevideo'); ?>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <lable>Select video </lable>
                                        <input type="file" name="video" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                                    </div>
                                </div>
                                <small><b>Note: max. size 40 mb</b></small>
                                <div class="form-group row">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <input type="submit"  class="form-control" style="background-color:#28a745;color:#fff" id="exampleFormControlInput1" value="Save">
                                    </div>
                                    <div class="col-md-4"></div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border:1px solid #428bca">
                    <!-- <div class="card-header" style="background-color:#2f7c89">
                        <h3 class="card-title" style="color:#fff;"><?php echo $title; ?></h3>
                    </div> -->
                    <!-- /.card-header -->
                    <div class="card-body">
                        <!-- style="background-color:#3d9385;padding:15px;" -->
                        <div class="row">
                         
                            <div class="col-md-12  table-responsive">
                                <table class="table data-table stripe hover nowrap table-bordered">
                                    <thead>
                                        <tr style="background-color:#2f7c89;color:#fff;">
                                            <th> Id</th>
                                            <th>video</th>
                                            <!-- <th>url</th> -->

                                            <th>Actions</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                      <?php if (!empty($result)) {
                                                    // echo PRE; print_r($result);
                                                    $i = 0;
                                                    foreach ($result as $pside) {
                                                        $id = $pside['id'];
                                                        $i++; ?>
                                        <tr>
                                        <td ><?php echo $i ?></td>
                                        <td>
                                        <video width="220" height="140" controls>
  <source src="<?php echo base_url($pside['video']) ?>" type="video/mp4">

</video></td>
                                 

                                            
                                            
                                            <td><span class="float-right">
                                         
                                           <!-- <button class="btn btn-danger btn-xs delete" value=<?php echo $pside['id']; ?>><i class="fa fa-trash"></i></button> -->
                                           <!-- <td><i class="bi bi-pencil-square passingID" data-toggle="modal" data-target="#updatemodal" data-id="<?php echo $pside['id']; ?>"   data-video="<?php echo $pside['video']; ?>"  ></i></td> -->
                                       <button class="btn btn-success btn-xs passingID" data-toggle="modal" data-target="#updatemodal" data-id="<?php echo $pside['id']; ?>"   data-video="<?php echo $pside['video']; ?>" ><i class="fa fa-edit"></i></button>
                                         
                                        </span></td>
                                        </tr>
                                <?php }
                                                }



                                ?> 

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 <!-- MODAL PART START -->
 <div class="modal fade" id="updatemodal" tabindex="-1" role="dialog" aria-labelledby="updatemodalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updatemodalTitle">Update Video</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <?php echo form_open_multipart('adminpanel/website/updatevideo'); ?>
                        
                    <div class="form-group">
                            <label for="exampleFormControlTextarea1">Video</label>
                            <video id="video" width="100%" height="390" controls autoplay muted="true">
                                <source id="video" type="video/mp4">
                            </video>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">upload new Video (Size Must less then 40 Mb[mp4])</label>
                            <input type="file" class="form-control" name="video" id="exampleInputPassword1" placeholder="" >
                        </div>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="id" id="idk" placeholder="">
                           
                        </div>
                       
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <input type="submit"  class="btn btn-primary">
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    <!-- MODAL PART ENDS-------------------->

<script>
    $(document).ready(function(e) {


        $('body').on('click', '.passingID', function() {
        var ids = $(this).attr('data-id');

   
        $("#idk").val(ids);


        $('#updatemodal').modal('show');
    });



    $(document).on("click", ".passingID", function() {
        var video = $(this).data('video');
        var imgSrc='<?= base_url(); ?>';
         var imgSrcB=imgSrc+video;
        $(".modal-content #video").attr('src', imgSrcB);
    });
        $('body').on('click','.delete',function(){
        var dlt= $(this).attr('value');
        var prompt = confirm("Are you sure you want to delete Banner? ");
        if(prompt){
            //alert(dlt);
            $.ajax({
                url:"<?php echo base_url('Adminpanel/website/del_banner')?>",
                method:"POST",
                data:{id:dlt},
                success:function(data){
                    location.reload();
                }
            });
        }
        else{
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