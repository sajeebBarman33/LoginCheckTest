<?php
$master = $observation['master'][0];
$ib_observation = $observation['ib_observation'];


?>
<form method="POST" action="<?php echo base_url();?>inspection/ib_observation/ib_inspection_update" enctype="multipart/form-data" >
    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
    <input type="hidden" name="insp_id" value="<?php echo $master['insp_id']; ?>" />    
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
                    <h4>INSPECTION UPDATE FORM</h4>
                </div>
            </div>		


            <div class="row-fluid">

                <div class="col-md-3">
                    <div class="widget panel-primary">
                        <div class="widget-title">
                            <h4>SHOP ORDER</h4>
                        </div>
                        <div class="panel-body">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Shop Order No" name="shop_order_no" id="shop_order_no" value="<?php echo $master['shop_order_no']; ?>" required>
                                <div class="input-group-btn">
                                    <a href="#" class="btn btn-default" id="shop_order_search"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer" id="shop_order_dtls">
                            <table class="table">
                                <tbody>
                                    <tr><td><input name="order_id" value="<?php echo $master['order_id']; ?>" type="hidden">
                                            <strong>ORDER ID</strong>
                                        </td>
                                        <td><?php echo $master['order_id']; ?></td>
                                    </tr>
                                    
                                    <tr>
                                        <td><strong>CUSTOMER</strong></td>
                                        <td><?php echo $master['cust_name']; ?></td>
                                    </tr>
                                   
                                    <tr>
                                        <td><strong>PO</strong></td>
                                        <td><?php echo $master['cust_po_no']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>LAST</strong></td>
                                        <td><?php echo $master['last']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>APEX SALES PART</strong></td>
                                        <td><?php echo $master['apex_sales_part']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>CUST ITEM NO</strong></td>
                                        <td><?php echo $master['cust_item_no']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>UPPER LEATHER 1</strong></td>
                                        <td><?php echo $master['upper_leather_1']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>LINING</strong></td>
                                        <td><?php echo $master['lining']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>CD DATE</strong></td>
                                        <td><?php echo date('Y-M-d',strtotime($master['cd_date'])); ?></td>
                                    </tr><tr></tr>
                                    <tr>
                                        <td><strong>PD DATE</strong></td>
                                        <td><?php echo $master['insp_id']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>QUANTITY</strong></td>
                                        <td><?php echo $master['totalqty']; ?></td>
                                    </tr>
                                    </tbody></table>
                        </div>
                    </div>
                </div>

                <div class="col-md-9" id="check_area" >
                    <div class="widget">
                        
                            <table class="table table-bordered">
                                <tr class="vcenter center alert alert-info">
                                    <td>Date<input type="text" name="insp_date" class="datepicker input-medium" value="<?php echo date("Y-m-d",strtotime($master['insp_date']))?>"></td>
                                    <td>Quantity <input type="number" step="any" name="insp_qty" class="input-small" value="<?php echo $master['insp_qty']?>"></td>
                                </tr>
                            </table>
                            <table width="100%" class="table">
                                <thead>
                                </thead>
                                <tbody>    
                                    <?php foreach ($ib_observation as $list): ?>
                                        <tr class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
                                            <td><span class='badge'>
                                                        <input type="hidden" name="sl[]" value="<?php echo $list['sl']; ?>">
                                                   <?php echo $list['sl']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <input type="hidden" name="checking_area_<?php echo $list['sl']; ?>" value="<?php echo $list['checking_area']; ?>">
                                                <?php echo $list['checking_area']; ?>
                                            </td>
                                            <td>
                                                <select class='ib_obs_status' name="status_<?php echo $list['sl']; ?>">
                                                    <option value="OK">OK</option>
                                                    <option value="NOT OK" <?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT OK</option>
                                                    <option value="N/A" <?php if($list['status']=='N/A') echo "selected"; ?>>N/A</option>
                                                </select>
                                            </td>
                                            <td><input type="text" name="remarks_<?php echo $list['sl']; ?>" value="<?php echo $list['remarks']; ?>"></td>
                                            <td>
                                                <?php $path = base_url() . $list["file_path"]; 
                                                 if(trim($list["file_path"])!=""){
                                                     echo '<a href="'.$path.'">Link File</a>';
                                                 }
                                                ?>
                                                <input type="hidden" name="file_path_<?php echo $list['sl']; ?>" value="<?php echo trim($list["file_path"]);?>">
                                                <input type="file" name="File_<?php echo $list['sl']; ?>"></td>
                                        </tr>
                                    <?php endforeach; ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
