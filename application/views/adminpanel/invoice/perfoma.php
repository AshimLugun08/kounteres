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
                        <form action="../action/insert.php" method="post" style="padding-top:5px;" class="row" id="idForm">


                            <div class=form-group>
                                <b style="padding-left:5px;">Date</b>
                                <input type="date" name="date" id="date" class="form-control" required="required" value="<?php echo date('Y-m-d'); ?>" />
                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                                <b>Billing Mode</b>
                                <select name="billing_mode" id="billing_mode" onchange="" class="form-control">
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
                                <select name="payment_mode" id="payment_mode" class="form-control" onchange="">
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
                    <!-- end of form row 1 -->
                    <br />
                    <div class="row">
                        <div class="col-lg-4 cheque" style="display:none;">
                            <b>Cheque Date:</b>
                            <input type="date" name="cheque_date" class="form-control" />
                        </div>
                        <div class="col-lg-4 cheque" style="display:none;">
                            <b>Cheque No:</b>
                            <input type="number" name="cheque_no" class="form-control" />
                        </div>
                        <div class="col-lg-4 cheque" name="bank" style="display:none;">
                            <b>Bank Name:</b>

                            <input type="text" name="bank" class="form-control" />
                            <input type="hidden" id="count" value="0" />
                            <input type="hidden" name="shop" value="" />
                            <input type="hidden" name="user" value="" />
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
                            <b style="padding-left:5px">Transport Mode:</b>
                            <input type="text" name="transport_mode" id="transport_mode" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <hr>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                            <b style="padding-left:5px">from:</b>
                            <textarea name="add_to" id="add_to" class="form-control" style="resize:vertical"></textarea>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                            <b style="padding-left:5px">Address:</b>
                            <textarea name="add_to" id="add_to" class="form-control" style="resize:vertical"></textarea>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                            <b style="padding-left:5px">Reverse Charge (Y/N):</b>
                            <select name="reverse" class="form-control">
                                <option>No</option>
                                <option>Yes</option>
                            </select>
                        </div>
                    </div>
                    <!-- end of form row 2 -->
                    <div class="row">
                        <div class="col-md-12">
                            <hr>
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                            <b style="padding-left:5px">GSTIN:</b>
                            <input type="text" name="gst" id="gst" class="form-control" />
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                            <b style="padding-left:5px">State:</b>
                            <select name="state" id="state" class="form-control" onchange="getCode(this.value,'')" required="required">
                                <option value="">Select</option>

                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-11 col-xs-11" style="margin-bottom:4px; margin-top:4px;">
                            <b style="padding-left:5px">Code:</b>
                            <input type="text" name="code" id="code" class="form-control" readonly="readonly" />
                        </div>
                    </div><!-- end of form row 3 -->

                    <br />
                    <div class="row" id="productdiv">
                        <div class="table-responsive">
                            <table class="table table-condensed" style="margin-bottom:0;">
                                <tr>
                                    <td width="20%">
                                        <b>Category</b>
                                        <select name="category" id="category" class="form-control" onchange="getCompany(this.value)">
                                            <option value="">Select</option>
                                        </select>
                                    </td>
                                    <td width="20%">
                                        <b>Company</b>
                                        <select name="company_id" id="company_id" class="form-control" onchange="getModel(this.value)">
                                            <option value="">Select</option>
                                        </select>
                                    </td>
                                    <td width="20%">
                                        <b>Product</b>
                                        <input type="text" name="hsn" id="hsn" class="form-control" />
                                    </td>
                                    <td width="20%">
                                        <b>HSN Code</b>
                                        <input type="text" name="hsn" id="hsn" class="form-control" />
                                    </td>
                                    <td width="20%">
                                        <b>MRP</b>
                                        <input type="text" name="mrp" id="mrp" class="form-control" />
                                    </td>
                                    <td align="center" style="vertical-align:middle;" rowspan="3">
                                        <button type="button" id="addbutton" class="btn btn-primary btn-sm" onclick="return validateAdd();">Add</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>UOM</b>
                                        <input type="text" name="uom" id="uom" class="form-control" />
                                    </td>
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
                                        <input type="hidden" name="sbutton" id="sbutton" /><input type="hidden" name="shop" id="shop" value="" />
                                        <input type="hidden" name="user" id="user" value="" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Charity</b>
                                        <input type="text" name="charity" id="charity" class="form-control" />
                                    </td>
                                    <td>
                                        <b>Discount</b>
                                        <input type="text" name="discount" id="discount" class="form-control" />
                                    </td>
                                    <td>
                                        <b>Customer Disc(%)</b>
                                        <input type="text" name="custdiscount" id="custdiscount" class="form-control" />
                                    </td>
                                    <td align="center" style="vertical-align:middle;">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="gstval" id="cgst" value='cgst'><b>CGST <span id="cvalue"></span> &amp;<br />SGST<span id="svalue"></span></b>
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label><input type="radio" name="gstval" id="igst" value="igst"><b>IGST<span id="ivalue"></span></b></label>
                                        </div>
                                    </td>
                                    <td>
                                        <b>Tax</b>
                                        <select name="tax" id="tax" class="form-control">
                                            <option value="exclude">Excluding Tax</option>
                                            <option value="include">Including Tax</option>
                                        </select>
                                    </td>
                                </tr>
                            </table><!-- end of product table -->
                        </div><!-- end of table div  -->
                    </div><!-- end of form row 5 -->
                    </br>

                    <div class="row" style="display:none" id="servicediv">
                        <div class="table-responsive">
                            <table class="table table-condensed" style="margin-bottom:0;">
                                <tr>
                                    <td width="20%">
                                        <b>Description</b>
                                        <textarea name="description" id="description" class="form-control" /></textarea>
                                    </td>
                                    <td width="20%">
                                        <b>HSN Code</b>
                                        <input type="text" name="shsn" id="shsn" class="form-control" />
                                        <input type="hidden" name="servicebutton" id="servicebutton" /><input type="hidden" name="shop" id="shop" value="" />
                                        <input type="hidden" name="user" id="user" value="" />

                                    </td>
                                    <td width="20%">
                                        <b>UOM</b>
                                        <input type="text" name="suom" id="suom" class="form-control" />
                                    </td>
                                    <td width="20%">
                                        <b>Quantity</b>
                                        <input type="text" name="squantity" id="squantity" class="form-control" />
                                    </td>
                                    <td align="center" style="vertical-align:middle;" rowspan="3">
                                        <button type="button" id="addservicebutton" class="btn btn-primary btn-sm" onclick="return servicevalidateAdd();">Add</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Rate</b>
                                        <input type="text" name="srate" id="srate" class="form-control" />
                                    </td>
                                    <td>
                                        <b>GST(%)</b>
                                        <input type="text" name="ser_gst" id="ser_gst" class="form-control" />
                                    </td>
                                </tr>
                            </table><!-- end of product table -->
                        </div><!-- end of table div  -->
                    </div><!-- end of form row 5 -->
                    </br>
                    <div class="row" id="producttemp">
                        <div class="text-center" id="response" style="display:none;"></div>
                        <div class="col-md-12 table-responsive" id="invoice_temp" style="max-height:300px; background-color:#FFFFFF; padding:0;">

                        </div><!-- end of table div -->
                    </div><!-- end of form row 6 -->
                    </br>
                    <div class="row" id="servicetemp" style="display:none;">
                        <div class="text-center" id="response" style="display:none;"></div>
                        <div class="col-md-12 table-responsive" id="service_temp" style="max-height:300px; background-color:#FFFFFF; padding:0;">

                        </div><!-- end of table div -->
                    </div><!-- end of form row 6 -->
                    <br />
                    <div class="row" id="productpay">
                        <div class="col-md-12">
                        <table class="table table-bordered">
                    	<tr>
                        	<th width="14%">Gross Amount</th>
                            <td width="20%"><input type="text" name="gross_amount" id="gross_amount" class="form-control" readonly="readonly" value="" /></td>
                        	<th width="14%">Transport</th>
                            <td width="20%"><input type="number" name="transport" id="transport" class="form-control" autocomplete="off" onkeyup="calcTransport(this.value);" /></td>
                        	<th width="14%">Round Off</th>
                            <td width="15%"><input type="text" name="round" id="round" class="form-control" readonly="readonly" value="" /></td>
                        </tr>
                      
                    	<tr>
                        	<th>Total Amount</th>
                            <td><input type="text" name="total_amount" id="total_amount" class="form-control" readonly="readonly" value="" /></td>
                        	<th style="display: none;">Advance</th>
                            <td style="display: none;"><input type="text" name="advance" id="advance" class="form-control" readonly="readonly"/></td>
                        	<th colspan="2" style="text-align:center; display: none">
                            	<label class="checkbox-inline"><input type="checkbox" name="check_advance" id="check_advance" value="1" disabled="disabled" />Use Advance</label>
                            </th>
                            <td align="center" style="vertical-align:middle;" colspan="6">
                            	<input type="submit" name="save_performa_invoice" id="savebutton" value="Save &amp; Print" class="btn btn-success btn-sm" />
                            </td>
                        </tr>
                    </table>
                        </div>
                    </div><!-- end of form row 7 -->
                    <div class="row" id="servicepay" style="display:none;">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="14%">Gross Amount</th>
                                    <td width="20%"><input type="text" name="sgross_amount" id="sgross_amount" class="form-control" readonly="readonly" value="" /></td>
                                    <th>Total Amount</th>
                                    <td><input type="text" name="stotal_amount" id="stotal_amount" class="form-control" readonly="readonly" value="" /></td>
                                    <th width="14%">Round Off</th>
                                    <td width="15%"><input type="text" name="sround" id="sround" class="form-control" readonly="readonly" value="" /></td>
                                </tr>
                                <tr>
                                    <td align="center" style="vertical-align:middle;" colspan="6">
                                        <input type="submit" name="service_invoice" id="serbutton" value="Save &amp; Print" class="btn btn-success btn-sm" />
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div><!-- end of form row 8 -->

                    </form>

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
    </div>
    
</section>
<script>

</script>