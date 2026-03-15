<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-12 mt-3">

                <div class="card shadow">


                    <div class="card-header" style="background:#cb5c5c;">
                        <h3 class="card-title text-white">Vendor Enquiries</h3>
                    </div>



                    <div class="card-body">

                        <div class="table-responsive">


                            <table class="table table-bordered table-hover table-striped">


                                <thead class="bg-light">

                                    <tr>

                                        <th>S.No</th>
                                        <th>Vendor</th>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Action</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php if (!empty($enquiries)) {
                                        $i = 1;
                                        foreach ($enquiries as $row) { ?>

                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $row->business_name ?></td>
                                                <td><?= $row->name ?></td>
                                                <td><?= $row->contact ?></td>
                                                <td><?= $row->message ?></td>
                                                <td><?= $row->created_at ?></td>

                                                <td>
                                                    <a href="<?= base_url('adminpanel/manage/delete_enquiry/' . $row->id) ?>" class="btn btn-danger btn-sm">
                                                        Delete
                                                    </a>
                                                </td>

                                            </tr>

                                    <?php }
                                    } ?>

                                </tbody>

                            </table>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>


</section>