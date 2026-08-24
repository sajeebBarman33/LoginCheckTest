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
                    <table class="table table-datatable table-bordered table-condensed table-striped table-hover table-heading" id="datatable-1">
                        <thead>
                            <tr>
                                <!-- <th>Event ID</th> -->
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
                                    <!-- <td><?php //echo $list['id']; ?></td> -->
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
        </div></div></div>