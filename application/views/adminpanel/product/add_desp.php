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
                    <div class="col-md-12">
                        <?php echo form_open_multipart('admin/product/save_productdetail','id="myform"'); ?>
                        <h4><?php echo $productdata['product_name'];?></h4><hr/>
                        <table class="table table-bordered">
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Subcategory</th>
                                <th>LowCategory</th>
                                <th>Brand</th>
                                <th>GST</th>
                            </tr>
                            <tr>
                                <td>
                                <?php echo form_input(array('name'=>'product_name','class'=>'form-control','id'=>'product_name','value'=>$productdata['product_name'],'placeholder'=>'Enter Product Name'));?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>'cat_id','id'=>"maincat_id",'class'=>'maincat_id form-control'),$maincatoption,$productdata['cat_id']);?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"subcat_id",'id'=>"subcat_id",'class'=>'form-control'),$subcatoption,$productdata['subcat_id']);?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"lowcat_id",'id'=>"lowcat_id",'class'=>'form-control'),$lowcatoption,$productdata['lowcat_id']);?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"brand_id",'id'=>"brand_id",'class'=>'form-control'),$brandoption,$productdata['brand_id']);?>
                                </td>
                                <td><?php echo form_dropdown(array('name' =>'gst_rate', 'id' =>'gst_rate', 'class' => 'form-control'), $gstrateoption,$productdata['gst_rate']); ?></td>
                            </tr> 
                            <tr>
                                <th colspan="6">
                                    Product Images
                                </th>                                                            
                            </tr>
                            <tr>
                                <th colspan="6">
                                    <div class="row mb-3">
                                    <?php $path=json_decode($productdata['path']); 
                                    if(!empty($path)){
                                        foreach($path as $p){ ?>
                                        <div class="col-md-2">
                                            <img src="<?= file_url($p); ?>" alt="Product Image" class="img-fluid" style="width:100px; height:100px;">
                                            <button type="button" class="btn btn-sm btn-danger p-0 m-0 remove_img" data-img="<?= $p; ?>" data-id="<?= $productdata['id']; ?>">X Remove</button>
                                        </div>
                                       <?php }
                                    }
                                    ?>
                                    </div><hr>
                                    <label>Choose Multiple File</label>
                                    <?php echo form_hidden('prev_img',$productdata['path']);?>
                                    <input type="file" name="variant_image[]" accept=".jpg,.jpeg,.png" class="form-control-file" multiple>
                                   
                                </th>                                                            
                            </tr>
                            <tr>
                                <th colspan="6">
                                    Product Description
                                </th>                                                            
                            </tr>
                            <tr>
                               <td colspan="6">                                    
                                    <?php echo form_hidden('pid',$productdata['id']);?>
                                    <?php echo form_textarea(array('name' => 'desp', 'id'=>'product_desp', 'class' => 'form-control' ,'value'=>$productdata['desp'])); ?>
                                </td>                          
                            </tr>
                        </table>
                       
                                   
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                <button class='btn btn-danger form-control'>Update Description</button>
                            </div>
                            <div class="col-md-2"></div>
                        </div>
                        </form>
                    </div>  
                    </div>
                </div>
            </div>
        </div>
        </div>
        {elapsed_time}
    </section> 
    
    <script>
     let editor;
    ClassicEditor
        .create(document.querySelector('#product_desp'), {
        })
        .then(newEditor => {
            editor = newEditor;
            //console.log(editor.config._config.toolbar); 
        }, editor => {
            console.log(editor);
        })
        .catch(error => {
            console.error(error);
        });

    $(document).ready(function(e) {  

        $('body').on('click','.remove_img',function(){
            var img=$(this).data('img');
            var id=$(this).data('id');
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_removeimage');?>",
                method: "POST",
                data: {id:id,img:img},
                success :function(data){
                    console.log(data);
                    if(data=='1'){
                        alert('Image Removed Successfully !!');
                    }else{
                        alert('Image Not Removed !!');
                    }
                    location.reload();                  
                }
            })
        });
        $('body').on('change','#maincat_id',function(){
            var catid = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getsubcategory');?>",
                method: "POST",
                async:false,
                data: { catid : catid },
                dataType: "json",
                success :function(data){
                    //console.log(data);
                    $('#subcat_id').html(data.subcat);                   
                }
            })
        });       	

        $('body').on('change','#subcat_id',function(){
            var catid = $('#maincat_id').val();
            var subcat = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getlowcategory');?>",
                method: "POST",
                async:false,
                data: { subcat:subcat,catid:catid },
                dataType: "json",
                success :function(data){    
                                 
                    $('#lowcat_id').html(data.lowcat);                   
                }
            })
        });
        
        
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
