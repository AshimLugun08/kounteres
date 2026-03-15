  <style>
#container {
   
  
    overflow-x: hidden;
    overflow-y: scroll;
    width: 100%;
}

a {
    color: #FFF;
    text-decoration: none;
}

</style>
  <section id="about-page" style="margin-top: 210px;">
     <div class="container">
      <h2 class="text-center" style="box-shadow: 0px 5px 2px 2px #4285f4">Coupon Code</h2>
      <hr class="text-center" width="500px">
    <div id="container">
        
            <?php if(!empty($giftvoucher)){
                foreach ($giftvoucher as $key => $value) {  ?>
                 <div class="panel panel-info">
  
  
  <div class="panel-body">
    <p>Coupon Code: <?php echo $value['couponcode']; ?></p>
     <p>Expiry Date: <?php echo date('d-F-Y',strtotime($value['expiry'])); ?></p>
     
       
                           
                             

                   
              <?php  }
            } ?>
            
        </div>
    
</div>
</section>
 