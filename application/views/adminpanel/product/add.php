<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <?php echo form_open_multipart('admin/product/addproducts', 'id="myform"'); ?>
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8"></div>
                            <?php if ($this->session->role == '1') { ?>
                                <div class="col-md-4">
                                    <b>Publish Product : </b>
                                    <label class="switch">
                                        <input type="checkbox" name='publish_status' class="my_checker check" value='1'>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Product Name<span class="text-danger">*</span> </label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_input(array('name' => 'product_name', 'class' => 'form-control', 'id' => 'product_name', 'placeholder' => 'Enter Product Name', 'required' => 'true')); ?>
                                    </div>

                                    <label class="col-sm-12 col-md-2 col-form-label">Main Category<spa class="text-danger">*</span></label>
                                    <div class="col-sm-12 col-md-4">
                                        <!-- <input name="cat_id" value=""> -->
                                        <?php echo form_dropdown(array('name' => 'cat_id', 'id' => 'maincat_id', 'class' => 'form-control'), $maincatoption); ?>
                                    </div>


                                    <!-- <label class="col-sm-12 col-md-2 col-form-label"><span class="text-danger">*</span></label> -->
                                    <!-- <div class="col-sm-12 col-md-4">
                                        <php echo form_upload(array('name' => 'variant_image[]', 'class' => 'form-control', 'accept' => '.jpg,.png,.jpeg', 'multiple' => 'true', 'required' => 'true')); ?>
                                    </div> -->
                                </div>
                                <div class="form-group row">
                                    <!-- <label class="col-sm-12 col-md-2 col-form-label"> Category<span class="text-danger">*</span> </label>
                                    <div class="col-sm-12 col-md-4">
                                        <php echo form_dropdown(array('name' => 'subcat_id', 'id' => 'subcat_id', 'class' => 'form-control subcat_id',), $category); ?>
                                        <php echo form_dropdown(array('name' => 'subcat_id', 'id' => 'subcat_id', 'class' => 'form-control'), $subcatoption); ?>
                                    </div> -->


                                    <label class="col-sm-12 col-md-2 col-form-label"> Category<span class="text-danger">*</span> </label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_dropdown(array('name' => 'subcat_id', 'id' => 'subcat_id', 'class' => 'form-control subcat_id', 'required' => 'true'), $category); ?>
                                        <!-- <php echo form_dropdown(array('name' => 'subcat_id', 'id' => 'subcat_id', 'class' => 'form-control'), $subcatoption); ?> -->
                                    </div>
                                    <label class="col-sm-12 col-md-2 col-form-label">Sub Category<span class="text-danger">*</span></label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_dropdown(array('name' => 'lowcat_id', 'id' => 'lowcat_id', 'class' => 'form-control', 'required' => 'true'), $lowcatoption); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Gst Rate </label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_dropdown(array('name' => 'gst_rate', 'id' => 'gst_rate', 'class' => 'form-control', 'required' => 'true'), $gstrateoption); ?>
                                    </div>
                                    <label class="col-sm-12 col-md-2 col-form-label">Brand</label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_dropdown(array('name' => 'brand_id', 'id' => 'brand_id', 'class' => 'form-control'), $brandoption); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <!-- <label class="col-sm-12 col-md-2 col-form-label">HSN/SAC </label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_input(array('name' => 'hsn', 'class' => 'form-control', 'id' => 'hsn', 'placeholder' => 'Enter HSN Code')); ?>
                                    </div> -->
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Manufacture Date</label>
                                    <div class="col-sm-12 col-md-4">
                                        <input type="date" name="mfd" id="mfd" max="<?php echo date('Y-m-d', strtotime('-1day')); ?>" class="form-control">
                                    </div>
                                    <label class="col-sm-12 col-md-2 col-form-label">Expiry Date</label>
                                    <div class="col-sm-12 col-md-4">
                                        <input type="date" name="expiry" id="expiry" min="<?php echo date('Y-m-d', strtotime('+1day')); ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Delivery Charge</label>
                                    <div class="col-sm-12 col-md-4">
                                        <input type="text" name="delivery_charge" id="delivery_charge" class="form-control" placeholder="Enter the delivery charge">
                                    </div>
                                    <label class="col-sm-12 col-md-2 col-form-label">Product Images<span class="text-danger">*</span></label>
                                    <div class="col-sm-12 col-md-4">
                                        <fieldset class='scheduler-border' id='attri_section'>
                                            <div class="copy_div">
                                                <div class="row">
                                                    <div class="col-sm-11">
                                                        <input type="file" name="variant_image[]" class="form-control bsf upload-file" id="imgall" onchange="readURL(this);" required>
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <button type='button' class="btn btn-success btn-sm addbsf" data-max-size="102400"><i class="fas fa-plus"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                                <!-- <div class="form-group row">
                                </div> -->
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Product Description<span class="text-danger">*</span> </label>
                                    <div class="col-md-12">
                                        <?php echo form_textarea(array('name' => 'desp', 'id' => 'product_desp', 'class' => 'form-control ckeditor')); ?>
                                    </div>
                                </div>
                                <!-- <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Product Description<span class="text-danger">*</span> </label>
                                    <div class="col-md-12">
                                        <?php echo form_textarea(array('name' => 'desp', 'id' => 'product_desp', 'class' => 'form-control')); ?>
                                    </div>
                                </div> -->
                                <fieldset class='scheduler-border' id='attri_section'>
                                    <div class="copy_div">
                                        <div class="form-group row">
                                            <label class="col-sm-12 col-md-2 col-form-label">Attribute<span class='text-danger'>*</span></label>
                                            <div class="col-sm-12 col-md-3">
                                                <?php $attribute_option[] = '-- Select Attribute --'; ?>
                                                <?php echo form_dropdown(array('name' => 'attr_id[]', 'id' => 'attr_id', 'class' => 'attr_id form-control', 'required' => 'true'), $attribute_option); ?>
                                            </div>
                                            <div class="col-sm-12 col-md-4 attr_valuepart">
                                                <?php $attrvalue_option[] = '-- Select Attribute Value --'; ?>
                                                <?php echo form_dropdown(array('name' => 'attr_value[0][]', 'id' => 'attr_value', 'class' => 'form-control attr_value'), $attrvalue_option); ?>
                                            </div>
                                            <div class="col-sm-12 col-md-1 text-center" style="visibility: hidden;">
                                                <input type='hidden' class="hid_val" value='0' />
                                                <button type='button' class="btn btn-success addsecbtn"><i class="fas fa-plus"></i></button>
                                            </div>
                                            <div class="col-sm-12 col-md-1">Select For Price Variant</div>
                                            <div class="col-sm-12 col-md-1 text-center">
                                                <input type='checkbox' name='price_variant[0]' class="form-control price_variant" value='1' disabled />
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <small>Note: Barcode of product will auto generate during adding of product !!(list on <span style="color:blue">Product barcode</span> submenu)</small><br>
                                <button type="button" id='generate_table' class="btn btn-secondary">Generate Price Entry Table</button>
                                <fieldset class='' id="price_table" style="display: none;margin-top:20px !important">
                                </fieldset>
                                <fieldset class='scheduler-border hidden' id='set_content'>
                                </fieldset>
                                <div class="form-group row">
                                    <div class="col-md-3"></div>
                                    <div class="col-sm-2 col-md-6">
                                        <?php
                                        echo form_hidden('prodtype', 'product');
                                        echo form_submit('addproducts', 'Add Product', array('class' => 'btn btn-success btn-sm form-control', 'id' => 'submit-btn'));
                                        ?>
                                        <button type="button" class="btn btn-danger btn-sm cancel-edit hidden">Cancel</button>
                                    </div>
                                    <div class="col-md-3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</section>
<script>
    $('body').on('change', '.subcat_id', function() {
        // var catid = $('#maincat_id').val();
        // alert('jdskfcj')
        var subcat = $(this).val();
        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_getlowcategoryup'); ?>",
            method: "POST",
            async: false,
            data: {
                subcat: subcat
                // catid: catid
            },
            dataType: "json",
            success: function(data) {
                $('#lowcat_id').html(data.lowcat);
                // $('#brand_id').html(data.brand);
                // $('#attr_id').html(data.attribute);    
            }
        })
    });

    $('body').on('change', '.attr_id', function() {
        var attrid = $(this).val();
        var index = $(this).closest('.copy_div').find('.hid_val').val();
        var that = $(this);
        disableoption()
        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_getattributevalue'); ?>",
            method: "POST",
            async: false,
            data: {
                attrid: attrid,
                index: index
            },
            success: function(data) {
                that.closest('.copy_div').find('.attr_valuepart').html(data);
                that.closest('.copy_div').find('.attr_value').select2({
                    placeholder: {
                        id: '', // the value of the option
                        text: '-- Select Multiple Attribute Value--'
                    }
                });
                that.closest('.copy_div').find('.attr_value').trigger('change');
                that.closest('.copy_div').find('.price_variant').show();
            }
        })
    });


    // ..........................
    $('body').on('keyup', '.barcode', function() {
        var barcode = $(this).val();
        var that = $(this);
        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_checkbarcode'); ?>",
            method: "POST",
            data: {
                barcode: barcode
            },
            success: function(data) {
                if (data == true) {
                    alert('Barcode Already Exist !!');
                    that.val('');
                }
            }
        });
    });
    $('body').on('change', '.attr_offerprice', function() {
        var offer_price = Number($(this).closest('tr').find('.attr_offerprice').val());
        var pro_price = Number($(this).closest('tr').find('.attr_price').val());
        var disc_price = pro_price - offer_price;
        // alert(offer_price+'---'+pro_price);
        if (pro_price == 0) {
            alert('First Enter Product Price');
            $(this).closest('tr').find('.attr_offerprice').val('');

        } else if (offer_price > pro_price) {
            alert('Offer Price Not Greater then Price');
            $(this).closest('tr').find('.attr_offerprice').val('');
        } else {
            disc = (disc_price / pro_price) * 100;
            disc = disc.toFixed(2);
            $(this).closest('tr').find('.attr_discount').val(disc);
        }
    });
    $('body').on('keyup', '.attr_discount', function() {
        var pro_price = $(this).closest('tr').find('.attr_price').val();
        var disc = ($(this).closest('tr').find('.attr_discount').val()) / 100;
        if (pro_price != 0) {
            var disc_amt = pro_price * disc;
            var offer_price = pro_price - disc_amt;
            $(this).closest('tr').find('.attr_offerprice').val(offer_price);

        } else {
            alert('First Enter Product Price');
            $('.attr_offerprice').val('');
            $('.attr_discount').val('');
        }
    });
    $('body').on('change', '#maincat_id', function() {
        var catid = $(this).val();
        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_getsubcategory'); ?>",
            method: "POST",
            async: false,
            data: {
                catid: catid
            },
            dataType: "json",
            success: function(data) {
                console.log(data);
                $('#subcat_id').html(data.subcat);

                $('#brand_id').html(data.brand);
                $('.attr_id').html(data.attribute);
            }
        })
    });



    $('body').on('change', '#state_id', function() {
        var stateid = $(this).val();

        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_getdistrict'); ?>",
            method: "POST",
            async: false,
            data: {
                stateid: stateid
            },
            dataType: "json",
            success: function(data) {
                console.log(data);
                $('#district_id').html(data.district);
            }
        })
    });
    $('body').on('change', '#district_id', function() {
        var districtid = $(this).val();
        var stateid = $('#state_id').val();

        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_getcity'); ?>",
            method: "POST",
            async: false,
            data: {
                districtid: districtid,
                stateid: stateid
            },
            dataType: "json",
            success: function(data) {
                $('#pincode_id').html(data.city);
            }
        })
    });
    $('body').on('change', '#quantity_id', function() {
        var variant = $(this).val();
        console.log(variant);
        var modelentry = $('#get_content').html();
        $('#set_content').html('');
        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_calvariant'); ?>",
            method: "POST",
            async: false,
            data: {
                variant: variant
            },
            dataType: "json",
            success: function(list) {
                if (list == 0) {
                    $('#set_content').addClass('hidden');
                } else {
                    for (var i = 0; i < list; i++) {
                        $('#set_content').append(modelentry);
                    }
                    $('#set_content').removeClass('hidden');
                }
            }
        })
    });

    // $('body').on('change', '.attr_id', function() {
    //     var attrid = $(this).val();
    //     var index = $(this).closest('.copy_div').find('.hid_val').val();
    //     var that = $(this);
    //     disableoption()
    //     $.ajax({
    //         url: "<?php echo base_url('admin/product/ajax_getattributevalue'); ?>",
    //         method: "POST",
    //         async: false,
    //         data: {
    //             attrid: attrid,
    //             index: index
    //         },
    //         success: function(data) {
    //             that.closest('.copy_div').find('.attr_valuepart').html(data);
    //             that.closest('.copy_div').find('.attr_value').select2({
    //                 placeholder: {
    //                     id: '', // the value of the option
    //                     text: '-- Select Multiple Attribute Value--'
    //                 }
    //             });
    //             that.closest('.copy_div').find('.attr_value').trigger('change');
    //             that.closest('.copy_div').find('.price_variant').show();
    //         }
    //     })
    // });

    $('body').on('click', '.addsecbtn', function() {
        var content = $(this).closest('.copy_div').html();
        var check_count = 0;
        $('#attri_section').append('<div class="copy_div new_part"><hr>' + content + '</div>');
        $('.new_part').find('.attr_valuepart').html(' <select name="attr_value[0][]" id="attr_value" class="form-control attr_value"> <option value=" ">-- Select Attribute Value --</option> </select>');
        $('.new_part').find('.addsecbtn').removeClass('btn-success addsecbtn').addClass('btn-danger removesectbtn').html('<i class="fas fa-trash"></i>');
        $('.removesectbtn').each(function(i, e) {
            check_count = Number(check_count) + 1;
        });
        $('.new_part').find('.hid_val').val(check_count);
        $('.new_part').find('.price_variant').attr('disabled', 'true');
        $('.new_part').find('.price_variant').attr('name', 'price_variant[' + check_count + ']');
        $('.new_part').closest('.copy_div').removeClass('new_part');
        disableoption();
    });

    $('body').on('click', '.removesectbtn', function() {
        $(this).closest('.copy_div').remove();
        var setter_val = 0;
        $('#attri_section').find('.copy_div').each(function(i, e) {
            $(e).find('.hid_val').val(setter_val);
            $(e).find('.price_variant').attr('name', 'price_variant[' + setter_val + ']');
            setter_val = Number(setter_val) + 1;
        });
        disableoption();
    });

    $('body').on('click', '.price_variant', function() {
        if ($(this).prop('checked') == true) {
            $(this).val('1');
        } else {
            $(this).val('0');
        }
    });

    $('body').on('change', '.attr_value', function() {
        var selected = $(this).val();
        if (selected == '') {
            $(this).closest('.copy_div').find('.price_variant').prop('checked', false);
            $(this).closest('.copy_div').find('.price_variant').attr('disabled', true);
        } else {
            $(this).closest('.copy_div').find('.price_variant').removeAttr('disabled');
        }
    });

    $('body').on('click', '#generate_table', function() {
        var attribute_value = [];
        $('.price_variant').each(function(i, e) {
            if ($(e).prop('checked') == true) {
                attribute_value.push($(e).closest('.copy_div').find('.attr_value').val());
            }
        });
        $.ajax({
            url: "<?php echo base_url('admin/product/ajax_getpricetable'); ?>",
            method: "POST",
            async: false,
            data: {
                attribute_value: attribute_value
            },
            success: function(data) {
                //console.log(data);
                $('#price_table').html(data);
                $('#price_table').show();
            }
        })
    });
    $('body').on('click', '.remove_attrprice', function() {
        $(this).closest('tr').remove();
    });
    $('body').on('change', '.check_status', function() {
        if ($(this).prop('checked') == true) {
            $(this).closest('tr').find('.add_avail_status').val('1');
        } else if ($(this).prop('checked') == false) {
            $(this).closest('tr').find('.add_avail_status').val('0');
        }
    });

    // .......................
    // let editor;
    // ClassicEditor
    //     .create(document.querySelector('#product_desp'), {

    //     })
    //     .then(newEditor => {
    //         editor = newEditor;

    //     }, editor => {
    //         console.log(editor);
    //     })
    //     .catch(error => {
    //         console.error(error);
    //     });

    $(document).ready(function(e) {



        $('#quantity_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Quantity Variant --'
            }
        });
        $('#state_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple States --'
            }
        });
        $('#district_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple District --'
            }
        });
        $('#pincode_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Pincode --'
            }
        });
        var table = $('.data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }],
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            "language": {
                "info": "_START_-_END_ of _TOTAL_ entries",
                searchPlaceholder: "Search"
            },
        });

    });
    $('body').on('click', '.addbsf', function() {
        var html = '<div class="row bsf_row"><div class="col-sm-11"><br><input type="file" name="variant_image[]" class="form-control bsf">  </div>  <div class="col-sm-1"><br><button type="button" class="btn btn-danger btn-sm removebsf"><i class="fas fa-trash"></i></button></div><hr></div>';
        $(this).closest('.copy_div').append(html);
    });
    $('body').on('click', '.removebsf', function() {
        $(this).closest('.row').remove();
    });

    function disableoption() {
        $('.attr_id').find('option').removeAttr('disabled');
        $('.attr_id').each(function() {
            val = $(this).val();
            if (val != ' ') {
                $('.attr_id').not(this).find('option[value="' + val + '"]').attr('disabled', true);
            }
        });
    }
</script>