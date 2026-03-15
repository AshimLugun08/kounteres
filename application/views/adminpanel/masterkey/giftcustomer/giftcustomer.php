<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">
                <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                        	<div class="col-md-12 table-responsive">
                            	 <table class="table data-table stripe hover nowrap table-bordered"> 
                                     <thead>
                                         <tr>
                                             <th>#</th>
                                              
                                             <th class="no-sort">Name</th>
                                             <th class="no-sort">Email</th>
                                             <th class="no-sort">Mobile</th>
                                             <th class="no-sort">Total Sales</th>
                                             
                                             <th class="no-sort">Address</th>
                                            
                                             
                                             <th class="no-sort">Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php if(!empty($userlist)){ $i=0;
                                             foreach($userlist as $list){$i++; 
                                                 ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <!-- <td width='20%'><?php if(!empty($path)){ ?><img src="<?php echo file_url($path['0']);?>" alt='product_img' width='50px' height='50px'/><?php } ?></td> -->
                                            <td><?php echo $list['custname'];?></td>
                                            <td><?php echo $list['custemail'];?></td>
                                            <td><?php echo $list['custmobile'];?></td>
                                            <td>&#8377;<?php echo $list['final_total']; ?> </td>
                                            <td><?php echo $list['delivery_address']." , ".$list['cust_district']." , ".$list['cust_state']." - ".$list['delivery_pincode']; ?></td>
                                            <td>
                                            
                                              <button  class="btn btn-sm btn-warning ordergift" data-toggle="modal" data-target="#exampleModal" data-cust_id = "<?php echo $list['cust_id']; ?>" data-delivery_address ="<?php echo $list['delivery_address']; ?>"
                                                data-cust_district = "<?php echo $list['cust_district']; ?>"
                                                 data-custmobile = "<?php echo $list['custmobile']; ?>"
                                                data-cust_state ="<?php echo $list['cust_state']; ?>"
                                                data-delivery_pincode ="<?php echo $list['delivery_pincode']; ?>"
                                                data-shop_id = "<?php echo $list['shop_id']; ?>"><i class="fa fa-product"></i> Add product</button>
                                                
                                          
                                            </td>
                                        </tr>
                                         <?php }
                                         }?>                                        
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

    <section class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                            <div class="col-md-12 table-responsive">
                                 <table class="table data-table stripe hover nowrap table-bordered"> 
                                     <thead>
                                         <tr>
                                             <th>#</th>
                                             <th>Image</th>
                                              <th class="no-sort">Order No</th>
                                               <th class="no-sort">Product Name</th>
                                                <th class="no-sort">Product Price</th>
                                              <th  class="no-sort">Image</th>
                                             <th class="no-sort">Name</th>

                                             <th class="no-sort">Email</th>
                                             <th class="no-sort">Mobile</th>
                                             <th class="no-sort">Total Sales</th>
                                             
                                             <th class="no-sort">Address</th>
                                            
                                             
                                             <th class="no-sort">Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php if(!empty($giftcustomer)){ $i=0;
                                             foreach($giftcustomer as $list){$i++; 
                                                 $path=(array)json_decode($list['path'],true);    ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                             <td><?php if(!empty($path)){ ?><img src="<?php echo file_url($path['0']);?>" alt='product_img' width='50px' height='50px'/><?php } ?></td>
                                            <td><?php echo $list['order_no']; ?></td>
                                            <td><?php echo $list['product_name']; ?></td>
                                            <td><?php echo $list['price']; ?></td>
                                           
                                            <td><?php echo $list['custname'];?></td>
                                            <td><?php echo $list['custemail'];?></td>
                                            <td><?php echo $list['custmobile'];?></td>
                                            <td>&#8377;<?php echo $list['final_total']; ?> </td>
                                            <td><?php echo $list['delivery_address']." , ".$list['delivery_district']." , ".$list['delivery_state']." - ".$list['delivery_pincode']; ?></td>
                                            <td>
                                            
                                             <button class="btn btn-sm btn-success">Deliver any Delivery Boy</button>
                                                
                                          
                                            </td>
                                        </tr>
                                         <?php }
                                         }?>                                        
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
   

<!-- modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center" style="font-weight: 700px; color: navyblue; text-align: center;" id="exampleModalLabel">Product Select</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
     <form method="post" action="<?php echo base_url('admin/masterkey/save_giftcustomer'); ?>"  enctype="multipart/form-data">
     <div class="modal-body">
         <input type="hidden" name="cust_id" id="cust_id">
         <input type="hidden" name="delivery_address" id="delivery_address">
         <input type="hidden" name="cust_state" id="cust_state">
         <input type="hidden" name="delivery_pincode" id="delivery_pincode">
         <input type="hidden" name="shop_id" id="shop_id">
         <input type="hidden" name="custmobile" id="custmobile">
         <input type="hidden" name="cust_district" id="cust_district">
        
                <select class="form-control" name="pid">   
                <?php if(!empty($productdata)){
            foreach ($productdata as $key => $value) { ?>
                    <option value="<?php echo $value['id']; ?>"><?php echo $value['product_name']; ?></option>
                   
                      <?php    }
         }  ?>
                </select>
              
        
         
     </div>
      <div class="modal-footer">
       
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      </form>

    </div>
  </div>
</div>
<!-- Modal -->
 <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
<script>
    
    $(document).ready(function(e) {
        $('.hoverable').mouseenter(function(){
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');                    
        }); 

        $('.hoverable').mouseleave(function(){
            $(this).popover('hide');
        });

       $('body').one('click','.delete',function(){
            var id = $(this).data('value');
            // alert(id);
            var prompt = confirm("Are you Sure you want to delete?");
            if(prompt){
                
                $.ajax({
                    url:"<?php echo base_url('adminpanel/masterkey/delete_userstatus'); ?>",
                    method:"POST",
                    data:{id:id},
                    success:function(data){
                        
                        if(data == 1){
                             swal("Deleted !", "You clicked the button!", "success");
                        }
                        else{
                            swal("Oops!", "Something Error!", "error");
                        }
                    }
                });
            }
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
  <script type="text/javascript">
   $(document).ready(function(){
      $('body').on('click','.ordergift',function(){
        $('#cust_id').val($(this).data('cust_id'));
        $('#delivery_address').val($(this).data('delivery_address'));
        $('#cust_state').val($(this).data('cust_state'));
        $('#delivery_pincode').val($(this).data('delivery_pincode'));
         $('#shop_id').val($(this).data('shop_id'));
          $('#cust_district').val($(this).data('cust_district'));
           $('#custmobile').val($(this).data('custmobile'));
          
       
      });
   });
 </script>
<script>
    $(document).ready(function(e) { 
        // var table=$('.data-table').DataTable({
        //     scrollCollapse: true,
        //     autoWidth: false,
        //     responsive: true,
        //     columnDefs: [{
        //         targets: "no-sort",
        //         orderable: false,
        //     }],
        //     "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        //     "language": {
        //         "info": "_START_-_END_ of _TOTAL_ entries",
        //         searchPlaceholder: "Search"
        //     },
        // });
        $('body').on('click','#upd_status',function(){
            var delivery_id=$('#delivery_id').val();
            var order_id=$('#order_id').val();
            // alert(delivery_id);
            $.ajax({
                    url: "<?php echo base_url('admin/sales/upd_ordstatus') ?>",
                    method: "POST",
                    data: {
                         delivery_id:delivery_id,order_id:order_id
                    },
                    dataType:"JSON",
                    success: function(data) {
                        console.log(data);
                         if(data=='0'){

                         }else{
                            location.reload();
                         }
                    }
               });
        }); 

              
    });
</script>



    
