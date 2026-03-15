<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<style>
    #calendar { max-width: 1100px; margin: 20px auto; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    /* Visible Labels Fix */
    .fc-event-title { font-weight: bold !important; font-size: 0.85em !important; padding: 2px; white-space: normal !important; }
    .fc-daygrid-event { border: none !important; margin-bottom: 2px; }
    .fc-toolbar-title { color: #dc3545; font-weight: bold; }
</style>

<div class="card shadow mt-3">
    <div class="card-header bg-danger text-white">
        <h3 class="card-title"><i class="fas fa-calendar-alt"></i> Venue Booking Calendar</h3>
    </div>
    <div class="card-body">
        <div id="calendar"></div>
    </div>
</div>

<div class="modal fade" id="quickBookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Quick Venue Booking</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="quickBookForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" name="mobile" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Booking Date</label>
                        <input type="date" name="booking_date" id="modal_date" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Venue / Lawn</label>
                        <select name="lawn_name" class="form-control">
                            <option value="Royal Lawn">Royal Lawn</option>
                            <option value="Banquet Hall">Banquet Hall</option>
                            <option value="Garden Lawn">Garden Lawn</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><label>Start Time</label><input type="time" name="start_time" class="form-control" value="10:00"></div>
                        <div class="col-md-6"><label>End Time</label><input type="time" name="end_time" class="form-control" value="22:00"></div>
                    </div>
                    <div class="form-group mt-2">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Pending">Pending</option>
                            <option value="Confirmed" selected>Confirmed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="saveBtn" class="btn btn-danger btn-block">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
        eventDisplay: 'block', 
        displayEventTime: false, 
        
        events: "<?= base_url('adminpanel/manage/get_calendar_bookings'); ?>",
        
        selectable: true,
        dateClick: function(info) {
            $('#modal_date').val(info.dateStr);
            $('#quickBookModal').modal('show');
        },

        eventClick: function(info) {
            const data = info.event.extendedProps;
            Swal.fire({
                title: data.type,
                html: `<div class='text-left'>
                        <hr>
                        <b>Customer:</b> ${info.event.title.split('] ')[1]}<br>
                        <b>Mobile:</b> ${data.mobile}<br>
                        <b>Venue:</b> ${data.venue}<br>
                        <b>Time:</b> ${data.time}
                        ${data.status ? `<br><b>Status:</b> ${data.status}` : ''}
                       </div>`,
                icon: 'info'
            });
        }
    });

    calendar.render();

    $('#quickBookForm').on('submit', function(e) {
        e.preventDefault();
        $('#saveBtn').prop('disabled', true).text('Saving...');

        $.ajax({
            url: "<?= base_url('adminpanel/manage/save_offline_booking'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "JSON",
            success: function(res) {
                $('#saveBtn').prop('disabled', false).text('Confirm Booking');
                if (res.status) {
                    Swal.fire('Saved!', res.message, 'success');
                    $('#quickBookModal').modal('hide');
                    $('#quickBookForm')[0].reset();
                    calendar.refetchEvents(); 
                }
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                $('#saveBtn').prop('disabled', false).text('Confirm Booking');
            }
        });
    });
});
</script>