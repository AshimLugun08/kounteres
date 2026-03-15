<?php  
 if(isset($_GET['catid'])){
   $catid = $_GET['catid'];
   $allproducts =   $this->db->get_where('product',array('cat_id'=>$catid,'prodtype'=>'product', 'status' => 1, 'publish_status' => 1))->result_array();
 }elseif(isset($_GET['search'])){
    $keyword = $_GET['search'];
    $allproducts = $this->db->like('product_name', $keyword, 'both')->get_where('product',array('prodtype'=>'product', 'status' => 1, 'publish_status' => 1))->result_array();
 }elseif(isset($_GET['dash_cat'])){
    $dash_catid = $_GET['dash_cat'];
    $allproducts = $this->db->get_where('product',array('dashboard_catid'=>$dash_catid,'prodtype'=>'product', 'status' => 1, 'publish_status' => 1))->result_array();
 }else{
   $allproducts =   $this->db->get_where('product',array('prodtype'=>'product', 'status' => 1, 'publish_status' => 1))->result_array(); 
   }

  //  echo "<pre>"; 
  // print_r($allproducts);die;
?>

    <!-- bredcrumb Area Start-->
    <section class="breadcrumb-area">
        <div class="banner-bg-img"></div>
        <div class="banner-shape-1"><img src="<?= base_url('web_assets/img/banner/shape-1.png'); ?>" alt="img"></div>
        <div class="banner-shape-2"><img src="<?= base_url('web_assets/img/banner/shape-2.png'); ?>" alt="img"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 align-self-center">
                    <div class="banner-inner text-center">
                        <h3>Choose you items
                        </h3>
                        <h1>OUR MENU</h1>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                              <li class="breadcrumb-item"><a href="<?= base_url('website/index'); ?>">Home</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Menu Tab</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- bredcrumb Area End --> 

    
    <!-- category Area Start-->
    <section class="category-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 align-self-center">
                    <ul class="category-menu">
                             <?php  
                                if(!empty($prodcat)){ 
                                  foreach ($prodcat as $cat) {       ?>      
                                     <li class="category-wrap">
                                         <a href="?catid=<?= $cat['id']; ?>"><img src="<?= base_url($cat['image_path']); ?>" alt="category"  style="width: 30px;height: 30px;border-radius: 20px;"> <?= $cat['name']; ?></a>
                                     </li>

                                     <!-- <li><a href="?catid=<?= $cat['id']; ?>"> <img src="<?= base_url($cat['image_path']); ?>" alt="img" style="width: 30px;height: 30px;border-radius: 20px;" >  <?= $cat['name']; ?> <span> (<?= $cat['tot_prods']; ?>) </span></a></li> -->

                              <?php }    }   ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- category Area End --> 

    <!-- populer Area Start-->
    <section class="populer-area pd-top-50 pd-bottom-120">
        <div class="container">
            <div class="row justify-content-center">

        <?php  if(!empty($allproducts)){         
             foreach ($allproducts as $product) {
                       $prod_id = $product['id'];
                       $allrating = $this->db->get_where('rating',array('product_id'=>$prod_id))->result_array();
                       $totolrating = count($allrating);

                           ?>  
                        <div class="col-lg-4 col-md-6">
                            <div class="single-item-wrap">
                                <div class="thumb">
                                    <img src="<?= base_url($product['path']); ?>" class="productimage" alt="img">
                                    <a class="fav-btn" href="#"><i class="ri-heart-line"></i></a>
                                </div>
                                <div class="wrap-details">
                                    <h5><a  href="<?= base_url('website/singleProduct/'.$product['id']); ?>" ><?=  $product['product_name']; ?></a></h5>
                                    <div class="wrap-footer" style="font-size:15px">
                                         <div class="rating">
                                           <?= $product['rating']; ?>
                                            <span class="rating-inner"> 
                                            <?php  
                                              for ($i=1; $i <= 5; $i++) { 
                                                if($i <= $product['rating']){
                                                  echo "<i class='ri-star-fill'></i>";
                                                }else{
                                                  echo "<i class='ri-star-half-line pe-0'></i>";     
                                                }
                                              }

                                            ?>
                                            </span>          
                                            (<?= $totolrating; ?>)
                                        </div>
                                        <h6 class="price" style="font-size:15px">₹ <?=  $product['price']; ?> </h6>
                                    </div>                            
                                </div>
                                <div class="btn-area">
                                    <a class="btn btn-secondary" href="<?= base_url('website/singleProduct/'.$product['id']); ?>">Select Product</a>         
                                </div> 
                            </div>
                        </div>

                        <?php   }  }else{ ?>
                       <div class="col-md-12 col-12 mt-4">
                         <center>   
                            <h4>Sorry, Result Not Found!!</h4> 
                         </center> 
                       </div>

        <?php    }   ?>




          <!-- 
           <div class="col-12">
                    <nav>
                        <ul class="pagination">
                            <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="ri-arrow-left-s-line"></i>
                            </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            </li>
                        </ul>
                    </nav>
                </div> -->

            </div>
        </div>
    </section>
    <!-- populer Area End -->
