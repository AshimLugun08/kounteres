
<section class="content">
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-md-12">
         
                <div class="card" style="border:1px solid #428bca">
                    <div class="card-header" style="background-color:#2f7c89">
                        <h3 class="card-title" style="color:#fff;"><?php echo $title; ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2 col-lg-4">
                                <?php echo form_open_multipart('adminpanel/website/savereviewimage'); ?>
                                           <!-- <php echo form_open_multipart('masterkeyy/filterimg'); ?> -->

                                <div class="form-group row">
                                    <div class="col-sm-12 col-md-6">
                                        <lable>Select Review image</lable>
                                        <input type="file" name="image" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                                    </div>
                                </div>
                                <!-- <div class="form-group row">
                                    <div class="col-sm-12">
                                        <lable>Url</lable>
                                        <input type="text" name="url_link" class="form-control" id="exampleFormControlInput1" placeholder="Paste url link">
                                    </div>
                                </div> -->
                            
                                <div class="form-group row">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <input type="submit" name="savebannerimage" class="form-control" style="background-color:#28a745;color:#fff" id="exampleFormControlInput1" value="Save">
                                    </div>
                                    <div class="col-md-4"></div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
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
                                            <!-- <th>Food Type</th> -->
                                            <th>Review Image</th>
                                            <!-- <th>url</th> -->

                                            <th>Actions</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                      <?php if (!empty($review_image)) {
                                                    // echo PRE; print_r($result);
                                                    $i = 0;
                                                    foreach ($review_image as $pside) {
                                                        $id = $pside['id'];
                                                        $i++; ?>
                                        <tr>
                                        <td ><?php echo $i ?></td>
                                      
                                        <td><a href="<?php echo file_url().$pside['image']; ?>"><img src="<?php echo file_url($pside['image']); ?>" alt="Image" class="img-thumbnail" style="width: 150px !importent;height: 150px; !important" alt="Responsive image"></a></td>
                                        <!-- <td ><?php echo $pside['url_link'] ?></td> -->
                                          

                                            
                                            
                                            <td><span class="float-right">
                                         
                                           <button class="btn btn-danger btn-xs delete" value=<?php echo $pside['id']; ?>><i class="fa fa-trash"></i></button>
                                         
                                           <!-- <button class="btn btn-success btn-xs passingID" data-toggle="modal" data-target="#exampleModal" data-id=<?php echo $pside['id'] ?> data-image1="<?php echo $pside['img'] ?>" ><i class="fa fa-edit"></i></button> -->
                                         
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
  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalTitle">Update Banner Image</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open_multipart('adminpanel/website/updatebannerimage'); ?>
            <div class="modal-body">
            <img id="imgkk" class="img-fluid"  alt="Responsive image" style="width:500px;height:250px;">
            <div class="form-group row">
                                    <div class="col-sm-12">
                                        <lable>Select banner image</lable>
                                        <input type="hidden" name="id"  class="form-control" id="idk" placeholder="name@example.com">
                                        <input type="file" name="image" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                                        
                                    </div>
                                    <!-- <div class="col-sm-12">
                                        <lable>url link</lable>
                                    
                                        
                                        <input type="text" name="url_link" class="form-control" id="url_link" placeholder="paste url link ">
                                    </div> -->
                                </div>
     

       
               

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <input type="submit" class="btn btn-primary" value="Update">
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
            var imgSrcA = $(this).attr('data-image1');
            // var urllink = $(this).attr('data-urllink');
            // alert(imgSrcA);.
            var imgSrc='<?= base_url(); ?>';
         var imgSrcB=imgSrc+imgSrcA;
        //  alert(imgSrcB)
            $("#idk").val(ids);
            // $("#url_link").val(urllink);
            $("#imgkk").attr('src',imgSrcB);
      
        //     var imgSrc1 = $(this).data('image1');
        // var imgSrc2 = $(this).data('image2');
        
        //  var imgSrcB=imgSrc+imgSrc1;
        // $(".mm #pancardimg").attr('src', imgSrcA);
        // $("#addhaarimg").attr('src',imgSrcB);
            // $("#namek").val(name)
            // $("#pricek").val(price)
        });

        $('body').on('click','.delete',function(){
        var dlt= $(this).attr('value');
        var prompt = confirm("Are you sure you want to delete Review? ");
        if(prompt){
            //alert(dlt);
            $.ajax({
                url:"<?php echo base_url('adminpanel/website/del_review')?>",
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