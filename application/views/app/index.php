

    <section class="banner">
      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-pause="false">
        <ol class="carousel-indicators">
          <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
           <div class="carousel-item active"><a href="#"><img src="<?php echo file_url('assets/website/images/slider/ban2.jpg'); ?>" class="d-block w-100" alt="ban1"></a></div>
           <div class="carousel-item"><a href="#"><img src="<?php echo file_url('assets/website/images/slider/ban3.jpg'); ?>" class="d-block w-100" alt="ban3"></a></div>
           <div class="carousel-item"><a href="#"><img src="<?php echo file_url('assets/website/images/slider/ban4.jpg'); ?>" class="d-block w-100" alt="ban4"></a></div>
         </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>
    </section>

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
    <!---------------------------------- End Response Msg ------------------------------------------->    
   <!-- <section class="HomeProducts">
      <div class="container">      
        <div class="ProdcutSectionWrap someref">

          <div class="row">
            <div class="col-lg-10"><h2 class="h2align">Top Products</h2></div>
            <div class="col-lg-2">
              <div class="MoreButton">
                 <a href="<?php //echo base_url("/cat/$category[catslug]");?>" class="btn btn-primary">Show More</a> 
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="col-lg-12"><hr></div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="owl-carousel owl-theme IndexBoosters FilterProducts">                
                <?php 
                if(!empty($topproducts)){ $locate_session = $this->session->location_session; $someflag = false;                
                
                foreach($topproducts as $plist){ 
                  if(!empty($plist['location_id'])){
                  $avail_location = json_decode($plist['location_id']);
                  if(in_array($locate_session['id'],$avail_location)){ $someflag = true;}else{$someflag = false;}
                  $encodeprodid = md5($plist['id']);?>
                <div class="item">
                  <?php if($someflag == true){?>
                  <div class="ProductWrap">
                    <?php if($plist['discount'] != 0){?>
                    <div class="offtag"><?php echo $plist['discount'].'% Off';?></div>
                    <?php } ?>
                    <a href="#<?php $encodeprodid = md5($plist['id']); //echo base_url("/product/$encodeprodid");?>"><img src="<?php echo file_url("$plist[path]"); ?>" alt="<?php echo $plist['product_name'];?>" title='<?php echo $plist['product_name'];?>' height="150px"></a>
                    <a href="#<?php $encodeprodid = md5($plist['id']); //echo base_url("/product/$encodeprodid");?>"><div class="ProductDesc"><?php echo $plist['product_name'];?></div></a>
                    <div class="ProductWeight">                      
                        <?php if(isset($topproduct_variant[$plist['id']]) && (count($topproduct_variant[$plist['id']]) > 1 )){
                      echo form_dropdown(array('name'=>'variant_id','class'=>'variantid variant_select select_box'),$topproduct_variant[$plist['id']],array($plist['variant_id'])); 
                        }else{
                          echo $plist['variantname'];
                        }?>
                    </div>  
                    <div class="ProductPrice" style='font-size:0.8rem'>
                    <?php if($plist['variant_price'] != $plist['variant_offerprice']){?>
                    MRP : <s>₹<?php echo $this->amount->toDecimal($plist['variant_price'],true);?></s> ₹<?php echo $this->amount->toDecimal($plist['variant_offerprice'],true);?>
                    <?php }else{ ?>
                    MRP : ₹<?php echo $this->amount->toDecimal($plist['variant_offerprice'],true);?>
                    <?php } ?>
                    </div>
                    <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> In Stock</span><span>&times; Out of Stock</span></div>
                    <div class="AddCart" >
                      <form action="<?php echo '#';//base_url('website/save_tocart');?>" method="post">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <button type="button" class="input-group-text">Qty.</button>
                          </div>
                          <input type="number" name="quantity" placeholder="1" min='1' value='1' max='20' class="QtIn">
                          <input type="hidden" name="prodid" class='prodid' value='<?php echo $plist['id'];?>'>                          
                          <div class="input-group-append">
                            <button type="button" class="btn btn-light input-group-text AddCartBtn"><span><img src="<?php echo file_url('assets/website/images/add-cart.svg'); ?>" alt="Add Cart"></span> Add</button>
                          </div>
                        </div>
                      </form>
                    </div> 
                  </div>
                  <?php }else{?>
                  <div class="ProductWrap seg-disabled">
                    <a href="#"><img src="<?php echo file_url("$plist[path]"); ?>" alt="<?php echo $plist['product_name'];?>" title='<?php echo $plist['product_name'];?>'  height="150px"></a>
                    <a href="#"><div class="ProductDesc"><?php echo $plist['product_name'];?></div></a>
                    <div class="ProductWeight">
                      <?php if(isset($topproduct_variant[$plist['id']])){
                        echo form_dropdown(array('name'=>'variant_id','class'=>'variant_select select_box'),$topproduct_variant[$plist['id']],array($plist['variant_id'])); 
                      }else{
                        echo $plist['variantname'];
                      }?>
                    </div>
                    <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['variant_price'],false);?></s> ₹<?php echo $this->amount->toDecimal($plist['variant_offerprice'],true);?></div>
                    <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> &times; Out of Stock</span></div>
                    <div class="AddCart">
                      <p class='mb-1'>Currently Not Available In Your Location !!</p>
                    </div>
                  </div>
                  <?php } ?>
                </div>

                <?php }
                    }
                  } ?>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-10"><h2 class="h2align">Great Deals</h2></div>
            <div class="col-lg-2">
              <div class="MoreButton">
                 <a href="<?php //echo base_url("/cat/$category[catslug]");?>" class="btn btn-primary">Show More</a> 
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="col-lg-12"><hr></div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="owl-carousel owl-theme IndexBoosters FilterProducts">                
                <?php 
                if(!empty($discountproduct)){ $locate_session = $this->session->location_session; $someflag = false;                
                
                foreach($discountproduct as $plist){ 
                  if(!empty($plist['location_id'])){
                  $avail_location = json_decode($plist['location_id']);
                  if(in_array($locate_session['id'],$avail_location)){ $someflag = true;}else{$someflag = false;}
                  $encodeprodid = md5($plist['id']);?>
                <div class="item">
                  <?php if($someflag == true){?>
                  <div class="ProductWrap ">
                    <div class="offtag"><?php echo $plist['discount'].'% Off';?></div>
                    <a href="#<?php $encodeprodid = md5($plist['id']); //echo base_url("/product/$encodeprodid");?>"><img src="<?php echo file_url("$plist[path]"); ?>" alt="<?php echo $plist['product_name'];?>" title='<?php echo $plist['product_name'];?>' height="150px"></a>
                    <a href="#<?php $encodeprodid = md5($plist['id']); //echo base_url("/product/$encodeprodid");?>"><div class="ProductDesc"><?php echo $plist['product_name'];?></div></a>
                    <div class="ProductWeight">
                      <?php if(isset($discount_variant[$plist['id']]) && (count($discount_variant[$plist['id']]) > 1 )){
                        echo form_dropdown(array('name'=>'variant_id','class'=>'variantid variant_select select_box'),$discount_variant[$plist['id']],array($plist['variant_id'])); 
                      }else{
                        echo $plist['variantname'];
                      }?>
                    </div>    
                    <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['variant_price'],true);?></s> ₹<?php echo $this->amount->toDecimal($plist['variant_offerprice'],true);?></div>
                    <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> In Stock</span><span>&times; Out of Stock</span></div>
                    <div class="AddCart" >
                      <form action="<?php echo '#';//base_url('website/save_tocart');?>" method="post">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <button type="button" class="input-group-text">Qty.</button>
                          </div>
                          <input type="number" name="quantity" placeholder="1" min='1' value='1' max='20' class="QtIn">
                          <input type="hidden" name="prodid" class='prodid' value='<?php echo $plist['id'];?>'>
                           <input type="hidden" name="variantid" class='variantid' value='<?php //echo $plist['variant_id'];?>'> 
                          <div class="input-group-append">
                            <button type="button" class="btn btn-light input-group-text AddCartBtn"><span><img src="<?php echo file_url('assets/website/images/add-cart.svg'); ?>" alt="Add Cart"></span> Add</button>
                          </div>
                        </div>
                      </form>
                    </div> 
                  </div>
                  <?php }else{?>
                  <div class="ProductWrap seg-disabled ">
                    <a href="#"><img src="<?php echo file_url("$plist[path]"); ?>" alt="<?php echo $plist['product_name'];?>" title='<?php echo $plist['product_name'];?>'  height="150px"></a>
                    <a href="#"><div class="ProductDesc"><?php echo $plist['product_name'];?></div></a>
                    <div class="ProductWeight">
                      <?php if(isset($discount_variant[$plist['id']])){
                        echo form_dropdown(array('name'=>'variant_id','class'=>'variant_select select_box'),$discount_variant[$plist['id']],array($plist['variant_id'])); 
                      }else{
                        echo $plist['variantname'];
                      }?>
                    </div>
                    <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['variant_price'],false);?></s> ₹<?php echo $this->amount->toDecimal($plist['variant_offerprice'],true);?></div>
                    <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> &times; Out of Stock</span></div>
                    <div class="AddCart">
                      <p class='mb-1'>Currently Not Available In Your Location !!</p>
                    </div>
                  </div>
                  <?php } ?>
                </div>
                <?php } } } ?>
              </div>
            </div>
          </div>         
        </div>
      </div>
    </section> -->
    <section class="DailyItems">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="row">
              <div class="col-lg-10"><h2 class="h2align">Category</h2></div>
              <div class="col-lg-2">
                <div class="MoreButton">
                  <!-- <a href="<?php //echo base_url("/cat/$category[catslug]");?>" class="btn btn-primary">Show More</a> -->
                </div>
              </div>
              <div class="clearfix"></div>
              <div class="col-lg-12"><hr></div>
            </div>
            <div class="row">
              <?php 
              if (!empty($categorydata)) { 
                $i = 0;
                foreach ($categorydata as $cat) { ?>
                    <div class="col-6 col-sm-6 col-md-3 p-1">
                      <div class="productItem">
                        <a href="<?php echo base_url('cat/'.$cat['slug']); ?>"><img src="<?php echo file_url($cat['image_path']); ?>" alt="<?php echo $cat['name']; ?>" title="<?php echo $cat['name']; ?>"></a>
                        <div class="productName">
                          <h3 class='font-responsive'><a href='<?php echo base_url('cat/'.$cat['slug']); ?>'><?php echo $cat['name']; ?></a></h3>
                        </div>
                      </div>
                    </div>
              <?php } } ?>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- <section class="DailyItems">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="row">
              <div class="col-lg-10"><h2 class="h2align">Our Range</h2></div>
              <div class="col-lg-2">
                <div class="MoreButton">
                </div>
              </div>
              <div class="clearfix"></div>
              <div class="col-lg-12"><hr></div>
            </div>
            <div class="owl-carousel owl-theme">
    <?php if (!empty($subcategorydata)) { 
                $i = 0;
                foreach ($subcategorydata as $subcat) { ?>
                 <div class="item"> 
                 <div class="productItem">
                        <a href="<?php echo base_url('cat/'.$subcat['slug']); ?>"><img src="<?php echo file_url($subcat['image_path']); ?>" alt="<?php echo $subcat['name']; ?>" title="<?php echo $subcat['name']; ?>"></a>
                        <div class="productName">
                          <h3 class='font-responsive'><a href='<?php echo base_url('cat/'.$subcat['slug']); ?>'><?php echo $subcat['name']; ?></a></h3>
                        </div>
                      </div></div>
                
              <?php } } ?>
        </div>
          </div>
        </div>
      </div>
    </section> -->
    <?php include 'bottom_section.php' ;?>
    <script>
      $(document).ready(function(){
        $('body').on('click','.AddCartBtn',function(){
           var qty = $(this).closest('.ProductWrap').find('.QtIn').val();
           var prod = $(this).closest('.ProductWrap').find('.prodid').val();
           var variantid = $(this).closest('.ProductWrap').find('.variantid').val();
		  //console.log(qty,prod,variantid);
           $.ajax({
              type:"POST",
              url:"<?php echo base_url("website/save_tocart"); ?>",
              data:{qty:qty,prod:prod,vid:variantid},
              success: function(data){
                  retun = JSON.parse(data);
                  $('body .cartItem .count').text(retun.count);
				  location.reload();
              }
           });
         });
         $('.owl-carousel').owlCarousel({
            loop:false,
            margin:10,
            nav:false,
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:3
                },
                1000:{
                    items:5
                }
            }
        });

      });
    </script>
  </body>
</html>
