<section class="about">
      <div class="container">
        <div class="row">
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
            <div class="col-md-12">
            <div class="about_detail">
                <h1>Contact Us</h1><hr>
                   <div class="row">
                        <div class="col-md-5">
                          <h4>Address</h4><hr>
                          <!-- <p></p>
                          <p></p><hr>
                          <p>Mail Us<br><b>For inquiry </b><br>
                          <p>Helpline No. :-<a href="tel:123456789">123456789</a></p><hr>  -->
                        </div>
                        <div class="col-md-7">
                          <h4>Any Query</h4><hr>
                          <form action="#" method="post">
                            <div class="row">
                              <div class="col-md-6">
                                <label>Enter Name <span style="color:red;">*</span></label>
                                <input type="text" name="name" placeholder="Enter Name : " class="form-control my-2 py-2" required="">
                              </div>
                              <div class="col-md-6">
                                <label>Enter Email <span style="color:red;">*</span></label>
                                <input type="email" name="email" placeholder="Enter Email : " class="form-control my-2 py-2" required="">
                              </div>
                              <div class="col-md-6">
                                <label>Enter Mobile <span style="color:red;">*</span></label>
                                <input type="text" name="mob" placeholder="Enter Mobile No. : " class="form-control my-2 py-2" required="" maxlength="10" minlength="10">
                              </div>
                              <div class="col-md-6">
                                <label>Enter Subject <span style="color:red;">*</span></label>
                                <input type="text" name="subject" placeholder="Enter Subject : " class="form-control my-2 py-2" required="">
                              </div>
                              <div class="col-md-12">
                                <label>Enter Message <span style="color:red;">*</span></label>
                                <textarea rows="3" placeholder="Enter Message : " required class="form-control my-2 py-2" name="msg"></textarea>
                              </div>
                              <div class="col-md-6">
                                <button type="submit" class="btn btn-success large-btn my-2"  name="enquiry">Submit</button>
                                <button type="reset" class="btn btn-secondary large-btn my-2">Reset</button>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="clearfix"></div>
                      </div>
                   </div>
                </div>
            </div>           
        </div>
      </div>
    </section>
    <?php include 'bottom_section.php';?></div>
 </body>
</html>