    <section class="FilterPage" style="margin-top: 50px;">

      <div class="container-fluid category-banner">
        <?php
        include('breadcrumb.php');

        ?><?php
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
        <div class="container">
          <div class="row">
            <?php if (!empty($productlist)) {

              foreach ($productlist as $plist) {

                $path = json_decode($plist['path']);
                $atta_value = json_decode($plist['attr_value']);
                // print_r($atta_value);
                $atta_value =    $atta_value[0];
                if (is_array($atta_value)) {
                  $name_array = getattr_name($atta_value, $this);
                  $attrval_name_comb = implode(' X ', $name_array);
                } else {
                  $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                  $attrval_name_comb = $attrvalue_data['name'];
                }

            ?>
                <div class="col-6 col-md-3 pl-2 pr-2">
                  <?php if ($plist['stock_qty'] > 0) { ?>
                    <div class="ProductWrap ">
                      <div class="offtag"><?php echo round($plist['attr_discount']) . '% Off'; ?> <li class="fa fa-share-alt" id="shareBtn" data-id="<?php echo base_url("website/productDescription/" . md5($plist['id']));
                                                                                                                                                      ?>" data-product_name="<?php echo $plist['product_name']; ?>"></li>
                      </div>


                      <a href="<?php echo base_url("website/productDescription/" . md5($plist['id']));
                                ?>"><img src="<?php echo file_url($path['0']); ?>" alt="<?php echo $plist['product_name']; ?>" title='<?php echo $plist['product_name']; ?>' height="150px"></a>
                      <a href="<?php echo base_url("website/productDescription/" . md5($plist['id']));
                                ?>">
                        <div class="ProductDesc"><?php echo $plist['product_name']; ?></div>
                        <div class="ProductWeight">
                          <?php echo  $attrval_name_comb; ?>
                        </div>
                        <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['mrp'], true); ?></s> ₹<?php echo $this->amount->toDecimal($plist['online_price'], true); ?></div>
                        <div class="Availability"><span><img src="<?php echo file_url('assets/website/images/instock.svg'); ?>" alt="instock"> In Stock</span><span>&times; Out of Stock</span></div>
                      </a>
                      <div class="AddCart">
                        <form action="<?php echo '#'; //base_url('website/save_tocart'); 
                                      ?>" method="post">
                          <div class="input-group">
                            <div class="input-group-prepend" style="display:none">
                              <button type="button" class="input-group-text">Qty.</button>
                            </div>
                            <input type="hidden" name="quantity" placeholder="1" min='1' value='1' max='20' class="QtIn">
                            <input type="hidden" name="prodid" class='prodid' value='<?php echo $plist['id']; ?>'>
                            <input type="hidden" name="variantid" class='variantid' value='<?php echo $plist['variant_id']; ?>'>
                            <input type="hidden" name="shopid" class='shopid' value='<?php echo $plist['variant_location']; ?>'>
                            <p class="text-center"> <a class="btn btn-success Btnbuynow " href="<?php echo base_url("website/productDescription/" . md5($plist['id']));
                                                                                                ?>">Buy Now <i class="fa fa-shopping-cart" aria-hidden="true"></i></a> </p>
                            <div class="input-group-append">
                              <!--  <button type="button" class="btn btn-light input-group-text AddCartBtn"><span><img src="<?php //echo file_url('assets/website/images/add-cart.svg'); 
                                                                                                                            ?>" alt="Add Cart"></span> Add</button> -->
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
            }
            function getattr_name($array, $e)
            {
              if (!empty($array)) {
                $name_array = array();
                foreach ($array as $arr) {
                  $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
                  $name_array[] = $attrvalue_data['name'];
                }
                return $name_array;
              }
            } ?>
          </div>
        </div>
      </div>
    </section>
    <div class="container mt-5">

      <h3>Browse Vendors</h3>

      <a href="<?= base_url('website/vendors/Venue') ?>" class="btn btn-primary">Venue</a>

      <a href="<?= base_url('website/vendors/Photographer') ?>" class="btn btn-primary">Photographer</a>

      <a href="<?= base_url('website/vendors/Caterer') ?>" class="btn btn-primary">Caterer</a>

      <a href="<?= base_url('website/vendors/Event Planner') ?>" class="btn btn-primary">Event Planner</a>

      <a href="<?= base_url('website/vendors/Band') ?>" class="btn btn-primary">Band</a>

    </div>
    <?php include 'bottom_section.php'; ?>
    <script>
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