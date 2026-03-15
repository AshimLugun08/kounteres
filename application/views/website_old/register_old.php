<script src="https://kit.fontawesome.com/8a85d47617.js" crossorigin="anonymous" integrity="sha384-7cupKsyf1krt0hPaFhz7o347RIzmECgbuiiOTe+NbIi9eA5z8RSNuYFdTDgRTZHH"></script>
<form action="<?php echo base_url('website/saveregister'); ?>" id="registrationform" method="post" enctype="multipart/form-data">
  <div class="container registerform"  align="center">
    <div class="row">
    <div class="col-md-12">
	 <div class="col-md-3"></div>
	  <div class="col-md-12"  align="left">
	  <br>
        <h3 class="text-center">Register On Add Daesyn Cart</h3>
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
        
          <!-- <input type="checkbox" id='member_check' /> <label for='member_check'>Are You Member ?</label><br/> -->
        <div id='member_pos'>

        <label for="email" class="mb-0"><b>Member Id</b><span class='required' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter Member Username" minlength="8"  name="member" id="member">
        <input type="hidden" class="form-control"  name="member_id" id="member_id">
        <div id="member_resp"></div>
        </div>
        <div class="row">
          <div class="col-md-6">
        <label for="name" style="text-align:center;" class="mb-0"><b>Name</b><span class='required' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter Full Name" pattern="[a-zA-Z\s]+" title="Only Alphabets !!" name="name" id="name" required>
        </div>
        <div class="col-md-6">
        <label for="email" class="mb-0"><b>Email</b></label>
        <input type="email" class="form-control" placeholder="Enter Email" name="email" id="email" >
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Mobile No</b><span class='required' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter Mobile no" name="mobileno" id="mobile"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Mobile No</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter Mobile no" name="mobileno" id="mobile"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Address</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter Address" name="address" id="address"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>City</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter The City" name="city" id="city"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>State</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter The State" name="state" id="state"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Bank Name</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter the Bank Name" name="bankname" id="bankname"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Account No</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter the Account no" name="accountno" id="accountno"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>IFSC</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter The IFSC" name="ifsc" id="ifsc"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Saving Type</b><span class='' style="color:red">*</span></label>
        <input type="text" class="form-control" placeholder="Enter The Saving Type" name="saving_type" id="saving_type"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw-repeat" class="mb-0"><b> Password</b><span class='' style="color:red">*</span></label>
        <div class="input-group">          
          <input type="password" class="form-control" placeholder="Password" name="password" id="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  style="width: 90%;">
          <!-- <div class="input-group-append" style="width:10%;">
            <span class="input-group-text fas-icon" style="width: 100%;background-color: #f1f1f1;"><i class="fas fa-eye"></i></span>
          </div> -->
        </div>
        </div>
        <div class="col-md-6">
        <div class="input-group"> 
        <input type="password" class="form-control" placeholder="Confirm Password" name="con_password" id="con_password"  style="width: 90%;">
        
        </div>
        </div>
         <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Upload Camera</b><span class='' style="color:red">*</span></label>
        <input type="file" class="form-control" placeholder="Enter The Saving Type" name="upload_camera" id="upload_camera"  >
       
        </div>
         <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Upload Jpg</b><span class='' style="color:red">*</span></label>
        <input type="file" class="form-control" placeholder="Enter The Saving Type" name="upload_jpg" id="upload_jpg"  >
       
        </div>
         <div class="col-md-6">
        <label for="psw" class="mb-0"><b>Upload Pdf</b><span class='' style="color:red">*</span></label>
        <input type="file" class="form-control" placeholder="Enter The Saving Type" name="upload_pdf" id="upload_pdf"  >
       
        </div>

        <div class="col-md-12">
        <!--<hr>
        <input type="checkbox" id="myCheck"  onclick="myFunction()">  &nbsp; If you have Referral code
        <input type="text" id="text" style="display:none" Placeholder="Enter Referral Code">-->
        <button type="submit" class="registerbtn" id='regbtn' name="registerbtn">Register</button>
        </div>
        </div>
	  </div>
	  </div>
      <div class="col-md-3"></div>
    </div>
 </div>
<div class="container signin">
  <div class="col-md-12">
    <p>Already have an account?<a href="<?php echo  base_url('userlogin/');?>">Login</a>.</p>
  </div>
</div>
</form>
<?php include('bottom_section.php');?>
<script>
function myFunction() {
  var checkBox = document.getElementById("myCheck");
  var text = document.getElementById("text");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
</script>
<script>
  $('document').ready(function(){
  $('body').on('keyup','#member',function(){
    if($(this).val().length=='9'){
      var member=$(this).val();
    $.ajax({
      url:"<?php echo API_URL."getid" ?>",
      method:"POST",
      data:{memberid:member},
      dataType:"json",
      success: function(data) {
        // console.log(data);
        if(data.status==true){
        $('#member_id').val(data.data.id);
        $('#name').val(data.data.name);
        $('#mobile').val(data.data.mobile);
        $('#email').val(data.data.email);
        $('#member_resp').html("<b class='text-success'>"+data.data.name+"&nbsp;&nbsp;<i class='fa fa-check-circle'></i></b>");  
        }else{
          $('#member').val('');
          $('#member_id').val('');
          $('#member_resp').html("<b class='text-danger'>"+data.message+"&nbsp;&nbsp;<i class='fa fa-times'></i></b>");
        }
      } 
    });
    }else if($(this).val().length > '9'){
      $('#member_id').val('');
      $('#member').val('');
      $('#member_resp').html("<b class='text-danger'>Please Enter Correct Member ID</b>");


    }

  });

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
});

</script>
<script>
  $('#valid_remark').hide();
  $('#member_pos').hide();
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
     //$('#regbtn').prop('type','button');
     return false;    
    }else{
      //$('#regbtn').prop('type','submit');
    }
    
    if($.isNumeric(number) === false){
      $('#valid_remark').show();
      $('#valid_remark').addClass('bg-danger p-2');
      $('#valid_remark').text('Mobile No is Of Numbers Only !!');   
      $('#valid_remark').css({"color":"white","border-radius":"5px"});
      setTimeout(function() {
        $('#valid_remark').fadeOut();
      },3000); 
      //$('#regbtn').prop('type','button');
      return false;
    }else{
       //$('#regbtn').prop('type','submit');
    }
  }
  function mobile_text(that,e){
    var number = $(that).val();
    if((e.which >= 48 && e.which <=57) || (e.which >= 96 && e.which <= 105)){
      // good to go
      if(number.length > 9){  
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
  
  $('body').on('click','#member_check',function(){
      if($(this).prop("checked") == true){
          $('#member_pos').show();
          $('#member').attr('',true);
      }
      else if($(this).prop("checked") == false){
         $('#member_pos').hide();
         $('#member_code').val('');
         $('#member').removeAttr('',true);
      }
  });
</script>
</body>
</html>