<section class="content">
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title">Registered Users</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Joined Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($all_users)): foreach ($all_users as $key => $user): ?>
                                <tr>
                                    <td><?= $key + 1; ?></td>
                                    <td><?= $user['full_name']; ?></td>
                                    <td><?= $user['email']; ?></td>
                                    <td><?= $user['phone']; ?></td>
                                    <td><span class="badge badge-success"><?= $user['status']; ?></span></td>
                                    <td><?= date('d M Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="6">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>