<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 col-md-12">
                <div class="card">
                    <div class="card-header">
                        
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-1 col-form-label">Start Date<span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-2">
                                <input type="date" name="start_date" id="start_date" class="form-control" required>
                            </div>
                            <label class="col-sm-12 col-md-1 col-form-label">End Date<span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-2">
                                <input type="date" name="end_date" id="end_date" class="form-control" required>
                            </div>
                            <label class="col-sm-12 col-md-1 col-form-label">Shop Name<span class='text-danger'></span></label>
                            <?php if($check==1){ ?>
                            <div class="col-sm-12 col-md-2">
                                <select class="form-control" id="shopID">
                                    <option  value="">Select shop</option>
                                    <?php foreach($allshops as $vl){ ?>
                                        <option value="<?php echo $vl['shoplog_id'] ?>"><?php  echo $vl['name']."".$vl['shoplog_id'] ?> </option>
                                    <?php  } ?>
                                   
                                </select>
                            </div>
                            <?php } ?>
                            
                            <div class="col-sm-12 col-md-3">
                                <input type="button" name="search_ledger" id="search_ledger" value="Search" class="btn btn-info" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card" >
                <h5 style="color:grren">Note:<br>1. if product detail button not showing then click + button near serial no 1, 2, 3,...<br>
              <span style="color:green"> 2.Search  "Payment Done" on search and click button of to export excel,pdf..etc<br>
               3.On search option you can search customer name,mobile or any thing in table. </span></h5>
                       <div class="card-body box-body" id="ledgerlist">
                    <!-- <div class="card-header pull-right bg-primary">
                        <a href='<?php echo base_url('admin/sales/get_order_details'); ?>'><span class='btn btn-danger'>BACK</span></a>
                    </div> -->
                    <?php if(empty($data)){
                        $data = array();
                    } ?>
               <?php $this->load->view('adminpanel/sales/order/vieallnew.php', $data); ?>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
<script>
    $(document).ready(function(e) {
        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
        });
        $('#search_ledger').click(function() {
            var from = $('#start_date').val();
            var to = $('#end_date').val();
            var shopID = $('#shopID').val();
            // alert(shopID);
            if(from == '' || to == ''){
                alert('Select Mandatory Field');
            }else{
                $.ajax({
                    url: "<?php echo base_url('admin/sales/filter_order_list'); ?>",
                    method: "POST",
                    data: {
                        from: from,
                        to: to,
                        shopID:shopID
                    },
                    success: function(data) {
                        console.log(data);
                        $('.box-body').html(data);
                        $('#ledgerlist').val(data);
                        createDatatable();
                    }
                });
            } 
        });
        function createDatatable(){
            var table=$('.data-table').DataTable({
                scrollCollapse: true,
                autoWidth: false,
                responsive: true,
                dom: 'Bfrtip',
                     buttons: [
                           'excel','pdf','print' ],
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
        }
        var table=$('.data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            dom: 'Bfrtip',
                 buttons: [
                       'excel','pdf','print' ],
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