
<?php
/**
 * 
 */
if (isset($_GET['token']) && $_GET['token'] == 'bom_shop_order' && isset($_GET['bom_no'])) {

    if (file_exists('admin/connection.php')) {
        require 'admin/connection.php';
        require 'include/function_common.php';
    } else {
        require '../admin/connection.php';
        require '../include/function_common.php';
    }
    $bom_no = $_GET['bom_no'];

   $sql = "SELECT a.order_id,a.cust_name, a.shop_order_no"
            . " , b.technical_sheet_status, c.sample_order_no FROM tbl_released_order_om a, tbl_om_data b, tbl_sample_info c "
            . "  where a.order_id=b.order_id AND b.technical_sheet_status='Delivered To Floor' AND (isnull(a.shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN)) and a.sample_order_no=c.sample_order_no and c.bom_no='$bom_no'";
    $rs = odbc_exec($conn_db, $sql);

    $table = '<table class="table table-bordered table-condensed">';
    $table.='<thead>'
            . '<tr>'
            . '<th>Order ID</th>'
            . '<th>Customar Name</th>'
            . '<th>Shop Order No</th>'
            . '<th>TS Status</th>'
            . '<th>Sample Order NO</th>'
            . '</tr>'
            . '</thead>'
            . '<tbody>';
    while (odbc_fetch_row($rs)) {
        $table.='<tr class="order" id="' . odbc_result($rs, 'order_id') . '">'
                . '<td><input type="radio" name="order" value="' . odbc_result($rs, 'order_id') . '">' . odbc_result($rs, 'order_id') . '</td>'
                . '<td>' . odbc_result($rs, 'cust_name') . '</td>'
                . '<td>' . odbc_result($rs, 'shop_order_no') . '</td>'
                . '<td>' . odbc_result($rs, 'technical_sheet_status') . '</td>'
                . '<td>' . odbc_result($rs, 'Sample_order_no') . '</td>'
                . '<td>' . odbc_result($rs, 'order_id') . '</td>'
                . '</tr>';
    }
    $table.='</tbody></table>';
    // echo ODBCToHTMLTable($rs, 'class="table table-bordered"',"");
    echo $table;
    exit;
}


/**
 * Order Detail for Show
 * 
 * param@ order_id
 * param@ user_id
 */
if (isset($_GET['order_id']) && $_GET['order_id'] != '' && isset($_GET['user_id'])) {

    if (file_exists('admin/connection.php')) {
        require 'admin/connection.php';
    } else {
        require '../admin/connection.php';
    }
    $order_id = $_GET['order_id'];
    $sql = "SELECT * FROM tbl_released_order_om where order_id in($order_id)";
    $rs = odbc_exec($conn_db, $sql);
    $f_no = odbc_num_fields($rs);
    ?>
    <table class="table table-bordered table-condensed">
        <?php
        while (odbc_fetch_row($rs)) {
            $x = 1;
            echo "<tr>";
            for ($x; $x < $f_no; $x++) {
                if (($x % 2) == 0) {
                    echo "</tr><tr>";
                }
                echo "<th class='alert alert-success'><span class='label label-success'><a class='label label-warning'>" . $x . '</a> ' . strtoupper(str_replace("_", " ", odbc_field_name($rs, $x))) . "</span></th><td>" . odbc_result($rs, $x) . "</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
    <?php
    exit;
}
?>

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
 * 1= verified by IB/ To Be Verified By OM
 * 2= verified by OM Delivered to Floor
 * 3= Open for Edit by PD
 * 4= Open For Edit by IB
 * 5= Reviewed by IB Pendig of OM
 * 6= Delivered to Floor with Revision 
 * 7= Open for Review By PD & IB
 * 8= Reviewed by PD Pendig of OM
 */

/**
 * function for Complete Sample order
 * Window for IB 
 */

                                function complete_sample_order_list() {
                                    include "admin/connection.php";
                                    $user_id = $_SESSION["SESS_MEMBER_ID"];
                                    ?>
                                    <div class="sidebar">
                                        <ul>
                                            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>      
                                        </ul>
                                    </div>

                                    <div class="main-area">
                                        <div class="table-content">
                                            <div class="headerbar">
                                                <div style="padding:1px;">
                                                    <h4>Search for TS Release</h4>
                                                </div>
                                            </div>
                                            <div class="row-fluid">
                                                <form method="POST" action="home_ib.php" id="ts_release_search_form_submit" >
                                                    <input type="hidden" name="sql" value="ts_release_search_form_submit">

                                                    <div class="col-sm-3">
                                                        <div class="widget">
                                                            <div class="widget-title">
                                                                SEARCH CRITERIA
                                                            </div><!--"widget-title"-->
                                                            <div class="padded">
                                                               
                                                                        <input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
                                                                            SEASON
                                                                        <br/>
                                                                    
                                                                        <select class="input-small" name="ord_season" >
                                                                            <option></option>
                                                                            <option value="SS">SS</option>
                                                                            <option value="AW">AW</option>
                                                                        </select>
                                                                        <select class="input-small" name="ord_season_year" >
                                                                            <option></option>
                                                                            <?php
                                                                            for($ord_season_year=date("y")+1;$ord_season_year>14;$ord_season_year--){
                                                                                echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
                                                                            }
                                                                            
                                                                            ?>
                                                                        </select>
                                                                        <br/>
                                                                        <input id="chk_cust_name" name="chk_cust_name" value="season" class="styled" type="checkbox">
                                                                            NAME
                                                                        <br/>
                                                                    

                                                                        <SELECT type="text" class="form-control" id="cust_name1" name="cust_code">
                                                                            <option></option>
                                                                            <?php

                                                                            $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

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
                                                                        <input id="chk_orders" name="chk_orders" value="season" type="checkbox">
                                                                            Order ID
                                                                        <br/>
                                                                        <input type="text" class="form-control" id="order_ids" name="order_ids" placeholder="1001,1002">
                                                          
                                                            </div><!--padded-->
                                                            <div class="widget-title">
                                                                <div class="pull-right"><button class="btn btn-primary" type="submit">Search</button></div>
                                                            </div><!--"widget-title"-->
                                                        </div> <!--widget-->
                                                    </div>
                                                </form>


                                                <script>
                                                    $(function () {
                                                        $("#cust_name").select2();

                                                    });


                                                </script>


                                                <?php
                                            }
function ts_release_search_form_submit() {
    ?>
    <div class="sidebar">
      <!--  <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li> 
        </ul> -->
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
							 <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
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


                                                $condition = '';
                                                if (isset($_POST['chk_season'])) {
                                                    $ord_season = $_POST['ord_season'];
                                                    $ord_season_year = $_POST['ord_season_year'];
                                                    $condition.=" AND ord_season='$ord_season' AND ord_season_year=$ord_season_year ";
                                                }
                                                if (isset($_POST['chk_cust_name'])) {
                                                    $cust_code = $_POST['cust_code'];
                                                    $condition.=" AND cust_code='$cust_code' ";
                                                }
                                               
                                                if (isset($_POST['chk_orders']) && $_POST['order_ids']!="") {
                                                    $order_ids = $_POST['order_ids'];
                                                    $condition.=" AND order_id in($order_ids)";
                                                }

                                        $sql = "select "
                                                . " order_id, sample_order_no, cust_name, shop_order_no, apex_sales_part,last,"
                                                . " cust_po_no, upper_leather_1, upper_leather_2, lining,outsole_article 	"
                                                . " from view_im_order_with_sample"
                                                . " where spec_status=0 and release_status='COMPLETE' and (shop_order_no<>'' or shop_order_no is null)  and im_status<>'Planned'"
                                                . $condition
												. " AND (status_of_bom!='Partially Complete' or status_of_bom is null)";
                                        
										
									$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'complete_sample_order_list';
									$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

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
                                                <td><?php echo $apex_sales_part=odbc_result($rs, "apex_sales_part"); ?></td>
                                                <td><?php echo odbc_result($rs, "last"); ?></td>
                                                <td><?php echo odbc_result($rs, "cust_po_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "upper_leather_1"); ?></td>
                                                <td><?php echo odbc_result($rs, "lining"); ?></td>
                                                <td><?php echo odbc_result($rs, "outsole_article"); ?></td>
                                                <td><a class="fancybox cloud-zoom" rel="gallery1" href="article_image/<?php echo $apex_sales_part;?>.jpg"> 
                            <img class="img-thumbnail pull-left" src="article_image/<?php echo $apex_sales_part;?>.jpg" onerror="this.src='images/gallery.png';" style="max-height: 70px; width:auto;" id="article_pic"/>
                        </a></td>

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
        $ord_id = clean($_POST['order_id' . $i]);
        $user_id = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d H:i:s');
        $complete_id.=',' . $ord_id;


        /**
        * Order Status Update for Spec status 
        * add : 29 Sept, 2016 
		* verified by IB/ To Be Verified By OM
        **/
        order_status_update($ord_id,1,"To Be Verified By OM",$conn_db);

    }
    $order_id = substr($complete_id, 1);

    $sql = "UPDATE tbl_order SET spec_status=1, spec_status_update_date='$entry_date' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);
    $sql = "UPDATE tbl_released_order_om SET spec_status=1, spec_status_update_date='$entry_date' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);

    order_history_update($order_id);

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
  FROM [tbl_user] WHERE user_area in('OM','Costing') AND user_email is not null  ";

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

    $sql = "SELECT * FROM [tbl_user]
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
      sendEmail($to,$cc, $subject, $email_message);
   // e_mail($cc, $to, $subject, $email_message);
  // sendEmail( $to,$cc, $subject, $email_message);
}





/**
 * function for Complete Sample order
 * Window for IB 
 */
function om_spec_verify_pending_list() {
    ?>
    <div class="sidebar">
     <!--   <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
        </ul> -->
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
							<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                             
                                <span><strong>Order For Spec Status Update [OM]</strong></span>

                                <button type="submit" id="save_btn" class="btn btn-success pull-right" name=""> submit </button>
                            </div>

                            <div class="panel-body">
                                <table class="table table-condensed table-bordered table-heading" id="datatable-5">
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
                                            <td>Sumission date</td>
                                            <td>IMage</td>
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
                                        
                                        
                                        $sql="select "
                                                . " o.order_id, o.sample_order_no, o.cust_name, o.shop_order_no, o.apex_sales_part,o.last,"
                                                . " o.cust_po_no, o.upper_leather_1, o.upper_leather_2, o.lining,o.outsole_article, o.spec_status_update_date, "
                                                . " case when ks.actual_knife_delivery_date ='1900-01-01' then 'Not Available' else 'Available' End as Knife_status, ks.sample_cat_status"
                                                . " from tbl_order o left outer join tbl_sample_info i on o.sample_order_no=i.sample_order_no"
                                                . " left outer join tbl_knife_status ks on i.apex_sales_part=ks.apex_sales_part"
                                                . " where o.order_status=1 AND o.spec_status=1 and i.release_status='complete'";                            
							
									$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'To Be Verified By OM';
									$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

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
                                                <td><a class="fancybox cloud-zoom" rel="gallery1" href="article_image/<?php echo $apex_sales_part;?>.jpg"> 
                            <img class="img-thumbnail pull-left" src="article_image/<?php echo $apex_sales_part;?>.jpg" onerror="this.src='images/gallery.png';" style="max-height: 70px; width:auto;" id="article_pic"/>
                        </a></td>
                                                <td><?php if(date("Y-m-d",strtotime(odbc_result($rs, "spec_status_update_date")))!='1970-01-01'){ echo date("d M,Y",strtotime(odbc_result($rs, "spec_status_update_date"))) ;} ?></td>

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
        $ord_id = clean($_POST['order_id' . $i]);
        $user_id = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d H:i:s');
        $complete_id.=',' . $ord_id;

         /**
        * Order Status Update for Spec status 
        * add : 29 Sept, 2016 
        **/
        order_status_update($ord_id,2,"Delivered To Floor",$conn_db);
    }

    $order_id = substr($complete_id, 1);

    $sql = "UPDATE tbl_order SET spec_status=2, spec_status_update_date='$entry_date' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);
    $sql = "UPDATE tbl_released_order_om SET spec_status=2, spec_status_update_date='$entry_date' WHERE order_id in( $order_id )";
    odbc_exec($conn_db, $sql);

    $sql = "UPDATE tbl_om_data SET technical_sheet_status='Delivered To Floor' WHERE order_id in($order_id)";
    odbc_exec($conn_db, $sql);

    order_history_update($order_id);
   

    om_submit_email($order_id);

    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
    } else {
        odbc_rollback($conn_db);
        echo '<script language="javascript">alert("Operation Fail");</script>';
    }
    odbc_close($conn_db);
	
	om_spec_verify_pending_list();
}

function om_submit_email($order_id) {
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

    //e_mail($cc, $to, $subject, $email_message);
	SendEmail( $to,$cc, $subject, $email_message);
}

function OM_order_open_for_edit() {
    ?>
    <div class="sidebar">
        <!--<ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li> -->
        </ul>
    </div>
    <div class="main-area">
        <div class="table-content">
            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="col-md-3">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <span><strong>Search Order for by BOM</strong></span>
                            </div>
                            <div class="panel-body">

                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search" name="bom_no" id="bom_no">
                                    <div class="input-group-btn">
                                        <a href="#" class="btn btn-default" id="bom_order_search"><i class="fa fa-search"></i></a>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <span><strong>Order For Edit</strong></span>
                            </div>
                            <form method="post" action="home_ib.php" id="spec_status_form">
                                <input type="hidden" name="sql" value="OM_order_open_for_edit_submit"/>
                                <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>

                                <div class="panel-body">
                                    <label>Order ID</label>
                                    <input type="text" class="form-control" name="order_id" required id="order_id" />

                                    <label>Open for</label>
                                    <select  class="form-control" name="open_for">
                                        <option value="PD">PD</option>
                                        <option value="IB">IB</option>
										<option value="PDIB">ALL</option>
                                    </select> 

                                </div>
                                <div class="panel-footer">

                                    <button type="submit" id="save_btn" class="btn btn-success" name=""> submit </button>

                                </div>
                            </form>
                        </div>
                    </div>


                    <div class="widget col-md-9">
                        <div class="widget-title">
                            <h5>Order Details</h5>
                        </div>

                        <div class="padded">

                            <div  id="view_order_details" class="table-responsive">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="modal large fade" id="bom_shop_order" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">

        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Modal Header</h4>
                </div>
                <div class="modal-body" id="bom_shop_order_data">
                    <p>Some text in the modal.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>

    <?php
}

function OM_order_open_for_edit_submit() {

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

    $entry_date=date("Y-M-d h:i:s");

    $order_id = $_POST['order_id'];
    $open_for = $_POST['open_for'];
    $spec_status = 0;
	
/* 	switch ($open_for){
		case "IB":
		  $spec_status = 4;
		case "PD":
		 $spec_status = 3;
		 case "PDIB":
		 $spec_status = 7;
	} 
*/
	$operation="";
	if($open_for=="IB"){
		 $spec_status = 4;
         $operation="Open For IB";
	}elseif($open_for=="PD"){
		 $spec_status = 3;
         $operation="Open For PD";
	}elseif($open_for=="PDIB"){
		 $spec_status = 7;
         $operation="Open For PD & IB";
	}

  om_open_email($order_id, $open_for);
  
   // $sql = "UPDATE tbl_order SET spec_status=$spec_status, spec_status_update_date='$entry_date' WHERE order_id in ($order_id) ";
  //  odbc_exec($conn_db, $sql);
  //  $sql2 = "UPDATE tbl_released_order_om SET spec_status=$spec_status, spec_status_update_date='$entry_date' WHERE order_id in($order_id)";
  //  odbc_exec($conn_db, $sql2);
  
      $sql = "UPDATE ord SET ord.spec_status=$spec_status, ord.spec_status_update_date='$entry_date'
 FROM tbl_order ord, tbl_om_data om
  WHERE ord.order_id=om.order_id 
      AND om.technical_sheet_status='Delivered to Floor'
      AND  ord.order_id in ($order_id)";
    odbc_exec($conn_db, $sql);

    $sql2 = "UPDATE ord SET ord.spec_status=$spec_status, ord.spec_status_update_date='$entry_date'
 FROM tbl_released_order_om ord, tbl_om_data om
  WHERE ord.order_id=om.order_id 
      AND om.technical_sheet_status='Delivered to Floor'
      AND  ord.order_id in ($order_id)";      
    odbc_exec($conn_db, $sql2);
    
    $sql3 = "UPDATE tbl_om_data SET technical_sheet_status='Under Review' WHERE order_id in($order_id)
			and technical_sheet_status='Delivered to Floor'";
    odbc_exec($conn_db, $sql3);


         /**
        * Order Status Update for Spec status 
        * add : 29 Sept, 2016 
        **/


    /*****
    **Order Status
    ******/ 

    $array = explode(',', $order_id);
    foreach($array as $id){
            order_status_update($id,$spec_status,$operation,$conn_db);

    }

        

       


    // New Condition ADD 10 4 2016

    if ($open_for != 'IB' && ($spec_status == 3 || $spec_status==7)) {

        $sql = "UPDATE tbl_order
        SET review_area=$spec_status
            WHERE  sample_order_no=(SELECT sample_order_no from tbl_order where order_id in($order_id))
                AND im_status<>'Planned'
                AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
				AND order_id in(select order_id from tbl_om_data where technical_sheet_status='Delivered To Floor')
				";


        odbc_exec($conn_db, $sql);

        $sql = "UPDATE tbl_released_order_om
        SET review_area=$spec_status
            WHERE  sample_order_no=(SELECT sample_order_no from tbl_released_order_om where order_id in($order_id))
                AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
				AND order_id in(select order_id from tbl_om_data where technical_sheet_status='Delivered To Floor')
				";

        odbc_exec($conn_db, $sql);

    /*****
    **Order Status
    ******/ 

        $cQry="SELECT order_id FROM tbl_order
            WHERE  sample_order_no=(SELECT sample_order_no from tbl_order where order_id in($order_id))
                AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
                AND order_id in(select order_id from tbl_om_data where technical_sheet_status='Delivered To Floor')
                ";
        $rs=odbc_exec($conn_db,$cQry);

        while(odbc_fetch_row($rs)){

            $id=odbc_result($rs,'order_id');

            order_status_update($id,$spec_status,$operation,$conn_db);

        }



    }


    order_history_update($order_id);
   
   

    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
    } else {
        odbc_rollback($conn_db);
        echo '<script language="javascript">alert("Operation Fail");</script>';
    }
    odbc_close($conn_db);
	
	OM_order_open_for_edit();
}

function om_open_email($order_id, $open_for) {

    include("admin/connection.php");
    $email_message = '';
    $to = $_SESSION['SESS_EMAIL'];
    $to_name = $_SESSION['SESS_NAME'];

    $sql = "SELECT *  FROM [tbl_user] WHERE user_area in('OM','$open_for') AND user_email is not null  ";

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
User ' . $to_name . ' has been Opend the following order(s) for further verification of '.$open_for.'.<br/>';

    $email_message.= '<br/><br/>';
if($open_for=='IB'){
    $sql = "SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last From tbl_released_order_om where order_id in($order_id)";
    }else{
    $sql = "
     SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last 
     From tbl_released_order_om 
       WHERE  sample_order_no=(SELECT sample_order_no from tbl_released_order_om where order_id in($order_id))
                AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
                AND order_id in(select order_id from tbl_om_data where technical_sheet_status='Delivered To Floor')";
    }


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

    $subject = 'Order Open for Review.';

//echo $email_message;

    /* Store email */

    $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]([e_from],[e_sub],[e_body],[e_code],[entry_date])
     VALUES
           ('$to' ,'$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $sql = "SELECT * FROM [tbl_user]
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

    //e_mail($cc, $to, $subject, $email_message);
	SendEmail( $to,$cc, $subject, $email_message);
}


function open_edit_list(){
    include "admin/connection.php";
                                    $user_id = $_SESSION["SESS_MEMBER_ID"];
                                    ?>
                                    <div class="sidebar">
                                       <!-- <ul>
                                            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li> -->     
                                        </ul>
                                    </div>

                                    <div class="main-area">
                                        <div class="table-content">
                                            <div class="headerbar">
                                                <div style="padding:1px;">
                                                    <h4>Search for reviewed TS Release</h4>
                                                </div>
                                            </div>
                                            <div class="row-fluid">
                                                <form method="POST" action="home_ib.php" id="open_edit_list_submit" >
                                                    <input type="hidden" name="sql" value="open_edit_list_submit">

                                                    <div class="col-sm-3">
                                                        <div class="widget">
                                                            <div class="widget-title">
                                                                SEARCH CRITERIA
                                                            </div><!--"widget-title"-->
                                                            <div class="padded">
                                                               
                                                                        <input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
                                                                            SEASON
                                                                        <br/>
                                                                    
                                                                        <select class="input-small" name="ord_season" >
                                                                            <option></option>
                                                                            <option value="SS">SS</option>
                                                                            <option value="AW">AW</option>
                                                                        </select>
                                                                        <select class="input-small" name="ord_season_year" >
                                                                            <option></option>
                                                                            <?php
                                                                            for($ord_season_year=date("y")+1;$ord_season_year>14;$ord_season_year--){
                                                                                echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
                                                                            }
                                                                            
                                                                            ?>
                                                                        </select>
                                                                        <br/>
                                                                        <input id="chk_cust_name" name="chk_cust_name" value="season" class="styled" type="checkbox">
                                                                            NAME
                                                                        <br/>
                                                                    

                                                                        <SELECT type="text" class="form-control" id="cust_name1" name="cust_code">
                                                                            <option></option>
                                                                            <?php

                                                                            $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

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
                                                                        <input id="chk_orders" name="chk_orders" value="season" type="checkbox">
                                                                            Order ID
                                                                        <br/>
                                                                        <input type="text" class="form-control" id="order_ids" name="order_ids" placeholder="1001,1002">
                                                          
                                                            </div><!--padded-->
                                                            <div class="widget-title">
                                                                <div class="pull-right"><button class="btn btn-primary" type="submit">Search</button></div>
                                                            </div><!--"widget-title"-->
                                                        </div> <!--widget-->
                                                    </div>
                                                </form>


                                                <script>
                                                    $(function () {
                                                        $("#cust_name").select2();

                                                    });


                                                </script>


                                                <?php

}

function open_edit_list_submit() {
    $condition = '';
    $user_area = $_SESSION["SESS_AREA"];
    switch ($user_area) {
        case "PD":
            $condition = " AND s.spec_status in(3,7) ";
            break;
        case "IM":
            $condition = " AND s.spec_status in(4) ";
            break;
        case "OM":
            $condition = " AND s.spec_status in(5,8) ";
            break;
    }


        if (isset($_POST['chk_season'])) {
            $ord_season = $_POST['ord_season'];
            $ord_season_year = $_POST['ord_season_year'];
            $condition.=" AND s.ord_season='$ord_season' AND ord_season_year=$ord_season_year ";
        }
        if (isset($_POST['chk_cust_name'])) {
            $cust_code = $_POST['cust_code'];
            $condition.=" AND s.cust_code='$cust_code' ";
        }
        if (isset($_POST['chk_im_status'])) {
            $im_status = $_POST['im_status'];
            $condition.=" AND s.im_status='$im_status' ";
        }


        if (isset($_POST['chk_orders']) && $_POST['order_ids']!="") {
            $order_ids = $_POST['order_ids'];
            $condition.=" AND s.order_id in($order_ids)";
        }
    ?>
    <div class="sidebar">
       <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li> -->
        </ul>
    </div>
    <div class="main-area">
        <div class="table-content">
            <div class="container-fluid">
                <div class="row-fluid">
                    <form method="post" action="home_ib.php" id="spec_status_form">
                        <input type="hidden" name="sql" value="edit_spec_status_submit"/>
                        <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
                        <div class="panel panel-success">
                            <div class="panel-heading">
							 <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                       
                                <span><strong>Order For Spec Status Update</strong></span>

                                <button type="submit" id="save_btn" class="btn btn-success pull-right" name=""> submit </button>
                            </div>

                            <div class="panel-body table-responsive">
                                <table class="table table-condensed table-bordered table-heading" id="datatable-5">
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
                                            <td>PD</td>
                                            <td>Status</td>
                                            <td>Submission date</td>
                                            <td>IB Remarks</td>
                                            <td>PD Remarks</td>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        include("admin/connection.php");
                                        $sql = "SELECT "
                                                . " order_id, sample_order_no, cust_name, shop_order_no, apex_sales_part,last,"
                                                . " cust_po_no, upper_leather_1, upper_leather_2, lining,outsole_article , spec_status, spec_status_update_date, pd	"
                                                . " from view_im_order_with_sample"
                                                . " where release_status='COMPLETE'  $condition";


                                                $sql="SELECT 
                                                s.order_id, s.sample_order_no, s.cust_name, s.shop_order_no, s.apex_sales_part,s.last,
                                                s.cust_po_no, s.upper_leather_1, s.upper_leather_2, s.lining, s.outsole_article , 
                                                s.spec_status,s.spec_status_update_date, s.pd, s.remarks ib_remarks, b.revision_remarks pd_remarks
                                                from view_im_order_with_sample s
                                                left outer join tbl_bom_master b
                                                on s.bom_no=b.bom_no
                                                where s.release_status='COMPLETE' 
                                                 $condition";
												
												 $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
												$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                                        $rs = odbc_exec($conn_db, $sql);
                                        $i = 0;
                                        while (odbc_fetch_row($rs)) {
                                            $i++;
                                            $spec_status = "";
                                            $spec_status = odbc_result($rs, "spec_status");

                                            $status = "";

                                            switch ($spec_status) {
                                                case "0":
                                                    $status = "Completed By PD";
                                                    break;
                                                case "1":
                                                    $status = "To Be Verified By OM";
                                                    break;
                                                case "2":
                                                    $status = "Verified By OM";
                                                    break;
                                                case "3":
                                                    $status = "Open for Revise by PD";
                                                    break;
                                                case "4":
                                                    $status = "Open for Revise/Verify by IB";
                                                    break;
                                                case "5":
                                                    $status = "Open for Revise Verified By OM";
                                                    break;
                                                case "6":
                                                    $status = "Delivered to floor with revision";
                                                    break;
												 case "7":
                                                    $status = "Open For Revise by PD & IB ";
                                                    break;
                                                 case "8":
                                                    $status = "Verified by PD & Pending for OM ";
                                                    break;
                                            }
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
                                                <td><?php echo odbc_result($rs, "pd"); ?></td>
                                                <td><?php echo $status; ?></td>
                                               <td><?php if(date("Y-m-d",strtotime(odbc_result($rs, "spec_status_update_date")))!='1970-01-01'){ echo date("d M,Y",strtotime(odbc_result($rs, "spec_status_update_date"))) ;} ?></td>
                                               <td><?php echo odbc_result($rs, "ib_remarks"); ?></td>
                                               <td><?php echo odbc_result($rs, "pd_remarks"); ?></td>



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




function edit_spec_status_submit() {

    include("admin/connection.php");

    $spec_status = '';
    $user_area = $_SESSION["SESS_AREA"];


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



    switch ($user_area) {
        case "PD":
            $spec_status = " spec_status=8 ";
            $op_id=8;
            $operation="Reverified by PD  & pending for OM";
            break;
        case "IM":
            $spec_status = " spec_status=5 ";
            $op_id=5;
            $operation="Reverified by IB";
            break;
        case "OM":
            $spec_status = " spec_status=6  ";
            $op_id=6;
            $operation="Delivered to Floor With Revision";
            
            break;
    }   




    $complete_id = '';
    $update_by = $user_id . "#" . date("Y-M-d h:i:s");

    foreach ($_POST['checkbox'] as $i) {
        $ord_id = clean($_POST['order_id' . $i]);

        $user_id = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d H:i:s');
        $complete_id.=',' . $ord_id;

        $revision_status="";
        if ($user_area == 'OM') {
            $revision = ReturnFieldValue("tbl_order", "order_id=$ord_id", "isnull(revision,0) revision");
            $revision++;
            $revision_status = " , revision=$revision ";

            if (SeekRecord("tbl_released_order_om", "order_id=$ord_id and review_area=3") == True) {

                $sql = "UPDATE tbl_order
                       SET
                       revision=isnull(revision,0)+1
                        , update_by='$update_by'
                        WHERE  sample_order_no=(SELECT sample_order_no from tbl_order where order_id=$ord_id) 
                        AND im_status<>'Planned'
                        AND isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN)
						AND order_id in(select order_id from tbl_om_data where technical_sheet_status in('Delivered To Floor','Under Review'))
						";

                odbc_exec($conn_db, $sql);

                $sql = "UPDATE tbl_released_order_om
                         SET revision=isnull(revision,0)+1
                        , update_by='$update_by'
                        WHERE  sample_order_no=(SELECT sample_order_no from tbl_released_order_om where order_id=$ord_id) 
                        AND isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN)
						AND order_id in(select order_id from tbl_om_data where technical_sheet_status  in('Delivered To Floor','Under Review'))
						";

                odbc_exec($conn_db, $sql);
            }
			
			
			 $sql = "UPDATE tbl_om_data SET technical_sheet_status='Delivered To Floor' WHERE order_id = $ord_id"; 	
			odbc_exec($conn_db, $sql);
	
        } 
			
			$spec=ReturnFieldValue("tbl_order","order_id=$ord_id","spec_status");
			if($spec==7){
			 $spec_status = " spec_status=4 ";
              $op_id=4;
                $operation="Verified by PD & pending for IB";
            
			}

                edit_complete_verify_email($ord_id,$spec);


          $sql = "UPDATE tbl_order SET $spec_status $revision_status , spec_status_update_date='$entry_date' WHERE order_id = $ord_id ";
            odbc_exec($conn_db, $sql);
           $sql = "UPDATE tbl_released_order_om SET $spec_status  $revision_status , spec_status_update_date='$entry_date' WHERE order_id = $ord_id";
            odbc_exec($conn_db, $sql);
        
       
	

        order_status_update($ord_id,$op_id,$operation,$conn_db);
    }
    $order_id = substr($complete_id, 1);


    order_history_update($order_id);



    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
    } else {
        odbc_rollback($conn_db);
        echo '<script language="javascript">alert("Operation Fail");</script>';
    }
    odbc_close($conn_db);
	
	
	open_edit_list();
}

function edit_complete_verify_email($order_id,$spec) {

    include("admin/connection.php");
    $email_message = '';
    $to = $_SESSION['SESS_EMAIL'];
    $to_name = $_SESSION['SESS_NAME'];
    $user_area = trim($_SESSION["SESS_AREA"]);
    $other_dept = '';
    $subject = '';
    switch ($user_area) {
        case "PD":
            $other_dept = "IM";
            $subject = 'Edit & Verified by ' . $user_area;

            break;
        case "IM":
            $other_dept = "OM";
            $subject = 'Edit & Verified by ' . $user_area;

            break;
        case "OM":
            $other_dept = "IM";
            $subject = 'Verified by ' . $user_area;
            break;
    }


    //$sql = "SELECT *  FROM [tbl_user] WHERE user_area in('$user_area','$other_dept') AND user_email is not null  ";
    $sql = "SELECT distinct user_email  FROM [tbl_user] WHERE user_area in('$user_area','$other_dept') AND user_email is not null and  user_email!='$to' ";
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

if($spec==7){

    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified and released the following order(s) for further verification of OM user.<br/>';
}elseif($spec==3){
    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified and released the following order(s) for further verification of IB user.<br/>';

}elseif($spec==5){
    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified and released the following order(s) for further verification of OM user.<br/>';

}
    $email_message.= '<br/><br/>';
     if($user_area=='OM' && $spec!=5){

          $sql = "
     SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last 
     From tbl_released_order_om 
       WHERE  sample_order_no=(SELECT sample_order_no from tbl_released_order_om where order_id in($order_id))
                AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
                AND order_id in(select order_id from tbl_om_data where technical_sheet_status  in('Delivered To Floor','Under Review'))";
				
		$sql = "  SELECT o.Order_id, o.Shop_order_no, o.cust_name, o.apex_sales_part,o.last , o.remarks ib_remarks, b.revision_remarks pd_remarks
     From tbl_released_order_om o
LEFT OUTER JOIN tbl_sample_info s on o.sample_order_no=s.sample_order_no
LEFT OUTER JOIN tbl_bom_master b on b.bom_no=s.BOM_no
LEFT OUTER JOIN tbl_technical_sheet t on b.bom_no=t.BOM_NO

       WHERE o.sample_order_no=(SELECT sample_order_no from tbl_released_order_om where order_id in($order_id))
                AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
                AND order_id in(select order_id from tbl_om_data where technical_sheet_status  in('Delivered To Floor','Under Review'))
";

    }else{
    $sql = "SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last From tbl_released_order_om 
	where order_id in($order_id)";
	
    $sql =" SELECT o.Order_id, o.Shop_order_no, o.cust_name, o.apex_sales_part,o.last, o.remarks ib_remarks, b.revision_remarks pd_remarks
From tbl_released_order_om o
LEFT OUTER JOIN tbl_sample_info s on o.sample_order_no=s.sample_order_no
LEFT OUTER JOIN tbl_bom_master b on b.bom_no=s.BOM_no
LEFT OUTER JOIN tbl_technical_sheet t on b.bom_no=t.BOM_NO
where o.order_id in($order_id);";
    }
	//echo $sql;
	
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



//echo $email_message;

    /* Store email */

    $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]([e_from],[e_sub],[e_body],[e_code],[entry_date])
     VALUES
           ('$to' ,'$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $sql = "SELECT * FROM [tbl_user]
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

    //e_mail($cc, $to, $subject, $email_message);
	SendEmail( $to,$cc, $subject, $email_message);
}


function open_edit_list_for_pd() {
    $condition = '';
    $user_area = $_SESSION["SESS_AREA"];
   
            $condition = " AND spec_status in(3,7) ";
     
    ?>
    <div class="sidebar">
      <!--  <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>           
            <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
        </ul> -->
    </div>
    <div class="main-area">
        <div class="table-content">
            <div class="container-fluid">
                <div class="row-fluid">
                    <form method="post" action="home_ib.php" id="spec_status_form">
                        <input type="hidden" name="sql" value="edit_spec_status_submit_pd"/>
                        <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
                        <div class="panel panel-success">
                            <div class="panel-heading">
							<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                <span><strong>Order For Spec Status Update</strong></span>

                                <button type="submit" id="save_btn" class="btn btn-success pull-right" name=""> submit </button>
                            </div>

                            <div class="panel-body table-responsive">
                                <table class="table table-condensed table-bordered table-heading" id="datatable-5">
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
                                            <td>PD</td>
                                            <td>Status</td>
                                            <td>Submission date</td>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        include("admin/connection.php");
                                        $sql = "select "
                                                . " order_id, sample_order_no, cust_name, shop_order_no, apex_sales_part,last,"
                                                . " cust_po_no, upper_leather_1, upper_leather_2, lining,outsole_article , spec_status, spec_status_update_date, pd "
                                                . " from view_im_order_with_sample"
                                                . " where release_status='COMPLETE'  $condition";
												
												 $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SPC STATUS';
													$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                                        $rs = odbc_exec($conn_db, $sql);
                                        $i = 0;
                                        while (odbc_fetch_row($rs)) {
                                            $i++;
                                            $spec_status = "";
                                            $spec_status = odbc_result($rs, "spec_status");

                                            $status = "";

                                            switch ($spec_status) {
                                                case "0":
                                                    $status = "Completed By PD";
                                                    break;
                                                case "1":
                                                    $status = "To Be Verified By OM";
                                                    break;
                                                case "2":
                                                    $status = "Verified By OM";
                                                    break;
                                                case "3":
                                                    $status = "Open for Revise by PD";
                                                    break;
                                                case "4":
                                                    $status = "Open for Revise/Verify by IB";
                                                    break;
                                                case "5":
                                                    $status = "Open for Revise Verified By OM";
                                                    break;
                                                case "6":
                                                    $status = "Delivered to floor with revision";
                                                    break;
                                                 case "7":
                                                    $status = "Open For Revise by PD & IB ";
                                                    break;
                                                 case "8":
                                                    $status = "Verified by PD & Pending for OM ";
                                                    break;
                                            }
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
                                                <td><?php echo odbc_result($rs, "pd"); ?></td>
                                                <td><?php echo $status; ?></td>
                                               <td><?php if(date("Y-m-d",strtotime(odbc_result($rs, "spec_status_update_date")))!='1970-01-01'){ echo date("d M,Y",strtotime(odbc_result($rs, "spec_status_update_date"))) ;} ?></td>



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

function edit_spec_status_submit_pd() {

    include("admin/connection.php");

    $spec_status = '';
    $user_area = $_SESSION["SESS_AREA"];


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



            $spec_status = " spec_status=8 ";
            $op_id=8;
            $operation="Reverified by PD  & pending for OM";





    $complete_id = '';
    $update_by = $user_id . "#" . date("Y-M-d h:i:s");

    foreach ($_POST['checkbox'] as $i) {
        $ord_id = clean($_POST['order_id' . $i]);

        $user_id = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d H:i:s');
        $complete_id.=',' . $ord_id;

        if ($user_area == 'OM') {
            $revision = ReturnFieldValue("tbl_order", "order_id=$ord_id", "isnull(revision,0) revision");
            $revision++;
            $spec_status.= " , revision=$revision ";

            if (SeekRecord("tbl_released_order_om", "order_id=$ord_id and review_area=3") == True) {

                $sql = "UPDATE tbl_order
                       SET
                       revision=isnull(revision,0)+1
                        , update_by='$update_by'
                        WHERE  sample_order_no=(SELECT sample_order_no from tbl_order where order_id=$ord_id) 
                        AND im_status<>'Planned'
                        AND isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN)
                        AND order_id in(select order_id from tbl_om_data where technical_sheet_status in('Delivered To Floor','Under Review'))
                        ";

                odbc_exec($conn_db, $sql);

                $sql = "UPDATE tbl_released_order_om
                         SET revision=isnull(revision,0)+1
                        , update_by='$update_by'
                        WHERE  sample_order_no=(SELECT sample_order_no from tbl_released_order_om where order_id=$ord_id) 
                        AND isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN)
                        AND order_id in(select order_id from tbl_om_data where technical_sheet_status  in('Delivered To Floor','Under Review'))
                        ";

                odbc_exec($conn_db, $sql);
            }
        } 
            
            $spec=trim(ReturnFieldValue("tbl_order","order_id=$ord_id","spec_status"));
            if($spec==7){
             $spec_status = " spec_status=4 ";
              $op_id=4;
                $operation="Verified by PD & pending for IB";
            
            }

                edit_by_pd_complete_verify_email($ord_id,$spec);


            $sql = "UPDATE tbl_order SET $spec_status, spec_status_update_date='$entry_date' WHERE order_id = $ord_id ";
            odbc_exec($conn_db, $sql);
            $sql = "UPDATE tbl_released_order_om SET $spec_status , spec_status_update_date='$entry_date' WHERE order_id = $ord_id";
            odbc_exec($conn_db, $sql);
        
        $sql = "UPDATE tbl_om_data SET technical_sheet_status='Delivered To Floor' WHERE order_id = $ord_id";
        odbc_exec($conn_db, $sql);

        order_status_update($ord_id,$op_id,$operation,$conn_db);
    }
    $order_id = substr($complete_id, 1);


    order_history_update($order_id);



    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">alert("Operation Successfully complete");   </script>';
    } else {
        odbc_rollback($conn_db);
        echo '<script language="javascript">alert("Operation Fail");</script>';
    }
    odbc_close($conn_db);
	
	open_edit_list_for_pd();
}

function edit_by_pd_complete_verify_email($order_id,$spec) {

    include("admin/connection.php");
    $email_message = '';
    $to = $_SESSION['SESS_EMAIL'];
    $to_name = $_SESSION['SESS_NAME'];
    $user_area = $_SESSION["SESS_AREA"];
    $other_dept = '';
    $subject = '';
   /* switch ($user_area) {
        case "PD":
            $other_dept = "IM";
            $subject = 'Edit & Verified by ' . $user_area;

            break;
        case "IM":
            $other_dept = "OM";
            $subject = 'Edit & Verified by ' . $user_area;

            break;
        case "OM":
            $other_dept = "IM";
            $subject = 'Verified by ' . $user_area;
            break;
    }
*/

    $sql = "SELECT *  FROM [tbl_user] WHERE user_area in('PD','IM') AND user_email is not null  ";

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

if($spec==7){

    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified and released the following order(s) for further verification of OM user.<br/>';
}elseif($spec==3){
    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified and released the following order(s) for further verification of IB user.<br/>';

}elseif($spec==5){
    $email_message = 'Dear Sir,<br/><br/>
User ' . $to_name . ' has verified and released the following order(s) for further verification of OM user.<br/>';

}

    $email_message.= '<br/><br/>';
    if($spec==7){

          $sql = "
     SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last 
     From tbl_released_order_om 
       WHERE  sample_order_no=(SELECT sample_order_no from tbl_released_order_om where order_id in($order_id))
                AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
                AND order_id in(select order_id from tbl_om_data where technical_sheet_status='Under Review')";

    }else{
    $sql = "SELECT Order_id, Shop_order_no, cust_name, apex_sales_part,last From tbl_released_order_om where order_id in($order_id)";
        
    }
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



 $email_message;

    /* Store email */

    $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]([e_from],[e_sub],[e_body],[e_code],[entry_date])
     VALUES
           ('$to' ,'$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $sql = "SELECT * FROM [tbl_user]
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

   // e_mail($cc, $to, $subject, $email_message);
   SendEmail( $to,$cc, $subject, $email_message);
}





?>
<style>
    .modal{
        background:rgba(255,255,255,.04);
    }
</style>

<script>
    $(function () {

        $("#bom_order_search").on("click", function () {
            var bom_no = $("#bom_no").val();

            $.ajax({
                url: "include/function_spec_status_update.php",
                data: {bom_no: bom_no, token: "bom_shop_order"},
                beforeSend: function () {
                    $("#bom_shop_order_data").html('<i class="fa fa-spinner fa-spin fa-3x"></i><h3> Loading');
                },
                success: function (data) {

                    $("#bom_shop_order_data").html(data);

                }, complete: function () {
                    $('#bom_shop_order').modal("show");
                }
            });

        });

        $("body").on("click", ".order", function () {
            var order_id = $(this).attr("id");
            $("#order_id").val(order_id);
            $("tr").removeClass("success");
            $(this).addClass("success");
            order_detail_b();
        });

        $("#spec_status_form").submit(function (event) {

            var m = "Are you confirm?";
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


        $('#order_id').on("blur", function () {
            order_detail_b();
        });

        function order_detail_b() {
            var q = $('#order_id').val();

            var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";

            $.ajax({
                url: "include/function_spec_status_update.php",
                data: {order_id: q, user_id: user_id},
                beforeSend: function () {
                    $("#view_order_details").html('<i class="fa fa-spinner fa-spin fa-3x"></i><h3> Loading');
                },
                success: function (data) {

                    $("#view_order_details").html(data);

                }, complete: function () {
                    $("#view_order_details").fadeIn();
                }
            });

        }

    });
</script>

<?php
    function order_status_update($order_id,$op_id,$operation,$conn_db){

        $user_id=$_SESSION['SESS_MEMBER_ID'];
        $entry_date=date("Y-m-d");
        $entry_datetime=date('Y-m-d H:i:s');

        $sql="INSERT INTO tbl_order_status (order_id,op_id,operation,entry_date,entry_datetime,user_id)"
            ." VALUES($order_id,$op_id,'$operation','$entry_date','$entry_datetime','$user_id')";
        return $x=odbc_exec($conn_db,$sql);

    }


       function order_history_update($order_id){

                require('admin/connection.php');

                    $sql = "INSERT INTO [tbl_order_history] ([order_id]
                              ,[cust_code]
                              ,[cust_name]
                              ,[cust_po_no]
                              ,[po_ref_no]
                              ,[order_receive_date]
                              ,[cd_date]
                              ,[cwd_date]
                              ,[shop_order_no]
                              ,[work_status]
                              ,[confirm_status]
                              ,[order_type]
                              ,[Priority]
                              ,[cust_item_no]
                              ,[apex_sales_part]
                              ,[old_apex_aritcle]
                              ,[last]
                              ,[upper_leather_1]
                              ,[upper_leather_2]
                              ,[upper_leather_3]
                              ,[upper_leather_4]
                              ,[upper_leather_5]
                              ,[socks]
                              ,[lining]
                              ,[lining2]
                              ,[outsole_article]
                              ,[pre_shop_order_ref]
                              ,[apex_code]
                              ,[PI_no]
                              ,[agent_responsible]
                              ,[im_status]
                              ,[order_status]
                              ,[totalqty]
                              ,[price]
                              ,[currency]
                              ,[update_status]
                              ,[remarks]
                              ,[user_id]
                              ,[entry_date]
                              ,[rd_date]
                              ,[rd_sys_update]
                              ,[update_date]
                              ,[pd_date]
                              ,[sample_order_no]
                              ,[cust_po_date]
                              ,[ord_season]
                              ,[ord_season_year]
                              ,[SOCKS_LABEL]
                              ,[SHOE_BOX]
                              ,[shoe_box_size]
                              ,[HANG_TAG]
                              ,[LEAFLET]
                              ,[ANTIFURTO]
                              ,[HANG_TAG_2]
                              ,[LOGO]
                              ,[PICTOGRAM_INFO]
                              ,[OTHERS_INFO]
                              ,[TS_REMARKS]
                              ,[rd_remarks]
                              ,[update_by]
                              ,[spec_status]
                              ,[wrapping_paper]
                              ,[shoe_filler]
                              ,[pack_assort]
                              ,[stampa_upper1]
                              ,[stampa_upper2]
                              ,[stampa_upper3]
                              ,[stampa_upper4]
                              ,[stampa_upper5]
                              ,[stampa_lining1]
                              ,[stampa_lining2]
                              ,[stampa_socks]
                              ,[stampa_sole]
                              ,[revision]
                              ,[review_area]
                              ,[shipment_mode]
                              ,[spec_status_update_date]
                                       )
                            SELECT  [order_id]
                              ,[cust_code]
                              ,[cust_name]
                              ,[cust_po_no]
                              ,[po_ref_no]
                              ,[order_receive_date]
                              ,[cd_date]
                              ,[cwd_date]
                              ,[shop_order_no]
                              ,[work_status]
                              ,[confirm_status]
                              ,[order_type]
                              ,[Priority]
                              ,[cust_item_no]
                              ,[apex_sales_part]
                              ,[old_apex_aritcle]
                              ,[last]
                              ,[upper_leather_1]
                              ,[upper_leather_2]
                              ,[upper_leather_3]
                              ,[upper_leather_4]
                              ,[upper_leather_5]
                              ,[socks]
                              ,[lining]
                              ,[lining2]
                              ,[outsole_article]
                              ,[pre_shop_order_ref]
                              ,[apex_code]
                              ,[PI_no]
                              ,[agent_responsible]
                              ,[im_status]
                              ,[order_status]
                              ,[totalqty]
                              ,[price]
                              ,[currency]
                              ,[update_status]
                              ,[remarks]
                              ,[user_id]
                              ,[entry_date]
                              ,[rd_date]
                              ,[rd_sys_update]
                              ,[update_date]
                              ,[pd_date]
                              ,[sample_order_no]
                              ,[cust_po_date]
                              ,[ord_season]
                              ,[ord_season_year]
                              ,[SOCKS_LABEL]
                              ,[SHOE_BOX]
                              ,[shoe_box_size]
                              ,[HANG_TAG]
                              ,[LEAFLET]
                              ,[ANTIFURTO]
                              ,[HANG_TAG_2]
                              ,[LOGO]
                              ,[PICTOGRAM_INFO]
                              ,[OTHERS_INFO]
                              ,[TS_REMARKS]
                              ,[rd_remarks]
                              ,[update_by]
                              ,[spec_status]
                              ,[wrapping_paper]
                              ,[shoe_filler]
                              ,[pack_assort]
                              ,[stampa_upper1]
                              ,[stampa_upper2]
                              ,[stampa_upper3]
                              ,[stampa_upper4]
                              ,[stampa_upper5]
                              ,[stampa_lining1]
                              ,[stampa_lining2]
                              ,[stampa_socks]
                              ,[stampa_sole]
                              ,[revision]
                              ,[review_area]
                              ,[shipment_mode]
                              ,[spec_status_update_date]
                             
                                FROM tbl_order WHERE order_id in($order_id) ";

                    odbc_exec($conn_db, $sql);
            }
?>
