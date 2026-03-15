<h3>My Venue Bookings</h3>

<table class="table table-bordered">

    <tr>

        <th>Venue</th>
        <th>Lawn</th>
        <th>Date</th>
        <th>Price</th>
        <th>Status</th>

    </tr>

    <?php foreach ($bookings as $b) { ?>

        <tr>

            <td><?= $b['venue_name'] ?></td>

            <td><?= $b['lawn_name'] ?></td>

            <td><?= $b['booking_date'] ?></td>

            <td>₹<?= $b['price'] ?></td>

            <td>

                <?php if ($b['booking_status'] == "Pending") { ?>

                    <span class="badge badge-warning">
                        Pending
                    </span>

                <?php } else { ?>

                    <span class="badge badge-success">
                        Confirmed
                    </span>

                <?php } ?>

            </td>

        </tr>

    <?php } ?>

</table>