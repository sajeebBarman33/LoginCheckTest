<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Window For IB
 * Author: Abid
 * Date:21 feb 2016
 * Description: In this window IB user will get those Order List where Sample Status Completed with BOM by PD.
 * There will be Spec Status approval Option for IB user. When they will approved it it will be available for OM user.
 * There will be also Spec Status approval Option for OM user. 
 * After approved OM Non Confirm Specsheet will be Production Specsheet. 
 * Status as follows....
 * 
 * 0= Complete by PD
 * 1= verified by IB
 * 2= verified by OM
 */

/**
 * function for Complete Sample order
 * Window for IB 
 */
function complete_sample_order_list() {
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
                    <form method="post" action="home_ib.php" id="spec_status_form">
                        <input type="hidden" name="sql" value="ib_spec_status_submit"/>
                        <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <span><strong>Order For Spec Status Update [IB]</strong></span>

                                <button type="submit" id="save_btn" class="btn btn-success pull-right" name=""> Submit </button>
                            </div>

                            <div class="panel-body">
                                <table class="table table-condensed table-bordered table-heading" id="datatable-4">
                                    <thead>
                                        <tr>
                                            <td>Order ID</td>
                                            <td>SRF NO</td>
                                            <td>Customer</td>
                                            <td>Shop Order</td>
                                            <td>Article</td>
                                            <td>Last</td>
                                            <td>Cust PO</td>
                                            <td>Upper</td>
                                            <td>Lining</td>
                                            <td>Outsole</td>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        include("admin/connection.php");
                                        $sql = "select "
                                                . " order_id, sample_order_no, cust_name, shop_order_no, apex_sales_part,last,"
                                                . " cust_po_no, upper_leather_1, upper_leather_2, lining,outsole_article 	"
                                                . " from view_im_order_with_sample"
                                                . " where spec_status=0 and release_status='COMPLETE'";
                                        $rs = odbc_exec($conn_db, $sql);
                                        $i = 0;
                                        while (odbc_fetch_row($rs)) {
                                            $i++;
                                            ?>
                                            <tr class="">
                                                <td><input type='checkbox' name='checkbox[]' class="chk " value='<?php echo $i; ?>'  ></input>
                                                    <input type='hidden' name='order_id<?php echo $i; ?>' class='input-small' value='<?php echo odbc_result($rs, "order_id"); ?>'></input>
                                                    <?php echo odbc_result($rs, "order_id"); ?>
                                                </td>
                                                <td><?php echo odbc_result($rs, "sample_order_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "cust_name"); ?></td>
                                                <td><?php echo odbc_result($rs, "shop_order_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "apex_sales_part"); ?></td>
                                                <td><?php echo odbc_result($rs, "last"); ?></td>
                                                <td><?php echo odbc_result($rs, "cust_po_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "upper_leather_1"); ?></td>
                                                <td><?php echo odbc_result($rs, "lining"); ?></td>
                                                <td><?php echo odbc_result($rs, "outsole_article"); ?></td>

                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function ib_spec_status_submit() {

    include('admin/connection.php');

    $Return = odbc_autocommit($conn_db, FALSE);
    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $complete_id = '';
    $update_by = $user_id . "#" . date("Y-M-d h:i:s");

    foreach ($_POST['checkbox'] as $i) {
        $sample_order_id = clean($_POST['order_id' . $i]);
        $user_id = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d H:i:s');
        $complete_id.=',' . $sample_order_id;
    }
    $order_id = substr($complete_id, 1);

    $sql = "UPDATE tbl_order SET spec_status=1, update_by='$update_by' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);
    $sql = "UPDATE tbl_released_order_om SET spec_status=1, update_by='$update_by' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);

    $sql = "INSERT INTO [tbl_order_history] 
            (
            [order_id],[cust_code] ,[cust_name],[cust_po_date],[cust_po_no],[po_ref_no]
            ,[order_receive_date],[cd_date],[pd_date],[cwd_date],[shop_order_no]
            ,[work_status],[confirm_status],[order_type],[Priority],[cust_item_no]
            ,[apex_sales_part],[old_apex_aritcle],[last],[upper_leather_1],[upper_leather_2]
            ,[upper_leather_3],[upper_leather_4],[upper_leather_5],[socks]
            ,[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code]
            ,[PI_no],[agent_responsible],[im_status],[order_status],[totalqty]
            ,[price],[currency],[update_status],[remarks],[user_id],[entry_date]
            ,[rd_date],[rd_sys_update],[update_date],[ord_season],[ord_season_year]
             ,[SOCKS_LABEL],[SHOE_BOX],[HANG_TAG],[LEAFLET],[ANTIFURTO]
             ,[HANG_TAG_2],[LOGO],[PICTOGRAM_INFO],[OTHERS_INFO]
            ,[TS_REMARKS],[rd_remarks],[update_by],[spec_status]
            )
    SELECT [order_id],[cust_code] ,[cust_name],[cust_po_date],[cust_po_no],[po_ref_no]
            ,[order_receive_date],[cd_date],[pd_date],[cwd_date],[shop_order_no]
            ,[work_status],[confirm_status],[order_type],[Priority],[cust_item_no]
            ,[apex_sales_part],[old_apex_aritcle],[last],[upper_leather_1],[upper_leather_2]
            ,[upper_leather_3],[upper_leather_4],[upper_leather_5],[socks]
            ,[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code]
            ,[PI_no],[agent_responsible],[im_status],[order_status],[totalqty]
            ,[price],[currency],[update_status],[remarks],[user_id],[entry_date]
            ,[rd_date],[rd_sys_update],[update_date],[ord_season],[ord_season_year]
             ,[SOCKS_LABEL],[SHOE_BOX],[HANG_TAG],[LEAFLET],[ANTIFURTO]
             ,[HANG_TAG_2],[LOGO],[PICTOGRAM_INFO],[OTHERS_INFO]
            ,[TS_REMARKS],[rd_remarks],[update_by],[spec_status]
    FROM tbl_order WHERE order_id in($order_id) ";


    odbc_exec($conn_db, $sql);

    ib_submit_email($order_id);

    if (!odbc_error()) {
        odbc_commit($conn_db);

        echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
    } else {
        odbc_rollback($conn_db);
        echo '<script language="javascript">alert("Operation Fail");</script>';
    }
    odbc_close($conn_db);
}

function ib_submit_email($order_id) {
    include("admin/connection.php");
    $email_message = '';
    $to = $_SESSION['SESS_EMAIL'];
    $to_name = $_SESSION['SESS_NAME'];

    $sql = "SELECT *
  FROM [tbl_user] WHERE user_area in('OM') AND user_email is not null  ";

    $rs = odbc_exec($conn_db, $sql);

    if (!$rs) {
        exit("Error in SQL" . $rs);
    }

    while (odbc_fetch_row($rs)) {
        $r_email = odbc_result($rs, "user_email");
        $c = $r_email;
        $cc_to[] = $c;
    }

    $cc = implode(", ", $cc_to);


    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified and released the following order(s) for further verification of OM user.<br/>';

    $email_message.= '<br/><br/>';
    $sql = "SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last From tbl_released_order_om where order_id in($order_id)";
    $rs = odbc_exec($conn_db, $sql);

    $email_message.= ODBCToHTMLTable($rs, "border=1 width=100%", "");
    $email_message.='<br>
<br>
Thanks.<br>
Order Management System
<br/>

<br/>
<i>*** This is system generated notification. Please do not reply. ***</i>
';

    $subject = 'Order verifiction for Spec Sheet.';

//echo $email_message;

    /* Store email */

    $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]([e_from],[e_sub],[e_body],[e_code],[entry_date])
     VALUES
           ('$to' ,'$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $sql = "SELECT *  FROM [tbl_user]
  WHERE user_area in('OM')  AND user_email is not null ";

    $rs = odbc_exec($conn_db, $sql);

    $value = "('$e_code','$to','$user_id',1,'$d_time'),";

    while (odbc_fetch_row($rs)) {
        $e_user_id = odbc_result($rs, 'user_id');
        $e_user_email = odbc_result($rs, 'user_email');

        $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
    }
    $value = rtrim($value, ",");

    $Query = "INSERT INTO [tbl_email_status]
        ([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
     VALUES
        $value";

    odbc_exec($conn_db, $Query);

    /* Store email end */

    e_mail($cc, $to, $subject, $email_message);
}

/**
 * function for Complete Sample order
 * Window for IB 
 */
function om_spec_verify_pending_list() {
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
                    <form method="post" action="home_ib.php" id="spec_status_form">
                        <input type="hidden" name="sql" value="OM_spec_status_submit"/>
                        <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <span><strong>Order For Spec Status Update [OM]</strong></span>

                                <button type="submit" id="save_btn" class="btn btn-success pull-right" name=""> submit </button>
                            </div>

                            <div class="panel-body">
                                <table class="table table-condensed table-bordered table-heading" id="datatable-4">
                                    <thead>
                                        <tr>
                                            <td>Order ID</td>
                                            <td>SRF NO</td>
                                            <td>Customer</td>
                                            <td>Shop Order</td>
                                            <td>Article</td>
                                            <td>Last</td>
                                            <td>Cust PO</td>
                                            <td>Upper</td>
                                            <td>Lining</td>
                                            <td>Outsole</td>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        include("admin/connection.php");
                                        $sql = "select "
                                                . " order_id, sample_order_no, cust_name, shop_order_no, apex_sales_part,last,"
                                                . " cust_po_no, upper_leather_1, upper_leather_2, lining,outsole_article 	"
                                                . " from view_im_order_with_sample"
                                                . " where spec_status=1 and release_status='COMPLETE'";
                                        $rs = odbc_exec($conn_db, $sql);
                                        $i = 0;
                                        while (odbc_fetch_row($rs)) {
                                            $i++;
                                            ?>
                                            <tr class="">
                                                <td><input type='checkbox' name='checkbox[]' class="chk squaredThree" value='<?php echo $i; ?>'  ></input>
                                                    <input type='hidden' name='order_id<?php echo $i; ?>' class='input-small' value='<?php echo odbc_result($rs, "order_id"); ?>'></input>
                                                    <?php echo odbc_result($rs, "order_id"); ?>
                                                </td>
                                                <td><?php echo odbc_result($rs, "sample_order_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "cust_name"); ?></td>
                                                <td><?php echo odbc_result($rs, "shop_order_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "apex_sales_part"); ?></td>
                                                <td><?php echo odbc_result($rs, "last"); ?></td>
                                                <td><?php echo odbc_result($rs, "cust_po_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "upper_leather_1"); ?></td>
                                                <td><?php echo odbc_result($rs, "lining"); ?></td>
                                                <td><?php echo odbc_result($rs, "outsole_article"); ?></td>

                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function OM_spec_status_submit() {

    include('admin/connection.php');

    $Return = odbc_autocommit($conn_db, FALSE);
    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $complete_id = '';
    $update_by = $user_id . "#" . date("Y-M-d h:i:s");

    foreach ($_POST['checkbox'] as $i) {
        $sample_order_id = clean($_POST['order_id' . $i]);
        $user_id = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d H:i:s');
        $complete_id.=',' . $sample_order_id;
    }
    $order_id = substr($complete_id, 1);

    $sql = "UPDATE tbl_order SET spec_status=2, update_by='$update_by' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);
    $sql = "UPDATE tbl_released_order_om SET spec_status=2, update_by='$update_by' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);

    $sql = "INSERT INTO [tbl_order_history] 
            (
            [order_id],[cust_code] ,[cust_name],[cust_po_date],[cust_po_no],[po_ref_no]
            ,[order_receive_date],[cd_date],[pd_date],[cwd_date],[shop_order_no]
            ,[work_status],[confirm_status],[order_type],[Priority],[cust_item_no]
            ,[apex_sales_part],[old_apex_aritcle],[last],[upper_leather_1],[upper_leather_2]
            ,[upper_leather_3],[upper_leather_4],[upper_leather_5],[socks]
            ,[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code]
            ,[PI_no],[agent_responsible],[im_status],[order_status],[totalqty]
            ,[price],[currency],[update_status],[remarks],[user_id],[entry_date]
            ,[rd_date],[rd_sys_update],[update_date],[ord_season],[ord_season_year]
             ,[SOCKS_LABEL],[SHOE_BOX],[HANG_TAG],[LEAFLET],[ANTIFURTO]
             ,[HANG_TAG_2],[LOGO],[PICTOGRAM_INFO],[OTHERS_INFO]
            ,[TS_REMARKS],[rd_remarks],[update_by],[spec_status]
            )
    SELECT [order_id],[cust_code] ,[cust_name],[cust_po_date],[cust_po_no],[po_ref_no]
            ,[order_receive_date],[cd_date],[pd_date],[cwd_date],[shop_order_no]
            ,[work_status],[confirm_status],[order_type],[Priority],[cust_item_no]
            ,[apex_sales_part],[old_apex_aritcle],[last],[upper_leather_1],[upper_leather_2]
            ,[upper_leather_3],[upper_leather_4],[upper_leather_5],[socks]
            ,[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code]
            ,[PI_no],[agent_responsible],[im_status],[order_status],[totalqty]
            ,[price],[currency],[update_status],[remarks],[user_id],[entry_date]
            ,[rd_date],[rd_sys_update],[update_date],[ord_season],[ord_season_year]
             ,[SOCKS_LABEL],[SHOE_BOX],[HANG_TAG],[LEAFLET],[ANTIFURTO]
             ,[HANG_TAG_2],[LOGO],[PICTOGRAM_INFO],[OTHERS_INFO]
            ,[TS_REMARKS],[rd_remarks],[update_by],[spec_status]
    FROM tbl_order WHERE order_id in($order_id) ";

    odbc_exec($conn_db, $sql);
	
	
	$sql="UPDATE tbl_om_data SET technical_sheet_status='Delivered to Floor' WHERE order_id in($order_id)";
		odbc_exec($conn_db, $sql);

    om_submit_email($order_id);

    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
    } else {
        odbc_rollback($conn_db);
        echo '<script language="javascript">alert("Operation Fail");</script>';
    }
    odbc_close($conn_db);
}

function om_submit_email($order_id) {
    include("admin/connection.php");
    $email_message = '';
    $to = $_SESSION['SESS_EMAIL'];
    $to_name = $_SESSION['SESS_NAME'];

    $sql = "SELECT *
  FROM [tbl_user] WHERE user_area in('IB','OM','MRP') AND user_email is not null  ";

    $rs = odbc_exec($conn_db, $sql);

    if (!$rs) {
        exit("Error in SQL" . $rs);
    }

    while (odbc_fetch_row($rs)) {
        $r_email = odbc_result($rs, "user_email");
        $c = $r_email;
        $cc_to[] = $c;
    }

    $cc = implode(", ", $cc_to);


    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified  the following order(s) for Production Spec Sheet.<br/>';

    $email_message.= '<br/><br/>';
    $sql = "SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last From tbl_released_order_om where order_id in($order_id)";
    $rs = odbc_exec($conn_db, $sql);

    $email_message.= ODBCToHTMLTable($rs, "border=1 width=100%", "");
    $email_message.='<br>
                    <br>
                    Thanks.<br>
                    Order Management System
                    <br/>

                    <br/>
                    <i>*** This is system generated notification. Please do not reply. ***</i>
                    ';

    $subject = 'Order verifiction for Spec Sheet.';

//echo $email_message;

    /* Store email */

    $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]([e_from],[e_sub],[e_body],[e_code],[entry_date])
     VALUES
           ('$to' ,'$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $sql = "SELECT[sl],[user_id],[user_name],[user_pass],[user_email],[user_level],[user_area]FROM [tbl_user]
  WHERE user_area in('OM')  AND user_email is not null ";

    $rs = odbc_exec($conn_db, $sql);

    $value = "('$e_code','$to','$user_id',1,'$d_time'),";

    while (odbc_fetch_row($rs)) {
        $e_user_id = odbc_result($rs, 'user_id');
        $e_user_email = odbc_result($rs, 'user_email');

        $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
    }
    $value = rtrim($value, ",");

    $Query = "INSERT INTO [tbl_email_status]
        ([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
     VALUES
        $value";

    odbc_exec($conn_db, $Query);

    /* Store email end */

    e_mail($cc, $to, $subject, $email_message);
}
?>
<script>
    $(function () {
        $("#spec_status_form").submit(function (event) {

            var m = "Are you confirm that the selected order(s) are verified?";
            var r = confirm(m);
            if (r === true) {
                return;
            }
            event.preventDefault();
        });

        $(".chk").on("change", function () {
            if ($(this).is(':checked')) {
                $(this).closest("tr").addClass("alert alert-success");
            } else {
                $(this).closest("tr").removeClass("alert alert-success");
            }
        });

    });
</script>
