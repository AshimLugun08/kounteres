<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Add New Venue Service</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('adminpanel/Manage/save_venue'); ?>" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Venue Name</label>
                            <input type="text" name="venue_name" class="form-control" placeholder="Enter Hall or Hotel Name" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Venue Type</label>
                            <select name="venue_type" class="form-control">
                                <option value="Hotel">Hotel</option>
                                <option value="Marriage Hall">Marriage Hall</option>
                                <option value="Lawn">Lawn</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Base Price (₹)</label>
                            <input type="number" name="base_price" class="form-control" placeholder="600">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Discounted Price (₹)</label>
                            <input type="number" name="discounted_price" class="form-control" placeholder="500">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Guest Capacity</label>
                            <input type="number" name="capacity" class="form-control" placeholder="e.g. 500">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Enter full address"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">Save Venue</button>
                </form>
        </div>
    </div>
</div>