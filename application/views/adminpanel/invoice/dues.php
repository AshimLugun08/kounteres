<section class="content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border bg-primary">
                        <div class="card-title"><?php echo $title ?></div>

                    </div>
                    <div class="card-body flora">
                        <hr><!-- row for the top part to add button -->
                        <form action="<?php echo base_url('admin/payment/make_payment'); ?>" method="POST">

                            <table class=" table table-bordered">
                                <tr>
                                    <td>Billing Mode:</td>
                                    <td>
                                        <select name="pay_mode" class="form-control">
                                            <option value="cash">Cash</option>
                                            <option value="cheque">Cheque</option>
                                            <option value="online">Online</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Date:</td>
                                    <td>
                                        <input type="date" name="date" class="form-control" required="required" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>Enter Invoice Number:</td>
                                    <td>
                                        <select name="prefix" id="prefix" class="form-control" style="float:left; position:relative; width:40%;">

                                            <option value=""></option>

                                        </select>
                                        <input type="text" name="invoice" value="" id="invoice" class="form-control" autocomplete="off" style="float:left; position:relative; width:60%;" />
                                        <input type="hidden" name="shop" value="" id="shop" />
                                        <input type="hidden" name="user" value="" id="user" />
                                        <input type="hidden" name="customer_id" id="customer_id" />
                                        <input type="hidden" name="id" id="id" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>Total Amount:</td>
                                    <td><input type="text" name="total_amount" value="" id="total_amt" class="form-control" readonly="readonly" /></td>
                                </tr>
                                <tr>
                                    <td>Paid Amount:</td>
                                    <td><input type="text" name="paid" value="" id="paid_amt" class="form-control" readonly="readonly" /></td>
                                </tr>
                                <tr>
                                    <td>Dues Amount:</td>
                                    <td><input type="text" name="dues" value="" id="dues_amt" class="form-control" readonly="readonly" /></td>
                                </tr>
                                <tr>
                                    <td>Re-Paid Amount:</td>
                                    <td><input type="text" name="repaid" id="repaid" value="" class="form-control" required="required" /></td>
                                </tr>
                                <tr>
                                    <td>Next Payment:</td>
                                    <td><input type="date" name="next_payment" id="next_payment" class="form-control" /></td>
                                </tr>
                                <tr>
                                    <td colspan="2" align="center">
                                        <input type="submit" name="update_invoice" value="Save" class="btn btn-success" style="width:50%">
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>

                </div>
            </div>
        </div>
</section>
<script>






</script>