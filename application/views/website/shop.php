<style>
    body {
        background: none;
    }

    .widget.widget_search .search-form input {
        border: 2px solid;
        border-radius: 10px;
        margin-top: 40px;
    }

    .ri-search-line:before {
        position: absolute;
        top: 39px;
        left: 6px;
    }
</style>

<script type="text/javascript">
    $('body').on('change', '#searchyourproducts', function() {
        var search = $('#searchyourproducts').val();
        window.location.href = "<?= base_url('website/shop'); ?>?search=" + search;

    });
</script>

<?php
if (isset($_GET['catid'])) {
    $catid = $_GET['catid'];

    $allproducts = $this->db->get_where('product', array('cat_id' => $catid, 'prodtype' => 'product', 'status' => 1, 'publish_status' => 1))->result_array();
} elseif (isset($_GET['search'])) {
    $keyword = $_GET['search'];
    $allproducts = $this->db->like('product_name', $keyword, 'both')->get_where('product', array('prodtype' => 'product', 'status' => 1, 'publish_status' => 1))->result_array();
} elseif (isset($_GET['dash_cat'])) {
    $dash_catid = $_GET['dash_cat'];
    $allproducts = $this->db->get_where('product', array('cat_id' => $dash_catid, 'prodtype' => 'product', 'status' => 1, 'publish_status' => 1))->result_array();
} else {
    $allproducts = $this->db->get_where('product', array('prodtype' => 'product', 'status' => 1, 'publish_status' => 1))->result_array();
}

//   echo "<pre>"; 
//  print_r($allproducts);die;

?>


<!-- bredcrumb Area Start-->
<!-- <section class="breadcrumb-area">
    <div class="banner-bg-img"></div>
    <div class="banner-shape-1"><img src="<?= base_url('web_assets/img/banner/shape-1.png'); ?>" alt="img"></div>
    <div class="banner-shape-2"><img src="<?= base_url('web_assets/img/banner/shape-2.png'); ?>" alt="img"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 align-self-center">
                <div class="banner-inner text-center">
                    <h3>Choose you items</h3>
                    <h1>SHOP All Delicious Meals</h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= base_url('website/index'); ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="<?= base_url('website/shop'); ?>">Shop</a></li>
                        </ul>
                    </nav>
                </div>
            </div>€
        </div>
    </div>
</section> -->
<!-- breadcrumb Area End -->
<?php //print_r($sub_cat); die; 
?>
<style>
    .single-item-wrap:hover {
        box-shadow: none;
        /* border-radius: 12px 12px 0px 0px; */
    }

    .widget-title {
        margin-top: 10px;
    }

    .row-contant::-webkit-scrollbar {
        height: 0px;
        /* Customize scrollbar height */
    }

    .row-contant::-webkit-scrollbar-thumb {
        background-color: #f33d5a;
        /* Customize scrollbar color */
        border-radius: 4px;

    }

    .row-contant::-webkit-scrollbar-track {
        background-color: #f1f1f1;
    }

    @media(max-width:450px) {
        .shop-area {
            padding: 0px;
        }

        .sub_cat_text {
            display: none !important;
        }

        .row-contant {
            border-bottom-right-radius: 0px !important;
            border-top-right-radius: 0px !important;
        }

        .single-item-wrap {
            margin-bottom: 26px !important;
        }
    }

    .widget {
        background: none !important;
    }

    .widget img {
        width: 84px !important;
        height: 84px !important;
    }

    #category_list {
        overflow: auto;
        /* gap: 35px; */
    }

    #category_list li {
        white-space: nowrap !important;
    }

    @media screen and (max-width: 320px) {
        .center-tex {
            position: relative !important;
            top: -18px !important;
        }
    }

    .pd-top-120 {
        padding-top: 75px !important;
    }

    .single-item-wrap {
        margin-bottom: 0px !important;
    }

    @media(max-width:490px) {
        .cat_section {
            margin: 0px !important;
        }
    }
</style>


<!-- shop Area Start-->
<section class="shop-area pd-top-120 pd-bottom-120">
    <div class="container-fluid">
        <!-- <div class="container"> -->
        <div class="row justify-content-center">

            <div class="col-lg-12" style="padding-top:10px; background: rgb(251 226 234)">
                <div class="container">
                    <?php if (!empty($prodcat)) { ?>
                        <div class="col-lg-12 order-lg-first">
                            <div class="sidebar-area">
                                <!-- <div class="widget widget_search">
                                <form class="search-form">
                                    <div class="form-group">
                                        <input type="text" id="searchyourproducts" placeholder="Search your itmes">
                                    </div>
                                    <button class="submit-btn" type="submit"><i class="ri-search-line"></i></button>
                                </form>
                            </div> -->
                                <div class="widget widget_categories style-2" style="margin-bottom: 3px;">
                                    <div class="cat_section" style="display: flex; justify-content: space-between; margin: 0px 34px;">
                                        <div>
                                            <h4 class="widget-title" style="font-size: 18px;"><a href="<?php echo base_url(); ?>">Home</a> / <span style="color:#a22d51"><?php 
                                            if(!empty($main_cat)){
                                                echo $main_cat['name'];
                                            }
                                             ?></span></h4>
                                        </div>
                                        <div>
                                            <!-- <div class="switch">
                                                <input type="radio" class="switch-input category_toggle" name="view" value="11" id="week" <?php if ($prod_type == 11) { ?>checked <?php } ?>>
                                                <label for="week" class="switch-label switch-label-off">Non Veg</label>
                                                <input type="radio" class="switch-input category_toggle" name="view" value="10" id="month" <?php if ($prod_type == 10) { ?>checked <?php } ?>>
                                                <label for="month" class="switch-label switch-label-on">Veg</label>
                                                <span class="switch-selection"></span>
                                            </div> -->
                                        </div>
                                    </div>
                                    <input type="hidden" value="<?php echo $dash_prod; ?>" id="current_selected">
                                    <!-- <ul class="side_cat" id="category_list" style="display: flex; margin: 0px 20px; box-shadow: rgba(17, 17, 26, 0.1) 0px 1px 0px;">

                                    <?php
                                    if (!empty($prodcat)) {
                                        foreach ($prodcat as $cat) { ?>
                                            <li style=" <?php if ($cat['id'] == $dash_prod) { ?> <?php } ?>     width: -webkit-fill-available; border-radius:10px; display: flex; justify-content: center; align-items: center; margin-bottom: 5px !important;">
                                                <a href="?dash_cat=<?= $cat['id']; ?>" style="<?php if ($cat['id'] == $dash_prod) { ?> color: white; <?php } ?> width: max-content;">
                                                    <div class="row" style="width: 113%;">
                                                        <div class="col-md-12" style="padding-right: 0px;padding-right: 0px; display: flex; justify-content: center;">
                                                            <img loading="lazy" src="<?= base_url($cat['image_path']); ?>" alt="img" style="width: 100%;border-radius: 50%; margin: 0px;">

                                                        </div>
                                                        <div class="col-md-12" style="display: flex; justify-content: center;padding: 0px 0px 0px 12px;">
                                                            <p class="text-left" style="margin: 0px; <?php if ($cat['id'] == $dash_prod) { ?>  <?php } ?>"><?= $cat['name']; ?></p>

                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                    <?php }
                                    } ?>
                                </ul> -->
                                </div>
                                <!-- <a class="d-block mb-5" href="#"><img class="w-100" src="<?= base_url('web_assets/img/ad1.png'); ?>" alt="img"></a> -->
                            </div>
                        </div>
                    <?php } ?>
                    <style>
                        @media(max-width:545px) {
                            .sub_cat_row {
                                padding: 0px 10px 30px 10px !important;
                            }
                        }

                        .dashboardcatImg {
                            border-radius: 50% !important;
                        }
                    </style>
                    <?php if (!empty($main_cat)) { ?>
                        <div class="row">
                            <div style="display: flex; overflow-x: hidden; white-space: nowrap; gap: 15px;">
                                <div class="sub_cat_text" style="display:none !important;background: #f33d5a;padding: 0px 9px;display: flex;justify-content: center;align-items: center;border-bottom-left-radius: 26px;border-top-left-radius: 26px;color: white;font-weight: bolder;">
                                    <span>Sub Category</span>
                                </div>
                                <div class="sub_cat_row row-contant" style="display: flex; overflow-x: auto; white-space: nowrap; padding: 0px 49px 0px 49px;gap: 45px; width: 100%;  border-bottom-right-radius: 27px; border-top-right-radius: 27px;">
                                    <a href="<?= base_url('website/shop/?dash_cat=' . $main_cat['id']); ?>">
                                        <div class="subcat_card" data-id="<?php $main_cat['id'] ?>" data_subcat="all" style="min-width: 111px; padding-bottom: 20px !important; border-bottom: 3px solid red; color: white;text-align: center;padding: 5px; flex-shrink: 0;font-weight: bolder;">
                                            <div class="dashboardcat">
                                                <img loading="lazy" src="<?= base_url($main_cat['image_path']); ?>" alt="dashboard category" class="dashboardcatImg" style="width: 80px; height: 80px;">
                                                <div class="center-tex" style="font-size:10px; color: black;  padding-top:10px; letter-spacing: 1px;">All</div>
                                            </div>
                                        </div>
                                    </a>
                                    <?php if (!empty($subcategory) && $subcategory != "") {

                                        foreach ($subcategory as $cat) { ?>

                                            <div class="subcat_card" data-id=<?php echo $cat['id']; ?> data_subcat="notall" style="min-width: 111px;padding-bottom: 20px !important;color: #f33d5a;text-align: center;padding: 5px; flex-shrink: 0;font-weight: bolder; cursor:pointer">
                                                <div class="dashboardcat">
                                                    <!-- <a href="<?= base_url('website/shop/?dash_cat=' . $cat['id']); ?>"> -->
                                                    <img loading="lazy" src="<?= base_url($cat['image_path']); ?>" alt="dashboard category" class="dashboardcatImg" style="width: 80px; height: 80px;">
                                                    <!-- </a> -->
                                                    <div class="center-tex" style="font-size:10px; color: black; padding-top:10px; letter-spacing: 1px;"><?= $cat['name'] ?>
                                                    </div>
                                                </div>
                                            </div>
                                    <?php }
                                    } ?>
                                </div>

                            </div>
                        </div>
                </div>
            </div>
            <style>
                #food_list {
                    /* display: flex;
                    flex-wrap: wrap; */
                    display: grid;
                    grid-template-columns: repeat(3, minmax(10rem, 30rem));
                    gap: 1.5rem;

                    /* grid-template-rows: repeat(auto-fill, minmax(20rem, 1fr)); */
                    grid-auto-columns: 100%;
                    /* gap: 1rem; */
                    overflow: hidden;
                    margin-top: 36px;
                }

                @media(min-width:490px) and (max-width:770px) {
                    #food_list {
                        grid-template-columns: repeat(2, minmax(10rem, 30rem));
                    }

                    .pd-top-120 {
                        padding-top: 0px !important;
                    }
                }

                @media(max-width:490px) {
                    #food_list {
                        grid-template-columns: repeat(1, minmax(10rem, 30rem));
                    }

                    .pd-top-120 {
                        padding-top: 0px !important;
                    }

                    .mob_navbar {
                        margin: 0px !important;
                    }

                    .sub_cat_row {
                        padding: 0px !important;
                    }
                }

                .container {
                    max-width: 1320px !important;
                }

                .single-item-wrap {
                    display: flex;
                    flex-direction: column;
                    height: 85%;
                    /* Makes all cards take full height */
                }

                .wrap-details {
                    flex-grow: 1;
                    /* Ensures the content fills remaining space */
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                }

                @media(max-width:451px) {
                    .single-item-wrap {
                        height: 95% !important;
                        /* Makes all cards take full height */
                    }
                }

                @media (min-width: 430px) {
                    .shop-area{
                        padding-bottom: 0px !important;
                    }
                    
                }

                /* .main_prod {
                            margin-bottom: 30px;
                        } */
            </style>
        <?php } ?>
        <?php
        if (!empty($search)) {
            echo "<div style='font-size: larger; font-weight: bolder;'>Your Search Result: $search</div>";
        }
        ?>
        <div class="container" <?php if (empty($products)) { ?> style="padding: 0px 0px 0px 0px !important;" <?php } ?>>
            <div class="row" id="food_list" <?php if (empty($products)) { ?> style="margin: 0px 0px 0px 0px;" <?php } ?>>
                <?php if (!empty($products)) {


                    foreach ($products as $product) {
                        $prod_id = $product['id'];
                        $allrating = $this->db->get_where('rating', array('product_id' => $prod_id))->result_array();
                        $totolrating = count($allrating);
                        if($product['publish_status'] != 0){
                        // echo $product['publish_status'];
                        ?>
                        <div class="col-12 main_prod" <?php if ($product['publish_status'] != 0) { ?> onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'" <?php } else { echo ''; } ?>>

                            <div class="single-item-wrap" style="cursor: pointer;">
                                

                                <div class="thumb" style="object-fit: fill;">
                                <?php if ($product['publish_status'] == 0) {
                                ?>
                                    <div style="top: 21px; left: 20px; width: 90%; border-top-left-radius: 21px; border-top-right-radius: 21px; position:absolute; z-index:90; background:#3f3e3e; display: flex; justify-content: center; align-items: center; padding-top: 0px; color: #fff; font-size: x-large; font-weight: 900; letter-spacing: 5px;">
                                        <span>Out Of Stock</span>
                                    </div>
                                <?php
                                } ?>
                                    <?php $product_img = json_decode($product['product_image']); ?>
                                    <img loading="lazy" src="<?= base_url($product_img[0]); ?>" class="productimage" alt="img" style="border-radius: 21px; width:100%; <?php if($product['publish_status'] == 0) { echo "filter: grayscale(1);"; } ?> object-fit: fill;">
                                </div>
                                <div class="wrap-details">
                                    <h5 style="margin-bottom: 0px; line-height: 20px;"><a href=" <?php if ($product['publish_status'] != 0) { ?> <?= base_url('website/singleProduct/' . $product['id']); ?>" <?php } else { echo ''; } ?> style="font-size: 17px;">
                                            <?= $product['product_name']; ?> </a></h5>
                                    <p style="font-size: 13px;margin-bottom: -5px;"><?php echo $product['prod_label'] ?></p>
                                    <p style="font-size: 13px;"><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>
                                    <h6 class="price" style="font-size:15px">₹ <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '₹' . $product['rate']; ?></s></span> <span>( <?php echo round((($product['rate'] - $product['price']) / $product['rate']) * 100); ?>% )</span> </h6>

                                    <div style="display: flex; justify-content:space-between; align-items:center; margin-bottom:20px">
                                        <div style="display: flex; align-items:center">
                                            <span style="background: #ffc107; display: flex; width: 21px; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px;">Today in 90 min</span>
                                        </div>
                                        <div>
                                            <button type="button" class="btn-sm <?php if($product['publish_status'] == 0) { echo "btn-outline-danger"; }else { echo "btn-danger"; }?>" style="width: 89px; <?php if($product['publish_status'] == 0) { echo "opacity: 0.5; pointer-events: none;"; } ?>"><?php if($product['publish_status'] == 0) { echo "<i class='far fa-bell'></i> Add+"; } else { echo "Add +"; } ?></button>
                                        </div>
                                    </div>

                                    <div class="wrap-footer" style="font-size:15px">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php }
                    }


                    foreach ($products as $product) {
                        $prod_id = $product['id'];
                        $allrating = $this->db->get_where('rating', array('product_id' => $prod_id))->result_array();
                        $totolrating = count($allrating);
                        if($product['publish_status'] == 0){
                        // echo $product['publish_status'];
                        ?>
                        <div class="col-12 main_prod" <?php if ($product['publish_status'] != 0) { ?> onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'" <?php } else { echo ''; } ?>>

                            <div class="single-item-wrap" style="cursor: pointer;">
                                

                                <div class="thumb" style="object-fit: fill;">
                                <?php if ($product['publish_status'] == 0) {
                                ?>
                                    <div style="top: 21px; left: 20px; width: 90%; border-top-left-radius: 21px; border-top-right-radius: 21px; position:absolute; z-index:90; background:#3f3e3e; display: flex; justify-content: center; align-items: center; padding-top: 0px; color: #fff; font-size: x-large; font-weight: 900; letter-spacing: 5px;">
                                        <span>Out Of Stock</span>
                                    </div>
                                <?php
                                } ?>
                                    <?php $product_img = json_decode($product['product_image']); ?>
                                    <img loading="lazy" src="<?= base_url($product_img[0]); ?>" class="productimage" alt="img" style="border-radius: 21px; width:100%; <?php if($product['publish_status'] == 0) { echo "filter: grayscale(1);"; } ?> object-fit: fill;">
                                </div>
                                <div class="wrap-details">
                                    <h5 style="margin-bottom: 0px; line-height: 20px;"><a href=" <?php if ($product['publish_status'] != 0) { ?> <?= base_url('website/singleProduct/' . $product['id']); ?>" <?php } else { echo ''; } ?> style="font-size: 17px;">
                                            <?= $product['product_name']; ?> </a></h5>
                                    <p style="font-size: 13px;margin-bottom: -5px;"><?php echo $product['prod_label'] ?></p>
                                    <p style="font-size: 13px;"><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>
                                    <h6 class="price" style="font-size:15px">₹ <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '₹' . $product['rate']; ?></s></span> <span>( <?php echo round((($product['rate'] - $product['price']) / $product['rate']) * 100); ?>% )</span> </h6>

                                    <div style="display: flex; justify-content:space-between; align-items:center; margin-bottom:20px">
                                        <div style="display: flex; align-items:center">
                                            <span style="background: #ffc107; display: flex; width: 21px; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px;">Today in 90 min</span>
                                        </div>
                                        <div>
                                            <button type="button" class="btn-sm <?php if($product['publish_status'] == 0) { echo "btn-outline-danger"; }else { echo "btn-danger"; }?>" style="width: 89px; <?php if($product['publish_status'] == 0) { echo "opacity: 0.5; pointer-events: none;"; } ?>"><?php if($product['publish_status'] == 0) { echo "<i class='far fa-bell'></i> Add+"; } else { echo "Add +"; } ?></button>
                                        </div>
                                    </div>

                                    <div class="wrap-footer" style="font-size:15px">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php }
                    }
                } else { ?>
                    <div class="col-md-12 col-12" style="padding: 0px;">
                        
                    </div>
                    <div class="col-md-12 col-12" style="padding: 0px;">
                        <center>
                            <!-- <h4>Sorry, Result Not Found!!</h4> -->
                             <img src="<?= base_url('assets/images/zestyy_coming_soon.jpg'); ?>" alt="img" style="width: 100%; height: 100%; object-fit: contain;">
                        </center>
                    </div>

                <?php } ?>

            </div>
        </div>
        <style>
            .switch {
                position: relative;
                height: 26px;
                width: 120px;
                margin: 3px auto;
                background: rgba(0, 0, 0, 0.25);
                border-radius: 3px;
                -webkit-box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.3), 0 1px rgba(255, 255, 255, 0.1);
                box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.3), 0 1px rgba(255, 255, 255, 0.1);
            }

            .switch-label {
                position: relative;
                z-index: 2;
                float: left;
                width: 58px;
                line-height: 26px;
                font-size: 11px;
                color: rgba(34, 34, 34, 0.4);
                text-align: center;
                text-shadow: 0 1px 1px rgba(0, 0, 0, 0.45);
                cursor: pointer;
            }

            .switch-label:active {
                font-weight: bold;
            }

            .switch-label-off {
                padding-left: 2px;
            }

            .switch-label-on {
                padding-right: 2px;
            }


            .switch-input {
                display: none;
            }

            .switch-input:checked+.switch-label {
                font-weight: bold;
                color: rgba(255, 255, 255, 0.65);
                text-shadow: 0 1px rgba(255, 255, 255, 0.25);
                -webkit-transition: 0.15s ease-out;
                -moz-transition: 0.15s ease-out;
                -ms-transition: 0.15s ease-out;
                -o-transition: 0.15s ease-out;
                transition: 0.15s ease-out;
                -webkit-transition-property: color, text-shadow;
                -moz-transition-property: color, text-shadow;
                -ms-transition-property: color, text-shadow;
                -o-transition-property: color, text-shadow;
                transition-property: color, text-shadow;
            }

            .switch-input:checked+.switch-label-on~.switch-selection {
                left: 60px;
                /* Note: left: 50%; doesn't transition in WebKit */
            }

            .switch-selection {
                position: absolute;
                z-index: 1;
                top: 2px;
                left: 2px;
                display: block;
                width: 58px;
                height: 22px;
                border-radius: 3px;
                background-image:
                    <?php if ($prod_type == 11) { ?> -webkit-linear-gradient(top, #9e2d50, #ed405d);
                <?php } else { ?>-webkit-linear-gradient(top, black, green);
                <?php } ?>-webkit-box-shadow: inset 0 1px rgba(255, 255, 255, 0.5), 0 0 2px rgba(0, 0, 0, 0.2);
                box-shadow: inset 0 1px rgba(255, 255, 255, 0.5), 0 0 2px rgba(0, 0, 0, 0.2);
                -webkit-transition: left 0.15s ease-out;
                -moz-transition: left 0.15s ease-out;
                -ms-transition: left 0.15s ease-out;
                -o-transition: left 0.15s ease-out;
                transition: left 0.15s ease-out;
            }

            .switch-blue .switch-selection {
                background-color: #3aa2d0;
                background-image: -webkit-gradient(linear, left top, left bottom, color-stop(0%, #4fc9ee), color-stop(100%, #3aa2d0));
                background-image: -webkit-linear-gradient(top, #4fc9ee, #3aa2d0);
                background-image: -moz-linear-gradient(top, #4fc9ee, #3aa2d0);
                background-image: -ms-linear-gradient(top, #4fc9ee, #3aa2d0);
                background-image: -o-linear-gradient(top, #4fc9ee, #3aa2d0);
                background-image: linear-gradient(top, #4fc9ee, #3aa2d0);
            }

            .switch-yellow .switch-selection {
                background-color: #c4bb61;
                background-image: -webkit-gradient(linear, left top, left bottom, color-stop(0%, #e0dd94), color-stop(100%, #c4bb61));
                background-image: -webkit-linear-gradient(top, #e0dd94, #c4bb61);
                background-image: -moz-linear-gradient(top, #e0dd94, #c4bb61);
                background-image: -ms-linear-gradient(top, #e0dd94, #c4bb61);
                background-image: -o-linear-gradient(top, #e0dd94, #c4bb61);
                background-image: linear-gradient(top, #e0dd94, #c4bb61);
            }

            .widget_categories {
                padding: 0px 0px !important;
            }

            .widget_categories.style-2 ul li {
                margin-bottom: 0px !important;
                margin: 8px 0px;
            }

            .side_cat li:hover {
                /* background: #f8476029; */
                /* color: black; */
                font-weight: bolder;
                transition: all 0.3s;
            }
        </style>
        <!-- <?php if (!empty($prodcat)) { ?>
                <div class="col-lg-3 order-lg-first">
                    <div class="sidebar-area">
                        <div class="widget widget_search">
                            <form class="search-form">
                                <div class="form-group">
                                    <input type="text" id="searchyourproducts" placeholder="Search your itmes">
                                </div>
                                <button class="submit-btn" type="submit"><i class="ri-search-line"></i></button>
                            </form>
                        </div>
                        <div class="widget widget_categories style-2">
                            <div style="display: flex; justify-content:space-around; ">
                                <div>
                                    <h4 class="widget-title">Categories</h4>
                                </div>
                                <div>
                                    <div class="switch">
                                        <input type="radio" class="switch-input category_toggle" name="view" value="11" id="week" <?php if ($prod_type == 11) { ?>checked <?php } ?>>
                                        <label for="week" class="switch-label switch-label-off">Non Veg</label>
                                        <input type="radio" class="switch-input category_toggle" name="view" value="10" id="month" <?php if ($prod_type == 10) { ?>checked <?php } ?>>
                                        <label for="month" class="switch-label switch-label-on">Veg</label>
                                        <span class="switch-selection"></span>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" value="<?php echo $dash_prod; ?>" id="current_selected">
                            <ul class="side_cat" id="category_list">

                                <?php
                                if (!empty($prodcat)) {
                                    // echo PRE;
                                    // print_r($prodcat); die;
                                    foreach ($prodcat as $cat) { ?>
                                        <li style=" <?php if ($cat['id'] == $dash_prod) { ?>background: #f5435e; <?php } ?> padding: 5px 20px; border-radius:5px">
                                            <a href="?dash_cat=<?= $cat['id']; ?>" <?php if ($cat['id'] == $dash_prod) { ?> style="color: white;" <?php } ?>> <img src="<?= base_url($cat['image_path']); ?>" alt="img" style="width: 30px;height: 30px;border-radius: 20px;">
                                                <?= $cat['name']; ?></a>
                                        </li>
                                <?php }
                                } ?>
                            </ul>
                        </div> -->
        <!-- <a class="d-block mb-5" href="#"><img class="w-100" src="<?= base_url('web_assets/img/ad1.png'); ?>" alt="img"></a> -->
        <!-- </div>
                </div>
            <?php } ?> -->
        </div>
    </div>
</section>
<style>
    #top_loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 4px;
        background: #f33d5a;
        /* Change color as needed */
        z-index: 9999;
        transition: width 0.3s ease-in-out, opacity 0.3s;
    }

    .error-msg {
        color: red;
        text-align: center;
        font-weight: bold;
        margin-top: 10px;
    }
</style>

<script>
    $('.category_toggle').click(function() {
        if ($(this).val() == 11) {
            $('.switch-selection').css('background-image', '-webkit-linear-gradient(top, #9e2d50, #ed405d)');
        } else {
            $('.switch-selection').css('background-image', '-webkit-linear-gradient(top, black, green)');
        }
    })
</script>

<script>
    $('.category_toggle').click(function() {
        let type = $(this).val();
        let current_selected = $("#current_selected").val();

        $.ajax({
            method: "post",
            url: "<?php echo base_url("admin/masterkey/changefoodtype"); ?>",
            data: {
                type: type,
                current_selected: current_selected
            },
            success: function(response) {
                // console.log(response);
                $('#category_list').html(response);
            }
        })
    });


    <?php if (!empty($sub_cat)) {
    ?>

        let id = <?php echo $sub_cat; ?>;

        // Reset styles for all cards
        // $('.subcat_card').css({
        //     'background': '#e5e5e5',
        //     'color': '#f33d5a'
        // });

        // // Highlight selected card
        // $(this).css({
        //     'background': 'rgb(95, 95, 95)',
        //     'color': 'white'
        // });

        // Clear food list and show top loader
        $('#food_list').html('<div id="top_loader"></div>');
        $('#top_loader').css({
            'width': '0%',
            'opacity': '1'
        }).animate({
            width: '100%'
        }, 300);

        $.ajax({
            method: "POST",
            url: "<?php echo base_url('website/getproductbysubcat'); ?>",
            data: {
                id: id
            },
            xhr: function() {
                let xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        let percentComplete = (evt.loaded / evt.total) * 100;
                        $('#top_loader').css('width', percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(res) {
                $('#food_list').html(res);
                $('.single-item-wrap').css("backgroung", "red");
                $('#top_loader').animate({
                    width: '100%'
                }, 300, function() {
                    $(this).css({
                        'opacity': '0'
                    });
                });
            },
            error: function() {
                $('#food_list').html('<p class="error-msg">Failed to load products. Try again.</p>');
                $('#top_loader').css({
                    'width': '100%',
                    'background': 'red'
                }).fadeOut(500);
            }
        });
    <?php
    } ?>
    $('.subcat_card').click(function() {
        let id = $(this).attr('data-id');
        let data_subcat = $(this).attr('data_subcat');

        // Reset styles for all cards
        $('.subcat_card').css({
            'border-bottom': 'none',
            // 'color': '#f33d5a'
        });

        // Highlight selected card
        $(this).css({
            'border-bottom': '3px solid red',
            // 'color': 'white'
        });

        // Clear food list and show top loader
        $('#food_list').html('<div id="top_loader"></div>');
        $('#top_loader').css({
            'width': '0%',
            'opacity': '1'
        }).animate({
            width: '100%'
        }, 300);

        $.ajax({
            method: "POST",
            url: "<?php echo base_url('website/getproductbysubcat'); ?>",
            data: {
                id: id,
                data_subcat: data_subcat
            },
            xhr: function() {
                let xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        let percentComplete = (evt.loaded / evt.total) * 100;
                        $('#top_loader').css('width', percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(res) {
                $('#food_list').html(res);
                $('.single-item-wrap').css("backgroung", "red");
                $('#top_loader').animate({
                    width: '100%'
                }, 300, function() {
                    $(this).css({
                        'opacity': '0'
                    });
                });
            },
            error: function() {
                $('#food_list').html('<p class="error-msg">Failed to load products. Try again.</p>');
                $('#top_loader').css({
                    'width': '100%',
                    'background': 'red'
                }).fadeOut(500);
            }
        });
    });
</script>