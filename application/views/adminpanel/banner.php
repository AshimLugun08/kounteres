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
                         <h3 class="card-title" style="color:white;">Add New Banner</h3>
                     </div>
                     <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                         <form action="<?php echo base_url('adminpanel/manage/save_banner') ?>" method="POST" enctype="multipart/form-data">
                             <div class="row">
                                 <div class="col-lg-3">
                                     <label>Banner image<span style="color: red;"> *</span></label>
                                     <input type="file" name="image" class="form-control" accept="image/*" required>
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
     <div class="container-fluid">
         <div class="row">
             <div class="col-md-12">
                 <div class="card">
                     <div class="card-header" style="background-color: #cb5c5c;">
                         <h3 class="card-title" style="color:white;">All Banners</h3>

                     </div>
                     <hr>
                     <div class="table-responsive" style="padding: 0px 28px 0px 28px;">
                         <table class="table table-bordered table-striped">
                             <thead style="background-color: #cb5c5c; color:white;">
                                 <tr>
                                     <th>S. No.</th>
                                     <th>Image</th>
                                     <th>Action</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 <?php if (!empty($banners)) {
                                        $i = 1;
                                        foreach ($banners as $banner) { ?>
                                         <tr>
                                             <td><?php echo $i++; ?></td>
                                             <td>
                                                 <img src="<?php echo base_url($banner->image); ?>" alt="Banner Image" width="120" height="60" style="object-fit:cover;">
                                             </td>
                                             <td>
                                                 <a href="<?php echo base_url('adminpanel/manage/edit_banner/' . $banner->id); ?>" class="btn btn-sm btn-primary">
                                                     <i class="fa fa-edit"></i> Edit
                                                 </a>
                                                 <a href="<?php echo base_url('adminpanel/manage/delete_banner/' . $banner->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this banner?');">
                                                     <i class="fa fa-trash"></i> Delete
                                                 </a>
                                             </td>
                                         </tr>
                                     <?php }
                                    } else { ?>
                                     <tr>
                                         <td colspan="4" class="text-center text-muted">No banners found.</td>
                                     </tr>
                                 <?php } ?>
                             </tbody>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
 </section>
 </div>

 <?php unset($this->session->userdata['err_msg']); ?>