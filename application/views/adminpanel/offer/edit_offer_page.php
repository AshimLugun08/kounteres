<?php 
    // echo "<pre>";
    // print_r($current_offerdata);
    // die;
?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                
                    <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                            <div class="col-md-6">
                                <?php echo form_open_multipart('adminpanel/SpecialOffer/editSavedOffer'); ?>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Offer Code<span class='text-danger'>*</span></label>
                                    <div class="col-sm-12 col-md-6">
                                    <input type="hidden" name="id" value="<?= $current_offerdata['id']; ?>">   
                                    <?php echo form_input(array('type'=>'text','name'=>'offer_code','value'=>$current_offerdata['offer_code'], 'id'=>'offer_code','class'=>'form-control','placeholder'=>'Enter Offer Code','required'=>'true')); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label"> Discount <span class='text-danger'>*</span><br/><span class='text-danger'>(Enter Discount value)</span></label>
                                    <div class="col-sm-12 col-md-6">                                        
                                    <?php echo form_input(array('type'=>'number','name'=>'discount','value'=>$current_offerdata['discount'], 'id'=>'discount','class'=>'form-control','placeholder'=>'Enter Discount value','required'=>'true')); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label"> Discount Type <br/><span class='text-danger'>(Select Discount Type)</span></label>
                                    <div class="col-sm-12 col-md-6">                                        
                                    <?php echo form_dropdown(array('name'=>'discount_type','id'=>'discount_type','class'=>'form-control','required'=>'true'),$discount_type,$current_offerdata['discount_type']); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label"> Minimum Purchase <br/><span class='text-danger'>(Minimum Purchase to get this Offer)</span></label>
                                    <div class="col-sm-12 col-md-6">                                        
                                    <?php echo form_input(array('type'=>'number','name'=>'min_purchase','value'=>$current_offerdata['min_purchase'],'id'=>'min_purchase','class'=>'form-control','placeholder'=>'Enter Minimum Purchase','required'=>'true')); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div> 
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Offer Coupon Image <br/> <span class='text-danger'>(Image is required to show. So,choose wisely)</span> </label>
                                    <div class="col-sm-12 col-md-6">                                        
                                        <?php echo form_upload(array('type'=>'file','name'=>'image','class'=>'form-control')); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div> 
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Description<br/> <span class='text-danger'>(Enter Coupon Description.)</span> </label>
                                    <div class="col-sm-12 col-md-6">                                        
                                       <?php echo form_input(array('type'=>'text','name'=>'descript','id'=>'descript','value'=>$current_offerdata['descript'],'class'=>'form-control','required'=>'true')); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div> 

                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label"> Publish <br/> <span class='text-danger'>(Publish or Not)</span> </label>
                                    <div class="col-sm-12 col-md-6">                                        
                                    <?php  echo form_dropdown(array('name'=>'active','id'=>'active','class'=>'form-control','required'=>'true'),array(''=>'--Select--','1'=>'Publish','0'=>'not Publish'),$current_offerdata['active']); ?>
                                    </div>
                                    <div class="col-md-2">  </div>
                                </div> 
                                <div class="form-group row">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                    <?php echo form_submit(array('name'=>'Edit_offer','id'=>'Edit_offer','value'=>'Edit Offer','class'=>'form-control btn btn-success')); ?>
                                    </div>
                                    <div class="col-md-4"></div>                                    
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                            <div class="col-md-6 table-responsive">
                                 <table class="table data-table stripe hover nowrap table-bordered"> 
                                     <thead>
                                         <tr>
                                            <th>#</th>
                                            <th class="no-sort">Offer Code</th>
                                            <th class="no-sort">Discount Value</th>
                                            <th class="no-sort">Discount Type</th>
                                            <th class="no-sort">Minimum Purchase</th>
                                            <th class="no-sort">Coupon Image</th>
                                            <th class="no-sort">Descroiption</th> 
                                            <th class="no-sort">Publish</th>
                                            <th class="no-sort">Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php if(!empty($SpecialOffers)){ $i=0;
                                             foreach($SpecialOffers as $list){  $i++; ?>
                                        <tr>
                                            <td><?= $i;?></td>
                                            <td><?= $list['offer_code'];?></td>
                                            <td><?= $list['discount'];?></td>
                                            <td><?= $list['dis_type'];?></td>
                                            <td><?= $list['min_purchase'];?></td>
                                            <td width='20%'><img src="<?php echo file_url($list['image']);?>" width="100px" alt='coupon_image'/></td>
                                            <td><?= $list['descript']; ?></td>                                            
                                            <td> <label class="switch">
                                             <input type="checkbox" class="my_checker check" data-activ='<?php echo $list['active']; ?>' <?php if($list['active'] == 1){ echo "checked"; }else{ echo ""; } ?>  value="<?php echo $list['id']; ?>">
                                               <span class="slider round"></span>
                                            </label> </td>
                                            <td>
                                            <?php  if($role=='1'){   ?>
                                            <a href='<?= base_url("adminpanel/SpecialOffer/EditOffer/".$list['id']); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit" > 
                                                  <i class='fas fa-edit' ></i>
                                            </a>
                                            <a data-deleteid='<?php echo $list['id']; ?>' class='btn btn-danger btn-sm hoverable my_delete' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete" > 
                                                  <i class='fas fa-trash' ></i>
                                            </a>
                                            <?php  }   ?>
                                            </td>
                                        </tr>
                                         <?php    }     }    ?>                                        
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


<script>
    $(document).ready(function(e) {

        $('.hoverable').mouseenter(function(){
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');                    
        }); 


        $('.hoverable').mouseleave(function(){
            $(this).popover('hide');
        });


        $('body').on('click','.my_delete',function(e) {
            var id = $(this).data('deleteid');
             // alert(id);
            var prompt = confirm("Are you Sure ? You want to delete.");
            if(prompt){
                $.ajax({
                    url:"<?php echo base_url('adminpanel/SpecialOffer/deleteOffer') ;?>",
                    method:"POST",
                    data:{id:id},
                    success:function(data){
                        if(data){
                             location.reload();
                        }
                    }
                });
            }else{
                return false;
            }
        });
      

        $('body').on('click','.my_checker',function(e) {
             var id = $(this).val();
             var value = $(this).data('activ');
                $.ajax({
                    url:"<?php echo base_url('adminpanel/SpecialOffer/publishoffer'); ?>",
                    method:"POST",
                    data:{id:id,active:value},
                    success:function(data){
                        if(data){
                          location.reload();
                        }
                    }
                });
         });


        var table=$('.data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }],
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            "language": {
                "info": "_START_-_END_ of _TOTAL_ entries",
                searchPlaceholder: "Search"
            },
        });     
                
    });
</script>