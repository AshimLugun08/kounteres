<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title" style="color:white;">Add New Product</h3>
                    </div>

                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                        <form action="<?php echo base_url('adminpanel/manage/save_product'); ?>" method="POST" enctype="multipart/form-data">

                            <!-- PRODUCT BASIC DETAILS -->
                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Product SKU</label>
                                    <input type="text" name="sku" class="form-control">
                                </div>
                                <div class="col-lg-3">
                                    <label>Product Name <span style="color:red">*</span></label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-lg-3">
                                    <label>Category</label>
                                    <select name="category" class="form-control">
                                        <option value="">Select Category</option>
                                        <?php if (!empty($categories)) {
                                            foreach ($categories as $cat) { ?>
                                                <option value="<?php echo $cat->id; ?>"><?php echo $cat->name; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <label>Sub Category</label>
                                    <select name="subcategory" class="form-control">
                                        <option value="">Select Sub Category</option>
                                        <?php if (!empty($subcategories)) {
                                            foreach ($subcategories as $sub) { ?>
                                                <option value="<?php echo $sub->id; ?>"><?php echo $sub->sub_name; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- RELIGION -->
                            <label><b>Select Religion</b></label>
                            <div class="row px-3">
                                <?php if (!empty($religion)) {
                                    foreach ($religion as $rel) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="religion[]" value="<?php echo $rel->name; ?>">
                                            <?php echo $rel->name; ?>
                                        </label>
                                <?php }
                                } ?>
                            </div>

                            <hr>

                            <label><b>Select Range</b></label>
                            <div class="row px-3">
                                <?php if (!empty($range)) {
                                    foreach ($range as $r) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="range[]" value="<?php echo $r->name; ?>">
                                            <?php echo $r->name; ?>
                                        </label>
                                <?php }
                                } ?>
                            </div>


                            <!-- CARD TYPES -->
                            <hr>
                            <label><b>Select Type</b></label>
                            <div class="row px-3">
                                <?php if (!empty($types)) {
                                    foreach ($types as $t) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="type[]" value="<?php echo $t->name; ?>"> <?php echo $t->name; ?>
                                        </label>
                                <?php }
                                } ?>
                            </div>

                            <!-- CUSTOMIZED CARDS -->
                            <hr>
                            <label><b>Select Customized Card</b></label>
                            <div class="row px-3">
                                <?php if (!empty($customized)) {
                                    foreach ($customized as $c) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="custom[]" value="<?php echo $c->name; ?>"> <?php echo $c->name; ?>
                                        </label>
                                <?php }
                                } ?>
                            </div>

                            <!-- CEREMONIES -->
                            <hr>
                            <label><b>Select Ceremony</b></label>
                            <div class="row px-3">
                                <?php if (!empty($ceremonies)) {
                                    foreach ($ceremonies as $cer) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="ceremony[]" value="<?php echo $cer->name; ?>"> <?php echo $cer->name; ?>
                                        </label>
                                <?php }
                                } ?>
                            </div>

                            <!-- styless -->
                            <hr>
                            <label><b>Select Style</b></label>
                            <div class="row px-3">
                                <?php if (!empty($styless)) {
                                    foreach ($styless as $s) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="style[]" value="<?php echo $s['name']; ?>"> <?php echo $s['name']; ?>
                                        </label>
                                <?php }
                                } ?>
                            </div>

                            <!-- THEMES -->
                            <hr>
                            <label><b>Select Theme</b></label>
                            <div class="row px-3">
                                <?php if (!empty($themes)) {
                                    foreach ($themes as $th) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="theme[]" value="<?php echo $th['name']; ?>"> <?php echo $th['name']; ?>
                                        </label>
                                <?php }
                                } ?>
                            </div>

                            <!-- PRICE & ORIENTATION -->
                            <hr>
                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Per Unit Price</label>
                                    <select name="unit_price" class="form-control">
                                        <option value="">Select Unit</option>
                                        <?php if (!empty($units)) {
                                            foreach ($units as $u) { ?>
                                                <option value="<?php echo $u->name; ?>"><?php echo $u->name; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>

                                <div class="col-lg-3">
                                    <label>Orientation</label>
                                    <select name="orientation" class="form-control">
                                        <option value="">Select Orientation</option>
                                        <?php if (!empty($orientation)) {
                                            foreach ($orientation as $o) { ?>
                                                <option value="<?php echo $o['name']; ?>"><?php echo $o['name']; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- IMAGE UPLOADS -->
                            <hr>
                            <label><b>Upload Images</b></label>
                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Thumbnail Image (500×500)</label>
                                    <input type="file" name="thumb" class="form-control">
                                </div>
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                    <div class="col-lg-3">
                                        <label>Gallery Image <?php echo $i; ?> (800×700)</label>
                                        <input type="file" name="gallery<?php echo $i; ?>" class="form-control">
                                    </div>
                                <?php } ?>
                            </div>

                            <!-- PRODUCT INFO -->
                            <hr>
                            <div class="row">
                                <div class="col-lg-3"><label>Brand Name</label><input type="text" name="brand" class="form-control"></div>
                                <div class="col-lg-3"><label>Color Name</label><input type="text" name="color" class="form-control"></div>
                                <div class="col-lg-3"><label>Video URL</label><input type="text" name="video_url" class="form-control"></div>
                                <div class="col-lg-3"><label>Price on Request</label>
                                    <select name="price_on_request" class="form-control">
                                        <option>No</option>
                                        <option>Yes</option>
                                    </select>
                                </div>
                            </div>

                            <!-- PRICING DETAILS -->
                            <div class="row">
                                <div class="col-lg-3"><label>Cost Price</label><input type="text" name="cost_price" class="form-control"></div>
                                <div class="col-lg-3"><label>Sale Price</label><input type="text" name="sale_price" class="form-control"></div>
                                <div class="col-lg-3"><label>B2B Price</label><input type="text" name="b2b_price" class="form-control"></div>
                                <div class="col-lg-3"><label>B2B Affiliate %</label><input type="text" name="b2b_affiliate" class="form-control"></div>


                                <div class="col-lg-3"><label>Paper GSM</label><input type="text" name="gsm" class="form-control"></div>
                                <div class="col-lg-3">
                                    <label>Lamination</label>
                                    <select name="lamination" class="form-control">
                                        <option value="">Select Lamination Type</option>
                                        <?php if (!empty($lamination)) {
                                            foreach ($lamination as $p) { ?>
                                                <option value="<?php echo $p['name']; ?>"><?php echo $p['name']; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-lg-3"><label>Minimum Quantity</label><input type="text" name="min_qty" class="form-control"></div>
                                <div class="col-lg-3"><label>Purchased Quantity</label><input type="text" name="pur_qty" class="form-control"></div>
                                <div class="col-lg-3"><label>Quantity (in Multiple of)</label><input type="text" name="qty_mul" class="form-control"></div>
                                <div class="col-lg-3"><label>Shape</label>
                                    <select name="shape" class="form-control">
                                        <option value="">Select Shape</option>
                                        <?php if (!empty($shapes)) {
                                            foreach ($shapes as $p) { ?>
                                                <option value="<?php echo $p['name']; ?>"><?php echo $p['name']; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-lg-3"><label>Material Type</label><input type="text" name="mat_type" class="form-control"></div>
                                <div class="col-lg-3"><label>Weight</label><input type="text" name="weight" class="form-control"></div>
                                <div class="col-lg-3"><label>Dimension</label><input type="text" name="dimensions" class="form-control"></div>
                                <div class="col-lg-3">
                                    <label>Product Printing Type</label>
                                    <select name="printing_type" class="form-control">
                                        <option value="">Select Printing Type</option>
                                        <?php if (!empty($printing)) {
                                            foreach ($printing as $p) { ?>
                                                <option value="<?php echo $p['name']; ?>"><?php echo $p['name']; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- PRINTING TYPE -->
                            <div class="row mt-2">
                                <div class="col-lg-12">
                                    <label>Product Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="6">
                                        <?php echo isset($product->description) ? $product->description : ''; ?>
                                    </textarea>
                                </div>

                            </div>

                            <!-- ATTRIBUTES -->
                            <hr>
                            <div class="row">
                                <div class="col-lg-6">
                                    <label>Attribute 1 (Tooltip)</label>
                                    <select name="tooltip" class="form-control">
                                        <option value="">Select Tooltip</option>
                                        <?php if (!empty($tooltips)) {
                                            foreach ($tooltips as $tip) { ?>
                                                <option value="<?php echo $tip['name']; ?>"><?php echo $tip['name']; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-lg-6">
                                    <label>Premade / Custom Card</label>
                                    <select name="premade" class="form-control">
                                        <option value="">Select Type</option>
                                        <?php if (!empty($premades)) {
                                            foreach ($premades as $pre) { ?>
                                                <option value="<?php echo $pre['name']; ?>"><?php echo $pre['name']; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- SUBMIT -->
                            <div class="row mt-4">
                                <div class="col-lg-3">
                                    <label>B2B Stock</label><br>
                                    <label><input type="radio" name="b2b_stock" value="In Stock" checked> In Stock</label>
                                    <label class="ml-3"><input type="radio" name="b2b_stock" value="Out of Stock"> Out of Stock</label>
                                </div>
                                <div class="col-lg-3">
                                    <label>Product Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 submit" style="margin-top:32px;">
                                    <button type="submit" class="btn" style="background-color:#3498db;color:white;">Submit</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .col-lg-3 {
        margin-bottom: 15px;
    }

    th,
    td {
        text-align: center;
        vertical-align: middle !important;
    }

    @media (max-width:768px) {
        .submit {
            text-align: center;
        }
    }

    @media (min-width:769px) {
        .submit {
            text-align: left;
        }
    }

    .ck.ck-editor__main>.ck-editor__editable {
        height: 200px;
        border-color: var(--ck-color-base-border);
    }
</style>
<script>
    $(document).ready(function() {

        $("select[name='category']").change(function() {
            var category_id = $(this).val();

            $.ajax({
                url: "<?php echo base_url('adminpanel/manage/get_subcategories'); ?>",
                type: "POST",
                data: {
                    category_id: category_id
                },
                success: function(response) {
                    $("select[name='subcategory']").html(response);
                }
            });

        });

    });
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
</script>