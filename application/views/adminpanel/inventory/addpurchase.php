<section class="content">
     <div class="container-fluid">
          <div class="row">
               <div class="col-md-12">
                    <div class="card">
                         <div class="card-header with-border bg-primary">
                              <div class="card-title"><?php echo "Add Purchase"; ?></div>
                         </div>
                         <div class="card-body flora">
                              <form action="<?php echo base_url('admin/inventory/savepurchase'); ?>" method="POST" id="tempform">
                                   <div class="row">
                                        <label class="col-sm-12 col-md-1 col-form-label">Date <span class="text-danger">*</span></label>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <input type="date" name="date" id="date" value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" class="form-control" required>
                                             </div>
                                        </div>
                                        <label class="col-sm-12 col-md-1 col-form-label">Supplier <span class="text-danger">*</span></label>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <select class="form-control" name="supplier_id" id="supplier_id" required='true'>
                                                       <option value=''> Select Supplier </option>
                                                       <?php
                                                       if (is_array($supplier)) {
                                                            foreach ($supplier as $data) {
                                                       ?>
                                                                 <option value="<?php echo $data['id']; ?>"><?php echo $data['name']; ?></option>
                                                       <?php } } ?>
                                                  </select>
                                             </div>
                                        </div>
                                        <label class="col-sm-12 col-md-1 col-form-label"> Mobile <span class="text-danger">*</span></label>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <input type="text" name="mobile" id="mobile" placeholder="Mobile" class="form-control" readonly style="cursor: not-allowed;">
                                             </div>
                                        </div>
                                        <div class="clearfix"></div>
                                   </div>
                                   <div class="row">
                                        <label class="col-sm-12 col-md-1 col-form-label">Time <span class="text-danger">*</span> </label>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <input type="text" name="time" id="time" class="form-control" value="<?php echo date("H:i") ?>" required>
                                             </div>
                                        </div>
                                        <label class="col-sm-12 col-md-1 col-form-label">Invoice <span class="text-danger">*</span> </label>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <input type="text" name="invoice" id="invoice" class="form-control" placeholder="Enter Invoice No!" required>
                                             </div>
                                        </div>
                                        <label class="col-sm-12 col-md-1 col-form-label">Payment Mode <span class="text-danger">*</span> </label>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <select class="form-control" name="payment_mode" id="payment_mode" required>
                                                       <option value="">Payment Mode </option>
                                                       <option value="Cash">Cash</option>
                                                       <option value="Cheque">Cheque</option>
                                                       <option value="Card">Card</option>
                                                       <option value="Online/UPI">Online/UPI</option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-3 cheque">
                                             <div class="form-group">
                                             <label>Cheque No.</label>
                                             <input type="text" name="cheque_no" id="cheque_no" class="form-control" placeholder="Enter Cheque No">
                                             </div>
                                        </div>
                                        <div class="col-md-3 transaction">
                                             <div class="form-group">
                                             <label>Transaction No.</label>
                                             <input type="text" name="transaction_no" id="transaction_no" class="form-control" placeholder="Enter Transaction No">
                                             </div>
                                        </div>
                                        <div class="clearfix"></div>
                                   </div>
                                   <div class="row">
                                        <div class="col-md-12">
                                             <hr>
                                        </div>
                                   </div>
                                   <div class="row">
                                        <div class="col-md-2 prodoption">
                                             <div class="form-group">
                                                  <label for="product_id">Product(Item) <span class="text-danger">*</span></label>
                                                  <select name="product_id" id="product_id" class="form-control">
                                                       <option value=""> Select Product </option>
                                                       <?php if (!empty($product)) {
                                                            foreach ($product as $pro) { ?>
                                                                 <option value="<?php echo $pro['id'] ?>"><?php echo $pro['product_name'] ?></option>
                                                       <?php  } } ?>
                                                  </select>
                                                  <input type="hidden" name="product_name" id="product_name" value="" class="form-control">
                                                  <input type="hidden" name="pcode" id="pcode" value="" class="form-control">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <label for="attr_value">Product Attribute<span class="text-danger">*</span></label>
                                             <select name="attr_value" id="attr_value" class="form-control">
                                                  <option value=""> Select Product Attribute </option>
                                             </select>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="maincat_id">Category <span class="text-danger">*</span></label>
                                                  <select name="cat_id" id="maincat_id" class="form-control">
                                                       <option value=""> Select Main Category </option>

                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="subcat_id">Sub Category <span class="text-danger">*</span></label>
                                                  <select name="subcat_id" id="subcat_id" class="form-control">
                                                       <option value=" "> Select Sub Category </option>

                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="lowcat_id">Low Category <span class="text-danger">*</span></label>
                                                  <select name="lowcat_id" id="lowcat_id" class="form-control">
                                                       <option value=""> Select Low Category </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="brand_id">Brand <span class="text-danger">*</span></label>
                                                  <select name="brand_id" id="brand_id" class="form-control">
                                                       <option value=""> Select Category Brand </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="hsn">HSN code<span class="text-danger">*</span></label>
                                                  <input type="number" step="any" class="form-control" name="hsn" id="hsncode" placeholder="HSN Code">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="uom"> U.O.M <span class="text-danger">*</span></label>
                                                  <select id="uom" name="uom" class="form-control">
                                                       <option value=""> Select U.O.M </option>
                                                       <?php
                                                       if (is_array($uom)) {
                                                            foreach ($uom as $data) {
                                                       ?>
                                                                 <option value="<?php echo $data['unit_name']; ?>"><?php echo $data['unit_name']; ?></option>
                                                       <?php }
                                                       } ?>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="quantity"> Unit Quantity <span class="text-danger">*</span></label>
                                                  <input type="number" name="uqty" id="uqty" class="form-control" placeholder="Enter Quantity!">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="quantity"> Product Qty. Per Unit <span class="text-danger">*</span></label>
                                                  <input type="number" name="qty" id="qty" class="form-control" placeholder="Enter Quantity!">
                                             </div>
                                        </div>

                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="bv"> B.V <span class="text-danger">*</span></label>
                                                  <input type="number" step="any" name="bv" id="bv" max='' class="form-control" placeholder="Enter B.V!">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="mrp"> MRP <span class="text-danger">*</span></label>
                                                  <input type="number" step="any" name="mrp" id="mrp" max='' class="form-control" placeholder="Enter MRP!">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="rate"> Rate <span class="text-danger">*</span></label>
                                                  <input type="number" step="any" name="rate" id="rate" max='' class="form-control" placeholder="Enter Rate!">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="disc"> Discount(%) <span class="text-danger">*</span></label>
                                                  <input type="number" step="any"  name="disc" id="disc" value="0.00" class="form-control" placeholder="Enter Discount (%)">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="gst"> GST Rate(%) <span class="text-danger">*</span></label>
                                                  <select id="gst" name="gst"  class="form-control">
                                                       <option value=""> Select Gst </option>
                                                       <?php if (is_array($gst)) {
                                                            foreach ($gst as $data) { ?>
                                                                 <option value="<?php echo $data['rate']; ?>"><?php echo $data['gst_name']; ?></option>
                                                       <?php } } ?>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-1">
                                             <input type="radio" name="gsttype" class="gsttype" value="CGST"><b>CGST <span id="cvalue"> @ 0%</span> <br>&nbsp;&nbsp;SGST<span id="svalue">@ 0%</span></b><br>
                                             <input type="radio" name="gsttype" class="gsttype" value="IGST"><b>IGST<span id="ivalue"> @ 0%</span></b>
                                        </div>
                                        <div class="col-md-2">
                                             <select name="tax" id="tax" class="form-control">
                                                  <option value="include">Including Tax</option>
                                                  <option value="exclude">Excluding Tax</option>     
                                             </select>
                                        </div>
                                        <div class="col-md-1 text-center">
                                             <div class="form-group pt-10 mt-10">
                                                  <input type="button" class="btn btn-primary btn-sm" name="" id="addbutton" value="Add" style="font-size:16px;">
                                             </div>
                                        </div>
                                        <div class="clearfix"></div>
                                   </div>
                                   <div class="row">
                                        <div class="col-md-3"></div>
                                        <div class="col-md-3"></div>
                                        <div class="clearfix"></div>
                                   </div>
                                   <div class="row pt-2">
                                        <div class="col-md-12" id="purchase_table">
                                             <?php $this->load->view('adminpanel/inventory/temp_table'); ?>
                                        </div>
                                        <div class="clearfix"></div>
                                   </div>
                                   <div class="row">
                                        <div class="col-md-12">
                                             <hr>
                                        </div>
                                        <div class="clearfix"></div>
                                   </div>
                                   <div class="row">
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <label for="gross_amt"> Gross Amount </label>
                                                  <input type="text" name="gross_amt" id="gross_amt" class="form-control" readonly style="cursor: not-allowed;">
                                             </div>
                                        </div>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <label for="round"> Round Off </label>
                                                  <input type="text" name="round" id="round" class="form-control" readonly style="cursor: not-allowed;">
                                             </div>
                                        </div>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <label for="transport">Transport Chrg. <span class="text-muted">(optional)</span> </label>
                                                  <input type="text" name="transport" id="transport" class="form-control" value="0">
                                             </div>
                                        </div>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <label for="total"> Total Amount </label>
                                                  <input type="text" name="total" id="total" class="form-control" readonly style="cursor: not-allowed;">
                                             </div>
                                        </div>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <label for="paid"> Paid Amount <span class="text-danger">*</span> </label>
                                                  <input type="text" name="paid" id="paid" class="form-control" required>
                                             </div>
                                        </div>
                                        <div class="col-md-3">
                                             <div class="form-group">
                                                  <label for="total"> Dues Amount </label>
                                                  <input type="text" name="dues" id="dues" class="form-control" readonly style="cursor: not-allowed;">
                                             </div>
                                        </div>
                                        <div class="col-md-3 text-center mt-4">
                                             <input type="submit" class="btn btn-primary btn-sm form-control" name="purchase" value="Save Purchase" style="font-size:16px;">
                                        </div>
                                        <div class="clearfix"></div>
                                   </div>
                              </form>
                         </div>
                    </div>
               </div>
          </div>
     </div>
</section>

<script>
     $(document).ready(function() {
          $('.cheque').hide();
          $('.transaction').hide();

          $('#payment_mode').on('change',function(){
               $pay_mode=$(this).val();
               if($pay_mode=='Cheque'){
                    $('.cheque').show();
               $('.transaction').hide();
               }else if($pay_mode=='Online/UPI'){
                    $('.transaction').show();
                    $('.cheque').hide();
               }else{
                    $('.cheque').hide();
                    $('.transaction').hide(); 
               }
          });
          $('#product_id').select2({
               placeholder: {
                    id: '', //the value of the option
                    text: '-- Select Product --'
               }
          });
          $('#gst').change(function() {
               var gst = Number(($(this).val()) * 100);
               var halfgst = Number(gst / 2);
               $('#cgst').val(halfgst);
               $('#igst').val(gst);
               $('#cvalue').html('@' + halfgst + '%');
               $('#svalue').html('@' + halfgst + '%');
               $('#ivalue').html('@' + gst + '%');
          });
          $('#addpro').click(function() {
               var cat_id = $('#maincat_id').val();
               var subcat_id = $('#subcat_id').val();
               var lowcat_id = $('#lowcat_id').val();
               var brand_id = $('#brand_id').val();

               $('#cat_id').val(cat_id);
               $('#scat_id').val(subcat_id);
               $('#lcat_id').val(lowcat_id);
               $('#b_id').val(brand_id);


          });
          $('#attr_value').change(function(){
               var attrval=$(this).val();
               var pid=$('#product_id').val();
               $.ajax({
               url:"<?php echo base_url('adminpanel/inventory/get_attrdata')?>",
               method:"POST",
               dataType:'json',
               data:{pid:pid,attrval:attrval},
               success:function(data){
                   console.log(data);
                    $('#bv').val(data['bv']);
                    $('#mrp').val(data['attr_price']);   
               }
            });
          });
          $('#supplier_id').change(function() {
               var supplier = $(this).val();
               $.ajax({
                    url: "<?php echo base_url('admin/inventory/getmobile') ?>",
                    method: "POST",
                    dataType:'json',
                    data: {
                         supp_id: supplier
                    },
                    dataType: "JSON",
                    success: function(data) {
                         // console.log(data);
                         $('#mobile').val(data['mobile']);
                    }
               });
          });
          $('#product_id').change(function(e) {
               var product_id = $(this).val();
               $.ajax({
                    url: "<?php echo base_url('admin/inventory/get_pcode') ?>",
                    method: "POST",
                    data: {
                         id: product_id
                    },
                    dataType: "JSON",
                    success: function(data) {
                         $('#pcode').val(data.pcode);
                         $('#product_name').val(data.pro_name);
                    }
               });
          });
          $('#paid').keyup(function() {
               var paid = Number($(this).val());
               var total = Number($('#total').val());
               if (paid <= total) {
                    var dues = total - paid;
                    $('#dues').val(dues);
               } else {
                    alert("Paid Amount Cannot Be Greater Than Total Amount !")
               }
          });
          $('#product_id').change(function() {
               var pro_id = $(this).val();
               
               $.ajax({
                    url: "<?php echo base_url('admin/inventory/ajax_getproddata') ?>",
                    method:"POST",
                    data: {
                         pro_id: pro_id
                    },
                    dataType: 'JSON',
                    success: function(data) {
                         $('#maincat_id').html(data.cat);
                         $('#subcat_id').html(data.subcat);
                         $('#lowcat_id').html(data.lowcat);
                         $('#brand_id').html(data.brand);
                         $('#attr_value').html(data.attr);
                         $('#hsncode').val(data.hsn);
                         $('#gst').val(data.gst_rate);    
                         var gst = Number((data.gst_rate) * 100);
                         var halfgst = Number(gst / 2);
                         $('#cgst').val(halfgst);
                         $('#igst').val(gst);
                         $('#cvalue').html('@' + halfgst + '%');
                         $('#svalue').html('@' + halfgst + '%');
                         $('#ivalue').html('@' + gst + '%'); 

                    }
               });

          });
          $('#rate').keyup(function() {
               var rate = $(this).val();
               var mrp = $('#mrp').val();
               if (Number(rate) > Number(mrp)) {
                    alert("Rate Cannot Be Greater Than MRP" + max);
               }
          });

          $('#addbutton').click(function() {

               $.ajax({
                    url: "<?php echo base_url('admin/inventory/tempdata') ?>",
                    method: "POST",
                    data: $('#tempform').serialize(),
                    success: function(data) {

                         //console.log(data);
                         $('#purchase_table').html(data);
                         var ga = $('#temp_total').val();
                         $('#gross_amt').val(ga);
                         //console.log(data);
                         resetAmount();
                         resetFields();
                     
                    }
               });
          });
          $('#transport').keyup(function() {
               resetAmount();

          });
          resetAmount();

          /******** Rest All fields ********/
          function resetFields() {
               $('#maincat_id').val('').trigger("change");
               $('#lowcat_id').val('').trigger("change");
               $('#product_id').val('').trigger("change");
               $('#attr_id').trigger("change");
               $('#attr_value').trigger("change");
               $('#mrp').val('');
               $('#rate').val('');
               $('#qty').val('');
               $('#uqty').val('');
               $('#uom').val('');
               $('#bv').val('');
               $('#disc').val('');
               
          }
          /******** Rest Gross Amount ********/
          function resetAmount() {
               var temp_total = parseFloat($('#temp_total').val());
               var ttl = temp_total.toFixed(2);
               var transport = Number($('#transport').val());
               $('#gross_amt').val(ttl);
               var total = Math.round(temp_total);
               var round = (total - ttl).toFixed(2);
               $('#total').val(total + transport);
               $('#round').val(round);
          }
          /********  To delete added Purchase ********/
          $('body').on('click', '.delete-temp', function() {
               var id = $(this).val();
               $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('admin/inventory/deletetemp') ?>",
                    data: {
                         id: id
                    },
                    success: function(data) {
                         //$('#purchase_table').html(data);
                         alert(data);
                         location.reload('admin/inventory/add_purchase/');
                         resetAmount();
                    }
               });
          });
     });
</script>