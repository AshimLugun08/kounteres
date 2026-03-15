<?php
header('Cache-Control: no cache');
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Deligo</title>
    <?php include 'toplink.php' ?>
</head>
<style>
    .box {
        display: inline-block;
        width: 100%;
        height: 60px;
        line-height: 60px;
        text-align: center;
        margin: 20px;
        border: 2px solid #000;
        font-size: 20px;
        cursor: pointer;
    }

    .food-box {
        background-color: #5858d6;
        border: 1px solid #5858d6;
        border-radius: 8px;
        color: white;
    }

    .grocery-box {
        background-color: #14d114;
        border: 1px solid #14d114;
        border-radius: 8px;
        color: white;
    }

    #continueButton {
        background-color: #5858d6;
        /* Default background color */
        color: white;
        height: 50px;
        border-radius: 8px;
        font-size: 18px;
        border: none;
    }
</style>

<body>
    <?php include 'navbar.php' ?>
    <!--End header-->
    <main class="main pages">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url("website/index"); ?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Pages <span></span> My Account
                </div>
            </div>
        </div>
        <div class="page-content pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 col-md-12 m-auto">
                        <div class="row">
                            <div class="col-lg-6 pr-30 d-none d-lg-block">
                                <img class="border-radius-15" src="<?php echo file_url("assets/imgs/page/login-1.png"); ?>" alt="" />
                            </div>
                            <div class="col-lg-6 col-md-8">
                                <div class="login_wrap widget-taber-content background-white">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h1 class="mb-5">What Are You Registering For ?</h1>
                                            <p class="mb-30">We are Offering Two Services For Vendors</p>
                                        </div>
                                        <form id="venderForm" method="POST">
                                            <div class="box food-box" onclick="handleClick('FOOD')">DELIGO FOOD</div>
                                            <div class="box grocery-box" onclick="handleClick('GROCERY')">DELIGO GROCERY</div>

                                            <input type="hidden" id="selectedBox" name="vender_type" placeholder="Selected Box" readonly style="text-align:center; margin:20px; width:100%; height:30px; font-size: 20px;">
                                            <input type="hidden" name="email" value="<?php echo $email;?>" />
                                            <input type="hidden" name="authenticationMethod" value="<?php echo $authenticationMethod;?>" />
                                            <input type="hidden" name="password" value="<?php echo $password;?>" />
                                            <center>
                                                <button id="continueButton" type="submit" class="btn btn-heading btn-block hover-up" style="width:100%; margin-left:20px;">CONTINUE</button>
                                            </center>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php' ?>
    <?php include 'footerlink.php' ?>
    <script>
        window.onload = function() {
            handleClick('FOOD');
        };

        function handleClick(boxName) {
            document.getElementById('selectedBox').value = boxName;

            var continueButton = document.getElementById('continueButton');
            var form = document.getElementById('venderForm');

            if (boxName === 'FOOD') {
                continueButton.style.backgroundColor = '#5858d6';
                form.action = "<?php echo base_url('website/venderfoodtermandcondition'); ?>";
            } else if (boxName === 'GROCERY') {
                continueButton.style.backgroundColor = '#14d114';
                form.action = "<?php echo base_url('website/vendergrocerytermandcondition'); ?>";
            }
        }
    </script>
</body>

</html>