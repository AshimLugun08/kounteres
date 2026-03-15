<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-3">
                <div class="card shadow">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title" style="color:white;">Booked Demos List</h3>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive text-dark">
                            <table class="table table-bordered table-striped" id="bookedTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th>S. No.</th>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($booked_list)):
                                        $i = 1;
                                        foreach ($booked_list as $row): ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td class="text-center">
                                                    <img src="<?= base_url($row['image']); ?>" width="60" class="img-thumbnail" style="border-radius:5px;">
                                                </td>
                                                <td><strong><?= $row['product_name']; ?></strong></td>
                                                <td class="text-success font-weight-bold">₹ <?= number_format($row['price'], 2); ?></td>
                                                <td><span class="badge badge-warning">Demo Booked</span></td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-sm edit-btn" style="background-color:#3498db; color:white;" data-id="<?= $row['id']; ?>">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger ml-1 delete-btn" data-id="<?= $row['id']; ?>">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach;
                                    else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <h5 class="text-muted">No demo bookings found in database.</h5>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#cb5c5c; color:white;">
                <h5 class="modal-title">Edit Product Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="color:white;">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" class="form-control" id="edit_name" name="product_name">
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" class="form-control" id="edit_price" name="price">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger">Update Product</button>
            </div>
        </div>
    </div>
</div>


<script>
    
    $(document).ready(function() {

        // VIEW / EDIT PRODUCT
        $('.edit-btn').on('click', function() {

            var id = $(this).data('id');

            $.ajax({
                url: "<?= base_url('adminpanel/products/ajax_edit_product'); ?>",
                type: "POST",
                data: {
                    id: id
                },
                dataType: "JSON",

                success: function(data) {

                    // Fill modal fields
                    $('#edit_id').val(data.id);
                    $('#edit_name').val(data.product_name);
                    $('#edit_price').val(data.price);

                    // Open modal
                    $('#editModal').modal('show');
                    

                }
            });

        });

    });
</script>



<style>
    th,
    td {
        text-align: center;
        vertical-align: middle !important;
    }

    .card {
        border-radius: 10px;
        overflow: hidden;
    }
</style>