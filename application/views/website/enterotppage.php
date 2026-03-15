<section class="banner-area" style="background:white">
     <div class="container">
        <div class="row loginsect justify-content-center">
          <div class="col-md-6 mt-5 mb-5 bg-light rounded">
            <h3 class="text-danger">Enter <?php if(isset($not_correct_otp)){ echo "Again"; } ?> OTP!!</h3>
            <div class="login-form mt-5">
              <span style="font-family: revert;font-size: 22px;font-style: italic;" > Verification Number Is
                 <?php echo substr($mobileno,0,3); echo "***"; echo substr($mobileno,-4,-1); echo "*"; ?></span> 
               <form action="<?php echo base_url('website/veryfycurrentotp'); ?>" method='POST'>
                <label>Please Enter OTP</label>
                <input type="hidden" name="mobileno" value="<?= $mobileno; ?>">
                <input type="number" name="otp" value="<?= $otp; ?>" placeholder="Enter Here" class="form-control my-2 py-2" required>
                <center> <button type="submit" class="btn btn-warning" name="login">Next</button> </center>              
               </form>
            </div>
          </div>
        </div>
      </div> 
</section>