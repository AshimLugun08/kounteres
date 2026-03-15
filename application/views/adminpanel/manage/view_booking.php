<div class="container-fluid">
    <div class="row p-2">

        <table class="table table-bordered">



            <tr>
                <th>Venue</th>
                <td><?= $booking->venue ?? '' ?></td>
            </tr>

            <tr>
                <th>Lawn</th>
                <td><?= $booking->lawn ?? '' ?></td>
            </tr>

            <tr>
                <th>Date</th>
                <td><?= $booking->date ?? '' ?></td>
            </tr>

            <tr>
                <th>Customer</th>
                <td><?= $booking->customer ?? '' ?></td>
            </tr>

            <tr>
                <th>Mobile</th>
                <td><?= $booking->mobile ?? '' ?></td>
            </tr>

            <tr>
                <th>Event</th>
                <td><?= $booking->event ?? '' ?></td>
            </tr>

            <tr>
                <th>Price</th>
                <td><?= $booking->price ?? '' ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td><?= $booking->status ?? '' ?></td>
            </tr>

        </table>

        <a href="<?= base_url('adminpanel/manage/venue_bookings') ?>" class="btn btn-primary">
            Back
        </a>

    </div>

<div>