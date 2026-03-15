<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section class="content">
    <div class="container-fluid">
        <h3 class="mb-3">Bookings | Kaunters</h3>

        <div class="mb-3">
            <label class="d-block text-muted">Select Venue:</label>
            <?php foreach ($venues as $v) { ?>
                <button class="btn btn-outline-danger venue-btn" data-id="<?= $v['id'] ?>">
                    <?= $v['venue_name'] ?>
                </button>
            <?php } ?>
        </div>

        <div class="mb-3">
            <label class="d-block text-muted">Select Lawn:</label>
            <button class="btn btn-secondary lawn-btn active" data-lawn="Lawn A">Lawn A</button>
            <button class="btn btn-secondary lawn-btn" data-lawn="Lawn B">Lawn B</button>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Add Offline Booking</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="booking_date">
                
                <div class="form-group">
                    <label>Selected Date</label>
                    <input type="text" id="display_date" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" id="customer" class="form-control" placeholder="Enter name">
                </div>

                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" id="mobile" class="form-control" placeholder="Enter mobile">
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Start Time</label>
                            <input type="time" id="start_time" class="form-control" value="10:00">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>End Time</label>
                            <input type="time" id="end_time" class="form-control" value="22:00">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Event Type</label>
                    <select id="event" class="form-control">
                        <option value="Wedding">Wedding</option>
                        <option value="Party">Party</option>
                        <option value="Meeting">Meeting</option>
                        <option value="Engagement">Engagement</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="saveBooking()">Save Booking</button>
            </div>
        </div>
    </div>
</div>

<script>
    var venue_id = 1;
    var lawn = "Lawn A";
    var calendar;

    // Venue Switcher
    document.querySelectorAll(".venue-btn").forEach(btn => {
        btn.onclick = function() {
            document.querySelectorAll(".venue-btn").forEach(b => b.classList.replace('btn-danger', 'btn-outline-danger'));
            this.classList.replace('btn-outline-danger', 'btn-danger');
            venue_id = this.dataset.id;
            calendar.refetchEvents();
        };
    });

    // Lawn Switcher
    document.querySelectorAll(".lawn-btn").forEach(btn => {
        btn.onclick = function() {
            document.querySelectorAll(".lawn-btn").forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            lawn = this.dataset.lawn;
            calendar.refetchEvents();
        };
    });

    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            selectable: true,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            dateClick: function(info) {
                $('#booking_date').val(info.dateStr);
                $('#display_date').val(info.dateStr);
                $('#bookingModal').modal('show');
            },
            events: function(fetchInfo, successCallback) {
                $.post("<?= base_url('adminpanel/manage/get_bookings') ?>", {
                    venue_id: venue_id,
                    lawn: lawn
                }, function(res) {
                    try {
                        var data = JSON.parse(res);
                        var events = data.map(function(b) {
                            return {
                                title: b.customer_name + " (" + b.event_type + ")",
                                start: b.booking_date,
                                color: b.status === 'Confirmed' ? '#28a745' : '#ffc107'
                            };
                        });
                        successCallback(events);
                    } catch(e) { console.error("Event Parse Error", e); }
                });
            }
        });
        calendar.render();
    });

    function saveBooking() {
        const customer_name = $('#customer').val();
        const mobile = $('#mobile').val();

        if (!customer_name || !mobile) {
            Swal.fire({ icon: 'warning', title: 'Missing Info', text: 'Name and Mobile are required.' });
            return;
        }

       const requestData = {
    customer_name: $('#customer').val(),
    mobile: $('#mobile').val(), // Make sure this ID exists in your HTML
    booking_date: $('#booking_date').val(),
    lawn_name: lawn,
    start_time: $('#start_time').val(),
    end_time: $('#end_time').val(),
    event_type: $('#event').val() // This MUST match the <select id="event">
};

        $.post("<?= base_url('adminpanel/manage/save_offline_booking') ?>", requestData, function(res) {
            try {
                const data = JSON.parse(res);
                if (data.status) {
                    Swal.fire({ 
                        icon: 'success', 
                        title: 'Success', 
                        text: data.msg, 
                        timer: 1500, 
                        showConfirmButton: false 
                    });
                    
                    $('#bookingModal').modal('hide');
                    // Reset fields
                    $('#customer').val('');
                    $('#mobile').val('');
                    
                    calendar.refetchEvents(); 
                } else {
                    Swal.fire({ icon: 'error', title: 'Database Error', text: data.msg });
                }
            } catch(e) {
                console.error("Save Parse Error", e);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Server returned an invalid response.' });
            }
        });
    }
</script>

<style>
    #calendar { max-width: 1000px; margin: 20px auto; font-family: 'Source Sans Pro', sans-serif; }
    .venue-btn, .lawn-btn { margin-right: 5px; margin-bottom: 5px; transition: 0.3s; }
    .fc-event { cursor: pointer; padding: 2px 5px; }
    .card { border-top: 3px solid #cb5c5c; }
</style>