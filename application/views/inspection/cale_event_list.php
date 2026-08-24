<!-- 
View 	: Calendar Event Entry.
author 	: M.S. Mojjammal Hoque
create	: 25-10-2016 
-->
<div class="sidebar">
    <ul>
        <li><a href="#"><img alt="" src="<?php echo base_url(); ?>images/dashboard24x24.png" title="Dashboard"></a></li>
        <li><a href="#"><img alt="" src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>
		<li><a href="<?php echo base_url(); ?>inspection/insp_cale/insp_events_cale" class="btn btn-primary"><i class="fa fa-reply"></i> Back</a></li>
    </ul>
</div>
<form method="POST" action="<?php echo base_url(); ?>inspection/insp_cale/cale_event_alldt_update" enctype="multipart/form-data" >
<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<div class="main-area">	
    <div class="table-content">
        <div class="headerbar">
            <div style="padding:1px;">
                <h4>Calender Event List</h4>
            </div>
        </div>		
        <div class="row-fluid">
            <div class=" panel panel-primary" style="border:1px solid #dddddd;">
                <div class="padded table-responsive">
				<button type="Button" id="date_update_window_show" class="btn btn-info"><i class="fa fa-edit"></i></button>
                    <table class="table table-datatable table-bordered table-condensed table-striped table-hover table-heading" >
                        <thead>
                            <tr>
                                <th><input type="checkbox" name="select-all" id="select-all" /> Select ID</th>
                                <th>Shop Order No</th>
                                <th>Order ID</th>
                                <th>Customer</th>
								<th>Customer Code</th>
                                <th>Customer PO</th>
                                <th>Total Qty</th>
                                <th>Offer Qty</th>
                                <th>Event Date</th>
                                <th>Event End</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cal_event_list as $list): ?>
                                <tr <?php if ($list['totalqty'] != $list['ob_qty']) {echo 'style="color: red;"';} ?>>
                                    <td><input type="checkbox" name="selectMe[]" class="selectMe" value="<?php echo $list['id']; ?>"> &nbsp; <?php echo $list['id']; ?></td>
                                    <td><?php echo $list['shop_order_no']; ?></td>
                                    <td><?php echo $list['order_id']; ?></td>
                                    <td><?php echo $list['cust_name']; ?></td>
                                    <td><?php echo $list['cust_code']; ?></td>
                                    <td><?php echo $list['cust_po_no']; ?></td>
                                    <td><?php echo $list['totalqty']; ?></td>
                                    <td><?php echo $list['ob_qty']; ?></td>
                                    <td><?php echo $list['insp_date']; ?></td>
                                    <td><?php echo $list['insp_date_end']; ?></td>
                                    <td>
                                    	<a href="<?php echo base_url(); ?>inspection/insp_cale/cal_event_update_form/event_id/<?php echo $list['id']; ?>" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                                    	<a href="<?php echo base_url(); ?>inspection/insp_cale/cale_event_update_remove/event_id/<?php echo $list['id']; ?>" class="btn btn-danger"><i class="fa fa-trash-o fa-lg"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
	</div>
</div>

<div class="modal fade" id="date_update_modal" tabindex="-1" style="width:536px; overflow-y: auto; background: none; height: 290px;">
	<div class="modal-dialog" role="document" style="width:526px;">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Event Date Update</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				Start Date
				<input type="text" class="from-control datepicker" name="start_date">
				</br>
				End Date
				<input type="text" class="from-control datepicker" name="end_date">
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary">Update Date</button>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

</form>