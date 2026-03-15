<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- /.card-header -->
                   
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-4">
                                <a href='<?php echo base_url('admin/shop/addshop'); ?>'>
                                    <button class="btn btn-primary"><i class='fas fa-plus'></i> Add Shop</button>
                                </a>
                                <a href='<?php echo base_url("admin/shop/editshop/"); ?>' class='btn btn-success btn-sm hoverable'>
                                    <i class='fas fa-plus'></i> My Shop

                                </a>
                            </div>
                            <div class="col-md-8"></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table data-table">
                                    <thead>
                                        <tr>
                                            <th style="background: #3f8ab9; color: white;">#</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Shop Name</th>
                                            <th style="background: #3f8ab9; color: white;">Pincode</th>
                                            <th style="background: #3f8ab9; color: white;">Address</th>
                                            <th style="background: #3f8ab9; color: white;">Login Username</th>
                                            <th style="background: #3f8ab9; color: white;">Password</th>
                                            <th style="background: #3f8ab9; color: white;">District</th>
                                            <th style="background: #3f8ab9; color: white;">State</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Img</th>
                                            <th style="background: #3f8ab9; color: white;">Status</th>
                                            <th style="background: #3f8ab9; color: white;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($shoplist)) {
                                            $i = 0;
                                            foreach ($shoplist as $list) {
                                                $i++;
                                                $state = $this->db->get_where("area", array('id' => $list['state_id']))->row_array();
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo ucfirst($list['name']); ?></td>
                                                    <td><?php echo $list['pincode']; ?></td>
                                                    <td><?php echo $list['shop_address']; ?></td>
                                                    <td><?php echo $list['username'];
                                                    if(empty($list['username'])){
                                                        $rowd=$this->db->get_where('users',array('refer_table'=>'shopdetail','row_id'=>$list['id']))->row_array();
                                                          echo $rowd['username'];
                                                    } ?>
                                                </td>
                                                    <!-- <td> -->
                                                          <td><a class="text-danger showpass">View Password (on click)</a></span>
                                    <span class="vp"><?php echo $list['password']; ?></span>
                                </td>
                                                        <!-- <php echo $list['password']; ?></td> -->
                                                    <td><?php echo $list['district_name']; ?></td>
                                                    <td>
                                                        <?php echo $state['name']; ?>
                                                    </td>
                                                    <td><?php if(!empty($list['img'])){ ?><img src="<?php echo file_url($list['img']);?>" alt='product_img' width='50px' height='50px'/><?php } ?></td>
                                                    <td>
                                                        <?php if($list['block']==0){ ?>
                                                            <a href="<?php echo base_url("admin/shop/block_shop/$list[id]"); ?>" class="btn btn-sm btn-success">Active</a>
                                                        <?php }else{ ?>
                                                            <a href="<?php echo base_url("admin/shop/approve_shop/$list[id]"); ?>" class="btn btn-sm btn-danger">Deactive</a>
                                                        <?php } ?>
                                                    </td>
                                                        <td width='10%'>
                                                        <?php if($role=='1'){ ?>
                                                        <!-- <a href='<php echo base_url("admin/shop/editshop/$list[id]"); ?>' class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                            <i class='fas fa-edit'></i>
                                                        </a> -->
                                                        <?php } ?>
                                                        <a href='<?php echo base_url("admin/shop/viewshop/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="View Detail">
                                                            <i class='fas fa-eye'></i>
                                                        </a>
                                                        <a href='<?php echo base_url("admin/shop/deleteshop/$list[id]"); ?>' class='btn btn-danger btn-sm hoverable my_delete' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete">
                                                            <i class='fas fa-trash'></i>
                                                        </a>
                                                        <button class="btn btn-success btn-xs passingID" data-toggle="modal" data-target="#exampleModal" data-id=<?php echo $list['id'] ?> data-image1="<?php echo $list['img'] ?>" data-urllink="<?php if(!empty($pside)){ echo $pside['url_link']; } ?>"><i class="fa fa-edit">logo</i></button>

                                                    </td>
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
 <!-- MODAL PART START -->
 <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalTitle">Update Shop Image</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button> 
            </div>
            <?php echo form_open_multipart('adminpanel/website/updateshopimage'); ?>
            <div class="modal-body">
            <img id="imgkk" class="img-fluid"  alt="Responsive image" style="width:500px;height:250px;">
            <div class="form-group row">
                                    <div class="col-sm-12">
                                        <lable>Select image  (210px X 210px)</lable>
                                        <input type="hidden" name="id"  class="form-control" id="idk" placeholder="name@example.com">
                                        <input type="file" name="img" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                                        
                                    </div>
                                    <!-- <div class="col-sm-12">
                                        <lable>url link</lable>
                                    
                                        
                                        <input type="text" name="url_link" class="form-control" id="url_link" placeholder="paste url link ">
                                    </div> -->
                                </div>
     

       
               

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <input type="submit" class="btn btn-primary" value="Update">
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<!-- MODAL PART ENDS-------------------->
<script>
    $(document).ready(function(e) {

        $('body').on('click', '.passingID', function() {
            var ids = $(this).attr('data-id');
            var imgSrcA = $(this).attr('data-image1');
            var imgSrc='<?= base_url(); ?>';
         var imgSrcB=imgSrc+imgSrcA;
            $("#idk").val(ids);
            $("#imgkk").attr('src',imgSrcB);
        });

        $('.hider').hide();
        $('.shower').show();
        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
        });
        $('.vp').hide();
        $('body').on('click','.showpass',function(e) {
$(this).closest('td').find('.vp').show();
});
        $('.my_checker').change(function() {
            var pid = $(this).val();
            var status = $(this).is(':checked');
            var that = $(this);
            console.log(status);

            if (status == true) {
                var prompt = confirm('Please Confirm Do You Really Want to Plublish Product');
            } else if (status == false) {
                var prompt = confirm('Please Confirm Do You Really Want to Unpublish Product');
            }
            if (prompt) {
                $.ajax({
                    url: "<?php echo base_url('admin/product/publishproduct'); ?>",
                    method: "POST",
                    data: {
                        id: pid,
                        status: status
                    },
                    success: function(data) {
                        //location.reload();
                        if (status == true) {
                            // hide delete
                            that.closest('tr').find('.my_delete').addClass('hider').hide();
                            that.closest('tr').find('.my_delete').removeClass('shower');
                        } else if (status == false) {
                            // show delete
                            that.closest('tr').find('.my_delete').addClass('shower').show();
                            that.closest('tr').find('.my_delete').removeClass('hider');
                        }
                    }
                });
            } else {
                if (status) {
                    $(this).prop('checked', false);
                } else {
                    $(this).prop('checked', true);
                }
                return false;
            }
        });

        $('.my_delete').click(function(e) {
            var table = $(this).data('table');
            var id = $(this).data('deleteid');
            //alert(dlt);
            var prompt = confirm("Are you Sure? You want to delete.");
            if (prompt) {
                $.ajax({
                    url: "<?php echo base_url('admin/masterkey/delete_status'); ?>",
                    method: "POST",
                    data: {
                        table: table,
                        id: id
                    },
                    success: function(data) {
                        if (data) {
                            location.reload();
                        }
                    }
                });
            } else {
                return false;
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