<?php

function search_sample_approval_update() {
    ?>

    <div class="sidebar">

        <form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
            <input type="hidden" name="sql" value="sample_approval_update_form" />
            <ul>
                <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                <li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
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
                                <h4>Search </h4>
                                <h4>For Approval Update</h4>
                            </div>
                            <div class="padded">

                                Delivery Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
                                PD 	<input class="chkbox" type="checkbox" name="bb" value="bb" > <br/>
                        <!--	PO No. 	 <input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/> -->
                                customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
                                Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
                                Season	<input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>

                            </div>
                        </div>				
                    </div>

                    <div class="span10">
                        <div class="widget" id="search_option_im">
                            <div class="widget-title">

                                <div class="row-fluid">

                                    <div class="span8">	
                                        <button type="submit" id="search_btn" name="om_search_option"> Search </button>
                                    </div>
                                    <!--
                                    <div class="span1">
                                                                    <span class="label">Order Status</span>
                                    </div>
                                    <div class="span1">
                                                                    <input type="radio" name="order_status" value="1" checked /> Active
                                    </div>
                                    <div class="span1">
                                    
                                    <input type="radio" name="order_status" value="0" /> Cancel	
                                    </div>
                                    <div class="span1">
                                                                    <input type="radio" name="order_status" value="2" /> All
                                    </div>
                                    -->
                                </div>

                            </div>

                            <div class="padded">
                                <div class="container-fluid">
                                    <div class="row-fluid">
                                        <div class="span4" id="aa">
                                            <div class="widget">
                                                <span class="label">Delivery date</span>
                                                <table >
                                                    <tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="delivery_date_from" placeholder="yyyy-mm-dd" /></td></tr>
                                                    <tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="delivery_date_to" placeholder="yyyy-mm-dd"/></td></tr>
                                                </table>
                                            </div>
                                        </div>


                                        <div class="span4" id="bb">
                                            <div class="widget">
                                                <table>

                                                    <tr><td ><span class="label">PD</span><br /></td></td></tr>
                                                    <tr>
                                                        <td>
                                                            <select name="pd">
                                                                <option value="APEX">APEX</option>
                                                                <option value="ILD">ILD</option>
                                                            </select>
                                                        </td>
                                                    </tr>	
                                                </table>
                                            </div>
                                        </div>
                                        <div class="span4" id="jj">
                                            <div class="widget">
                                                <table>

                                                    <tr><td ><span class="label">Customer PO No</span><br /></td></td></tr>
                                                    <tr><td> <input type="text" class="" id="cust_po_no" name="cust_po_no" /></td></tr>	
                                                </table>
                                            </div>
                                        </div>
                                       

                                        <div class="span4" id="kk">
                                            <div class="widget">
                                                <table>

                                                    <tr><td ><span class="label">Customer Code </span><br /></td></tr>
                                                    <tr><td>

                                                            <select name="cust_code">
                                                                <?php
                                                                $user_id = $_SESSION['SESS_MEMBER_ID'];
                                                                require('admin/connection.php');
                                                                if ($_SESSION['SESS_AREA'] == "IM") {
                                                                    $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";
                                                                } else {
                                                                    $sql = "SELECT * FROM tbl_customer Order by cust_name";
                                                                }
                                                                $rs = odbc_exec($conn_db, $sql);
                                                                if (!$rs) {
                                                                    exit("Error in SQL" . $rs);
                                                                }

                                                                while (odbc_fetch_row($rs)) {
                                                                    $sl = odbc_result($rs, "sl");
                                                                    $cust_code = odbc_result($rs, "cust_code");
                                                                    $cust_name = odbc_result($rs, "cust_name");

                                                                    echo '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                                                }
                                                                ?>

                                                            </select>
                                                            <!--
                                                                    <input type="text" class="" id="cust_code" name="cust_code" />
                                                            -->
                                                        </td></tr>	
                                                </table>
                                            </div>
                                        </div>


                                        <div class="span4" id="nn">
                                            <div class="widget">
                                                <table>

                                                    <tr><td ><span class="label">Apex Sales Part </span><br /></td></tr>
                                                    <tr><td> <input type="text" class="" id="apex_sales_part" name="apex_sales_part" /></td></tr>	

                                                </table>
                                            </div>
                                        </div>
                                        
                                         <div class="span4" id="mm">
                                            <div class="widget">
                                         <div style="clear:both">
                                            SEASON : 
                                            <select class="input-small" name="ord_season" >
                                                <option></option>
                                                <option value="SS">SS</option>
                                                <option value="AW">AW</option>
                                            </select>
                                            <select class="input-small" name="ord_season_year" >
                                                <option></option>
                                                <?php
                                                $i = date("y") - 1;
                                                $j = date("y") + 2;
                                                for ($i; $i < ($j); $i++) {
                                                    echo '<option value="' . $i . '">' . $i . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                                </DIV>
                                        </div>
                                    </div>
                                    
                                    

                                    <div id="search_result" class="search_result">
                                    </div>


                                </div>					
                            </div>
                        </div>


                        <div>
                            </form>	
                            <?php
                        }

                        function sample_approval_update_form() {
                            ?>
                            <!-- Temporarily stop for check. 
                            -->

                            <form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
                                <input type="hidden" name="sql" value="sample_approval_update_form_submit">
                                <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                                <div class="container-fluid">
                                    <div class="row-fluid">
                                        <div class="span12">			
                                            <div class="widget">

                                                <div class="row-fluid">
                                                    <div class="widget-title">
                                                        <h4>Sample Order For Approval Update</h4>
                                                        <div class="span2 ">	
                                                            <input type="checkbox" id="checkall" checked><span class="label">Check/Uncheck All.</span>
                                                        </div>
                                                        <span class="span6">

                                                            <span class="label label-primary">Approval</span>


                                                            <select name="approval" class="input-medium">
                                                                <option value=""></option>
                                                                <option value="Yes">Yes</option>
                                                                <option value="No">No</option>
                                                                <option value="JUST FOR INFO">JUST FOR INFO</option>
                                                            </select>

                                                            <span class="label label-primary">Approve Date</span>
                                                            <input type="text" class="input-medium" id="approved_date"  name="approved_date" required />
                                                            
                                                        </span>
                                                        <div class="span2">
                                                            <button type="submit" id="save_btn" class="btn btn-success" name="approval_save_btn"> Update Approval </button>
                                                        </div>
                                                    </div>
                                                    <div class="padded">	

                                                        <?php
                                                        include('admin/connection.php');
                                                        $user_id = $_SESSION['SESS_MEMBER_ID'];

                                                        if ($_SESSION['SESS_PREVELIGE'] == "admin" or $_SESSION['SESS_PREVELIGE'] == "IM Admin") {
                                                            $sql = "SELECT *  FROM [tbl_sample_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code";
                                                        } else {
                                                            $sql = "SELECT *  FROM [tbl_sample_order] a LEFT JOIN tbl_customer_access b ON a.cust_code=b.cust_code  WHERE b.user_id='$user_id' and (a.awb_no is null or a.awb_no ='') ";
                                                        }

                                                        $sql = "SELECT *  FROM [view_sample_all] a where a.valid=1 ";

                                                        $condition = "";

                                                        if (isset($_POST['aa'])) {
                                                            $delivery_date_from = "";
                                                            $delivery_date_to = "";
                                                            $delivery_date_from = $_POST['delivery_date_from'];
                                                            $delivery_date_to = $_POST['delivery_date_to'];
                                                            $condition.=" and a.delivery_date between '$delivery_date_from' and '$delivery_date_to'";
                                                        }

                                                        if (isset($_POST['bb'])) {
                                                            $pd = $_POST['pd'];
                                                            $condition.=" and a.pd in('$pd')";
                                                        }

                                                        if (isset($_POST['jj'])) {
                                                            $cust_po_no = $_POST['cust_po_no'];
                                                            $condition.=" and a.cust_po_no in('$cust_po_no')";
                                                        }

                                                        if (isset($_POST['kk'])) {
                                                            $cust_code = $_POST['cust_code'];
                                                            $condition.=" and a.cust_code='$cust_code'";
                                                        }

                                                        if (isset($_POST['nn'])) {
                                                            if (isset($_POST['apex_sales_part'])) {

                                                                $apex_sales_part = $_POST['apex_sales_part'];
                                                                $condition.=" and a.[apex_sales_part]='$apex_sales_part'";
                                                            }
                                                        }
                                                        
                                                         if (isset($_POST['mm'])) {
                                                            $season=$_POST['ord_season'].$_POST['ord_season_year'];
                                                                $condition.=" and a.[sample_order_no] like ('$season%')";
                                                            
                                                        }

                                                        $sql.=$condition;

                                                        $table_name = "IM_Search_Result";

                                                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                                                        $rs = odbc_exec($conn_db, $sql);
                                                        if (!$rs) {
                                                            exit("Error in SQL" . $rs);
                                                        }

                                                        $count = odbc_num_rows($rs);
                                                        if ($count > 0) {
                                                            echo "<div id='checkboxes'>";
                                                            echo "<table class='table table-condensed' id='order_summary'>";
                                                            echo "<tr><th>Sample Order ID</th>";
                                                            echo "<th>Cust. Name</th>";
                                                            echo "<th>sample order no</th>";
                                                            echo "<th>Apex Artical</th>";
                                                            echo "<th>Sample Type</th>";
                                                            echo "<th style='background-color:#cdcdcd;'>Approval</th>";
                                                            echo "<th class='label-warning'>Approval Date</th>";
                                                            echo "<th class='label-success'>Remarks</th>";
                                                            echo "<th>Quantity</th></tr>";
                                                            $i = 0;

                                                            while (odbc_fetch_row($rs)) {

                                                                $sample_order_id = odbc_result($rs, 'sample_order_id');
                                                                $sample_order_no = odbc_result($rs, 'sample_order_no');
                                                                $sample_type = odbc_result($rs, 'sample_type');
                                                                $cust_code1 = odbc_result($rs, 'cust_code');
                                                                $cust_name1 = odbc_result($rs, 'cust_name');
                                                                $apex_sales_part1 = odbc_result($rs, 'apex_sales_part');
                                                                $old_apex_aritcle1 = odbc_result($rs, 'old_apex_aritcle');
                                                                $last1 = odbc_result($rs, 'last');
                                                                $pair = odbc_result($rs, 'pair');
                                                                $size = odbc_result($rs, 'size');
                                                                $sock_label = odbc_result($rs, 'sock_label');
                                                                $sock_design = odbc_result($rs, 'sock_design');
                                                                $request_date = date('Y-m-d', strtotime(odbc_result($rs, 'request_date')));
                                                                $pd = odbc_result($rs, 'pd');
                                                                $dispatch_date = date('Y-m-d', strtotime(odbc_result($rs, 'dispatch_date')));

                                                                if ($dispatch_date == '1970-01-01') {
                                                                    $dispatch_date = '';
                                                                }

                                                                if (odbc_result($rs, 'delivery_date') == '') {
                                                                    $delivery_date = '';
                                                                } else {
                                                                    $delivery_date = date('Y-m-d', strtotime(odbc_result($rs, 'delivery_date')));
                                                                }
                                                                $awb_no = odbc_result($rs, 'awb_no');
                                                                $sample_status = odbc_result($rs, 'sample_status');
                                                                $approval = odbc_result($rs, 'approval');
                                                                $approved_date = date("Y-m-d", strtotime(odbc_result($rs, 'approved_date')));
                                                                if ($approved_date == '1970-01-01') {
                                                                    $approved_date = '';
                                                                }

                                                                $agent_responsable = odbc_result($rs, 'agent_responsable');
                                                                $agent_responsable = odbc_result($rs, 'agent_responsable');
                                                                $remarks = odbc_result($rs, 'remarks');
                                                                $picture = odbc_result($rs, 'picture');

                                                                $remarks_category=odbc_result($rs,'remarks_category');




                                                                echo "<tr>";

                                                                echo "<td><input type='checkbox' name='checkbox[]' value='" . $i . "' Checked ></input>";
                                                                echo "<input type='hidden' name='sample_order_id" . $i . "' class='input-small' value='" . $sample_order_id . "'></input>" . $sample_order_id . "</td>";
                                                                echo "<td>" . $cust_name1 . "</td>
                <td>" . $sample_order_no . "</td>
                <td>" . $apex_sales_part1 . "</td>
                <td>" . $sample_type . "</td>
                <td  style='background-color:#bcbcbc;'>" . $approval . "</td>
                <td  class='label-warning'>" . $approved_date . "</td>
                <td  class='label-success'>";
                ?>
                    

                    <select name="remarks_category<?php echo $i;?>">
                    <option <?php if($remarks_category=="") echo "Selected"?>>--Remarks Category--</option>
                    <option value="Material" <?php if($remarks_category=="Material") echo "Selected"?>>Material</option>
                    <option value="Workmanship" <?php if($remarks_category=="Workmanship") echo "Selected"?>>Workmanship</option>
                    <option value="Technical" <?php if($remarks_category=="Technical") echo "Selected"?>>Technical</option>
                    </select>
                    <?php
               echo " <textarea name='remarks" . $i . "' placeholder='Remarks'>" . $remarks . "</textarea></td>
                    
                <td>" . $pair . "</td>";
                                                                echo "</tr>";
                                                                $i++;
                                                            }
                                                            echo "</div>";
                                                            echo "</table>";
                                                            echo "</div>";
                                                        } else {
                                                            echo "<div class='alert'><span class='label label-warning'><h3>Sorry, there is no result found..</h3></span></div>";
                                                        }
                                                        ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                            </form>

                            <?php
                        }

                        function sample_approval_update_form_submit() {

                            require('admin/connection.php');
                            $Return = odbc_autocommit($conn_db, FALSE);

                            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                $msg = "Form Already Submitted ";
                                message($msg);
                                return false;
                            endif;
                            $_SESSION['prevFormID'] = $_POST['user_from_id'];
                            $complete_id = '';

                            $approval = $_POST['approval'];
                            $approved_date = date('Y-m-d', strtotime($_POST['approved_date']));

                            $update_date = date('Y-m-d H:i:s');

                            foreach ($_POST['checkbox'] as $i) {

                                $sample_order_id = clean($_POST['sample_order_id' . $i]);
                                $remarks = $_POST['remarks' . $i];
                                $remarks_category=$_POST['remarks_category'.$i];

                                $user_id = $_SESSION["SESS_MEMBER_ID"];
                                $entry_date = date('Y-m-d H:i:s');

                                $SQL = "UPDATE tbl_sample_order "
                                        . "SET approval='$approval', approved_date='$approved_date'"
                                        . ", remarks_category='$remarks_category', remarks='$remarks', update_date='$update_date' where sample_order_id =$sample_order_id";
                                odbc_exec($conn_db, $SQL);

                                $SQL = "UPDATE tbl_sample_info "
                                        . "SET approval='$approval', approved_date='$approved_date'"
                                        . ", remarks_category='$remarks_category', remarks='$remarks', update_date='$update_date' where sample_order_id =$sample_order_id";
                                odbc_exec($conn_db, $SQL);



                                $complete_id.=',' . $sample_order_id;
                            }
                            $order_id = substr($complete_id, 1);
//    $SQL = "UPDATE tbl_sample_order SET approval='$approval', approved_date='$approved_date', update_date='$update_date' where sample_order_id in($order_id)";
//    odbc_exec($conn_db, $SQL);
//
//    $SQL = "UPDATE tbl_sample_info SET approval='$approval', approved_date='$approved_date', update_date='$update_date' where sample_order_id in($order_id)";
//    odbc_exec($conn_db, $SQL);

                            $sql_history = "INSERT INTO tbl_sample_order_history  SELECT * FROM tbl_sample_order where sample_order_id in($order_id)";
                            odbc_exec($conn_db, $sql_history);

                            $sql_history = "INSERT INTO tbl_sample_info_history ([sl]
      ,[sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[pair]
      ,[size]
      ,[sock_label]
      ,[sock_design]
      ,[request_date]
      ,[delivery_date]
      ,[pd]
      ,[dispatch_date]
      ,[sample_status]
      ,[approval]
      ,[agent_responsable]
      ,[remarks]
      ,[picture]
      ,[valid]
      ,[user_name]
      ,[entry_date]
      ,[update_date]
      ,[sample_type]
      ,[awb_no]
      ,[approved_date]
      ,[remarks2]
      ,[remarks3]
      ,[awb_no2]
      ,[sample_cat]
      ,[sample_cat_status]
      ,[sample_cat_status_date]
      ,[pd_sl_no]
      ,[BOM_no]
      ,[bom_status]
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL]) SELECT [sl]
      ,[sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[pair]
      ,[size]
      ,[sock_label]
      ,[sock_design]
      ,[request_date]
      ,[delivery_date]
      ,[pd]
      ,[dispatch_date]
      ,[sample_status]
      ,[approval]
      ,[agent_responsable]
      ,[remarks]
      ,[picture]
      ,[valid]
      ,[user_name]
      ,[entry_date]
      ,[update_date]
      ,[sample_type]
      ,[awb_no]
      ,[approved_date]
      ,[remarks2]
      ,[remarks3]
      ,[awb_no2]
      ,[sample_cat]
      ,[sample_cat_status]
      ,[sample_cat_status_date]
      ,[pd_sl_no]
      ,[BOM_no]
      ,[bom_status]
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL] FROM tbl_sample_info where sample_order_id in($order_id)";
                            odbc_exec($conn_db, $sql_history);


                            /* End insert into tbl_order_history */

                            if (!odbc_error()) {
                                odbc_commit($conn_db);

                                sample_approval_email($order_id);
                                ?>
                                <script language="javascript">

                                    $(function () {
                                        alert("Approval update Successfully Complete.");
                                       
                                    });
                                </script>

        <?php
    } else {
        see_error:
        odbc_rollback($conn_db);
        echo '<script language="javascript">alert("Operation Fail");	</script>';
    }
    odbc_close($conn_db);
}

function sample_approval_email($order_id) {
    ?>
                            <style type="text/css">
                                table.gridtable {
                                    font-family: verdana,arial,sans-serif;
                                    font-size:11px;
                                    color:#333333;
                                    border-width: 1px;
                                    border-color: #666666;
                                    border-collapse: collapse;
                                }
                                table.gridtable th {
                                    border-width: 1px;
                                    padding: 8px;
                                    border-style: solid;
                                    border-color: #666666;
                                    background-color: #dedede;
                                }
                                table.gridtable td {
                                    border-width: 1px;
                                    padding: 8px;
                                    border-style: solid;
                                    border-color: #666666;
                                    background-color: #ffffff;
                                }
                            </style>

    <?php
    include('admin/connection.php');

    $sql = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_area in('OM','MRP Admin','MRP User')
  AND user_email is not null or user_email !=''
  ";

    $rs = odbc_exec($conn_db, $sql);
//$cc_to[]='';
    if (!$rs) {
        exit("Error in SQL" . $rs);
    }

    while (odbc_fetch_row($rs)) {
        $r_email = odbc_result($rs, "user_email");
        $c = $r_email;
        $cc_to[] = $c;
    }

    $cc = implode(", ", $cc_to);

//$cc	= "abid@apexpharmabd.com, abid06@outlook.com";
//$cc	= "abid@apexpharmabd.com";

    $to = $_SESSION['SESS_EMAIL'];
//$to="abid06@gmail.com";
    $to_name = $_SESSION['SESS_NAME'];
    $table_data = '';

    $email_message = 'Dear OM/MRP Team,<br/><br/>
User ' . $to_name . ' just update the sample approval status  for the following order(s).<br/>';


    $qry = "select order_id, shop_order_no, ord.cust_code, ord.cust_name from tbl_order ord, VIEW_SAMPLE_ALL smp
where ord.sample_order_no=smp.sample_order_no
and smp.sample_order_id in($order_id)";

    $res = odbc_exec($conn_db, $qry);
    $sTable = "table table-bordered";
    $sRow = "";
    $table_data = ODBCToHTMLTable($res, $sTable, $sRow);


    $email_message.=$table_data;

    $email_message.='<br>
                    <br>
                    To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
                    <br>
                    <i> This email does not considered change(s) in Reference Attachment and Size Matrix, but total quantity counted. </i>
                    <br>
                    <br>
                    Thanks.<br>
                    Order Management System
                    <br/>

                    <br/>
                    <i>*** This is system generated notification. Please do not reply. ***</i>
                    ';

    $subject = 'Sample Approval Update BY ' . strtoupper($to_name);

//echo $email_message;

    /* Store email */

    $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
           ,'$d_time')";

    odbc_exec($conn_db, $SQL);

    $sql = "SELECT[sl]
            ,[user_id]
            ,[user_name]
            ,[user_pass]
            ,[user_email]
            ,[user_level]
            ,[user_area]
        FROM [tbl_user]
        WHERE user_area in('OM','MRP Admin','MRP User')
        AND user_email is not null ";

    $rs = odbc_exec($conn_db, $sql);

    $value = "(
      '$e_code'
      ,'$to'
      ,'$user_id'
      ,1
      ,'$d_time'),";

    while (odbc_fetch_row($rs)) {
        $e_user_id = odbc_result($rs, 'user_id');
        $e_user_email = odbc_result($rs, 'user_email');
        $value.=" (
        '$e_code'
        ,'$e_user_email'
        ,'$e_user_id'
        ,1
        ,'$d_time'),";
    }
    $value = rtrim($value, ",");

    $Query = "INSERT INTO [tbl_email_status]
           ([e_code]
           ,[e_receiver]
           ,[e_receiver_id]
           ,[e_status]
           ,[e_update])
     VALUES
           $value
";

    odbc_exec($conn_db, $Query);

    /* Store email end */

    //   e_mail($cc, $to, $subject, $email_message);
	//sendEmail( $to,$cc, $subject, $email_message);
}
?>

                        <script type="text/javascript">
                            $(document).ready(function () {
                                $("#checkall").click(function () {
                                    $("#checkboxes").find(":checkbox").attr("checked", this.checked);
                                });
                            })
                        </script>
