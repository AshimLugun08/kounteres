<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- <div class="card-header">
                    	<h3 class="card-title"><?php echo $title; ?></h3>
                    </div> -->
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table data-table">
                                    <thead>
                                        <tr>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">#</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white; white-space:nowrap">Name</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Mobile</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Email</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Password</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Address</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Aadhaar</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">D.O.J</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Designation</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Salary</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Bank name</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Account No</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">IFSC Code</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Status</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Picture</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Front Aadhaar Image</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Back Aadhaar Image</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Driving License image</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Vechicle Registration Card</th>
                                            <th style="background: #3f8ab9; color: white; white-space:nowrap">Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($details)) {
                                            $i = 0;
                                            foreach ($details as $list) {
                                                $i++; ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $list['name']; ?></td>
                                                    <td><?php echo $list['mobile']; ?></td>
                                                    <td><?php echo $list['email']; ?></td>
                                                    <td><?php echo $list['password']; ?></td>
                                                    <td><?php echo $list['address'] . "-" . $list['town'] . "-" . $list['district'] ?></td>
                                                    <td><?php echo $list['aadhar'] ?></td>
                                                    <td><?php echo $list['doj'] ?></td>
                                                    <td><?php echo $list['desg'] ?></td>
                                                    <td><?php echo $list['salary'] ?></td>
                                                    <td><?php echo $list['bankname'] ?></td>
                                                    <td><?php echo $list['bank_ac'] ?></td>
                                                    <td><?php echo $list['IFSC'] ?></td>
                                                    <td>
                                                        <?php if($list['block']==0){ ?>
                                                            <a href="<?php echo base_url("admin/staff/block_shop/$list[id]"); ?>" class="btn btn-sm btn-danger">Deactive</a>
                                                        <?php }else{ ?>
                                                            <a href="<?php echo base_url("admin/staff/approve_shop/$list[id]"); ?>" class="btn btn-sm btn-success">Active</a>
                                                        <?php } ?>
                                                    </td>
                                                    <td width='10%'><img src="<?php echo file_url($list['picture']); ?>" width='100%' alt='staff_image' /></td>
                                                    <td width='10%'><img src="<?php echo file_url($list['upload_aadhaar_front']); ?>" width='100%' alt='staff_image' /></td>
                                                    <td width='10%'><img src="<?php echo file_url($list['upload_aadhaar_back']); ?>" width='100%' alt='staff_image' /></td>
                                                    <td width='10%'><img src="<?php echo file_url($list['upload_licence']); ?>" width='100%' alt='staff_image' /></td>
                                                     <td width='10%'><img src="<?php echo file_url($list['upload_vechicle_card']); ?>" width='100%' alt='staff_image' /></td>
                                                    <td>
                                                    <a href="<?php echo base_url('admin/staff/edit_staff/') . $list['id']; ?>"><span class="btn btn-sm btn-info fa fa-edit"></span></a>
                                                     <a href='<?php echo base_url("admin/staff/deletestaff/$list[id]"); ?>' class='btn btn-danger btn-sm hoverable my_delete' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete">
                                                            <i class='fas fa-trash'></i>
                                                        </a>

                                                   <!--  <a href="<?php echo base_url('admin/staff/pay_staff/') . $list['id']; ?>"><span class="btn btn-sm btn-warning fa fa-rupee"></span></a> -->
                                                    </td>
                                                    <!-- <button type="button" class="btn btn-info btn-sm fa fa-trash del" value="<?php echo $list['id']; ?>"></button></td> -->

                                                </tr>
                                        <?php }
                                        } ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
 <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
<script>
    $(document).ready(function(e) {

        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
        });
        $('body').one('click','.delete',function(){
            var id = $(this).data('value');
            // alert(id);
            var prompt = confirm("Are you Sure you want to delete?");
            if(prompt){
                $.ajax({
                    url:"<?php echo base_url('adminpanel/staff/delete_staffstatus'); ?>",
                    method:"POST",
                    data:{id:id},
                    success:function(data){
                        console.log(data);
                        alert(data);
                        if(data == 1){
                             swal("Deleted !", "You clicked the button!", "success");
                        }
                        else{
                            swal("Oops!", "Something Error!", "error");
                        }
                    }
                });
            }
        });
        var table = $('.data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }],
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            "language": {
                "info": "_START_-_END_ of _TOTAL_ entries",
                searchPlaceholder: "Search"
            },
        });
    });
</script>