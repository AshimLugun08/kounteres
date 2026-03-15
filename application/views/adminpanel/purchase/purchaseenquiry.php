<section class="content">
     <div class="container-fluid">
          <div class="row">
               <div class="col-md-12">
                    <div class="card">
                         <div class="card-header with-border bg-primary">
                              <div class="card-title"><?php echo ""; ?></div>
                         </div>
                         <div class="card-body flora">
                              <form action="<?php echo base_url('adminpanel/purchase/saveenquiry'); ?>" method="POST" id="tempenquiry">
                                   <div class="row">
                                        <label class="col-sm-12 col-md-1 col-form-label">Date <span class="text-danger">*</span></label>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <input type="datetime" name="date" id="date" value="<?php echo date('Y-m-d H:m:s') ?>" max="<?php echo date('Y-m-d H:m:s'); ?>" class="form-control" readonly>
                                             </div>
                                        </div>
                                        <label class="col-sm-12 col-md-1 col-form-label">P.E No. </label>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <input type="text" name="p_e_no" id="p_e_no" class="form-control" value="SM-PE/<?php echo rand(111111,999999); ?>" readonly>
                                             </div>
                                        </div>
                                        <div class="clearfix"></div>
                     
                                        <label class="col-sm-12 col-md-1 col-form-label">Supplier <span class="text-danger">*</span></label>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <select class="form-control" name="supplier_id" id="supplier_id" required='true'>
                                                       <option value=''> Select Supplier </option>
                                                       <?php
                                                       if (is_array($supplier)) {
                                                            foreach ($supplier as $data) {
                                                       ?>
                                                                 <option value="<?php echo $data['id']; ?>"><?php echo $data['name']; ?></option>
                                                       <?php
                                                            }
                                                       } ?>
                                                  </select>
                                             </div>
                                        </div>
                                        <label class="col-sm-12 col-md-1 col-form-label"> Mobile <span class="text-danger">*</span></label>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <input type="text" name="mobile" id="mobile" placeholder="Mobile" class="form-control" readonly style="cursor: not-allowed;">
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
                                        <div class="col-md-2" style="display: none;">
                                             <div class="form-group">
                                                  <label for="maincat_id">Category <span class="text-danger">*</span></label>
                                                  <select name="cat_id" id="maincat_id" class="form-control">
                                                       <option value=""> Select Main Category </option>

                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2" style="display: none;">
                                             <div class="form-group">
                                                  <label for="subcat_id">Sub Category <span class="text-danger">*</span></label>
                                                  <select name="subcat_id" id="subcat_id" class="form-control">
                                                       <option value=" "> Select Sub Category </option>

                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2" style="display: none;">
                                             <div class="form-group">
                                                  <label for="lowcat_id">Low Category <span class="text-danger">*</span></label>
                                                  <select name="lowcat_id" id="lowcat_id" class="form-control">
                                                       <option value=""> Select Low Category </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2" style="display: none;">
                                             <div class="form-group">
                                                  <label for="brand_id">Brand <span class="text-danger">*</span></label>
                                                  <select name="brand_id" id="brand_id" class="form-control">
                                                       <option value=""> Select Category Brand </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="remark">Qty <span class="text-muted"></span></label>
                                                  <input type="text" name="qty" placeholder="Enter Quantity " class="form-control">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="remark">Remark <span class="text-muted">( Optional )</span></label>
                                                  <input type="text" name="remark" id="" class="form-control">
                                             </div>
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
                                   <div class="col-md-12" id="enquiry_table">
                                        <?php $this->load->view('adminpanel/purchase/enquiry_temp'); ?>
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
                                        <div class="col-md-3 text-center mt-4">
                                             <input type="submit" class="btn btn-primary btn-sm form-control" name="enquiry" value="Send Enquiry" style="font-size:16px;">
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
     $('#product_id').select2({
               placeholder: {
                    id: '', // the value of the option
                    text: '-- Select Product --'
               }
          });
          $('#supplier_id').change(function() {
               var supplier = $(this).val();
               $.ajax({
                    url: "<?php echo base_url('admin/inventory/getmobile') ?>",
                    method: "POST",
                    data: {
                         supp_id: supplier
                    },
                    dataType: "JSON",
                    success: function(data) {
                         console.log(data);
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
                    dataType:"JSON",
                    success: function(data) {
                         $('#pcode').val(data.pcode);
                         $('#product_name').val(data.pro_name);
                    }
               });
          });
          
         

          $('body').on('change', '#product_id', function() {
               var prod_id = $(this).val();
               $.ajax({
                    url: "<?php echo base_url('admin/purchase/ajax_getattrval'); ?>",
                    method: "POST",
                    async: false,
                    data: {
                         prod_id:prod_id
                    },
                    dataType: "json",
                    success: function(data) {
                         console.log(data);
                         $('#attr_value').html(data);
                    }
               })
          });
          $('body').on('change', '#product_id', function() {
               var pro_id = $(this).val();
               $.ajax({
                    url: "<?php echo base_url('admin/inventory/ajax_getproddata') ?>",
                    method: "POST",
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
   

                    }
               });

          });

          $('#addbutton').click(function() {
               var pid=$('#product_id').val();
               var attr_value=$('#attr_value').val();
               if(pid!='' && attr_value!=''){
               $.ajax({
                    url: "<?php echo base_url('admin/purchase/tempenquiry') ?>",
                    method: "POST",
                     data : $('#tempenquiry').serialize(),
                    success: function(data) {
                         console.log(data);
                         $('#enquiry_table').html(data);
                    }
               });
          }else{
               alert("Please Select Product !!");
          }
          });
     
          /********  To delete added Purchase ********/
          $('body').on('click', '.delete-temp', function() {
               var id = $(this).val();
               var table=$(this).data('table');
               $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('admin/purchase/deletetemp') ?>",
                    data: {
                         id: id,
                         table:table
                    },
                    success: function(data) {
                         alert(data);
                         location.reload('admin/purchase/purchaseenquiry/');    
                    }
               });
          });
     });
</script>