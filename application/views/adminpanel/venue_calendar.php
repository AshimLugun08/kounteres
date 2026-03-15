<form method="post" action="<?= base_url('admin/save_quick_booking') ?>">

    <input type="text" name="customer_name" class="form-control" placeholder="Customer Name">

    <input type="text" name="mobile" class="form-control" placeholder="Mobile">

    <input type="date" name="date" class="form-control">

    <select name="lawn" class="form-control">
        <option value="Royal Lawn">Royal Lawn</option>
        <option value="Garden Lawn">Garden Lawn</option>
        <option value="Banquet Hall">Banquet Hall</option>
    </select>

    <input type="text" name="event_type" class="form-control" placeholder="Event Type">

    <input type="number" name="price" class="form-control" placeholder="Price">

    <select name="status" class="form-control">
        <option value="Confirmed">Confirmed</option>
        <option value="Cancelled">Cancelled</option>
    </select>

    <button type="submit" class="btn btn-danger">Save</button>

</form>