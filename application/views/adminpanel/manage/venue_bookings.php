<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-3">
                <div class="card shadow">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title text-white">Venue Bookings List</h3>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive text-dark">
                            <table class="table table-bordered table-striped" id="bookingTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th>S. No.</th>
                                        <th>Venue</th>
                                        <th>Lawn</th>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Mobile</th>
                                        <th>Event</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($bookings)):
                                        $i = 1;
                                        foreach ($bookings as $row): ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><strong><?= $row['venue_name'] ?? 'N/A'; ?></strong></td>
                                                <td><?= $row['lawn_name'] ?? 'Main Lawn'; ?></td>
                                                <td><?= (!empty($row['booking_date'])) ? date('d-m-Y', strtotime($row['booking_date'])) : 'N/A'; ?></td>
                                                <td><?= $row['customer_name'] ?? 'N/A'; ?></td>
                                                <td><?= $row['mobile'] ?? $row['customer_mobile'] ?? 'N/A'; ?></td>
                                                <td><?= $row['event_type'] ?? 'N/A'; ?></td>
                                                <td class="text-success font-weight-bold">
                                                    ₹ <?= number_format($row['price'] ?? $row['base_price'] ?? 0, 2); ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $status = $row['booking_status'] ?? 'Pending';
                                                    if ($status == "Pending") : ?>
                                                        <span class="badge badge-warning">Pending</span>
                                                    <?php elseif ($status == "Confirmed") : ?>
                                                        <span class="badge badge-success">Confirmed</span>
                                                    <?php else : ?>
                                                        <span class="badge badge-danger">Cancelled</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <a href="<?= base_url('adminpanel/manage/view_booking/' . $row['id']); ?>" 
                                                           class="btn btn-info btn-sm" title="View Details">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="<?= base_url('adminpanel/manage/delete_booking/' . $row['id']); ?>" 
                                                           class="btn btn-danger btn-sm" 
                                                           onclick="return confirm('Are you sure you want to delete this booking?')" title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" class="text-center py-5">
                                                <h5 class="text-muted">No venue bookings found.</h5>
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
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 650,
            // Enable stacking for multiple bookings
            dayMaxEvents: true,
            // Ensures events don't visually overlap in time-grid views
            slotEventOverlap: false,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            // The JSON string from your controller
            events: <?= $events ?>,

            eventClick: function(info) {
                // Professional detail popup
                alert(
                    "Booking Details\n\n" +
                    "Event: " + info.event.title + "\n" +
                    "Start: " + info.event.start.toLocaleTimeString() + "\n" +
                    "Date: " + info.event.start.toLocaleDateString()
                );
            }
        });
        calendar.render();
    });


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