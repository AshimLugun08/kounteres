<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
            <?php echo form_open_multipart('admin/blog/save_blog', 'id="myform"'); ?>
                <div class="card">
                    
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">    
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Title<span class="text-danger">*</span> </label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_input(array('name' => 'title', 'class' => 'form-control', 'id' => 'title', 'placeholder' => 'Enter Title', 'required' => 'true')); ?>
                                    </div>
                                    <label class="col-sm-12 col-md-2 col-form-label">Multiple Image<span class="text-danger">*</span></label>
                                    <div class="col-sm-12 col-md-4">
                                        <?php echo form_upload(array('name' => 'variant_image[]', 'class' => 'form-control', 'accept' => '.jpg,.png,.jpeg','multiple' => 'true', 'required' => 'true')); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-2 col-form-label">Product Description<span class="text-danger">*</span> </label>
                                    <div class="col-md-12">
                                        <?php echo form_textarea(array('name' => 'desc', 'id' => 'product_desp', 'class' => 'form-control')); ?>
                                    </div>
                                </div>
                               
                               
                               
                                <div class="form-group row">
                                    <div class="col-md-3"></div>
                                    <div class="col-sm-2 col-md-6">
                                        <?php
                                       
                                        echo form_submit('addproducts', 'Add Blog', array('class' => 'btn btn-success btn-sm form-control', 'id' => 'submit-btn'));
                                        ?>
                                        <button type="button" class="btn btn-danger btn-sm cancel-edit hidden">Cancel</button>
                                    </div>
                                    <div class="col-md-3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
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
     
        $('body').on('change', '.attr_offerprice', function() {
            var offer_price = Number($(this).closest('tr').find('.attr_offerprice').val());
            var pro_price = Number($(this).closest('tr').find('.attr_price').val());
            var disc_price = pro_price - offer_price;
            // alert(offer_price+'---'+pro_price);
            if (pro_price == 0) {
                alert('First Enter Product Price');
                $(this).closest('tr').find('.attr_offerprice').val('');

            }else if(offer_price > pro_price) {
                alert('Offer Price Not Greater then Price');
                $(this).closest('tr').find('.attr_offerprice').val('');
            }else{
                disc = (disc_price / pro_price) * 100;
                disc = disc.toFixed(2);
                $(this).closest('tr').find('.attr_discount').val(disc);
            }
        });  
       
       


</script>