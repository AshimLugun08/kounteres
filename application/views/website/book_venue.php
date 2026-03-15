<div class="container mt-5">

    <h3>Venue Booking</h3>

    <div class="row">

        <div class="col-md-8">

            <div id="calendar"></div>

        </div>


        <div class="col-md-4">

            <div class="card">

                <div class="card-body">

                    <h4>Booking Details</h4>

                    <form method="post" action="<?= base_url('website/save_booking') ?>">

                        <input type="hidden" name="venue_id" value="<?= $venue_id ?>">
                        <input type="hidden" name="booking_date" id="booking_date">

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Mobile</label>
                            <input type="text" name="mobile" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Event</label>
                            <select name="event_type" class="form-control">
                                <option>Wedding</option>
                                <option>Birthday</option>
                                <option>Party</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Lawn</label>
                            <select name="lawn_name" class="form-control">
                                <option>Lawn A</option>
                                <option>Lawn B</option>
                            </select>
                        </div>

                        <button class="btn btn-danger btn-block">
                            Confirm Booking
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {

            initialView: 'dayGridMonth',

            events: "<?= base_url('website/get_booked_dates/' . $venue_id) ?>",

            dateClick: function(info) {

                $('#booking_date').val(info.dateStr);

                alert("Selected Date : " + info.dateStr);

            }

        });

        calendar.render();

    });
</script>