<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Dashboard<br>    
                         <!-- <span style="color:red"> Note: To change password go to Shop > Shop list >  +'My Shop' button (click)!</span> -->
                        </h3>
                   
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <section class="content">
                            <div class="container-fluid">
                                <div class="row">
                             
                                    <!-- ./col -->
                            
                                    <!-- ./col -->
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->
                                        <div class="small-box bg-warning">
                                            <div class="inner">
                                                <a href="<?php echo base_url('admin/orderstatus/orderplace');
                                                      $order1=$this->db->get_where('order',array('status'=>1,'delivery_status'=>1))->num_rows(); ?>">
                                                      <h3><?= $order1 ?>
                                                          <!-- <php echo $todayorder['id']; ?> -->
                                                      </h3> 
                                                
                                                </a>
                                                <a href="<?php echo base_url('admin/orderstatus/orderplace'); ?>">
                                                    <p style="color:black">Order Received</p>
                                                </a>
                                            </div>
                                            <a href="<?php echo base_url('admin/orderstatus/orderplace'); ?>">
                                                <div class="icon">
                                                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                </div>
                                            </a>

                                            <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                                        </div>
                                    </div>
                                    <!-- servicerequest/projectrequest -->
                                    <!-- ./col -->
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->
                                        <div class="small-box bg-danger">
                                            <div class="inner">

                                                <a href="<?php echo base_url('admin/orderstatus/orderdispatch');  
                                                            $order2=$this->db->get_where('order',array('status'=>1,'delivery_status'=>2))->num_rows(); ?>">
                                                            <h3 style="color:black"><?= $order2 ?>
                                                                <!-- <php echo $todayorder['id']; ?> -->
                                                            </h3> 
                                                </a>

                                                <a href="<?php echo base_url('admin/orderstatus/orderdispatch'); ?>">
                                                    <p style="color:black">Order Dispatch</p>
                                                </a>
                                            </div>
                                            <a href="<?php echo base_url('admin/orderstatus/orderdispatch'); ?>">
                                                <div class="icon">
                                                <i class="fa fa-archive" aria-hidden="true"></i>
                                                </div>
                                                <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->

                                        <div class="small-box bg-info">

                                            <div class="inner">
                                            <a href="<?php echo base_url('admin/orderstatus/outdelivery');  
                                                             $order2=$this->db->get_where('order',array('status'=>1,'delivery_status'=>3))->num_rows(); ?>">
                                                             <h3 style="color:black"><?= $order2 ?>
                                                                 <!-- <php echo $todayorder['id']; ?> -->
                                                             </h3>  
                                                </a>
                                                <a href="<?php echo base_url('admin/orderstatus/outdelivery'); ?>">
                                                    <p style="color:honeydew">Out For Delivery</p>
                                                </a>
                                            </div><a href="<?php echo base_url('admin/orderstatus/outdelivery'); ?>">
                                                <div class="icon">
                                                <i class="fa fa-location-arrow" aria-hidden="true"></i>
                                                </div>
                                                <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                                        </div></a>
                                        </a>
                                    </div>
                                    <!-- ./col -->
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->
                                        <div class="small-box bg-success">
                                            <div class="inner">
                                            <a href="<?php echo base_url('admin/orderstatus/orderdelivered'); 
                                           $order2=$this->db->get_where('order',array('status'=>1,'delivery_status'=>4))->num_rows(); ?>">
                                                            <h3 style="color:black"><?= $order2 ?>
                                                                <!-- <php echo $todayorder['id']; ?> -->
                                                            </h3> 
                                                </a>
                                                <a href="<?php echo base_url('admin/orderstatus/orderdelivered'); ?>">
                                                    <p style="color:honeydew">Completed Orders</p>
                                                </a>
                                            </div>
                                            <a href="<?php echo base_url('admin/orderstatus/orderdelivered'); ?>">
                                                <div class="icon">
                                                    <i class="ion ion-stats-bars"></i>
                                                </div>
                                            </a>
                                            <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                                        </div>
                                    </div>
                                </div>
                                
                            </div>


                        </section>

                    </div>

                    <!-- <div class="card-body">
                    
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).ready(function(e) {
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