   <style type="text/css">
     .rows {
        /* display: -ms-flexbox;
           display: flex; */
       -ms-flex-wrap: wrap;
       flex-wrap: wrap;
       margin-right: -15px;
       margin-left: -15px;
     }

     .buttonindex {
       background-color: #04AA6D;
       /* Green */
       border: none;
       color: white;
       padding: 20px;
       text-align: center;
       text-decoration: none;
       display: inline-block;
       font-size: 16px;
       margin: 4px 2px;
       cursor: pointer;
     }
   </style>

   <section style="background-color: #ff191a;">
     <div class="container-fluid">
       <div class="row">
         <div class="col-md-9" style="padding-top: 60px; padding-bottom: 60px;">
           <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
             <ol class="carousel-indicators">
               <?php $n = 0;
                foreach ($banner as $val) {
                  $m++;
                  if ($n == 0) { ?>
                   <li data-target="#carouselExampleIndicators" data-slide-to="<?= $n ?>" class="active"></li>
                 <?php $n++;
                  } else { ?>
                   <li data-target="#carouselExampleIndicators" data-slide-to="<?= $n ?>"></li>
               <?php $n++;
                  }
                } ?>
               <!-- <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
               <li data-target="#carouselExampleIndicators" data-slide-to="3"></li> -->
             </ol>
             <div class="carousel-inner">

               <?php $m = 0;
                foreach ($banner as $val) {
                  $m++;
                  if ($m == 1) { ?>
                   <div class="carousel-item active">
                     <img src="<?php echo file_url() . $val['img']; ?>" class="d-block w-100" alt="...">
                   </div>



                 <?php } else { ?>
                   <div class="carousel-item">
                     <img src="<?php echo file_url() . $val['img']; ?>" class="d-block w-100" alt="...">
                   </div>
               <?php }
                } ?>
               <!-- <div class="carousel-item">
                 <img src="<?php echo file_url('assets/website/images/banner2.jpg'); ?>" class="d-block w-100" alt="...">
               </div>
               <div class="carousel-item">
                 <img src="<?php echo file_url('assets/website/images/banner3.jpg'); ?>" class="d-block w-100" alt="...">
               </div> -->
             </div>

           </div>
         </div>
         <div class="col-md-3 col-12 parent" style="margin-top: 75px;">
           <div class="card" >
             <center>
               <h4><span class="selling" style="color:#6a6b85">Our best</span><span class="selling" style="color: #ffa631;">&nbsp;SELLING PRODUCT</span></h4>
               <hr style="border: 1px solid black; width: 50%;">
             </center>
             <!-- <div class="col-md-12">
           <div class="owl-carousel owl-theme" id="partener"> -->
             <!-- bestsellingprod -->
             <!-- <div class="row">
              <div class="col-md-12">
             <div class="owl-carousel2 owl-theme" id="partener">  -->

             <?php $s = 0;
              foreach ($bestsellingprod as $plist) {
                $s++;
                if ($s == 1) {
                  if (!empty($plist['path'])) {
                    $path = json_decode($plist['path']);
                  } else {
                    $path['0'] = '';
                  }
                  $atta_value = json_decode($plist['attrval']);
                  if (is_array($atta_value)) {
                    $name_array = getattr_name($atta_value, $this);
                    $attrval_name_comb = implode(' X ', $name_array);
                  } else {
                    $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                    $attrval_name_comb = $attrvalue_data['name'];
                  }
                  // if (!empty($plist['shop_id'])) {
                  if ($sess_shop_id == $plist['shop_id']) {
                    $someflag = true;
                  } else {
                    $someflag = false;
                  }
                  $encodeprodid = md5($plist['id']);
              ?>

                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">


                 <div class="row">
                   <div class="col-md-12 ">
                     <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                     <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                     </h6>
                   </div>
                   <div class="col-md-12" style="margin-left:10px;">
                     <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                   </div>
                 </div>

                 <div class="row">
                   <div class="col-sm-12">
                     <a href="<?php $encodeprodid = md5($plist['id']);
                              echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:10px;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                     <!-- <a href="<?php echo base_url('website/allproduct'); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:10px;">View All products</a> -->
                   </div>
                 </div>

             <?php  }
              } ?>
             <!-- </div>
                 </div>
                 </div> -->
             <!-- </div>
                </div>  -->
             <!-- <div class="row">
               <div class="col-md-3 col-3"></div>
               <div class="col-md-4 col-4">
                 <p class="arunaedit">Aruna Achar</p>
                 <p class="shg-edit">Aruna SHG</p>
               </div>
               <div class="col-md-3 col-4">
                 <p class="rupies" style="
    margin-top: 26px;
">₹180</p>
                 <p class="grms">250grms</p>
               </div>
               <div class="col-md-1 col-1"></div>
               <center><a href="<php echo base_url('website/allproduct'); ?>" class="btn btn-primary">View All products</a></center>
             </div> -->
           </div>
         </div>
       </div>
     </div>
   </section>
   <section class="part">
     <div class="container-fluid" style=" padding-left:0px !important" ;>
       <h3 id="book" class="pro-edit">Which Products in our briefcase.</h3>
       <div class="row">
         <!-- category -->
         <div class="col-md-12">
           <div class="owl-carousel owl-theme" id="partener">

             <?php
              if (!empty($categorys)) {
                $i = 0;
                foreach ($categorys as $cat) { ?>
                 <div class="item">
                   <a href="<?php echo base_url('lowcategory/' . $cat['id']); ?>">
                     <!-- <a href="<php echo base_url('lowcategory/'.$cat['slug']); ?>"> -->
                     <center><img src="<?php echo base_url($cat['image_path']); ?>" alt="dbms" style="height:150px;">
                       <p><?php echo $cat['name']; ?></p>
                     </center>
                   </a>
                 </div>
             <?php }
              } ?>
           </div>

         </div>
       </div>
     </div>
   </section>
   <section class="part">
     <div class="container-fluid" style=" padding-left:0px !important" ;>
       <h3 id="book" class="pro-edit">Featured Shops</h3>
       <div class="row">
         <!-- category -->
         <div class="col-md-12">
           <div class="owl-carousel owl-theme" id="partener">

             <?php
              if (!empty($shoplist)) {
                $i = 0;
                foreach ($shoplist as $cat) { ?>
                 <div class="item">
                   <a href="<?php echo base_url('website/allproductshop/' . $cat['id']); ?>">
                     <!-- <a href="<php echo base_url('lowcategory/'.$cat['slug']); ?>"> -->
                     <center><img src="<?php echo base_url("assets/images/onlineshop.jpg"); ?>" alt="dbms" style="height:150px;">
                       <p style="color:black;background-color:#f0eded !important;"><?php echo $cat['name']; ?></p>
                     </center>
                   </a>
                 </div>
             <?php }
              } ?>
           </div>

         </div>
       </div>
     </div>
   </section>
   <?php  if(!empty($bestsellingprod)) { ?>
     <section class="Pounding-parent">

       <div class="container-fluid">
         <div class="rows aaf" style="padding-top: 20px; padding-bottom: 29px;">


           <div class="col-md-5">

             <h4 class="Pounding-edit"><span style="color: white; font-weight: 100"></span>Best Selling Products</h4>
           </div>
           <div class="col-md-12 hrpound">
             <hr style="border: 1px solid #cccccc;">
           </div>
           <div class="col-md-12">
             <a href="<?php echo base_url('website/littlechiliprod/'); ?>" style="font-size: 20px;
      
"><b>View All <i class="fa fa-hand-pointer-o" aria-hidden="true"></i><b></a>
             <!-- class="view" -->
           </div>

         </div>
       </div>
     </section>
     <section class="Pounding-parent">
       <div class="container-fluid">

         <div class="row aaf">
           <?php $i = 0;
            foreach ($bestsellingprod as $plist) {
              $i++;
              if ($i == 8) {
                break;
              }
              if (!empty($plist['path'])) {
                $path = json_decode($plist['path']);
              } else {
                $path['0'] = '';
              }
              $atta_value = json_decode($plist['attrval']);
              if (is_array($atta_value)) {
                $name_array = getattr_name($atta_value, $this);
                $attrval_name_comb = implode(' X ', $name_array);
              } else {
                $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                $attrval_name_comb = $attrvalue_data['name'];
              }
              if (!empty($plist['shop_id'])) {
                if ($sess_shop_id == $plist['shop_id']) {
                  $someflag = true;
                } else {
                  $someflag = false;
                }
                $encodeprodid = md5($plist['id']);


                if ($someflag == true) {





            ?>
                 <div class="col-md-3 col-12 picklecontant">
                  
                   <div class="card" style="height:400px;margin-top:10px;">
                     <div class="row">
                       <div class="col-md-12">
                         <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">

                       </div>
                     </div>
                     <div class="row">
                       <div class="col-md-12 ">
                         <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                         <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                         </h6>
                       </div>
                       <div class="col-md-12" style="margin-left:10px;">
                         <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                       </div>
                     </div>
                     <div class="row">
                       <div class="col-sm-12" >
                         <a href="<?php $encodeprodid = md5($plist['id']);
                                  echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                   font-weight: 700;border-radius:15%;padding:5px;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                       </div>
                     </div>

                   </div>
                 </div>
               <?php  } else {  ?>
                 <div class="col-md-3 col-12 picklecontant">
             
                   <div class="card" style="height:400px;margin-top:10px;">
                   
                     <div class="row">
                       <div class="col-md-12">
                         <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">

                       </div>
                     </div>
                     <div class="row">
                       <div class="col-md-12 ">
                         <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                         <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                         </h6>
                       </div>
                       <div class="col-md-12" style="margin-left:10px;">
                       <!-- <div class="ProductPrice" style='font-size:0.8rem'>MRP : <s>₹<?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> ₹<?php echo $this->amount->toDecimal($plist['online_price'], true); ?></div> -->
                         <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                       </div>
                     </div>
                     <div class="row">
                       <div class="col-sm-12">
                         <a href="<?php $encodeprodid = md5($plist['id']);
                                  echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                   font-weight: 700;border-radius:15%;padding:5px;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                       </div>
                     </div>
                   </div>
                 </div>
           <?php     }
              }
            }
            ?>

         </div>
       </div>
     </section>
   <?php } ?>
   <?php  if(!empty($franchiseprod)) { ?>
     <section class="Pounding-parent">

       <div class="container-fluid">
         <div class="rows aaf" style="padding-top: 20px; padding-bottom: 29px;">


           <div class="col-md-5">

             <h4 class="Pounding-edit"><span style="color: white; font-weight: 100"></span>Discover Your Product at Little Chilie</h4>
           </div>
           <div class="col-md-12 hrpound">
             <hr style="border: 1px solid #cccccc;">
           </div>
           <div class="col-md-12">
             <a href="<?php echo base_url('website/allfranchiseprod'); ?>" style="font-size: 20px;
      
"><b>View All <i class="fa fa-hand-pointer-o" aria-hidden="true"></i><b></a>
             <!-- class="view" -->
           </div>

         </div>
       </div>
     </section>
     <section class="Pounding-parent">
       <div class="container-fluid">

         <div class="row aaf">
           <?php $i = 0;
            foreach ($franchiseprod as $plist) {
              $i++;
              if ($i == 8) {
                break;
              }
              if (!empty($plist['path'])) {
                $path = json_decode($plist['path']);
              } else {
                $path['0'] = '';
              }
              $atta_value = json_decode($plist['attrval']);
              if (is_array($atta_value)) {
                $name_array = getattr_name($atta_value, $this);
                $attrval_name_comb = implode(' X ', $name_array);
              } else {
                $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                $attrval_name_comb = $attrvalue_data['name'];
              }
              if (!empty($plist['shop_id'])) {
                if ($sess_shop_id == $plist['shop_id']) {
                  $someflag = true;
                } else {
                  $someflag = false;
                }
                $encodeprodid = md5($plist['id']);


                if ($someflag == true) {





            ?>
                 <div class="col-md-3 col-12 picklecontant">
                   <div class="card" style="height:400px;margin-top:10px;">
                     <div class="row">
                       <div class="col-md-12">
                         <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">

                       </div>
                     </div>
                     <div class="row">
                       <div class="col-md-12 ">
                         <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                         <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                         </h6>
                       </div>
                       <div class="col-md-12" style="margin-left:10px;">
                         <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                       </div>
                     </div>
                     <div class="row">
                       <div class="col-sm-12">
                         <a href="<?php $encodeprodid = md5($plist['id']);
                                  echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                   font-weight: 700;border-radius:15%;padding:5px;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                       </div>
                     </div>

                   </div>
                 </div>
               <?php  } else {  ?>
                 <div class="col-md-3 col-12 picklecontant">
                   <!-- <div class="card">
                        <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                        <div class="row">
                          <div class="col-md-1"></div>
                          <div class="col-md-6 col-6">
                            <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                            <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                            <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                          </div>
                          <div class="col-md-4 col-6">
                            <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                          </div>
                          <div class="col-md-1"></div>
                          <a href="<?php $encodeprodid = md5($plist['id']);
                                    echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-danger">Buy Now</a>
                        </div>
                      </div> -->
                   <div class="card" style="height:400px;margin-top:10px;">
                     <div class="row">
                       <div class="col-md-12">
                         <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">

                       </div>
                     </div>
                     <div class="row">
                       <div class="col-md-12 ">
                         <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                         <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                         </h6>
                       </div>
                       <div class="col-md-12" style="margin-left:10px;">
                         <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                       </div>
                     </div>
                     <div class="row">
                       <div class="col-sm-12">
                         <a href="<?php $encodeprodid = md5($plist['id']);
                                  echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                   font-weight: 700;border-radius:15%;padding:5px;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                       </div>
                     </div>

                   </div>
                 </div>



           <?php     }
              }
            }
            ?>

         </div>
       </div>
     </section>
   <?php } ?>
   <!-- discover more at little chilli -->
   <section class="Pounding-parent">

     <div class="container-fluid">
       <div class="rows aaf" style="padding-top: 20px; padding-bottom: 29px;">
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {

              if ($category['slug'] == 'pounding-masala-2') {
                $cateryname = $category['name'];
              }
            }
          }
          ?>

         <div class="col-md-2">

           <h4 class="Pounding-edit"><span style="color: white; font-weight: 100"></span><?php echo $cateryname; ?></h4>
         </div>
         <div class="col-md-9 hrpound">
           <hr style="border: 1px solid #cccccc;">
         </div>
         <div class="col-md-12">
           <a href="<?php echo base_url('website/catproduct/' . $cateryname . ''); ?>" style="font-size: 20px;
           
"><b>View All <i class="fa fa-hand-pointer-o" aria-hidden="true"></i><b></a>
           <!-- class="view" -->
         </div>

       </div>
     </div>
   </section>
   <section class="Pounding-parent">
     <div class="container-fluid">

       <div class="row aaf">

         <div class="col-md-3 col-12">
           <img class="mb-4 wwlo" style="height:400px;" src="<?php echo base_url('assets/website/images/Screenshot1.png'); ?>">
         </div>
         <!-- backend -->
         <?php if (!empty($categorytree)) {
            foreach ($categorytree as $category) {
              if ($category['slug'] == 'pounding-masala-2') {
                if (!empty($category['catproducts'])) {
                  if (!empty($category['catproducts'])) {
                    $shop_data = $this->session->shop_session;
                    $sess_shop_id = $shop_data['id'];
                    $someflag = false; //$locate_session = $this->session->location_session; $someflag = false;                
                    $categoryprod = $category['catproducts'];
                    $i = 0;
                    foreach ($categoryprod as $plist) {
                      $i++;
                      if ($i == 7) {
                        break;
                      }
                      if (!empty($plist['path'])) {
                        $path = json_decode($plist['path']);
                      } else {
                        $path['0'] = '';
                      }
                      $atta_value = json_decode($plist['attrval']);
                      if (is_array($atta_value)) {
                        $name_array = getattr_name($atta_value, $this);
                        $attrval_name_comb = implode(' X ', $name_array);
                      } else {
                        $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                        $attrval_name_comb = $attrvalue_data['name'];
                      }
                      if (!empty($plist['shop_id'])) {
                        if ($sess_shop_id == $plist['shop_id']) {
                          $someflag = true;
                        } else {
                          $someflag = false;
                        }
                        $encodeprodid = md5($plist['id']);


                        if ($someflag == true) {





          ?>
                         <div class="col-md-3 col-12 picklecontant">
                           <div class="card" style="height:400px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                               </div>
                             </div>

                           </div>
                         </div>
                       <?php  } else {  ?>
                         <div class="col-md-3 col-12 picklecontant">
                           <!-- <div class="card">
                             <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                             <div class="row">
                               <div class="col-md-1"></div>
                               <div class="col-md-6 col-6">
                                 <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                                 <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                                 <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                               </div>
                               <div class="col-md-4 col-6">
                                 <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                               </div>
                               <div class="col-md-1"></div>
                               <a href="<?php $encodeprodid = md5($plist['id']);
                                        echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-danger">Buy Now</a>
                             </div>
                           </div> -->
                           <div class="card" style="height:400px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                               </div>
                             </div>

                           </div>
                         </div>



         <?php     }
                      }
                    }
                  }
                }
              }
            }
          }

          ?>
         <div class="col-md-3 col-12">
           <img class="mb-4 wwlo" style="height:400px;" src="<?php echo base_url('assets/website/images/Little/22.png'); ?>">
         </div>
       </div>
     </div>
   </section>

   <section style="background-color: #f0eded;">
     <div class="row" style="padding-top: 20px; margin-left: 95px; ">
       <?php if (!empty($categorytree)) {

          foreach ($categorytree as $category) {

            if ($category['slug'] == 'home-made-pickle-2') {
              $cateryname = $category['name'];
            }
          }
        }
        ?>
       <div class="col-md-2 hrpound" style="background: #ff191a; padding: 0px;">
         <h4 class="hmp-edit"><?php echo $cateryname; ?></h4>
       </div>
       <div class="col-md-8 hrpound">
         <hr style="border: 1px solid #cccccc;">
       </div>
       <div class="col-md-2 hrpound">
         <a href="<?php echo base_url('website/catproduct/' . $cateryname . ''); ?>" style="color: #black; padding-top: -4px; font-size: 20px;" id="picklemore"><b>View All <i class="fa fa-hand-pointer-o" aria-hidden="true"></i><b></a>
       </div>
     </div>
   </section>



   <section class="Pickle" style="background-color: red; padding-top: 80px; padding-bottom: 80px;">
     <div class="container-fluid">
       <center>
         <h4 class="made"><?php echo $cateryname; ?></h4>
       </center>
       <div class="row">
         <div class="col-md-3 ">
           <img style="height:400px;" src="<?php echo base_url('assets/website/images/pickel1.png'); ?>" class="banimgpickle">
         </div>
         <!-- backened -->
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {
              if ($category['slug'] == 'home-made-pickle-2') {
                if (!empty($category['catproducts'])) {


                  if (!empty($category['catproducts'])) {
                    $shop_data = $this->session->shop_session;
                    $sess_shop_id = $shop_data['id'];
                    $someflag = false; //$locate_session = $this->session->location_session; $someflag = false;                
                    $categoryprod = $category['catproducts'];
                    $i = 0;
                    foreach ($categoryprod as $plist) {
                      $i++;
                      if ($i == 7) {
                        break;
                      }
                      if (!empty($plist['path'])) {
                        $path = json_decode($plist['path']);
                      } else {
                        $path['0'] = '';
                      }
                      $atta_value = json_decode($plist['attrval']);
                      if (is_array($atta_value)) {
                        $name_array = getattr_name($atta_value, $this);
                        $attrval_name_comb = implode(' X ', $name_array);
                      } else {
                        $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                        $attrval_name_comb = $attrvalue_data['name'];
                      }
                      if (!empty($plist['shop_id'])) {
                        if ($sess_shop_id == $plist['shop_id']) {
                          $someflag = true;
                        } else {
                          $someflag = false;
                        }
                        $encodeprodid = md5($plist['id']);


                        if ($someflag == true) {


          ?>
                         <div class="col-md-3 col-12 picklecontant">
                           <div class="card" style="height:400px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:220px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;"> <i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                               </div>
                             </div>

                           </div>
                           <!-- <div class="card">
                             <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                             <div class="row">
                               <div class="col-md-1"></div>
                               <div class="col-md-6 col-6">
                                 <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                                 <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                                 <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                               </div>
                               <div class="col-md-4 col-6">
                                 <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                               </div>
                               <div class="col-md-1"></div>
                               <a href="<?php $encodeprodid = md5($plist['id']);
                                        echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangerone">Buy Now</a>
                             </div>
                           </div> -->
                         </div>
                       <?php  } else {  ?>

                         <div class="col-md-3 col-12">
                           <!-- <div class="card">
                             <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                             <div class="row">
                               <div class="col-md-1"></div>
                               <div class="col-md-6 col-6">
                                 <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                                 <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                                 <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                               </div>
                               <div class="col-md-4 col-6">
                                 <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                               </div>
                               <div class="col-md-1"></div>
                               <a href="<?php $encodeprodid = md5($plist['id']);
                                        echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangerone">Buy Now</a>
                             </div>
                           </div> -->
                           <div class="card" style="height:460px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:250px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;"> <i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                               </div>
                             </div>

                           </div>
                         </div>

         <?php }
                      }
                    }
                  }
                }
              }
            }
          }
          ?>
         <!-- <div class="col-md-3  col-12 mt-4"> -->
         <div class="col-md-3 ">
           <div class="card" style="margin-top:10px;">
             <img style="height:400px;" src="<?php echo base_url('assets/website/images/Little/29.png'); ?>" class="design">
           </div>
         </div>
       </div>
     </div>
   </section>


   <section style="background-image: url(<?php echo base_url('assets/website/images/30.png'); ?>); background-size: cover; padding-top: 70px; padding-bottom: 70px;">
     <div class="container">
       <div class="row">
         <div class="col-md-5 mt-2">
           <h5 style="color: white;">Who we are</h5>
           <hr style="border: 1px solid #e9972c; width: 90%;">
           <p style="color: white;">Self-help group, is a group of women living in rural area. Its our commitment to help them financial strong and independent. Consumer can buy these products and help them to smile by providing financial support.</p>
         </div>

         <div class="col-md-7">
           <h4 style="color: white;">TAKE A TOUR OF OUR BEST SERVICES</h4>
           <hr style="border: 1px solid #e9972c;">
           <div class="row">
             <div class="col-md-6">
               <video id="myVideo" width="100%" height="200" controls autoplay muted="true" style="border:5px solid #d53838eb; padding: 5px;border-radius: 5px;">
                 <source src="<?php echo base_url('assets/website/images/vd.mp4'); ?>" type="video/mp4">
               </video>

             </div>
             <div class="col-md-6">
               <video id="myVideo" width="100%" height="200" controls autoplay muted="true" style="border:5px solid #d53838eb; padding: 5px;border-radius: 5px;">
                 <source src="<?php echo base_url('assets/website/images/vd.mp4'); ?>" type="video/mp4">
               </video>
             </div>
           </div>
         </div>
       </div>
       <!--  <span class="morebtn" >Know more</span>  -->
     </div>
   </section>

   <section class="teasec" style="padding-top: 50px; padding-bottom: 60px; background-color: #f0eded;">
     <div class="container-fluid">
       <div class="row" style="padding-top: 20px; padding-bottom: 29px;">
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {

              if ($category['slug'] == 'tea-coffee') {
                $cateryname = $category['name'];
              }
            }
          }
          ?>
         <div class="col-md-2">
           <h4 class="teaedit"><?php echo $cateryname; ?></h4>
         </div>
         <div class="col-md-9 hrpound">
           <hr style="border: 1px solid #cccccc;">
         </div>
         <div class="col-md-1 hrpound">
           <a href="<?php echo base_url('website/catproduct/' . $cateryname . ''); ?>" class="view1" style="color:black"><b>View All <i class="fa fa-hand-pointer-o" aria-hidden="true"></i><b></a>
         </div>
       </div>
       <div class="row">
         <div class="col-md-3">
           <div class="card" style="margin-top:10px;">
             <img src="<?php echo base_url('assets/website/images/teascr.png'); ?>" class="teaimg1">
           </div>
         </div>
         <!-- backend -->
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {
              if ($category['slug'] == 'tea-coffee') {
                if (!empty($category['catproducts'])) {


                  if (!empty($category['catproducts'])) {
                    $shop_data = $this->session->shop_session;
                    $sess_shop_id = $shop_data['id'];
                    $someflag = false; //$locate_session = $this->session->location_session; $someflag = false;                
                    $categoryprod = $category['catproducts'];
                    $i = 0;
                    foreach ($categoryprod as $plist) {
                      if ($i == 7) {
                        break;
                      }
                      if (!empty($plist['path'])) {
                        $path = json_decode($plist['path']);
                      } else {
                        $path['0'] = '';
                      }
                      $atta_value = json_decode($plist['attrval']);
                      if (is_array($atta_value)) {
                        $name_array = getattr_name($atta_value, $this);
                        $attrval_name_comb = implode(' X ', $name_array);
                      } else {
                        $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                        $attrval_name_comb = $attrvalue_data['name'];
                      }
                      if (!empty($plist['shop_id'])) {
                        if ($sess_shop_id == $plist['shop_id']) {
                          $someflag = true;
                        } else {
                          $someflag = false;
                        }
                        $encodeprodid = md5($plist['id']);


                        if ($someflag == true) {


          ?>
                         <div class="col-md-3 col-12 picklecontant">
                           <!-- <div class="card">
                             <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                             <div class="row">
                               <div class="col-md-1"></div>
                               <div class="col-md-6 col-6">
                                 <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                                 <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                                 <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                               </div>
                               <div class="col-md-4 col-6">
                                 <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                               </div>
                               <div class="col-md-1"></div>
                               <a href="<?php $encodeprodid = md5($plist['id']);
                                        echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangertwo">Buy Now</a>
                             </div>
                           </div> -->
                           <div class="card" style="height:460px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:250px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;">Buy Now</a>
                               </div>
                             </div>

                           </div>
                         </div>
                       <?php } else { ?>

                         <div class="col-md-3 col-12 picklecontant">
                           <!-- <div class="card">
                             <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                             <div class="row">
                               <div class="col-md-1"></div>
                               <div class="col-md-6 col-6">
                                 <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                                 <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                                 <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                               </div>
                               <div class="col-md-4 col-6">
                                 <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                               </div>
                               <div class="col-md-1"></div>
                               <a href="<?php $encodeprodid = md5($plist['id']);
                                        echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangertwo">Buy Now</a>
                             </div>
                           </div> -->
                           <div class="card" style="height:460px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:250px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;"> <i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                               </div>
                             </div>

                           </div>
                         </div>





         <?php        }
                      }
                    }
                  }
                }
              }
            }
          }
          ?>

       </div>
     </div>
   </section>



   <section class="foodsupplement" style="padding-top: 50px; padding-bottom: 50px; background-color: #f0eded;">
     <div class="container-fluid">
       <div class="row" style="padding-top: 20px; padding-bottom: 29px;">
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {

              if ($category['slug'] == 'food-supplements-2') {
                $cateryname = $category['name'];
              }
            }
          }
          ?>
         <div class="col-md-2">
           <h4 class="food"><?php echo $cateryname; ?></h4>
         </div>
         <div class="col-md-9 hrpound">
           <hr style="border: 1px solid #cccccc;">
         </div>
         <div class="col-md-1 hrpound">
           <a href="<?php echo base_url('website/catproduct/' . $cateryname . ''); ?>" class="all" style="color:black"><b>View All <i class="fa fa-hand-pointer-o" aria-hidden="true"></i><b></a>
         </div>
       </div>
       <div class="row">
         <div class="col-md-3">
           <img src="<?php echo base_url('assets/website/images/food.png'); ?>" class="foodimg22">
         </div>

         <!-- cart -->
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {
              if ($category['slug'] == 'food-supplements-2') {
                if (!empty($category['catproducts'])) {


                  if (!empty($category['catproducts'])) {
                    $shop_data = $this->session->shop_session;
                    $sess_shop_id = $shop_data['id'];
                    $someflag = false; //$locate_session = $this->session->location_session; $someflag = false;                
                    $categoryprod = $category['catproducts'];
                    $i = 0;
                    foreach ($categoryprod as $plist) {
                      if ($i == 7) {
                        break;
                      }
                      if (!empty($plist['path'])) {
                        $path = json_decode($plist['path']);
                      } else {
                        $path['0'] = '';
                      }
                      $atta_value = json_decode($plist['attrval']);
                      if (is_array($atta_value)) {
                        $name_array = getattr_name($atta_value, $this);
                        $attrval_name_comb = implode(' X ', $name_array);
                      } else {
                        $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                        $attrval_name_comb = $attrvalue_data['name'];
                      }
                      if (!empty($plist['shop_id'])) {
                        if ($sess_shop_id == $plist['shop_id']) {
                          $someflags = true;
                        } else {
                          $someflags = false;
                        }
                        $encodeprodid = md5($plist['id']);


                        if ($someflags == true) {


          ?>

                         <div class="col-md-3 col-12 picklecontant">
                           <!-- <div class="card">
                             <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                             <div class="row">
                               <div class="col-md-1"></div>
                               <div class="col-md-6 col-6">
                                 <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                                 <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                                 <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                               </div>
                               <div class="col-md-4 col-6">
                                 <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                               </div>
                               <div class="col-md-1"></div>
                               <a href="<?php $encodeprodid = md5($plist['id']);
                                        echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangerthree">Buy Now</a>
                             </div>
                           </div> -->
                           <div class="card" style="height:460px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:250px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;"> <i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                               </div>
                             </div>

                           </div>
                         </div>
                       <?php } else { ?>


         <?php  }
                      }
                    }
                  }
                }
              }
            }
          }
          ?>

         <div class="col-md-3">

           <img src="<?php echo base_url('assets/website/images//42.png'); ?>" class="foodimg">

         </div>
       </div>
     </div>
   </section>



   <section class="care" style="padding-top: 50px; padding-bottom: 50px; background-color: #f0eded;">
     <div class="container-fluid">
       <div class="row" style="padding-top: 20px; padding-bottom: 29px;">
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {

              if ($category['slug'] == 'personal-oral-care-2') {
                $cateryname = $category['name'];
              }
            }
          }
          ?>
         <div class="col-md-2">
           <h4 class="personal "><?php echo $cateryname; ?></h4>
         </div>
         <div class="col-md-9 hrpound">
           <hr style="border: 1px solid #cccccc;">
         </div>
         <div class="col-md-1 hrpound">
           <a href="<?php echo base_url('website/catproduct/' . $cateryname . ''); ?>" style="color: #black; padding-top: -4px; font-size: 20px;"><b>View All <i class="fa fa-hand-pointer-o" aria-hidden="true"></i><b></a>
         </div>
       </div>
       <div class="row">
         <div class="col-md-3">
           <div class="card" style="margin-top:10px;">
             <center><img src="<?php echo base_url('assets/website/images/care.png'); ?>" class="careimg"></center>
           </div>
         </div>
         <!-- backend -->
         <?php if (!empty($categorytree)) {

            foreach ($categorytree as $category) {
              if ($category['slug'] == 'personal-oral-care-2') {
                if (!empty($category['catproducts'])) {


                  if (!empty($category['catproducts'])) {
                    $shop_data = $this->session->shop_session;
                    $sess_shop_id = $shop_data['id'];
                    $someflag = false; //$locate_session = $this->session->location_session; $someflag = false;                
                    $categoryprod = $category['catproducts'];
                    $i = 0;
                    foreach ($categoryprod as $plist) {
                      if ($i == 7) {
                        break;
                      }
                      if (!empty($plist['path'])) {
                        $path = json_decode($plist['path']);
                      } else {
                        $path['0'] = '';
                      }
                      $atta_value = json_decode($plist['attrval']);
                      if (is_array($atta_value)) {
                        $name_array = getattr_name($atta_value, $this);
                        $attrval_name_comb = implode(' X ', $name_array);
                      } else {
                        $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                        $attrval_name_comb = $attrvalue_data['name'];
                      }
                      if (!empty($plist['shop_id'])) {
                        if ($sess_shop_id == $plist['shop_id']) {
                          $someflag = true;
                        } else {
                          $someflag = false;
                        }
                        $encodeprodid = md5($plist['id']);


                        if ($someflag == true) {


          ?>
                         <div class="col-md-3 col-12 picklecontant">
                           <!-- <div class="card">
                             <center><img src="<?php echo file_url("$path[0]"); ?>" class="poneimg"></center>
                             <div class="row">
                               <div class="col-md-1"></div>
                               <div class="col-md-6 col-6">
                                 <p class="home-edit1"><?php echo $plist['lowcatname']; ?></p>
                                 <h6 class="red-edit1"><?php echo $plist['product_name']; ?></h6>
                                 <p class="shg1"><?php echo $plist['shop_name']; ?></p>
                               </div>
                               <div class="col-md-4 col-6">
                                 <p class="rupee1">₹<?php echo (int)$plist['online_price']; ?></p>

                               </div>
                               <div class="col-md-1"></div>
                               <a href="<?php $encodeprodid = md5($plist['id']);
                                        echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangerfour">Buy Now</a>
                             </div>
                           </div> -->
                           <div class="card" style="height:460px;margin-top:10px;">
                             <div class="row">
                               <div class="col-md-12">
                                 <img src="<?php echo file_url("$path[0]"); ?>" style="border-top-left-radius: 9%;border-top-right-radius: 9%;width:100%;height:250px;object-fit: cover !importent;" alt="...">

                               </div>
                             </div>
                             <div class="row">
                               <div class="col-md-12 ">
                                 <h8 style="margin:10px;width:100%;"><?php echo $plist['lowcatname']; ?></h8>
                                 <h6 class="red-edit1" style="margin:10px;"><?php echo $plist['product_name']; ?>&nbsp;&nbsp;<spen style="font-size:small"><?php echo $attrval_name_comb; ?></spen>
                                 </h6>
                               </div>
                               <div class="col-md-12" style="margin-left:10px;">
                                 <p style="font-size:x-large"><b> ₹ <s><?php echo $this->amount->toDecimal($plist['mrp'], false); ?></s> <?php echo (int)$plist['online_price']; ?></b></p>
                               </div>
                             </div>
                             <div class="row">
                               <div class="col-sm-12">
                                 <a href="<?php $encodeprodid = md5($plist['id']);
                                          echo base_url("website/productDescription/$encodeprodid"); ?>" class="buttonindex" style="width:100%;background-color:#e76224;font-size: 20px;
                                        font-weight: 700;border-radius:15%;padding:5px;"> <i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy Now</a>
                               </div>
                             </div>

                           </div>
                         </div>
                       <?php } else {  ?>


         <?php      }
                      }
                    }
                  }
                }
              }
            }
          }
          ?>

         <div class="col-md-3 mt-4">
           <div class="card" style="margin-top:10px;">
             <center><img src="<?php echo base_url('assets/website/images/49.png'); ?>" class="girl"></center>
           </div>
         </div>
       </div>
     </div>
   </section>




   <!-- <section style="background-color: #f0eded;">
         <div class="row" style="padding-top: 20px; margin-left: 95px;">
          <div class="col-md-2" style="background: #202020; padding: 0px;">
            <h4 class="make_edit hrpound"><span style="color: white; font-weight: 100">Our MAKEUP</span>KIT</h4>
          </div>
          <div class="col-md-8 hrpound">
            <hr style="border: 1px solid #cccccc;">
          </div>
          <div class="col-md-2 hrpound">
             <p style="color: #b1b9c1; padding-top: -4px; font-size: 20px;">View All</p>
          </div>
        </div>
      </section>
  
  <section class="makeup" style="padding-top: 70px; padding-bottom: 70px; background-color: #edcee0;">
        <div class="container-fluid">
            <center><h4 class="made" style="background: #202020c7;">MAKEUP <span style="font-weight: bold;">KIT</span></h4></center>

            <div class="row">
              <div class="col-md-3">
                 <center><img src="<?php echo base_url('assets/website/images/makeup.png'); ?>" class="mmkk"></center>
              </div>
            
                <?php if (!empty($categorytree)) {

                  foreach ($categorytree as $category) {
                    if ($category['design_type'] == 'showproducts') {
                      if (!empty($category['catproducts'])) {
                        if (!empty($category['catproducts'])) {
                          $shop_data = $this->session->shop_session;
                          $sess_shop_id = $shop_data['id'];
                          $someflag = false; //$locate_session = $this->session->location_session; $someflag = false;                
                          $categoryprod = $category['catproducts'];
                          foreach ($categoryprod as $plist) {
                            if (!empty($plist['path'])) {
                              $path = json_decode($plist['path']);
                            } else {
                              $path['0'] = '';
                            }
                            $atta_value = json_decode($plist['attrval']);
                            if (is_array($atta_value)) {
                              $name_array = getattr_name($atta_value, $this);
                              $attrval_name_comb = implode(' X ', $name_array);
                            } else {
                              $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                              $attrval_name_comb = $attrvalue_data['name'];
                            }
                            if (!empty($plist['shop_id'])) {
                              if ($sess_shop_id == $plist['shop_id']) {
                                $someflag = true;
                              } else {
                                $someflag = false;
                              }
                              $encodeprodid = md5($plist['id']);


                              if ($someflag == true) {


                ?>

              <div class="col-md-3">
                <div class="card">
                 <center><img src="<?php echo file_url("$path[0]"); ?>" width="98%"></center>
                    <div class="row">
                     <div class="col-md-1"></div>
                     <div class="col-md-6 col-6">
                      <p class="home-edit5">Home Made</p>
                      <h6 class="pure-edit5"><?php echo $plist['product_name']; ?></h6>
                      <p class="shg5">Shivam SHG</p>
                     </div>
                     <div class="col-md-4 col-6">
                      <p class="rupee5">₹500</p>
                      <h6 class="middletext">All itmes</h6>
                     </div>
                    <div class="col-md-1"></div>
                    <a href="<?php $encodeprodid = md5($plist['id']);
                                echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangerfive">Add to Cart</a>
                  </div>
                </div>
              </div>
            <?php  } else { ?>
              <div class="col-md-3">
                <div class="card">
                 <center><img src="<?php echo file_url("$path[0]"); ?>" width="98%"></center>
                    <div class="row">
                     <div class="col-md-1"></div>
                     <div class="col-md-6 col-6">
                      <p class="home-edit5">Home Made</p>
                      <h6 class="pure-edit5"><?php echo $plist['product_name']; ?></h6>
                      <p class="shg5">Shivam SHG</p>
                     </div>
                     <div class="col-md-4 col-6">
                      <p class="rupee5">₹500</p>
                      <h6 class="middletext">All itmes</h6>
                     </div>
                    <div class="col-md-1"></div>
                    <a href="<?php $encodeprodid = md5($plist['id']);
                                echo base_url("website/productDescription/$encodeprodid"); ?>" class="btn btn-dangerfive">Add to Cart</a>
                  </div>
                </div>
              </div>

        <?php    }
                            }
                          }
                        }
                      }
                    }
                  }
                }
        ?>
             
               <div class="col-md-3">
                   <img src="<?php echo base_url('assets/website/images/52.png'); ?>" class="makeuping" >
              </div>
           </div>
        </div>
    </section> -->


   <section class="needsec" style="padding-top: 60px; padding-bottom: 80px; background-color: #f0eded;">
     <div class="container-fluid">
       <div class="row">
         <div class="col-md-9">
           <h4 class="you">You need to know how to self help group making home made</h4>
           <p class="masala">Masala, Pickle, Clothier Item, Personal care product etc. with full efforts you can buy <br>
             these products and help them to smile by providing financial support.</p>
         </div>
         <div class="col-md-3 mt-3">
           <span class="morebtn">More Button</span>
         </div>
       </div>
       <div class="row">
         <div class="col-md-4">
           <img src="<?php echo base_url('assets/website/images/53.png'); ?>" class="littimg">
         </div>
         <div class="col-md-4">
           <img src="<?php echo base_url('assets/website/images/54.png'); ?>" class="littimg">
         </div>
         <div class="col-md-4">
           <img src="<?php echo base_url('assets/website/images/55.png'); ?>" class="littimg">
         </div>
       </div>
     </div>
   </section>
   <?php
    function getattr_name($array, $e)
    {
      if (!empty($array)) {
        $name_array = array();
        foreach ($array as $arr) {
          $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
          $name_array[] = $attrvalue_data['name'];
        }
        return $name_array;
      }
    }
    include 'bottom_section.php'; ?>

   <script>
     new Glider(document.querySelector('.deals_of_week_glider_slider'), {
       slidesToShow: 5,
       slidesToScroll: 5,
       draggable: true,

     });
     var sliders = document.querySelectorAll('.new-arrivals-slider');
     for (var i = 0; i < sliders.length; i++) {
       new Glider(sliders[i], {
         slidesToShow: 5,
         slidesToScroll: 5,
         draggable: true,
       });
     }
   </script>
   <script>
     var owl = $('.owl-carousel');
     owl.owlCarousel({
       // items:5,
       loop: true,
       margin: 10,
       autoplay: true,
       autoplayTimeout: 2100,
       autoplayHoverPause: true,
       responsive: {
         0: {
           items: 2
         },
         375: {
           items: 2
         },
         600: {
           items: 3
         },
         960: {
           items: 4
         },
         1200: {
           items: 5
         }
       }
     });
     var owl = $('.owl-carousel2');
     owl.owlCarousel({
       // items:5,
       loop: true,
       margin: 10,
       autoplay: true,
       autoplayTimeout: 2100,
       autoplayHoverPause: true,
       responsive: {
         0: {
           items: 1
         },
         375: {
           items: 1
         },
         600: {
           items: 1
         },
         960: {
           items: 1
         },
         1200: {
           items: 1
         }
       }
     });
     // var owl = $('#partener');
     //        owl.owlCarousel({
     //          loop: false,
     //          nav: false,
     //          margin: 10,
     //          autoplay: true,
     //          autoplayTimeout: 2000,
     //          responsive: {
     //            0: {
     //              items: 3
     //            },
     //            375: {
     //              items: 3
     //            },
     //            600: {
     //              items: 4
     //            },
     //            960: {
     //              items: 8
     //            },
     //            1200: {
     //              items: 9
     //            }
     //          }
     //        });
     $(document).ready(function() {
       //  var owl = $('#partener');
       //  owl.owlCarousel({
       //    loop: false,
       //    nav: false,
       //    margin: 10,
       //    autoplay: true,
       //    autoplayTimeout: 2000,
       //    responsive: {
       //      0: {
       //        items: 3
       //      },
       //      375: {
       //        items: 3
       //      },
       //      600: {
       //        items: 4
       //      },
       //      960: {
       //        items: 8
       //      },
       //      1200: {
       //        items: 9
       //      }
       //    }
       //  });
       $('body').on('click', '.AddCartBtn', function() {
         var qty = $(this).closest('.ProductWrap').find('.QtIn').val();
         var prod = $(this).closest('.ProductWrap').find('.prodid').val();
         var variantid = $(this).closest('.ProductWrap').find('.variantid').val();
         $.ajax({
           type: "POST",
           url: "<?php echo base_url("website/save_tocart"); ?>",
           data: {
             qty: qty,
             prod: prod,
             vid: variantid
           },
           success: function(data) {
             retun = JSON.parse(data);
             $('body .cartItem .count').text(retun.count);
             location.reload();
           }
         });
       });
       $('.owl-carousel').owlCarousel({
         loop: false,
         margin: 10,
         nav: false,
         autoplayTimeout: 5000,
         responsive: {
           0: {
             items: 1
           },
           600: {
             items: 3
           },
           1000: {
             items: 5
           }
         }
       });

       //  $('.owl-carousel2').owlCarousel({
       //    loop: false,
       //    margin: 10,
       //    nav: false,
       //    autoplayTimeout: 5000,
       //    responsive: {
       //      0: {
       //        items: 1
       //      },
       //      600: {
       //        items: 1
       //      },
       //      1000: {
       //        items: 1
       //      }
       //    }
       //  });

     });
   </script>
   </body>

   </html>