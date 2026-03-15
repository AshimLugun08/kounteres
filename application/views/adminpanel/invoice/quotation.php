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

                            <div class="row">

                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px;">Date</b>
                                    <input type="date" name="date" id="date" class="form-control" required="required" value="<?php echo date('Y-m-d'); ?>" />
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b>Billing Mode</b>
                                    <select name="billing_mode" id="billing_mode" onchange="reset_item(this.value);" class="form-control">
                                        <!--<option value="retail" selected="selected">Retail Quotation</option>-->
                                        <option value="tax">Tax Invoice</option>
                                    </select>
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b>Type</b>
                                    <select name="type" id="type" class="form-control">
                                        <option value="debit">Debit</option>
                                        <option value="credit">Credit</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Payment Mode:</b>
                                    <select name="payment_mode" id="payment_mode" class="form-control" onchange="getCheque(this.value)">
                                        <option value="">Select</option>
                                        <option value="cash">Cash</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="cash_cheque">Cash + Cheque</option>
                                        <option value="post">POS</option>
                                        <option value="neft">NEFT</option>
                                        <option value="rtgs">RTGS</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Customer Name:</b>
                                    <input type="text" name="customer_name" id="customer_name" class="form-control" autocomplete="off" placeholder="Enter Customer Name">
                                    <div id="cust_suggestion" style="position:absolute; top:40px; width:90%; margin:14px 0; z-index:100 "></div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Customer Mobile:</b>
                                    <input type="text" name="customer_mobile" id="customer_mobile" class="form-control" autocomplete="off" />
                                    <input type="hidden" name="customer_id" id="customer_id" class="form-control" />
                                    <input type="hidden" id="position" class="form-control" />
                                    <input type="hidden" id="direction" class="form-control" />
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">From:</b>
                                    <textarea name="add_from" id="add_from" class="form-control" style="resize:vertical"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Address:</b>
                                    <textarea name="add_to" id="add_to" class="form-control" style="resize:vertical"></textarea>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">GSTIN:</b>
                                    <input type="text" name="gst" id="gst" class="form-control" />
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Transport Mode:</b>
                                    <input type="text" name="transport_mode" id="transport_mode" class="form-control" />
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">State:</b>
                                    <select name="state" id="state" class="form-control" onchange="getCode(this.value)" required="required">
                                        <option value="">Select</option>
                                        <option value=""></option>

                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Code:</b>
                                    <input type="text" name="code" id="code" class="form-control" readonly="readonly" />
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Reverse Charge (Y/N):</b>
                                    <select name="reverse" class="form-control">
                                        <option>No</option>
                                        <option>Yes</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                    <b style="padding-left:5px">Type</b>
                                    <select name="stype" id="stype" class="form-control">
                                        <option value="select">Select</option>
                                        <option value="product">Product</option>
                                        <!--<option value="service">Service</option>-->
                                    </select>
                                </div>

                            </div>

                            <div class="row" id="productdiv">
                                <div class="table-responsive">
                                    <table class="table table-condensed" style="margin-bottom:0;">
                                        <tr>
                                            <td width="18%">
                                                <b>Category</b>
                                                <select name="category" id="category" class="form-control" onchange="getCompany(this.value)">
                                                    <option value="">Select</option>

                                                    <option value=""></option>

                                                </select>
                                            </td>
                                            <td width="18%">
                                                <b>Company</b>
                                                <select name="company_id" id="company_id" class="form-control" onchange="getModel(this.value)">
                                                    <option value="">Select</option>
                                                </select>
                                            </td>
                                            <td width="18%">
                                                <b>Model</b>
                                                <select name="model" id="model" class="form-control" onchange="selectModel(this.value)">
                                                    <option value="">Select</option>
                                                </select>
                                            </td>
                                            <td width="18%">
                                                <b>HSN Code</b>
                                                <input type="text" name="hsn" id="hsn" class="form-control" />
                                            </td>

                                            <td width="18%">
                                                <b>UOM</b>
                                                <input type="text" name="uom" id="uom" class="form-control" />
                                            </td>
                                            <td align="center" style="vertical-align:middle;" rowspan="3">
                                                <button type="button" id="addbutton" class="btn btn-primary btn-sm" onclick="return validateAdd();">Add</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>Sl. No</b>
                                                <input type="text" name="slno" id="slno" class="form-control" />
                                            </td>
                                            <td>
                                                <b>Available Quantity</b>
                                                <input type="text" name="avl_quantity" id="avl_quantity" class="form-control" readonly="readonly" />
                                            </td>
                                            <td>
                                                <b>Rate</b>
                                                <input type="text" name="price" id="price" class="form-control" />
                                            </td>
                                            <td>
                                                <b>Quantity</b>
                                                <input type="text" name="quantity" id="quantity" class="form-control" autocomplete="off" onkeyup="checkQuantity(this.value);" />
                                                <input type="hidden" name="qbutton" id="qbutton" /><input type="hidden" name="shop" id="shop" value="" />
                                            </td>
                                            <td>
                                                <b>Discount</b>
                                                <input type="text" name="discount" id="discount" class="form-control" />
                                            </td>
                                        </tr>
                                        <!-- <tr>
                                            
                                          
                    
                                        </tr> -->
                                    </table><!-- end of product table -->
                                </div><!-- end of table div  -->
                            </div>
                            <div class="row" id="productpay">
                                <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="14%">Gross Amount</th>
                                            <td width="20%"><input type="text" name="gross_amount" id="gross_amount" class="form-control" readonly="readonly" value="" /></td>
                                            <th width="14%">Transport</th>
                                            <td width="20%"><input type="number" name="transport" id="transport" class="form-control" autocomplete="off" onkeyup="calcTransport(this.value);" /></td>
                                        </tr>
                                        <tr style="display: none;">
                                            <th>Paid</th>
                                            <td><input type="number" name="paid" id="paid" class="form-control" autocomplete="off" onkeyup="calcDues(this.value)" value="" /></td>
                                            <th>Dues</th>
                                            <td><input type="text" name="dues" id="dues" class="form-control" readonly="readonly" value="0" /></td>
                                            <th>Next Payment</th>
                                            <td><input type="date" name="next_payment" id="next_payment" class="form-control" /></td>
                                        </tr>
                                        <tr>
                                            <th width="14%">Round Off</th>
                                            <td width="15%"><input type="text" name="round" id="round" class="form-control" readonly="readonly" value="" /></td>
                                            <th>Total Amount</th>
                                            <td><input type="text" name="total_amount" id="total_amount" class="form-control" readonly="readonly" value="" /></td>
                                            <th style="display: none;">Advance</th>
                                            <td style="display: none;"><input type="text" name="advance" id="advance" class="form-control" readonly="readonly" /></td>
                                            <th colspan="2" style="text-align:center; display: none">
                                                <label class="checkbox-inline"><input type="checkbox" name="check_advance" id="check_advance" value="1" disabled="disabled" />Use Advance</label>
                                            </th>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-2 lead">Additional Terms</div>
                                <div class="col-sm-5">
                                    <p class="text-info">Select to Add/Edit Additional Terms:</p>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="add_terms" value=""></label>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <textarea name="add_terms" id="add_terms" rows="7" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2 lead">Terms &amp; Conditions</div>
                                <div class="col-md-5">
                                    <textarea name="terms" id="terms" class="form-control" rows="8"></textarea>
                                </div>
                                <div class="col-md-5 text-danger">*Note - Use Enter Key to add new Terms &amp; Conditions.</div>
                            </div>
                            <div class="row" id="avs">
                                <center><input type="submit" name="save_quotation" id="savebutton" value="Save &amp; Print" class="btn btn-success btn-sm" /></center>
                            </div>
                        </form>
                    </div>

                </div>
                <div class="card-footer">
                    <div class="col-md-12 table-responsive">
                        <table class="table data-table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th class="no-sort">Particulars</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Charity</th>
                                    <th>Discount</th>
                                    <th>Customer Disc(%)</th>
                                    <th>Taxable Value</th>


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