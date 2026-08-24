<!--- 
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
		<div class="col-md-12" style="margin: 20px 0 0 0;">
            <div class=" panel panel-primary" style="border:1px solid #dddddd;">
				<div class="widget-title">
					<h4 style="margin: 10px; text-align: center;">SHOP ORDER LIST</h4>
				</div>
                <div class=" padded table-responsive">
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
                                <!-- <th>User</th> -->

                            </tr>
                        </thead>
                        <tbody>
                            <?php
//echo "<pre>";
//print_r($cale_event_ord_list);
//echo "</pre>";
							foreach ($cale_event_ord_list as $list): ?>
                                <tr>
                                    <!-- <td><?php //echo $list['id']; ?></td> -->
                                    <td><?php echo $list['shop_order_no']; ?></td>
                                    <td><?php echo $list['order_id']; ?></td>
                                    <td><?php echo $list['cust_name']; ?></td>
                                    <td><?php echo $list['cust_code']; ?></td>
                                    <td><?php echo $list['cust_po_no']; ?></td>
                                    <td><?php echo $list['totalqty']; ?></td>
                                    <td><?php echo $list['ob_qty']; ?></td>
                                    <td><?php echo $list['insp_date']; ?></td>
                                    <!-- <td><?php //echo $list['user_id']; ?></td> -->
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>