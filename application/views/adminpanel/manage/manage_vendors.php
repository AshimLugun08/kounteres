<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-3">
                <div class="card shadow">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title text-white">Manage Vendor Listings</h3>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive text-dark">
                            <table class="table table-bordered table-striped" id="bookingTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php foreach ($vendors as $v) { ?>

                                        <tr>
                                            <td><?= $v['id'] ?></td>
                                            <td><?= $v['business_name'] ?></td>
                                            <td><?= $v['email'] ?></td>
                                            <td><?= $v['phone'] ?></td>

                                            <td>
                                                <?php if ($v['status'] == 1) { ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php } ?>
                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#cb5c5c;color:white;">
                <h5 class="modal-title">Booking Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span style="color:white;">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="bookingDetails">
                Loading...
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        /* DELETE BOOKING Logic */
        $('.delete-btn').click(function() {
            var id = $(this).data('id');
            if (confirm("Are you sure you want to delete this booking?")) {
                $.ajax({
                    url: "<?= base_url('adminpanel/manage/delete_booking') ?>",
                    type: "POST",
                    data: {
                        id: id
                    },
                    success: function() {
                        location.reload();
                    }
                });
            }
        });

        /* AJAX VIEW BOOKING DETAILS */
        $('.edit-btn').click(function() {
            var id = $(this).data('id');
            $('#bookingDetails').html('Loading...');
            $.ajax({
                url: "<?= base_url('adminpanel/manage/get_booking') ?>",
                type: "POST",
                data: {
                    id: id
                },
                success: function(data) {
                    $('#bookingDetails').html(data);
                    $('#viewModal').modal('show');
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