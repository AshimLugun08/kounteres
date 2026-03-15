<style>
  .zoom {
    padding: 100px ;
    transition: transform .2s;
    /* Animation */

    margin: 0 auto;
  }

  .zoom:hover {
    transform: scale(1.5);
    /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */

  }
 .disc li{
  list-style: square;
   list-style-image: url(<?php echo base_url('assets/images/a1.png'); ?>);
   
                  
}

</style>
<style>
* {box-sizing: border-box;}

.img-zoom-container {
  position: relative;
}

.img-zoom-lens {
  position: absolute;
  border: 1px solid #d4d4d4;
  /*set the size of the lens:*/
  width: 40px;
  height: 40px;
}

.img-zoom-result {
  border: 1px solid #d4d4d4;
  /*set the size of the result div:*/
  width: 500px;
  height: 300px;
}
/*div #myresult{ display: none; }
div:hover #myresult{ display: block; }*/
</style>
<script>
function imageZoom(imgID, resultID) {
  var img, lens, result, cx, cy;
  img = document.getElementById(imgID);
  result = document.getElementById(resultID);
  /*create lens:*/
  lens = document.createElement("DIV");
  lens.setAttribute("class", "img-zoom-lens");
  /*insert lens:*/
  img.parentElement.insertBefore(lens, img);
  /*calculate the ratio between result DIV and lens:*/
  cx = result.offsetWidth / lens.offsetWidth;
  cy = result.offsetHeight / lens.offsetHeight;
  /*set background properties for the result DIV:*/
  result.style.backgroundImage = "url('" + img.src + "')";
  result.style.backgroundSize = (img.width * cx) + "px " + (img.height * cy) + "px";
  /*execute a function when someone moves the cursor over the image, or the lens:*/
  lens.addEventListener("mousemove", moveLens);
  img.addEventListener("mousemove", moveLens);
  /*and also for touch screens:*/
  lens.addEventListener("touchmove", moveLens);
  img.addEventListener("touchmove", moveLens);
  function moveLens(e) {
    var pos, x, y;
    /*prevent any other actions that may occur when moving over the image:*/
    e.preventDefault();
    /*get the cursor's x and y positions:*/
    pos = getCursorPos(e);
    /*calculate the position of the lens:*/
    x = pos.x - (lens.offsetWidth / 2);
    y = pos.y - (lens.offsetHeight / 2);
    /*prevent the lens from being positioned outside the image:*/
    if (x > img.width - lens.offsetWidth) {x = img.width - lens.offsetWidth;}
    if (x < 0) {x = 0;}
    if (y > img.height - lens.offsetHeight) {y = img.height - lens.offsetHeight;}
    if (y < 0) {y = 0;}
    /*set the position of the lens:*/
    lens.style.left = x + "px";
    lens.style.top = y + "px";
    /*display what the lens "sees":*/
    result.style.backgroundPosition = "-" + (x * cx) + "px -" + (y * cy) + "px";
  }
  function getCursorPos(e) {
    var a, x = 0, y = 0;
    e = e || window.event;
    /*get the x and y positions of the image:*/
    a = img.getBoundingClientRect();
    /*calculate the cursor's x and y coordinates, relative to the image:*/
    x = e.pageX - a.left;
    y = e.pageY - a.top;
    /*consider any page scrolling:*/
    x = x - window.pageXOffset;
    y = y - window.pageYOffset;
    return {x : x, y : y};
  }
}
</script>

<section class="">
  <?php //echo PRE;print_r($_SESSION); ?>
  <div class="container-fluid">
    <div class="row" style='background-color:#f9eeb8;'>
      <!---------------------------------- Response Msg ------------------------------------------->
      <?php
      $popup = "d-none";
      $msg = $pstatus = $picon = '';
      if ($this->session->flashdata('request_msg') !== NULL) {
        $msg = $this->session->flashdata('request_msg');
        $pstatus = "success";
        $picon = "check";
        $popup = "";
      }
      if ($this->session->flashdata('request_err_msg') !== NULL) {
        $msg = $this->session->flashdata('request_err_msg');
        $pstatus = "";
        $picon = "";
        $popup = "";
      }
      ?>
      <div class="alert alert-<?php echo $pstatus ?> alert-dismissible msg-popup <?php echo $popup ?>">
        <button type="button" id='msgpopup' class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="icon fa fa-<?php echo $picon ?>"></i>
        <?php echo $msg; ?>
      </div>
      <section class="product-description">

        <div class="container">
          <div class="row">
            <?php if (!empty($productdata)) {
              //echo PRE;print_r($productdata);die;
            ?>
              <div class="col-md-6">
                <div class="description-left">
                  <section class="banner" id="primary_banner">
                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-pause="false">
                      <div class="carousel-inner">
                        <?php
                          $prod_img=json_decode($productdata['path']); 
                          // print_r($productdata['path']);die;
                        if(!empty($prod_img)) {
                          $i=0;foreach($prod_img as $img){$i++;
                        ?>

                            <div class="carousel-item <?php if($i==1){ echo "active"; } ?> img-zoom-container"><a href="" data-toggle="modal" data-target="#examplModal">
                                <img id="" src="<?php echo file_url($img) ?>" class="img-fluid zoom_01" alt="image">
                               </a>
                              <!-- <div id="myresult" class="img-zoom-result"></div> -->
                              </div>
                              
                        <?php }
                        } ?>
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
                </div>
              </div>
              <div class="col-md-6">
                <div class="description-right">
                  <h4><?php echo $productdata['product_name'] ?></h4>
                  <?php if($prodvariants['online_price'] < $prodvariants['mrp']){ $disc=round((($prodvariants['mrp']-$prodvariants['online_price'])/$prodvariants['mrp'])*100)?>
                    <div class="ItemPrice">
                      ₹<input id="online_price" disabled value="<?php echo $prodvariants['online_price']; ?>"><br>
                      <sup>MRP<s> ₹<input id="mrp" disabled value="<?php echo  $prodvariants['mrp']; ?>"></s>
                        <span><input id="online_disc" disabled value="<?php echo $disc; ?>">% Off</span></sup>
                    </div>
                  <?php } else { ?>
                    <div class="ItemPrice">₹ <input id="online_price" disabled value="<?php echo $prodvariants['online_price']; ?>"> </div>
                  <?php } ?>
                  <div class="ItemOptions">
                    <div class="PackSizes mb-4">
                      <div class="row">
                          
                        <!-- <div class="col-sm-2 col-md-2 col-lg-2"> -->
                        <?php
                        $array_attr_id = json_decode($prodvariants['attr_id'], true);
                        $array_attr_value = json_decode($prodvariants['attr_value'], true);
                        $array_attr_name = $prodvariants['attridname'];
                        $attrvalue_data = $attributevalue_name = array();
                        if (!empty($array_attr_id)) {
                          foreach ($array_attr_id as $key => $attr_id) {
                          //print_r($array_attr_id);
                            $currentattrname = $array_attr_name[$key];
                            $currentvalues = $array_attr_value[$key];  ?>
                            <div class="col-12">
                              <div class="PackSizeHeading"><?= ucfirst($currentattrname); ?></div>
                              <ul class="variants list-group list-group-horizontal">
                                <?php if (!empty($currentvalues)) {
                                  $i = 0;
                                  foreach ($currentvalues as $values_id) {
                                    $i++; ?>

                                    <?php $attrvalue_data = $this->Website_model->getall_attributevalue(array('status' => '1', 'id' => $values_id), 'single'); ?>

                                    <a href="#" <?php if ($i == '1') {
                                                  echo "class='ActivePack'";
                                                } ?> style="padding:4px;">
                                      <!-- <li class="attrval pricechange boxcheck list-group-item"> -->
                                        <?php echo $attrvalue_data['name']; ?>
                                       <!-- </li> -->
                                      <input type="hidden" class="attr_value" name="attr_value[]" value="<?php echo $values_id ?>">
                                      <input type="hidden" id="pid" value="<?php echo $productdata['id']; ?>">
                                      <input type="hidden" class="attr_value_name" name="attr_value_name[]" value="<?php echo $attrvalue_data['name']; ?>">
                                    </a>
                            <?php } }
                                echo "</ul></div>";
                              }
                            } ?>
                            </div>
                      </div>
                      <input type="hidden" name="shop_id" id="shop_id" value="<?php echo $shop_id; ?>">
                      <!-- <input type="hidden" name="role" id="role" value="<?php echo $role; ?>"> -->
                      <input type="hidden" name="chekpincode" id="pincode" maxlength="6" minlength="6" class="form-control-sm" placeholder="Enter Pincode">&nbsp;<button class="btn btn-sm btn-success m-1" style="display:none" id="checkpin">check</button>
                      <p style="display:none" ><i id="pinmsg" class=""></i></p>
                      <p style="display:none" id="delivery"></p>
                      <p id="charge" style="font-weight: 700;">Delivery Charge:<span style="font-weight:300"><b> ₹<?php echo $productdata['delivery_charge']; ?></b></span></p>
                      <ul class="disc">
  <li>Delivery Free on @Purchase of ₹<?php echo $deliveryfreeon['amount'] ?></li>
    <!-- <li>delivery within 5 to 7 days</li> -->
  
</ul>
                      <div class="btn-cart">
                        <!-- action="<?php //echo base_url('website/save_tocart'); ?>" method="POST" -->
                        <form >
                          <input type="hidden" name="quantity" placeholder="1" min='1' value='1' max='20' class="QtIn">
                          
                          <input type="hidden" name="prod_id" class='prod_id' value='<?php echo $productdata['id']; ?>'>
                          <input type="hidden" name="shopid" class='shopid' value='<?php echo $productdata['shop_id']; ?>'>
                          <input type="hidden" name="attr_id" class='attr_id' value="<?php echo $attrvalue_data['attr_id']; ?>">
                          <button class="btn btn-success AddCartBtn" >Add To Cart</button>&nbsp;&nbsp;<button class="btn btn-warning BuyNowBtn" >Buy Now</button>&nbsp;&nbsp;
                          <!-- <button class="btn btn-warning wishlist" >Wishlist</button> -->
                        </form>
                      </div>
                      <h4 style="margin-top: 15px;">Product Description</h4>
                      <hr style="margin:0; padding: 0;">
                      <p style="margin-top: 10px;"><?php echo $productdata['desp'];  ?></p>
                      <a href="<?php echo base_url('website/return_refund'); ?>"> <h4 style="margin-top: 15px; color: black;">Return And Refund Policy</h4></a>
                      <hr style="margin:0; padding: 0;">
         <br>            
<ul class="disc">
  <li><?php echo $deliverywithin['description'] ?></li>
    <!-- <li>delivery within 5 to 7 days</li> -->
  
</ul>

                    </div>
                  </div>
                  <div class="clearfix"></div>
                <?php } ?>
                </div>
              </div>
      </section>
    </div>
  </div>
  
</section>
      <div class="row justify-content-center" style="background-color: #ff8d226e;">
        <!-- <div class="col-md-6"> -->

        <!-- </div> -->
        <?php $review = $this->db->order_by('created_at', 'DESC')->get_where('rating', array('product_id' => $productdata['id'],'status'=>2))->result(); ?>
        <div class="col-md-6">
          <form action="<?= base_url('website/rating') ?>" method="POST">
            <div class="con">
              <h3 style="margin-top : 80px; color: green;">Rate our product :-</h3>
              <i class="fa fa-star stari" data-st="1" aria-hidden="true" id="st1"></i>
              <i class="fa fa-star stari" data-st="2" aria-hidden="true" id="st2"></i>
              <i class="fa fa-star stari" data-st="3" aria-hidden="true" id="st3"></i>
              <i class="fa fa-star stari" data-st="4" aria-hidden="true" id="st4"></i>
              <i class="fa fa-star stari" data-st="5" aria-hidden="true" id="st5"></i>
              <input type="hidden" name="rate" value="" id="rate">
              <input type="hidden" name="url" value="<?= current_url() ?>">
              <input type="hidden" name="product_id" value="<?= $productdata['id'] ?>">
              <div class="col-md-12">
                <textarea class="form-control shadow p-3 mb-1 bg-white rounded" name="comment" placeholder="Enter Your Comment"></textarea>
                <button type="submit" class="btn btn-sm btn-primary" style="float:right" >Send</button><br>
              </div>

            </div>
          </form>
          <!-- <div class="row"> -->
          <?php if (!empty($review)) { ?>
            <h4>Reviews : </h4>
            <?php $i = 1;
            foreach ($review as $rev) {
              if ($rev->rate == 1) {
                $cl = 'text-danger';
              } elseif ($rev->rate == 2) {
                $cl = 'text-warning';
              } else {
                $cl = 'text-success';
              }  ?>
              <p style="font-weight: 700; color: darkblue;">Customer Name: <?php echo $rev->name; ?></p>
         <?php     for ($i = 1; $i <= $rev->rate; $i++) {
            ?> 
              <i class="fa fa-star <?= $cl ?>" aria-hidden="true"></i> 
              <?php } ?>
              <!-- </div> -->
              <spn class="ml-1"><?php echo $this->Website_model->time_elapsed_string($rev->created_at) ?></spn>
              <div classs="card shadow p-3 mb-5 bg-white rounded" style="background-color: pink;border-radius:15px">
                <div class="col-md-6 p-1 mt-1">
                  <p><?= $rev->comment ?></p>
                </div>


              </div>
          <?php }
          } ?>

        </div>
      </div>
<style>
  .disphide {
    display: none;
  }
</style>
<?php include 'bottom_section.php'; ?>
<script>
  $(document).ready(function() {
    $("#st1").click(function() {
      $(".fa-star").css("color", "black");
      $("#st1").css("color", "#d63384");
      var dt = $(this).data('st');
      $('#rate').val(dt)
    });
    $("#st2").click(function() {
      $(".fa-star").css("color", "black");
      $("#st1, #st2").css("color", "#d63384");
      var dt = $(this).data('st');
      $('#rate').val(dt)
    });
    $("#st3").click(function() {
      $(".fa-star").css("color", "black")
      $("#st1, #st2, #st3").css("color", "#d63384");
      var dt = $(this).data('st');
      $('#rate').val(dt)
    });
    $("#st4").click(function() {
      $(".fa-star").css("color", "black");
      $("#st1, #st2, #st3, #st4").css("color", "#d63384");
      var dt = $(this).data('st');
      $('#rate').val(dt)
    });
    $("#st5").click(function() {
      $(".fa-star").css("color", "black");
      $("#st1, #st2, #st3, #st4, #st5").css("color", "#d63384");
      var dt = $(this).data('st');
      $('#rate').val(dt)
    });
  });
</script>
<script>
  setTimeout(function() {
    $('#msgpopup').click();
  }, 5000);
  $(document).ready(function() {
    $('.variants a').click(function() {
      //$('.variants a.ActivePack').removeClass("ActivePack");
      $(this).closest('.variants').find('.ActivePack').removeClass('ActivePack');
      $(this).addClass("ActivePack");
      var pid = $('#pid').val();
      var attr_value = [];

      $('.ActivePack').each(function() {
        attr = $(this).find('input').val();
        attr_value.push(attr)
      });
      $.ajax({
        type: "POST",
        url: "<?php echo base_url("website/attrvalueprice"); ?>",
        data: {
          pid: pid,
          attr_value: attr_value
        },
        success: function(data) {
          data = JSON.parse(data);
          console.log(data);
          $('#mrp').val(data['mrp']);
          $('#online_disc').val(data['online_disc']);
          $('#online_price').val(data['online_price']);
          // $('#primary_banner').addClass('disphide');
          // $('#secondary_banner').removeClass('disphide');
          // $('#scnd_caro').html(data.image);
          // $('#image').html();
          //console.log(data);
        }
      });
    });
  });
  $(document).ready(function() {

    $('body').on('click', '#checkpin', function() {
     
      var pincode = $('#pincode').val();
      var shopid = $('#shop_id').val();
       // var role = $('#role').val();
      if (pincode != "") {
        $.ajax({
          type: "POST",
          url: "<?php echo base_url("website/ajax_checkpin"); ?>",
          dataType: 'JSON',
          data: {
            pincode: pincode,
            shopid : shopid,
             // role : role,
          },
          success: function(data) {
           

            if (data != null) {
              $('.AddCartBtn').removeAttr('disabled');
              $('.BuyNowBtn').removeAttr('disabled');
              $('#pinmsg').addClass('text-success');
              $('#pinmsg').removeClass('text-danger');
              $('#pinmsg').html("Delivery Available For This Pincode" + pincode);
            
              $('.pro_pincode').val(pincode);
            
            } else {
              $('.AddCartBtn').attr('disabled', true);
              $('.BuyNowBtn').attr('disabled', true);
              $('#pinmsg').addClass('text-danger');
              //$('#sdetail').addClass('disphide');
              $('.pro_pincode').val('');
              $('#pinmsg').removeClass('text-success');
              $('#pinmsg').html("Currently Delivery Not Available This pincode" + pincode);
            }
          }
        });
      } else {
        alert('Please Enter Pincode !!');
      }
    });

    $('body').on('click', '.AddCartBtn', function() {
        
       var qty = $('.QtIn').val();
      var prod = $('.prod_id').val();
      var shopid = $('.shopid').val();
      var attr_id = $('.attr_id').val();
      var attr_value = [];
      var attr_value_name = [];
      //alert(attr_id);
      $('.ActivePack').each(function() {
        attr = $(this).find('.attr_value').val();
        //  attr_name =$(this).find('input').val();
        attr_name = $(this).find('.attr_value_name').val();
        // alert(attr_name)
        attr_value.push(attr)
        attr_value_name.push(attr_name)
      })
      $.ajax({
        type: "POST",
        url: '<?php echo base_url("website/save_tocart"); ?>',
        data: {
          qty: qty,
          prod: prod,
          shopid: shopid,
          attr_id: attr_id,
          attr_value: attr_value,
          attr_value_name: attr_value_name
        },
        success: function(data) {  
          console.log(data);
             
          if (data) {
            location.reload();
          }
        }
      });
    });
        $('body').on('click', '.wishlist', function() {
        
       var qty = $('.QtIn').val();
      var prod = $('.prod_id').val();
      var shopid = $('.shopid').val();
      var attr_id = $('.attr_id').val();
      var attr_value = [];
      var attr_value_name = [];
      var wishlist_status = 1;
      //alert(attr_id);
      $('.ActivePack').each(function() {
        attr = $(this).find('.attr_value').val();
        //  attr_name =$(this).find('input').val();
        attr_name = $(this).find('.attr_value_name').val();
        // alert(attr_name)
        attr_value.push(attr)
        attr_value_name.push(attr_name)
      })
      $.ajax({
        type: "POST",
        url: '<?php echo base_url("website/save_tocart"); ?>',
        data: {
          qty: qty,
          prod: prod,
          shopid: shopid,
          attr_id: attr_id,
          attr_value: attr_value,
          attr_value_name: attr_value_name,
          wishlist_status: wishlist_status
        },
        success: function(data) {  
          console.log(data);
             
          if (data) {
            location.reload();
          }
        }
      });
    });
    $('body').on('click', '.BuyNowBtn', function() {
      var qty = $('.QtIn').val();
      var prod = $('.prod_id').val();
      var shopid = $('.shopid').val();
      var attr_id = $('.attr_id').val();
      var attr_value = [];
      var attr_value_name = [];


      //alert(attr_id);
      $('.ActivePack').each(function() {
        attr = $(this).find('.attr_value').val();
        //  attr_name =$(this).find('input').val();
        attr_name = $(this).find('.attr_value_name').val();
        // alert(attr_name)
        attr_value.push(attr)
        attr_value_name.push(attr_name)
      });
      $.ajax({
        type: "POST",
        url: '<?php echo base_url("website/save_tocart"); ?>',
        data: {
          qty: qty,
          prod: prod,
          shopid: shopid,
          attr_id: attr_id,
          attr_value: attr_value,

          attr_value_name: attr_value_name
        },
        success: function(data) {
          console.log(data);
          if (data) {
            window.location = "<?php echo base_url("/checkout"); ?>";
          }
        }
      });
    });




  });
</script>
<script type="text/javascript">
  imageZoom("myimage", "myresult");
</script>


</body>

</html>