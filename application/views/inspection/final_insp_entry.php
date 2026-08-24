<!--
View 	: Inline customer's INSPECTION 
author 	:Abid & Mojjammal
create	: 19 04 2016
-->
<style>
/*
.modal-dialog, .modal-content {
	
height: 90%;
}

.modal-body {
	 100% = dialog height, 120px = header + footer 
	max-height: calc(100% - 50px);
	overflow-y: scroll;
} */
</style>
<!--
<div class="modal fade" id="customer_shop_order_list">
	<div class="modal-header">
		<h3>
			<span id="cust_name"></span> Shop Orders
		</h3>
	</div>
	<div class="modal-body" id="shop_order_list"></div>
</div>
-->
<div style="display: none;" id="customer_shop_order_list">
	<div id="shop_order_list">
	</div>
</div>

<form method="POST"
	action="<?php echo base_url(); ?>inspection/final_insp/final_insp_save"
	enctype="multipart/form-data">
	<input type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="<?php echo base_url(); ?>images/dashboard24x24.png"
					title="Dashboard"></a></li>
			<li><a href="#" id="search_dialog"><i class="fa fa-search fa-2x"></i></a></li>
			<li><a id="aa"><button type="submit" value="Save">
						<i class="fa fa-save fa-2x"></i>
					</button></a></li>
		</ul>
	</div>
	
	<!-- Search Criteria  -->
	<div id="shop_order_search_criteria" style="display: none;">
							<input class="chkbox" type="checkbox" name="aa" id="aa" value="1">
							Customer <select class="form-control" id="cust_code" size="5"
								multiple="multiple" tabindex="1">
                                <?php foreach ($customers as $cust): ?>
                                    <option
									value="<?php echo $cust['cust_code']; ?>"><?php echo $cust['cust_name']; ?></option>
                                <?php endforeach; ?>
                            </select> <input class="chkbox"
								type="checkbox" name="bb" id="bb" value="1"> CD Date
							<div class="input-group">
								<input type="text" class=" input-small datepicker"
									placeholder="CD Date From" name="cd_date_from"
									id="cd_date_from"> &nbsp; to &nbsp; <input type="text"
									class=" input-small datepicker" placeholder="CD Date To"
									name="cd_date_to" id="cd_date_to">
							</div>
							<input class="chkbox" type="checkbox" name="cc" id="cc" value="1">
							PO No
							<div class="input-group">
								<input type="text" class="input-large" placeholder="PO No"
									name="po_no" id="po_no">
							</div>
							<input class="chkbox" type="checkbox" name="dd" id="dd" value="1">
							Customer Article
							<div class="input-group">
								<input type="text" class="input-large"
									placeholder="Customer Article" name="cust_article"
									id="cust_article">
							</div>
							<input class="chkbox" type="checkbox" name="ee" id="ee" value="1">
							Shop Order
							<div class="input-group">
								<input type="text" class="input-large" placeholder="Shop Order"
									name="shop_order" id="shop_order">
							</div>
							<input class="chkbox" type="checkbox" name="ff" id="ff" value="1">
							Sales Part
							<div class="input-group">
								<input type="text" class="input-large" placeholder="Sales Part"
									name="sales_part" id="sales_part">
								
							</div>
						</div>
	<!-- Search Criteria End -->
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding: 1px;">
					<h4>FINAL INSPECTION ENTRY FORM</h4>
				</div>
			</div>
			<div class="row-fluid">
				<div class="col-md-4">
					<div class="widget panel-primary">
						<div class="widget-title">
							<h4>SHOP ORDER</h4>
						</div>
						<div class="panel-body"  id="selected_shop_order">SHOP ORDER
							DETAILS</div>
					</div>
				</div>
				<div class="col-md-8 hidden" id="check_area">
					<div class="widget ">
						<div class="widget-title">Details Entry Form</div>
						<div class="padded">
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li role="presentation" class="active"><a href="#Basic"
										aria-controls="Basic" role="tab" data-toggle="tab">Basic</a></li>
									<li role="presentation"><a href="#Material"
										aria-controls="Material" role="tab" data-toggle="tab">Material</a></li>
									<li role="presentation"><a href="#Workmanship"
										aria-controls="Workmanship" role="tab" data-toggle="tab">Workmanship</a></li>
									<li role="presentation"><a href="#Result"
										aria-controls="Result" role="tab" data-toggle="tab">Result</a></li>
									<li role="presentation"><a href="#Payment"
										aria-controls="Payment" role="tab" data-toggle="tab">Payment</a></li>
								</ul>
								<div class="tab-content">
									<div role="tabpanel" class="tab-pane active" id="Basic">
										<table class="table table-bordered">
											<tr class="vcenter center">
												<td>Inspect By 
													</td><td>
														<select name="insp_by" id="insp_by"
													class="input-large" required="required">
														<option value=""></option>
														<option value="1ST">1st Party</option>
														<option value="3RD">3rd Party</option>
												</select>
												</td>
												<td>Insp Name
												</td><td>
													<div id="insp_by_first" style="display: none;">
														<select id="insp_by_dtls" name="insp_by_dtls_first"
															class="input-large">
															<option value=""></option>
															<?php foreach ($ins_party as $party): ?>
																<option value="<?php echo $party['insd_cust']; ?>"><?php echo $party['insd_cust']; ?></option>
															<?php endforeach; ?>
														</select>
													</div>
													<div id="insp_by_third" style="display: none;">
														<select id="insp_by_dtls" name="insp_by_dtls_third"
															class="input-large">
															<option value=""></option>
															<?php foreach ($third_party as $party): ?>
																<option value="<?php echo $party['details']; ?>"><?php echo $party['details']; ?></option>
															<?php endforeach; ?>
														</select>
													</div>
												</td>
												<td>Insp No.</td><td> <select name="insp_no" class="input-mini">
														<option value="1ST">1ST</option>
														<option value="2ND">2ND</option>
														<option value="3RD">3RD</option>
														<option value="4TH">4TH</option>
												</select>
												</td>


											</tr>
											<tr>
												<td>Insp. Date</td><td><input type="text" name="insp_date"
													class="datepicker input-small form-control"></td>
												<td>Inspected Sam Qty</td><td><input type="text" id="insp_qty"
													name="insp_qty" class="input-mini"></td>
												<td>Insp. Quantity</td><td><input type="text" name="insp_sample_qty"
													class="input-mini"></td>
											</tr>
											<tr>
												<td>Report No</td><td><input type="text" name="report_no"
													class="input-large"></td>
												<td>Report File</td><td><input type="file" name="report"></td>
												<td>Draft Inv No.</td><td><input type="text" name="draft_inv" class="form-control input-small">

												<input type="hidden" name="insp_end_date"
													class="datepicker input-medium">
												</td>
												
											</tr>
										</table>
										<table class="table table-bordered">
											<tr>
												<td>AQL <input name="aql" type="number" class="input-mini"></td>
												<td>Critical <input name="aql_crtical" id="aql_crtical"
													type="number" class="input-mini"></td>
												<td>Major<input name="aql_major" id="aql_major"
													type="number" class="input-mini"></td>
												<td>Minor<input name="aql_minor" id="aql_minor"
													type="number" class="input-mini"></td>
											</tr>
											<tr>
												<td class="alert alert-success">Result total</td>
												<td>Critical <input name="rslt_critical" id="rslt_critical"
													type="number" class="input-mini"></td>
												<td>Major<input name="rslt_major" id="rslt_major"
													type="number" class="input-mini"></td>
												<td>Minor<input name="rslt_minor" id="rslt_minor"
													type="number" class="input-mini"></td>
											</tr>
										</table>
									</div>
									<div role="tabpanel" class="tab-pane " id="Material">
										<table class="table table-condensed" id="material_check">
											<thead>
												<tr class="alert alert-info">
													<th>Material Check Area</th>
													<th>CRITICAL</th>
													<th>MAJOR</th>
													<th>MINOR</th>
													<th colspan="2">BROWSE</th>
												</tr>
												<tr>
													<th><select id="m_check_area" class="select2">
															<option value=""></option>
                                                            <?php foreach ($material_chk_area as $m_list): ?>
                                                                <option
																value="<?php echo $m_list["material_checking_area"]; ?>">
                                                                    <?php echo $m_list["material_checking_area"]; ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                            <!--  END material_chk_area -->
													</select></th>
													<th><input type="number" class="input-mini" id="m_critical"
														value="0"></th>
													<th><input type="number" class="input-mini" id="m_major"
														value="0"></th>
													<th><input type="number" class="input-mini" id="m_minor"
														value="0"></th>
													<th></th>
													<th><span class="btn btn-primary" id="m_add">Add</span></th>
												</tr>
												<tr class="alert alert-info">
													<th>Material Check Area</th>
													<th>CRITICAL</th>
													<th>MAJOR</th>
													<th>MINOR</th>
													<th colspan="2">BROWSE</th>
												</tr>
											</thead>
											<tbody>
											</tbody>
											<tfoot>
												<tr class="alert alert-warning">
													<th>Total</th>
													<th><span id="tmcr"></span><input type="hidden"
														class="input-mini" id="t_m_critical" value="0"></th>
													<th><span id="tmmj"></span><input type="hidden"
														class="input-mini" id="t_m_major" value="0"></th>
													<th><span id="tmmn"></span><input type="hidden"
														class="input-mini" id="t_m_minor" value="0"></th>
													<th colspan="2"></th>
												</tr>
											</tfoot>
										</table>
									</div>
									<div role="tabpanel" class="tab-pane" id="Workmanship">
										<table class="table table-condensed active"
											id="workmanship_check">
											<thead>
												<tr class="alert alert-success">
													<th>Workmanship Check Area</th>
													<th>CRITICAL</th>
													<th>MAJOR</th>
													<th>MINOR</th>
													<th colspan="2">BROWSE</th>
												</tr>
												<tr>
													<th><select id="w_check_area"  class="select2">
															<option value=""></option>
                                                            <?php foreach ($Workmanship_chk_area as $m_list): ?>
                                                                <option
																value="<?php echo $m_list["Workmanship_checking_area"]; ?>">
                                                                    <?php echo $m_list["Workmanship_checking_area"]; ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                            <!--  END material_chk_area -->
													</select></th>
													<th><input type="number" class="input-mini" id="w_critical"
														value="0"></th>
													<th><input type="number" class="input-mini" id="w_major"
														value="0"></th>
													<th><input type="number" class="input-mini" id="w_minor"
														value="0"></th>
													<th></th>
													<th></th>
													<th><span class="btn btn-primary" id="w_add">Add</span></th>
												</tr>
												<tr class="alert alert-success">
													<th>Workmanship Check Area</th>
													<th>CRITICAL</th>
													<th>MAJOR</th>
													<th>MINOR</th>
													<th colspan="2">BROWSE</th>
												</tr>
											</thead>
											<tbody>

											</tbody>
											<tfoot>
												<tr class="alert alert-warning">
													<th>Total</th>
													<th><span id="twcr"></span><input type="hidden"
														class="input-mini" id="t_w_critical" value="0"></th>
													<th><span id="twmj"></span><input type="hidden"
														class="input-mini" id="t_w_major" value="0"></th>
													<th><span id="twmn"></span><input type="hidden"
														class="input-mini" id="t_w_minor" value="0"></th>
													<th colspan="2"></th>
												</tr>
											</tfoot>
										</table>
									</div>
									<div role="tabpanel" class="tab-pane" id="Result">
										Inspection Result <select name="insp_result">
											<option>PASS</option>
											<option>FAIL</option>
											<!-- <option>PENDING/RE-INSPECTION</option>
											<option>REJECT</option> -->
										</select>
										<textarea class="form-control" name="insp_remarks" rows="6"
											placeholder="Remarks"></textarea>
									</div>
									<div role="tabpanel" class="tab-pane" id="Payment">
										<label>	Inspection Charge</label>
										 <select name="insp_charge">
											<option>Non Payable</option>
											<option>Payable</option>
										</select>
										<label>	Invoice No.</label>
										  <input type="text" name="inv_no">
										  <label>Invoice Amount</label>
										  <input type="number" name="inv_amount">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>