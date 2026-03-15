<?php
$contentarray = $this->Website_model->getall_cartcontentlist();
$alloffers = $this->Api_model->get_offersdata(array('t1.active' => 1, 't2.status' => 1));
if (!empty($contentarray)) {
    $cart_total = count($contentarray);
} else {
    $cart_total = 0;
}
// print_r($contentarray);
$cartdata = $contentarray;
$cart_total = $cart_total;
$alloffers = $alloffers;
?>

<style>
    .row-contant::-webkit-scrollbar {
        height: 4px;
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



    .switch {
        position: relative;
        height: 26px;
        width: 120px;
        margin: 20px auto;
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
        background-image: -webkit-linear-gradient(top, #9e2d50, #ed405d);
        -webkit-box-shadow: inset 0 1px rgba(255, 255, 255, 0.5), 0 0 2px rgba(0, 0, 0, 0.2);
        box-shadow: inset 0 1px rgba(255, 255, 255, 0.5), 0 0 2px rgba(0, 0, 0, 0.2);
        -webkit-transition: left 0.15s ease-out;
        -moz-transition: left 0.15s ease-out;
        -ms-transition: left 0.15s ease-out;
        -o-transition: left 0.15s ease-out;
        transition: left 0.15s ease-out;
    }

    body {
        background: none;
        font-family: Roboto, sans-serif;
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

    /* @media (max-width:600px) {
        #carouselExampleControls {
            margin-top: 74px !important;
        }
    } */
</style>

<style>
    .mobile-view {
        /*display: none;*/
    }

    .mobile_category_toggle {
        display: none !important;
    }

    .desktop_category_toggle {
        display: flex !important;
    }

    @media(max-width:430px) {
        .desktop-view {
            display: none;
        }

        .carousel-item img {
            aspect-ratio: 9 / 3 !important;
        }

        /* .swapper-customer {
            gap: 0px !important;
        } */

        .customer_review {
            width: 100% !important;
        }

        .thumb img {
            border-radius: 10px 10px 0 0 !important;
        }

        .wrap-details {
            margin-top: auto !important;
        }

        .mobile_category_toggle {
            display: flex !important;
        }

        .desktop_category_toggle {
            display: none !important;
        }

        .mobile-view {
            display: contents;
            justify-content: space-between;
        }

        .title {
            font-size: large !important;
            margin: 0px !important;
        }

        .sub_title {
            font-size: 12px !important;
        }

        #bestseller_container {
            padding: 0px 25px !important;
        }

        #bestseller_container2 {
            margin-top: 19px !important;
        }

        .switch-selection {
            width: 50%;
        }

        .switch-label {
            float: unset;
        }

        .category-toggle {
            display: flex;
            gap: 20px;
            width: 100%;
            padding: 0px 20px;
            justify-content: center;
            align-items: center;
            /* border-radius: 30px; */
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
            overflow: hidden;
            /* box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); */
            background: #f8f9fa;
        }

        .category-toggle input {
            display: none;
        }

        .category-toggle label {
            flex: 1;
            text-align: center;
            padding: 4px 0;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
            background-color: #6c757d;
            /* Default Gray */
            border-radius: 7px;
        }

        .category-toggle label:first-of-type {
            border-right: 2px solid white;
        }

        /* Default checked Non Veg */
        .category-toggle input[id="nonveg"]:checked+label {
            background-color: #e73c54;
            /* Red */
        }

        .category-toggle input[id="veg"]:checked+label {
            background-color: green;
            /* Green */
        }

        #carouselExampleControls {
            margin-top: auto !important;
            margin-top: 5px;
        }

        .carousel-inner {
            padding: 7px;
        }

        .carousel-inner img {
            border-radius: 10px !important;
            padding: 0px !important;

        }

        #top-slider {
            padding: 0px !important;
        }
    }

    .top_container {
        position: relative;
        top: 110px;
    }

    .category-toggle {
        display: flex;
        gap: 20px;
        width: 100%;
        padding: 0px 20px;
        justify-content: center;
        align-items: center;
        /* border-radius: 30px; */
        border-bottom-left-radius: 5px;
        border-bottom-right-radius: 5px;
        overflow: hidden;
        /* box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); */
        background: #f8f9fa;
    }

    .category-toggle input {
        display: none;
    }

    .category-toggle label {
        flex: 1;
        text-align: center;
        padding: 4px 0;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        color: white;
        background-color: #6c757d;
        /* Default Gray */
        border-radius: 7px;
    }

    .category-toggle label:first-of-type {
        border-right: 2px solid white;
    }

    /* Default checked Non Veg */
    .category-toggle input[id="nonveg"]:checked+label {
        background-color: #e73c54;
        /* Red */
    }

    .category-toggle input[id="veg"]:checked+label {
        background-color: green;
        /* Green */
    }

    @media(max-width:600px) {
        .top_container {
            top: 82px;
        }
    }

    .carousel-item img {
        aspect-ratio: 9 / 2;
    }
</style>

<div class="container top_container mobile-view">
    <div class="section-title text-center" style="margin-bottom:0px">

        <!-- <h3 class="sub-title">Dashboard Category</h3> -->

        <!-- <div>
                <h2 class="title" style="font-family:auto">Top Categories</h2>
            </div> -->
        <div>
            <!-- <label>Non Veg</label>&nbsp;&nbsp;<input type="checkbox">&nbsp;&nbsp;<label>Veg</label> -->
            <!-- <div class="switch" style="margin:auto; width: -webkit-fill-available;">
                    <input type="radio" class="switch-input category_toggle" name="view" value="11" id="week" checked>
                    <label for="week" class="switch-label switch-label-off" style="text-align: center;">Non Veg</label>
                    <input type="radio" class="switch-input category_toggle" name="view" value="10" id="month">
                    <label for="month" class="switch-label switch-label-on" style="text-align: center;">Veg</label>
                    <span class="switch-selection"></span>
                </div> -->

            <div class="category-toggle mobile_category_toggle" style="display: flex; gap: 10px;">
                <div style="width: 50%;">
                    <input type="radio" class="switch-input category_toggle" name="view" value="11" id="nonveg" checked>
                    <!-- <label for="nonveg" style="background-color: white;  padding: 6px 10px;  text-align: justify; width:100%; border:2px solid #e73c54; color:black"><span style="display: inline-flex; height: 22px; position: relative; top: -4px;padding: 2px 4px; text-align: center; border: 2px solid #e73c54; margin: 0px 2px;"><i class="fas fa-circle" style="font-size: x-small; color:#e73c54;position: relative;top: 2.4px;"></i></span>  -->
                    <div id="nonveg_box" style="cursor:pointer; display:flex; flex-direction:column; justify-content:center; align-items:center; border:2px solid #f3a0b8; background:#ffe0e9; border-radius: 10px;">
                        <div><label for="nonveg" style="background: none;  padding: 6px 10px;  text-align: justify; width:100%; color:black; border-right: none;"><span style="font-weight: 600; letter-spacing: 1px;">Non Veg</span></label></div>
                        <div><img src="<?php echo base_url("assets/images/nonveg_category.png"); ?>" style="height: 71px; padding-bottom: 11px;"></div>
                    </div>
                    <!-- Set initial red color -->
                </div>
                <div style="width: 50%;">

                    <input type="radio" class="switch-input category_toggle" name="view" value="10" id="veg">
                    <!-- <label for="veg" style="background-color: white; width:100%; padding: 6px 10px;  text-align: justify; border:2px solid rgb(224, 224, 224); color:black"><span style="display: inline-flex; height: 22px; position: relative; top: -4px;padding: 2px 4px; text-align: center; border: 2px solid rgb(0, 85, 7); margin: 0px 2px;"><i class="fas fa-circle" style="font-size: x-small; color:rgb(0, 85, 7);position: relative;top: 2.4px;"></i></span>  -->
                    <div id="veg_box" style="cursor:pointer; display:flex; flex-direction:column; justify-content:center; align-items:center; border:2px solid rgb(224, 224, 224); border-radius: 10px; background: #cfffd0;">
                        <div><label for="veg" style="background: none; width:100%; padding: 6px 10px;  text-align: justify; color:black; border-right: none;"><span style="font-weight: 600; letter-spacing: 1px;">Veg</span></label></div>
                        <div><img src="<?php echo base_url("assets/images/veg_category.png"); ?>" style="height: 71px; padding-bottom: 11px;"></div>
                    </div>
                    <!-- <label for="veg" style="width: 100%;">Veg</label> -->
                </div>
            </div>

            <div class="category-toggle desktop_category_toggle">
                <!-- <input type="radio" class="switch-input category_toggle2" name="view" value="11" id="nonveg" checked>
                <label for="nonveg" style="background-color: #e73c54;">Non Veg</label>
                <input type="radio" class="switch-input category_toggle2" name="view" value="10" id="veg">
                <label for="veg">Veg</label> -->
                <div style="width: 50%;">
                    <input type="radio" class="switch-input category_toggle" name="view" value="11" id="nonveg2" checked>
                    <label for="nonveg2" style="background-color: white;  padding: 6px 10px;  text-align: justify; width:100%; border:2px solid #e73c54; color:black"><span style="display: inline-flex; height: 22px; position: relative; top: -4px;padding: 2px 4px; text-align: center; border: 2px solid #e73c54; margin: 0px 2px;"><i class="fas fa-circle" style="font-size: x-small; color:#e73c54;position: relative;top: 2.4px;"></i></span> <span style="font-weight: lighter;">Non Veg</span></label> <!-- Set initial red color -->
                </div>
                <div style="width: 50%;">

                    <input type="radio" class="switch-input category_toggle" name="view" value="10" id="veg2">
                    <label for="veg2" style="background-color: white; width:100%; padding: 6px 10px;  text-align: justify; border:2px solid rgb(224, 224, 224); color:black"><span style="display: inline-flex; height: 22px; position: relative; top: -4px;padding: 2px 4px; text-align: center; border: 2px solid rgb(0, 85, 7); margin: 0px 2px;"><i class="fas fa-circle" style="font-size: x-small; color:rgb(0, 85, 7);position: relative;top: 2.4px;"></i></span> <span style="font-weight: lighter;">Veg</span></label>

                    <!-- <label for="veg" style="width: 100%;">Veg</label> -->
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function changeUi() {
        document.addEventListener("DOMContentLoaded", function() {
            const nonVegLabel = document.querySelector('label[for="nonveg"]');
            const vegLabel = document.querySelector('label[for="veg"]');
            const nonVegInput = document.getElementById("nonveg");
            const vegInput = document.getElementById("veg");

            const nonVegLabel2 = document.querySelector('label[for="nonveg2"]');
            const vegLabel2 = document.querySelector('label[for="veg2"]');
            const nonVegInput2 = document.getElementById("nonveg2");
            const vegInput2 = document.getElementById("veg2");

            const nonvegbox = document.getElementById("nonveg_box");
            const vegbox = document.getElementById("veg_box");

            function updateColors() {
                if (nonVegInput.checked) {
                    // nonVegLabel.style.borderColor = "#e73c54"; // Red
                    // vegLabel.style.borderColor = "rgb(224, 224, 224)";
                    nonvegbox.style.borderColor = "#f3a0b8"; // Red
                    vegbox.style.borderColor = "rgb(224, 224, 224)";

                } else {
                    vegbox.style.borderColor = "rgb(136 179 140)"; // Green
                    nonvegbox.style.borderColor = "rgb(224, 224, 224)"; // Default gray
                }

                if (nonVegInput2.checked) {
                    nonVegLabel2.style.borderColor = "#e73c54"; // Red
                    // console.log("nonveg2");
                    vegLabel2.style.borderColor = "rgb(224, 224, 224)"; // Default gray
                } else {
                    vegLabel2.style.borderColor = "rgb(0, 85, 7)"; // Green
                    nonVegLabel2.style.borderColor = "rgb(224, 224, 224)"; // Default gray
                }
            }

            nonVegInput.addEventListener("click", updateColors);
            vegInput.addEventListener("click", updateColors);

            nonVegInput2.addEventListener("click", updateColors);
            vegInput2.addEventListener("click", updateColors);
        });
    }
    changeUi();

    $('#veg_box').click(function() {
        $('#veg').prop('checked', true).click();
        $('#nonveg').prop('checked', false);
    });

    $('#nonveg_box').click(function() {
        $('#nonveg').prop('checked', true).click();
        $('#veg').prop('checked', false);
    });
</script>

<div class="container desktop" id="top-slider" style="position: relative;">
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel" style="margin-top:110px">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <?php $banner = $this->db->get_where('banner', array('status' => 1, 'cat_id' => 11))->result_array();
                // print_r($banner); die;
                if (!empty($banner)) {
                    // print_r($banner); die;
                    // foreach ($banner as $ban) {
                ?>
                    <img src="<?= base_url($banner[0]['img']); ?>" class="d-block w-100" alt="..." style="padding: 10px; border-radius: 25px;">
                <?php
                }
                // }
                ?>
                <!-- <img src="<?= base_url('web_assets/img/banner/bb1.jpg'); ?>" class="d-block w-100" alt="..."> -->
            </div>
            <?php
            // print_r($banner); die;
            if (!empty($banner)) {
                // print_r($banner); die;
                foreach ($banner as $key => $ban) {
                    if ($key != 0) {
            ?>
                        <div class="carousel-item">
                            <img src="<?= base_url($ban['img']); ?>" class="d-block w-100" alt="..." style="padding: 10px; border-radius: 25px;">
                        </div>
            <?php
                    }
                }
            }
            ?>
            <!-- <img src="<?= base_url('web_assets/img/banner/bb1.jpg'); ?>" class="d-block w-100" alt="..."> -->

            <!-- <div class="carousel-item">
                <img src="<?= base_url('web_assets/img/banner/bb2.jpg'); ?>" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('web_assets/img/banner/bb3.jpg'); ?>" class="d-block w-100" alt="...">
            </div> -->
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<style>
    /* .category-card {
        min-width: 150px;
        text-align: center;
        padding: 15px;
        border-radius: 15px;
        flex-shrink: 0;
        font-weight: bold;
        background: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    } */

    /* .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    } */

    .category-img {
        width: 110px;
        height: 110px;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .category-card:hover .category-img {
        transform: scale(1.1);
    }

    #category_list {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        /* gap: 25px; */
        text-align: center;
        grid-gap: 20px 64px;
    }

    #cat_msg {
        display: none;
    }

    .category-img {
        width: 110px;
        height: 110px;
    }

    .cat_text {
        font-size: 14px;
        font-weight: bolder;
    }

    @media(max-width:430px) {
        #category_list {
            grid-template-columns: repeat(4, 1fr);
            gap: 4px;
        }

        #cat_msg {
            display: block;
        }

        .category-img {
            width: 70px !important;
            height: 70px !important;
        }

        .category-img {
            font-size: 14px;
        }
    }
</style>

<br>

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

<div id="top_loader"></div>

<script>
    $('.category_toggle').click(function() {
        let type = $(this).val();
        $('#top_loader').css({
            'width': '0%',
            'opacity': '1'
        }).animate({
            width: '100%'
        }, 300);

        $.ajax({
            method: "post",
            url: "<?php echo base_url("admin/masterkey/changefoodcat"); ?>",
            data: {
                type: type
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
            success: function(response) {
                response = JSON.parse(response);
                $('#category_list').html(response.cat_table);
                $('#bestseller_container').html(response.bestseller);

                if (response.banner_div !== undefined) {
                    $('.carousel-inner').html(response.banner_div);
                }

                $('#top_loader').animate({
                    width: '100%'
                }, 300, function() {
                    $(this).css({
                        'opacity': '0'
                    });
                });

                // Initialize Swiper
                var swiper = new Swiper(".bestSellerSlider", {
                    slidesPerView: 1,
                    spaceBetween: 0,
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                    loop: false,
                    slidesPerGroup: 1,
                    breakpoints: {
                        1024: {
                            slidesPerView: 3
                        },
                        768: {
                            slidesPerView: 2
                        },
                        480: {
                            slidesPerView: 1
                        }
                    },
                    on: {
                        init: function() {
                            updateNavigation(this);
                        },
                        slideChange: function() {
                            updateNavigation(this);
                        }
                    }
                });

                // Function to update navigation buttons
                function updateNavigation(swiper) {
                    if (swiper.isEnd) {
                        swiper.navigation.nextEl.classList.add('swiper-button-disabled');
                    } else {
                        swiper.navigation.nextEl.classList.remove('swiper-button-disabled');
                    }

                    if (swiper.isBeginning) {
                        swiper.navigation.prevEl.classList.add('swiper-button-disabled');
                    } else {
                        swiper.navigation.prevEl.classList.remove('swiper-button-disabled');
                    }
                }
            }
        });

    })
</script>



<!-- <div class="mobile">
        <div id="carouselExampleControlssai" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-interval="3000">
                    <img src="img/banm1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" data-interval="3000">
                    <img src="img/banm2.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" data-interval="3000">
                    <img src="img/banm3.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-target="#carouselExampleControlssai" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-target="#carouselExampleControlssai" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </button>
        </div>
    </div> -->


<!-- <section class="banner-area">
    <div class="banner-thumb">
        <img src="<?= base_url('web_assets/img/banner/banner.png'); ?>" alt="img">
    </div>
    <div class="banner-bg-img"></div>
    <div class="banner-shape-1"> <img src="<?= base_url('web_assets/img/banner/shape-1.png'); ?>" alt="img"> </div>
    <div class="banner-shape-2"> <img src="<?= base_url('web_assets/img/banner/shape-2.png'); ?>" alt="img"> </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 align-self-center">
                <div class="banner-inner text-center">
                    <h3>Do not miss it!</h3>
                    <h1>Chicken tastes better than skinny feels</h1>
                    <a class="btn btn-secondary" href="<?= base_url('website/shop'); ?>">GET IT NOW</a>
                </div>
            </div>
        </div>
    </div>
</section> -->




<!-- product Area Start-->
<!-- <section class="product-area pd-bottom-90">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="section-title text-center">
                    <h3 class="sub-title">Our signature</h3>
                    <h2 class="title">Delicious Deals for Delicious Meals</h2>
                </div>
                <ul class="product-nav nav nav-pills" id="pills-tab" role="tablist">
                    <?php if (!empty($category)  &&  $category != "") {
                        $i = 1;
                        $allprod_cat_wise = array();
                        // echo'<pre>';
                        // print_r($category);die;
                        foreach ($category as $Cat) {    ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link  <?php if ($i == 1) {
                                                                echo "active";
                                                            } ?>" style="font-size: 15px;" id="pills-<?= $Cat['id']; ?>-tab" data-bs-toggle="pill" data-bs-target="#pills-<?= $Cat['id']; ?>" type="button" role="tab" aria-controls="pills-<?= $Cat['id']; ?>" aria-selected="true"><img src="<?= base_url($Cat['image_path']); ?>" alt="img" style="width: 30px;height: 30px;border-radius: 20px;"><?= $Cat['name']; ?></button>
                            </li>
                    <?php ++$i;
                            $allprod_cat_wise[] = array('allprod' => $Cat['AllCatProd'], 'catid' => $Cat['id'], 'tot_prods' => $Cat['tot_prods']);
                        }
                    }  ?>
                
                </ul>
            </div>
        </div>
        <div class="tab-content" id="pills-tabContent">
            <?php if (!empty($allprod_cat_wise)  &&  $allprod_cat_wise != "") {
                $i = 1;
                foreach ($allprod_cat_wise as $cat_wise) {
            ?>
                    <div class="tab-pane fade show <?php if ($i == 1) {
                                                        echo "active";
                                                    } ?>" id="pills-<?= $cat_wise['catid']; ?>" role="tabpanel" aria-labelledby="pills-<?= $cat_wise['catid']; ?>-tab">
                        <div class="row justify-content-center">
                            <?php
                            $cat_wise_prod = $cat_wise['allprod'];
                            $cat_wise_prod = json_decode($cat_wise_prod, true);
                            if (!empty($cat_wise_prod)  &&  $cat_wise_prod != "") {
                                $i = 1;
                                foreach ($cat_wise_prod as $prod) {
                                    $prod_id = $prod['id'];
                                    $allrating = $this->db->get_where('rating', array('product_id' => $prod_id))->result_array();
                                    $totolrating = count($allrating);
                            ?>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="single-item-wrap">
                                            <div class="thumb">
                                                <img src="<?= base_url($prod['path']); ?>" class="productimage" alt="img">
                                                <a class="fav-btn" href="#"><i class="ri-heart-line"></i></a>
                                            </div>
                                            <div class="wrap-details">
                                                <h5><a href="<?= base_url('website/singleProduct/' . $prod['id']); ?>"> <?= $prod['product_name']; ?></a></h5>
                                                <div class="wrap-footer">
                                                    <div class="rating">
                                                        <?= $prod['rating']; ?>
                                                        <span class="rating-inner">
                                                            <?php
                                                            for ($i = 1; $i <= 5; $i++) {
                                                                if ($i <= $prod['rating']) {
                                                                    echo "<i class='ri-star-fill'></i>";
                                                                } else {
                                                                    echo "<i class='ri-star-half-line pe-0'></i>";
                                                                }
                                                            }

                                                            ?>
                                                        </span>
                                                        (<?= $totolrating; ?>)
                                                    </div>
                                                    <h6 class="price"><?= $prod['price']; ?></h6>
                                                </div>
                                            </div>
                                            <div class="btn-area">
                                                <a class="btn btn-secondary" href="<?= base_url('website/singleProduct/' . $prod['id']); ?>">CHOOSE OPTIONS</a>
                                            </div>
                                        </div>
                                    </div>
                            <?php ++$i;
                                }
                            }  ?>
                        </div>

                        <?php if ($cat_wise['tot_prods'] > 8) {   ?>
                            <div class="row">
                                <div class="viweall">
                                    <span>
                                        <a href="<?= base_url('website/shop/' . $cat_wise['catid']); ?>" class="anc_style">View All</a>
                                    </span>
                                </div>
                            </div>
                        <?php  }  ?>

                    </div>
            <?php ++$i;
                }
            }  ?>
        </div>
    </div>
</section> -->
<!-- product Area End -->

<style>
    .card-container {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 10px;
        white-space: nowrap;
        scroll-behavior: smooth;
    }

    .card {
        min-width: 18rem;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
</style>

<!-- offer Area Start-->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<style>
    /* Swiper Container */
    .swiper-container {
        width: 100%;
        padding: 20px 0;
    }

    .swiper-slide {
        margin-right: 0px !important;
        display: flex;
        justify-content: center;
    }

    /* Product Card */
    .product-card {
        width: 280px;
        height: 400px;
        background: white;
        border-radius: 10px;
        /* box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); */
        overflow: hidden;
        transition: transform 0.3s ease-in-out;
        cursor: pointer;
        text-align: center;
        margin: 0px 6px;
    }

    .product-card:hover {
        transform: scale(1.05);
    }

    .title_4 {
        font-size: 16px !important;
        line-height: 22.4px !important;
        font-family: Lato Bold;
        color: #0d0d0e;
        /* height: 44px; */
        overflow: hidden;
    }

    .thumb img {
        width: 100%;
        height: 180px;
        /* object-fit: cover; */
        border-radius: 10px 10px 0 0;
    }

    .wrap-details {
        padding: 15px;
        /* display: flex;
        flex-direction: column; */
        /* margin-top: 16px; */
        /* gap: 6px; */

        display: flex;
        flex-direction: column;
        margin-top: 16px;
        gap: 8px;
    }

    .wrap-details h5 {
        font-size: 18px;
        font-weight: bold;
        margin: 10px 0;
        color: #333;
    }

    .wrap-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 16px;
        color: #777;
    }

    .rating i {
        color: #ffcc00;
        margin: 0 2px;
    }

    .price {
        font-size: 18px;
        font-weight: bold;
        color: #e63946;
    }

    /* Out of Stock Overlay */
    .out-of-stock {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 18px;
        font-weight: bold;
        text-transform: uppercase;
    }

    /* Swiper Navigation */
    .swiper-container {
        position: relative;
        /* Ensure it's the reference point for the buttons */
    }

    .swiper-button-next,
    .swiper-button-prev,
    .swiper-button-next2,
    .swiper-button-prev2,
    .swiper-button-next3,
    .swiper-button-prev3 {
        background: #9e2d50;
        position: absolute;
        /* Position relative to swiper-container */
        bottom: 10px;
        /* 10px from the bottom of the container */
        color: #fff;
        z-index: 10;
        /* Ensure the buttons are above the swiper content */
        padding: 10px;
        /* border-radius: 50%; */
        /* right: -52px; */
    }



    .swiper-button-next,
    .swiper-button-next2,
    .swiper-button-next3,
    .swiper-button-next5,
    .swiper-button-next8 {
        right: -45px !important;
        /* 10px from the right of the container */
    }

    .swiper-button-prev,
    .swiper-button-prev2,
    .swiper-button-prev3,
    .swiper-button-prev5,
    .swiper-button-prev8 {
        left: -45px !important;
        /* 10px from the left of the container */
    }

    @media (max-width: 430px) {

        .swiper-button-next2,
        .swiper-button-next3,
        .swiper-button-next5 {
            right: -5px !important;
            /* 10px from the right of the container */
        }

        .swiper-button-prev2,
        .swiper-button-prev3,
        .swiper-button-prev5 {
            left: -5px !important;
            /* 10px from the left of the container */
        }

        .swiper-button-prev8 {
            left: 7px !important;
            /* 10px from the left of the container */
        }

        .swiper-button-next8 {
            right: 7px !important;
            /* 10px from the right of the container */
        }

        .swiper-button-next {
            right: -17px !important;
            /* 10px from the right of the container */
        }

        .swiper-button-prev {
            left: -17px !important;
            /* 10px from the left of the container */
        }
    }

    .swiper-button-next:after,
    .swiper-rtl .swiper-button-prev:after,
    .swiper-button-next2:after,
    .swiper-button-prev2:after,
    .swiper-button-next3:after,
    .swiper-button-prev3:after {
        font-size: medium !important;
        font-weight: bolder !important;
    }

    .swiper-button-prev:after,
    .swiper-rtl .swiper-button-next:after,
    .swiper-button-next2:after,
    .swiper-button-prev2:after,
    .swiper-button-next3:after,
    .swiper-button-prev3:after {
        font-size: medium !important;
        font-weight: bolder !important;
    }

    .swiper-button-next2:after,
    .swiper-button-next3:after {
        font-family: swiper-icons;
        font-size: var(--swiper-navigation-size);
        text-transform: none !important;
        letter-spacing: 0;
        font-variant: initial;
        line-height: 1;
    }

    /* .swiper-slide {
        width: 25% !important;
    } */
    @media(max-width:1024px) {
        .swiper-slide {
            width: 33% !important;
        }
    }

    /* @media(max-width:767px) {
        .swiper-slide {
            width: 100% !important;
        }

        @media(max-width:1200px) {
            .swiper-slide {
                width: 40% !important;
            }

        }

    } */

    .swiper-container {
        overflow: auto;
        -ms-overflow-style: none;
        /* For Internet Explorer 10+ */
        scrollbar-width: none;
        /* For Firefox */
    }

    .swiper-container::-webkit-scrollbar {
        display: none;
        /* For Chrome, Safari, and Opera */
    }

    @media(max-width:768px) {
        .swiper-slide {
            width: 50% !important;
        }
    }

    @media(max-width:490px) {
        .swiper-slide {
            width: 100% !important;
        }
    }

    @media (max-width: 490px) {
        /* .customer_review {
            width: 103.5% !important;
        } */

        .product-card {
            width: 280px;
            /* height: 325px; */
            box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px;
        }

        .downloadapk_cont {
            margin-top: 10px !important;
            margin-right: 10px !important;
        }

        .cat_text {
            font-size: 13px;
            font-weight: 500;
        }
    }

    @media(min-width:1200px) {
        .swiper-slide {
            width: 20% !important;
        }
    }

    @media(max-width:380px) {
        /* .swiper-slide {
            width: 335px !important;
        } */
    }

    @media(max-width:330px) {
        /* .swiper-slide {
            width: 100% !important;
        } */

        .product-card {
            width: 264px;
        }
    }
</style>

<section class="container" id="bestseller_container" style="padding: 0px 25px;">
    <div class="container" style="display: block;">
        <?php
        $products = $this->db->get_where('product', array('status' => 1, 'cat_id' => 11, 'bstselling_status' => 1, 'publish_status' => 1))->result_array();
        if (!empty($products)) { ?>
            <div class="section-title" style="margin:auto !important">
                <h2 class="title" style="font-weight: bold; font-size:20px; margin-bottom: auto;">Best Sellers</h2>
                <p class="sub_title" style="color: gray; font-size: 16px; margin:auto; font-size:14px">Most Popular Products Near You</p>
            </div>

            <style>
                .btn-danger:focus {
                    box-shadow: none !important;
                }
            </style>

            <!-- Swiper Container -->
            <div style="position:relative">
                <div class="swiper-container bestSellerSlider">
                    <div class="swiper-wrapper">

                        <?php foreach ($products as $product) {
                            $prod_id = $product['id'];
                            $product_img = json_decode($product['product_image']);
                            $image_src = base_url($product_img[0]);
                        ?>
                            <div class="swiper-slide" onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'">
                                <div class="product-card">
                                    <?php if ($product['publish_status'] == 0) { ?>
                                        <div class="out-of-stock">Out Of Stock</div>
                                    <?php } ?>

                                    <div class="thumb" style="position: relative;">
                                        <img src="<?= $image_src; ?>" class="productimage" alt="img" style="border-radius: 10px; object-fit: fill;">
                                        <?php if (isset($_SESSION['userdetails'])) {
                                            if (!empty($cartdata)) {
                                                // print_r($cartdata); die;
                                                foreach ($cartdata as $key => $cart) {
                                                    // print_r($product['id']); die;
                                                    if ($cart['productdata']['id'] == $product['id']) {
                                                        $cart_id = $cart['id'];
                                                        $cart_key = $key;
                                                        break;
                                                    } else {
                                                        $cart_id = '';
                                                        $cart_key = '';
                                                    }
                                                }
                                            } else {
                                                $cart_id = '';
                                                $cart_key = '';
                                            }
                                            // print_r($cart_id); die;
                                            if (!empty($cart_id)) { ?>
                                                <div style="background:white; position: absolute; bottom: -12px; right: 0px; border-radius: 5px; border:1px solid black; color: white; font-size: small; font-weight: bolder;">
                                                    <?php
                                                    if ($cart['qty'] > 1) { ?>
                                                        <button type="button" id="minusprod" data-prodid="<?= $cart['productdata']['id']; ?>" class="btn-sm btn-danger addtocartbtn" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); minusProduct(<?= $cart['productdata']['id']; ?>);">-</button>
                                                    <?php } else {
                                                    ?>
                                                        <button type="button" class="btn-sm btn-danger addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); removeprod_cart(<?= $cart_key; ?>);">-</button>
                                                    <?php
                                                    } ?>
                                                    <label style="color: black; font-size: 12px; font-weight: bolder;"><?php echo $cart['qty'];  ?></label>
                                                    <button type="button" id="plusprod" data-prodid="<?= $cart['productdata']['id']; ?>" class="btn-sm btn-danger" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); plusProduct(<?= $cart['productdata']['id']; ?>);">+</button>
                                                </div>
                                            <?php } else { ?>
                                                <div>
                                                    <button style="position: absolute; bottom: -12px; right: 0px; border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;" onclick="event.stopPropagation(); addToCart(<?= $product['id']; ?>);">Add +</button>
                                                </div>
                                            <?php }
                                        } else { ?>
                                            <div>
                                                <button style="position: absolute; bottom: -12px; right: 0px; border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;" onclick="event.stopPropagation(); addToCart(<?= $product['id']; ?>);">Add +</button>
                                            </div>
                                        <?php } ?>



                                    </div>
                                    <div class="wrap-details" style="text-align: justify;">
                                        <h5 class="title_4" style="margin-bottom: 0px; text-align: left; line-height: 22.4px; font-family: 'Lato Regular', sans-serif; height: 43px;"><a href="<?= base_url('website/singleProduct/' . $product['id']); ?>" style="font-size: 16px;">
                                                <?= $product['product_name']; ?> </a></h5>
                                        <!-- <p style="font-family: Lato Regular; font-size: 13px; color: #616161; line-height: 19px; margin-bottom: -5px; font-family: 'Lato Regular', sans-serif;">
                                            <?php
                                            $prod_label = $product['prod_label'];

                                            // Check if the length of the product label exceeds 60 characters
                                            if (strlen($prod_label) > 60) {
                                                echo substr($prod_label, 0, 60) . '...';
                                            } else {
                                                echo $prod_label;
                                            }
                                            ?>
                                        </p> -->

                                        <p style="font-family: Lato Regular; font-size: 13px; color: #616161; line-height: 19px; margin: 0px; "><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>

                                        <div style="display: flex; justify-content:space-between; align-items:center;">
                                            <div style="display: flex; align-items:center">
                                                <span style="display: flex; color:maroon; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px; color: green; font-weight: bold;">Today in 90 min</span>
                                            </div>
                                        </div>

                                        <h6 class="price" style="font-size:15px; color:black; margin: 0px;"> <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '₹' . $product['rate']; ?></s></span> <span>( <?php echo number_format((($product['rate'] - $product['price']) / $product['rate']) * 100, 2); ?>% )</span> </h6>
                                        <div>
                                            <span style="color: green; font-size: 12px; font-weight: 700;">Special Price For You</span>
                                        </div>
                                        <!-- <div style="display: flex; justify-content:space-between; align-items:center; margin-bottom:20px"> -->
                                        <!-- <div style="display: flex; align-items:center">
                                                <span style="background: #ffc107; display: flex; width: 21px; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px;">Today in 90 min</span>
                                            </div> -->
                                        <!-- <div>
                                                <button type="button" class="btn-sm btn-danger" style="width: 89px;">Add +</button>
                                            </div> -->
                                        <!-- </div> -->
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Swiper Navigation Arrows -->


                </div>
                <!-- <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div> -->
                <div class="swiper-button-prev" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
                </div>
                <div class="swiper-button-next" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
                </div>
            </div>

        <?php } ?>
    </div>
</section>

<script>
    $('body').on('click', '#minusprod', function(event) {
        event.stopPropagation();
        var pid = $(this).data('prodid');
        alert(prodid);
        $.ajax({
            url: "<?= base_url('website/minusprodqty'); ?>",
            type: "POST",
            data: {
                pid: pid
            },
            success: function(data) {
                // alert(data);   
                location.reload(true);
            }
        });

    });

    $('body').on('click', '#plusprod', function(event) {
        event.stopPropagation();
        var pid = $(this).data('prodid');
        //  alert(pid);
        $.ajax({
            url: "<?= base_url('website/plusprodqty'); ?>",
            type: "POST",
            data: {
                pid: pid
            },
            success: function(data) {
                // alert(data);   
                location.reload(true);
            }
        });

    });
</script>


<section class="container offer-area pd-bottom-20" id="offer-area" style="padding: 0px 25px;">
    <div class="container desktop-view">
        <div class="section-title text-center" style="display: flex; justify-content:space-between; align-items:center; margin-bottom:0px">

            <!-- <h3 class="sub-title">Shop by Category</h3> -->

            <div>
                <!-- <h2 class="title" style="font-family:auto">Top Categories</h2> -->
                <h4 style="font-size: 20px; padding-bottom: 10px; font-weight: 700; padding: 0px; margin: 0px;">Shop By Category</h4>
                <p style="color: gray; font-size: 16px; margin:auto; font-size:14px; text-align: justify;">Our Best Categories</p>
            </div>
            <!--<div>-->
            <!-- <label>Non Veg</label>&nbsp;&nbsp;<input type="checkbox">&nbsp;&nbsp;<label>Veg</label> -->
            <!--    <div class="switch">-->
            <!--        <input type="radio" class="switch-input category_toggle" name="view" value="11" id="week" checked>-->
            <!--        <label for="week" class="switch-label switch-label-off">Non Veg</label>-->
            <!--        <input type="radio" class="switch-input category_toggle" name="view" value="10" id="month">-->
            <!--        <label for="month" class="switch-label switch-label-on">Veg</label>-->
            <!--        <span class="switch-selection"></span>-->
            <!--    </div>-->
            <!--</div>-->
        </div>
    </div>

    <script>
        $('.category_toggle').click(function() {
            if ($(this).val() == 11) {
                $('.switch-selection').css('background-image', '-webkit-linear-gradient(top, #9e2d50, #ed405d)');
            } else {
                $('.switch-selection').css('background-image', '-webkit-linear-gradient(top, black, green)');
            }
        })
    </script>

    <div class="container mt-2">
        <div id="cat_msg">
            <h4 style="font-size: 20px; padding-bottom: 13px; font-weight: 700; padding: 0px; margin: 0px;">Shop By Category</h4>
            <p style="margin: 0px; padding: 0px 0px 10px; text-align: justify; font-size: 12px;">Our Best Categories</p>
        </div>
        <div class="row-contant" id="category_list">

            <?php if (!empty($category) && $category != "") {
                foreach ($category as $cat) { ?>
                    <div class="category-card" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <a href="<?= base_url('website/shop/?dash_cat=' . $cat['id']); ?>">
                            <img class="category-img" src="<?= base_url($cat['image_path']); ?>" alt="dashboard category" style="object-fit: cover; border-radius: 50%; border: 2px solid white; height: 110px;">
                        </a>
                        <div class="cat_text" style="white-space: normal; word-wrap: break-word; max-width: 100px; font-weight: normal; text-align: center; margin-top: .75rem; display: block; line-height: 22.4px; font-family: Lato, sans-serif;">
                            <?= $cat['name'] ?>
                        </div>
                    </div>
            <?php }
            } ?>
            <!-- </div>
        <div class="row-contant" id="category_list"> -->

            <!-- <?php if (!empty($category) && $category != "") {
                        foreach ($category as $cat) { ?>
                    <div class="category-card" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <a href="<?= base_url('website/shop/?dash_cat=' . $cat['id']); ?>">
                            <img class="category-img" src="<?= base_url($cat['image_path']); ?>" alt="dashboard category" style="object-fit: cover; border-radius: 50%; border: 2px solid white;">
                        </a>
                        <div class="cat_text" style="white-space: normal; word-wrap: break-word; max-width: 100px; margin-top: 5px;">
                            <?= $cat['name'] ?>
                        </div>
                    </div>
            <?php }
                    } ?> -->
        </div>
    </div>




</section>

<section class="container" id="bestseller_container2" style="padding: 0px 25px; padding-top: 36px;">

    <div class="container" style="display: block;">
        <?php
        $products = $this->db->get_where('product', array('status' => 1, 'cat_id' => 11, 'bstselling_status' => 0, 'publish_status' => 1))->result_array();
        if (!empty($products)) { ?>
            <div class="section-title" style="margin:auto !important">
                <h2 class="title" style="font-size: 20px; padding-bottom: 13px; font-weight: 700; padding: 0px; margin: 0px;">Match Day Essentials</h2>
                <p class="sub_title" style="color: gray; margin:auto; font-size:14px">Stock Up. Heat Up. Game On!</p>
            </div>

            <!-- Swiper Container -->
            <div style="position:relative">
                <div class="swiper-container bestSellerSlider2">
                    <div class="swiper-wrapper">

                        <?php foreach ($products as $product) {
                            $prod_id = $product['id'];
                            $product_img = json_decode($product['product_image']);
                            $image_src = base_url($product_img[0]);
                        ?>
                            <div class="swiper-slide" onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'">
                                <div class="product-card" style="position: relative;">
                                    <?php if ($product['publish_status'] == 0) { ?>
                                        <div class="out-of-stock">Out Of Stock</div>
                                    <?php } ?>

                                    <div class="thumb" style="position: relative;">
                                        <img src="<?= $image_src; ?>" class="productimage" alt="img" style="border-radius: 10px; object-fit: fill;">
                                        <?php if (isset($_SESSION['userdetails'])) {
                                            if (!empty($cartdata)) {
                                                // print_r($cartdata); die;
                                                foreach ($cartdata as $key => $cart) {
                                                    // print_r($product['id']); die;
                                                    if ($cart['productdata']['id'] == $product['id']) {
                                                        $cart_id = $cart['id'];
                                                        $cart_key = $key;
                                                        break;
                                                    } else {
                                                        $cart_id = '';
                                                        $cart_key = '';
                                                    }
                                                }
                                            } else {
                                                $cart_id = '';
                                                $cart_key = '';
                                            }
                                            // print_r($cart_id); die;
                                            if (!empty($cart_id)) { ?>
                                                <div style="background:white; position: absolute; bottom: -12px; right: 0px; border-radius: 5px; border:1px solid black; color: white; font-size: small; font-weight: bolder;">
                                                    <?php
                                                    if ($cart['qty'] > 1) { ?>
                                                        <button type="button" id="minusprod" data-prodid="<?= $cart['productdata']['id']; ?>" class="btn-sm btn-danger addtocartbtn" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); minusProduct(<?= $cart['productdata']['id']; ?>);">-</button>
                                                    <?php } else {
                                                    ?>
                                                        <button type="button" class="btn-sm btn-danger addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); removeprod_cart(<?= $cart_key; ?>);">-</button>
                                                    <?php
                                                    } ?>
                                                    <label style="color: black; font-size: 12px; font-weight: bolder;"><?php echo $cart['qty'];  ?></label>
                                                    <button type="button" id="plusprod" data-prodid="<?= $cart['productdata']['id']; ?>" class="btn-sm btn-danger" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); plusProduct(<?= $cart['productdata']['id']; ?>);">+</button>
                                                </div>
                                            <?php } else { ?>
                                                <div>
                                                    <button style="position: absolute; bottom: -12px; right: 0px; border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;" onclick="event.stopPropagation(); addToCart(<?= $product['id']; ?>);">Add +</button>
                                                </div>
                                            <?php }
                                        } else { ?>
                                            <div>
                                                <button style="position: absolute; bottom: -12px; right: 0px; border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;" onclick="event.stopPropagation(); addToCart(<?= $product['id']; ?>);">Add +</button>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="wrap-details" style="text-align: justify;">
                                        <h5 class="title_4" style="margin-bottom: 0px; text-align: left; line-height: 22.4px; font-family: 'Lato Regular', sans-serif; height: 43px;"><a href="<?= base_url('website/singleProduct/' . $product['id']); ?>" style="font-size: 16px;">
                                                <?= $product['product_name']; ?> </a></h5>

                                        <p style="font-family: Lato Regular; font-size: 13px; color: #616161; line-height: 19px; margin: 0px; "><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>

                                        <div style="display: flex; justify-content:space-between; align-items:center;">
                                            <div style="display: flex; align-items:center">
                                                <span style="display: flex; color:maroon; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px; color: green; font-weight: bold;">Today in 90 min</span>
                                            </div>
                                        </div>

                                        <h6 class="price" style="font-size:15px; color:black; margin: 0px;"> <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '₹' . $product['rate']; ?></s></span> <span>( <?php echo number_format((($product['rate'] - $product['price']) / $product['rate']) * 100, 2); ?>% )</span> </h6>
                                        <div>
                                            <span style="color: green; font-size: 12px; font-weight: 700;">Special Price For You</span>
                                        </div>
                                    </div>
                                    <!-- <div style="position: absolute; bottom: 10px; right: 10px;">
                                        <button style="border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;">Add +</button>
                                    </div> -->
                                </div>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Swiper Navigation Arrows -->
                </div>
                <div class="swiper-button-prev2" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); position: absolute; top: 50%; transform: translateY(-50%); left: 10px;">
                    <i class="fas fa-chevron-left" style="font-size: 16px;"></i>
                </div>
                <div class="swiper-button-next2" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); position: absolute; top: 50%; transform: translateY(-50%); right: 10px;">
                    <i class="fas fa-chevron-right" style="font-size: 16px;"></i>
                </div>
            </div>

        <?php } ?>
    </div>
</section>




<script>
    // Initialize Swiper
    var swiper = new Swiper(".bestSellerSlider", {
        slidesPerView: 1,
        spaceBetween: 0,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        loop: false,
        slidesPerGroup: 1,
        breakpoints: {
            1024: {
                slidesPerView: 5
            },
            768: {
                slidesPerView: 1
            },
            480: {
                slidesPerView: 1
            }
        },
        on: {
            init: function() {
                updateNavigation(this);
            },
            slideChange: function() {
                updateNavigation(this);
            }
        }
    });

    // Function to update navigation buttons
    function updateNavigation(swiper) {
        if (!swiper.navigation || !swiper.navigation.nextEl || !swiper.navigation.prevEl) {
            return; // Prevent errors if navigation elements are not found
        }

        // Disable next button if at the last slide
        if (swiper.isEnd) {
            swiper.navigation.nextEl.classList.add('swiper-button-disabled');
        } else {
            swiper.navigation.nextEl.classList.remove('swiper-button-disabled');
        }

        // Disable prev button if at the first slide
        if (swiper.isBeginning) {
            swiper.navigation.prevEl.classList.add('swiper-button-disabled');
        } else {
            swiper.navigation.prevEl.classList.remove('swiper-button-disabled');
        }
    }
</script>



<!-- <section class="container" style="padding: 0px 25px; margin-top: 30px;">


    <div class="container" style="display: block;">
        <div class="section-title" style="margin-bottom: auto;">
            <h2 class="title" style="margin-bottom: auto; font-size: x-large;">Match Day Essentials</h2>
            <p style="margin-top: auto;">Stock Up. Heat Up. Game On!</p>
        </div>
        <div class="container" style="display: block;">
            <?php
            $products = $this->db->get_where('product', array('status' => 1, 'cat_id' => 11, 'bstselling_status' => 0, 'publish_status' => 1))->result_array();
            if (!empty($products)) { ?> -->
<!-- <div class="section-title" style="margin:auto !important">
                    <h2 class="title" style="font-size: 24px; font-weight: bold;">Best Sellers</h2>
                    <p style="color: gray; font-size: 16px; margin:auto;">Most Popular Products Near You</p>
                </div> -->



<!-- Swiper Container -->
<!-- <div style="position:relative">
                    <div class="swiper-container bestSellerSlider2">
                        <div class="swiper-wrapper">

                            <?php foreach ($products as $product) {
                                $prod_id = $product['id'];
                                $product_img = json_decode($product['product_image']);
                                $image_src = base_url($product_img[0]);

                                if ($product['bstselling_status'] == 0) {

                            ?>
                                    <div class="swiper-slide" onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'">
                                        <div class="product-card">
                                            <?php if ($product['publish_status'] == 0) { ?>
                                                <div class="out-of-stock">Out Of Stock</div>
                                            <?php } ?>

                                            <div class="thumb">
                                                <img src="<?= $image_src; ?>" class="productimage" alt="img">
                                            </div>
                                            <div class="wrap-details" style="text-align: justify;">
                                                <h5 class="title_4" style="margin-bottom: 0px; line-height: 20px;"><a href="<?= base_url('website/singleProduct/' . $product['id']); ?>" style="font-size: 17px;">
                                                        <?= $product['product_name']; ?> </a></h5> -->
<!-- <p style="font-size: 13px; color: #0d0d0e; line-height: 19px; height: 34px; font-size: 13px; margin-bottom: -5px;">
                                                    <?php
                                                    $prod_label = $product['prod_label'];

                                                    // Check if the length of the product label exceeds 60 characters
                                                    if (strlen($prod_label) > 60) {
                                                        echo substr($prod_label, 0, 60) . '...';
                                                    } else {
                                                        echo $prod_label;
                                                    }
                                                    ?>
                                                </p> -->

<!-- <p style="font-size: 12px; color: #0d0d0e; line-height: 19px;"><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>
                                                <h6 class="price" style="font-size:15px"> <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '₹' . $product['rate']; ?></s></span> <span>( <?php echo number_format((($product['rate'] - $product['price']) / $product['rate']) * 100, 2); ?>% )</span> </h6>

                                                <div style="display: flex; justify-content:space-between; align-items:center; margin-bottom:20px">
                                                    <div style="display: flex; align-items:center">
                                                        <span style="background: #ffc107; display: flex; width: 21px; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px;">Today in 90 min</span>
                                                    </div> -->
<!-- <div>
                                                <button type="button" class="btn-sm btn-danger" style="width: 89px;">Add +</button>
                                            </div> -->
<!-- </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php }
                            } ?>

                        </div> -->

<!-- Swiper Navigation Arrows -->


<!-- </div>
                    <div class="swiper-button-prev2" style="top:50%; bottom:50%"></div>
                    <div class="swiper-button-next2" style="top:50%; bottom:50%"></div>
                </div>

            <?php } ?>
        </div>

</section> -->

<script>
    // Initialize Swiper
    var swiper = new Swiper(".bestSellerSlider2", {
        slidesPerView: 1,
        spaceBetween: 0,
        navigation: {
            nextEl: ".swiper-button-next2",
            prevEl: ".swiper-button-prev2",
        },
        loop: false,
        slidesPerGroup: 1,
        breakpoints: {
            1024: {
                slidesPerView: 5
            },
            768: {
                slidesPerView: 1
            },
            480: {
                slidesPerView: 1
            }
        },
        on: {
            init: function() {
                updateNavigation(this);
            },
            slideChange: function() {
                updateNavigation(this);
            }
        }
    });

    // Function to update navigation buttons
    function updateNavigation(swiper) {
        if (!swiper.navigation || !swiper.navigation.nextEl || !swiper.navigation.prevEl) {
            return; // Prevent errors if navigation elements are not found
        }

        // Disable next button if at the last slide
        if (swiper.isEnd) {
            swiper.navigation.nextEl.classList.add('swiper-button-disabled');
        } else {
            swiper.navigation.nextEl.classList.remove('swiper-button-disabled');
        }

        // Disable prev button if at the first slide
        if (swiper.isBeginning) {
            swiper.navigation.prevEl.classList.add('swiper-button-disabled');
        } else {
            swiper.navigation.prevEl.classList.remove('swiper-button-disabled');
        }
    }
</script>

<style>
    @media (min-width: 430px) and (max-width: 770px) {
        .customer_review {
            width: 44% !important;
        }
    }
</style>


<section class="container" id="bestseller_container5" style="padding: 0px 25px;">

    <div class="container" style="display: block;">
        <?php
        $products = $this->db->get_where('product', array('status' => 1, 'cat_id' => 11, 'subcat_id' => 12, 'publish_status' => 1))->result_array();
        if (!empty($products)) { ?>
            <div class="section-title" style="margin:auto !important">
                <h2 class="title" style="font-size: 20px; padding-bottom: 13px; font-weight: 700; padding: 0px; margin: 0px;">Premium fish & seafood selection</h2>
                <p class="sub_title" style="color: gray; margin:auto; font-size:14px">Same-day catch: fresh & flavourful</p>
            </div>

            <!-- Swiper Container -->
            <div style="position:relative">
                <div class="swiper-container bestSellerSlider5">
                    <div class="swiper-wrapper">

                        <?php foreach ($products as $product) {
                            $prod_id = $product['id'];
                            $product_img = json_decode($product['product_image']);
                            $image_src = base_url($product_img[0]);
                        ?>
                            <div class="swiper-slide" onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'">
                                <div class="product-card" style="position: relative;">
                                    <?php if ($product['publish_status'] == 0) { ?>
                                        <div class="out-of-stock">Out Of Stock</div>
                                    <?php } ?>

                                    <div class="thumb" style="position: relative;">
                                        <img src="<?= $image_src; ?>" class="productimage" alt="img" style="border-radius: 10px; object-fit: fill;">
                                        <?php if (isset($_SESSION['userdetails'])) {
                                            if (!empty($cartdata)) {
                                                // print_r($cartdata); die;
                                                foreach ($cartdata as $key => $cart) {
                                                    // print_r($product['id']); die;
                                                    if ($cart['productdata']['id'] == $product['id']) {
                                                        $cart_id = $cart['id'];
                                                        $cart_key = $key;
                                                        break;
                                                    } else {
                                                        $cart_id = '';
                                                        $cart_key = '';
                                                    }
                                                }
                                            } else {
                                                $cart_id = '';
                                                $cart_key = '';
                                            }
                                            // print_r($cart_id); die;
                                            if (!empty($cart_id)) { ?>
                                                <div style="background:white; position: absolute; bottom: -12px; right: 0px; border-radius: 5px; border:1px solid black; color: white; font-size: small; font-weight: bolder;">
                                                    <?php
                                                    if ($cart['qty'] > 1) { ?>
                                                        <button type="button" id="minusprod" data-prodid="<?= $cart['productdata']['id']; ?>" class="btn-sm btn-danger addtocartbtn" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); minusProduct(<?= $cart['productdata']['id']; ?>);">-</button>
                                                    <?php } else {
                                                    ?>
                                                        <button type="button" class="btn-sm btn-danger addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); removeprod_cart(<?= $cart_key; ?>);">-</button>
                                                    <?php
                                                    } ?>
                                                    <label style="color: black; font-size: 12px; font-weight: bolder;"><?php echo $cart['qty'];  ?></label>
                                                    <button type="button" id="plusprod" data-prodid="<?= $cart['productdata']['id']; ?>" class="btn-sm btn-danger" style="background:none; border: none; color: #d5213f; font-size: small; font-weight: bolder; padding: 4px 11px;" onclick="event.stopPropagation(); plusProduct(<?= $cart['productdata']['id']; ?>);">+</button>
                                                </div>
                                            <?php } else { ?>
                                                <div>
                                                    <button style="position: absolute; bottom: -12px; right: 0px; border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;" onclick="event.stopPropagation(); addToCart(<?= $product['id']; ?>);">Add +</button>
                                                </div>
                                            <?php }
                                        } else { ?>
                                            <div>
                                                <button style="position: absolute; bottom: -12px; right: 0px; border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;" onclick="event.stopPropagation(); addToCart(<?= $product['id']; ?>);">Add +</button>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="wrap-details" style="text-align: justify;">
                                        <h5 class="title_4" style="margin-bottom: 0px; text-align: left; line-height: 22.4px; font-family: 'Lato Regular', sans-serif; height: 43px;"><a href="<?= base_url('website/singleProduct/' . $product['id']); ?>" style="font-size: 16px;">
                                                <?= $product['product_name']; ?> </a></h5>

                                        <p style="font-family: Lato Regular; font-size: 13px; color: #616161; line-height: 19px; margin: 0px; "><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>

                                        <div style="display: flex; justify-content:space-between; align-items:center;">
                                            <div style="display: flex; align-items:center">
                                                <span style="display: flex; color:maroon; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px; color: green; font-weight: bold;">Today in 90 min</span>
                                            </div>
                                        </div>

                                        <h6 class="price" style="font-size:15px; color:black; margin: 0px;"> <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '' . $product['rate']; ?></s></span> <span>( <?php echo number_format((($product['rate'] - $product['price']) / $product['rate']) * 100, 2); ?>% )</span> </h6>
                                        <div>
                                            <span style="color: green; font-size: 12px; font-weight: 700;">Special Price For You</span>
                                        </div>
                                    </div>
                                    <!-- <div style="position: absolute; bottom: 10px; right: 10px;">
                                        <button style="border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;">Add +</button>
                                    </div> -->
                                </div>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Swiper Navigation Arrows -->
                </div>
                <div class="swiper-button-prev5" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); position: absolute; top: 50%; transform: translateY(-50%); left: 10px;z-index: 10;">
                    <i class="fas fa-chevron-left" style="font-size: 16px;"></i>
                </div>
                <div class="swiper-button-next5" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); position: absolute; top: 50%; transform: translateY(-50%); right: 10px; z-index: 10;">
                    <i class="fas fa-chevron-right" style="font-size: 16px;"></i>
                </div>
            </div>

        <?php } ?>
    </div>
</section>

<script>
    function minusProduct(productId) {
        var pid = productId;
        // alert(prodid);
        $.ajax({
            url: "<?= base_url('website/minusprodqty'); ?>",
            type: "POST",
            data: {
                pid: pid
            },
            success: function(data) {
                // alert(data);   
                location.reload(true);
            }
        });
    }

    function plusProduct(productId) {
        $.ajax({
            url: "<?= base_url('website/plusprodqty'); ?>",
            type: "POST",
            data: {
                pid: productId
            },
            success: function(data) {
                location.reload(true);
            }
        });
    }

    function addToCart(productId) {
        $.ajax({
            url: "<?= base_url('website/addtocart2'); ?>",
            type: "POST",
            data: {
                id: productId,
                qty: 1
            },
            success: function(data) {
                location.reload(true);
            }
        });
    }

    function removeprod_cart(cartid) {
        $.ajax({
            url: "<?= base_url('website/removeprod_cart2'); ?>",
            type: "POST",
            data: {
                cartkey: cartid
            },
            success: function(data) {
                location.reload(true);
            }
        });
    }
</script>

<script>
    // Initialize Swiper
    var swiper = new Swiper(".bestSellerSlider5", {
        slidesPerView: 1,
        spaceBetween: 0,
        navigation: {
            nextEl: ".swiper-button-next5",
            prevEl: ".swiper-button-prev5",
        },
        loop: false,
        slidesPerGroup: 1,
        breakpoints: {
            1024: {
                slidesPerView: 5
            },
            768: {
                slidesPerView: 1
            },
            480: {
                slidesPerView: 1
            }
        },
        on: {
            init: function() {
                updateNavigation(this);
            },
            slideChange: function() {
                updateNavigation(this);
            }
        }
    });

    // Function to update navigation buttons
    function updateNavigation(swiper) {
        if (!swiper.navigation || !swiper.navigation.nextEl || !swiper.navigation.prevEl) {
            return; // Prevent errors if navigation elements are not found
        }

        // Disable next button if at the last slide
        if (swiper.isEnd) {
            swiper.navigation.nextEl.classList.add('swiper-button-disabled');
        } else {
            swiper.navigation.nextEl.classList.remove('swiper-button-disabled');
        }

        // Disable prev button if at the first slide
        if (swiper.isBeginning) {
            swiper.navigation.prevEl.classList.add('swiper-button-disabled');
        } else {
            swiper.navigation.prevEl.classList.remove('swiper-button-disabled');
        }
    }
</script>




<section class="container" style="padding: 0px 25px;">
    <div class="section-title" style="margin-bottom: 0px;">
        <h2 class="title" style="margin-bottom: auto; font-size: 20px; font-family: Lato Regular; color: #0d0d0e; line-height: 128%;">What Our Customers Say</h2>
        <p style="margin-top: auto; color: gray; margin:auto; font-size:14px">Hear it directly from people like you</p>
    </div>

    <!-- Swiper Container -->
    <div style="position:relative; max-width: 100%; margin-top: 0px;">
        <div class="swiper-container bestSellerSlider8">
            <div class="swiper-wrapper swapper-customer" style="margin: 0px; gap: 20px;">
            <?php
            $reviews = $this->db->get_where('review_image', array('status' => 1))->result_array();
            foreach ($reviews as $review) {
                $image = base_url($review['image']);
            ?>
                <div class="swiper-slide customer_review" style="position: relative; display: flex; justify-content: center; align-items: center;">
                <div class="review-card" style="line-height: inherit; display: flex; flex-direction: column; align-items: center; gap: 1rem; overflow: hidden;">
                    <div class="customer-info" style="display: flex; flex-direction: column; align-items: center; margin-bottom: 0px;">
                    <img src="<?= $image; ?>" alt="Customer Review" style="border-radius: 10px; object-fit: cover; height: 323px; width: 100%;">
                    </div>
                </div>
                </div>
            <?php } ?>
            </div>
        </div>

        <!-- Swiper Navigation Arrows -->
        <!-- <div class="swiper-button-prev3" style="top:50%; bottom:50%"></div>
        <div class="swiper-button-next3" style="top:50%; bottom:50%"></div> -->

        <div class="swiper-button-prev8" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); position: absolute; top: 50%; transform: translateY(-50%); left: 10px; z-index:10">
            <i class="fas fa-chevron-left" style="font-size: 16px;"></i>
        </div>
        <div class="swiper-button-next8" style="background: linear-gradient(45deg, #ff6b6b, #f94d6a); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); position: absolute; top: 50%; transform: translateY(-50%); right: 10px; z-index:10">
            <i class="fas fa-chevron-right" style="font-size: 16px;"></i>
        </div>
    </div>
</section>


<script>
    var swiper = new Swiper('.bestSellerSlider8', {
        slidesPerView: 1,
        spaceBetween: 20,
        /* Gap between cards */
        navigation: {
            nextEl: '.swiper-button-next8',
            prevEl: '.swiper-button-prev8',
        },
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 40,
            }
        }
    });
</script>

<script>
    var swiper = new Swiper('.bestSellerSlider3', {
        slidesPerView: 1,
        spaceBetween: 20,
        /* Gap between cards */
        navigation: {
            nextEl: '.swiper-button-next3',
            prevEl: '.swiper-button-prev3',
        },
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 40,
            }
        }
    });
</script>


<!-- <section class="testimonial-area text-center">
    <div class="container" style="display: block;">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-7">
            <div class="section-title" style="margin-bottom: auto;">
            <h2 class="title" style="margin-bottom: auto; font-size: x-large;">BestSellers</h2>
            <p style="margin-top: auto;">Most Popular Product near You</p>
        </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10">
                


                </div>
            </div>
        </div>
    </div>
</section> -->



<!-- about Area Start-->
<section class="about-area container" style="padding: 30px 25px;  margin-top: 30px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="thumb mb-lg-0 mb-4">
                    <img src="<?= base_url('web_assets/img/other/about.png'); ?>" alt="img" style="height: 100%; !important; object-fit: fill;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="section-title text-lg-start text-center">
                    <h3 class="sub-title">Why choose us</h3>
                    <h2 class="title">Why we are the best</h2>
                    <p>we are dedicated to providing our customers with exceptional customer service. Our team of professionals is always available to assist you with any questions or concerns you may have. We strive to make your food ordering experience as seamless and enjoyable as possible.</p>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="single-about-wrap">
                            <img src="<?= base_url('web_assets/img/icon/1.png'); ?>" alt="img">
                            Fresh food
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="single-about-wrap">
                            <img src="<?= base_url('web_assets/img/icon/2.png'); ?>" alt="img">
                            Fast Delivery
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="single-about-wrap">
                            <img src="<?= base_url('web_assets/img/icon/3.png'); ?>" alt="img">
                            Quality Maintain
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="single-about-wrap">
                            <img src="<?= base_url('web_assets/img/icon/4.png'); ?>" alt="img">
                            24/7 Service
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about Area End -->

<section class="featured-area pd-bottom-150" style="background-image: url(<?= base_url('web_assets/img/other/featured.png'); ?>);">
    <div class="overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center">
                    <h3 class="sub-title text-secondary">Tasty how The new</h3>
                    <h2 class="title text-white">Meet Your New Lunchtime Faves</h2>
                    <!--<a class="btn btn-base" href="<?= base_url('website/menu'); ?>">SEE ALL MENU</a>-->
                </div>
            </div>
        </div>
    </div>
</section>