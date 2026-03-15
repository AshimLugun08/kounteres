<div class="container mt-4">

    <h3>Vendor Enquiries</h3>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Date</th>
                <th>Guests</th>
                <th>Room</th>
                <th>Function</th>
                <th>Time</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($enquiries as $e) { ?>

                <tr>

                    <td><?php echo $e->id; ?></td>
                    <td><?php echo $e->name; ?></td>
                    <td><?php echo $e->phone; ?></td>
                    <td><?php echo $e->email; ?></td>
                    <td><?php echo $e->function_date; ?></td>
                    <td><?php echo $e->guests; ?></td>
                    <td><?php echo $e->room; ?></td>
                    <td><?php echo $e->function_type; ?></td>
                    <td><?php echo $e->function_time; ?></td>

                    <td>

                        <a href="https://wa.me/<?php echo $e->phone; ?>" target="_blank" class="btn btn-success btn-sm">
                            WhatsApp
                        </a>

                        <a href="<?php echo base_url('adminpanel/vendor_enquiry/delete/' . $e->id); ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this enquiry?')">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>