 <?php $mainmenulist = maincategory_menu(array('status'=>'1'));//echo PRE;print_r($mainmenulist);die;?>
<!--<section class="CategoryBox">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <button type="button" name="CategoryListIcon" class="btn btn-success" data-toggle="collapse" data-target="#CategoriesPanel" aria-expanded="false" aria-controls="CategoriesPanel"><img src="<?php echo file_url('assets/website/images/category.svg'); ?>" alt="Category List"> <span>Shop by Category</span></button>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12">
        <div class="Categories collapse" id="CategoriesPanel">
          
          <ul>
            <li><a href="<?php echo base_url('/');?>">Home</a></li>
            <?php if(!empty($mainmenulist)){
              foreach($mainmenulist as $menulist){
                if(!empty($menulist['subcat'])){                       
              ?>
            <li><a href="<?php echo base_url("/cat/$menulist[slug]");?>"><?php echo $menulist['name'];?> <span><img src="<?php echo file_url('assets/website/images/right-arrow.svg'); ?>" alt="Angle Right"></span></a>
              <ul class="CategoryLevel1">
                <?php $subcatlist = $menulist['subcat'];
                  foreach($subcatlist as $sublist){
                    if(!empty($sublist['lowcat'])){ ?>
                  <li><a href="<?php echo base_url("lowcategory/$sublist[id]/$sublist[slug]");?>"><?php echo $sublist['name'];?> <span><img src="<?php echo file_url('assets/website/images/right-arrow.svg'); ?>" alt="Angle Right"></span></a>
                   <ul class="CategoryLevel2">
                     <?php $lowcatlist = $sublist['lowcat'];
                      foreach($lowcatlist as $lowlist){ ?>
                      <li><a href="<?php echo base_url("/lowcat/$lowlist[slug]");?>"><?php echo $lowlist['name'];?></a></li>
                    <?php } ?>
                   </ul></li>
                    <?php }else{ ?>
                  <li><a href="<?php echo base_url("/subcat/$sublist[slug]");?>"><?php echo $sublist['name'];?></a></li>
                  <?php } } ?>
              </ul>
            </li>
            <?php }else{  ?>
            <li><a href="<?php echo base_url("/cat/$menulist[slug]");?>"><?php echo $menulist['name'];?></a></li>
            <?php } } }?>            
          </ul>
        </div>
      </div>
    </div>
  </div>
</section> -->
<style type="text/css">
  .navtext{
    margin:20px;
   &:hover{
      background: white;
    }
  }
</style>
<section class="CategoryBox">
  <div class="container">
      <div class="wsmobileheader clearfix">
        <a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
      </div>
      <!-- Mobile Header -->
      <!-- <div class="headerfull"> -->
   <!--      <div class="wsmain clearfix">
          <nav class="wsmenu clearfix">
            <ul class="wsmenu-list">
              <li aria-haspopup="true"><a href="#" class="navtext"><img src="<?php echo file_url('assets/website/images/category.svg'); ?>" width="20px" alt="Category List">&nbsp;&nbsp; SHOP BY CATEGORY <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                <div class="wsshoptabing wtsdepartmentmenu clearfix">
                  <div class="wsshopwp clearfix">
                    <ul class="wstabitem clearfix">
                      <?php if(!empty($mainmenulist)){
              foreach($mainmenulist as $menulist){
                if(!empty($menulist['subcat'])){  ?>
                <li class="wsshoplink-active"><a href="#"><img src="<?php echo file_url($menulist['image_path']); ?>" class="img-fluid" style="border-radius:60%; width:50px; height:50px;">&nbsp;&nbsp;<?php echo $menulist['name'];?></a>
                       <div class="wstitemright clearfix" style="background-blend-mode:overlay;background:url('<?php echo file_url($menulist['image_path']) ?>') no-repeat center/cover; background-color:rgb(255 255 255 / 76%);">
                          <div class="container-fluid">
                            <div class="row">
                            <?php $subcatlist = $menulist['subcat'];
                  foreach($subcatlist as $sublist){
                    if(!empty($sublist['lowcat'])){ ?>
                     <div class="col-md-2">
                                <ul class="wstliststy02 clearfix text-center">
                                  <li><a href="<?php echo base_url("/lowcategory/$sublist[id]/$sublist[slug]"); ?>"><img src="<?php echo file_url($sublist['image_path']); ?>" style="border-radius: 60%; width:100px; height:100px;" ></a></li>
                                  <li class="wstheading clearfix"><a href="#"><?php echo $sublist['name'];?> </a></li>
                                </ul>
                              </div>
                     <?php }else{ ?>
                 
                  <?php } } ?>     
                            
                            </div>
                          </div>
                        </div>
                      </li>

                      <?php }else{ ?>
                        <?php } } }?>
                    </ul>
                  </div>
                </div>
              </li>
            </ul>
          </nav>
        </div> -->
      <!-- </div> -->
  </div>
</section>
  <div id="snackbar"></div>

