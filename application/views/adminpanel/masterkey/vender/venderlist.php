<style>
    .table {
        border-collapse: collapse;
        font-size: 14px;
    }

    .table th,
    .table td {
        text-align: center;
        vertical-align: middle;
    }

    .table thead {
        background-color: #700506 !important;
        color: #fff;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table img {
        border-radius: 50%;
    }

    .card-header {
        padding: 10px 15px;
        border-bottom: 1px solid #dee2e6;
    }

    .card-title {
        font-size: 18px;
        font-weight: bold;
    }
</style>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header text-white" style="background:#1b4b7bed !important;">
                        <h4 class="card-title mb-0">Vendor List</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-striped table-hover table-bordered">
                                <thead class="bg-secondary text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Vendor Name</th>
                                        <th>Shop Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Pincode</th>
                                        <th>Address</th>
                                        <th>Landmark</th>
                                        <th>Gst</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $vendors = [
                                        ['id' => 1, 'vendor_name' => 'John Doe', 'shop_name' => 'Doe Mart', 'email' => 'john@example.com', 'phone' => '1234567890', 'pincode' => '123456', 'address' => '123 Main St', 'landmark' => 'Near Park', 'gst' => 'GST12345'],
                                        ['id' => 2, 'vendor_name' => 'Jane Smith', 'shop_name' => 'Smith Supplies', 'email' => 'jane@example.com', 'phone' => '9876543210', 'pincode' => '654321', 'address' => '456 Elm St', 'landmark' => 'Opposite Mall', 'gst' => 'GST67890'],
                                    ];

                                    foreach ($vendors as $vendor) {
                                        echo "<tr>";
                                        echo "<td>{$vendor['id']}</td>";
                                        echo "<td>{$vendor['vendor_name']}</td>";
                                        echo "<td>{$vendor['shop_name']}</td>";
                                        echo "<td>{$vendor['email']}</td>";
                                        echo "<td>{$vendor['phone']}</td>";
                                        echo "<td>{$vendor['pincode']}</td>";
                                        echo "<td>{$vendor['address']}</td>";
                                        echo "<td>{$vendor['landmark']}</td>";
                                        echo "<td>{$vendor['gst']}</td>";
                                        if ($vendor['id'] == 1) {
                                            echo "<td><button class='btn btn-sm btn-danger'>Block</button></td>";
                                        } else {
                                            echo "<td><button class='btn btn-sm btn-success'>Approve</button></td>";
                                        }

                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {elapsed_time}
    </div>
</section>

<script>
    $(document).ready(function(e) {
        var table = $('#data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }],
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            "language": {
                "info": "_START_-_END_ of _TOTAL_ entries",
                searchPlaceholder: "Search"
            },
        });
        console.log("Data table " + table);
    });
</script>