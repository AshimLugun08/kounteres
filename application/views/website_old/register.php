<script src="https://kit.fontawesome.com/8a85d47617.js" crossorigin="anonymous" integrity="sha384-7cupKsyf1krt0hPaFhz7o347RIzmECgbuiiOTe+NbIi9eA5z8RSNuYFdTDgRTZHH"></script>
<div class="container">
	
		<form action="<?php echo base_url('website/saveregister'); ?>" id="registrationform" method="post" enctype="multipart/form-data">
			<div class="row" style="
    margin-top: 100px;
">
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
        <label for="psw" class="mb-0"><b>Address</b><span class='required' style="color:red"></span></label>
        <input type="text" class="form-control" placeholder="Enter Address" name="address" id="address"  >
       
        </div>
        <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>City</b><span class='required' style="color:red"></span></label>
        <input type="text" class="form-control" placeholder="Enter The City" name="city" id="city"  >
       
        </div>
        <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>State</b><span class='required' style="color:red"></span></label>
        <input type="text" class="form-control" placeholder="Enter The State" name="state" id="state"  >
       
        </div>
        <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>Bank Name</b><span class='required' style="color:red"></span></label>
        <input type="text" class="form-control" placeholder="Enter the Bank Name" name="bankname" id="bankname"  >
       
        </div>
        <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>Account No</b><span class='required' style="color:red"></span></label>
        <input type="text" class="form-control" placeholder="Enter the Account no" name="accountno" id="accountno"  >
       
        </div>
        <div class="col-md-6 " style="display:none">
        <label for="psw" class="mb-0"><b>IFSC</b><span class='required' style="color:red"></span></label>
        <input type="text" class="form-control" placeholder="Enter The IFSC" name="ifsc" id="ifsc"  >
       
        </div>
        <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>Saving Type</b><span class='required' style="color:red"></span></label>
        <input type="text" class="form-control" placeholder="Enter The Saving Type" name="saving_type" id="saving_type"  >
       
        </div>
        <div class="col-md-6">
        <label for="psw-repeat" class="mb-0"><b> Password</b><span class='required' style="color:red">*</span></label>
        <div class="input-group">          
          <input type="password" class="form-control" placeholder="Password" name="password" id="password"  title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  style="width: 90%;">
          <!-- pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" -->
          <!-- <div class="input-group-append" style="width:10%;">
            <span class="input-group-text fas-icon" style="width: 100%;background-color: #f1f1f1;"><i class="fas fa-eye"></i></span>
          </div> -->
        </div>
        </div>
        <div class="col-md-6">
        <label for="psw-repeat" class="mb-0"><b>Confirm Password</b><span class='required' style="color:red">*</span></label>
        <div class="input-group"> 
        <input type="password" class="form-control" placeholder="Confirm Password" name="con_password" id="con_password"  style="width: 90%;">
        <!-- <div class="input-group-append" style="width:10%;">
            <span class="input-group-text fas-icon" style="width: 100%;background-color: #f1f1f1;"><i class="fas fa-eye"></i></span>
          </div> -->
        </div>
        </div>
         <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>Upload Camera</b><span class='required' style="color:red">*</span></label>
        <input type="file" class="form-control" placeholder="Enter The Saving Type" name="upload_camera" id="upload_camera"  >
       
        </div>
         <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>Upload Jpg</b><span class='required' style="color:red">*</span></label>
        <input type="file" class="form-control" placeholder="Enter The Saving Type" name="upload_jpg" id="upload_jpg"  >
       
        </div>
         <div class="col-md-6" style="display:none">
        <label for="psw" class="mb-0"><b>Upload Pdf</b><span class='required' style="color:red">*</span></label>
        <input type="file" class="form-control" placeholder="Enter The Saving Type" name="upload_pdf" id="upload_pdf"  >
       
        </div>
          <div class="col-md-12"></div>
        <div class="col-md-12">
        <!--<hr>
        <input type="checkbox" id="myCheck"  onclick="myFunction()">  &nbsp; If you have Referral code
        <input type="text" id="text" style="display:none" Placeholder="Enter Referral Code">-->
        <br>
        <button type="submit" class="btn btn-sm btn-block " style="background:#243640; color: white;font-size: 18px;" id='regbtn' name="registerbtn">Register</button>
        </div>
        <div class="container signin">
  <div class="col-md-12">
    <p>Already have an account?<a href="<?php echo  base_url('userlogin/');?>">Login</a>.</p>
  </div>
</div>
			</div>
			
		</form>
	
</div>
<script>
   const firebaseConfig = {
  apiKey: "AIzaSyDg2Ll7f9Ih7GMoyO4J30HL_BTFYbac1sE",
  authDomain: "daesyncart-8729f.firebaseapp.com",
  projectId: "daesyncart-8729f",
  storageBucket: "daesyncart-8729f.appspot.com",
  messagingSenderId: "910998748259",
  appId: "1:910998748259:web:79480754c2ce6b9f0acc56",
  measurementId: "G-NFP457HRWJ"
};
   firebase.initializeApp(firebaseConfig);
   var dt = firebase.analytics();
   var database = firebase.database();
   var lastIndex = 0;
 </script>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script type="text/javascript">
     $(document).ready(function() {

       $('body').on('click','#regbtn',function(){
        debugger;
          var name = $("#name").val();
          var email = $("#email").val();
          var mobile = $("#mobile").val();
          var address = $("#address").val();
          var city = $("#city").val();
          var state = $("#state").val();
          var bankname = $("#bankname").val();
          var accountno = $("#accountno").val();
          var ifsc = $("#ifsc").val();
          var saving_type = $("#saving_type").val();
          var password = $("#password").val();
          var con_password = $("#con_password").val();
          var upload_camera = document.getElementById("upload_camera").value;
          var upload_jpg = document.getElementById("upload_jpg").value;
          var upload_pdf = document.getElementById("upload_pdf").value;

          var database = firebase.database();
          const messaging = firebase.messaging();
          var mtoken = '';
           navigator.serviceWorker.register('/serviceworker.js').then(onRegistration);

           function onRegistration(registration) {
             if (registration.waiting) {
               console.log('waiting', registration.waiting);
               registration.waiting.addEventListener('statechange', onStateChange('waiting'));
             }

             if (registration.installing) {
               console.log('installing', registration.installing);
               registration.installing.addEventListener('statechange', onStateChange('installing'));
             }

             if (registration.active) {
               console.log('active', registration.active);
               registration.active.addEventListener('statechange', onStateChange('active'));
             }
           }

           function onStateChange(from) {
             return function(e) {
               console.log('statechange initial state ', from, 'changed to', e.target.state);
             }
           }
           if ('serviceWorker' in navigator) {
             navigator.serviceWorker.register('../../firebase-messaging-sw.js')
               .then(function(registration) {
                 console.log('Registration successful, scope is:', registration.scope);
                 Notification.requestPermission().then((permission) => {
                   if (permission === 'granted') {
                     console.log('Notification permission granted.');

                     messaging.getToken().then((currentToken) => {
                       var mtoken = currentToken;
                        $.ajax({
                                 url: "<?php echo base_url('website/saveregister'); ?>",
                                 method: "POST",
                                 data: {
                                   name:name,
                                   email: email,
                                   mobile: mobile,
                                   address:address,
                                   city:city,
                                   state:state,
                                   bankname:bankname,
                                   accountno:accountno,
                                   password: password,
                                   ifsc:ifsc,
                                   saving_type:saving_type,
                                   upload_camera:upload_camera,
                                   upload_jpg:upload_jpg,
                                   upload_pdf:upload_pdf,
                                   token: mtoken
                                 },
                                 success: function(data) {
                                   if (data != 0) {

                                     window.location.href = '<?= base_url('userlogin') ?>' + data;

                                   } else {
                                     swal('Somthing Wents Wrong..!');
                                   }
                                 }
                               });


                     }).catch((err) => {

                     });
                   } else {
                     console.log('Unable to get permission to notify.');
                   }
                 });

               }).catch(function(err) {
                 console.log('Service worker registration failed, error:', err);
               });
             }
           });
   })
   <?php include 'bottom_section.php'; ?>
</script>