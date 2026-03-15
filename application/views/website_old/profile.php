<script src="https://kit.fontawesome.com/8a85d47617.js" crossorigin="anonymous" integrity="sha384-7cupKsyf1krt0hPaFhz7o347RIzmECgbuiiOTe+NbIi9eA5z8RSNuYFdTDgRTZHH"></script>
<section class="">
      <div class="container-fluid">
        <div class="row">          
            <section class="profile">
              <div class="container">
                <div class="row">
                  <div class="col-md-12">
                    <div class="profile-details">
                      <h3>Profile</h3><hr>
                      <!---------------------------------- Response Msg ------------------------------------------->
                    <?php 
                        $popup="d-none";
                        $msg=$pstatus=$picon='';
                        if($this->session->flashdata('request_msg')!==NULL){
                            $msg=$this->session->flashdata('request_msg');
                            $pstatus="success";
                            $picon="check";
                            $popup="";
                        }
                        if($this->session->flashdata('request_err_msg')!==NULL){
                            $msg=$this->session->flashdata('request_err_msg');
                            $pstatus="danger";
                            $picon="exclamation";
                            $popup="";
                        }
                    ?>
                    <div class="alert alert-<?php echo $pstatus ?> alert-dismissible msg-popup <?php echo $popup ?>">
                        <button type="button" id='msgpopup' class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <i class="icon fa fa-<?php echo $picon ?>"></i>
                        <?php echo $msg; ?>
                    </div>
            <!---------------------------------- End Response Msg ------------------------------------------->   
                      <div class="row">
                        <div class="col-md-3">
                          <div class="profile-image">
                            <form enctype="multipart/form-data" method="post" action="<?php echo base_url('website/upload_profile_pic');?>">
                            <label for="upload">
                                <img src="<?php echo file_url("$customerdata[cust_image]") ?>" class="img-fluid rounded-circle" alt="profile pic">
                                <input type="file" id="upload" name='profile_pic' style="display:none">
                                <p class="btn-info btn-sm mt-1">Upload Profile Pic</p>
                                <input type="hidden" name="cust_id" id='cust_id' value='<?php echo $customerdata['id'];?>'>
                                <input type="submit" name='submit' id='profile_submit' value="submit" style="display:none">
                                <a href='<?php echo base_url("/edit_profile");?>'>
                                  <button type="button" class="btn btn-success form-control p-0" value="Edit Profile"><i class="fas fa-edit"></i> Edit Profile</button>
                                </a>
                            </label>  
                            </form>
                          </div>
                        </div>
                        <div class="col-md-9 adj-details">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="profile-name">
                                        <p>Hello,</p>
                                        <p><?php echo ucwords($customerdata['cust_name']);?></p>
                                    </div>                                    
                                    <p style="margin-top: 20px;"><b>Name : </b> <?php echo $customerdata['cust_name'];?></p>
                                    <p><b>Email : </b> <?php echo $customerdata['cust_email'];?></p>
                                    <p><b>Mobile No. : </b> +91 - <?php echo $customerdata['cust_mobile'];?></p>
                                </div>
                                <!-- <div class="col-md-6">
                                  <?php //if($this->session->member){ ?>
                                    <b class='profile-name'><p style='text-transform:uppercase'>Wallet Money</p></b><hr class='mt-1'>
                                    <div id="wallet"></div>
                                    <b class='profile-name'><p class="mt-3" style='text-transform:uppercase'>Member ID</p></b><hr class='mt-1'>
                                    <div class="referal_code"><?php //$referal = strtoupper($this->session->member); echo $referal;?> 
                                    <span onclick="copyToClipboard(this);" id='example' data-toggle="popover" data-placement="top" data-content="Copied to Clipboard">
                                        <img src="<?php //echo file_url('assets/website/images/copy.svg');?>" alt="copy" width="25px" height="25px">
                                    </span>                                    
                                    </div>
                                    <?php //}else{ ?>
                                      <b class='profile-name'><p style='text-transform:uppercase'>Become a Member</p></b><hr class='mt-1'>
                                      <input type="text" id="member" placeholder="Enter Member ID" class="form-control">
                                      <input type="hidden" id="member_id">
                                      <div id="member_resp"></div>
                                      <button class="btn btn-sm btn-success mt-2" id="add_member" disabled>save</button>
                                      <b class='profile-name'><p class="mt-3" style='text-transform:uppercase'>Share App</p></b><hr class='mt-1'>
                                    <?php // } ?>
                                    <div class="share_icons">
                                      <i class="fas fa-share-alt" aria-hidden="true"></i>                                      
                                      <?php// if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == "com.ecommerce.avs") { ?>
                                      <a href="whatsapp://send?text=Install This App Now  https://play.google.com/store/apps/details?id=com.ecommerce.avs">
                                        <i class="fab fa-whatsapp bg-success" aria-hidden="true"></i>
                                      </a>
                                      <a href='https://www.facebook.com/sharer/sharer.php?u=https://play.google.com/store/apps/details?id=com.ecommerce.avs&quote=Let the shopping Begin'>
                                        <i class="fab fa-facebook-f bg-primary" aria-hidden="true"></i>
                                      </a>
                                      <a href='https://twitter.com/intent/tweet?text=Hey check out my app at: https://play.google.com/store/apps/details?id=com.ecommerce.avs . Let the shopping Begin'>
                                        <i class="fab fa-twitter bg-info" aria-hidden="true"></i>
                                      </a>
                                      <?php //}else{ ?>
                                      <a href="https://api.whatsapp.com/send?text=Install This App Now  https://play.google.com/store/apps/details?id=com.ecommerce.avs" target="_blank">
                                        <i class="fab fa-whatsapp bg-success" aria-hidden="true"></i>
                                      </a>
                                      <a href='https://www.facebook.com/sharer/sharer.php?u=https://play.google.com/store/apps/details?id=com.ecommerce.avs&quote=Let the shopping Begin' target="_blank">
                                        <i class="fab fa-facebook-f bg-primary" aria-hidden="true"></i>
                                      </a>
                                      <a href='https://twitter.com/intent/tweet?text=Hey check out my app at: https://play.google.com/store/apps/details?id=com.ecommerce.avs . Let the shopping Begin' target="_blank">
                                      <i class="fab fa-twitter bg-info" aria-hidden="true"></i>
                                      </a>
                                      <?php //} ?>
                                      
                                    </div>
                                </div> -->
                            </div>
                          </div>
                        <div class="clearfix"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
            <input type="text" style='outline: 0; border: 0;color: #fff;box-shadow: none;background: #fff;' id='send_text' value="">            
        </div>
      </div>
    </section> 
    <style>
        footer{
            position: relative;
            top: -50px;
            z-index: 99;
        }
    </style>  
    <?php include('bottom_section.php');?>
    <script>
  $('document').ready(function(){
    var member_id="<?php echo $customerdata['member_id']; ?>";
      if(member_id!=0){
    $.ajax({
      url:"<?php echo API_URL."shoppingwalletamt" ?>",
      method:"POST",
      data:{member_id:member_id},
      dataType:"json",
      success: function(data) {
        if(data.status==true){
          $('#wallet').append("<p>"+data.wallet1+" :  <b> ₹ "+data.wallet1_amt+"</b></p>");
          $('#wallet').append("<p>"+data.wallet2+" :  <b> ₹ "+data.wallet2_amt+"</b></p>");
          $('#wallet').append("<p>"+data.wallet3+" :  <b> ₹ "+data.wallet3_amt+"</b></p>");
          $('#wallet').append("<p>"+data.wallet4+" :  <b> ₹ "+data.wallet4_amt+"</b></p>");
        }
      } 
    });
  }
        // $('#example').popover();
        // $('#example').popover('hide');
        function copyToClipboard(elem) {
	        // create hidden text element, if it doesn't already exist
            var target = document.getElementById("send_text");
            var currentFocus = document.activeElement;
            target.focus();
            console.log(target.value.length);
            target.setSelectionRange(0, target.value.length);
            
            // copy the selection
            var succeed;
            try {
                succeed = document.execCommand("copy");
            } catch(e) {
                succeed = false;
            }
            console.log(succeed);
            return succeed;
        }
        $('#upload').change(function(){
            $('#profile_submit').trigger('click');
        });

  $('body').on('keyup','#member',function(){
    if($(this).val().length=='9'){
      var member=$(this).val();
    $.ajax({
      url:"<?php echo API_URL."getid" ?>",
      method:"POST",
      data:{memberid:member},
      dataType:"json",
      success: function(data) {
        console.log(data);
        if(data.status==true){
        $('#member_id').val(data.data.id);
        $('#member_resp').html("<b class='text-success'>"+data.data.name+"&nbsp;&nbsp;<i class='fa fa-check-circle'></i></b>");  
        $('#add_member').removeAttr('disabled',true);
        }else{
          $('#member').val('');
          $('#member_id').val('');
          $('#member_resp').html("<b class='text-danger'>"+data.message+"&nbsp;&nbsp;<i class='fa fa-times'></i></b>");
        }
      } 
    });
    }else if($(this).val().length > '9'){
      alert("Invalid Member Id");
      $('#member_id').val('');
      $('#member_resp').html("<b class='text-danger'>Please Enter Correct Username</b>");
    }
  });
  $('body').on('click','#add_member',function(){ 
    var member=$('#member').val();
    var member_id=$('#member_id').val();
    var cust_id=$('#cust_id').val();
    if(member !='' && member_id!=''){
      $.ajax({
      url:"<?php echo base_url('website/add_member'); ?>",
      method:"POST",
      data:{member_id:member_id,member:member,cust_id:cust_id},
      // dataType:"json",
      success: function(data){
        //console.log(data);
          alert(data); 
          location.reload();
      } 
    });
    }else{
      alert("Please Enter Member ID !!");
    }
  });
});
        
    </script>
  </body>
</html>