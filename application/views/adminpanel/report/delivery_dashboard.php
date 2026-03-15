<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">                    
                    <div class="card-body">
                    <div class="row">
                    <div class="col-md-12"> 
                        <div class="row">   
                        <div class="col-md-4 col-12"></div>                     
                        <div class="col-md-4 card bg-success p-2 m-2" style="height: 149px;  box-shadow: 10px 10px 5px lightblue;">
                        <a href='<?php echo base_url('admin/delivery_panel/delivery_list');?>'>
                          <!-- <i class='fas fa-plus'></i> -->
                            <span>
                            <div class='row'>
                                
                                <div class="col-md-12"  style='text-align:center'><h3>
                                    Total Delivery Pending</h3></div>
                                    <div class="col-md-12" style='text-align:center; '><h2 style="font-weight: 900px"><?php echo $total_delivery; ?></h2></div>
                              
                            </div>    
                            </span>
                        </a>
                        </div>  
                        
                        <div class="col-md-4">
                        <!-- <a href='<?php echo base_url('admin/shop/directorderlist');?>'>
                            <span>
                            <div class='row'>
                                <div class="col-md-4"  style='text-align:left'><h3><i class='fas fa-list'></i></h3></div>
                                <div class="col-md-8"  style='text-align:right'><h3>Direct Order List</h3></div>
                                
                            </div>    
                            </span>
                        </a> -->
                        </div>

                        </div>                        
                    </div>  
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>    
<script>
	
	$(document).ready(function(e) {        
		var table=$('.data-table').DataTable({
			scrollCollapse: true,
			autoWidth: false,
			responsive: true,
			columnDefs: [{
				targets: "no-sort",
				orderable: false,
			}],
			"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
			"language": {
				"info": "_START_-_END_ of _TOTAL_ entries",
				searchPlaceholder: "Search"
			},
		});		

        

        
    });
</script>