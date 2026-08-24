<!--- 
View 	: Inline customer's INSPECTION 
author 	:Abid
create	: 19 04 2016 
-->
<style>
    .modal-dialog,
    .modal-content {
        /* 80% of window height */
        height: 90%;
    }

    .modal-body {
        /* 100% = dialog height, 120px = header + footer */
        max-height: calc(100% - 120px);
        overflow-y: scroll;
    }
</style>
<div class="modal fade" id="customer_shop_order_list">
    <div class="modal-header">
        <h3><span id="cust_name"></span> Shop Orders</h3>
    </div>
    <div class="modal-body" id="shop_order_list">
    </div>
</div>

<form method="POST" action="<?php echo base_url(); ?>inspection/customer/inline_insp_save" enctype="multipart/form-data" >
    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="<?php echo base_url(); ?>images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home.php?m=im_search"><img alt="" src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>		
            <button type="submit" value="Save">
                <li>
                    <a id="aa" ><i class="fa fa-save fa-2x"></i></a>
                </li>
            </button>
        </ul>
    </div>

    <div class="main-area">	
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>IN-LINE CUSTOMER INSPECTION ENTRY FORM</h4>
                </div>
            </div>

            <div class="row-fluid">
                <div class="col-md-3">
                    <div class="widget panel-primary">
                        <div class="widget-title">
                            <h4>SHOP ORDER</h4>
                        </div>
                        <div class="panel-body">
                            Customer
                            <select class="form-control" placeholder="Select Customer" id="cust_code">
                                <?php foreach ($customers as $cust): ?>
                                    <option value="<?php echo $cust['cust_code']; ?>"><?php echo $cust['cust_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            CD Date
                            <div class="input-group">
                                <input type="text" class="input-small datepicker" placeholder="CD Date From" name="cd_date" id="cd_date" >
                                <input type="text" class="input-small datepicker" placeholder="CD Date To" name="cd_date_to" id="cd_date_to" >
                            </div>Shop Order No
							<div class="input-group">
                            
                            <input type="text" class="form-control" placeholder="Shop Order No" name="shop_order_no" id="shop_order_no" required>
                            <input type="hidden" name="order_id" id="order_id">
							<div class="input-group-btn">
                                    <a href="#" class="btn btn-default" id="search_shop_orders"><i class="fa fa-search"></i></a>
                                </div>
                        </div></div>
                        <div class="panel-footer" id="shop_order_dtls">
                            SHOP ORDER DETAILS
                        </div>
                    </div>
                </div>

                <div class="col-md-9 hidden" id="check_area" >
                    <div class="widget ">
                        <div class="widget-title">
                        </div>
                        <table width="100%">
                            <tr class="vcenter center">
                                <td> Inspect By 
                                    <select name="insp_by" class="input-medium">
                                        <option value="1ST">1st Party</option>
                                        <option value="3RD">3rd Party</option>
                                    </select>
                                </td>
                                <td>Details <input type="text" name="insp_by_dtls"></td>
                                <td>Insp No.
                                    <select name="insp_no" class="input-mini">
                                        <option value="1ST">1ST</option>
                                        <option value="2ND">2ND</option>
                                        <option value="3RD">3RD</option>
                                        <option value="4TH">4TH</option>
                                    </select>
                                </td>
                                <td>Date<input type="text" name="insp_date" class="datepicker input-medium"></td>
                                <td>Insp. Qty</br> <input type="number" name="insp_qty" id="insp_qty" class="input-mini"></td>
                                <td>Report No<input type="text" name="report_no" class="input-medium"></td><td><input type="file" name="report"></td>
                            </tr>
                        </table>
                        <table  width="100%" style="border-top: 1px solid #DDDDDD; border-bottom: 1px solid #DDDDDD;">
                            <tr>
                                <td>AQL <input name="aql" type="text" class="input-mini"></td>
                                <td>Critical <input name="aql_critical" id="aql_critical" type="number" class="input-mini"></td>
                                <td>Major<input name="aql_major" id="aql_major" type="number" class="input-mini"></td>
                                <td>Minor<input name="aql_minor" id="aql_minor" type="number" class="input-mini"></td>

                                <td class="alert alert-success">Result total </td>
                                <td>Critical <input name="rslt_critical" id="rslt_critical" type="number" class="input-mini"></td>
                                <td>Major<input name="rslt_major" id="rslt_major" type="number" class="input-mini"></td>
                                <td>Minor<input name="rslt_minor" id="rslt_minor" type="number" class="input-mini"></td>
                            </tr>
                        </table>

                        <div class="padded">
                            <div>
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">
                                    <li role="presentation" class="active"><a href="#Material" aria-controls="Material" role="tab" data-toggle="tab">Material</a></li>
                                    <li role="presentation"><a href="#Workmanship" aria-controls="Workmanship" role="tab" data-toggle="tab">Workmenship</a></li>
                                    <li role="presentation"><a href="#Result" aria-controls="Result" role="tab" data-toggle="tab">Result</a></li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active" id="Material">
                                        <table class="table table-condensed" id="material_check">
                                            <thead>
                                                <tr  class="alert alert-info">
                                                    <th>Material Check Area</th><th>CRITICAL</th><th>MAJOR</th><th>MINOR</th><th colspan="2" >BROWSE </th>
                                                </tr>
                                                <tr  >
                                                    <th>
                                                        <select id="m_check_area">
                                                            <option value="">---Select One---</option>
                                                            <?php foreach ($material_chk_area as $m_list): ?>

                                                                <option value="<?php echo $m_list["material_checking_area"]; ?>">
                                                                    <?php echo $m_list["material_checking_area"]; ?>
                                                                </option>

                                                            <?php endforeach; ?>
                                                            <!--  END material_chk_area -->

                                                        </select>
                                                    </th>
                                                    <th><input type="number" class="input-mini" id="m_critical" value="0"></th>
                                                    <th><input type="number" class="input-mini" id="m_major" value="0"></th>
                                                    <th><input type="number" class="input-mini" id="m_minor" value="0"></th>
                                                    <th></th>
                                                    <th><span class="btn btn-primary" id="m_add">Add</span></th>
                                                </tr>
                                                <tr class="alert alert-info">
                                                    <th>Material Check Area</th><th>CRITICAL</th><th>MAJOR</th><th>MINOR</th><th colspan="2" >BROWSE </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot>
                                                <tr  class="alert alert-warning">
                                                    <th>Total</th>
                                                    <th><span id="tmcr"></span><input type="hidden" class="input-mini" id="t_m_critical" value="0" ></th>
                                                    <th><span id="tmmj"></span><input type="hidden" class="input-mini" id="t_m_major" value="0" ></th>
                                                    <th><span id="tmmn"></span><input type="hidden" class="input-mini" id="t_m_minor" value="0" ></th>
                                                    <th colspan="2" ></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="Workmanship">

                                        <table class="table table-condensed active" id="workmanship_check">
                                            <thead>
                                                <tr class="alert alert-success">
                                                    <th>Workmanship Check Area</th><th>CRITICAL</th><th>MAJOR</th><th>MINOR</th><th colspan="2" >BROWSE </th>
                                                </tr>
                                                <tr>
                                                    <th>
                                                        <select id="w_check_area">
                                                            <option value="">---Select One---</option>
                                                            <?php foreach ($Workmanship_chk_area as $m_list): ?>
                                                                <option value="<?php echo $m_list["Workmanship_checking_area"]; ?>">
                                                                    <?php echo $m_list["Workmanship_checking_area"]; ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                            <!--  END material_chk_area -->
                                                        </select>
                                                    </th>
                                                    <th><input type="number" class="input-mini" id="w_critical" value="0"></th>
                                                    <th><input type="number" class="input-mini" id="w_major" value="0"></th>
                                                    <th><input type="number" class="input-mini" id="w_minor" value="0"></th>
                                                    <th></th>
                                                    <th><span class="btn btn-primary" id="w_add">Add</span></th>
                                                    <th></th>
                                                </tr>
                                                <tr class="alert alert-success">
                                                    <th>Workmanship Check Area</th><th>CRITICAL</th><th>MAJOR</th><th>MINOR</th><th colspan="2" >BROWSE </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                            <tfoot>
                                                <tr  class="alert alert-warning">
                                                    <th>Total</th>
                                                    <th><span id="twcr"></span><input type="hidden" class="input-mini" id="t_w_critical" value="0" ></th>
                                                    <th><span id="twmj"></span><input type="hidden" class="input-mini" id="t_w_major" value="0" ></th>
                                                    <th><span id="twmn"></span><input type="hidden" class="input-mini" id="t_w_minor" value="0" ></th>
                                                    <th colspan="2" ></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="Result">
                                        Inspection Result 
                                        <select name="insp_result">
                                            <option>PASS</option>
                                            <option>FAIL</option>
                                            <option>PENDING/RE-INSPECTION</option>
                                            <option>REJECT</option>    
                                        </select>
                                        <textarea class="form-control" name="insp_remarks" rows="6" placeholder="Remarks"></textarea>
                                    </div>
                            

                                </div><!---Tab Content--->

                            </div>
                        </div>
                    </div>
                </div>
