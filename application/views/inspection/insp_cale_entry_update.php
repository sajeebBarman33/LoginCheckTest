<!--
View 	: Calendar Event Entry
author 	: Mojjammal Shah
create	: 25-10-2016 
-->
<div class="sidebar">
    <ul>
        <li><a href="#"><img alt="" src="<?php echo base_url(); ?>images/dashboard24x24.png" title="Dashboard"></a></li>
        <li><a href="#"><img alt="" src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>		
    </ul>
</div>

<div class="main-area">	
    <div class="table-content">
        <div class="headerbar">
            <div style="padding:1px;">
                <h4>Calender Event List</h4>
            </div>
        </div>		
        
        <div class="row-fluid">
            <div style="width: 50%; margin: 10px auto;">
			<div class=" panel panel-primary"  style="border:1px solid #dddddd;">
                <div class=" padded table-responsive">
					<form method="POST" action="<?php echo base_url(); ?>inspection/insp_cale/cale_event_update" enctype="multipart/form-data" >
					<?php foreach ($cal_event_list as $list): ?>
					<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
					<input type="hidden"  name="event_id" value="<?php echo $list['id']; ?>"/>
					
                    <table class="table table-datatable table-bordered table-condensed table-striped table-hover table-heading" id="datatable-1">
                        <tbody>
                            <tr>
                                <th>Shop Order No</th>
								<td><?php echo $list['shop_order_no']; ?></td>
							</tr>
							<tr>
                                <th>Order ID</th>
								<td><?php echo $list['order_id']; ?></td>
							</tr>
							<tr>
                                <th>Customer</th>
								<td><?php echo $list['cust_name']; ?></td>
							</tr>
							<tr>
								<th>Customer Code</th>
								<td><?php echo $list['cust_code']; ?></td>
							</tr>
							<tr>
                                <th>Customer PO</th>
								<td><?php echo $list['cust_po_no']; ?></td>
							</tr>
							<tr>
                                <th>Total Qty</th>
								<td><?php echo $list['totalqty']; ?></td>
							</tr>
							<tr>
                                <th>Offer Qty</th>
								<td><input TYPE="text" name="obs_qty" id="obs_qty" class="form-control" value="<?php echo $list['ob_qty']; ?>"></td>
							</tr>
							<tr>
                                <th>Event Start Date</th>
								<td><input TYPE="text" name="event_date" id="event_date" class="form-control datepicker" value="<?php echo $list['insp_date']; ?>"></td>
							</tr>
							<tr>
                                <th>Event End Date</th>
								<td><input TYPE="text" name="insp_date_end" id="insp_date_end" class="form-control datepicker" value="<?php echo $list['insp_date_end']; ?>"></td>
							</tr>
							<tr>
                                <th>Action</th>
								<td><Button type="Submit" class="btn btn-success" id="Save">Update</button></td>
							</tr>
                        </tbody>
                    </table>
					<?php endforeach; ?>
					</form>
                </div>
			</div>
            </div>
        </div>
        </div>
        </div>
