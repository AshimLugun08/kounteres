<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card shadow" style="border-radius:10px;">
                    <div class="card-header" style="background:#cb5c5c; border-radius:10px 10px 0 0;">
                        <h3 class="card-title" style="color:white;">View Product Details</h3>
                    </div>

                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover; padding:25px;">

                        <!-- BASIC DETAILS -->
                        <h4 class="section-title">Basic Details</h4>
                        <div class="row">
                            <div class="col-lg-3">
                                <label>Product SKU</label>
                                <input type="text" class="form-control" value="<?= $product->sku ?>" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Product Name</label>
                                <input type="text" class="form-control" value="<?= $product->name ?>" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Category</label>
                                <input type="text" class="form-control" value="<?= $product->category_name ?>" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Sub Category</label>
                                <input type="text" class="form-control" value="<?= $product->subcategory_name ?>" disabled>
                            </div>
                        </div>


                        <!-- RELIGION / RANGE / TYPES / CUSTOMIZED / CEREMONY -->
                        <hr>
                        <div class="row">

                            <div class="col-md-3">
    <h6 class="section-title" style="color:black;">Religion:
        <span>
            <?php 
            $selected_religion = explode(',', $product->religion);
            $labels = [];

            foreach ($religion as $rel) {
                if (in_array($rel->name, $selected_religion)) {
                    $labels[] = $rel->name;
                }
            }

            echo implode(', ', $labels);
            ?>
        </span>
    </h6>
</div>
<div class="col-md-3">
    <h6 class="section-title" style="color:black;">Range:
        <span>
            <?php 
            $selected_range = explode(',', $product->range);
            $labels = [];

            foreach ($range as $r) {
                if (in_array($r->name, $selected_range)) {
                    $labels[] = $r->name;
                }
            }

            echo implode(', ', $labels);
            ?>
        </span>
    </h6>
</div>


                            <div class="col-md-3">
                                <h6 class="section-title" style="color:black;">Card Types: <span>
                                    <?php foreach ($types as $t): ?>
                                        <?php if (strpos($product->type, $t->name) !== false): ?>
                                            <label><?= $t->name ?></label>
                                        <?php endif; ?>
                                    <?php endforeach; ?></span>
                                </h6>
                            </div>

                            <div class="col-md-3">
                                <h6 class="section-title" style="color:black;">Customized Cards: <span>
                                    <?php foreach ($customized as $c): ?>
                                        <?php if (strpos($product->custom, $c->name) !== false): ?>
                                            <label><?= $c->name ?></label>
                                        <?php endif; ?>
                                    <?php endforeach; ?></span>
                                </h6>
                            </div>

                            <div class="col-md-3">
                                <h6 class="section-title" style="color:black;">Ceremonies: <span>
                                    <?php foreach ($ceremonies as $cer): ?>
                                        <?php if (strpos($product->ceremony, $cer->name) !== false): ?>
                                            <label><?= $cer->name ?></label>
                                        <?php endif; ?>
                                    <?php endforeach; ?></span>
                                </h6>
                            </div>

                            <div class="col-md-3">
                                <h6 class="section-title" style="color:black;">Styles: <span>
                                    <?php foreach ($styless as $s): ?>
                                        <?php if (strpos($product->style, $s['name']) !== false): ?>
                                            <label><?= $s['name'] ?></label>
                                        <?php endif; ?>
                                    <?php endforeach; ?></span>
                                </h6>
                            </div>

                            <div class="col-md-3">
                                <h6 class="section-title" style="color:black;">Themes: <span>
                                    <?php foreach ($themes as $th): ?>
                                        <?php if (strpos($product->theme, $th['name']) !== false): ?>
                                            <label><?= $th['name'] ?></label>
                                        <?php endif; ?>
                                    <?php endforeach; ?></span>
                                </h6>
                            </div>

                        </div>


                        <!-- ORIENTATION / UNIT PRICE -->
                        <hr>
                        <h4 class="section-title">Product Options</h4>
                        <div class="row">

                            <div class="col-lg-3">
                                <label>Per Unit Price</label>
                                <input type="text" class="form-control" value="<?= $product->unit_price ?>" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Orientation</label>
                                <input type="text" class="form-control" value="<?= $product->orientation ?>" disabled>
                            </div>

                        </div>


                        <!-- PRODUCT IMAGES -->
                        <hr>
                        <h4 class="section-title">Product Images</h4>
                        <div class="row">
                            <div class="col-lg-3">
                                <label>Thumbnail</label><br>
                                <?php if ($product->thumb): ?>
                                    <img src="<?= base_url($product->thumb) ?>" class="img-thumbnail" style="max-width:140px;">
                                <?php endif; ?>
                            </div>

                            <?php for ($i=1; $i<=5; $i++):
                                $g = "gallery$i"; ?>
                                <div class="col-lg-3">
                                    <label>Gallery <?= $i ?></label><br>
                                    <?php if ($product->$g): ?>
                                        <img src="<?= base_url($product->$g) ?>" class="img-thumbnail" style="max-width:140px;">
                                    <?php endif; ?>
                                </div>
                            <?php endfor; ?>
                        </div>


                        <!-- PRODUCT INFO -->
                        <hr>
                        <h4 class="section-title">Additional Information</h4>
                        <div class="row">

                            <div class="col-lg-3">
                                <label>Brand Name</label>
                                <input type="text" value="<?= $product->brand ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Color Name</label>
                                <input type="text" value="<?= $product->color ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Video URL</label>
                                <input type="text" value="<?= $product->video_url ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Price on Request</label>
                                <input type="text" value="<?= $product->price_on_request ?>" class="form-control" disabled>
                            </div>

                        </div>


                        <!-- PRICING -->
                        <hr>
                        <h4 class="section-title">Pricing</h4>
                        <div class="row">

                            <div class="col-lg-3">
                                <label>Cost Price</label>
                                <input type="text" value="<?= $product->cost_price ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Sale Price</label>
                                <input type="text" value="<?= $product->sale_price ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>B2B Price</label>
                                <input type="text" value="<?= $product->b2b_price ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>B2B Affiliate %</label>
                                <input type="text" value="<?= $product->b2b_affiliate ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Paper GSM</label>
                                <input type="text" value="<?= $product->gsm ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Lamination</label>
                                <input type="text" value="<?= $product->lamination ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Minimum Quantity</label>
                                <input type="text" value="<?= $product->min_qty ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Purchased Quantity</label>
                                <input type="text" value="<?= $product->pur_qty ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Quantity Multiple</label>
                                <input type="text" value="<?= $product->qty_mul ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Shape</label>
                                <input type="text" value="<?= $product->shape ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Material Type</label>
                                <input type="text" value="<?= $product->mat_type ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Weight</label>
                                <input type="text" value="<?= $product->weight ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Dimensions</label>
                                <input type="text" value="<?= $product->dimensions ?>" class="form-control" disabled>
                            </div>

                            <div class="col-lg-3">
                                <label>Printing Type</label>
                                <input type="text" value="<?= $product->printing_type ?>" class="form-control" disabled>
                            </div>

                        </div>


                        <!-- ATTRIBUTES -->
                        <hr>
                        <h4 class="section-title">Attributes</h4>
                        <div class="row">

                            <div class="col-lg-6">
                                <label>Tooltip</label>
                                <input type="text" class="form-control"
                                       value="<?php foreach($tooltips as $tip){ if($product->tooltip==$tip['id']) echo $tip['name']; } ?>"
                                       disabled>
                            </div>

                            <div class="col-lg-6">
                                <label>Premade / Custom</label>
                                <input type="text" class="form-control" value="<?= $product->premade ?>" disabled>
                            </div>

                        </div>


                        <!-- DESCRIPTION -->
                        <hr>
                        <h4 class="section-title">Product Description</h4>
                        <div class="p-3" style="background:white; border-radius:7px; border:1px solid #ddd;">
                            <?= $product->description ?>
                        </div>


                        <!-- STATUS -->
                        <hr>
                        <h4 class="section-title">Status</h4>
                        <div class="row">

                            <div class="col-lg-3">
                                <label>B2B Stock</label><br>
                                <span class="badge badge-info"><?= $product->b2b_stock ?></span>
                            </div>

                            <div class="col-lg-3">
                                <label>Product Status</label><br>
                                <span class="badge badge-success"><?= $product->status ?></span>
                            </div>

                        </div>

                        <br><br>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<style>
.section-title {
    font-weight:600;
    color:#2c3e50;
    margin-bottom:10px;
}
.img-thumbnail {
    border:2px solid #ddd;
    border-radius:10px;
    padding:4px;
}
</style>
