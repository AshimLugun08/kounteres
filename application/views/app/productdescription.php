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
</style>
<section class="">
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
        $pstatus = "danger";
        $picon = "exclamation";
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
                      <div class="carousel-inner" id="image">
                        <div class="carousel-item active ">
                          <div class="test1"><a href="" data-toggle="modal" data-target="#examplModal"><img src="<?php echo file_url("$productdata[path]") ?>" class="img-fluid zoom_01" alt="<?php echo $productdata['product_name'] ?>"></a></div>
                        </div>
                        <?php if (!empty($prod_img)) {
                          $i = 1;
                          foreach ($prod_img as $img) {
                        ?>

                            <div class="carousel-item "><a href="" data-toggle="modal" data-target="#examplModal">

                                <img src="<?php echo file_url("$img[image]") ?>" class="img-fluid zoom_01" alt="image"></a></div>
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
                  <section class="banner disphide" id="secondary_banner">
                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-pause="false">
                      <div class="carousel-inner" id="scnd_caro">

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

                          // print_r($array_attr_id);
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
                                                } ?>>
                                      <li class="attrval pricechange boxcheck list-group-item">
                                        <?php echo $attrvalue_data['name']; ?> </li>
                                      <input type="hidden" class="attr_value" name="attr_value[]" value="<?php echo $values_id ?>">
                                      <input type="hidden" id="pid" value="<?php echo $productdata['id']; ?>">
                                      <input type="hidden" class="attr_value_name" name="attr_value_name[]" value="<?php echo $attrvalue_data['name']; ?>">
                                    </a>
                            <?php }
                                }
                                echo "</ul></div>";
                              }
                            } ?>
                            </div>
                      </div>
                      <!-- <input type="number" name="chekpincode" id="pincode" maxlength="6" minlength="6" class="form-control-sm" placeholder="Enter Pincode">&nbsp;<button class="btn btn-sm btn-success m-1" id="checkpin">check</button>
                      <p><i id="pinmsg" class=""></i></p>
                      <p id="delivery"></p>
                      <p id="charge" class="text-primary"></p> -->

                      <div class="btn-cart">
                        <!-- action="<?php //echo base_url('website/save_tocart'); ?>" method="POST" -->
                        <form>
                          <input type="hidden" name="quantity" placeholder="1" min='1' value='1' max='20' class="QtIn">
                          <input type="hidden" name="prod_id" class='prod_id' value='<?php echo $productdata['id']; ?>'>
                          <input type="hidden" name="shopid" class='shopid' value='<?php echo $productdata['shop_id']; ?>'>
                          <input type="hidden" name="attr_id" class='attr_id' value="<?php echo $attrvalue_data['attr_id']; ?>">
                          <button class="btn btn-success AddCartBtn" >Add To Cart</button>&nbsp;&nbsp;<button class="btn btn-warning BuyNowBtn" >Buy Now</button>
                        </form>
                      </div>
                      <h4 style="margin-top: 15px;">Product Description</h4>
                      <hr style="margin:0; padding: 0;">
                      <p style="margin-top: 10px;"><?php echo $productdata['desp'];  ?></p>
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
<style>
  .disphide {
    display: none;
  }
</style>
<?php include 'bottom_section.php'; ?>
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

    // $('body').on('click', '#checkpin', function() {
    //   var pincode = $('#pincode').val();
    //   var prod = $('.prod_id').val();
    //   if (pincode != "") {
    //     $.ajax({
    //       type: "POST",
    //       url: "<?php //echo base_url("website/ajax_checkpin"); ?>",
    //       dataType: 'JSON',
    //       data: {
    //         pincode: pincode,
    //         prod: prod
    //       },
    //       success: function(data) {
    //         console.log(data);
    //         if (data != '0') {
    //           $('.AddCartBtn').removeAttr('disabled');
    //           $('.BuyNowBtn').removeAttr('disabled');
    //           $('#pinmsg').addClass('text-success');
    //           $('#pinmsg').removeClass('text-danger');
    //           $('#pinmsg').html("Stock Available For " + pincode);
    //           $('#delivery').html(data.delivery)
    //           $('#charge').html(data.charge);
    //           $('.pro_pincode').val(pincode);
    //           $('.pro_delivery').val(data.id);
    //         } else {
    //           $('.AddCartBtn').attr('disabled', true);
    //           $('.BuyNowBtn').attr('disabled', true);
    //           $('#pinmsg').addClass('text-danger');
    //           //$('#sdetail').addClass('disphide');
    //           $('.pro_pincode').val('');
    //           $('#pinmsg').removeClass('text-success');
    //           $('#pinmsg').html("Currently Out of Stock For " + pincode);
    //         }
    //       }
    //     });
    //   } else {
    //     alert('Please Enter Pincode !!');
    //   }
    // });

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


</body>

</html>