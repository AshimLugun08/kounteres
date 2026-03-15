<?php
// echo "<pre>";
// print_r($categories);
// print_r($subcategories);
// echo "</pre>";
?>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color: #cb5c5c;">
                        <h3 class="card-title" style="color:white;">Add New Product</h3>
                    </div>

                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                        <form action="<?php echo base_url('adminpanel/manage/update_product/' . $product->id); ?>" method="POST" enctype="multipart/form-data">


                            <!-- PRODUCT BASIC DETAILS -->
                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Product SKU</label>
                                    <input type="text" name="sku" value="<?php echo $product->sku; ?>" class="form-control">
                                </div>
                                <div class="col-lg-3">
                                    <label>Product Name <span style="color:red">*</span></label>
                                    <input type="text" name="name" value="<?php echo $product->name; ?>" class="form-control" required>
                                </div>
                                <div class="col-lg-3">
                                    <label>Category</label>
                                    <select name="category" class="form-control">
                                        <option value="">Select Category</option>

                                        <?php if (!empty($categories)) {
                                            foreach ($categories as $cat) { ?>
                                                <option value="<?php echo $cat->id; ?>" <?php echo ((int)$product->category === (int)$cat->id) ? 'selected' : ''; ?>>
                                                    <?php echo $cat->name; ?>
                                                </option>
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

                                                <option value="<?php echo $sub->id; ?>" <?php echo ((int)$product->subcategory === (int)$sub->id) ? 'selected' : ''; ?>>
                                                    <?php echo $sub->sub_name; ?>
                                                </option>

                                        <?php }
                                        } ?>
                                    </select>
                                </div>


                            </div>

                            <!-- RELIGION -->
                            <hr>
                            <label><b>Select Religion</b></label>
                            <div class="row px-3">

                                <?php
                                // Convert saved comma-separated data to array
                                $selected_religion = !empty($product->religion) ? explode(',', $product->religion) : [];

                                if (!empty($religion)) {
                                    foreach ($religion as $rel) {
                                        $checked = in_array($rel->name, $selected_religion) ? 'checked' : '';
                                ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="religion[]" value="<?php echo $rel->name; ?>" <?php echo $checked; ?>>
                                            <?php echo $rel->name; ?>
                                        </label>
                                <?php
                                    }
                                }
                                ?>

                            </div>

                            <hr>
                            <label><b>Select Range</b></label>
                            <div class="row px-3">

                                <?php
                                $selected_range = !empty($product->range) ? explode(',', $product->range) : [];

                                if (!empty($range)) {
                                    foreach ($range as $r) {
                                        $checked = in_array($r->name, $selected_range) ? 'checked' : '';
                                ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="range[]" value="<?php echo $r->name; ?>" <?php echo $checked; ?>>
                                            <?php echo $r->name; ?>
                                        </label>
                                <?php
                                    }
                                }
                                ?>

                            </div>


                            <!-- CARD TYPES -->
                            <hr>
                            <label><b>Select Type</b></label>
                            <div class="row px-3">
                                <?php if (!empty($types)) {
                                    foreach ($types as $t) { ?>
                                        <label class="mr-3">
                                            <input type="checkbox" name="type[]" value="<?php echo $t->name; ?>" <?php echo (strpos($product->type, $t->name) !== false) ? 'checked' : ''; ?>>
                                            <?php echo $t->name; ?>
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
                                            <input type="checkbox" name="custom[]" value="<?php echo $c->name; ?>" <?php echo (strpos($product->custom, $c->name) !== false) ? 'checked' : ''; ?>>
                                            <?php echo $c->name; ?>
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
                                            <input type="checkbox" name="ceremony[]" value="<?php echo $cer->name; ?>" <?php echo (strpos($product->ceremony, $cer->name) !== false) ? 'checked' : ''; ?>>
                                            <?php echo $cer->name; ?>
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
                                            <input type="checkbox" name="style[]" value="<?php echo $s['name']; ?>" <?php echo (strpos($product->style, $s['name']) !== false) ? 'checked' : ''; ?>>
                                            <?php echo $s['name']; ?>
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
                                            <input type="checkbox" name="theme[]" value="<?php echo $th['name']; ?>" <?php echo (strpos($product->theme, $th['name']) !== false) ? 'checked' : ''; ?>>
                                            <?php echo $th['name']; ?>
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
                                                <option value="<?php echo $u->name; ?>" <?php echo ($product->unit_price == $u->name) ? 'selected' : ''; ?>>
                                                    <?php echo $u->name; ?>
                                                </option>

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
                                                <option value="<?php echo $o['name']; ?>" <?php echo ($product->orientation == $o['name']) ? 'selected' : ''; ?>>
                                                    <?php echo $o['name']; ?>
                                                </option>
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

                                    <?php if (!empty($product->thumb)) { ?>
                                        <img src="<?php echo base_url('/' . $product->thumb); ?>" alt="Thumbnail" style="width:100%; max-width:120px; margin-bottom:8px; border:1px solid #ddd; padding:3px;">
                                    <?php } ?>

                                    <input type="file" name="thumb" class="form-control">
                                </div>
                                <?php for ($i = 1; $i <= 5; $i++) {
                                    $galleryField = "gallery" . $i;
                                ?>
                                    <div class="col-lg-3">
                                        <label>Gallery Image <?php echo $i; ?> (800×700)</label>

                                        <?php if (!empty($product->$galleryField)) { ?>
                                            <img src="<?php echo base_url('/' . $product->$galleryField); ?>" alt="Gallery <?php echo $i; ?>" style="width:100%; max-width:120px; margin-bottom:8px; border:1px solid #ddd; padding:3px;">
                                        <?php } ?>

                                        <input type="file" name="gallery<?php echo $i; ?>" class="form-control">
                                    </div>
                                <?php } ?>

                            </div>

                            <!-- PRODUCT INFO -->
                            <hr>
                            <div class="row">
                                <div class="col-lg-3"><label>Brand Name</label><input type="text" name="brand" value="<?php echo $product->brand; ?>" class="form-control"></div>
                                <div class="col-lg-3"><label>Color Name</label><input type="text" name="color" value="<?php echo $product->color; ?>" class="form-control">
                                </div>
                                <div class="col-lg-3"><label>Video URL</label><input type="text" name="video_url" value="<?php echo $product->video_url; ?>" class="form-control">
                                </div>
                                <div class="col-lg-3"><label>Price on Request</label>
                                    <select name="price_on_request" class="form-control">
                                        <option <?php echo ($product->price_on_request == 'No') ? 'selected' : ''; ?>>No</option>
                                        <option <?php echo ($product->price_on_request == 'Yes') ? 'selected' : ''; ?>>Yes</option>

                                    </select>
                                </div>
                            </div>

                            <!-- PRICING DETAILS -->
                            <div class="row">
                                <div class="col-lg-3"><label>Cost Price</label><input type="text" name="cost_price" value="<?php echo $product->cost_price; ?>" class="form-control">
                                </div>
                                <div class="col-lg-3"><label>Sale Price</label><input type="text" name="sale_price" value="<?php echo $product->sale_price; ?>" class="form-control">
                                </div>
                                <div class="col-lg-3"><label>B2B Price</label><input type="text" name="b2b_price" value="<?php echo $product->b2b_price; ?>" class="form-control">
                                </div>
                                <div class="col-lg-3"><label>B2B Affiliate %</label><input type="text" name="b2b_affiliate" value="<?php echo $product->b2b_affiliate; ?>" class="form-control">
                                </div>


                                <div class="col-lg-3"><label>Paper GSM</label><input type="text" name="gsm" value="<?php echo $product->gsm; ?>" class="form-control"></div>
                                <div class="col-lg-3">
                                    <label>Lamination</label>
                                    <select name="lamination" class="form-control">
                                        <option value="">Select Lamination Type</option>
                                        <?php if (!empty($lamination)) {
                                            foreach ($lamination as $p) { ?>
                                                <option value="<?= $p['name']; ?>" <?= (isset($product->lamination) && trim($product->lamination) == trim($p['name'])) ? 'selected' : ''; ?>>
                                                    <?= $p['name']; ?>
                                                </option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>

                                <div class="col-lg-3"><label>Minimum Quantity</label><input type="text" name="min_qty" value="<?php echo $product->min_qty; ?>" class="form-control"></div>
                                <div class="col-lg-3"><label>Purchased Quantity</label><input type="text" name="pur_qty" value="<?php echo $product->pur_qty; ?>" class="form-control"></div>
                                <div class="col-lg-3"><label>Quantity (in Multiple of)</label><input type="text" name="qty_mul" value="<?php echo $product->qty_mul; ?>" class="form-control"></div>
                                <div class="col-lg-3">
                                    <label>Shape</label>
                                    <select name="shape" class="form-control">
                                        <option value="">Select Shape</option>
                                        <?php if (!empty($shapes)) {
                                            foreach ($shapes as $p) { ?>
                                                <option value="<?= $p['name']; ?>" <?= (isset($product->shape) && trim($product->shape) == trim($p['name'])) ? 'selected' : ''; ?>>
                                                    <?= $p['name']; ?>
                                                </option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>

                                <div class="col-lg-3"><label>Material Type</label><input type="text" name="mat_type" value="<?php echo $product->mat_type; ?>" class="form-control"></div>
                                <div class="col-lg-3"><label>Weight</label><input type="text" name="weight" value="<?php echo $product->weight; ?>" class="form-control"></div>
                                <div class="col-lg-3"><label>Dimension</label><input type="text" name="dimensions" value="<?php echo $product->dimensions; ?>" class="form-control"></div>
                            </div>

                            <!-- PRINTING TYPE -->
                            <div class="col-lg-3">
                                <label>Product Printing Type</label>
                                <select name="printing_type" class="form-control">
                                    <option value="">Select Printing Type</option>
                                    <?php if (!empty($printing)) {
                                        foreach ($printing as $p) { ?>
                                            <option value="<?php echo $p['name']; ?>" <?php echo ($product->printing_type == $p['name']) ? 'selected' : ''; ?>>
                                                <?php echo $p['name']; ?>
                                            </option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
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
                                                <option value="<?php echo $tip['id']; ?>" <?php echo ($product->tooltip == $tip['id']) ? 'selected' : ''; ?>>
                                                    <?php echo $tip['name']; ?>
                                                </option>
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
                                                <option value="<?php echo $pre['name']; ?>" <?php echo ($product->premade == $pre['name']) ? 'selected' : ''; ?>>
                                                    <?php echo $pre['name']; ?>
                                                </option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>

                            </div>

                            <!-- SUBMIT -->
                            <div class="row mt-4">
                                <div class="col-lg-3">
                                    <label>B2B Stock</label><br>
                                    <label><input type="radio" name="b2b_stock" value="In Stock" <?php echo ($product->b2b_stock == 'In Stock') ? 'checked' : ''; ?>> In Stock</label>
                                    <label class="ml-3"><input type="radio" name="b2b_stock" value="Out of Stock" <?php echo ($product->b2b_stock == 'Out of Stock') ? 'checked' : ''; ?>> Out of Stock</label>
                                </div>
                                <div class="col-lg-3">
                                    <label>Product Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Active" <?php echo ($product->status == 'Active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="Inactive" <?php echo ($product->status == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>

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
</style>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
</script>