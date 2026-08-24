<?php
if (isset($_GET['token']) && $_GET['token'] == 'srf_check') {

    $sample_order_no = trim($_GET['sample_order_no']);
    require '../admin/connection.php';

    $sql = "SELECT sample_order_no from (SELECT distinct[sample_order_no] FROM tbl_sample_order where valid=1 "
            . "  UNION ALL SELECT distinct[sample_order_no] FROM tbl_sample_info where valid=1) x"
            . "  WHERE sample_order_no='$sample_order_no'";

    $rs = odbc_exec($conn_db, $sql);

    if (odbc_num_rows($rs) > 0) {
        echo 1;
    } else {
        echo 0;
    }

    exit;
}

function upload_excel() {
    ?>
    <div class="sidebar">

        <ul>				
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li>	
                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
            </li>
        </ul>

    </div>

    <div class="main-area">

        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>Sample</h4>
                </div>

            </div>		
            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="span6">
                        <div class="widget">
                            <div class="widget-title">
                                Input Data
                            </div>
                            <div class="padded">

                                <form enctype="multipart/form-data" method="post" role="form" action="home.php">
                                    <input type="hidden" name="sql" value="excel_upload">
                                    <div class="form-group">
                                        <h2>File Upload</h2>
                                        <input type="file" name="file" id="file">
                                        <p class="help-block">Only CSV File Import.</p>
                                    </div>
                                    <button type="submit" class="btn btn-default" name="Import" value="Import">Upload / New Entry</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="span6">
                        <div class="widget">
                            <div class="widget-title">
                                <span class="label label-warning"><h5>Instruction for Upload</h5></span>
                            </div>
                            <div class="padded  alert alert-error">
                                <ul>
                                    <li>Individual Sample order wise Export pdf to excel. </li>
                                    <li>If the export file is like following table then okay. Otherwise make excel file like this format </li>
                                    <table class="table-bordered">
                                        <tr>
                                            <td>1 |Leather 1</td><td>	|LAMY NERO 1.0-1.1	</td><td>|</td><td>	MQ</td>
                                        </tr>
                                        </tr>
                                        <td>2 |Leather 2</td><td>	|	</td><td>|</td><td></td>
                                        </tr>
                                        <tr>
                                            <td>3 |Leather 3</td><td>	|	</td><td>|</td><td></td>
                                        </tr>
                                        <tr>
                                            <td>4 |Leather 4</td><td>	|	</td><td>|</td><td></td>
                                        </tr>
                                        <tr>
                                            <td>10 |Leather 5</td><td>	|	</td><td>|</td><td></td>
                                        </tr>
                                        <tr>
                                            <td>5 |Lining 1	</td><td>	|FOD NATUR 63(FREE CHROME)	</td><td>|</td><td>	MQ</td>
                                        </tr>
                                        <tr>
                                            <td>6 |Lining 2	</td><td>|</td><td>	|</td><td>	</td>
                                        </tr>	
                                        <tr>
                                            <td>18 |Antislip</td><td>	|SCAMOSCINA BEIGE CUOIO 140	</td><td>|</td><td>	MQ</td>

                                        </tr>
                                    </table>

                                    <li>Save As csv format. </li>
                                    <li>Browse and select file for upload. </li>

                                </ul>

                            </div>
                            <span class="label label-success">For manual entry click on </span> <span class="label label-primary">upload/New Entry</span> <span class="label label-success">button without selecting any file.</span>
                        </div>
                    </div>

                </div>
            </div>

            <?php
        }

        function upload_excel_process() {
            $user_id = $_SESSION['SESS_MEMBER_ID'];
            ?>

            <form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="order_form" id="order_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

                <div class="sidebar">

                    <ul>				
                        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>

                        <button type="submit" id="submit" value="Save">
                            <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                        </button>
                        <li>
                            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                        </li>
                    </ul>

                </div>

                <div class="main-area">

                    <div class="table-content">
                        <div class="headerbar">
                            <div style="padding:1px;">
                                <h4>Sample Manage</h4>
                            </div>
                        </div>		

                        <input type="hidden" name="sql" value="sample_order_submit">
                        <input type="hidden" name="action" value="Save">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                        <div class="row-fluid">
                            <div class="span6">
                                <div class="widget">
                                 <div class="widget-title">
                                        <i class="fa fa-file-o"></i> SAMPLE ORDER ENTRY

                                        <!--
                                        <div class="pull-right">		
                                            SEASON : 
                                            <select class="input-mini" name="season" id="season" required>
                                                <option></option>
                                                <option value="SS">SS</option>
                                                <option value="AW">AW</option>
                                            </select>
                                            <select class="input-mini" name="season_year" id="season_year" required>
                                                <option></option>
                                                <?php
                                              /*  $i = date("y") - 5;
                                                $j = date("y") + 5;
                                                for ($i; $i < ($j); $i++) {
                                                    echo '<option value="' . $i . '">' . $i . '</option>';
                                                }
                                                */
                                                ?>
                                            </select>
                                        </div>-->
                                    </div>
                                    <div class="padded">

                                         <table class="table-condensed" width="100%">
                                            <thead>
                                            <tr>
                                                <td width="15%"><span class="label label-primary">SEASON </span></td>
                                                <td width="15%"><span class="label label-primary">YEAR </span></td>
                                                <td width="15%"><span class="label label-primary">ORDER </span></td>
                                                <td width="15%"><span class="label label-primary">SEQ </span></td>
                                                <th width="40%"><span class="label label-primary">Project</span></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td>
                                                    <select class="input-small srf" name="season" id="season" required>
                                                        <option></option>
                                                        <option value="SS">SS</option>
                                                        <option value="AW">AW</option>
                                                        <option value="MD">MD</option>
                                                    </select>
                                                </td>
                                                <td>


                                                    <select class="input-small srf" name="season_year" id="season_year" required>
                                                        <option></option>
                                                        <?php
                                                        $i = date("y") - 3;
                                                        $j = date("y") + 1;
                                                        for ($j; $j > ($i); $j--) {
                                                            echo '<option value="' . $j . '">' . $j . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </td>
                                                <td><input type="text" name="order" id="order" class="form-control input-small srf" required="required"></td>
                                                <td><input type="text" name="seq" id="seq" class="form-control input-small srf"  required="required"></td>

                                                 <td class="text-right"><input type="text" name="project" required="required" class="form-control"/></td>
                                            </tr>
                                            </tbody>
                                            </table>



                                        <div class="row">
                                            <div class="col-md-12">
                                             <span class="label label-primary"> CUSTOMER </span>

                                                <div class="row-fluid">
                                                    <div class="col-md-4">
                                                        <SELECT  required="required" id="cust" class="form-control" name="cust_code"><option></option>
                                                        <?php
                                                        include('admin/connection.php');

                                                        /*
                                                         * Query Modify
                                                         * by: Abid
                                                         * Date: 14/01/2016
                                                         */
                                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";
                                                        //$sql="SELECT * FROM tbl_customer order by cust_code";			

                                                        $rs = odbc_exec($conn_db, $sql);
                                                        if (!$rs) {
                                                            exit("Error in SQL" . $rs);
                                                        }

                                                        while (odbc_fetch_row($rs)) {
                                                            $sl = odbc_result($rs, "sl");
                                                            $cust_code = odbc_result($rs, "cust_code");
                                                            echo '<option value="' . $sl . '">' . $cust_code . '</option>';
                                                        }
                                                        ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-8">
                                                    <SELECT  type="text"  class="form-control" required="required" id="cust_name" name="cust_name"><option></option>	
                                                        <?php
                                                        //$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
                                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

                                                        /*
                                                         * Query Modify
                                                         * by: Abid
                                                         * Date: 14/01/2016
                                                         */
                                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

                                                        //	$sql="SELECT * FROM tbl_customer Order by cust_name";

                                                        $rs = odbc_exec($conn_db, $sql);
                                                        if (!$rs) {
                                                            exit("Error in SQL" . $rs);
                                                        }

                                                        while (odbc_fetch_row($rs)) {
                                                            $sl = odbc_result($rs, "sl");
                                                            $cust_code = odbc_result($rs, "cust_code");
                                                            $cust_name = odbc_result($rs, "cust_name");

                                                            echo '<option value="' . $sl . '">' . mb_strtoupper($cust_name) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-sm-6 col-md-6">
                                                <div class="thumbnail">
                                                    <table>
                                                        <tr>
                                                            <td><span class="label label-primary">Sample Order No. </span></td>
                                                            <td>
                                                                <?php
//                                                                $sql = "SELECT distinct[sample_order_no] FROM tbl_sample_order where valid=1
//								UNION ALL
//							SELECT distinct[sample_order_no] FROM tbl_sample_info where valid=1";
//                                                                $rs = odbc_exec($conn_db, $sql);
//                                                                if (!$rs) {
//                                                                    exit("Error in SQL" . $rs);
//                                                                }
//                                                                $type_ahead_data = '';
//                                                                while (odbc_fetch_row($rs)) {
//                                                                    $srf_no = odbc_result($rs, "sample_order_no");
//                                                                    $type_ahead_data.="&quot;" . $srf_no . "&quot;,";
//                                                                }
//                                                                $type_ahead_data = rtrim($type_ahead_data, ",");
                                                                ?>
                                                                <input class="input-medium" id="srf_no" required data-items="15" data-provide="typeahead" autocomplete="off" name="sample_order_no" placeholder=""  data-source="[<?php //echo $type_ahead_data;  ?>]" type="text">

                                                            </td>
                                                        </tr>
                                                         <tr>
                                                            <td><span class="label label-primary">Sample Level</span></td>
                                                            <td>
                                                                <select type="text" name="sample_level" id="sample_level" class="input-medium">
                                                                    <option value="Primary"> Primary </option>
                                                                    <option value="Remake">Remake</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">Order Type</span></td>
                                                            <td>
                                                                <select type="text" name="sample_type" class="input-medium">
                                                                    <option value="Sales Sample"> Sales Sample </option>
                                                                    <option value="Confirmation Sample"> Confirmation Sample </option>
                                                                    <option value="Publicity Sample"> Publicity Sample </option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>	
                                                                <span class="label label-primary">No of Pair</span>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="pair" class="input-medium" required="required"/>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <span class="label label-primary">Size</span>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="size" class="input-medium" required="required"/>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><span class="label label-primary">Aritcle</span></td>
                                                            <td>	<SELECT type="text" class="chosen-select input-medium"  required="required" id="apex_sales_part" name="apex_sales_part"><option></option>
                                                                    <?php
                                                                    $sql = "SELECT * FROM tbl_article_last order by apex_sales_part";

                                                                    $rs = odbc_exec($conn_db, $sql);
                                                                    if (!$rs) {
                                                                        exit("Error in SQL" . $rs);
                                                                    }

                                                                    while (odbc_fetch_row($rs)) {
                                                                        $id = odbc_result($rs, "id");
                                                                        $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                                        $apex_sales_part = mb_strtoupper($apex_sales_part);

                                                                        echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . '</option>';
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                        </tr>	
                                                        <tr>
                                                            <td><span class="label label-primary">OLD ARTICLE</span></td>
                                                            <td><input type="text" id="old_apex_aritcle"  name="old_apex_aritcle" class="input-medium" readonly />
                                                        <tr>
                                                            <td><span class="label label-primary">LAST</span></td>
                                                            <td><input type="text"  id="last" name="last"  readonly class="input-small" /><input class="input-mini" type="text" id="season_of_last"></span></td>

                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">GROUP</span></td>
                                                            <td>
                                                                <select  name="group_no" class="input-medium" id="group_no">
                                                                    <option></option>
                                                                    <option value="GROUP 1">GROUP 1</option>
                                                                    <option value="GROUP 2">GROUP 2</option>
                                                                    <option value="GROUP 3">GROUP 3</option>
                                                                </select>
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">Sock Label</span></td>
                                                            <td><input type="text" name="sock_label" class="input-medium" />
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">Sock Design</span></td>
                                                            <td><input type="text" name="sock_design" class="input-medium" /></td>
                                                        </tr>
                                                       


                                                    </table>
                                                </div>
                                            </div>

                                            <div class="col-sm-2 col-md-6">
                                                <div class="thumbnail">
                                                    <table>
                                                     <tr>
                                                            <td><span class="label label-primary">Request Date</span></td>
                                                            <td><input type="text" class="input-medium" id="request_date" name="request_date" /></td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">Delivery Date</span></td>
                                                            <td><input type="text" class="input-medium" id="delivery_date" name="delivery_date" /></td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">AWB No</span></td>
                                                            <td><input type="text" id="awb_no" class="input-medium" name="awb_no" /></td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">Dispatch Date</span></td>
                                                            <td><input type="text" class="input-medium" id="dispatch_date"  name="dispatch_date" /></td>
                                                        </tr>

                                                        <tr>
                                                            <td><span class="label label-primary">More AWB No(If any)</span></td>
                                                            <td><input type="text" id="awb_no" class="input-medium" name="awb_no2" /></td>
                                                        </tr>

                                                        <tr>
                                                            <td><span class="label label-primary">PD</span></td>
                                                            <td>
                                                                <select name="pd" class="input-medium" >
                                                                    <option value="Apex">Apex</option>
                                                                    <option value="GDS">GDS</option>
                                                                    <option value="ILD">ILD</option>
                                                                </select>
                                                            </td>

                                                        <tr>
                                                            <td><span class="label label-primary">Sample Status</span></td>	
                                                            <td>
                                                                <select name="sample_status" class="input-medium">
                                                                    <option value="Not Received" selected >Not Received</option>
                                                                    <option value="Received">Received</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">Approval</span></td>	
                                                            <td>							
                                                                <select name="approval" class="input-medium">
                                                                    <option value=""></option>
                                                                    <option value="Yes">Yes</option>
                                                                    <option value="No">No</option>
                                                                    <option value="JUST FOR INFO">JUST FOR INFO</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label label-primary">Approved Date</span></td>
                                                            <td><input type="text" class="input-medium" id="approved_date"  name="approved_date" /></td>
                                                        </tr>

                                                        <tr>
                                                            <td> <span class="label label-primary">Agent Name</span></td>
                                                            <td>
                                                                <input type="text" id="agent_responsible" name="agent_responsable" class="input-medium">
                                                        </tr>

                                                        <tr>
                                                            <td> <span class="label label-warning">PD Serial No</span></td>
                                                            <td>
                                                                <input type="text" name="pd_sl_no" class="input-medium"/>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>


                                            <!--------------------------------------------------------------------------------							
                                                                                                    
                                                                                                    <div class="col-sm-2 col-md-12">
                                                                                                            <div class="thumbnail">
                                                                                                               <table>
                                                                                                                    <tr>
                                                                                                                            <th><span class="label label-primary"> Tag Sample</span></th>
                                                                                                                            <th><span class="label label-primary"> Tag Sample Status</span></th>
                                                                                                                            <th><span class="label label-primary"> Tag Sample Status Date</span></th>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                     <td>
                                                                                                                      <select name="tag_cat" >
                                                                                                                              <option value=""></option>
                                                                                                                              <option value="Tag Sample">Tag Sample</option>
                                                                                                                      </select>
                                                                                                                     </td>
                                                                                                                     <td>
                                                                                                                      <select name="tag_cat_status" >
                                                                                                                              <option value=""></option>
                                                                                                                              <option value="Received">Received</option>
                                                                                                                              <option value="Not Received">Not Received</option>
                                                                                                                      </select>
                                                                                                                     </td>
                                                                                                                     <td>
                                                                                                                      <input type="text" class="input-medium" name="tag_cat_status_date" id="tag_cat_status_date" />
                                                                                                                     </td>
                                                                                                                    </tr>
                                                                                                                    </table>
                                                                                                                    
                                                                                                            </div>
                                                                                                    </div>
                                            
                                            -------------------------------------------------------------------------------->							

                                            <div class="col-sm-2 col-md-12">
                                                <div class="thumbnail">
                                                    <table>
                                                        <tr>
                                                            <th><span class="label label-primary"> Sample Category </span></th>
                                                            <th><span class="label label-primary"> Status</span></th>
                                                            <th><span class="label label-primary"> Status Date</span></th>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <input type="text" name="sample_cat" id="sample_cat" />
                                                                <!--
                                                                 <select name="sample_cat" >
                                                                         <option value="Keep Sample">Keep Sample</option>
                                                                         <option value="Confirmation Sample">Confirmation Sample</option>
                                                                 </select>
                                                                -->
                                                            </td>
                                                            <td>
                                                                <!--
                                                                 <select name="sample_cat_status">
                                                                         <option value=""></option>
                                                                         <option value="Received">Received</option>
                                                                         <option value="Not Received">Not Received</option>
                                                                 </select>
                                                                -->
                                                                <select name="sample_cat_status">
                                                                    <option value=""></option>
                                                                    <option value="Available">Available</option>
                                                                    <option value="Not Available">Not Available</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="input-medium" name="sample_cat_status_date" id="sample_cat_status_date" />
                                                            </td>
                                                        </tr>
                                                    </table>

                                                </div>
                                            </div>

                                            <div class="col-sm-2 col-md-12">
                                                <div class="thumbnail">
                                                    <div class="form-group">

                                                     <div class="col-sm-12">
                                                            <span class="label label-primary"> Remarks Category</span>
                                                            
                                                            <select name="remarks_category">
                                                                <option></option>
                                                                <option value="Material">Material</option>
                                                                <option value="Workmanship">Workmanship</option>
                                                                <option value="Technical">Technical</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-sm-12">
                                                            <span class="label label-primary"> Remarks</span>
                                                            <textarea type="text" name="remarks"  class="form-control"></textarea>
                                                        </div>

                                                        <div class="col-sm-12">
                                                            <span class="label label-primary"> Remarks2</span>
                                                            <textarea type="text" name="remarks2"  class="form-control"></textarea>
                                                        </div>

                                                        <div class="col-sm-12">
                                                            <span class="label label-primary"> Remarks3</span>
                                                            <textarea type="text" name="remarks3"  class="form-control"></textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-sm-2 col-md-12">
                                                <div class="thumbnail">
                                                    <div class="form-group">

                                                     <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Category</span>
                                                            
                                                            <select name="remake_category">
                                                                <option></option>
                                                                <option value="Material">Material</option>
                                                                <option value="Workmanship">Workmanship</option>
                                                                <option value="Technical">Technical</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Reason</span>
                                                            <textarea type="text" name="remake_reason"  class="form-control"></textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-sm-2 col-md-12">
                                                <div class="thumbnail">
                                                    <table>							
                                                        <tr>
                                                            <td class="label">	Picture</td>
                                                            <td>
                                                                <input type='file' name="sample_img[]"  accept="image/x-png, image/gif, image/jpeg" onchange="readURL(this);" />
                                                                <img id="blah" src="#" alt="" />
                                                            </td>
                                                        <tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="span6">
                                <div class="widget">
                                    <div class="widget-title">
                                        Sample Order
                                    </div>
                                    <div class="padded">				
                                        <?php
                                        /* Stop date 01082016
                                         * 
                                         * 
                                          if (isset($_POST["Import"])) {

                                          $name = $_FILES["file"]["name"];
                                          if ($name == '') {
                                          goto blank;
                                          }

                                          list($txt, $ext) = explode(".", $name);

                                          if (!strpos($name, ".csv")) {
                                          //if($ext!='csv')
                                          message("There is no file selected, you can entry manually.");
                                          //echo '<div class="alert alert-warning"><strong class="span"><i>Warning : </i></strong> Your selected file <strong>"'. $name .'"</strong> Upload fail....<p> Please select correct CSV file & try again.</p></div>';
                                          goto blank;
                                          //return false;
                                          }

                                          $filename = $_FILES["file"]["tmp_name"];


                                          if ($_FILES["file"]["size"] > 0) {
                                          $file = fopen($filename, "r");
                                          fclose($file);
                                          $file = fopen($filename, "r");
                                          //$sql_data = "SELECT * FROM prod_list_1 ";
                                          $count = 0;
                                          //echo '<div id="Tprogress" style=" height:20px;border:1px solid:#000000;"></div>';
                                          //echo '<div id="Tinformation" style=" font: bold; color:#c6c6c6; margin-top:-20px;"></div>';

                                          $Tpercent = 0;
                                          $to_name = "";
                                          $percent = "0%";
                                          $t = 0;
                                          $tt = 0;
                                          $items = 0;

                                          while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE) {
                                          $items++;
                                          }

                                          $tt = $items;
                                          fclose($file);
                                          $file = fopen($filename, "r");

                                          echo '<table>
                                          <tr>
                                          <th></th>
                                          <th></th>
                                          <th class="label">Material</th>
                                          <th ><span class="label">UM</span></th>
                                          </tr>';

                                          while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE) {
                                          $count++;
                                          $t++;
                                          $Tpercent = intval(($t * 100) / $tt) . "%";

                                          echo '<script language="javascript"> document.getElementById("Tprogress").innerHTML="<div style=\"width:' . $Tpercent . ';height:20px;background-color:Green;\">&nbsp;</div>";';
                                          echo 'document.getElementById("Tinformation").innerHTML= "' . $Tpercent . ' completed."; if (' . $tt . '==' . $t . ') { document.getElementById("progress").innerHTML="";document.getElementById("information").innerHTML=""; }	</script>';

                                          if ($count > 0) {
                                          $sl = ltrim($emapData[0], '|');
                                          list( $sl, $material ) = explode('|', $emapData[0]);

                                          $element = strstr($emapData[0], '|');
                                          if (strpos($element, "Leather")) {
                                          $element = str_replace('|', '', ('upper_' . str_replace(' ', '_', $element)));
                                          $element = rtrim($element, '_');
                                          } else {
                                          $element = str_replace('|', '', (str_replace(' ', '_', $element)));
                                          $element = rtrim($element, '_');
                                          }
                                          echo'<tr>';
                                          echo '<td><input type="hidden" name="sl[]" value="' . $sl . '"/><span class="label">' . $sl . '</span></td>';
                                          echo '<td><input type="hidden" name="element[]" value="' . $element . '"/>' . $element . '</td>';
                                          echo '<td><input type="text"  name="material[]" value="' . str_replace('|', '', $emapData[1]) . '"/></td>';
                                          echo '<td><input type="text" class="input-small" name="um[]" value="' . str_replace('|', '', $emapData[3]) . '"/></td>';
                                          echo'</tr>';
                                          }
                                          }
                                          echo "</table>";
                                          fclose($file);
                                          echo 'CSV File has been successfully Imported';
                                          message('CSV File has been successfully Imported');
                                          } else {

                                          blank:
                                          message('There is no file selected, you can entry manually.');

                                          echo '<table id="sample_material">
                                          <tr>
                                          <th></th>
                                          <th></th>
                                          <th class="label">Material</th>
                                          <th ><span class="label">UM</span></th>
                                          </tr>
                                          <tr><td><input type="hidden" name="sl[]" value="100"><span class="label">100</span></td><td><select name="element[]" class="input-medium" id="element" ><option></option></select></td><td><input type="text"  name="material[]" /></td><td><input type="text" style="width:50px;" name="um[]" /></td></tr>
                                          ';
                                          echo '</table>';
                                          echo '<a href="#" id="cmd_add_row"> <i class="fa fa-plus-square-o"></i>  Add Row</a>';
                                          }
                                          }
                                         * 
                                         */
                                        ?>



                                        <table id="sample_material" class="table-bordered ">
                                            <thead>
                                                <tr>
                                                <th>SL</th>
                                                <th>Element</th>
                                                <th>Material</th>
                                                <th ><span class="label">UM</span></th>
                                                <th><a href="#" id="cmd_add_row"> <i class="fa fa-plus-square-o"></i>  Add Row</a></th>
                                            </tr> 
                                            </thead>
                                           
                                            
                                                <tr><td><input type="hidden" name="sl[]" value="1"><span class="label">1</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="LEATHER-1"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                            
                                           <tr><td><input type="hidden" name="sl[]" value="2"><span class="label">2</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="LEATHER-2"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                            
                                           <tr><td><input type="hidden" name="sl[]" value="3"><span class="label">3</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="LEATHER-3"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                            
                                           <tr><td><input type="hidden" name="sl[]" value="4"><span class="label">4</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="LEATHER-4"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                            
                                           <tr><td><input type="hidden" name="sl[]" value="5"><span class="label">5</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="LEATHER-5"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                            
                                           <tr><td><input type="hidden" name="sl[]" value="6"><span class="label">6</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="LINING-1"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                           
                                           <tr><td><input type="hidden" name="sl[]" value="7"><span class="label">7</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="LINING-2"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                            <tr><td><input type="hidden" name="sl[]" value="8"><span class="label">8</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="OUT SOLE"  readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>

                                           <tr><td><input type="hidden" name="sl[]" value="9"><span class="label">9</span></td>
                                                <td><input name="element[]" class="input-medium" id="element" value="SOCKS" readonly></td>
                                                <td><input type="text"  name="material[]" /></td>
                                                <td><input type="text" style="width:50px;" name="um[]" /></td>
                                                <td></td>
                                            </tr>
                                           
                                            
                                           
                                        </table>
                                        


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </form>
            <?php
        }
        ?>
        <script src="dist/evenZoom.js"></script>
        <script type="text/javascript">
                                                                $(function () {

                                                                    $("#example").evenZoom();


                $("body").on("change",".srf",function(){
                    var season=$("#season").val();
                    var season_year=$("#season_year").val();
                    var order=$("#order").val();
                    var seq=$("#seq").val();

                    var srfno=season+season_year+"-"+order.trim()+"/"+seq.trim();
                    $("#srf_no").val(srfno);
                    SRF_NO_CHECK(srfno);

                });


                $("#srf_no").on("blur", function () {
                    var srf = $(this).val();
                    SRF_NO_CHECK(srf);
                   
                });

            function SRF_NO_CHECK(srf){
                 $.ajax({url: "include/function_sample.php"
                    , data: {token: 'srf_check', sample_order_no: srf}
                    , success: function (data) {
                        if (data == 1) {
                            alert('Sampler Order No: ' + srf + ' already exists.');
                            $(this).focus();
                        }
                    }
                });
            }


                                                                    $("#srf_no").on("blur", function () {
                                                                        var srf = $(this).val();
                                                                        $.ajax({url: "include/function_sample.php"
                                                                            , data: {token: 'srf_check', sample_order_no: srf}
                                                                            , success: function (data) {
                                                                                if (data == 1) {
                                                                                    alert('Sampler Order No: ' + srf + ' already exists.');
                                                                                    $(this).focus();
                                                                                }
                                                                            }
                                                                        });
                                                                    });
                                                                });
        </script>


        <?php

        function sample_order_save() {


            include('admin/connection.php');

            $user_id = $_SESSION['SESS_MEMBER_ID'];

            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                $msg = "Form Already Submitted ";
                message($msg);
                return false;
            endif;
            $_SESSION['prevFormID'] = $_POST['user_from_id'];


            $action = $_POST['action'];
            $prev_order_id = 0;
            $prev_order_id = ReturnFieldValue("[tbl_serial_manage]", "", "sample_order_id");

            $sample_order_id = $prev_order_id + 1;

            $Return = odbc_autocommit($conn_db, FALSE);

            //goto ABID;

            /* Duplicate Entry */

            if (isset($_POST['sample_duplicate']) && $_POST['sample_duplicate'] == 'sample_duplicate') {

                $input = $_POST['sample_order_no'];
                $arr = array();
                $array = explode('#', $input);  //parse the string
                $order_no = $array[0];    //take 1st part
                $duplicate_no = $array[1];   //take 2nd part

                $query_sql = "INSERT INTO [tbl_sample_duplicate_no_manage]
					   ([sample_order_id]
					   ,[sample_order_no]
					   ,[duplicate_no])
				 VALUES
					   ($sample_order_id
					   ,'$order_no'
					   ,$duplicate_no)
				";
                odbc_exec($conn_db, $query_sql);
            }


            //update order_id in serial_manage table


            odbc_exec($conn_db, "UPDATE [tbl_serial_manage] SET sample_order_id=$sample_order_id");

            $customer = array();
            if (isset($action) == true && $action == 'Save') {




                $sample_order_no = clean($_POST['sample_order_no']);
                $sample_type = clean($_POST['sample_type']);

                $cust_code_ID = clean($_POST['cust_code']);
                $cust_code = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_code"));
                $cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_name"));
                $apex_sales_part = clean($_POST['apex_sales_part']);
                $old_apex_aritcle = clean($_POST['old_apex_aritcle']);
                $last = clean($_POST['last']);

                $group_no = clean($_POST['group_no']);

                $season = $_POST['season'];
                $season_year = $_POST['season_year'];

                 $s_order=$_POST['order'];
                $s_seq=$_POST['seq'];


                $project=$_POST['project'];

                $last = mb_strtoupper(ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "last"));

                $pair = clean($_POST['pair']);
                if ($pair == '')
                    $pair = 0;

                $size = clean($_POST['size']);
                if ($size == '')
                    $size = 0;

                $sock_label = clean($_POST['sock_label']);
                $sock_design = clean($_POST['sock_design']);
                $request_date = date("Y-m-d", strtotime(clean($_POST['request_date'])));
                $delivery_date = date("Y-m-d", strtotime(clean($_POST['delivery_date'])));
                $awb_no = clean($_POST['awb_no']);
                $awb_no2 = clean($_POST['awb_no2']);
                $dispatch_date = date("Y-m-d", strtotime(clean($_POST['dispatch_date'])));
                $pd = clean($_POST['pd']);
                $sample_status = clean($_POST['sample_status']);
                $approval = clean($_POST['approval']);
                $approved_date = date("Y-m-d", strtotime(clean($_POST['approved_date'])));

                $agent_responsable = clean($_POST['agent_responsable']);
                $pd_sl_no = clean($_POST['pd_sl_no']);

                $remarks = clean($_POST['remarks']);
                $remarks2 = clean($_POST['remarks2']);
                $remarks3 = clean($_POST['remarks3']);
                /* 	
                  $tag_cat=clean($_POST['tag_cat']);
                  $tag_cat_status=clean($_POST['tag_cat_status']);
                  $tag_cat_status_date=date("Y-m-d",strtotime(clean($_POST['tag_cat_status_date'])));
                 */
                $sample_cat = clean($_POST['sample_cat']);
                $sample_cat_status = clean($_POST['sample_cat_status']);
                $sample_cat_status_date = date("Y-m-d", strtotime(clean($_POST['sample_cat_status_date'])));


                $sample_level=$_POST['sample_level'];
                $remarks_category=$_POST['remarks_category'];
                $remake_category=$_POST['remake_category'];
                $remake_reason=$_POST['remake_reason'];


                $user_name = $_SESSION["SESS_MEMBER_ID"];
                $entry_date = date('Y-m-d');
                $update_date = date('Y-m-d H:i:s');

                $img_name = '';

                if (isset($_FILES['sample_img'])) {
                    for ($i = 0; $i < count($_FILES['sample_img']['name']); $i++) {
                        $name = $_FILES['sample_img']['name'][$i];
                        if (strlen($name) > 0) {
                            list($txt, $ext) = explode(".", $name);

                            $ext = explode('.', basename($_FILES['sample_img']['name'][$i]));
                            $target_path = "sample_img/";
                            $target_path = $target_path . $sample_order_id . "_" . $txt . "." . $ext[count($ext) - 1];

                            if (move_uploaded_file($_FILES['sample_img']['tmp_name'][$i], $target_path)) {

                                $img_name = $sample_order_id . "_" . $txt . "." . $ext[count($ext) - 1];
                                ;
                            }
                        }
                    }
                }

                $sql = "INSERT INTO [tbl_sample_order]
           ([sample_order_id],[sample_order_no],[sample_type],[cust_code],[cust_name]
		   ,[apex_sales_part],[old_apex_aritcle],[last],[group_no],[pre_group_no],[season],[season_year]
           ,[pair],[size],[sock_label]
           ,[sock_design],[request_date],[delivery_date],[awb_no],[awb_no2]
           ,[pd],[dispatch_date],[sample_status]
           ,[approval],[approved_date],[agent_responsable],[pd_sl_no]
		   ,[remarks],[remarks2],[remarks3]
		   ,[sample_cat],[sample_cat_status],[sample_cat_status_date]
           , [sample_level],[remarks_category],[remake_category],[remake_reason]
           ,[picture],[valid],[user_name],[entry_date],[s_order],[s_seq],[project])
			VALUES
           ($sample_order_id,'$sample_order_no','$sample_type','$cust_code','$cust_name',
		   '$apex_sales_part','$old_apex_aritcle','$last','$group_no','$group_no','$season','$season_year',
		    $pair, '$size','$sock_label',
		   '$sock_design', '$request_date','$delivery_date','$awb_no','$awb_no2',
		   '$pd','$dispatch_date','$sample_status',
		   '$approval','$approved_date', '$agent_responsable','$pd_sl_no',
		   '$remarks','$remarks2','$remarks3',
		   '$sample_cat','$sample_cat_status','$sample_cat_status_date',
           '$sample_level','$remarks_category','$remake_category','$remake_reason',
           '$img_name',1,'$user_name','$entry_date',$s_order, $s_seq, '$project')";

                //,[tag_cat],[tag_cat_status],[tag_cat_status_date]
                //'$tag_cat','$tag_cat_status','$tag_cat_status_date',

                //[s_order],[s_seq], [bom_connect_date],[project]

                odbc_exec($conn_db, $sql);

                $sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id=$sample_order_id";
                odbc_exec($conn_db, $sql_history);


                if ($remarks != '' || $remarks2 != '' || $remarks != '') {


                    $query = "INSERT INTO [tbl_sample_remarks_history]
				   ([sample_order_id]
				   ,[remarks]
				   ,[remarks2]
				   ,[remarks3]
				   ,[update_date]
				   ,[update_time])
			 VALUES
				   ($sample_order_id,
				   ,'$remarks'
				   ,'$remarks2'
				   ,'$remarks3'
				   ,'$entry_date'
				   ,'$update_date')";
                    odbc_exec($conn_db, $sql_history);
                }


                $val = '';


                $sl = $_POST['sl'];
                $element = $_POST['element'];
                $material = $_POST['material'];
                $um = $_POST['um'];

                if (isset($sl)) {
                    foreach ($sl as $i => $sl1) {

                        $element1 = $element[$i];
                        $material1 = $_POST['material'][$i];
                        $um1 = $um[$i];
                        $val.="($sample_order_id,'$sl1','$element1','$material1','$um1','$entry_date'),";
                    }
                    $val = rtrim($val, ',');
                    $query = "INSERT INTO [dbo].[tbl_sample_material_dtls]
			   ([sample_order_id]
			   ,[element_id]
			   ,[element]
			   ,[material]
			   ,[um]
			   ,[entry_date])
				VALUES
			   $val";
                    odbc_exec($conn_db, $query);

                    $sql_history = "INSERT INTO tbl_sample_material_dtls_history SELECT * FROM tbl_sample_material_dtls where sample_order_id=$sample_order_id";
                    odbc_exec($conn_db, $sql_history);
                }

                if (!odbc_error()) {
                    odbc_commit($conn_db);
                    echo '<script language="javascript">	alert("sample Order ' . $sample_order_id . ' Save Successfully");	</script>';
                    $_SESSION["order_save_success"] = "Order ID '.$sample_order_id.' Save Successfully";
                    /* Call Report */
                    upload_excel();

                    //rpt_sample_order($sample_order_id);
                } else {
                    odbc_rollback($conn_db);
                }
                odbc_close($conn_db);
            }
        }

        function search_sample_order() {

            $user_id = $_SESSION['SESS_MEMBER_ID'];
            ?>

            <div class="sidebar">


                <ul>

                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                    <li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                    </li>
                </ul>

            </div>

            <div class="main-area">


                <div class="table-content">

                    <div class="headerbar">
                        <div style="padding:1px;">
                            <h4>Order Search Form</h4>
                        </div>
                    </div>		


                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="span3">
                                <div class="widget">
                                    <div class="widget-title">
                                        <h5>Search</h5>
                                    </div>

                                    <div class="padded">					
                                        <table>
                                            <tr>
                                                <td> Search From </td>
                                                <td>
                                                    <select name="field_name" id="field_name" class="input-medium">
                                                        <option value="sample_order_no">Sample Order No </option>
                                                        <option value="cust_code"> Customer Code </option>
                                                        <option value="cust_name"> Customer </option>
                                                        <option value="apex_sales_part">Apex Sales Part </option>
                                                        <option value="sample_type">Sample Type </option>
                                                        <option value="last">Last </option>
                                                        <option value="sample_order_id">Sample ID </option>

                                                    </select>	
                                                </td>
                                            </tr>
                                            <tr>
                                                <td> Like </td>
                                                <td> <input type="text" required="required" id="sample_search" class="input-medium" name="sample_search" /> </td>
                                            </tr>
                                        </table>



                                    </div>
                                </div>

                            </div><!--div span3-->

                            <div class="span9" id="result_order_details">
                                <div class="widget">
                                    <div class="widget-title">
                                        <h5>Search Result/s</h5>
                                    </div>

                                    <div class="padded">
                                        <div id="search_result" class="search_result">
                                        </div>

                                    </div>
                                </div>


                            </div><!--span9-->
                        </div><!-- div row fluid-->
                    </div>
                </div>
            </div>


            <?php
        }

        function sample_update() {

            $user_id = $_SESSION['SESS_MEMBER_ID'];
            require("admin/connection.php");
            $sample_order_id = $_POST['sample_order_id'];

            $sql = "Select * from tbl_sample_order where sample_order_id=$sample_order_id ";

            $rs = odbc_exec($conn_db, $sql);

            while (odbc_fetch_row($rs)) {

                $sample_order_id = odbc_result($rs, 'sample_order_id');
                $sample_order_no = odbc_result($rs, 'sample_order_no');
                $sample_type = odbc_result($rs, 'sample_type');
                $cust_code1 = odbc_result($rs, 'cust_code');
                $cust_name1 = odbc_result($rs, 'cust_name');
                $apex_sales_part1 = mb_strtoupper(odbc_result($rs, 'apex_sales_part'));
                $old_apex_aritcle1 = odbc_result($rs, 'old_apex_aritcle');
                $last1 = odbc_result($rs, 'last');

                $group_no = odbc_result($rs, 'group_no');
                $pre_group_no = odbc_result($rs, 'pre_group_no');
                $season = odbc_result($rs, 'season');
                $season_year = odbc_result($rs, 'season_year');

                $s_order=odbc_result($rs,"s_order");
                $s_seq=odbc_result($rs,"s_seq");
                $project=odbc_result($rs, "project");


                $pair = odbc_result($rs, 'pair');
                $size = odbc_result($rs, 'size');
                $sock_label = odbc_result($rs, 'sock_label');
                $sock_design = odbc_result($rs, 'sock_design');
                $request_date = date('Y-m-d', strtotime(odbc_result($rs, 'request_date')));
                if ($request_date == '1970-01-01') {
                    $request_date = '';
                }

                $pd = odbc_result($rs, 'pd');
                $dispatch_date = date('Y-m-d', strtotime(odbc_result($rs, 'dispatch_date')));
                if ($dispatch_date == '1970-01-01') {
                    $dispatch_date = '';
                }
                $delivery_date = date('Y-m-d', strtotime(odbc_result($rs, 'delivery_date')));
                if ($delivery_date == '1970-01-01') {
                    $delivery_date = '';
                }

                $awb_no = odbc_result($rs, 'awb_no');
                $awb_no2 = odbc_result($rs, 'awb_no2');

                $sample_status = odbc_result($rs, 'sample_status');
                $approval = odbc_result($rs, 'approval');
                $approved_date = date('Y-m-d', strtotime(odbc_result($rs, 'approved_date')));
                if ($approved_date == '1970-01-01') {
                    $approved_date = '';
                }

                $agent_responsable = odbc_result($rs, 'agent_responsable');
                $pd_sl_no = odbc_result($rs, 'pd_sl_no');

                $remarks = odbc_result($rs, 'remarks');
                $remarks2 = odbc_result($rs, 'remarks2');
                $remarks3 = odbc_result($rs, 'remarks3');
                $picture = odbc_result($rs, 'picture');
                $valid = odbc_result($rs, 'valid');

                $tag_cat = odbc_result($rs, 'tag_cat');
                $tag_cat_status = odbc_result($rs, 'tag_cat_status');
                $tag_cat_status_date = date("Y-m-d", strtotime(odbc_result($rs, 'tag_cat_status_date')));
                if ($tag_cat_status_date == '1970-01-01') {
                    $tag_cat_status_date = '';
                }

                $sample_cat = odbc_result($rs, 'sample_cat');
                $sample_cat_status = odbc_result($rs, 'sample_cat_status');
                $sample_cat_status_date = date("Y-m-d", strtotime(odbc_result($rs, 'sample_cat_status_date')));
                if ($sample_cat_status_date == '1970-01-01') {
                    $sample_cat_status_date = '';
                }

                $sample_level=odbc_result($rs,"sample_level");
                $remarks_category=odbc_result($rs,"remarks_category");
                $remake_category=odbc_result($rs,"remake_category");
                $remake_reason=trim(odbc_result($rs,"remake_reason"));
           
            }
            ?>
            <form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="order_form" id="order_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >


                <div class="sidebar">

                    <ul>				
                        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>

                        <button type="submit" id="submit" value="Save">
                            <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                        </button>
                        <li>
                            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                        </li>
                    </ul>

                </div>

                <div class="main-area">

                    <div class="table-content">
                        <div class="headerbar">
                            <div style="padding:1px;">
                                <h4>Sample Manage</h4>
                            </div>

                        </div>		

                        <input type="hidden" name="sql" id="sql_sample_update" value="sample_order_update_submit">

                        <input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
                        <input type="hidden" name="action" value="Save">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                        <div class="row-fluid">
                            <div class="span6">
                                <div class="widget">
                                    <div class="widget-title">
                                        <div class="row-fluid">
                                            <div class="col-md-8">
                                                <h4> Update Information for Sample order ID : <?php echo $sample_order_id; ?></h4>
                                            </div>
                                            <div class="col-md-4">
                                                Status :
                                            <select name="valid" class="input-small">
                                                <option value='1' <?php if ($valid == 1) echo "selected"; ?> >Active</option>
                                                <option value='0' <?php if ($valid == 0) echo "selected"; ?> >Cancel</option>
                                            </select>
                                            </div>
                                        </div>
                                        
                                          


                                        <div>


                                            <table width="100%">
                                            <tr>
                                                <td width="15%"><span class="label label-primary">SEASON </span></td>
                                                <td width="15%"><span class="label label-primary">YEAR </span></td>
                                                <td width="15%"><span class="label label-primary">ORDER </span></td>
                                                <td width="15%"><span class="label label-primary">SEQ </span></td>
                                                <th width="40%"><span class="label label-primary">Project</span></th>
                                            
                                            </tr>
                                            <tr>
                                                <td>
                                                    <select class="input-mini srf" name="season" id="season" required>
                                                        <option></option>
                                                         <option <?php if ($season == '') echo "selected"; ?>></option>
                                                        <option value="SS" <?php if ($season == 'SS') echo "selected"; ?>>SS</option>
                                                        <option value="AW" <?php if ($season == 'AW') echo "selected"; ?>>AW</option>
                                                        <option value="MD" <?php if ($season == 'MD') echo "selected"; ?>>MD</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="input-mini srf" name="season_year" id="season_year" required>
                                                        <option></option>
                                                        <?php
                                                        $i = date("y") - 3;
                                                        $j = date("y") + 1;
                                                        for ($j; $j > ($i); $j--) {
                                                            echo '<option value="' . $j . '" ' . ($season_year == $j ? "selected" : "") . '>' . $j . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </td>
                                                <td><input type="text" name="order" id="order" class="form-control input-mini srf" value="<?php echo $s_order;?>" required="required"></td>
                                                <td><input type="text" name="seq" id="seq" class="form-control input-mini srf" value="<?php echo $s_seq;?>" required="required"></td>
                                                <td><input type="text" name="project" id="project" class="form-control" value="<?php echo $project;?>" required="required"></td>
                                            </tr>
                                        </table>


                                          
                                           
                                        </div>
 
                                        <div class="label label-success hide">
                                            <input type="checkbox" name="sample_duplicate" value="sample_duplicate" id="sample_duplicate">Create a Copy</input>

                                        </div> 
                                        <div class="text-right">

                                        </div>
                                    </div>

                                    <div class="padded">
                                        <div class="padded">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="thumbnail">

                                                        <span class="col-sm-2 label label-primary"> CUSTOMER </span>

                                                        <SELECT class="input-medium" required="required" id="cust" name="cust_code"><option></option>
                                                            <?php
                                                            include('admin/connection.php');

                                                            $sql = "SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') order by cust_code";
                                                            $sql = "SELECT * FROM tbl_customer order by cust_code";

                                                            $rs = odbc_exec($conn_db, $sql);
                                                            if (!$rs) {
                                                                exit("Error in SQL" . $rs);
                                                            }

                                                            while (odbc_fetch_row($rs)) {
                                                                $sl = odbc_result($rs, "sl");
                                                                $cust_code = odbc_result($rs, "cust_code");
                                                                ?>
                                                                <option value="<?php echo $sl; ?>" <?php if ($cust_code == $cust_code1) echo "Selected"; ?> ><?php echo $cust_code; ?></option>
                                                                <?php
                                                            }
                                                            ?>
                                                        </select>

                                                        <SELECT type="text"  style="width:300px	;" required="required" id="cust_name" name="cust_name"><option></option>

                                                            <?php
                                                            //	$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
                                                            $sql = "SELECT * FROM tbl_customer Order by cust_name";

                                                            $rs = odbc_exec($conn_db, $sql);
                                                            if (!$rs) {
                                                                exit("Error in SQL" . $rs);
                                                            }

                                                            while (odbc_fetch_row($rs)) {
                                                                $sl = odbc_result($rs, "sl");
                                                                $cust_code = odbc_result($rs, "cust_code");
                                                                $cust_name = odbc_result($rs, "cust_name");
                                                                $cust_name = mb_strtoupper($cust_name);
                                                                $cust_name1 = mb_strtoupper($cust_name1);
                                                                //echo '<option value="'.$sl.'">'.mb_strtoupper($cust_name).'</option>';
                                                                ?>
                                                                <option value="<?php echo $sl; ?>" <?php if ($cust_name == $cust_name1) echo "Selected"; ?> ><?php echo mb_strtoupper($cust_name); ?></option>
                                                                <?php
                                                            }
                                                            ?>
                                                        </select>			
                                                    </div>
                                                </div>

                                                <div class="col-sm-6 col-md-6">
                                                    <div class="thumbnail">
                                                        <table>
                                                            <tr>
                                                                <td><span class="label label-primary">Sample Order No. </span></td>
                                                                <td>
                                                                    <?php
//                                                                    $sql = "SELECT distinct[sample_order_no] FROM tbl_sample_order where valid=1
//								UNION ALL
//							SELECT distinct[sample_order_no] FROM tbl_sample_info where valid=1";
//                                                                    $rs = odbc_exec($conn_db, $sql);
//                                                                    if (!$rs) {
//                                                                        exit("Error in SQL" . $rs);
//                                                                    }
//                                                                    $type_ahead_data = '';
//                                                                    while (odbc_fetch_row($rs)) {
//                                                                        $srf_no = odbc_result($rs, "sample_order_no");
//                                                                        $type_ahead_data.="&quot;" . $srf_no . "&quot;,";
//                                                                    }
//                                                                    $type_ahead_data = rtrim($type_ahead_data, ",");
                                                                    ?>
                                                                    <input class="input-medium" id="srf_no" required data-items="15" data-provide="typeahead" autocomplete="off" name="sample_order_no" placeholder="" class="input-medium" data-source="[<?php //echo $type_ahead_data; ?>]" value="<?php echo $sample_order_no; ?>" type="text">
                                                                    <input type="hidden" name="smp_ord_no" id="smp_ord_no" value="<?php echo $sample_order_no; ?>">
                                                                </td>
                                                            </tr>
                                                             <tr>
                                                                <td><span class="label label-primary">Sample Level</span></td>
                                                                <td>
                                                                    <select type="text" name="sample_level" class="input-medium">
                                                                        <option value="Primary" <?php if ($sample_level == 'Primary') echo "Selected"; ?>> Primary </option>
                                                                        <option value="Remake" <?php if ($sample_level == 'Remake') echo "Selected"; ?>> Remake </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><span class="label label-primary">Order Type</span></td>
                                                                <td>
                                                                    <select type="text" name="sample_type" class="input-medium">
                                                                        <option value="Sales Sample" <?php if ($sample_type == 'Sales Sample') echo "Selected"; ?>> Sales Sample </option>
                                                                        <option value="Confirmation Sample" <?php if ($sample_type == 'Confirmation Sample') echo "Selected"; ?>> Confirmation Sample </option>
                                                                        <option value="Publicity Sample" <?php if ($sample_type == 'Publicity Sample') echo "Selected"; ?>> Publicity Sample </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>	
                                                                    <span class="label label-primary">No of Pair</span>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="pair" class="input-medium" value="<?php echo $pair; ?>" required="required"/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <span class="label label-primary">Size</span>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="size" class="input-medium" required="required" value="<?php echo $size; ?>" />
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><span class="label label-primary">Aritcle</span></td>
                                                                <td>	<SELECT type="text" class="input-medium"  required="required" id="apex_sales_part" name="apex_sales_part"><option><?php echo $apex_sales_part1; ?></option>
                                                                        <?php
                                                                        echo $sql = "SELECT apex_sales_part FROM tbl_article_last order by apex_sales_part";

                                                                        $rs = odbc_exec($conn_db, $sql);
                                                                        if (!$rs) {
                                                                            exit("Error in SQL" . $rs);
                                                                        }

                                                                        while (odbc_fetch_row($rs)) {
                                                                            //$id = odbc_result($rs, "id");
                                                                            $apex_sales_part = mb_strtoupper(odbc_result($rs, "apex_sales_part"));
                                                                            ?>
                                                                            <option value="<?php echo $apex_sales_part; ?>" ><?php echo $apex_sales_part; ?></option>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                            </tr>	

                                                            <tr>
                                                                <td><span class="label label-primary">OLD ARTICLE</span></td>
                                                                <td><input type="text" id="old_apex_aritcle"  name="old_apex_aritcle" class="input-medium" value="<?php echo $old_apex_aritcle1; ?>" readonly /></td>
                                                            </tr>	
                                                            <tr>
                                                                <td><span class="label label-primary">LAST</span></td>
                                                                <td><input type="text"  id="last" name="last"  value="<?php echo $last1; ?>" readonly class="input-medium" /><span id="season_of_last"></span></td>
                                                            </tr>

                                                            <tr>
                                                                <td><span class="label label-primary">GROUP</span></td>
                                                                <td>
                                                                    <select  name="group_no" class="input-medium" id="group_no">
                                                                        <option></option>
                                                                        <option value="GROUP 1" <?php if ($group_no == 'GROUP 1') echo "Selected"; ?>>GROUP 1</option>
                                                                        <option value="GROUP 2" <?php if ($group_no == 'GROUP 2') echo "Selected"; ?>>GROUP 2</option>
                                                                        <option value="GROUP 3" <?php if ($group_no == 'GROUP 3') echo "Selected"; ?>>GROUP 3</option>
                                                                    </select>
                                                                </td>

                                                            </tr>




                                                            <tr>
                                                                <td><span class="label label-primary">Sock Label</span></td>
                                                                <td><input type="text" name="sock_label" class="input-medium"  value="<?php echo $sock_label; ?>" /></td>
                                                            </tr>
                                                            <tr>
                                                                <td><span class="label label-primary">Sock Design</span></td>
                                                                <td><input type="text" name="sock_design" class="input-medium"  value="<?php echo $sock_design; ?>" /></td>
                                                            </tr>
                                                          
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="col-sm-2 col-md-6">
                                                    <div class="thumbnail">
                                                        <table>
                                                          <tr>
                                                                <td><span class="label label-primary">Request Date</span></td>
                                                                <td><input type="text" class="input-medium" id="request_date" name="request_date" value="<?php echo $request_date; ?>" /></td>
                                                            </tr>

                                                            <tr>
                                                                <td><span class="label label-primary">Delivery Date</span></td>
                                                                <td><input type="text" class="input-medium" id="delivery_date" name="delivery_date"   value="<?php echo $delivery_date; ?>" /></td>
                                                            </tr>


                                                            <tr>
                                                                <td><span class="label label-primary">AWB No</span></td>
                                                                <td><input type="text" id="awb_no" class="input-medium" name="awb_no"  value="<?php echo $awb_no; ?>" /></td>
                                                            </tr>
                                                            <tr>
                                                                <td><span class="label label-primary">Dispatch Date</span></td>
                                                                <td><input type="text" class="input-medium" id="dispatch_date" value="<?php echo $dispatch_date; ?>" name="dispatch_date" /></td>
                                                            </tr>
                                                            <tr>
                                                                <td><span class="label label-primary">More AWB No(If any)</span></td>
                                                                <td><input type="text" id="awb_no2" class="input-medium" name="awb_no2" value="<?php echo $awb_no2; ?>" /></td>
                                                            </tr>


                                                            <tr>
                                                                <td><span class="label label-primary">PD</span></td>
                                                                <td>
                                                                    <select name="pd" class="input-medium" >
                                                                        <option value="Apex" <?php if ($pd == 'Apex') echo "Selected"; ?> >Apex</option>
                                                                        <option value="ILD"  <?php if ($pd == 'ILD') echo "Selected"; ?> >ILD</option>
                                                                    </select>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><span class="label label-primary">Sample Status</span></td>	
                                                                <td>
                                                                    <select name="sample_status" class="input-medium">
                                                                        <option value="Received" <?php if ($sample_status == 'Received') echo "Selected"; ?>>Received</option>
                                                                        <option value="Not Received" <?php if ($sample_status == 'Not Received') echo "Selected"; ?>>Not Received</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><span class="label label-primary">Approval</span></td>	
                                                                <td>							
                                                                    <select name="approval" class="input-medium">
                                                                        <option value="" <?php if ($approval == '') echo "Selected"; ?>></option>
                                                                        <option value="Yes" <?php if ($approval == 'Yes') echo "Selected"; ?>>Yes</option>
                                                                        <option value="No" <?php if ($approval == 'No') echo "Selected"; ?>>No</option>
                                                                        <option value="JUST FOR INFO" <?php if ($approval == 'JUST FOR INFO') echo "Selected"; ?>>JUST FOR INFO</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><span class="label label-primary">Approved Date</span></td>
                                                                <td><input type="text" class="input-medium" id="approved_date" name="approved_date"   value="<?php echo $approved_date; ?>" /></td>
                                                            </tr>

                                                            <tr>
                                                                <td> <span class="label label-primary">Agent Name</span></td>
                                                                <td> <input type="text" name="agent_responsable" id="agent_responsable" class="input-medium" value="<?php echo $agent_responsable; ?>"/></td>
                                                            </tr>
                                                            <tr>
                                                                <td> <span class="label label-warning">PD Serial No</span></td>
                                                                <td> <input type="text" name="pd_sl_no" class="input-medium" value="<?php echo $pd_sl_no; ?>"/></td>
                                                            </tr>

                                                        </table>
                                                    </div>
                                                </div>
                                                <!-------------------------------------------------------------------------------------							
                                                                                                        <div class="col-sm-2 col-md-12">
                                                                                                                <div class="thumbnail">
                                                                                                                   <table>
                                                                                                                        <tr>
                                                                                                                                <th><span class="label label-primary"> Tag Sample</span></th>
                                                                                                                                <th><span class="label label-primary"> Tag Sample Status</span></th>
                                                                                                                                <th><span class="label label-primary"> Tag Sample Status Date</span></th>
                                                                                                                        </tr>
                                                                                                                        <tr>
                                                                                                                         <td>
                                                                                                                          <select name="tag_cat" >
                                                                                                                                  <option value="" <?php if ($tag_cat == '') echo "Selected"; ?> ></option>
                                                                                                                                  <option value="Tag Sample" <?php if ($tag_cat == 'Tag Sample') echo "Selected"; ?> >Tag Sample</option>
                                                                                                                          </select>
                                                                                                                         </td>
                                                                                                                         <td>
                                                                                                                          <select name="tag_cat_status" >
                                                                                                                                  <option value="" <?php if ($tag_cat_status == '') echo "Selected"; ?> ></option>
                                                                                                                                  <option value="Received" <?php if ($tag_cat_status == 'Received') echo "Selected"; ?>>Received</option>
                                                                                                                                  <option value="Not Received" <?php if ($tag_cat_status == 'Not Received') echo "Selected"; ?> >Not Received</option>
                                                                                                                          </select>
                                                                                                                         </td>
                                                                                                                         <td>
                                                                                                                          <input type="text" class="input-medium" id="tag_cat_status_date" name="tag_cat_status_date" value="<?php echo $tag_cat_status_date ?>" />
                                                                                                                         </td>
                                                                                                                        </tr>
                                                                                                                        </table>
                                                                                                                        
                                                                                                                </div>
                                                                                                        </div>
                                                ------------------------------------------------------------------------------------->							
                                                <div class="col-sm-2 col-md-12">
                                                    <div class="thumbnail">
                                                        <table>
                                                            <tr>
                                                                <th><span class="label label-primary">Sample Category</span></th>
                                                                <th><span class="label label-primary"> Status</span></th>
                                                                <th><span class="label label-primary"> Status Date</span></th>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="sample_cat" id="sample_cat" value="<?php echo $sample_cat; ?>" />
                                                                    <!--
                                                                     <select name="sample_cat" >
                                                                             <option value="Keep Sample" <?php if ($sample_cat == 'Keep Sample') echo "Selected"; ?> >Keep Sample</option>
                                                                             <option value="Confirmation Sample" <?php if ($sample_cat == 'Confirmation Sample') echo "Selected"; ?> >Confirmation Sample</option>
                                                                     </select>
                                                                    -->
                                                                </td>
                                                                <td>
                                                                    <select name="sample_cat_status">
                                                                        <option value="" <?php if ($sample_cat_status == '') echo "Selected"; ?> ></option>
                                                                        <option value="Available" <?php if ($sample_cat_status == 'Available') echo "Selected"; ?> >Available</option>
                                                                        <option value="Not Available" <?php if ($sample_cat_status == 'Not Available') echo "Selected"; ?> >Not Available</option>

                                                                        <option value="Received" <?php if ($sample_cat_status == 'Received') echo "Selected"; ?>>Received</option>
                                                                        <option value="Not Received" <?php if ($sample_cat_status == 'Not Received') echo "Selected"; ?> >Not Received</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="input-medium" name="sample_cat_status_date" id="sample_cat_status_date" value="<?php echo $sample_cat_status_date; ?>" />
                                                                </td>
                                                            </tr>
                                                        </table>

                                                    </div>
                                                </div>

                                                <div class="col-sm-2 col-md-12">
                                                    <div class="thumbnail">
                                                        <div class="form-group">

                                                     <div class="col-sm-12">
                                                            <span class="label label-primary"> Remarks Category</span>
                                                            
                                                            <select name="remarks_category">
                                                                <option <?php if($remarks_category=="") echo "Selected"?>></option>
                                                                <option value="Material" <?php if($remarks_category=="Material") echo "Selected"?>>Material</option>
                                                                <option value="Workmanship" <?php if($remarks_category=="Workmanship") echo "Selected"?>>Workmanship</option>
                                                                <option value="Technical" <?php if($remarks_category=="Technical") echo "Selected"?>>Technical</option>
                                                            </select>

                                                        </div>

                                                            <div class="col-sm-12">
                                                                <span class="label label-primary"> Remarks</span>
                                                                <input type="hidden" name="pre_remarks" value="<?php echo $remarks; ?>"/>
                                                                <textarea type="text" name="remarks"  class="form-control"><?php echo $remarks; ?></textarea>
                                                            </div>

                                                            <div class="col-sm-12">
                                                                <span class="label label-primary"> Remarks2</span>
                                                                <input type="hidden" name="pre_remarks2" value="<?php echo $remarks2; ?>"/>
                                                                <textarea type="text" name="remarks2"  class="form-control"><?php echo $remarks2; ?></textarea>
                                                            </div>

                                                            <div class="col-sm-12">
                                                                <span class="label label-primary"> Remarks3</span>
                                                                <input type="hidden" name="pre_remarks3" value="<?php echo $remarks3; ?>"/>
                                                                <textarea type="text" name="remarks3"  class="form-control"><?php echo $remarks3; ?></textarea>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                      <div class="col-sm-2 col-md-12">
                                                <div class="thumbnail">
                                                    <div class="form-group">

                                                     <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Category</span>
                                                            
                                                            <select name="remake_category">
                                                                <option <?php if($remake_category=="") echo "Selected"?>></option>
                                                                <option value="Material" <?php if($remake_category=="Material") echo "Selected"?>>Material</option>
                                                                <option value="Workmanship" <?php if($remake_category=="Workmanship") echo "Selected"?>>Workmanship</option>
                                                                <option value="Technical" <?php if($remake_category=="Technical") echo "Selected"?>>Technical</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Reason</span>
                                                            <textarea type="text" name="remake_reason"  class="form-control">
                                                                <?php echo $remake_reason; ?>
                                                            </textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                                <div class="col-sm-2 col-md-12">
                                                    <div class="thumbnail">
                                                        <table>							
                                                            <tr>
                                                                <td class="label">	Picture</td>
                                                                <td>
                                                                    <input type='file' name="sample_img[]"  accept="image/x-png, image/gif, image/jpeg" onchange="readURL(this);" />
                                                                    <?php if ($picture != '') echo "<img src='sample_img/" . $picture . "'/>"; ?>
                                                                    <img id="blah" src="#" alt=""   />
                                                                </td>
                                                            <tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="span6">
                                <div class="widget">
                                    <div class="widget-title">
                                        Uploaded Data
                                    </div>
                                    <div class="padded">				
                                        <?php
                                        $query = "SELECT [sl]
								  ,[sample_order_id]
								  ,[element_id]
								  ,[element]
								  ,[material]
								  ,[um]
								  ,[entry_date]
							  FROM [tbl_sample_material_dtls] where sample_order_id=$sample_order_id order by sl";

                                        $rs_dtls = odbc_exec($conn_db, $query);

                                        if (odbc_num_rows($rs_dtls) > 0) {

                                            echo '<table id="sample_material" class="table-bordered">
										<tr>
										<th>SL</th>
										<th>Element</th>
										<th class="label">Material</th>
										<th ><span class="label">UM</span></th>
										<th><a href="#" id="cmd_add_row">Add Row</a></th>
										</tr>';
                                            while (odbc_fetch_row($rs_dtls)) {

                                                $sl = odbc_result($rs_dtls, 'element_id');
                                                $element = odbc_result($rs_dtls, 'element');
                                                $material = odbc_result($rs_dtls, 'material');
                                                $um = odbc_result($rs_dtls, 'um');

                                                echo'<tr>';
                                                echo '<td><input type="hidden" name="sl[]" value="' . $sl . '"/><span class="label">' . $sl . '</span></td>';
                                                echo '<td><input type="hidden" name="element[]" value="' . $element . '"/>' . $element . '</td>';
                                                echo '<td><input type="text"  name="material[]" value="' . $material . '"/></td>';
                                                echo '<td><input type="text" style="width:50px;" name="um[]" value="' . $um . '"/></td><td></td>';
                                                echo'</tr>';
                                            }
                                        } else {
                                            echo '<table id="sample_material" class="table-bordered">
										<tr>
										<th>SL</th>
										<th>Element</th>
										<th class="label">Material</th>
										<th ><span class="label">UM</span></th>
                                                                                <th><a href="#" id="cmd_add_row">Add Row</a></th>
										</tr>';
                                        }
                                        echo '</table>';
                                        //echo '<a href="#" id="cmd_add_row">Add Row</a>';
                                        ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </form>

            <?php
        }

        /*
          Update Sample Order
         */

        function sample_order_update_submit() {
            include('admin/connection.php');
            $sample_order_id = $_POST['sample_order_id'];
            $user_id = $_SESSION['SESS_MEMBER_ID'];

            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                $msg = "Form Already Submitted ";
                message($msg);
                return false;
            endif;
            $_SESSION['prevFormID'] = $_POST['user_from_id'];


            $Return = odbc_autocommit($conn_db, FALSE);

            if (isset($_POST['sample_duplicate']) && $_POST['sample_duplicate'] == 'sample_duplicate') {
                $input = $_POST['sample_order_no'];
                $arr = array();
                $array = explode('#', $input);  //parse the string
                $order_no = $array[0];    //take 1st part
                $duplicate_no = $array[1];   //take 2nd part


                odbc_exec($conn_db, "UPDATE [tbl_serial_manage] SET sample_order_id=sample_order_id+1"); // Serial Manage

                $sample_order_id = ReturnFieldValue("tbl_serial_manage", "", "sample_order_id");


                $query_sql = "INSERT INTO [tbl_sample_duplicate_no_manage]
						([sample_order_id],[sample_order_no],[duplicate_no])
						VALUES
						($sample_order_id,'$order_no','$duplicate_no')";
                odbc_exec($conn_db, $query_sql);


                $customer = array();
                $sample_order_no = clean($_POST['sample_order_no']);
                $sample_type = clean($_POST['sample_type']);
                $cust_code_ID = clean($_POST['cust_code']);
                $cust_code = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_code"));
                $cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_name"));
                $apex_sales_part = clean($_POST['apex_sales_part']);
                $old_apex_aritcle = clean($_POST['old_apex_aritcle']);
                $last = clean($_POST['last']);
                $group_no = clean($_POST['group_no']);
                $season = $_POST['season'];
                $season_year = $_POST['season_year'];

                $s_order=$_POST['order'];
                $s_seq=$_POST['seq'];
                $project=$_POST['project'];



                $last = mb_strtoupper(ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "last"));
                $pair = clean($_POST['pair']);
                if ($pair == '')
                    $pair = 0;
                $size = clean($_POST['size']);
                if ($size == '')
                    $size = 0;
                $sock_label = clean($_POST['sock_label']);
                $sock_design = clean($_POST['sock_design']);
                $request_date = date("Y-m-d", strtotime(clean($_POST['request_date'])));
                $delivery_date = date("Y-m-d", strtotime(clean($_POST['delivery_date'])));
                $awb_no = clean($_POST['awb_no']);
                $awb_no2 = clean($_POST['awb_no2']);
                $dispatch_date = date("Y-m-d", strtotime(clean($_POST['dispatch_date'])));
                $pd = clean($_POST['pd']);
                $sample_status = clean($_POST['sample_status']);
                $approval = clean($_POST['approval']);
                $approved_date = date("Y-m-d", strtotime(clean($_POST['approved_date'])));
                $agent_responsable = clean($_POST['agent_responsable']);
                $pd_sl_no = clean($_POST['pd_sl_no']);
                $remarks = clean($_POST['remarks']);
                $remarks2 = clean($_POST['remarks2']);
                $remarks3 = clean($_POST['remarks3']);
                $sample_cat = clean($_POST['sample_cat']);
                $sample_cat_status = clean($_POST['sample_cat_status']);
                $sample_cat_status_date = date("Y-m-d", strtotime(clean($_POST['sample_cat_status_date'])));
                $user_name = $_SESSION["SESS_MEMBER_ID"];
                $entry_date = date('Y-m-d');
                $update_date = date('Y-m-d H:i:s');
                $img_name = '';



                $sample_level=$_POST['sample_level'];
                $remarks_category=$_POST['remarks_category'];
                $remake_category=$_POST['remake_category'];
                $remake_reason=$_POST['remake_reason'];


                if (isset($_FILES['sample_img'])) {
                    for ($i = 0; $i < count($_FILES['sample_img']['name']); $i++) {
                        $name = $_FILES['sample_img']['name'][$i];
                        if (strlen($name) > 0) {
                            list($txt, $ext) = explode(".", $name);
                            $ext = explode('.', basename($_FILES['sample_img']['name'][$i]));
                            $target_path = "sample_img/";
                            $target_path = $target_path . $sample_order_id . "_" . $txt . "." . $ext[count($ext) - 1];
                            if (move_uploaded_file($_FILES['sample_img']['tmp_name'][$i], $target_path)) {
                                $img_name = $sample_order_id . "_" . $txt . "." . $ext[count($ext) - 1];
                                ;
                            }
                        }
                    }
                }

                        $sql = "INSERT INTO [tbl_sample_order]
                               ([sample_order_id],[sample_order_no],[sample_type],[cust_code],[cust_name]
                               ,[apex_sales_part],[old_apex_aritcle],[last],[group_no],[pre_group_no],[season],[season_year]
                               ,[pair],[size],[sock_label]
                               ,[sock_design],[request_date],[delivery_date],[awb_no],[awb_no2]
                               ,[pd],[dispatch_date],[sample_status]
                               ,[approval],[approved_date],[agent_responsable],[pd_sl_no]
                               ,[remarks],[remarks2],[remarks3]
                               ,[sample_cat],[sample_cat_status],[sample_cat_status_date]
                               ,[sample_level],[remarks_category],[remake_category],[remake_reason]
                               ,[picture],[valid],[user_name],[entry_date],[s_order],[s_seq],[project])
                                VALUES
                               ($sample_order_id,'$sample_order_no','$sample_type','$cust_code','$cust_name',
                               '$apex_sales_part','$old_apex_aritcle','$last','$group_no','$group_no','$season','$season_year',
                                $pair, '$size','$sock_label',
                               '$sock_design', '$request_date','$delivery_date','$awb_no','$awb_no2',
                               '$pd','$dispatch_date','$sample_status',
                               '$approval','$approved_date', '$agent_responsable','$pd_sl_no',
                               '$remarks','$remarks2','$remarks3',
                               '$sample_cat','$sample_cat_status','$sample_cat_status_date',
                               '$sample_level','$remarks_category','$remake_category','$remake_reason',
                               '$img_name',1,'$user_name','$entry_date',$s_order, $s_seq, '$project')";

                odbc_exec($conn_db, $sql);

                $sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id=$sample_order_id";
                odbc_exec($conn_db, $sql_history);


                if ($remarks != '' || $remarks2 != '' || $remarks != '') {
                    $query = "INSERT INTO [tbl_sample_remarks_history]
				([sample_order_id]
				,[remarks]
				,[remarks2]
				,[remarks3]
				,[update_date]
				,[update_time])
				VALUES
				($sample_order_id,
				,'$remarks'
				,'$remarks2'
				,'$remarks3'
				,'$entry_date'
				,'$update_date')";
                    odbc_exec($conn_db, $sql_history);
                }


                $val = '';


                $sl = $_POST['sl'];
                $element = $_POST['element'];
                $material = $_POST['material'];
                $um = $_POST['um'];

                if (isset($sl)) {
                    foreach ($sl as $i => $sl1) {
                        $element1 = $element[$i];
                        $material1 = $_POST['material'][$i];
                        $um1 = $um[$i];
                        $val.="($sample_order_id,'$sl1','$element1','$material1','$um1','$entry_date'),";
                    }
                    $val = rtrim($val, ',');
                    $query = "INSERT INTO [dbo].[tbl_sample_material_dtls]
						([sample_order_id]
						,[element_id]
						,[element]
						,[material]
						,[um]
						,[entry_date])
						VALUES
						$val";
                    odbc_exec($conn_db, $query);

                    $sql_history = "INSERT INTO tbl_sample_material_dtls_history SELECT * FROM tbl_sample_material_dtls where sample_order_id=$sample_order_id";
                    odbc_exec($conn_db, $sql_history);
                }
            } // Create Copy End
            else {
                $customer = array();
                $sample_order_no = clean($_POST['sample_order_no']);
                $sample_type = clean($_POST['sample_type']);
                $cust_code_ID = clean($_POST['cust_code']);
                $cust_code = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_code"));
                $cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_name"));
                $apex_sales_part = clean($_POST['apex_sales_part']);
                $old_apex_aritcle = clean($_POST['old_apex_aritcle']);
                $last = clean($_POST['last']);
                $last = mb_strtoupper(ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "last"));
                $pair = clean($_POST['pair']);
                if ($pair == '')
                    $pair = 0;

                $size = clean($_POST['size']);
                if ($size == '')
                    $size = 0;

                $sock_label = clean($_POST['sock_label']);
                $sock_design = clean($_POST['sock_design']);
                $request_date = date("Y-m-d", strtotime(clean($_POST['request_date'])));
                $delivery_date = date("Y-m-d", strtotime(clean($_POST['delivery_date'])));
                $awb_no = clean($_POST['awb_no']);
                $awb_no2 = clean($_POST['awb_no2']);
                $dispatch_date = date("Y-m-d", strtotime(clean($_POST['dispatch_date'])));
                $pd = clean($_POST['pd']);
                $sample_status = clean($_POST['sample_status']);
                $approval = clean($_POST['approval']);
                $approved_date = clean($_POST['approved_date']);
                $agent_responsable = clean($_POST['agent_responsable']);
                $pd_sl_no = clean($_POST['pd_sl_no']);
                $remarks = clean($_POST['remarks']);
                $remarks2 = clean($_POST['remarks2']);
                $remarks3 = clean($_POST['remarks3']);
                $pre_remarks = clean($_POST['pre_remarks']);
                $pre_remarks2 = clean($_POST['pre_remarks2']);
                $pre_remarks3 = clean($_POST['pre_remarks3']);
                $sample_cat = clean($_POST['sample_cat']);
                $sample_cat_status = clean($_POST['sample_cat_status']);
                $sample_cat_status_date = date("Y-m-d", strtotime(clean($_POST['sample_cat_status_date'])));
                $valid = clean($_POST['valid']);
                $user_name = $_SESSION["SESS_MEMBER_ID"];
                $entry_date = date('Y-m-d');
                $update_date = date('Y-m-d H:i:s');
				$group_no=$_POST['group_no'];

                $season=$_POST["season"];
                $season_year=$_POST["season_year"];
                $s_order=$_POST["order"];
                $s_seq=$_POST["seq"];
                $project=$_POST["project"];


                $sample_level=$_POST['sample_level'];
                $remarks_category=$_POST['remarks_category'];
                $remake_category=$_POST['remake_category'];
                $remake_reason=$_POST['remake_reason'];



            $sql = "UPDATE [tbl_sample_order] 
					SET
						[sample_order_no]='$sample_order_no'
						,[sample_type]='$sample_type'
						,[cust_code]='$cust_code',[cust_name]='$cust_name'
						,[apex_sales_part]='$apex_sales_part',[old_apex_aritcle]='$old_apex_aritcle',[last]='$last'
						,[pair]= $pair,[size]='$size',[sock_label]='$sock_label'
						,[sock_design]='$sock_design',[request_date]='$request_date',[delivery_date]='$delivery_date'
						,[awb_no]='$awb_no',[awb_no2]='$awb_no2'
						,[pd]='$pd',[dispatch_date]='$dispatch_date',[sample_status]='$sample_status'
						,[approval]='$approval',[approved_date]='$approved_date'
						,[agent_responsable]='$agent_responsable',[pd_sl_no]='$pd_sl_no'
						,[remarks]='$remarks',[remarks2]='$remarks2',[remarks3]='$remarks3'
						,[sample_cat]='$sample_cat'
						,[sample_cat_status]='$sample_cat_status'
						,[sample_cat_status_date]='$sample_cat_status_date'
						,[user_name]='$user_name',[update_date]='$update_date', [valid]=$valid
						,[group_no]='$group_no'
                        ,sample_level='$sample_level',remarks_category='$remarks_category', remake_category='$remake_category', remake_reason='$remake_reason'
                        ,season='$season', season_year=$season_year, s_order=$s_order, s_seq=$s_seq, project='$project'
					WHERE [sample_order_id]=$sample_order_id;";

                odbc_exec($conn_db, $sql);

                $img_name = '';

                if (isset($_FILES['sample_img'])) {
                    for ($i = 0; $i < count($_FILES['sample_img']['name']); $i++) {
                        $name = $_FILES['sample_img']['name'][$i];
                        if (strlen($name) > 0) {
                            list($txt, $ext) = explode(".", $name);
                            $ext = explode('.', basename($_FILES['sample_img']['name'][$i]));
                            $target_path = "sample_img/";
                            $target_path = $target_path . $sample_order_id . "_" . $txt . "." . $ext[count($ext) - 1];
                            if (move_uploaded_file($_FILES['sample_img']['tmp_name'][$i], $target_path)) {
                                $img_name = $sample_order_id . "_" . $txt . "." . $ext[count($ext) - 1];
                                $sql = "UPDATE [tbl_sample_order] 
									SET	[picture]='$img_name'
									WHERE [sample_order_id]=$sample_order_id;";
                                odbc_exec($conn_db, $sql);
                            }
                        }
                    }
                }

                /* insert into	 history */
                $sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id=$sample_order_id";
                odbc_exec($conn_db, $sql_history);

                if ($remarks != $pre_remarks || $remarks2 != $pre_remarks2 || $remarks3 != $pre_remarks3) {
                    $query = "INSERT INTO [tbl_sample_remarks_history]
						([sample_order_id],[remarks],[remarks2],[remarks3]
						,[update_date],[update_time])
						VALUES
						($sample_order_id,'$remarks','$remarks2'
						,'$remarks3','$entry_date','$update_date')";
                    odbc_exec($conn_db, $query);
                }

                $sql = "DELETE FROM tbl_sample_material_dtls WHERE [sample_order_id]=$sample_order_id ";
                odbc_exec($conn_db, $sql);

                $val = '';
                $sl = $_POST['sl'];
                $element = $_POST['element'];
                $material = $_POST['material'];
                $um = $_POST['um'];

                if (isset($sl)) {
                    foreach ($sl as $i => $sl1) {
                        $element1 = $element[$i];
                        $material1 = $_POST['material'][$i];
                        $um1 = $um[$i];
                        $val.="($sample_order_id,'$sl1','$element1','$material1','$um1','$entry_date','$update_date'),";
                    }
                    $val = rtrim($val, ',');
                    $query = "INSERT INTO [dbo].[tbl_sample_material_dtls]
						([sample_order_id],[element_id],[element],[material]
						,[um],[entry_date],[update_date])
						VALUES	$val";
                    odbc_exec($conn_db, $query);

                    $sql_history = "INSERT INTO tbl_sample_material_dtls_history SELECT * FROM tbl_sample_material_dtls where sample_order_id=$sample_order_id";
                    odbc_exec($conn_db, $sql_history);
                }
            }
            if (!odbc_error()) {
                odbc_commit($conn_db);
                echo '<script language="javascript">	alert("sample Order ' . $sample_order_id . ' Update Successfully");	</script>';
                $_SESSION["order_save_success"] = "Order ID '.$sample_order_id.' Update Successfully";
                search_sample_order();
            } else
                odbc_rollback($conn_db);

            odbc_close($conn_db);
        }

        function sample_approval_remarks_info() {
            ?>


            <form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
                <input type="hidden" name="sql" value="sample_approval_remarks_info_submit" />

                <div class="sidebar">


                    <ul>
                        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                        <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                        <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                    </ul>

                </div>

                <div class="main-area">			
                    <div class="table-content">
                        <div class="container-fluid">
                            <div class="row-fluid">
                                <div class="span2" style="text-align:right;">
                                    <div class="widget">
                                        <div class="widget-title">
                                            <h4>Sample </h4><h4>Search Area</h4>
                                        </div>
                                        <div class="padded">
                                            Remarks Date		<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
                                            Approved Date 		<input class="chkbox" type="checkbox" name="ee" value="ee"  /> <br/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row-fluid">
                                <div class="padded">
                                    <div class="span4" id="dd">
                                        <div class="widget">
                                            <span class="label">Remarks Update Date</span>
                                            <table >

                                                <tr><td>Date From :</td><td><input type="text" name="remarks_date_from" id="remarks_date_from" /></td></tr>
                                                <tr><td>Date To :</td><td><input type="text" name="remarks_date_to" id="remarks_date_to" /></td></tr>

                                            </table>
                                        </div>
                                    </div>

                                    <div class="span4" id="ee">
                                        <div class="widget">
                                            <span class="label">Approved Date</span>
                                            <table>

                                                <tr><td>Date From :</td><td><input type="text" name="approved_date_from" id="approved_date_from" /></td></tr>
                                                <tr><td>Date To :</td><td><input type="text" name="approved_date_to" id="approved_date_to" /></td></tr>

                                            </table>
                                        </div>
                                    </div>						

                                </div>

                                <button type="submit" class="btn">Search</button>	
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>

    </form>

    <?php
}

function sample_approval_remarks_info_submit() {
    ?>

    <div class="sidebar">


        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
        </ul>

    </div>

    <div class="main-area">			
        <div class="table-content">
            <div class="container-fluid">
                <div class="row-fluid">

                    <?php
                    require("admin/connection.php");
                    $condition = '';

                    if (isset($_POST['dd'])) {
                        $remarks_date_from = $_POST['remarks_date_from'];
                        $remarks_date_to = $_POST['remarks_date_to'];
                        $condition.=" and sample_order_id in(select sample_order_id from tbl_sample_remarks_history where update_date between'$remarks_date_from' and '$remarks_date_to')";
                    }

                    if (isset($_POST['ee'])) {
                        $approved_date_from = $_POST['approved_date_from'];
                        $approved_date_to = $_POST['approved_date_to'];

                        $condition.=" and approved_date between '$approved_date_from' and '$approved_date_to' ";
                    }


                    $sql = "  SELECT [sample_order_id],[sample_order_no],[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[last],
						upper_Leather_1,[pair],[size],convert (varchar,[request_date],103) as request_date ,
						convert (varchar,[delivery_date],103) as delivery_date, [pd],
						convert(varchar,[dispatch_date],103) as dispatch_date,[sample_status],[approval],
						convert(varchar,[approved_date],103) as approved_date ,[sample_type] as order_type,[awb_no],[awb_no2] ,
						[remarks],[remarks2] ,[remarks3]
			 FROM (
			 SELECT	 material,element,sample_order_id,[sample_order_no],[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[last],
						[pair],[size],[request_date] ,
						[delivery_date], [pd],
						[dispatch_date],[sample_status],[approval],
						[approved_date] ,[sample_type],[awb_no],[awb_no2] ,
						[remarks],[remarks2] ,[remarks3]
			FROM [view_sample] WHERE  valid=1 $condition
			) as X
			PIVOT (
			min(material)
			for element in (upper_Leather_1)
			) as PVT order by sample_order_id";

                    $table_name = "Remarks & Approval wise";
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = $table_name;
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                    $rs = odbc_exec($conn_db, $sql);
                    $rss = odbc_exec($conn_db, $sql);

                    $fields = odbc_num_fields($rs);

                    echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>	';

                    echo '<div class="table-responsive"><table class="table table-condensed table-hover table-heading table-datatable" id="datatable-2">
				<thead>
					<tr>';
                    for ($x = 1; $x <= $fields; $x++) {

                        echo '<th>' . str_replace("_", " ", strtoupper(odbc_field_name($rs, $x))) . '</th>';
                    }
                    echo '		</tr>
				</thead>
				<tbody>';
                    $rid = 0;
                    while (odbc_fetch_row($rss)) {
                        $rid++;
                        echo '<tr class="r_row"  id="' . $rid . '">';
                        for ($x = 1; $x <= $fields; $x++) {

                            echo '<td>' . odbc_result($rss, $x) . '</td>';
                        }
                        echo '</tr>';
                    }
                    echo '</tbody></table></div>';
                }



/**
MDL Sample Info
Date: 12 August 2020
**/

function mdl_sample_info(){

    $user_id = $_SESSION['SESS_MEMBER_ID'];
            ?>

            <div class="sidebar">


                <ul>

                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                    <li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                    </li>
                </ul>

            </div>

            <div class="main-area">


                <div class="table-content">

                    <div class="headerbar">
                        <div style="padding:1px;">
                            <h4>GA2 Sample Search Form</h4>
                        </div>
                    </div>      



                    <div class="container-fluid">
                        <div class="row-fluid">
                            <form method="post" action="home.php">
                                <input type="hidden" name="sql" value="mdl_sample_info_submit">
                            <div class="span3">
                                <div class="widget">
                                    <div class="widget-title">
                                        <h5>Search</h5>
                                    </div>

                                    <div class="padded">                    
                                        <table>
                                            <tr>
                                                <td> SEASON</td>
                                                <td>
                                                   <select name="season" class="input-mini">
                                        <option value="IAPEX">AW</option>
                                        <option value="EAPEX">SS</option>
                                    </select>
                                    
                                    <select name="season_year"  class="input-mini">
                                        <?php

                                            for($i=date("Y")+1; $i>=2018;$i--){
                                                echo '<option value="'.$i.'">'.($i-2000).'</option>';
                                            }
                                        ?>
                                    </select> 
                                                </td>
                                            </tr>
                                            
                                        </table>



                                    </div>
                                    <div class="panel-footer">
                                        <button type="submit" class="btn btn-default">Search</button>
                                    </div>
                                </div>

                            </div><!--div span3-->
                        </form>

                            <div class="span8">
                                <div class="widget">
                                    <div class="widget-title">
                                        <h5>Search Result/s</h5>
                                    </div>

                                    <div class="padded">
                                       
                                    </div>
                                </div>


                            </div><!--span9-->
                        </div><!-- div row fluid-->
                    </div>
                </div>
            </div>


            <?php

}


function mdl_sample_info_submit(){

    include("admin/connection.php");

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $ssn=$_POST["season"];
    $ssn_year=$_POST["season_year"];
    $season=$ssn_year.$ssn;

            ?>

            <div class="sidebar">


                <ul>

                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                    <li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                    </li>
                </ul>

            </div>

            <div class="main-area">


                <div class="table-content">

                    <div class="headerbar">
                        <div style="padding:1px;">
                            <h4>GA2 Sample Search Form</h4>
                        </div>
                    </div>      



                    <div class="container-fluid">
                        <div class="row-fluid">
                            <form method="post" action="home.php">
                                <input type="hidden" name="sql" value="mdl_sample_info_submit">
                            <div class="span3">
                                <div class="widget">
                                    <div class="widget-title">
                                        <h5>Search</h5>
                                    </div>

                                    <div class="padded">                    
                                        <table>
                                            <tr>
                                                <td> SEASON</td>
                                                <td>
                                                    <select name="season" class="input-mini">
                                                            <option value="IAPEX">AW</option>
                                                            <option value="EAPEX">SS</option>
                                                        </select>
                                                        
                                                        <select name="season_year"  class="input-mini">
                                                            <?php

                                                                for($i=date("Y")+1; $i>=2018;$i--){
                                                                    echo '<option value="'.$i.'">'.($i-2000).'</option>';
                                                                }
                                                            ?>
                                                        </select> 
                                                </td>
                                            </tr>
                                            
                                        </table>



                                    </div>
                                    <div class="panel-footer">
                                        <button type="submit" class="btn btn-default">Search</button>
                                    </div>
                                </div>

                            </div><!--div span3-->
                        </form>

                            <div class="span8">
                                <div class="widget">
                                    <div class="widget-title">
                                        <h5>Search Result/s for Season <?php echo $season;?></h5>
                                    </div>

                                    <div class="padded table-responsive">
<?php

/*[LEATHER-2],
[LEATHER-3],
[LEATHER-4],
[LEATHER-5],
[LINING-1],
[LINING-2],
[SOCKS MATERIAL 1],
[OUT SOLE]*/
$query="
SELECT sample_order_no ,   apex_sales_part, last,cust_code,cust_name,size,order_date, wanted_date, dl,
[LEATHER-1],
[LEATHER-2],
[LEATHER-3],
[LEATHER-4],
[LEATHER-5],
[LINING-1],
[LINING-2],
[SOCKS MATERIAL 1],
[OUT SOLE]


FROM 
(
select s.sample_order_no, s.CODART apex_sales_part, a.last, cust_code, s.RAGSOC cust_name, MISURA size, DTORD order_date, DT_CONS wanted_date, FACTORY dl , e.element, m.CODART as material
from view_mdl_sample_with_srf_no s
left outer join MDL_V_CUSTOMER_ELEM_ORDER m on m.PREFISSO =s.PREFISSO and m.nordcli=s.nordcli and m.nrigocl=s.nrigocl
and ID in(1,2,3,4,5,6,7,503,60)
left outer join tbl_part_material e on m.ID= e.ELEM_ID_IT
left outer join tbl_article_last a on s.CODART=a.apex_sales_part
left outer join MDL_CUSTOMER_MAP c on s.CODCF=c.CODCF

where 
s.PREFISSO='$season'

) AS SourceTable  
PIVOT  
(  
max(material)  
FOR element IN ([OUT SOLE],
[LEATHER-1],
[LEATHER-2],
[LEATHER-5],
[SOCKS MATERIAL 1],
[LEATHER-3],
[LEATHER-4],
[LINING-1],
[LINING-2])  
) AS PivotTable";

 $table_name = "Sample Information from MDL";
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = $table_name;
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;


                    echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a> ';

$res=odbc_exec($conn_db, $query);
$sTable=' class="table table-bordered table-condensed"';
$sRow="";
echo ODBCToHTMLTable($res, $sTable, $sRow);

?>

                                       
                                    </div>
                                </div>


                            </div><!--span9-->
                        </div><!-- div row fluid-->
                    </div>
                </div>
            </div>


            <?php
    
}









                ?>		

                <script>
                    $(function () {

                        rowid = 0;

                        //$("#cust").select2();
                        //$("#cust_name").select2();

                        /* 				$('.drop').live('click', function(){
                         var id = $(this).attr('id');
                         var r= confirm("Do you want to remove this row?");
                         if(r==true){
                         $(this).parents('tr').remove();
                         }
                         }); */

                        $.ajax({
                            type: "POST",
                            url: "ajax_material_element.php",
                            cache: false,
                            success: function (html)
                            {
                                $('#element').html(html);
                            }
                        });


                        $('#cmd_add_row').live('click', function () {

                            var element = '#element' + rowid;
                            $.ajax({
                                type: "POST",
                                url: "ajax_material_element.php",
                                cache: false,
                                success: function (html)
                                {
                                    $(element).html(html);
                                }
                            });

                            var slVal = 100 + rowid;

                            var newrow = '<tr id="row_add' + rowid + '"><td><input type="hidden" name="sl[]" value="' + slVal + '" ><span class="label">' + slVal + '</span></td><td><select name="element[]" id="element' + rowid + '" class="input-medium" ><option></option></select></td><td><input type="text"  name="material[]" /></td><td><input type="text" style="width:50px;" name="um[]" /></td><td><a href="#" id="' + rowid + '"  class="drop" name="drop"> <i class="fa fa-trash-o fa-lg"></i> Remove</a> </td></tr>';

                            $("table#sample_material tr:last").after(newrow);
                            var aaa = '#ass_code_' + rowid;
                            $(aaa).focus();
                            rowid++;
                        });

                        //create a copy of sample and generate a sample order number 
                        $('.drop').live('click', function () {
                            var id = $(this).attr('id');
                            var r = confirm("Do you want to remove this row?");
                            if (r == true) {
                                // var id = ele.id;
                                //id=id-1;
                                var row = "#row_add" + id;
                                // var whichtr = $(this).closest("tr");
                                //	whichtr.remove();

                                $(row).remove();
                            }

                        });



                        $('#sample_duplicate').change(function () {
                            var input = $('#sample_order_no').val();
                            var sql_sample_update = $('#sql_sample_update').val();


                            if ($(this).is(':checked') == true) {
                                var sample_order_no;

                                $.ajax({
                                    type: "POST",
                                    url: "ajax_sample_order_no.php",
                                    data: {sample_order_no: input},
                                    dataType: 'json',
                                    success: function (data) {
                                        var str = data;
                                        console.log(data);
                                        var ss = data[0];
                                        var ss1 = 0;
                                        ss1 = data[1];

                                        if (typeof ss1 == 'undefined') {
                                            ss1 = 0;
                                        }
                                        ss1++;
                                        var name = ss + '#' + ss1;
                                        $('#sample_order_no').val(name);
                                        $('#sql_sample_update').val('sample_order_submit');
                                        $("#sample_order_no").prop({readOnly: true});

                                    }
                                });

                            } else {
                                var smp_ord_no = $('#smp_ord_no').val();
                                console.log(smp_ord_no);

                                $('#sample_order_no').val(smp_ord_no);
                                $('#sql_sample_update').val(sql_sample_update);
                                $("#sample_order_no").prop({readOnly: false});

                            }
                        });

                        // end create a copy of sample.

                        $('#sample_search').delayKeyup(function (el) {

                            // alert(el.val());
                            var q = el.val();
                            var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
                            var field_name = $('#field_name').val();
                            var input = "input=" + q + "&user_id=" + user_id + "&field_name=" + field_name;

                            $('#result_order_details').fadeOut('');

                            $.get("sample_order_search_result.php?" + input, function (data) {
                                if (q) {
                                    $("#search_result").html(data);
                                    $('#result_order_details').fadeIn();
                                } else {

                                    $("#search_result").html("");

                                }
                            });


                        }, 1500);


                        $('#request_date').datepicker({
                            format: "yyyy-mm-dd"
                        }).on('changeDate', function () {
                            $('#request_date')[0].focus();
                            $(this).datepicker("hide");
                        });


                        $('#request_date').keypress(function (event) {
                            if (event.keyCode == 9 || event.keyCode == 13)
                                $('#request_date').datepicker('hide');
                        });

                        //delivery date

                        $('#delivery_date').datepicker({
                            format: "yyyy-mm-dd"
                        }).on('changeDate', function () {
                            $('#delivery_date')[0].focus();
                            $(this).datepicker("hide");
                        });


                        $('#delivery_date').keypress(function (event) {
                            if (event.keyCode == 9 || event.keyCode == 13)
                                $('#delivery_date').datepicker('hide');
                        });

                        $('#dispatch_date').datepicker({
                            format: "yyyy-mm-dd"
                        }).on('changeDate', function () {
                            $('#dispatch_date')[0].focus();
                            $(this).datepicker("hide");
                        });


                        $('#dispatch_date').keypress(function (event) {
                            if (event.keyCode == 9 || event.keyCode == 13)
                                $('#dispatch_date').datepicker('hide');
                        });

                        $('#approved_date').datepicker({
                            format: "yyyy-mm-dd"
                        }).on('changeDate', function () {
                            $('#approved_date')[0].focus();
                            $(this).datepicker("hide");
                        });

                        $('#approved_date').keypress(function (event) {
                            if (event.keyCode == 9 || event.keyCode == 13)
                                $('#approved_date').datepicker('hide');
                        });


                        $('#tag_cat_status_date').datepicker({
                            format: "yyyy-mm-dd"
                        }).on('changeDate', function () {
                            $('#tag_cat_status_date')[0].focus();
                            $(this).datepicker("hide");
                        });

                        $('#tag_cat_status_date').keypress(function (event) {
                            if (event.keyCode == 9 || event.keyCode == 13)
                                $('#tag_cat_status_date').datepicker('hide');
                        });

                        $('#sample_cat_status_date').datepicker({
                            format: "yyyy-mm-dd"
                        }).on('changeDate', function () {
                            $('#sample_cat_status_date')[0].focus();
                            $(this).datepicker("hide");
                        });

                        $('#sample_cat_status_date').keypress(function (event) {
                            if (event.keyCode == 9 || event.keyCode == 13)
                                $('#sample_cat_status_date').datepicker('hide');
                        });


                        $('#sample_duplicate').change(function () {
                            if ($(this).is(':checked') == true) {

                            } else {
                            }
                        });


                    });

                    function readURL(input) {
                        if (input.files && input.files[0]) {
                            var reader = new FileReader();

                            reader.onload = function (e) {
                                $('#blah')
                                        .attr('src', e.target.result)
                                        .width(350);
                                //.height(350);

                            };

                            reader.readAsDataURL(input.files[0]);
                        }
                    }


                </script>

