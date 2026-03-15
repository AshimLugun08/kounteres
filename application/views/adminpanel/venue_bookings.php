<table class="table table-bordered">

    <thead>
        <tr>
            <th>S.No</th>
            <th>Lawn</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Mobile</th>
            <th>Event</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>

        <?php $i = 1;
        foreach ($bookings as $b) { ?>

            <tr>

                <td><?= $i++ ?></td>
                <td><?= $b['lawn_name'] ?></td>
                <td><?= date('d-m-Y', strtotime($b['booking_date'])) ?></td>
                <td><?= $b['customer_name'] ?></td>
                <td><?= $b['mobile'] ?></td>
                <td><?= $b['event_type'] ?></td>
                <td>₹ <?= $b['price'] ?></td>
                <td><?= $b['booking_status'] ?></td>

            </tr>

        <?php } ?>

    </tbody>
</table>