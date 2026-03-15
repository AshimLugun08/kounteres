<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Venue Bookings List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Date</th>
                            <th>Lawn</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($all_bookings)): ?>
                            <?php foreach($all_bookings as $row): ?>
                            <tr>
                                <td><?php echo $row['customer_name']; ?></td>
                                <td><?php echo $row['booking_date']; ?></td>
                                <td><?php echo $row['lawn_name']; ?></td>
                                <td><?php echo $row['start_time']; ?> - <?php echo $row['end_time']; ?></td>
                                <td>
                                    <span class="badge badge-warning"><?php echo $row['status']; ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5">No bookings found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#quickBookForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            // This URL must match the folder/class/function structure
            url: "<?= base_url('adminpanel/offlinevendor/save_offline_booking'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "JSON",
            success: function(res) {
                if (res.status) {
                    alert(res.message);
                    $('#quickBookModal').modal('hide');
                    // This reloads the page so the new row appears in your <table>
                    location.reload(); 
                } else {
                    alert("Error: " + res.message);
                }
            },
            error: function() {
                alert("Could not connect to the server.");
            }
        });
    });
});
</script>