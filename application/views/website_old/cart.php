<section class="">
      <div class="container-fluid">
        <div class="row">
        <?php //echo PRE;print_r($_SESSION);//unset($_SESSION['mycart']);?>          
            <section class="cart-page">
              <div class="container">
                <!---------------------------------- Response Msg ------------------------------------------->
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
                <!-------------------------------------End Of Response Msg --------------------------------------->
                <div class="row">
                  <div class="col-md-12">
                  <div class="card-items">
                    <div class="row">
                      <div class="col-md-9">
                        <div class="item-part">
                          <h5>My Cart(<?php echo $cart_total;?>)</h5><hr>
                          <?php $paytotal = 0; $pricetotal = 0;?>
                          <?php if(!empty($cartcontentlist)){
                            foreach($cartcontentlist as $key=>$clist){ 
                              $productdata = $clist['productdata'];
                              ?>
                          <div class="row">
                            <div class="col-md-3 mt-4">
                              <div class="pro-img">                                
                                <a href="<?php echo base_url("website/productDescription/$productdata[id]"); ?>">
                                  <img src="<?php $prodimg = json_decode($productdata['path']); echo base_url($prodimg); ?>" class="img-fluid" alt="product-image"></a>
                              </div>
                              <?php
                              //$login_status = $this->Master_model->checkcustomer_login();
		                          //if ($login_status) { ?>
                                <p style="text-align: center;">Quantity : <input type='text' class="reset_qty" value="<?php echo $clist['qty'];?>"  data-online_price="<?php echo $productdata['online_price']; ?>" data-mrp="<?php echo $productdata['mrp']; ?>" data-cartid = "<?php echo $clist['id'];?>" min="1" maxlength='2' placeholder="Enter Quantity" style="width:50px"/> </p>
                              <?php ///}else{ ?>
                                <p style="text-align: center;">Quantity : <?php echo $clist['qty'];?></p>
                              <?php //} ?>
                            </div>
                            <div class="col-md-4 mt-4 text-center product_price">
                              <p><b><?php echo $productdata['product_name'].'( '.$clist['attr_value_name'].' )'; ?></b></p>
                                <p style="margin-top: 30px;"><b>
                                  <?php if($productdata['mrp'] != $productdata['online_price']){?>
                                  <s class='text-danger'>₹<?php echo $this->amount->toDecimal($productdata['mrp']);?></s> <span class="text-success">₹<?php echo $this->amount->toDecimal($productdata['online_price']);?></span>
                                  <?php }else{?>
                                  <span class="text-success">₹<?php echo $this->amount->toDecimal($productdata['online_price']);?></span>
                                  <?php } ?>
                               
                                  </b>
                                </p>
                                <?php 
                                $pricetotal += $productdata['mrp']*$clist['qty'];
                                $paytotal += $productdata['online_price']*$clist['qty']+$productdata['delivery_charge'];
                                ?>                                
                            </div>
                            <div class="col-md-5 mt-4">
                              <h6><b>Product Description</b></h6><hr style="margin: 0; padding: 0;">
                              <p class="mt-1 mb-1"><?php echo $productdata['product_name']?></p>
                              <?php if(!empty($productdata['desp'])){?>
                              <p class="mt-1"><?php echo word_limiter(str_replace(".", "<br/>", $productdata['desp']),20,'...');?></p>
                              <?php } ?>
                              <div class="trash-icon">
                                <a href='<?php echo base_url("website/removeprod_cart/$key");?>'>
                                  <img src="<?php echo file_url("assets/images/delete.png") ?>" class="img-fluid" alt="delete" title="Remove Item">
                                </a>
                              </div>
                            </div>
                            <div class="clearfix"></div>
                          </div><hr style="margin-top: 10px;">
                          <?php }
                          }else{
                            echo 'Cart is Empty';
                          }?>
                          <div class="row mt-2">
                            <div class="col-md-6">
                            </div>
                            <div class="col-md-6 adj-order-btn">
                              <a href='<?php echo base_url('/');?>'><button class="btn btn-warning">Continue Shoping</button></a>
                              <a href='<?php echo base_url('website/checkout');?>'>
                                <button class='btn btn-success'> Proceed To Checkout </button>
                              </a>
                            </div>
                            <div class="clearfix"></div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="price-part">
                          <h5>Price Details</h5><hr>
                          <div class="row">
                            <div class="col-7">
                              <p class="adj-font">Price (<?php echo $cart_total;?> Items)</p>
                            </div>
                            <div class="col-5">
                              <p class="adj-font" style="text-align: right;">₹<?php echo $this->amount->toDecimal($pricetotal);?></p>
                            </div>
                            <div class="clearfix"></div>
                          </div><hr>

                          <div class="row">
                            <div class="col-7">
                              <p class="adj-font">Saving Amount</p>
                            </div>
                            <div class="col-5">
                              <p class="adj-font text-danger" style="text-align:right;font-weight:400">
                              <?php $diff_total = $pricetotal-$paytotal;?>
                              ₹<?php echo $this->amount->toDecimal($diff_total);?> </p>
                            </div>
                            <div class="clearfix"></div>
                          </div><hr>
                          <div class="row">
                            <div class="col-7">
                              <p class="adj-font">Delivery Charge</p>
                            </div>
                            <div class="col-5">
                              <p class="adj-font text-success" style="text-align:right;font-weight:400">
                             
                              ₹<?php echo $this->amount->toDecimal($productdata['delivery_charge']);?> </p>
                            </div>
                            <div class="clearfix"></div>
                          </div><hr>
                          <div class="row">
                            <div class="col-7">
                              <p class="adj-font">Pay Amount</p>
                            </div>
                            <div class="col-5">
                              <p class="adj-font text-success" style="text-align:right;font-weight:400">₹<?php echo $this->amount->toDecimal($paytotal);?></p>
                            </div> 
                            <div class="clearfix"></div>
                          </div><hr>
                        </div>
                      </div>
                      <div class="clearfix"></div>
                    </div>
                  </div>
                </div>
                </div>
              </div>
            </section>
                    
        </div>
      </div>
    </section>

    
    
    <?php include 'bottom_section.php'; ?>
    <script>
      setTimeout(function() {
		    $('#msgpopup').click();
	    },5000);     
    </script>
    <script>
      $('.reset_qty').keydown(function(e){
        var number = $(this).val();
        if((e.which >= 48 && e.which <=57) || (e.which >= 96 && e.which <= 105)){
          
        }else if(e.which == 8 || e.which == 46 || e.which == 13|| e.which == 37|| e.which == 39 ){
     
        }else{
          e.preventDefault();     
        }
      });
      $('.reset_qty').keyup(function(e){
        
        var qty = Number($(this).val());
        var online_price = Number($(this).data('online_price'));
        var mrp = Number($(this).data('mrp'));
        var cartid = Number($(this).data('cartid'));

        if(qty == 0 || isNaN(qty)){
          qty = 1;
        }
        //console.log(qty,offer_price,price,cartid);
        if(e.which != 8){
          $.ajax({
            url:"<?php echo base_url('website/update_cart_qty');?>",
            method:"POST",
            data:{qty:qty,online_price:online_price,mrp:mrp,cartid:cartid},
            success:function(data){  
            
              if(data){
                location.reload();
              }         				                                                        
            }
          });
        }
        
        
      });
    </script>
  </body>
</html>