
 <section class="profile">  
    <style>       
        .delivery-status .col-3 p{
            text-align: center;
            width:100%;            
        }
    </style>
    <div class="container-fluid">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10 p-3">
            <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous"> -->
          
            <?php 
                $popup="d-none";
                $msg=$pstatus=$picon='';
                if($this->session->flashdata('request_msg')!==NULL){
                $msg=$this->session->flashdata('request_msg');
                $pstatus="success";
                $picon="check";
                $popup="";
                }
                if($this->session->flashdata('request_err_msg')!==NULL){
                $msg=$this->session->flashdata('request_err_msg');
                $pstatus="danger";
                $picon="exclamation";
                $popup="";
                }
            ?>
            <div class="alert alert-<?php echo $pstatus ?> alert-dismissible msg-popup <?php echo $popup ?>">
            <button type="button" id='msgpopup' class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fa fa-<?php echo $picon ?>"></i>
            <?php echo $msg; ?>
            </div>
            <!-- -------------------------------- End Response Msg ------------------------------------------->      
            <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous"> -->
            <h3>My Orders</h3><hr/>   
            <div class="container">
            
            <div class="row mt-3">                
                <div class="col-md-12" id="accordion">

                    <?php $total = 0; if(!empty($cartcontentlist)){ $i=0; 
                        foreach($cartcontentlist as $key=>$clist){ $i++;$subtotal = 0;
                          
                            
                        ?>

                        <div class="card" style="height:auto">
                            <div class="card-header" data-toggle="collapse" href="#collapse_<?php echo $i;?>">
                                <div class="row">
                                  
                                    <div class="col-12 col-md-6 pt-3">
                                        <h5><?php echo $clist['p_productname'];?></h5>
                                        <p class='mb-0'>Order No - <b><?php echo $clist['order_no'];?></b></p>
                                        <p>Total Paid Price : 
                                        <b>Rs.<?php echo $this->amount->toDecimal($clist['order_total']);?> (including Delivery Charge)</b>
                                        <p>Payment Method : <b><?php 
                                        if($clist['payment_method']==0){ echo "C.O.D(Cash On Delivery)"; }
                                          elseif($clist['payment_method']==1){
                                          echo "Online"; }
                                          else{ 
                                             echo $clist['wallet']; }
                                        ?></b></p>
                                        <p>Payment Status : <b>
                                        <?php if($clist['payment_status']==0){ 
                                           
                                           echo '<span class="text-danger">Pending..<i class="fa fa-info"></i></span>'; 
                                        }
                                       elseif($clist['payment_status']==1){ 
                                            echo '<span class="text-success">Success <i class="fa fa-tick"></i></span>';
                                       }
                                       else{ echo $clist['wallet']; } ?></b></p> 
                                        <p><b>                                    
                                        <?php if(!empty($clist['wallet']) && $clist['wallet'] != '0.00'){
                                            echo $clist['wallet']."(wallet coins)";
                                        }?>
                                        <?php if(!empty($clist['promocode']) && $clist['promocode'] != '-'){
                                            echo  $clist['promocode']."(promocode)";
                                         }?>
                                        </b></p>
                                        
                                    </div>
                                    <div class='col-12 col-md-3 pt-3'>
                                        <p class='p-3 show_status'>
                                            <b>
                                                <?php if($clist['delivery_status'] == '1'){
                                                    echo 'ORDER PLACED <br/><sub class="text-danger">(Step-1)</sub>';
                                                }elseif($clist['delivery_status'] == '2'){
                                                    echo 'ORDER DISPATCHED <br/><sub class="text-warning">(Step-2)</sub>';
                                                }elseif($clist['delivery_status'] == '3'){
                                                    echo 'OUT FOR DELIVERY <br/><sub class="text-info">(Step-3)</sub>';
                                                }
                                                elseif($clist['delivery_status'] == '4'){
                                                    echo 'ORDER DELIVERED <br/><sub class="text-success">(Step-4)</sub>';
                                               }?>
                                            </b><br>
                                            <?php echo date('d/M/y',strtotime($clist['added_on'])); ?>
                                        </p>
                                    </div>
                                </div>                                
                            </div>
                            <div id="collapse_<?php echo $i;?>" class="collapse" data-parent="#accordion">
                                <div class="card-body" >
                                <?php 
                                   
                                    $orderdetails=$this->Website_model->getorder_detail(array('t1.order_id'=>$clist['id'],'t1.status'=>'1'), 'all');
                        //  print_r($orderdetails);
                                    foreach ($orderdetails as $key => $detail) {

                                         
                                    ?>
                                     <div class="row">
                                   
                                    <div class="col-12 col-md-3 pt-3">
                                        <img src="<?php $imgs = json_decode($detail['image']); echo base_url($imgs[0]);?>" alt='product_image' width='50%'/>                                            
                                    </div>
                                    <div class="col-12 col-md-6 pt-3">
                                        <h5><?php echo $detail['pcode'];?></h5>
                                        <h5><?php echo $detail['product_name'];?></h5>
                                        <p>Qty: <b><?php echo $detail['quantity'];?></b></p>
                                        <p>Price(Per Pcs.) : 
                                        <b>Rs.<?php echo $this->amount->toDecimal($detail['price']);?></b>                                    
                                        </p> 
                                        <!-- <p>Delivery Charge : 
                                        <b>Rs.<php echo $this->amount->toDecimal($detail['price']);?></b>                                     -->
                                        </p>   
                                    </div>
                                     </div><hr>
                                     <?php } if(date('Y-m-d')==date('Y-m-d',strtotime($clist['added_on']))){ ?>
                                      <a href="<?php echo base_url("website/cancel_order/").md5($clist['id']); ?>" class="btn btn-sm btn-danger">&nbsp;&nbsp; Cance Order</a>  
                                     <?php } ?>
                                     <?php  if($clist['delivery_status'] == '1'){  ?>
                                     <!-- <button class="btn btn-sm btn-primary  returnexchange" style="float: right;" data-toggle="modal" data-target="#exampleModal" data-cust_id="<?php echo $clist['cust_id']; ?>" data-shop_id= "<?php echo $clist['shop_id']; ?>" data-id="<?php echo $clist['id']; ?>">Return & Exchange</button> -->
                                 <?php } ?>

                                   
                                </div>
                            </div>
                        </div><br/>
                    <?php 
                    }
                  
                    }?>    
                </div>                  
            </div>  
                </div>      
        </div>
        <div class="col-md-1"></div>
    </div>

    </div>
</section>







    <script type="text/javascript">
//    $(document).ready(function(){
//       $('body').on('click','.returnexchange',function(){
//         $('#id').val($(this).data('id'));
//         $('#cust_id').val($(this).data('cust_id'));
//         $('#shop_id').val($(this).data('shop_id'));
       
//       });
//    });
 </script>
  <!-- </body>
</html> -->
<!-- Modal -->
<div class="modal fade" id="" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="font-weight: 700px; color: navyblue; text-align: center;">Return & Exchange</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="post" action="<?php echo base_url('website/savereturn'); ?>"  enctype="multipart/form-data">
      <div class="modal-body">
        <input type="hidden" name="cust_id" id="cust_id">
        <input type="hidden" name="shop_id" id="shop_id">
        <input type="hidden" name="id" id="id">
        <input type="text" name="return_reason" class="form-control" placeholder="Enter The Return and Reason"> <br>
         <input type="text" name="bank_name" class="form-control" placeholder="Enter The Bank Name"> <br>
          <input type="number" name="account_no" class="form-control" placeholder="Enter The Accountno"> <br>
           <input type="text" name="ifsc" class="form-control" placeholder="Enter The IFSC"> <br>
        <input type="file" name="return_image" class="form-control">       
      </div>
      <div class="modal-footer">
       
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div> 
<?php include 'bottom_section2.php'; ?>