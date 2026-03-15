<table class="table table-bordered">

    <tr>
        <th>Vendor</th>
        <td><?= $enquiry->vendor_name ?></td>
    </tr>

    <tr>
        <th>Name</th>
        <td><?= $enquiry->name ?></td>
    </tr>

    <tr>
        <th>Phone</th>
        <td><?= $enquiry->phone ?></td>
    </tr>

    <tr>
        <th>Email</th>
        <td><?= $enquiry->email ?></td>
    </tr>

    <tr>
        <th>Function Date</th>
        <td><?= $enquiry->function_date ?></td>
    </tr>

    <tr>
        <th>Guests</th>
        <td><?= $enquiry->guests ?></td>
    </tr>

    <tr>
        <th>Rooms</th>
        <td><?= $enquiry->room ?></td>
    </tr>

    <tr>
        <th>Function Type</th>
        <td><?= $enquiry->function_type ?></td>
    </tr>

    <tr>
        <th>Function Time</th>
        <td><?= $enquiry->function_time ?></td>
    </tr>

</table>
<form method="post" action="<?= base_url('adminpanel/manage/reply_vendor_enquiry') ?>">

    <input type="hidden" name="id" value="<?= $enquiry->id ?>">

    <div class="form-group">
        <label>Admin Reply</label>

        <textarea name="admin_reply" class="form-control" rows="4">
<?= $enquiry->admin_reply ?>
</textarea>

    </div>

    <button type="submit" class="btn btn-success">
        Send Reply
    </button>

</form>