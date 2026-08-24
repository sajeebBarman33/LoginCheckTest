<!--- 
View 	: Calendar Event Entry
author 	: Mojjammal Shah
create	: 25-10-2016 
-->
<style>
    .modal-dialog,
    .modal-content {
        /* 80% of window height */
        height: 90%;
    }

    .modal-body {
        /* 100% = dialog height, 120px = header + footer */
        max-height: calc(100% - 50px);
        overflow-y: scroll;
    }
</style>
<div class="modal fade" id="customer_shop_order_list">
    <div class="modal-header">
        <h3>Shop Orders for<br/><span id="cust_name"></span></h3>
    </div>
    <div class="modal-body" id="shop_order_list">
    </div>
</div>

<form method="POST" action="<?php echo base_url(); ?>inspection/insp_cale/cale_event_save" enctype="multipart/form-data" >
    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
    <div class="sidebar">
        <ul>
            <li><a href="#"><img alt="" src="<?php echo base_url(); ?>images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="#"><img alt="" src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>		
           <li><a id="aa" ><button type="submit" value="Save"><i class="fa fa-save fa-2x"></i></button></a></li>
                
                    
                
            
        </ul>
    </div>

    <div class="main-area">	
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>CALENDAR EVENT ENTRY FORM</h4>
                </div>
            </div>

            <div class="row-fluid">
                <div class="col-md-3">
                    <div class="widget panel-primary">
                        <div class="widget-title">
                            <h4>SEARCH SHOP ORDER</h4>
                        </div>
                        <div class="panel-body">
                            Customer
                            <select class="form-control" id="cust_code">
                                <?php foreach ($customers as $cust): ?>
                                    <option value="<?php echo $cust['cust_code']; ?>"><?php echo $cust['cust_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            CD Date
                            <div class="input-group">
                                <input type="text" class="input-small datepicker" placeholder="CD Date From" name="cd_date_from" id="cd_date_from">
                                <input type="text" class=" input-small datepicker" placeholder="CD Date To" name="cd_date_to" id="cd_date_to">
                            </div>
							PO Date
                            <div class="input-group">
                                <input type="text" class="input-small datepicker" placeholder="PO Date From" name="po_date_from" id="po_date_from">
                                <input type="text" class=" input-small datepicker" placeholder="PO Date To" name="po_date_to" id="po_date_to">
                                <div class="input-group-btn">
                                    <a href="#" class="btn btn-default" id="shop_orders_search"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>

                <div class="col-md-9 hidden" id="check_area" >
                    <div class="widget ">
                        <div class="widget-title">
                            Details Entry
                        </div>
                        <div class="padded">
                            <div>
                                <div class="tab-content">
                                    <div class="panel-footer" id="selected_shop_order">
										SHOP ORDER DETAILS
									</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div></div></div></div></form>
