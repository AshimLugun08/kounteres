<?php if (!empty($productlist)) {
              // echo PRE;print_r($productlist);die;
              // $locate_session = $this->session->location_session;
              // $someflag = false;
              foreach ($productlist as $plist) { 
                // echo PRE;print_r($plist);die;
                $path=json_decode($plist['path']);
                $atta_value = json_decode($plist['attrval']);
                if (is_array($atta_value)) {
                    $name_array = getattr_name($atta_value, $this);
                    $attrval_name_comb = implode(' X ', $name_array);
                } else {
                    $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                    $attrval_name_comb = $attrvalue_data['name'];
                }
                // print_r($plist);
                // if (!empty($plist['location_id'])) {
                //   $avail_location = json_decode($plist['location_id']);
                //   //if(in_array($locate_session['id'],$avail_location)){ $someflag = true;}else{
                //   if ($locate_session['id'] == $plist['variant_location']) {
                //     $someflag = true;
                //   } else {
                //     $someflag = true;
                //   }
                // }
            ?>
                  <div class="col-6 col-md-3 pl-2 pr-2">
                    <?php if($plist['stock_qty']>0) { ?>
                      <div class="ProductWrap ">
                          <div class="offtag"><?php echo round($plist['attr_discount']).'% Off';?> <li class="fa fa-share-alt" id="shareBtn"   data-id="<?php echo base_url("website/productDescription/".md5($plist['id']));
                                  ?>" 
                            data-product_name ="<?php echo $plist['product_name']; ?>"></li> </div>
                         

                        <a href="<?php echo base_url("website/productDescription/".md5($plist['id']));
                                  ?>"><img src="<?php echo file_url($path['0']); ?>" alt="<?php echo $plist['product_name']; ?>" title='<?php echo $plist['product_name']; ?>' height="150px"></a>
                        <a href="<?php echo base_url("website/productDescription/".md5($plist['id']));
                                  ?>">
                          <div class="ProductDesc"><?php echo $plist['product_name']; ?></div>
                        
                        <div class="ProductWeight">
                          <?php echo  $attrval_name_comb; ?>
                       
                        </div>
                        <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['mrp'], true); ?></s> ₹<?php echo $this->amount->toDecimal($plist['online_price'], true); ?></div>
                        <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> In Stock</span><span>&times; Out of Stock</span></div>
                        </a>
                        <div class="AddCart">
                      <form action="<?php echo '#'; //base_url('website/save_tocart'); ?>" method="post">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <button type="button" class="input-group-text">Qty.</button>
                              </div>
                              <input type="number" name="quantity" placeholder="1" min='1' value='1' max='20' class="QtIn">
                              <input type="hidden" name="prodid" class='prodid' value='<?php echo $plist['id']; ?>'>
                              <input type="hidden" name="variantid" class='variantid' value='<?php  echo $plist['variant_id']; ?>'>
                              <input type="hidden" name="shopid" class='shopid' value='<?php echo $plist['variant_location']; ?>'>
                              <div class="input-group-append">
                                <button type="button" class="btn btn-light input-group-text AddCartBtn"><span><img src="<?php //echo file_url('assets/website/images/add-cart.svg'); ?>" alt="Add Cart"></span> Add</button>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>
                    <?php } else { ?>
                      <div class="ProductWrap seg-disabled ">
                        <a href="#"><img src="<?php echo file_url($path['0']); ?>" alt="<?php echo $plist['product_name']; ?>" title='<?php echo $plist['product_name']; ?>' height="150px"></a>
                        <a href="#">
                          <div class="ProductDesc"><?php echo $plist['product_name']; ?></div>
                        </a>
                        <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> ₹<?php echo $this->amount->toDecimal($plist['online_price'], true); ?></div>
                        <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> &times; Out of Stock</span>
                        </div>
                        <div class="AddCart">
                          <p>Currently Out of Stock !!</p>
                        </div>
                      </div>
                    <?php } ?>
                  </div>
            <?php // }
              }
            } function getattr_name($array, $e)
            {
                if (!empty($array)) {
                    $name_array = array();
                    foreach ($array as $arr) {
                        $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
                        $name_array[] = $attrvalue_data['name'];
                    }
                    return $name_array;
                }
            }?>
       
        
          <script type="text/javascript">
           
  function filter_func() {
    let pricerange = 0;
    let discount = 0;
    let prod_order = 'low_to_high';
    // let quantity = 0;
    $('.pricerange').each(function() {
      if ($(this).is(":checked")) {
        pricerange = $(this).val();

      }
    });

    $('.discount').each(function() {
      if ($(this).is(":checked")) {
        discount = $(this).val();
      }
    });

    // $('.quantity').each(function() {
    //   if ($(this).is(":checked")) {
    //     quantity = $(this).val();
    //   }
    // });

    $('#prod_order').each(function() {
      prod_order = $(this).val();
    })

    var cat_id = $('#cat_id').val();
    var subcat_id = $('#subcat_id').val();
    var lowcat_id = $('#lowcat_id').val();
    $.ajax({
      type: "GET",
      url: "<?php echo base_url("website/product_filter"); ?>",
      data: {
        catid: cat_id,
        subcatid: subcat_id,
        lowcatid: lowcat_id,
        // discount: discount,
        // pricerange: pricerange,
        // quantity: quantity,
        prod_order: prod_order
      },
      success: function(data) {
        console.log(data);
        
        $('#filterdatashow').html(data);
        // var parsedata = JSON.parse(data);
        var prevurl = window.location.pathname;
        var newpart = $('#newpart_url').val();
        var counted = $('#counted').val();
        if (newpart != undefined) {
          window.history.replaceState({}, null, prevurl + newpart);
        }
        if (counted != undefined) {
          $('#counted_show').text('( ' + counted);
        } else {
          $('#counted_show').text('( 0');
        }

      }
    });
  }

  $('document').ready(function() {

    $('body').on('click', '.pricerange', function() {
      filter_func();
    });

    $('body').on('click', '.discount', function() {
      filter_func();
    });

    $('body').on('click', '.quantity', function() {
      filter_func();
    });

    $('body').on('change', '#prod_order', function() {
      filter_func();
    });


    $('body').on('click', '.AddCartBtn', function() {
      var qty = $(this).closest('.ProductWrap').find('.QtIn').val();
      var prod = $(this).closest('.ProductWrap').find('.prodid').val();
      var variantid = $(this).closest('.ProductWrap').find('.variantid').val();
      var shopid = $(this).closest('.ProductWrap').find('.shopid').val();

      $.ajax({
        type: "POST",
        url: "<?php echo base_url("website/save_tocart"); ?>",
        data: {
          qty: qty,
          prod: prod,
          vid: variantid,
          shopid: shopid
        },
        success: function(data) {
          if (data) {
            location.reload();
          }
        }
      });
    });

  });
</script>
<script>
        // document.querySelector('#shareBtn')
        // .addEventListener('click', event => {
          $(document).ready(function(){
           $('body').on('click','#shareBtn',function(){
         
         var id = $(this).data('id');
        var product_name = $(this).data('product_name');
           
            if (navigator.share) {
                navigator.share({
  
                    // Title that occurs over
                    // web share dialog
                    title: product_name,
  
                    // URL to share
                    url: id
                }).then(() => {
                    console.log('Thanks for sharing!');
                }).catch(err => {
  
                    // Handle errors, if occured
                    console.log(
                    "Error while using Web share API:");
                    console.log(err);
                });
            } else {
  
                // Alerts user if API not available 
                alert("Browser doesn't support this API !");
            }
        });
           });
    </script>

         