<?php session_start();
$loginid = $_GET['id'];
 ?>
<script src="https://kit.fontawesome.com/8a85d47617.js" crossorigin="anonymous" integrity="sha384-7cupKsyf1krt0hPaFhz7o347RIzmECgbuiiOTe+NbIi9eA5z8RSNuYFdTDgRTZHH"></script>
<form action="<?php echo  base_url('website/updatepassword');?>" method="post">
  <div class="container registerform" align="center">
    <div class="row">
    <div class="col-md-12">
        <div class="col-md-2"></div>
	    <div class="col-md-6" align="left">
	        </br>
            <h3>Update Password</h3><sub>(Please Enter New password)</sub>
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
            <!--------------------------------End Of Response Msg------------------------------------------->
            <hr>
            <label for="psw-repeat" class="mb-0"><b>Otp Automatically Enter<span class="text-danger">*</span></b></label>
             <input type="hidden" name="id" value="<?php echo $loginid; ?>">
            <div class="input-group">

              <input type="password" class="form-control" value="<?php echo  $_SESSION['otp'];  ?>" required style="width: 90%;" readonly>
              <div class="input-group-append" style="width:10%;">
                  <span class="input-group-text fas-icon" style="width: 100%;background-color: #f1f1f1;"><i class="fas fa-eye"></i></span>
              </div>
            </div>
            <p id='valid_remark'></p>
            <label for="psw-repeat" class="mb-0"><b>New Password <span class="text-danger">*</span></b></label>
            <div class="input-group">
              <input type="password" class="form-control" placeholder="Password" name="password" required style="width: 90%;">
              <div class="input-group-append" style="width:10%;">
                  <span class="input-group-text fas-icon" style="width: 100%;background-color: #f1f1f1;"><i class="fas fa-eye"></i></span>
              </div>
            </div>
             <p id='valid_remark'></p>
            <label for="psw-repeat" class="mb-0"><b>Confirm Password <span class="text-danger">*</span></b></label>
            <div class="input-group">
              <input type="password" class="form-control" placeholder="Confirm Password" name="con_password" required style="width: 90%;">
              <div class="input-group-append" style="width:10%;">
                  <span class="input-group-text fas-icon" style="width: 100%;background-color: #f1f1f1;"><i class="fas fa-eye"></i></span>
              </div>
            </div>
           
            <hr>
            <!-- <p class='m-1'>
              <a href='<?php echo base_url('website/forgottenpassword');?>'>Forgotten Password ?</a>
            </p> -->
            <button type="submit" class="registerbtn" id='regbtn' >Update Password</button>
	    </div>
    </div>
    <div class="col-md-2">
        <div class="text-center text-danger form-group">
            <?php if($this->session->flashdata("logerr")!==NULL){ echo $this->session->flashdata("logerr");} ?>
        </div>
    </div>
 </div>
 </div>
<div class="container signin">
  <div class="col-md-12">    
  <p>Not Registered ? Please <a href="<?php echo  base_url('register/');?>">Register</a> First.</p>
   <p>Forget password ? Please <a href="<?php echo  base_url('forgetpassword/');?>">Forgetpassword</a> First.</p>
  </div>
</div>
</form>
<?php include('bottom_section.php');?>
</body>
<script>
  $('body').on('click','.fas-icon',function(){
      var state = $(this).parent().siblings('input').prop('type');
      if(state == 'password'){
        $(this).parent().siblings('input').prop('type','text');
        $(this).html("<i class='fas fa-eye-slash'></i>");
      }else{
        $(this).parent().siblings('input').prop('type','password');
         $(this).html("<i class='fas fa-eye'></i>");
      }
  });
</script>
<script>
  $('#valid_remark').hide();
  function mobile_validate_length(that){
    var number = $(that).val();
    //console.log(number,number.length);
    if(number.length != 10){  
      $('#valid_remark').show();
     $('#valid_remark').addClass('bg-danger p-2');
     $('#valid_remark').text('Mobile No is of only 10 digits!!');   
     $('#valid_remark').css({"color":"white","border-radius":"5px"});
     setTimeout(function() {
      $('#valid_remark').fadeOut();
     },3000); 
     $('#regbtn').prop('type','button');
     return false;    
    }else{
      $('#regbtn').prop('type','submit');
    }
    
    if($.isNumeric(number) === false){
      $('#valid_remark').show();
      $('#valid_remark').addClass('bg-danger p-2');
      $('#valid_remark').text('Mobile No is Of Numbers Only !!');   
      $('#valid_remark').css({"color":"white","border-radius":"5px"});
      setTimeout(function() {
        $('#valid_remark').fadeOut();
      },3000); 
      $('#regbtn').prop('type','button');
      return false;
    }else{
      $('#regbtn').prop('type','submit');
    }
  }

  function mobile_text(that,e){
    var number = $(that).val();
    if((e.which >= 48 && e.which <=57) || (e.which >= 96 && e.which <= 105)){
      // good to go
      if(number.length == 10){  
        $('#valid_remark').show();
        $('#valid_remark').addClass('bg-danger p-2');
        $('#valid_remark').text('Mobile No is of only 10 digits!!');   
        $('#valid_remark').css({"color":"white","border-radius":"5px"});
        setTimeout(function() {
          $('#valid_remark').fadeOut(); 
        },3000);   
        e.preventDefault();    
      }
    }else if(e.which == 8 || e.which == 46 || e.which == 13|| e.which == 37|| e.which == 39){
     
    }else{
      e.preventDefault();     
    }
  };
</script>
</html>