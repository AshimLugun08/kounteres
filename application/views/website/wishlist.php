<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart</title>
    <?php include 'toplink.php' ?>
</head>

<body>
    <?php include 'navbar.php' ?>
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url("website/index"); ?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Shop <span></span> Fillter
                </div>
            </div>
        </div>
        <?php // print_r($wishlist); die; 
        ?>
        <div class="container mb-30 mt-50">
            <div class="row">
                <div class="col-xl-10 col-lg-12 m-auto">
                    <div class="mb-50">
                        <h1 class="heading-2 mb-10">Your Wishlist</h1>
                        <h6 class="text-body">There are <span class="text-brand"><?php echo $wishlistCount ?></span> products in this list</h6>
                    </div>
                    <div class="table-responsive shopping-summery">
                        <table class="table table-wishlist">
                            <thead style="border: 1px solid #14d114!important;">
                                <tr class="main-heading">
                                    <th class="custome-checkbox start pl-30">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="">
                                    </th>
                                    <th scope="col" colspan="2">Product</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Action</th>
                                    <th scope="col" class="end">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($wishlist)) {
                                    // print_r($wishlist); die;
                                    $finalAmount = 0;
                                    foreach ($wishlist as $value) {
                                        $image = json_decode($value['product']['path']);
                                        // print_r($image); die;
                                ?>
                                        <tr class="pt-30  fetchrec">
                                            <td class="custome-checkbox pl-30">
                                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="">
                                            </td>
                                            <td class="image product-thumbnail pt-40">
                                                <img src="<?php echo api_url($image[0]); ?>" alt="#">
                                            </td>
                                            <td class="product-des product-name">
                                                <h6 class="mb-5"><a class="product-name mb-10 text-heading" href="shop-product-right.html"><?php echo $value['product']['product_name'] ?></a></h6>
                                                <div class="product-rate-cover">
                                                    <div class="product-rate d-inline-block">
                                                        <div class="product-rating" style="width:90%"></div>
                                                    </div>
                                                    <span class="font-small ml-5 text-muted"> (4.0)</span>
                                                </div>

                                                <h6 class="mb-5"><a class="product-name mb-10 text-heading" href="#"><?php echo $value['attr']['name'] . ' - ' . $value['attribute_value'] ?></a></h6>
                                            </td>
                                            <?php
                                            $product_details = $this->db->get_where("product_detail", array('prod_id' => $value['product']['id'], 'attr_value' => '"' . $value['attribute']['id'] . '"'))->row_array();
                                            // print_r($product_details); die;
                                            $price = $product_details['attr_offerprice'];
                                            ?>
                                            <td class="price" data-title="Price">
                                                <h4 class="text-body">₹<?php echo $price ?> </h4>
                                            </td>

                                            <td class="text-right" data-title="Cart">
                                                <a href="<?php echo base_url('website/wishlisttocart?wishlist_id=' . $value['cart_id']); ?>" class="btn btn-sm">Add to cart</a>
                                            </td>
                                            <td class="action text-center" data-title="Remove">
                                                <a href="<?php echo base_url('website/deletefromwishlist?wishlist_id=' . $value['cart_id']) ?>" class="text-body"><i class="fi-rs-trash" style="color:red;font-size:25px;"></i></a>
                                            </td>
                                        </tr>
                                <?php }
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php' ?>
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="<?php echo file_url('assets/imgs/banner/logo.png') ?>" style="width:20%;" alt="" />
                </div>
            </div>
        </div>
    </div>
    <?php include 'footerlink.php' ?>
</body>

</html>