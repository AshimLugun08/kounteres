<section class="content">
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h3 class="card-title">Enquiries Report (Users to Vendors)</h3>
                <button onclick="window.print()" class="btn btn-light btn-sm ml-auto">
                    <i class="fas fa-print"></i> Export/Print
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Vendor Business Name</th>
                                <th>User Name</th>
                                <th>Contact Number</th>
                                <th>Message</th>
                                <th>Sent Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($all_enquiries)): foreach ($all_enquiries as $key => $e): ?>
                                    <tr>
                                        <td><?= $key + 1; ?></td>
                                        <td><strong><?= $e['business_name']; ?></strong></td>
                                        <td><?= $e['name']; ?></td>
                                        <td><?= $e['contact_number']; ?></td>
                                        <td><?= $e['message']; ?></td>
                                        <td><?= date('d-m-Y H:i', strtotime($e['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="6" class="py-4 text-muted">No enquiries found in database.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>