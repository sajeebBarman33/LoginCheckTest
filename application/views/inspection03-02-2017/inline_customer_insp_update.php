<!--- 
View 	: In line Customer INSPECTION 
author 	:Abid
create	: 19 04 2016 
-->
<?php
$master = $inline_inhouse['master'][0];
$material = $inline_inhouse['material'];
$workmanship = $inline_inhouse['workmanship'];
?>
<form method="POST" action="<?php echo base_url(); ?>inspection/customer/inline_insp_update" enctype="multipart/form-data" >
    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
    <input type="hidden" name="insp_id" value="<?php echo $master['insp_id']; ?>" />
    <div class="sidebar">
        <ul>
            <li><a href="<?php echo base_url(); ?>home.php?m=home"><img alt="" src="<?php echo base_url(); ?>images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="<?php echo base_url(); ?>home.php?m=im_search"><img alt="" src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>		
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
                    <h4>IN-LINE CUSTOMER INSPECTION UPDATE FORM</h4>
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
                                    <option value="<?php echo $cust['cust_code']; ?>"<?php if($master['cust_code']==$cust['cust_code']) echo "Selected";?> ><?php echo $cust['cust_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            CD Date
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" placeholder="CD Date" name="cd_date" id="cd_date">
                                <div class="input-group-btn">
                                    <a href="#" class="btn btn-default" id="search_shop_orders"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                            Shop Order No
                            <input type="text" class="form-control" placeholder="Shop Order No" name="shop_order_no" id="shop_order_no" value="<?php echo $master['shop_order_no']; ?>" required>
                        
                            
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
                                        <td><?php echo date('Y-MMM-d',strtotime($master['cd_date'])); ?></td>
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

                <div class="col-md-9 " id="check_area" >
                    <div class="widget ">
                        <div class="widget-title">
                        </div>
                        <table width="100%">
                            <tr class="vcenter center">
                                
                                               <td> Inspect By 
                                    <select name="insp_by" class="input-medium">
                                        <option value="1ST"  <?php if ($master['insp_by'] == '1ST') echo "SELECTED"; ?>>1st Party</option>
                                        <option value="3RD"  <?php if ($master['insp_by'] == '3RD') echo "SELECTED"; ?>>3rd Party</option>
                                    </select>
                                </td>
                                <td>Details <input type="text" name="insp_by_dtls" value="<?php echo $master['insp_by_dtls']; ?>"></td>
                                <td>Insp No.
                                    <select name="insp_no" class="input-medium">
                                        <option value="1ST" <?php if ($master['insp_no'] == '1ST') echo "SELECTED"; ?> >1ST</option>
                                        <option value="2ND" <?php if ($master['insp_no'] == '2ND') echo "SELECTED"; ?> >2ND</option>
                                        <option value="3RD" <?php if ($master['insp_no'] == '3RD') echo "SELECTED"; ?> >3RD</option>
                                        <option value="4TH" <?php if ($master['insp_no'] == '4TH') echo "SELECTED"; ?> >4TH</option>
                                    </select>
                                </td>
                 
                                
                                
                                <td>Date<input type="text" name="insp_date"  value="<?php echo date("Y-m-d", strtotime($master['insp_date'])); ?>" class="datepicker input-medium"></td>
                                <td>Quantity</br> <input type="number" name="insp_qty"  value="<?php echo $master['insp_qty']; ?>" class="input-mini"></td>
                                <td>Report No<input type="text" name="report_no"  value="<?php echo $master['qc_name']; ?>" class="input-medium"></td>
                                <td><input type="hidden" name="report_path" value="<?php echo $master['report_path']; ?>">
                                    <?php
                                    if ($master['report_path'] != ""):
                                        echo '<a href="' . base_url() . $master["report_path"] . '" target="_blank">Report Link</a>';
                                    endif;
                                    ?>
                                    <input type="file" name="report">
                                </td>
                            </tr>
                        </table>
                        <table  width="100%" style="border-top: 1px solid #DDDDDD; border-bottom: 1px solid #DDDDDD;">
                            <tr>
                                <td>AQL <input name="aql" type="text" value="<?php echo round($master['aql'], 2); ?>" class="input-mini"></td>
                                <td>Critical <input name="aql_critical" value="<?php echo round($master['aql_critical'], 2); ?>" id="aql_critical" type="number" class="input-mini"></td>
                                <td>Major<input name="aql_major" value="<?php echo round($master['aql_major'], 2); ?>" id="aql_major" type="number" class="input-mini"></td>
                                <td>Minor<input name="aql_minor" value="<?php echo round($master['aql_minor'], 2); ?>" id="aql_minor" type="number" class="input-mini"></td>

                                <td class="alert alert-success">Result total </td>
                                <td>Critical <input name="rslt_critical" value="<?php echo $master['rslt_critical']; ?>" id="rslt_critical" type="number" class="input-mini"></td>
                                <td>Major<input name="rslt_major"  value="<?php echo $master['rslt_major']; ?>" id="rslt_major" type="number" class="input-mini"></td>
                                <td>Minor<input name="rslt_minor" value="<?php echo $master['rslt_minor']; ?>" id="rslt_minor" type="number" class="input-mini"></td>
                            </tr>
                        </table>

                        <div class="padded">

                            <div >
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

                                                <?php
                                                $m_row = 1000;
                                                $mt_cric = 0;
                                                $mt_maj = 0;
                                                $mt_min = 0;
                                                foreach ($material as $m):

                                                    $path = base_url() . $m["file_path"];

                                                    $row = '<tr class="alert alert-success" id="row_' . $m_row . '">';
                                                    $row .= '<td>' . $m["checking_area"] . '<input name="m_check_area' . $m_row . '" class="mcl_area" type="hidden" value="' . $m["checking_area"] . '"></td>';
                                                    $row .= '<td>' . $m["critical"] . '<input name="m_critical' . $m_row . '" class="m_critical" type="hidden" value="' . $m["critical"] . '"></td>';
                                                    $row .= '<td>' . $m["major"] . '<input name="m_major' . $m_row . '" class="m_major" type="hidden" value="' . $m["major"] . '"></td>';
                                                    $row .= '<td>' . $m["minor"] . '<input name="m_minor' . $m_row . '" class="m_minor" type="hidden" value="' . $m["minor"] . '"></td>';



                                                    $row .= '<td id="file_' . $m_row . '">' . ($m["file_path"] == "" ? "" : "<a href=" . $path . " >Linked file</a>" ) . '<input type="hidden" name="m_file_path' . $m_row . '" value="' . $m["file_path"] . '"></td>';

                                                    $row .= '<td><input type="hidden" name="m_sl[]" value="' . $m_row . '"><span class="btn btn-mini m_del btn-danger" id="' . $m_row . '"><i class="fa fa-trash"></i></span></td>';
                                                    $row .= '</tr>';
                                                    echo $row;
                                                    $mt_cric+=$m["critical"];
                                                    $mt_maj+=$m["major"];
                                                    $mt_min+=$m["minor"];
                                                    $m_row++;
                                                endforeach;
                                                ?>
                                            </tbody>
                                            <tfoot>
                                                <tr class = "alert alert-warning">
                                                    <th>Total</th>
                                                    <th><span id = "tmcr"><?php echo $mt_cric; ?></span><input type = "hidden" class = "input-mini" id = "t_m_critical" value = "<?php echo $mt_cric; ?>" ></th>
                                                    <th><span id = "tmmj"><?php echo $mt_maj; ?></span><input type = "hidden" class = "input-mini" id = "t_m_major" value = "<?php echo $mt_maj; ?>" ></th>
                                                    <th><span id = "tmmn"><?php echo $mt_min; ?></span><input type = "hidden" class = "input-mini" id = "t_m_minor" value = "<?php echo $mt_min; ?>" ></th>
                                                    <th colspan = "2" ></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div role = "tabpanel" class = "tab-pane" id = "Workmanship">

                                        <table class = "table table-condensed active" id = "workmanship_check">
                                            <thead>
                                                <tr class = "alert alert-success">
                                                    <th>Workmanship Check Area</th><th>CRITICAL</th><th>MAJOR</th><th>MINOR</th><th colspan = "2" >BROWSE </th>
                                                </tr>
                                                <tr>
                                                    <th>
                                                        <select id = "w_check_area">
                                                            <option value = ""> ---Select One---</option>
                                                            <?php foreach ($Workmanship_chk_area as $m_list):
                                                                ?>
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
                                                </tr>
                                                <tr class="alert alert-success">
                                                    <th>Workmanship Check Area</th><th>CRITICAL</th><th>MAJOR</th><th>MINOR</th><th colspan="2" >BROWSE </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $wt_cric = 0;
                                                $wt_maj = 0;
                                                $wt_min = 0;

                                                foreach ($workmanship as $w):
                                                    $path = base_url() . $w["file_path"];

                                                    $row = '<tr class="alert alert-primary" id="row_' . $m_row . '">';
                                                    $row .= '<td>' . $w["checking_area"] . '<input name="w_check_area' . $m_row . '" class="wcl_area" type="hidden" value="' . $w["checking_area"] . '"></td>';
                                                    $row .= '<td>' . $w["critical"] . '<input name="w_critical' . $m_row . '" class="w_critical" type="hidden" value="' . $w["critical"] . '"></td>';
                                                    $row .= '<td>' . $w["major"] . '<input name="w_major' . $m_row . '" class="w_major" type="hidden" value="' . $w["major"] . '"></td>';
                                                    $row .= '<td>' . $w["minor"] . '<input name="w_minor' . $m_row . '" class="w_minor" type="hidden" value="' . $w["minor"] . '"></td>';
                                                    
                                                    $row .= '<td id="file_' . $m_row . '">' . ($w["file_path"] == "" ? "" : "<a href=" . $path . ">Linked file</a>" ) . '<input type="hidden" name="w_file_path' . $m_row . '" value="' . $w["file_path"] . '"></td>';
                                                    $row .= '<td><input type="hidden" name="w_sl[]" value="' . $m_row . '"><span class="btn btn-mini m_del btn-danger" id="' . $m_row . '"><i class="fa fa-trash"></i></span></td>';
                                                    $row .= '</tr>';
                                                    echo $row;
                                                    $wt_cric+=$w["critical"];
                                                    $wt_maj+=$w["major"];
                                                    $wt_min+=$w["minor"];
                                                    $m_row++;
                                                endforeach;
                                                ?>

                                            </tbody>
                                            <tfoot>
                                                <tr  class="alert alert-info">
                                                    <th>Total</th>
                                                    <th><span id = "twcr"><?php echo $wt_cric; ?></span><input type = "hidden" class = "input-mini" id = "t_w_critical" value = "<?php echo $wt_cric; ?>" ></th>
                                                    <th><span id = "twmj"><?php echo $wt_maj; ?></span><input type = "hidden" class = "input-mini" id = "t_w_major" value = "<?php echo $wt_maj; ?>" ></th>
                                                    <th><span id = "twmn"><?php echo $wt_min; ?></span><input type = "hidden" class = "input-mini" id = "t_w_minor" value = "<?php echo $wt_min; ?>" ></th>


                                                    <th colspan="2" ></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="Result">
                                        Inspection Result 
                                        <select name="insp_result">
                                            <option <?php if ($master['insp_no'] == 'PASS') echo "SELECTED"; ?>>PASS</option>
                                            <option <?php if ($master['insp_no'] == 'FAIL') echo "SELECTED"; ?>>FAIL</option>
                                            <option <?php if ($master['insp_no'] == 'PENDING/RE-INSPECTION') echo "SELECTED"; ?>>PENDING/RE-INSPECTION</option>
                                            <option <?php if ($master['insp_no'] == 'REJECT') echo "SELECTED"; ?>>REJECT</option>    
                                        </select>
                                        <textarea class="form-control" name="insp_remarks" rows="6" placeholder="Inspection Remarks"><?php echo $master['insp_remarks']; ?></textarea>
                                    </div>

                                </div><!---Tab Content--->

                            </div>
                        </div>
                    </div>
                </div>
