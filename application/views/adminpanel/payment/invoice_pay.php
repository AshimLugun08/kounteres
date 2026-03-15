<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border bg-primary">
                        <div class="card-title"><?php echo $title ?></div>

                    </div>
                    <div class="card-body flora">
                        <hr><!-- row for the top part to add button -->
                        <form action="<?php echo base_url('admin/payment/make_payment'); ?>" method="POST">

                            <div class="col-sm-12 row">

                                <label class="col-sm-12 col-md-1 col-form-label">Date <span class="text-danger">*</span></label>
                                
                                    <div class="form-group">
                                        <input type="date" name="date" id="date" value="<?php echo date('Y-m-d') ?>" class="form-control" required="">
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">PO<span class"text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="po" value="" required>
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">Invoice<span class="text-danger">*</span></label>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" name="invoice" id="invoice" class="form-control" required=""> <span id="result"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                </div>
                            </div>
                            <div class="clearfix"></div>

                            <div class="row">
                                <div class="col-md-2"></div>
                                <label class="col-sm-12 col-md-1 col-form-label">Name<span class"text-danger">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" id="supplier" class="form-control" disabled>
                                    <input type="hidden" name="supplier_id" id="supplier_id" class="form-control">

                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-2"></div>
                                <label class="col-sm-12 col-md-1 col-form-label"> Mobile <span class="text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="s_mobile" id="mobile" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label"> Type </label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <select name="type" id="type" class="form-control" required>
                                            <option value="">Select Payment Type</option>
                                            <option value="">Select </option>
                                            <option value="cash"> Cash </option>
                                            <option value="bank_fund"> Bank Fund Transfer </option>
                                            <option value="cheque">Cheque </option>
                                            <option value="online">Online </option>
                                            <option value="neft">NEFT </option>
                                            <option value="ritgs">RITGS </option>
                                            <option value="demand_draft">Demand Draft </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2"></div>
                                <label class="col-sm-12 col-md-1 col-form-label"> Total Dues </label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="total" id="total" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label"> Pay Dues </label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="pay" id="pay" class="form-control" placeholder="Pay Dues Amount!" max="">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-2"></div>
                                <label class="col-sm-12 col-md-1 col-form-label"> Dues </label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" id="due_amt" name="due" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="col-md-3 text-center">
                                    <input type="submit" class="btn btn-primary" name="payment" value=" Make Payment" style="font-size:16px;">
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-12 table-responsive">
                            <table class="table data-table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="no-sort">Date</th>
                                        <th>Waybill</th>
                                        <th>Invoice</th>
                                        <th>Payment Mode</th>
                                        <th>Total Amount</th>
                                        <th>Paid Amount</th>
                                        <th>Due Amount</th>

                                    </tr>
                                </thead>
                                <tbody class="flora text-dark" id="mytable">

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<script>






</script>