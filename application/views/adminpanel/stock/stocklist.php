<div class="container-fluid">
    <style>
        .btn-group{
            margin-left: 20%;
            margin-bottom: -6%;
        }
        .dishide{
            display: none;
        }
    </style>
    <div class="card">
        <div class="card-header bg-primary"><span style="color:#FFFFFF"><?php echo $title; ?></span>
        </div>
        <div class="card-body">
            <div class='table-responsive' id="bootstrap-data-table-export_wrapper">
                <table class="display table table-bordered" style="width:100%;" id="table">
                    <thead>
                        <tr class="flora" style="border:2px solid black; border-color:#0E3EC1;">
                            <th style="background: #3f8ab9; color: white;">SL.No</th>
                            <th style="background: #3f8ab9; color: white;">Product</th>
                            <th style="background: #3f8ab9; color: white;">Attribute</th>
                            <th style="background: #3f8ab9; color: white;">Product Code</th>
                            <th style="background: #3f8ab9; color: white;">Stock Quantity</th>
                            <th style="background: #3f8ab9; color: white;">Added On</th>
                            <th style="background: #3f8ab9; color: white;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (is_array($product)) {
                            // echo PRE;print_r($product);
                        
                            $i = 0;
                            foreach ($product as $list) {
                                ++$i; 
                                $atta_value = json_decode($list['attr_value']);
                                if (is_array($atta_value)) {
                                 
                                    $name_array = getattr_name($atta_value, $this);
                                    $attrval_name_comb = implode(' X ', $name_array);
                                } else {

                                    $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                                    $attrval_name_comb = $attrvalue_data['name'];
                                } ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><!--<img src="<?php //echo file_url($list['product_image']); ?>" alt='p_image' width="100px" height="100px" /> --> (<?php echo ucfirst($list['pname']); ?>)</td>
                                    <td><?php echo $attrval_name_comb; ?></td>
                                    <td><?php echo $list['pcode']; ?></td>
                                    <td><?php echo $list['quantity']; ?></td>
                                    <td><?php echo $list['added_on']; ?></td>
                                    <td><a href="<?php echo base_url("admin/stock/stockdetail/".md5($list['stock_id'])) ?>" class="btn btn-sm btn-danger fa fa-info"></a></td>
                                </tr>
                        <?php
                         }
                        
                          } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer"></div>

    </div>
</div>
<?php
 function getattr_name($array, $e)
 {
     if (!empty($array)) {
         $name_array = array();
         foreach ($array as $arr) {
             $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
             $name_array[] = $attrvalue_data['name'];
         }
         // print_r($name_array);die;
         return $name_array;
     }
 }
?>
<script>
    $(document).ready(function() {
        //$('#table').DataTable();
        //var exportbtn=['excel','pdf','print'];
        var exportbtn = [{
                extend: 'excel',
                exportOptions: {
                    columns: [0, 2, 3, 4, 5, 6]
                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: [0, 2, 3, 4, 5, 6]
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [0, 2, 3, 4, 5, 6]
                }
            },
        ];

        $('#table').DataTable({
            //dom: 'Blfrtip',
            //buttons: exportbtn
        });
        $('#bootstrap-data-table-export_wrapper').children(':lt(2)').css({
            "float": "left",
            "margin": "0 15px"
        });
        $('#bootstrap-data-table-export_wrapper').children(':eq(2)').css({
            "float": "right"
        });

    });
</script>