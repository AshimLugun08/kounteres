<div class="row" id='filterdatashow'>
            <?php if (!empty($productlist)) {
              //echo PRE;print_r($productlist);die;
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
                //print_r($plist);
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
                          <div class="offtag"><?php echo round($plist['attr_discount']).'% Off';?></div>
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
                      <!-- <form action="<?php echo '#'; //base_url('website/save_tocart'); ?>" method="post">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <button type="button" class="input-group-text">Qty.</button>
                              </div>
                              <input type="number" name="quantity" placeholder="1" min='1' value='1' max='20' class="QtIn">
                              <input type="hidden" name="prodid" class='prodid' value='<?php ///echo $plist['id']; ?>'>
                              <input type="hidden" name="variantid" class='variantid' value='<?php //echo $plist['variant_id']; ?>'>
                              <input type="hidden" name="shopid" class='shopid' value='<?php //echo $plist['variant_location']; ?>'>
                              <div class="input-group-append">
                                <button type="button" class="btn btn-light input-group-text AddCartBtn"><span><img src="<?php //echo file_url('assets/website/images/add-cart.svg'); ?>" alt="Add Cart"></span> Add</button>
                              </div>
                            </div>
                          </form> -->
                        </div>
                      </div>
                    <?php } else { ?>
                      <div class="ProductWrap seg-disabled ">
                        <a href="#"><img src="<?php echo file_url($path['0']); ?>" alt="<?php echo $plist['product_name']; ?>" title='<?php echo $plist['product_name']; ?>' height="150px"></a>
                        <a href="#">
                          <div class="ProductDesc"><?php echo $plist['product_name']; ?></div>
                        </a>
                        <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> ₹<?php echo $this->amount->toDecimal($plist['online_price'], true); ?></div>
                        <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> &times; Out of Stock</span></div>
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
          </div>
          <script type="text/javascript">
            function filter_func() {
   
    let prod_order = 'low_to_high';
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
        discount: discount,
        pricerange: pricerange,
        quantity: quantity,
        prod_order: prod_order
      },
      success: function(data) {
        //console.log(data);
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
          </script>