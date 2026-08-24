<form method="POST" action="ib_inspection_save" enctype="multipart/form-data" >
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
                    <h4>INSPECTION ENTRY FORM</h4>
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
                                <input type="text" class="form-control" placeholder="Shop Order No" name="shop_order_no" id="shop_order_no" required>
                                <input type="hidden" name="order_id" id="order_id">
                                <div class="input-group-btn">
                                    <a href="#" class="btn btn-default" id="shop_order_search"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer" id="shop_order_dtls">
                            SHOP ORDER DETAILS
                        </div>
                    </div>
                </div>

                <div class="col-md-9 hidden" id="check_area" >
                    <div class="widget">
                        
                            <table class="table table-bordered">
                                <tr class="vcenter center alert alert-info">
                                    
                                    <td>Date<input type="text" name="insp_date" class="datepicker input-medium"></td>
                                    <td>Insp. Qty <input type="number" name="insp_qty" class="input-mini"></td>
                                </tr>
                            </table>
                            <table width="100%" class="table">
                                <thead>
                                </thead>
                                <tbody>    
                                    <?php foreach ($check_list as $list): ?>
                                        <tr>
                                            <td><span class='badge'>
                                                        <input type="hidden" name="sl[]" value="<?php echo $list->sl; ?>">
                                                    <?php echo $list->sl; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <input type="hidden" name="checking_area_<?php echo $list->sl; ?>" value="<?php echo $list->checking_area; ?>">
                                                <?php echo $list->checking_area; ?>
                                            </td>
                                            <td>
                                                <select class='ib_obs_status' name="status_<?php echo $list->sl; ?>">
                                                    <option value="OK">OK</option>
                                                    <option value="NOT OK">NOT OK</option>
                                                    <option value="N/A">N/A</option>
                                                </select>
                                            </td>
                                            <td><input type="text" name="remarks_<?php echo $list->sl; ?>"></td>
                                            <td><input type="file" name="File_<?php echo $list->sl; ?>"></td>
                                        </tr>
                                    <?php endforeach; ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
