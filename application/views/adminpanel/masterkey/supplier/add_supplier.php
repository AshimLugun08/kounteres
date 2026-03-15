<section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                <div class="row">
                    <div class="col-md-8"><?php //echo $title?></div>
                    <div class="col-md-4"><a href="<?php  echo base_url('/admin/masterkey/supplier_list')?>" class="btn btn-primary float-right"> <i class="right fas fa-angle-left" aria-hidden="true"></i> Supplier List</a></div>
                </div>
            </div> 
            <div class="card-body">
                <form action="<?php echo base_url('admin/masterkey/add_supplier_op');?>" enctype="multipart/form-data" method="post" accept-charset="utf-8">                        	
                    <div class="form-group row">
                        <label class="col-sm-12 col-md-1 col-form-label">Name <span class="text-danger">*</span> </label>
                        <div class="col-sm-12 col-md-3">
                            <input type="text" name="name" value="" id="name" placeholder="Supplier Name" class="form-control" required>
                        </div>
                        <label class="col-sm-12 col-md-1 col-form-label">Mobile <span class="text-danger">*</span> </label>
                        <div class="col-sm-12 col-md-3">
                            <input type="text" name="mobile" value="" id="mobile" placeholder="Mobile" class="form-control" maxlength="10" required>
                        </div>
                        <label class="col-sm-12 col-md-1 col-form-label">Email</label>
                        <div class="col-sm-12 col-md-3">
                            <input type="email" name="email" value="" id="email" placeholder="Email" class="form-control">
                        </div>     
                    </div>
                    <div class="form-group row">
                    <label class="col-sm-12 col-md-1 col-form-label">Shop Name <span class="text-danger">*</span> </label>
                        <div class="col-sm-12 col-md-3">
                            <input type="text" name="shop_name" value="" id="shop_name" placeholder="Shop Name" class="form-control" required>
                        </div>
                        <label class="col-sm-12 col-md-1 col-form-label">GSTIN</label>
                        <div class="col-sm-12 col-md-3">
                            <input type="text" name="gst" value="" id="gst" placeholder="Enter GSTIN" class="form-control">
                        </div>  
                        <label class="col-sm-12 col-md-1 col-form-label">Pan No.</label>
                        <div class="col-sm-12 col-md-3">
                            <input type="text" name="pan" value="" id="pan" placeholder="Enter Pan No." class="form-control">
                        </div>
                    </div>
                    <div class="form-group row">
                    <label class="col-sm-12 col-md-1 col-form-label">Bank<span class="text-danger">*</span> </label>
                        <div class="col-sm-12 col-md-3">
                        <select name="bank_id" class="form-control" required>
                                <option>-- Select bank --</option>
                                <?php if(!empty($banklist)){
                                    foreach($banklist as $list){ ?>
                                    <option value="<?php echo $list['id']; ?>"><?php echo $list['name']; ?></option>
                                <?php } } ?>
                            </select>
                        </div>
                        <label class="col-sm-12 col-md-1 col-form-label">IFSC</label>
                        <div class="col-sm-12 col-md-3">
                            <input type="text" name="ifsc" value="" id="ifsc" placeholder="Enter IFSC" class="form-control">
                        </div>
                        <label class="col-sm-12 col-md-1 col-form-label">Account No.</label>
                        <div class="col-sm-12 col-md-3">
                            <input type="text" name="acc_no" value="" id="acc_no" placeholder="Enter Account No." class="form-control">
                        </div>   
                    </div>
                    <div class="form-group row">
                    <label class="col-sm-12 col-md-1 col-form-label">State<span class="text-danger">*</span> </label>
                        <div class="col-sm-12 col-md-3">
                            <select name="state_id" id="state_id" class="form-control" required>
                                <option>-- Select State --</option>
                                <?php if(!empty($statelist)){
                                    foreach($statelist as $list){ ?>
                                    <option value="<?php echo $list['id']; ?>"><?php echo $list['name']; ?></option>
                                <?php } } ?>
                            </select>
                        </div>
                        <label class="col-sm-12 col-md-1 col-form-label">District</label>
                        <div class="col-sm-12 col-md-3">
                            <select name="district_id" id="district_id" class="form-control" required>
                                <option>-- Select District --</option>
                            </select>
                        </div> 
                        <label class="col-sm-12 col-md-1 col-form-label">pincode</label>
                        <div class="col-sm-12 col-md-3">
                            <input type="number" name="pincode" value="" id="pincode" placeholder="Enter Pincode" class="form-control">
                        </div>  
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-12 col-md-1 col-form-label">Address</label>
                        <div class="col-sm-12 col-md-11">
                            <textarea name="address" cols="40" rows="3" id="address" placeholder="Address" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <input type="submit" name="addsupplier" value="Add Supplier" class="btn btn-success btn-block btn-sm form-control">
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </form>                   
            </div>        
</section>
<script>
    $(document).ready(function(e) {
        $('body').on('change', '#state_id', function() {
            var stateid = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/masterkey/ajax_getdistrict'); ?>",
                method: "POST",
                async: false,
                data: {
                    stateid: stateid
                },
                dataType: "json",
                success: function(data) {
                    //console.log(data);                  
                    $('#district_id').html(data);
                }
            })
        });
    });
</script>
   
    