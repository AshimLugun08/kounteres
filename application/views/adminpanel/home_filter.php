 <?php
    // echo PRE;
    // print_r($facilities);die;
    ?>
 <style>
     @media (max-width: 2560px) {
         .submit {
             text-align: left;
         }
     }

     @media (max-width: 768px) {
         .submit {
             text-align: center;
         }
     }

     .col-lg-3 {
         margin-bottom: 15px;
     }

     th {
         text-align: center;
     }

     td {
         text-align: center;
     }
 </style>
 <section class="content">
     <div class="container-fluid">
         <div class="row">
             <div class="col-md-12">
                 <div class="card">
                     <div class="card-header" style="background-color: #cb5c5c;">
                         <h3 class="card-title" style="color:white;">Add Filter</h3>
                     </div>
                     <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                         <form action="<?php echo base_url('adminpanel/manage/save_banner') ?>" method="POST" enctype="multipart/form-data">
                             <div class="row">
                                 <div class="col-lg-3">
                                     <label>Cards by Category<span style="color: red;"> *</span></label>
                                     <input type="text" name="category" class="form-control" accept="image/*" required>
                                 </div>
                                 <div class="col-lg-3">
                                     <label>Cards by Religion<span style="color: red;"> *</span></label>
                                     <input type="text" name="religion" class="form-control" accept="image/*" required>
                                 </div>
                                 <div class="col-lg-3">
                                     <label>Cards by Range<span style="color: red;"> *</span></label>
                                     <input type="text" name="range" class="form-control" accept="image/*" required>
                                 </div>
                                 <div class="col-lg-3 submit" style="margin-top: 30px;">
                                     <button type="submit" class="btn" style="background-color:#3498db;  color:white;">Submit</button>
                                 </div>
                             </div>
                         </form>
                     </div>
                 </div>
             </div>
         </div>


     </div>
 </section>
 </div>

 <?php unset($this->session->userdata['err_msg']); ?>