

<?php
/** Ajax request result pass **/
if(isset($_GET["token"]) && $_GET["token"]=="GET_LAB_CODE")
{
	include('../../admin/connection.php');
	$lab_name=$_GET["lab_name"];
	$qry="SELECT lab_short_name FROM [tbl_testing_lab] WHERE lab_name='$lab_name'";
	
	$r=odbc_exec($conn_db,$qry);
	
	echo odbc_result($r,1);
	
	exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="GET_test_result_status" && isset($_GET["sample_req_code"])){
    include('../../admin/connection.php');
$sample_req_code=$_GET["sample_req_code"];
                                                      
 $sql = "SELECT * FROM tbl_test_result_status Where sample_req_code='$sample_req_code'";
 $r = odbc_exec($conn_db, $sql);
 
 $row=odbc_fetch_array($r);
array_walk_recursive($row, function (&$item, $key) {
    $item = null === $item ? '' : $item;
});

 echo json_encode($row);

exit;
}
?>

<style type="text/css">
        .editable{
                background: #ffffff !important;
                border: 0px solid #ffffff !important;
                box-shadow: inset 0 0px 10px rgba(0, 0, 0, 0.0) !important;
                padding:0 !important;
                margin: 0 !important;

        }
        .tableborder{
            border:1px solid #000;
            background-color: #fff;
        }
        .tableborder tr{
            border:1px solid #000;
        }
        .tableborder td{
            border:1px solid #000;
            padding-left:5px;
            overflow:hidden;
        }

        .tableborder th{
            border:1px solid #000;
            padding-left:5px;
            overflow:hidden;
        }
        
    </style>

<?php


function duplicate_ref_article_list(){
     include('admin/connection.php'); // include database connectivity

     $query="select  ord.ord_season + CAST(ord.ord_season_year  AS NVARCHAR(20)) [SEASON], tr.order_id [REQUESTED ORDER ID],  ord.shop_order_no [SHOP ORDER], ord.cust_item_no [CUSTOMER ARTICLE], z.order_id [CUSTOMER ARTICLE USED AS REFERANCE WITH ORDER ID] from tbl_test_request tr, tbl_order ord ,
(select ra.order_id, ra.ref_articles, o.ord_season, o.ord_season_year from tbl_test_request_ref_articles ra inner join tbl_order o on ra.order_id=o.order_id) z
 where tr.order_id=ord.order_id and z.ord_season=ord.ord_season and z.ord_season_year=ord.ord_season_year and z.ref_articles=ord.cust_item_no
 order by ord.ord_season_year desc, ord.ord_season";
 $r=odbc_exec($conn_db, $query);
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
                    <h4>DUPLICATE ARTICLE LIST</h4>
                </div>
            </div>
            <div class="row-fluid">
                <div class="col-sm-12 widget">
                    <div class="padded">
                    <?php echo odbc_result_all($r,'class="table table-datatable table-condensed table-bordered" id="datatable-1"'); ?>
                </div>
                </div>
            </div>
        </div>
    </div>

    <?php

}

/* Function: tr_pending_list */

function tr_pending_list() {
    include('admin/connection.php'); // include database connectivity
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
                    <h4>REQUESTED TEST LIST</h4>
                </div>
            </div>
            <div class="row-fluid">
                <div class="col-sm-12">
                    <div class="" id="result_for_release">
                    </div>
                    <form method="POST" action="home_testing.php">
                        <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                        <input type="hidden" name="sql" value="test_request_submit">

                        <div class="widget">

                            <div class="padded">
                                <div class="table-responsive">
                                    <?php
                                    include('admin/connection.php');

                                    /* Get release order data from OM */

//$sql="SELECT tbl_order.*, tz.zone, tz.test_package FROM tbl_order tbl_order LEFT OUTER JOIN tbl_testing_zone tz  ON tz.cust_code=tbl_order.cust_code WHERE order_id is not null $condition ";
//$sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
//dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
//dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
//dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
//dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, dbo.tbl_order.priority
//FROM dbo.tbl_testing_zone RIGHT OUTER JOIN
//dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
//dbo.tbl_test_request LEFT OUTER JOIN
//dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
//WHERE (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='New Request')";
//
//$sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
//dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date, dbo.tbl_order.pd_date, dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, 
//dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, 
//dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, 
//dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, 
//dbo.tbl_testing_lab.contact, VIEW_SAMPLE_ALL.approval, dbo.tbl_test_request.payment_by, dbo.tbl_test_request.package_code
//FROM         dbo.VIEW_SAMPLE_ALL RIGHT OUTER JOIN
//dbo.tbl_order ON dbo.VIEW_SAMPLE_ALL.sample_order_no = dbo.tbl_order.sample_order_no LEFT OUTER JOIN
//dbo.tbl_testing_zone ON dbo.tbl_order.cust_code = dbo.tbl_testing_zone.cust_code RIGHT OUTER JOIN
//dbo.tbl_test_request ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id CROSS JOIN
//dbo.tbl_testing_lab
//WHERE     (dbo.tbl_order.order_status = 1) AND (dbo.tbl_test_request.status = 'New Request')";


                                    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                                        dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date, dbo.tbl_order.pd_date, dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, 
                                                        dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, 
                                                        dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, 
                                                        dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, dbo.tbl_testing_zone.test_package, VIEW_SAMPLE_ALL.approval, dbo.tbl_test_request.payment_by, dbo.tbl_test_request.package_code, dbo.tbl_test_request.test_lab, dbo.tbl_order.priority, tbl_test_request.ref_articles
                                          FROM  dbo.tbl_test_request
                                          LEFT OUTER JOIN dbo.tbl_order ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                                          LEFT OUTER JOIN dbo.VIEW_SAMPLE_ALL  ON dbo.VIEW_SAMPLE_ALL.sample_order_no = dbo.tbl_order.sample_order_no
                                          LEFT OUTER JOIN dbo.tbl_testing_zone ON dbo.tbl_order.cust_code = dbo.tbl_testing_zone.cust_code 
                                          WHERE     (dbo.tbl_order.order_status = 1) AND (dbo.tbl_test_request.status = 'New Request')";



                                    $rs2 = odbc_exec($conn_db, $sql);
                                    $rs = odbc_exec($conn_db, $sql);

                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                    if (odbc_num_rows($rs2) > 0) {
                                        ?>
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>

                                        <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-4">
                                            <thead>
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Customer</th>
                                                    <th>Article</th>
                                                    <th>Last</th>
                                                    <th>Cust. Item</th>
                                                    <th>Priority</th>
                                                    <th>CD Date</th>
                                                    <th>PD Date</th>
                                                    <th> ABCDE </th>
                                                    <th> Status </th>
                                                    <th> Approval </th>
                                                    <th> Payment By </th>
                                                    <th> Package </th>
                                                    <th>Ref. Articles</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                while (odbc_fetch_row($rs)) {

                                                    $sl = odbc_result($rs, "sl");
                                                    $order_id = odbc_result($rs, "order_id");
                                                    $cust_name = odbc_result($rs, "apex_code");
                                                    $cust_po_no = odbc_result($rs, "cust_po_no");
                                                    $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                    $last = odbc_result($rs, "last");
                                                    $cust_item_no = odbc_result($rs, "cust_item_no");
                                                    $shop_order_no = odbc_result($rs, "shop_order_no");
                                                    $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                    $cd_date = odbc_result($rs, "cd_date");
                                                    $pd_date = odbc_result($rs, "pd_date");
                                                    $test_package = odbc_result($rs, "test_package");
                                                    $package_code = odbc_result($rs, "package_code");
                                                    $payment_by = odbc_result($rs, "payment_by");
                                                    $approval = odbc_result($rs, "approval");
                                                    $priority = odbc_result($rs, "priority");
                                                    $ref_articles = odbc_result($rs, "ref_articles");
                                                    $cd_alt_pd_date = '';
                                                    //$pd_date='2015-10-12';
                                                    if ($pd_date == '') {
                                                        $cd_alt_pd_date = $cd_date;
                                                    } else {
                                                        $cd_alt_pd_date = $pd_date;
                                                    }
                                                    $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
                                                    $date = new DateTime($cd_alt_pd_date);
                                                    $date->add(new DateInterval('P45D'));
                                                    $abcde = $date->format('Y-m-d');

                                                    $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

                                                    $date_in_hend = '';
                                                    $date1 = new DateTime();
                                                    $date2 = new DateTime($abcde);
                                                    $diff = $date1->diff($date2);
                                                    if ($diff->y > 0) {
                                                        $date_in_hend.= $diff->y . " years, ";
                                                    }
                                                    if ($diff->m > 0) {
                                                        $date_in_hend.= $diff->m . " month, ";
                                                    }
                                                    if ($diff->d > 0) {
                                                        $date_in_hend.= $diff->d . " days ";
                                                    }
                                                    if ($date1 > $date2) {
                                                        $date_in_hend.= " over ";
                                                        $style = "label label-warning";
                                                    } else {
                                                        $date_in_hend.= " left ";
                                                        $style = "label label-success";
                                                    }

                                                    echo '<tr>
                                                            <td>' . $order_id . '</td>
                                                            <td>' . $cust_name . '</td>
                                                            <td>' . $apex_sales_part . '</td>
                                                            <td>' . $last . '</td>
                                                            <td>' . $cust_item_no . '</td>
                                                            <td>' . $priority . '</td>
                                                            <td>' . date("Y-m-d", strtotime($cd_date)) . '</td>
                                                            <td>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
                                                            <td>' . $abcde . '</td>
                                                            <td><span class = "' . $style . '">' . $date_in_hend . '</span></td>
                                                            <td><span >' . $approval . '</span></td>
                                                            <td><span >' . $payment_by . '</span></td>
                                                            <td><span >' . $package_code . '</span></td>
                                                                <td><span>' . $ref_articles . '</span></td>
                                                            <td><a href = "home_testing.php?m=' . md5("tr_material_entry") . '&id=' . $order_id . '&stage=New" class = "btn btn-primary">go <i class = "fa fa-arrow-right"></i></a></td>
                                                            </tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            </form> <!--Form close-->
        </div>
    </div>
    <?php
}

function tr_material_entry($order_id, $stage) {

    include('admin/connection.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year,
                              dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
                              dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                              dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
                              dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tbl_test_request.ref_articles, tbl_order.sample_order_no
        FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
                              dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
                              dbo.tbl_test_request LEFT OUTER JOIN
                              dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
        WHERE     (dbo.tbl_order.order_status = 1  AND tbl_test_request.order_id=$order_id)
            ";

    $rrs = odbc_exec($conn_db, $sql);

    $cd_date = odbc_result($rrs, "cd_date");
    $pd_date = odbc_result($rrs, "pd_date");

    //$pd_date='2015-10-12';
    if ($pd_date == '') {
        $cd_alt_pd_date = $cd_date;
    } else {
        $cd_alt_pd_date = $pd_date;
    }
    $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
    $date = new DateTime($cd_alt_pd_date);
    $date->add(new DateInterval('P45D'));
    $abcde = $date->format('Y-m-d');

    $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

    $sample_order_no = odbc_result($rrs, "sample_order_no");
    $bom_no = ReturnFieldValue("tbl_sample_info", "sample_order_no='$sample_order_no'", "BOM_No");
    $date_in_hend = '';
    $date1 = new DateTime();
    $date2 = new DateTime($abcde);
    $diff = $date1->diff($date2);
    if ($diff->y > 0) {
        $date_in_hend.= $diff->y . " years, ";
    }
    if ($diff->m > 0) {
        $date_in_hend.= $diff->m . " month, ";
    }
    if ($diff->d > 0) {
        $date_in_hend.= $diff->d . " days ";
    }
    if ($date1 > $date2) {
        $date_in_hend.= " over ";
        $style = "label label-warning";
    } else {
        $date_in_hend.= " left ";
        $style = "label label-success";
    }
    ?>
    <form method="POST" action="home_testing.php" name="tr_material_entry_submit">
        <input type="hidden" name="sql" value="tr_material_entry_submit"/>
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
        <input type="hidden" name="tr_id" value="<?php echo odbc_result($rrs, 'tr_id'); ?>">
        <input type="hidden" name="stage" value="<?php echo $stage; ?>" />
        <div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li><a><button type="submit"><i class="fa fa-save"></i></button></a></li>
            </ul>
        </div>

        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <div style="padding:1px;">
                        <h4>MATERIAL ENTRY FORM [<?php echo $stage; ?>]</h4>
                    </div>
                </div>
                
                <div class="row-fluid">
                    <div class="col-md-12">
                        <div class="widget">
                            <div class="padded">


                                <span id="load"></span>
                                <div role="tabpanel">
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class='active'><a href = "#orderinfo" data-toggle = "tab" >ORDER INFORMATION</a></li>
                                        <?php
                                        $sql = "SELECT a.SECTION ,b.code from
                                dbo.tbl_part_material a
                                left join
                                tbl_element_section b
                                on a.SECTION=b.element_section
                                group by a.SECTION,b.code
                                order by b.code";

                                        $rs = odbc_exec($conn_db, $sql);
                                        $i = 0;
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $section_array = array();
                                        while (odbc_fetch_row($rs)) {
                                            $i++;
                                            $cls = '';
                                            if ($i == 1) {
                                                $cls = "";
                                            }
                                            $section = trim(odbc_result($rs, "SECTION"));

                                            echo '<li ><a href = "#' . mb_strtoupper($section) . '" data-toggle = "tab" >' . mb_strtoupper($section) . '</a></li>';
                                            $section_array[] = mb_strtoupper($section);
                                        }
                                        ?>

                                    </ul>

                                    <div class="tab-content">


                                        <!-- for dynamic tab sheet-->
                                        <?php
                                        $j = 0;
                                        foreach ($section_array as $key => $sec) {
                                            $j++;
                                            $act = '';
                                            if ($j == 1) {
                                                $act = "in active";
                                            }
                                            echo '
                                        <div role = "tabpanel" class = "tab-pane fade " id = "' . $sec . '">
                                        <div class = "row-fluid">
                                        ';

                                            //    $sql = "SELECT * FROM tbl_part_material WHERE section='$sec' order by element_type desc, code asc";

                                            $sql = "SELECT p.*,b.MATERIAL, b.MATERIALDESC,b.quantity, b.UOM, b.position, b.finish_type, b.stampa_code, b.OP_NO
                                            FROM tbl_part_material p
                                            LEFT OUTER JOIN tbl_BOM b ON p.section=b.ELEMENT_SECTION and p.element=b.ELEMENT 
                                            and b.BOM_NO='$bom_no'
                                            WHERE section='$sec' order by element_type desc, code asc";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }
                                            $section_array = array();
                                            $total = odbc_num_rows($rs);
                                            ?>
                                            
                                            <div class = "row-fluid section">
                                                <table class="tableborder" width="100%">
                                                            <tr>
                                                                <th width="11%">ELEMENT</th>
                                                                <th width="10%">PART CODE</th>
                                                                <th width="30%">DESCRIPTION</th>
                                                                <th width="6%">FINISH</th>
                                                                <th width="6%">POSITION</th>
                                                                <th width="11%">STAMPA</th>
                                                                <th width="5%">QTY</th>
                                                                <th width="5%">UOM</th>
                                                                <th width="5%">OP NO</th>
                                                                <th width="8%">SUPPLIER</th>
                                                            </tr> 
                                                    
                                                    
                                                    
                                                <?php
                                               // odbc_result_all($rs);
                                                while (odbc_fetch_row($rs)) {
                                                    $sl = odbc_result($rs, "sl");
                                                    $code = odbc_result($rs, "code");
                                                    $element = odbc_result($rs, "element");
                                                    $element_type = odbc_result($rs, "element_type");
                                                    $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                    $MATERIAL = odbc_result($rs, "MATERIAL");
                                                    $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
                                                    $QUANTITY = round(odbc_result($rs, "QUANTITY"),4);
                                                    $UOM = odbc_result($rs, "UOM");
                                                    $position=odbc_result($rs,"position");
                                                    $finish_type=odbc_result($rs,"finish_type");
                                                    $stampa_code=odbc_result($rs,"stampa_code");
                                                    $OP_NO=odbc_result($rs,"OP_NO");

                                                    if ($element_type != 'COMMON') {
                                                        $bgcolor = "#3E3e3e";
                                                    } else {
                                                        $bgcolor = "#645383";
                                                    }

                                                   
                                                    ?> 
                                                    <tr id = "<?php echo $sl; ?>" >
                                                        <td style = "text-align:left; color:#fff; background-color:<?php echo $bgcolor; ?>;">
                                                            <input type = "hidden" name = "element_sl[]" value = "<?php echo $sl; ?>" />
                                                            <input type = "hidden" name = "code<?php echo $sl; ?>" value = "<?php echo $code; ?>" />
                                                            <input type = "hidden" name = "section<?php echo $sl; ?>" value = "<?php echo $sec; ?>" />
                                                            <input type = "hidden" name = "element<?php echo $sl; ?>" value = "<?php echo $element; ?>" />
                                                            <input type = "hidden" class = "hidden_code" id = "startingcode_<?php echo $sl; ?>" value = "<?php echo $STARTING_CODE; ?>"> <?php echo trim($element); ?>
                                                        </td>
                                                        <td>
                                                            <input type = "text" class = "material form-control clr editable" id = "material_<?php echo $sl; ?>" name = "material<?php echo $sl; ?>" value="<?php echo $MATERIAL; ?>" />
                                                        </td>
                                                        <td>
                                                            <input type = "text" class = "form-control MATERIALDESC clr editable" id = "MATERIALDESC_<?php echo $sl; ?>" name = "MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>" />
                                                        </td>
                                                         <td>
                                                            <input type = "text" class = "form-control  clr editable" id = "finish_type_<?php echo $sl; ?>" name = "finish_type<?php echo $sl; ?>"  value="<?php echo $finish_type; ?>" />
                                                        </td>
                                                        <td >
                                                            <input type = "text" class = "form-control  clr editable" id = "stampa_code<?php echo $sl; ?>" name = "stampa_code<?php echo $sl; ?>"  value="<?php echo $stampa_code; ?>" />
                                                        </td>
                                                        
                                                        <td >
                                                            <input type = "text" class = "form-control  clr editable" id = "position_<?php echo $sl; ?>" name = "position<?php echo $sl; ?>"  value="<?php echo $position; ?>" />
                                                        </td>
                                                        
                                                        <td >
                                                            <input type = "text" class = "form-control clr editable" id = "QUANTITY_<?php echo $sl; ?>" name = "QUANTITY<?php echo $sl; ?>"  value="<?php echo $QUANTITY; ?>" />
                                                        </td>
                                                        
                                                        <td >
                                                            <input type = "text" class = "form-control clr editable" id = "UOM_<?php echo $sl; ?>" name = "UOM<?php echo $sl; ?>"  value="<?php echo $UOM; ?>" />
                                                        </td>
                                                        

                                                        <td >
                                                           <input type = "text" class = "form-control clr editable" name = "OP_NO<?php echo $sl; ?>" id = "OP_NO<?php echo $sl; ?>" value="<?php echo $OP_NO; ?>"/>
                                                        </td>

                                                        <td >
                                                             <input type = "text" class = "form-control supplier clr editable" name = "supplier<?php echo $sl; ?>" id = "supplier<?php echo $sl; ?>" /> 
                                                        </td>
                                                    </tr>
                                                    
                                                    <?php
                                                }
                                                ?>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>

                                 <div role = "tabpanel" class = "tab-pane fade in active" id = "orderinfo">

                                <div class="row-fluid">
                                   <div class="col-sm-12">
                                      <div class="widget">
                                         <div class="widget-title">
                                            WITH ORDER INFORMATION
                                         </div>
                                         <div class="padded">
                                            <table class="table table-condensed">
                                               <tr>
                                                  <th>REQUEST ID</th>
                                                  <td> <?php echo odbc_result($rrs, "ord_season") . odbc_result($rrs, "ord_season_year") . "/" . odbc_result($rrs, "order_id"); ?> </td>
                                                  <th>Order ID</th>
                                                  <td><input type="hidden" name="order_id" value="<?php echo odbc_result($rrs, "order_id"); ?>"> <?php echo odbc_result($rrs, "order_id"); ?> </td>
                                                  <th>SHOP ORDER NO.</th>
                                                  <td> <?php echo odbc_result($rrs, "shop_order_no"); ?> </td>
                                                  <th>CUSTOMER</th>
                                                  <td> <?php echo odbc_result($rrs, "apex_code"); ?> </td>
                                               </tr>
                                               <tr>
                                                  <th>CD Date</th>
                                                  <td> <?php echo date("Y-m-d", strtotime(odbc_result($rrs, "cd_date"))); ?> </td>
                                                  <th>PD Date</th>
                                                  <td> <?php if (odbc_result($rrs, "pd_date") <> "") echo date("Y-m-d", strtotime(odbc_result($rrs, "pd_date"))); ?> </td>
                                                  <th>ABCDE</th>
                                                  <td> <?php echo $abcde; ?> </td>
                                                  <th>Status</th>
                                                  <td> <?php echo $date_in_hend; ?> </td>
                                               </tr>
                                               <tr>
                                                  <th>ARTICLE</td>
                                                  <td> <?php echo odbc_result($rrs, "apex_sales_part"); ?> </td>
                                                  <th>LAST</td>
                                                  <td> <?php echo odbc_result($rrs, "last"); ?> </td>
                                                  <th>SOCKS</td>
                                                  <td> <?php echo odbc_result($rrs, "socks"); ?> </td>
                                                  <th>OUTSOLE</td>
                                                  <td> <?php echo odbc_result($rrs, "outsole_article"); ?> </td>
                                               </tr>
                                               <tr>
                                                  <th></th>
                                                  <th>REF. ARTICLES</td>
                                                  <td> <?php echo odbc_result($rrs, "ref_articles"); ?> </td>
                                                  <th>LINING</th>
                                                  <td> <?php echo odbc_result($rrs, "lining"); ?> </td>
                                                  <th>LINING 2</th>
                                                  <td> <?php echo odbc_result($rrs, "lining2"); ?> </td>
                                                  <td></td>
                                               </tr>
                                               <tr>
                                                  <th colspan=8 text-align="center">UPPER MATERIAL</th>
                                               </tr>
                                               <tr>
                                                  <td><span class="badge pull-right">1</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_1"); ?> </td>
                                                  <td><span class="badge pull-right">2</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_2"); ?> </td>
                                                  <td><span class="badge pull-right">3</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_3"); ?> </td>
                                                  <td><span class="badge pull-right">4</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_4"); ?> </td>
                                               </tr>
                                            </table>
                                         </div>
                                      </div>
                                      Remarks:  
                                      <textarea class="form-control" name="materialRemarks"> </textarea>
                                   </div>
                                </div>

                            </div>
                           
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </form>


    <script type="text/javascript">
        $(function () {
            $.ajax({
                url: 'techsheet/ajax_bom_for_sample.php',
                type: 'get',
                data: {BOM_ID: '56'},
                beforeSend: function () {
                    $('#details').html('<i class="fa fa-spinner"></i>Reloading....');
                },
                success: function (result) {
                    $('#details').html(result);
                }
            });



            $('body').on('keypress', '.material', function (event) {

                var x = event.which;

                if (x == 32) {

                    var n1 = $('#apex_sales_part').attr('name');
                    var v1 = $('#apex_sales_part').val();
                    var v2 = $(this).val().trim();

                    var returnfield = "PART_NO,DESCRIPTION";

                    var field_id = $(this).attr('id');
                    // var dataSource='<?php echo base64_encode("inventory_part");?>';

                    var dataSource = '<?php echo base64_encode("view_material_list"); ?>';
                    //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                    var condition = "  UPPER(PART_NO)  like UPPER('" + v2 + "%')";

                    search_helper_ifs(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();

                    return false;
                }



                //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

            });

            $('body').on('blur', '.material', function (event) {
                var des_id = $(this).attr('id').split("_", 2);
                var materialdesc_id = "MATERIALDESC_" + des_id[1];
                var uom_id = "UOM_" + des_id[1];
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("view_material_list"); ?>';

                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materialdesc_id);
                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "UNIT_MEAS", uom_id);
            });



            $('body').on('click', '.btn-material', function (event) {

                var x = event.which;

                var n1 = $('#apex_sales_part').attr('name');
                var v1 = $('#apex_sales_part').val();
                var v2 = $(this).val();

                var returnfield = "PART_NO,DESCRIPTION";


                var des_id = $(this).attr('id').split("_", 2);
                var field_id = "material_" + des_id[1];

                // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                var dataSource = '<?php echo base64_encode("view_material_list"); ?>';
                //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                var condition = "";

                search_helper_ifs(dataSource, condition, returnfield, field_id);
                $('#search_val').show();
                $('#' + field_id).focus();

                return false;

            });



            $('body').on('keypress', '.MATERIALDESC', function (event) {

                var x = event.which;

                if (x == 32) {

                    var n1 = $('#apex_sales_part').attr('name');
                    var v1 = $('#apex_sales_part').val();
                    var v2 = $(this).val().trim();

                    console.log(v2);


                    var returnfield = "DESCRIPTION,PART_NO";

                    var field_id = $(this).attr('id');
                    // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                    var dataSource = '<?php echo base64_encode("view_material_list"); ?>';
                    //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                    var condition = "  UPPER(DESCRIPTION)  like UPPER('%" + v2 + "%')";

                    search_helper_ifs(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();

                    return false;
                }



                //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

            });

            $('body').on('blur', '.MATERIALDESC', function (event) {
                var mat_id = $(this).attr('id').split("_", 2);
                var materiald_id = "material_" + mat_id[1];
                var uom_id = "UOM_" + mat_id[1];
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("view_material_list"); ?>';

                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
            });


            $('body').on('keypress', '.supplier', function (event) {

                var x = event.which;
                var row_id = $(this).closest(".row").attr("id");
                var PART = $("#material_" + row_id).val();
                console.log(PART);
                if (x == 32) {


                    var returnfield = "ip.VENDOR_NO";

                    var field_id = $(this).attr('id');
                    var dataSource = ' <?php echo base64_encode("ifsapp.PURCHASE_PART_SUPPLIER ip"); ?>';
                    var condition = "  UPPER(ip.PART_NO) ='" + PART + "'";
                    console.log(returnfield + dataSource + condition)
                    search_helper_ifs2(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();

                    return false;
                }
            });




            function ajax_ReturnField_Value(source, condition, returnfield, fid) {

                $(function () {
                    $.ajax({
                        url: 'ajax_search.php',
                        type: "POST",
                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                        beforeSend: function () {
                            var rtnval = "Searching....";
                            $('#' + fid).val("");
                            $('#' + fid).val(rtnval);
                        },
                        success: function (result) {
                            $('#' + fid).val("");
                            $('#' + fid).val(result);
                        }

                    });
                });

            }
            function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {

                $(function () {
                    $.ajax({
                        url: 'ajax_search_ifs.php',
                        type: "POST",
                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                        beforeSend: function () {

                            var rtnval = "Searching....";
                            $('#' + fid).val("");
                            $('#' + fid).val(rtnval);
                        },
                        success: function (result) {
                            $('#' + fid).val("");
                            $('#' + fid).val(result);

                        }

                    });
                });
            }

            function isNumberKey(evt)
            {
                var charCode = (evt.which) ? evt.which : event.keyCode;
                if (charCode != 46 && charCode > 31
                        && (charCode < 48 || charCode > 57))
                    return false;
                else
                    return true;
            }


        })


    </script>

    <?php
}

function tr_material_entry_submit() { //mojjammal

    include("admin/connection.php");
    $user_id = $_SESSION['SESS_MEMBER_ID'];


    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

odbc_autocommit($conn_db,false);

    $element_sl = $_POST['element_sl'];

    $order_id = $_POST['order_id'];
    $tr_id = $_POST['tr_id'];
    $entry_date = date("Y-m-d");
    $update_time = date("Y-m-d h:i:s A");

    $materialRemarks = $_POST["materialRemarks"];

    $sql = "INSERT INTO tbl_test_request_history select * from tbl_test_request  WHERE order_id='$order_id'";
    odbc_exec($conn_db, $sql); // create a history for table tbl_test_request //

    /* Status Update "New Release" to "Material Engry" */
    $sqlstr = "UPDATE tbl_test_request SET status='Material Entry', [update_by]='$user_id' , update_time='$update_time' WHERE order_id='$order_id' ";
    odbc_exec($conn_db, $sqlstr);


    $c = ReturnFieldValue("tbl_testing_sample", "order_id =$order_id", "count(order_id)");
    $stage = $_POST['stage'];
    if ($stage == 'Retest') {
        $sample_req_code = "RT" . $c . "SR" . $order_id;
        $sql1 = "UPDATE tbl_test_result_status "
                . "SET status=0 "
                . "where status is null "
                . "AND  sample_req_code in("
                . " select sample_req_code "
                . " from tbl_testing_sample "
                . " where order_id =$order_id ) ";
        odbc_exec($conn_db, $sql1);
    } else {
        $sample_req_code = "SR" . $order_id; // this sample_req_code will be changed when test result will fail.  
    }

    $str = "INSERT INTO [tbl_testing_sample]
                   ([tr_id],[order_id] ,[sample_req_code],[user_id],[materialRemarks],[entry_date],[status])
                VALUES
                ('$tr_id','$order_id','$sample_req_code','$user_id','$materialRemarks','$entry_date','Material Entry')";

    odbc_exec($conn_db, $str);


    $entry_date = date('Y-m-d');
    $value = '';
    foreach ($element_sl as $key => $sl) {

        $element = $_POST['element' . $sl];
        $section = $_POST['section' . $sl];
        $code = $_POST['code' . $sl];
        $material = $_POST['material' . $sl];
        $MATERIALDESC = $_POST['MATERIALDESC' . $sl];
        $supplier = $_POST['supplier' . $sl];
        $finish_type     = $_POST['finish_type'.$sl];
        $stampa_code = $_POST['stampa_code'.$sl];
        $position = $_POST['position'.$sl];
        $QUANTITY = $_POST['QUANTITY'.$sl];
        $UOM = $_POST['UOM'.$sl];
        $OP_NO = $_POST['OP_NO'.$sl];
        
        if (strlen($material) > 0) {

            $value.=" ('$tr_id','$order_id','$sample_req_code',$sl,'$section','$code','$element','$material','$MATERIALDESC'
             , '$finish_type', '$stampa_code', '$position', $QUANTITY, '$UOM', '$OP_NO'
             , '$supplier','$entry_date','$user_id') ,";
        }
    }
    $value = rtrim($value, ",");

    $sql = "INSERT INTO [tbl_test_request_material]
                       ([TR_ID]
                       ,[ORDER_ID]
                       ,[sample_req_code]
                       ,[ELEMENT_ID]
                       ,[ELEMENT_SECTION]
                       ,[ELEMENT_CODE]
                       ,[ELEMENT]
                       ,[MATERIAL]
                       ,[MATERIALDESC]
                       ,[finish_type]
                       ,[stampa_code]
                       ,[position]
                       ,[QUANTITY]
                       ,[UOM]
                       ,[OP_NO]
                       ,[SUPPLIER]
                       ,[CREATEDATE]
                       ,[user_id]
                       )
             VALUES
                    $value";


    odbc_exec($conn_db, $sql);

    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">alert("Operation Successfully Complete");   </script>';
    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);
}

function tr_material_entry_edit_list() {


    include('admin/connection.php'); // include database connectivity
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
                    <h4>EDIT TEST REQUEST</h4>
                </div>
            </div>
            <div class="row-fluid">
                <div class="col-sm-12">
                    <div class="" id="result_for_release">
                    </div>
                    <form method="POST" action="home_testing.php">
                        <input type="hidden" name="user_from_id" value="<?PHP ECHO uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                        <input type="hidden" name="sql" value="test_request_submit">

                        <div class="widget">

                            <div class="padded">
                                <div class="table-responsive">
                                    <?PHP
                                    include('admin/connection.php');

                                    /* Get release order data from OM */

                                    //$sql="SELECT tbl_order.*, tz.zone, tz.test_package FROM tbl_order tbl_order LEFT OUTER JOIN tbl_testing_zone tz  ON tz.cust_code=tbl_order.cust_code WHERE order_id is not null $condition ";


                                    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
										                      dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
										                      dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
										                      dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
										                      dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code
										FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
										                      dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
										                      dbo.tbl_test_request LEFT OUTER JOIN
										                      dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
										                      RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
										WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='Material Entry')";


                                    $sql = "SELECT    dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_testing_sample.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
									dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date, dbo.tbl_order.pd_date, dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, 
									dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, 
									dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, 
									dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, dbo.tbl_testing_zone.test_package, VIEW_SAMPLE_ALL.approval, dbo.tbl_test_request.payment_by, dbo.tbl_test_request.package_code, dbo.tbl_test_request.test_lab, dbo.tbl_testing_sample.sample_req_code, tbl_test_request.ref_articles
						FROM  dbo.tbl_test_request
						LEFT OUTER JOIN dbo.tbl_order ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
						LEFT OUTER JOIN dbo.VIEW_SAMPLE_ALL  ON dbo.VIEW_SAMPLE_ALL.sample_order_no = dbo.tbl_order.sample_order_no
						LEFT OUTER JOIN dbo.tbl_testing_zone ON dbo.tbl_order.cust_code = dbo.tbl_testing_zone.cust_code 
						           JOIN dbo.tbl_testing_sample  ON tbl_testing_sample.order_id=dbo.tbl_test_request.order_id
						WHERE     (dbo.tbl_order.order_status = 1) AND (dbo.tbl_testing_sample.status = 'Material Entry')
                                                and tbl_testing_sample.sample_req_code not in(select sample_req_code from tbl_test_result_status)";



                                    $rs2 = odbc_exec($conn_db, $sql);
                                    $rs = odbc_exec($conn_db, $sql);

                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                    if (odbc_num_rows($rs2) > 0) {
                                        ?>
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>\
                                        <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-4">
                                            <thead>
                                                <tr><th>Req Code </th>
                                                    <th>Order ID</th>
                                                    <th>Customer</th>
                                                    <th>PO No</th>
                                                    <th>Ref Article</th>
                                                    <th>Article</th>
                                                    <th>Last</th>
                                                    <th>UPPER 1</th>
                                                    <th>Cust. Item</th>
                                                    <th>CD Date</th>
                                                    <th>PD Date</th>
                                                    <th> ABCDE </th>
                                                    <th> Status </th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                while (odbc_fetch_row($rs)) {

                                                    $sample_req_code = odbc_result($rs, "sample_req_code");
                                                    $sl = odbc_result($rs, "sl");
                                                    $order_id = odbc_result($rs, "order_id");
                                                    $cust_name = odbc_result($rs, "apex_code");
                                                    $cust_po_no = odbc_result($rs, "cust_po_no");
                                                    $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                    $last = odbc_result($rs, "last");
                                                    $cust_item_no = odbc_result($rs, "cust_item_no");
                                                    $shop_order_no = odbc_result($rs, "shop_order_no");
                                                    $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                    $cd_date = odbc_result($rs, "cd_date");
                                                    $pd_date = odbc_result($rs, "pd_date");
                                                    $test_package = odbc_result($rs, "test_package");

                                                    $ref_articles = odbc_result($rs, "ref_articles");
                                                    $cd_alt_pd_date = '';
                                                    //$pd_date='2015-10-12';
                                                    if ($pd_date == '') {
                                                        $cd_alt_pd_date = $cd_date;
                                                    } else {
                                                        $cd_alt_pd_date = $pd_date;
                                                    }
                                                    $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
                                                    $date = new DateTime($cd_alt_pd_date);
                                                    $date->add(new DateInterval('P45D'));
                                                    $abcde = $date->format('Y-m-d');

                                                    $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

                                                    $date_in_hend = '';
                                                    $date1 = new DateTime();
                                                    $date2 = new DateTime($abcde);
                                                    $diff = $date1->diff($date2);
                                                    if ($diff->y > 0) {
                                                        $date_in_hend.= $diff->y . " years, ";
                                                    }
                                                    if ($diff->m > 0) {
                                                        $date_in_hend.= $diff->m . " month, ";
                                                    }
                                                    if ($diff->d > 0) {
                                                        $date_in_hend.= $diff->d . " days ";
                                                    }
                                                    if ($date1 > $date2) {
                                                        $date_in_hend.= " over ";
                                                        $style = "label label-warning";
                                                    } else {
                                                        $date_in_hend.= " left ";
                                                        $style = "label label-success";
                                                    }


                                                    echo '<tr>
											<td>' . $sample_req_code . '</th>
											<td>' . $order_id . '</td>
											<td>' . $cust_name . '</td>
											<td>' . $cust_po_no . '</td>
											<td>' . $ref_articles . '</td>
											<td>' . $apex_sales_part . '</td>
											<td>' . $last . '</td>
											<td>' . $upper_leather_1 . '</td>
											<td>' . $cust_item_no . '</td>
											<td>' . date("Y-m-d", strtotime($cd_date)) . '</td>
											<td>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
											<td>' . $abcde . '</td>
											<td><span class="' . $style . '">' . $date_in_hend . '</span></td>
											<td id="' . $order_id . '">
												<a href="home_testing.php?m=' . md5("tr_material_edit") . '&id=' . $sample_req_code . '" class="btn btn-primary"><i class="fa fa-edit"></i></a>
												<a id="' . $sample_req_code . '" class="btn release_to_pd btn-primary"><i class="fa fa-arrow-right"></i></a>
                                                 <a href="home_ib.php?Test_TS_print=Test_TS_print&sample_req_code='.$sample_req_code.'" class="btn btn-link" target="__blank" ><i class="fa fa-print" aria-hidden="true"></i></a>
                                                 <!--
												<a href="home_ib.php?test_CTS_print=t_CTS_print&order=' . $order_id . '" class="btn btn-link" target="__blank" ><i class="fa fa-print"></i>TS</a>
                                                -->
											</td></tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <?php
                                    }
                                    ?></div>
                            </div>
                        </div>
                </div>
            </div>
            </form> <!--Form close-->
        </div>
    </div>


    <div id="dialog" style="display:none">

        <form name="" id="tr_to_pd" method="post" action="home_testing.php">
            <input type="hidden" name="sql" value="tr_released_to_pd_submit">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
            <input type="hidden" name="ORDER_ID" value="" id="rtpd_id">
            <input type="hidden" name="sample_req_code" value="" id="rtpd_code">

            Sample Wanted Date :<input type="text" name="tswd_date" id="tswd_date" class="form-control datepicker ">
            Sample Quantity :<input type="text" name="sample_qty" id="sample_qty" class="form-control ">
            Remarks:<textarea name="remarks" class="form-control" cols="5" rows="5"></textarea>
        </form>

    </div>


    <script type="text/javascript">
        $(function () {


            $("body").on("click", ".release_to_pd", function () {

                var sample_req_code = $(this).attr("id");
                var order_id = $(this).closest("td").attr("id");

                $("#rtpd_code").val(sample_req_code);
                $("#rtpd_id").val(order_id);

                $("#dialog").dialog({
                    modal: true,
                    title: "Release to PD.  Req Code : " + sample_req_code,
                    open: function (event) {

                    }, buttons: {
                        "Submit": function (e) {
                            var r = confirm("Do you want Release this id?");
                            if (r == true) {

                                e.preventDefault();

                            } else {
                                return;
                            }
                            $("#tr_to_pd").submit();

                        }, Cancel: function () {
                            $(this).dialog("close");
                        }
                    }
                });
            });

        });
    </script>
    <?php
}
?>

<?php

function tr_released_to_pd_submit() {


    include("admin/connection.php");
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];
    $sample_req_code = $_POST['sample_req_code'];
    $order_id = $_POST['ORDER_ID'];
    $tswd_date = $_POST['tswd_date'];
    $remarks = $_POST['remarks'];
    $sample_qty = $_POST['sample_qty'];
    $entry_date = date("Y-m-d");
    $update_time = date("Y-m-d h:i:s A");

    if ($sample_qty == '') {
        $sample_qty = 0;
    }

    $sql = "INSERT INTO tbl_test_request_history select * from tbl_test_request  WHERE order_id='$order_id'";
    odbc_exec($conn_db, $sql); // create a history for table tbl_test_request //

    /* Status Update "New Release" to "Material Engry" */
    $sqlstr = "UPDATE tbl_test_request SET status='Released to PD',tswd_date='$tswd_date', tswd_remarks='$remarks', sample_qty=$sample_qty, [update_by]='$user_id', update_time='$update_time'  WHERE order_id='$order_id' ";
    odbc_exec($conn_db, $sqlstr);

    $str = "UPDATE [tbl_testing_sample]
                SET [sample_qty] = $sample_qty
                   ,[sample_req_date] = '$entry_date'
                   ,[sample_delivey_date] = '$tswd_date'
                   ,[status] = 'Released to PD'
              WHERE sample_req_code='$sample_req_code'";
    odbc_exec($conn_db, $str);

    if (!odbc_error()) {
        testing_release_to_pd_email($sample_req_code);
        odbc_commit($conn_db);
        echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
    } else {
        odbc_rollback($conn_db);
    }

    odbc_close($conn_db);
}

function testing_release_to_pd_email($sample_req_code) {//

    require('admin/connection.php');
    $userid = $_SESSION['SESS_MEMBER_ID'];
    $username = $_SESSION['SESS_NAME'];
    $user_email = $_SESSION['SESS_EMAIL'];

    $email_body = '';
    $r_email = '';
    $r_name = '';
    $r_email = '';
    $rrs = odbc_exec($conn_db, "SELECT user_email FROM tbl_user WHERE user_area='PD' ");
    while (odbc_fetch_row($rrs)) {
        $r_email.=odbc_result($rrs, 1) . ", ";
    }
    $r_email = rtrim($r_email, ", ");

    $email_body.='Dear PD Department,<br />'
            . $username . ' has sent a  test sample request for your necessary action. Please see below for details.
			<br/>
			<br/>
			';
    $email_body.='<table style="border:1px; border-color:gray; border-radius:4px;" class="table table-bordered table-condensed">
			<tr>
                        <th>Sample Request Code</th>
				<th>Customer</th>
				<th>Shop Order No</th>
				<th>Article </th>
				<th>Test Sample Wanted Delivery Date </th>
						
			</tr>
		';
    $SQL = "SELECT dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                            dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part,  dbo.tbl_order.sample_order_no,
                                            dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                                            dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
                                            dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date	
                      FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
                                            dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
                                            dbo.tbl_test_request LEFT OUTER JOIN
                                            dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                                            RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
                      WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='Released to PD' AND tts.sample_req_code in('$sample_req_code'))";



    $rs = odbc_exec($conn_db, $SQL);

    WHILE (odbc_fetch_row($rs)) {

        $email_body.= '<tr>
                        <td>' . odbc_result($rs, "cust_name") . '</td>
				<td>' . odbc_result($rs, "cust_name") . '</td>
				<td>' . odbc_result($rs, "shop_order_no") . '</td>
				<td>' . odbc_result($rs, "apex_sales_part") . '</td>
				<td>' . odbc_result($rs, "tswd_date") . '</td>
				
			 </tr>';
    }
    $email_body.='</table>';

    $email_body.=' <br>
                                To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
                                <br/><br/>
                                Thanks.<br>
                                Order Management System
                                <br/><br/>
                                <i>*** This is system generated notification. Please do not reply. ***</i>';

    Echo $email_body;


    $to = $r_email;
    $cc = $user_email;
    $subject = "Testing Sample Request Notification.";
    $email_message = $email_body;

    e_mail($to, $cc, $subject, $email_message);




    $e_code = $_POST['user_from_id'];
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]  ([e_from],[e_sub],[e_body],[e_code],[entry_date]) VALUES('$cc','$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $eml = $to . "','" . $cc;
    $sql = "SELECT [sl],[user_id],[user_name],[user_pass][user_email],[user_level],[user_area] FROM [tbl_user] WHERE user_email in('$eml')";

    $rs = odbc_exec($conn_db, $sql);

    $value = "('$e_code','$to','$user_id',1,'$d_time'),";

    while (odbc_fetch_row($rs)) {
        $e_user_id = odbc_result($rs, 'user_id');
        $e_user_email = odbc_result($rs, 'user_email');

        $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
    }
    $value = rtrim($value, ",");

    $Query = "INSERT INTO [tbl_email_status]([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
VALUES $value
";

    odbc_exec($conn_db, $Query);
}

function tr_material_edit($sample_req_code) {

    include('admin/connection.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year, dbo.tbl_test_request.ref_articles,
                              dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
                              dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                              dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
                              dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.materialRemarks
        FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
                              dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
                              dbo.tbl_test_request LEFT OUTER JOIN
                              dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                               RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
        WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='Material Entry' AND tts.sample_req_code='$sample_req_code')";

    $rrs = odbc_exec($conn_db, $sql);

    $cd_date = odbc_result($rrs, "cd_date");
    $pd_date = odbc_result($rrs, "pd_date");


    $materialRemarks = odbc_result($rrs, "materialRemarks");

    //$pd_date='2015-10-12';
    if ($pd_date == '') {
        $cd_alt_pd_date = $cd_date;
    } else {
        $cd_alt_pd_date = $pd_date;
    }
    $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
    $date = new DateTime($cd_alt_pd_date);
    $date->add(new DateInterval('P45D'));
    $abcde = $date->format('Y-m-d');

    $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

    $date_in_hend = '';
    $date1 = new DateTime();
    $date2 = new DateTime($abcde);
    $diff = $date1->diff($date2);
    if ($diff->y > 0) {
        $date_in_hend.= $diff->y . " years, ";
    }
    if ($diff->m > 0) {
        $date_in_hend.= $diff->m . " month, ";
    }
    if ($diff->d > 0) {
        $date_in_hend.= $diff->d . " days ";
    }
    if ($date1 > $date2) {
        $date_in_hend.= " over ";
        $style = "label label-warning";
    } else {
        $date_in_hend.= " left ";
        $style = "label label-success";
    }
    ?>
    <form method="POST" action="home_testing.php" name="tr_material_eidt_submit">
        <input type="hidden" name="sql" value="tr_material_eidt_submit"/>
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
        <input type="hidden" name="tr_id" value="<?php echo odbc_result($rrs, 'tr_id'); ?>">
        <input type="hidden" name="sample_req_code"  value="<?php echo odbc_result($rrs, 'sample_req_code'); ?>">
        <div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li><a><button type="submit"><i class="fa fa-save"></i></button></a></li>
            </ul>
        </div>

        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <div style="padding:1px;">
                        <h4>TEST REQUEST</h4>
                    </div>
                </div>
                <div class="row-fluid">
                   
                    <div class="col-md-12" id="part_dtls">
                        <div class="widget">
                            <div class="widget-title">
                            </div>
                            <div class="padded">


                                <span id="load"></span>
                                <div role="tabpanel">
                                    <ul class="nav nav-tabs" role="tablist">
                                         <li class='active'><a href = "#orderinfo" data-toggle = "tab" >ORDER INFORMATION</a></li>

                                        <?php
                                $sql = "SELECT a.SECTION ,b.code from
                                dbo.tbl_part_material a
                                left join
                                tbl_element_section b
                                on a.SECTION=b.element_section
                                group by a.SECTION,b.code
                                order by b.code";

                                        $rs = odbc_exec($conn_db, $sql);
                                        $i = 0;
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $section_array = array();
                                        while (odbc_fetch_row($rs)) {
                                            $i++;
                                            $cls = '';
                                            if ($i == 1) {
                                                $cls = "class='active'";
                                            }
                                            $section = trim(odbc_result($rs, "SECTION"));

                                            echo '<li><a href="#' . mb_strtoupper($section) . '" data-toggle="tab" >' . mb_strtoupper($section) . '</a></li>';
                                            $section_array[] = mb_strtoupper($section);
                                        }
                                        ?>

                                    </ul>


                                    <div class="tab-content">

                                        <!-- for dynamic tab sheet-->
                                        <?php
                                        $j = 0;
                                        foreach ($section_array as $key => $sec) {
                                            $j++;
                                            $act = '';
                                            if ($j == 1) {
                                                $act = "in active";
                                            }
                                            echo '
                            <div role="tabpanel" class="tab-pane fade " id="' . $sec . '">
                                    <div class="row-fluid">
                                    ';

                                            $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.STARTING_CODE, AA.SUPPLIER, AA.finish_type, AA.position , AA.stampa_code , AA.OP_NO 
                                       FROM 
                                            (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE , a.SUPPLIER, a.finish_type, a.position , a.stampa_code , a.OP_NO 
                                                FROM tbl_part_material  b   
                                                LEFT OUTER JOIN tbl_test_request_material a 
                                                ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.sample_req_code='$sample_req_code'
                                            ) AA 
                                      WHERE AA.section ='$sec' ORDER BY AA.ELEMENT_TYPE desc, AA.CODE";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }
                                            $section_array = array();
                                            $total = odbc_num_rows($rs);
                                            ?>
                                            <div class = "row-fluid section">
                                                <table class="tableborder" width="100%">
                                                            <tr>
                                                                <th width="11%">ELEMENT</th>
                                                                <th width="10%">PART CODE</th>
                                                                <th width="30%">DESCRIPTION</th>
                                                                <th width="6%">FINISH</th>
                                                                <th width="6%">POSITION</th>
                                                                <th width="11%">STAMPA</th>
                                                                <th width="5%">QTY</th>
                                                                <th width="5%">UOM</th>
                                                                <th width="5%">OP NO</th>
                                                                <th width="8%">SUPPLIER</th>
                                                            </tr> 
                                                    
                                                    
                                                    
                                                <?php
                                               // odbc_result_all($rs);
                                                while (odbc_fetch_row($rs)) {
                                                    $sl = odbc_result($rs, "sl");
                                                    $code = odbc_result($rs, "code");
                                                    $element = odbc_result($rs, "element");
                                                    $element_type = odbc_result($rs, "element_type");
                                                    $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                    $MATERIAL = odbc_result($rs, "MATERIAL");
                                                    $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
                                                    $QUANTITY = round(odbc_result($rs, "QUANTITY"),4);
                                                    $UOM = odbc_result($rs, "UOM");
                                                    $position=odbc_result($rs,"position");
                                                    $finish_type=odbc_result($rs,"finish_type");
                                                    $stampa_code=odbc_result($rs,"stampa_code");
                                                    $OP_NO=odbc_result($rs,"OP_NO");

                                                    if ($element_type != 'COMMON') {
                                                        $bgcolor = "#3E3e3e";
                                                    } else {
                                                        $bgcolor = "#645383";
                                                    }

                                                   
                                                    ?> 
                                                    <tr id = "<?php echo $sl; ?>" >
                                                        <td style = "text-align:left; color:#fff; background-color:<?php echo $bgcolor; ?>;">
                                                            <input type = "hidden" name = "element_sl[]" value = "<?php echo $sl; ?>" />
                                                            <input type = "hidden" name = "code<?php echo $sl; ?>" value = "<?php echo $code; ?>" />
                                                            <input type = "hidden" name = "section<?php echo $sl; ?>" value = "<?php echo $sec; ?>" />
                                                            <input type = "hidden" name = "element<?php echo $sl; ?>" value = "<?php echo $element; ?>" />
                                                            <input type = "hidden" class = "hidden_code" id = "startingcode_<?php echo $sl; ?>" value = "<?php echo $STARTING_CODE; ?>"> <?php echo trim($element); ?>
                                                        </td>
                                                        <td>
                                                            <input type = "text" class = "material form-control clr editable" id = "material_<?php echo $sl; ?>" name = "material<?php echo $sl; ?>" value="<?php echo $MATERIAL; ?>" />
                                                        </td>
                                                        <td>
                                                            <input type = "text" class = "form-control MATERIALDESC clr editable" id = "MATERIALDESC_<?php echo $sl; ?>" name = "MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>" />
                                                        </td>
                                                         <td>
                                                            <input type = "text" class = "form-control  clr editable" id = "finish_type_<?php echo $sl; ?>" name = "finish_type<?php echo $sl; ?>"  value="<?php echo $finish_type; ?>" />
                                                        </td>
                                                        <td >
                                                            <input type = "text" class = "form-control  clr editable" id = "stampa_code<?php echo $sl; ?>" name = "stampa_code<?php echo $sl; ?>"  value="<?php echo $stampa_code; ?>" />
                                                        </td>
                                                        
                                                        <td >
                                                            <input type = "text" class = "form-control  clr editable" id = "position_<?php echo $sl; ?>" name = "position<?php echo $sl; ?>"  value="<?php echo $position; ?>" />
                                                        </td>
                                                        
                                                        <td >
                                                            <input type = "text" class = "form-control clr editable" id = "QUANTITY_<?php echo $sl; ?>" name = "QUANTITY<?php echo $sl; ?>"  value="<?php echo $QUANTITY; ?>" />
                                                        </td>
                                                        
                                                        <td >
                                                            <input type = "text" class = "form-control clr editable" id = "UOM_<?php echo $sl; ?>" name = "UOM<?php echo $sl; ?>"  value="<?php echo $UOM; ?>" />
                                                        </td>
                                                        

                                                        <td >
                                                           <input type = "text" class = "form-control clr editable" name = "OP_NO<?php echo $sl; ?>" id = "OP_NO<?php echo $sl; ?>" value="<?php echo $OP_NO; ?>"/>
                                                        </td>

                                                        <td >
                                                             <input type = "text" class = "form-control supplier clr editable" name = "supplier<?php echo $sl; ?>" id = "supplier<?php echo $sl; ?>" /> 
                                                        </td>
                                                    </tr>
                                                    
                                                    <?php
                                                }
                                                ?>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                                

                                <div role = "tabpanel" class = "tab-pane fade in active" id = "orderinfo">

                                <div class="row-fluid">
                                   <div class="col-sm-12">
                                      <div class="widget">
                                         <div class="widget-title">
                                            WITH ORDER INFORMATION
                                         </div>
                                         <div class="padded">
                                            <table class="table table-condensed">
                                               <tr>
                                                  <th>REQUEST ID</th>
                                                  <td> <?php echo odbc_result($rrs, "ord_season") . odbc_result($rrs, "ord_season_year") . "/" . odbc_result($rrs, "order_id"); ?> </td>
                                                  <th>Order ID</th>
                                                  <td><input type="hidden" name="order_id" value="<?php echo odbc_result($rrs, "order_id"); ?>"> <?php echo odbc_result($rrs, "order_id"); ?> </td>
                                                  <th>SHOP ORDER NO.</th>
                                                  <td> <?php echo odbc_result($rrs, "shop_order_no"); ?> </td>
                                                  <th>CUSTOMER</th>
                                                  <td> <?php echo odbc_result($rrs, "apex_code"); ?> </td>
                                               </tr>
                                               <tr>
                                                  <th>CD Date</th>
                                                  <td> <?php echo date("Y-m-d", strtotime(odbc_result($rrs, "cd_date"))); ?> </td>
                                                  <th>PD Date</th>
                                                  <td> <?php if (odbc_result($rrs, "pd_date") <> "") echo date("Y-m-d", strtotime(odbc_result($rrs, "pd_date"))); ?> </td>
                                                  <th>ABCDE</th>
                                                  <td> <?php echo $abcde; ?> </td>
                                                  <th>Status</th>
                                                  <td> <?php echo $date_in_hend; ?> </td>
                                               </tr>
                                               <tr>
                                                  <th>ARTICLE</td>
                                                  <td> <?php echo odbc_result($rrs, "apex_sales_part"); ?> </td>
                                                  <th>LAST</td>
                                                  <td> <?php echo odbc_result($rrs, "last"); ?> </td>
                                                  <th>SOCKS</td>
                                                  <td> <?php echo odbc_result($rrs, "socks"); ?> </td>
                                                  <th>OUTSOLE</td>
                                                  <td> <?php echo odbc_result($rrs, "outsole_article"); ?> </td>
                                               </tr>
                                               <tr>
                                                  <th></th>
                                                  <th>REF. ARTICLES</td>
                                                  <td> <?php echo odbc_result($rrs, "ref_articles"); ?> </td>
                                                  <th>LINING</th>
                                                  <td> <?php echo odbc_result($rrs, "lining"); ?> </td>
                                                  <th>LINING 2</th>
                                                  <td> <?php echo odbc_result($rrs, "lining2"); ?> </td>
                                                  <td></td>
                                               </tr>
                                               <tr>
                                                  <th colspan=8 text-align="center">UPPER MATERIAL</th>
                                               </tr>
                                               <tr>
                                                  <td><span class="badge pull-right">1</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_1"); ?> </td>
                                                  <td><span class="badge pull-right">2</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_2"); ?> </td>
                                                  <td><span class="badge pull-right">3</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_3"); ?> </td>
                                                  <td><span class="badge pull-right">4</span></td>
                                                  <td> <?php echo odbc_result($rrs, "upper_leather_4"); ?> </td>
                                               </tr>
                                            </table>
                                         </div>
                                      </div>
                                      Remarks:  
                                      <textarea class="form-control" name="materialRemarks"><?php echo $materialRemarks; ?> </textarea>
                                   </div>
                                </div>

                            </div>
                           
                        </div>

                </form>


                                <script type="text/javascript">
                                    $(function () {
                                        $.ajax({
                                            url: 'techsheet/ajax_bom_for_sample.php',
                                            type: 'get',
                                            data: {BOM_ID: '56'},
                                            beforeSend: function () {
                                                $('#details').html('<i class="fa fa-spinner"></i>Reloading....');
                                            },
                                            success: function (result) {
                                                $('#details').html(result);
                                            }
                                        });



                                        $('body').on('keypress', '.material', function (event) {

                                            var x = event.which;

                                            if (x == 32) {

                                                var n1 = $('#apex_sales_part').attr('name');
                                                var v1 = $('#apex_sales_part').val();
                                                var v2 = $(this).val().trim();

                                                var returnfield = "PART_NO,DESCRIPTION";

                                                var field_id = $(this).attr('id');
                                                // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                                                var dataSource = '<?php echo base64_encode("view_material_list"); ?>';
                                                //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                                                var condition = "  UPPER(PART_NO)  like UPPER('" + v2 + "%')";

                                                search_helper_ifs(dataSource, condition, returnfield, field_id);
                                                $('#search_val').show();

                                                return false;
                                            }



                                            //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

                                        });

                                        $('body').on('blur', '.material', function (event) {
                                            var des_id = $(this).attr('id').split("_", 2);
                                            var materialdesc_id = "MATERIALDESC_" + des_id[1];
                                            var uom_id = "UOM_" + des_id[1];
                                            var new_val = $(this).val();
                                            var dataSource = '<?php echo base64_encode("view_material_list"); ?>';

                                            ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materialdesc_id);
                                            ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "UNIT_MEAS", uom_id);
                                        });



                                        $('body').on('click', '.btn-material', function (event) {

                                            var x = event.which;

                                            var n1 = $('#apex_sales_part').attr('name');
                                            var v1 = $('#apex_sales_part').val();
                                            var v2 = $(this).val();

                                            var returnfield = "PART_NO,DESCRIPTION";


                                            var des_id = $(this).attr('id').split("_", 2);
                                            var field_id = "material_" + des_id[1];

                                            // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                                            var dataSource = '<?php echo base64_encode("view_material_list"); ?>';
                                            //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                                            var condition = "";

                                            search_helper_ifs(dataSource, condition, returnfield, field_id);
                                            $('#search_val').show();
                                            $('#' + field_id).focus();

                                            return false;

                                        });



                                        $('body').on('keypress', '.MATERIALDESC', function (event) {

                                            var x = event.which;

                                            if (x == 32) {

                                                var n1 = $('#apex_sales_part').attr('name');
                                                var v1 = $('#apex_sales_part').val();
                                                var v2 = $(this).val().trim();

                                                console.log(v2);


                                                var returnfield = "DESCRIPTION,PART_NO";

                                                var field_id = $(this).attr('id');
                                                // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                                                var dataSource = '<?php echo base64_encode("view_material_list"); ?>';
                                                //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                                                var condition = "  UPPER(DESCRIPTION)  like UPPER('%" + v2 + "%')";

                                                search_helper_ifs(dataSource, condition, returnfield, field_id);
                                                $('#search_val').show();

                                                return false;
                                            }



                                            //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

                                        });

                                        $('body').on('blur', '.MATERIALDESC', function (event) {
                                            var mat_id = $(this).attr('id').split("_", 2);
                                            var materiald_id = "material_" + mat_id[1];
                                            var uom_id = "UOM_" + mat_id[1];
                                            var new_val = $(this).val();
                                            var dataSource = '<?php echo base64_encode("view_material_list"); ?>';

                                            ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
                                            ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
                                        });

                                        /*
                                         $('body').on('keypress', '.supplier', function(event) {
                                         
                                         var x= event.which;
                                         var row_id=  $(this).closest(".row").attr("id");
                                         var PART= $("#material_"+row_id).val();
                                         console.log(PART);
                                         if (x==32 ){
                                         
                                         
                                         var returnfield="ip.VENDOR_NO";
                                         
                                         var field_id=$(this).attr('id');
                                         var dataSource=' <?php echo base64_encode("ifsapp.PURCHASE_PART_SUPPLIER ip"); ?>';
                                         var condition="  UPPER(ip.PART_NO) ='"+PART+"'";
                                         console.log(returnfield+dataSource+condition)
                                         search_helper_ifs2(dataSource,condition,returnfield,field_id);
                                         $('#search_val').show();
                                         
                                         return false;  
                                         }
                                         });
                                         */



                                        function ajax_ReturnField_Value(source, condition, returnfield, fid) {

                                            $(function () {
                                                $.ajax({
                                                    url: 'ajax_search.php',
                                                    type: "POST",
                                                    data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                                                    beforeSend: function () {
                                                        var rtnval = "Searching....";
                                                        $('#' + fid).val("");
                                                        $('#' + fid).val(rtnval);
                                                    },
                                                    success: function (result) {
                                                        $('#' + fid).val("");
                                                        $('#' + fid).val(result);
                                                    }

                                                });
                                            });

                                        }
                                        function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {

                                            $(function () {
                                                $.ajax({
                                                    url: 'ajax_search_ifs.php',
                                                    type: "POST",
                                                    data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                                                    beforeSend: function () {

                                                        var rtnval = "Searching....";
                                                        $('#' + fid).val("");
                                                        $('#' + fid).val(rtnval);
                                                    },
                                                    success: function (result) {
                                                        $('#' + fid).val("");
                                                        $('#' + fid).val(result);

                                                    }

                                                });
                                            });
                                        }

                                        function isNumberKey(evt)
                                        {
                                            var charCode = (evt.which) ? evt.which : event.keyCode;
                                            if (charCode != 46 && charCode > 31
                                                    && (charCode < 48 || charCode > 57))
                                                return false;
                                            else
                                                return true;
                                        }


                                    })


                                </script>

                                <?php
                            }

                            function tr_material_eidt_submit() {



                                include("admin/connection.php");
                                $user_id = $_SESSION['SESS_MEMBER_ID'];


                                if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                    $msg = "Form Already Submitted ";
                                    message($msg);
                                    return false;
                                endif;
                                $_SESSION['prevFormID'] = $_POST['user_from_id'];


                                $element_sl = $_POST['element_sl'];

                                $order_id = $_POST['order_id'];
                                $tr_id = $_POST['tr_id'];
                                $sample_req_code = $_POST['sample_req_code'];
                                $update_time = date("Y-m-d h:i:s A");
                                $materialRemarks = $_POST["materialRemarks"];


                                $sql = "INSERT INTO tbl_test_request_history select * from tbl_test_request  WHERE order_id='$order_id'";
                                odbc_exec($conn_db, $sql); // create a history for table tbl_test_request //

                                /* Status Update "New Release" to "Material Engry" */
                                $sqlstr = "UPDATE tbl_test_request SET status='Material Entry', [update_by]='$user_id',  update_time='$update_time'  WHERE order_id='$order_id' ";
                                odbc_exec($conn_db, $sqlstr);

                                $update = "UPDATE tbl_testing_sample SET materialRemarks='$materialRemarks' WHERE sample_req_code='$sample_req_code'";
                                odbc_exec($conn_db, $update);



                                $SQL = "INSERT INTO [tbl_test_request_material_history]
([sl],[TR_ID],[ORDER_ID],[sample_req_code],[BOM_NO],[APEX_SALES_PART],[LAST],[REVISION],[ALTERNATIVENO],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[SUPPLIER],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE],[ref_no])
SELECT [sl],[TR_ID],[ORDER_ID],[sample_req_code],[BOM_NO],[APEX_SALES_PART],[LAST],[REVISION],[ALTERNATIVENO],[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE],[ELEMENT],[MATERIAL],[MATERIALDESC],[SUPPLIER],[UOM],[QUANTITY],[CREATEDATE],[user_id],[RATE],[ref_no]
FROM [tbl_test_request_material] WHERE sample_req_code='$sample_req_code' ";
                                odbc_exec($conn_db, $SQL); // Take a backup in history

                                $SQL = "DELETE FROM [tbl_test_request_material] WHERE sample_req_code='$sample_req_code' ";
                                odbc_exec($conn_db, $SQL); // Delete existing data


                                $entry_date = date('Y-m-d');
                                $value = '';
                                foreach ($element_sl as $key => $sl) {

                                    $element = $_POST['element' . $sl];
                                    $section = $_POST['section' . $sl];
                                    $code = $_POST['code' . $sl];
                                    $material = $_POST['material' . $sl];
                                    $MATERIALDESC = $_POST['MATERIALDESC' . $sl];
                                    $supplier = $_POST['supplier' . $sl];

                                    $finish_type = $_POST['finish_type' . $sl];
                                    $stampa_code = $_POST['stampa_code' . $sl];
                                    $position = $_POST['position' . $sl];
                                    $QUANTITY = $_POST['QUANTITY' . $sl];
                                    $UOM = $_POST['UOM' . $sl];
                                    $OP_NO = $_POST['OP_NO' . $sl];
                                    

                                    if (strlen($material) > 0) {

                                        $value.=" ('$tr_id','$order_id','$sample_req_code',$sl,'$section','$code','$element','$material','$MATERIALDESC'
                                        ,'$finish_type', '$stampa_code', '$position',$QUANTITY, '$UOM', '$OP_NO', '$supplier','$entry_date','$user_id') ,";
                                    }
                                }
                                $value = rtrim($value, ",");

                                $sql = "INSERT INTO [tbl_test_request_material]
                                                                                                    ([TR_ID]
                                                                                                    ,[ORDER_ID]
                                                                                                    ,[sample_req_code]
                                                                                                    ,[ELEMENT_ID]
                                                                                                    ,[ELEMENT_SECTION]
                                                                                                    ,[ELEMENT_CODE]
                                                                                                    ,[ELEMENT]
                                                                                                    ,[MATERIAL]
                                                                                                    ,[MATERIALDESC]
                                                                                                    ,[finish_type]
                                                                                                    ,[stampa_code]
                                                                                                    ,[position]
                                                                                                    ,[QUANTITY]
                                                                                                    ,[UOM]
                                                                                                    ,[OP_NO]
                                                                                                    ,[SUPPLIER]
                                                                                                    ,[CREATEDATE]
                                                                                                    ,[user_id]
                                                                                                    )
                                                                                                    VALUES
                                                                                                    $value";


                                odbc_exec($conn_db, $sql);

                                if (!odbc_error()) {
                                    odbc_commit($conn_db);
                                    echo '<script language="javascript">    alert("Operation Successfully Complete");   </script>';
                                } else
                                    odbc_rollback($conn_db);

                                odbc_close($conn_db);
                            }

                            function tr_complete_sample_list() {
                                include('admin/connection.php'); // include database connectivity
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
                                                <h4>TEST SAMPLE COMPLETE LIST</h4>
                                            </div>
                                        </div>
                                        <div class="row-fluid">
                                             <form method="POST" action="home_testing.php" enctype="multipart/form-data">
                                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                                                    <input type="hidden" name="sql" value="submit_to_test_request_form">
                                                    <div class="row">
                                             <div id="table_details" class="col-md-12">
                                                <div class="" id="result_for_release">
                                                </div>
                                                    <div class="widget">
                                                        <div class="padded">
                                                            <div class="table-responsive">
                                                                <?php
                                                                include('admin/connection.php');
/* Get release order data from OM */
$sql = "SELECT
	tbl_test_request.sl, tbl_test_request.tr_id, tbl_test_request.order_id, tbl_test_request.status, tbl_test_request.package_code, tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tts.entry_date as reqest_date, tbl_order.cust_code, tbl_order.cust_name, tbl_order.cust_po_no, tbl_order.po_ref_no, tbl_order.cd_date,tbl_order.pd_date,tbl_order.cust_po_date, tbl_order.shop_order_no, tbl_order.Priority, tbl_order.cust_item_no, tbl_order.apex_sales_part, tbl_order.old_apex_aritcle, tbl_order.last, tbl_order.upper_leather_1, tbl_order.upper_leather_2, tbl_order.upper_leather_3, tbl_order.upper_leather_4, tbl_order.upper_leather_5, tbl_order.socks, tbl_order.lining, tbl_order.lining2, tbl_order.outsole_article, tbl_order.apex_code, tbl_testing_zone.zone, tbl_testing_zone.test_package, tbl_testing_lab.lab_code, tbl_testing_lab.lab_name, tbl_testing_lab.address, tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date, tbl_test_request.ref_articles, tbl_order.ord_season, tbl_order.ord_season_year
FROM
	tbl_testing_zone
RIGHT OUTER JOIN tbl_order
	ON tbl_testing_zone.cust_code = tbl_order.cust_code
RIGHT OUTER JOIN tbl_test_request
LEFT OUTER JOIN tbl_testing_lab
	ON tbl_test_request.test_lab = tbl_testing_lab.lab_code
	ON tbl_order.order_id = tbl_test_request.order_id
RIGHT OUTER JOIN tbl_testing_sample tts
	ON tts.order_id = tbl_test_request.order_id
WHERE
(tbl_order.order_status = 1 AND tbl_test_request.status = 'Sample Complete') AND tts.sample_req_code NOT IN(SELECT sample_req_code FROM tbl_test_result_status)"; //mojjammal

                                                                $rs2 = odbc_exec($conn_db, $sql);
                                                                $rs = odbc_exec($conn_db, $sql);

                                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                                                if (odbc_num_rows($rs2) > 0) {
                                                                    ?>
                                                                    <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>


				<table class="table table-bordered table-datatable" id="datatable-4">
                        <thead>
                                                                            <tr> <th></th>
                                                                                <th>Request Code</th>
                                                                                <th>Customer</th>
                                                                                <th>PO No</th>
                                                                                <th>Ref Article</th>
                                                                                <th>Article</th>
																				<th>Test Package</th>
                                                                                <th>Last</th>
                                                                                <th>UPPER 1</th>
                                                                                <th>Cust. Item</th>
                                                                                <th>CD Date</th>
                                                                                <th>PD Date</th>
                                                                                <th>ABCDE</th>
                                                                                <th style="background-color:#EEEEEE;">Sample Req. Date</th>
                                                                                <th style="background-color:#EEEEEE;">Wanted Date</th>
                                                                                <th style="background-color:#EEEEEE;">Complete</th>
																				<th>Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            while (odbc_fetch_row($rs)) {

                                                                                $sl = odbc_result($rs, "sl");
                                                                                $sample_req_code = odbc_result($rs, "sample_req_code");
                                                                                $order_id = odbc_result($rs, "order_id");
                                                                                $cust_name = odbc_result($rs, "apex_code");
                                                                                $cust_po_no = odbc_result($rs, "cust_po_no");
                                                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                                                $last = odbc_result($rs, "last");
                                                                                $cust_item_no = odbc_result($rs, "cust_item_no");
                                                                                $shop_order_no = odbc_result($rs, "shop_order_no");
                                                                                $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                                                $cd_date = odbc_result($rs, "cd_date");
                                                                                $pd_date = odbc_result($rs, "pd_date");
                                                                                $test_package = odbc_result($rs, "package_code");
                                                                                $ref_articles = odbc_result($rs, "ref_articles");
                                                                                $cd_alt_pd_date = '';
                                                                                //$pd_date='2015-10-12';
                                                                                if ($pd_date == '') {
                                                                                    $cd_alt_pd_date = $cd_date;
                                                                                } else {
                                                                                    $cd_alt_pd_date = $pd_date;
                                                                                }
                                                                                $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
                                                                                $date = new DateTime($cd_alt_pd_date);
                                                                                $date->add(new DateInterval('P45D'));
                                                                                $abcde = $date->format('Y-m-d');

                                                                                $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

                                                                                $date_in_hend = '';
                                                                                $date1 = new DateTime();
                                                                                $date2 = new DateTime($abcde);
                                                                                $diff = $date1->diff($date2);
                                                                                if ($diff->y > 0) {
                                                                                    $date_in_hend.= $diff->y . " years, ";
                                                                                }
                                                                                if ($diff->m > 0) {
                                                                                    $date_in_hend.= $diff->m . " month, ";
                                                                                }
                                                                                if ($diff->d > 0) {
                                                                                    $date_in_hend.= $diff->d . " days ";
                                                                                }
                                                                                if ($date1 > $date2) {
                                                                                    $date_in_hend.= " over ";
                                                                                    $style = "label label-warning";
                                                                                } else {
                                                                                    $date_in_hend.= " left ";
                                                                                    $style = "label label-success";
                                                                                }

                                                                                $tswd_date = odbc_result($rs, "tswd_date");
                                                                                $tswd_remarks = odbc_result($rs, "tswd_remarks");
                                                                                $reqest_date = odbc_result($rs, "reqest_date");

                                                                                $pd_status = odbc_result($rs, "pd_status");
                                                                                $pd_start_date = odbc_result($rs, "pd_start_date");
                                                                                $pd_complete_date = odbc_result($rs, "pd_complete_date");
                                                                                echo '<tr><td><input type="checkbox" class="srcode" name="srcode[]" value="' . $sample_req_code . '">
                                                                                <input type="hidden" name="order_id_'.$sample_req_code.'" value="'.$order_id.'"></td>
											<td>
											<a id="' . $sample_req_code . '" class="btn tr_td_material_dtls btn-primary">' . $sample_req_code . ' <i class="fa fa-eye"></i></a></td>
											<td>' . $cust_name . '</td>											
											<td>' . $cust_po_no . '</td>
											<td>' . $ref_articles . '</td>
											<td>' . $apex_sales_part . '</td>
											<td>' . $test_package . '</td>
											<td>' . $last . '</td>
											<td>' . $upper_leather_1 . '</td>
											<td>' . $cust_item_no . '</td>
											<td>' . date("Y-m-d", strtotime($cd_date)) . '</td>
											<td>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
											<td>' . $abcde . '</td>
											<td style="background-color:#FFFFFF;">' . date("Y-m-d", strtotime($reqest_date)) . '</td>
											<td style="background-color:#FFFFFF;">' . date("Y-m-d", strtotime($tswd_date)) . '</td>
											<td style="background-color:#FFFFFF;">' . date('Y-m-d', strtotime($pd_complete_date)) . '</td>
											<td> <a href="home_testing.php?m=' . md5("test_request_form") . '&id=' . $sample_req_code . '" class="btn btn-primary"><i class="fa fa-arrow-right"></i></a></td>			
                                                                        </tr>';
                                                                            }
                                                                            ?></tbody>
                                                                    </table>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div></div>
                                                    </div>
                                            </div>
                                       <div id="frm" class="col-md-3" style="display:none;" >
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            TEST REQUEST <button type="submit" class="btn btn-primary pull-right" >Submit</button>
                                                        </div>
                                                        <div class="padded">
														<!--<div id="dynamicForm">
															
															<div class="form-group dynamic-item">
																<label><span class="label label-default">LAB:</span></label>
																<input type="text" class="test_lab form-control" name="test_lab[]" placeholder="Spacebar for Search" required>
																
																<label><span class="label label-default">Test Package:</span></label>
																<input type="text" class="form-control package_code" name="package_code[]" placeholder="Enter Test Package">
																
																<label for="trf_req_date"><span class="label label-default">Request Date:</span></label>
																<input type="text" name="trf_req_date[]" class="form-control" readonly value="<?php echo date('Y-m-d'); ?>">
																
																<label for="trf_result_due_date"><span class="label label-default">Result Due Date:</span></label>
																<input type="text" name="trf_result_due_date[]" class="form-control datepicker" required>
																
																<label for="trf_file_up"><span class="label label-default">Select Upload File:</span></label>
																<input type="file" name="trf_file[]">
																
																<button type="button" class="btn btn-danger remove-item">Remove</button>
															</div>
														</div>

														<button type="button" id="addNewItem" class="btn btn-success">Add New</button>  -->
														
                                                          <label ><span class="label label-default" >LAB:</span></label>
                                                            <input type="text" class="test_lab form-control" name="test_lab" id="test_lab" placeholder="Spacebar for Search" value="<?php echo odbc_result($rs, "lab_name") ?>" required >
                                                            <label  ><span class="label label-default" >Test Package:</span></label>
                                                            <input type="text" name="package_code" id="package_code" class=" form-control package_code" value="<?php echo odbc_result($rs, "test_package") ?>"/></td>
                                                            <label for="trf_req_date"   ><span class="label label-default" >Request Date:</span></label>
                                                            <input type="text" id="trf_req_date" name="trf_req_date" class="form-control" readonly="readonly" value="<?php echo date("Y-m-d") ?>" />
                                                            <label for="trf_result_due_date"   ><span class="label label-default" >Result Due Date:</span></label>
                                                            <input type="text" id="trf_result_due_date" name="trf_result_due_date" class="form-control datepicker" required="required" />
                                                            
                                                            <label for="trf_file_up" ><span class="label label-default" >Select Upload File</span></label>
                                                            <input type="file" name="trf_file" id="trf_file"> 
															
															
														<!--Newly added SKB-2024-12-24 -->
															
															<label ><span class="label label-default" >LAB 2:</span></label>
                                                            <input type="text" class="test_lab form-control" name="test_lab2" id="test_lab2" placeholder="Spacebar for Search" value="<?php echo odbc_result($rs, "lab_name") ?>" required >
                                                            <label  ><span class="label label-default" >Lab 2 Test Package:</span></label>
                                                            <input type="text" name="package_code2" id="package_code2" class=" form-control package_code" value="<?php echo odbc_result($rs, "test_package") ?>"/></td>
                                                            <label for="trf_req_date"   ><span class="label label-default" >Lab 2 Request Date:</span></label>
                                                            <input type="text" id="trf_req_date" name="trf_req_date2" class="form-control" readonly="readonly" value="<?php echo date("Y-m-d") ?>" />
                                                            <label for="trf_result_due_date"   ><span class="label label-default" >Lab 2 Result Due Date:</span></label>
                                                            <input type="text" id="trf_result_due_date" name="trf_result_due_date2" class="form-control datepicker" />
                                                            
                                                            <label for="trf_file_up" ><span class="label label-default" >Select Upload File</span></label>
                                                            <input type="file" name="trf_file2" id="trf_file">
															
															<label ><span class="label label-default" >LAB 3:</span></label>
                                                            <input type="text" class="test_lab form-control" name="test_lab3" id="test_lab3" placeholder="Spacebar for Search" value="<?php echo odbc_result($rs, "lab_name") ?>" required >
                                                            <label  ><span class="label label-default" >Lab 3 Test Package:</span></label>
                                                            <input type="text" name="package_code3" id="package_code3" class=" form-control package_code" value="<?php echo odbc_result($rs, "test_package") ?>"/></td>
                                                            <label for="trf_req_date"   ><span class="label label-default" >Lab 3 Request Date:</span></label>
                                                            <input type="text" id="trf_req_date" name="trf_req_date3" class="form-control" readonly="readonly" value="<?php echo date("Y-m-d") ?>" />
                                                            <label for="trf_result_due_date"   ><span class="label label-default" >Lab 3 Result Due Date:</span></label>
                                                            <input type="text" id="trf_result_due_date" name="trf_result_due_date3" class="form-control datepicker" />
                                                            
                                                            <label for="trf_file_up" ><span class="label label-default" >Select Upload File</span></label>
                                                            <input type="file" name="trf_file3" id="trf_file">
															<!-- End -->
                                                            <table cellpadding="4" cellspacing="4">
                                                            <tbody style="display: none;">
                                                            <tr>
                                                            <td style="margin:0;padding-left: 0;"><label for="trf_result_lab_code" ><span class="label label-default" >Lab Code:</span></label>
                                                            <input type="text" id="trf_result_lab_code" name="trf_result_lab_code" class="form-control trf_result_lab_code input-mini" /></td>
                                                            <td>
                                                            <?php
                                                            $season = odbc_result($rs, "ord_season");
                                                            $season_year = odbc_result($rs, "ord_season_year");
                                                            //$trf_se_serial = ReturnFieldValue ( "tbl_test_result_status", "[season]='$season' AND [season_year] =  $season_year", "MAX(trf_no_serial)" );
                                                            //$trf_season_serial = $trf_se_serial + 1;
                                                            ?>
                                                            <label for="trf_season" ><span class="label label-default input-mini" >Season:</span></label>
                                                            <select class="input-mini" name="trf_season" id="trf_season"  >
                                                                <option></option>
                                                                <option value="SS" <?php //if($season == "SS"){echo "Selected";} ?>>SS</option>
                                                                <option value="AW" <?php //if($season == "AW"){echo "Selected";} ?>>AW</option>
                                                            </select></td>
                                                            <td><label for="trf_season_year" ><span class="label label-default input-mini">Year:</span></label>
                                                            <select class="input-mini" name="trf_season_year" id="trf_season_year"  >
                                                                <option></option>
                                                                <?php
                                                                $i = date("y") - 1;
                                                                $j = date("y") + 2;
                                                                for ($i; $i < ($j); $i++) {
                                                                    //echo '<option value="'.$i.'"  '. ($i == $season_year ? "Selected" : "") . '>'.$i.'</option>';
                                                                    echo '<option value="'.$i.'"  '. '>'.$i.'</option>';
                                                                }
                                                                ?>
                                                            </select></td>
                                                            <td><label for="trf_serial" ><span class="label label-default" >Serial</span></label>
                                                            <!--<input type="text" name="trf_season_serial" id="trf_season_serial" class=" form-control trf_season_serial" class="input-mini" value="<?php //echo $trf_season_serial; ?>" readonly />-->
                                                            <select class="input-mini" name="trf_serial" id="trf_serial"  >
                                                                <option></option>
                                                                <?php
                                                                $i = 1;
                                                                $j = 101;
                                                                for ($i; $i < ($j); $i++) {
                                                                    echo '<option value="'.$i.'" >'.$i.'</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                            </td>
                                                            
                                                            </tr>
                                                            
                                                <tr>
                                                    <td colspan="4" bgcolor="#c2c2c2">TRF # &nbsp; <span id="trf_test_lab_code"></span>-<span id="DisplayValueSea"></span>-<span id="DisplayValueyear"></span>-<span id="DisplayValueSerial"></span></td>
                                                </tr>
                                                            </tbody>
                                                            </table>
                                                            
                                                        </div>
                                                    </div>  



                                                            

                                        </div>
                                        </form> <!--Form close-->
                                    </div>
                                </div>
                                <div id="s_r_m_dtls" style="display:none">
                                    <div id="s_r_m_dtls_data"></div>
                                </div>
                                <script type="text/javascript">
                                    $(function () {
                                        $('body').on('click', '.tr_td_material_dtls', function () {
                                            var sample_req_code = $(this).attr("id");
                                            console.log(sample_req_code);
                                            $("#s_r_m_dtls").dialog({
                                                modal: true,
                                                width: "100%",
                                                position: ['center', 20],
                                                title: "Release Test Sample Rid: " + sample_req_code,
                                                open: function (event) {
                                                    $.ajax({
                                                        url: "include/testing/testing_dept_material_details.php",
                                                        type: "GET",
                                                        data: {sample_req_code: sample_req_code},
                                                        success: function (result) {
                                                            $("#s_r_m_dtls_data").html(result);
                                                        }
                                                    });

                                                }, buttons: {
                                                    Cancel: function () {
                                                        $(this).dialog("close");
                                                    }
                                                }
                                            });

                                        });



                                        $('.srcode').change(function() {
                                            if ($('.srcode:checked').length) {
                                                $("#table_details").switchClass( "col-md-12", "col-md-9", 1000, "easeInOutQuad" );
                                                $("#frm").show( 1000 );
                                                $("#srcode").val("");
                                                //$('#form_submit_btn').removeAttr('disabled');
                                            } else {
                                                //$('#form_submit_btn').attr('disabled', 'disabled');
                                                $("#frm").hide(1000);
                                                 $("#table_details").switchClass( "col-md-9", "col-md-12", 1000, "easeInOutQuad" );
                                            }
                                        });


                                         $("body").on("blur","#test_lab",function(){
                                            
                                        var test_lab=$("#test_lab").val();
                                        
                                        if(test_lab!=""){
                                            $.ajax({
                                                url:"include/testing/testing_department.php",
                                                data:{token:"GET_LAB_CODE", lab_name:test_lab},
                                                success:function(result){
                                                    $("#trf_test_lab_code").val(result);
                                                    $("#trf_result_lab_code").val(result);
                                                }
                                            })
                                        }
                                        
                                        });
										
										 $("body").on("blur","#test_lab2",function(){
                                            
                                        var test_lab=$("#test_lab2").val();
                                        
                                       /* if(test_lab!=""){
                                            $.ajax({
                                                url:"include/testing/testing_department.php",
                                                data:{token:"GET_LAB_CODE", lab_name:test_lab},
                                                success:function(result){
                                                    $("#trf_test_lab_code").val(result);
                                                    $("#trf_result_lab_code").val(result);
                                                }
                                            })
                                        } */
                                        
                                        });
										
										
                                        
                                        $(document).on('change', '#trf_season', function(){
                                            $('#trf_test_lab_code').html($('#trf_result_lab_code').val());
                                        });
                                        $(document).on('change', '#trf_season', function(){
                                            $('#DisplayValueSea').html($('#trf_season').val());
                                        });
                                        $(document).on('change', '#trf_season_year', function(){
                                            $('#DisplayValueyear').html($('#trf_season_year').val());
                                        });
                                        $(document).on('change', '#trf_serial', function(){
                                        $('#DisplayValueSerial').html($('#trf_serial').val());
                                    });



                                    });
									
									

                                </script>
                                <?php
                            }


//Abid- 12 March, 2018

 function submit_to_test_request_form() { 

                                include("admin/connection.php");
                                $user_id = $_SESSION['SESS_MEMBER_ID'];

                                if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                    $msg = "Form Already Submitted ";
                                    message($msg);
                                    return false;
                                endif;
                                $_SESSION['prevFormID'] = $_POST['user_from_id'];

                               
                                $trf_req_date = $_POST['trf_req_date'];
                                $trf_result_due_date = $_POST['trf_result_due_date'];
                                $entry_date = date("Y-m-d");

                                $package_code = $_POST['package_code'];
                                $test_lab = $_POST['test_lab'];
                                
                                $trf_lab_code = $_POST['trf_result_lab_code'];
                               /*
                                $trf_season = $_POST['trf_season'];
                                $trf_season_year = $_POST['trf_season_year'];

                                $trf_season_serial = $_POST['trf_serial'];
                                $test_trf_no = $trf_lab_code."-".$trf_season."-".$trf_season_year."-". $trf_season_serial;
                               */ 
                                 $src=$_POST["srcode"][0];
                                 $orderid = $_POST['order_id_'.$src];
                               


                                $trf_season = ReturnFieldValue("tbl_order","order_id=$orderid","ord_season");
                                $trf_season_year = ReturnFieldValue("tbl_order","order_id=$orderid","ord_season_year");
								
								$test_lab2 = $_POST['test_lab2'];
								$package_code2 = $_POST['package_code2'];
								$test_lab3 = $_POST['test_lab3'];
								$package_code3 = $_POST['package_code3'];




                                /*$trf_season_serial = ReturnFieldValue ( "tbl_test_result_status", "[season]='$trf_season' AND [season_year] = $trf_season_year", "MAX(isnull(trf_no_serial,0))" );*/


                                $trf_season_serial = ReturnFieldValue ( "tbl_test_result_status tr, [tbl_testing_sample] ts ", "tr.sample_req_code=ts.sample_req_code AND  tr.[season]='$trf_season' AND tr.[season_year] = $trf_season_year  AND ts.[test_lab]='$test_lab'", "isnull(max(tr.trf_no_serial),0)" );

                                $trf_season_serial = $trf_season_serial + 1;
                                $test_trf_no = $trf_lab_code."-".$trf_season."-".$trf_season_year."-". $trf_season_serial;
                                
                                $trf_attachment = "";
                                $trf_attachment_path = "";

                                if (isset($_FILES['trf_file'])) {
                                    if ($_FILES["trf_file"]["error"] > 0) {
                                        $newName = "";
                                        $pathAndName = "";
                                        echo "Error: " . $_FILES["trf_file"]["error"]." - No Attachment Include.";
                                    } else {
                                        $file_name = $_FILES["trf_file"]["name"];
                                        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                       //$newName =  'trf_'.uniqid($user_id). '.' .$extension;
                                        $newName= 'trf_'.$test_trf_no.'.' .$extension;
                                        $pathAndName = "upload_test/" . $newName;
                                        move_uploaded_file($_FILES["trf_file"]["tmp_name"],"upload_test/" . $newName);
                                    }
                                    $trf_attachment = $newName;
                                    $trf_attachment_path = $pathAndName;
                                }
                                

                            foreach ($_POST["srcode"] as $key => $sample_req_code) {

                                $order_id = $_POST['order_id_'.$sample_req_code];
                                $trf_no = 'TRF' . $sample_req_code;
                                
                          
                                
                                
                                //Lab & Package Update
                                //mojjammal
                                
                                
                                $lab_update_time = date("Y-m-d h:i:s A");
                                
                                // TEST Request History Update
                                $SQL = "INSERT INTO tbl_test_request_history "
                                        . " SELECT * FROM tbl_test_request "
                                        . " WHERE order_id=$order_id";
                                odbc_exec($conn_db, $SQL);
                                
                                $SQL = "UPDATE tbl_test_request"
                                        . " SET [package_code]='$package_code'"
                                        . ", [test_lab]='$test_lab'"
										. ", [test_lab2]='$test_lab2'"
										. ", [package_code2]='$package_code2'"
										. ", [test_lab3]='$test_lab3'"
										. ", [package_code3]='$package_code3'"
                                        . ", [status]='Sample in Lab'"
                                        . ", [update_time]='$lab_update_time'"
                                        . " WHERE order_id=$order_id ";
                                odbc_exec($conn_db, $SQL);


                                $SQL = "
                                INSERT INTO [tbl_test_result_status]
                                       ([trf_no]
                                       ,[trf_no_old]
                                       ,[trf_no_serial]
                                       ,[sample_req_code]
                                       ,[trf_req_date]
                                       ,[trf_result_due_date]
                                       ,[user_id]
                                       ,[entry_date]
                                       ,[season]
                                       ,[season_year]
                                       ,[trf_file_name]
                                       ,[trf_file_path]
                                       )
                                 VALUES
                                       ('$test_trf_no'
                                        ,'$trf_no'
                                        ,$trf_season_serial
                                        ,'$sample_req_code'
                                        ,'$trf_req_date'
                                        ,'$trf_result_due_date'
                                        ,'$user_id'
                                        ,'$entry_date'
                                        ,'$trf_season'
                                        ,$trf_season_year
                                        ,'$trf_attachment'
                                        ,'$trf_attachment_path'
                                        )";
                                odbc_exec($conn_db, $SQL);

                                 $SQL = "UPDATE tbl_testing_sample "
                                        . " SET [package_code]='$package_code'"
                                        . ", [test_lab]='$test_lab'"
										. ", [test_lab2]='$test_lab2'"
										. ", [package_code2]='$package_code2'"
										. ", [test_lab3]='$test_lab3'"
										. ", [package_code3]='$package_code3'"
                                        . ", [status]='Sample in Lab'"
                                        . " WHERE sample_req_code='$sample_req_code' ";
                                odbc_exec($conn_db, $SQL);



                                  }

                                if (!odbc_error()) {
                                    odbc_commit($conn_db);
                                    echo '<script language="javascript">    alert("'.$test_trf_no.' Save Successfully.");   </script>';
                                } else
                                    odbc_rollback($conn_db);
                                odbc_close($conn_db);
                            

} // End function 











                            function test_request_form($sample_req_code) {
                                include("admin/connection.php");
                                $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year,
            dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
            dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
            dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
            dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code
        FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
            dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
            dbo.tbl_test_request LEFT OUTER JOIN
            dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
             RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
        WHERE     (dbo.tbl_order.order_status = 1 AND tts.sample_req_code='$sample_req_code')";

                                $rs = odbc_exec($conn_db, $sql);

                                $cd_date = odbc_result($rs, "cd_date");
                                $pd_date = odbc_result($rs, "pd_date");
                                $order_id = odbc_result($rs, "order_id");

                                $zone = odbc_result($rs, "zone");
                                //$pd_date='2015-10-12';
                                if ($pd_date == '') {
                                    $cd_alt_pd_date = $cd_date;
                                } else {
                                    $cd_alt_pd_date = $pd_date;
                                }
                                $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
                                $date = new DateTime($cd_alt_pd_date);
                                $date->add(new DateInterval('P45D'));
                                $abcde = $date->format('Y-m-d');

                                $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

                                $date_in_hend = '';
                                $date1 = new DateTime();
                                $date2 = new DateTime($abcde);
                                $diff = $date1->diff($date2);
                                if ($diff->y > 0) {
                                    $date_in_hend.= $diff->y . " years, ";
                                }
                                if ($diff->m > 0) {
                                    $date_in_hend.= $diff->m . " month, ";
                                }
                                if ($diff->d > 0) {
                                    $date_in_hend.= $diff->d . " days ";
                                }
                                if ($date1 > $date2) {
                                    $date_in_hend.= " over ";
                                    $style = "label label-warning";
                                } else {
                                    $date_in_hend.= " left ";
                                    $style = "label label-success";
                                }
								//mj
                                ?>
                                <form method="POST" action="home_testing.php" enctype="multipart/form-data" >
                                    <input type="hidden" name="sql" value="test_request_form_submit">
                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]); ?>">
                                    <div class="sidebar">
                                        <ul>
                                            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                            <!-- <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li> -->
                                            <button type="submit" id="submit" value="Save">
                                                <li><a ><i class="fa fa-save fa-2x"></i></a></li>
                                            </button>
                                        </ul>
                                    </div>

                                    <div class="main-area">
                                        <div class="table-content">
                                            <div class="headerbar">
                                                <div style="padding:1px;">
                                                    <h4>TEST REQUEST FORM</h4>
                                                </div>
                                            </div>
                                            <div class="row-fluid">
                                                <div class="col-sm-3">
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            ORDER INFORMATION
                                                        </div>
                                                        <div class="padded ">
                                                            <table class="table table-condensed">
                                                                <tr>
                                                                    <th>REQUEST ID</th><td> <?php echo odbc_result($rs, "ord_season") . odbc_result($rs, "ord_season_year") . "/" . odbc_result($rs, "order_id") . "/" . $sample_req_code; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Order ID</th><td><input type="hidden" name="order_id" value="<?php echo odbc_result($rs, "order_id"); ?>"> <?php echo odbc_result($rs, "order_id"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>SHOP ORDER NO.</th><td> <?php echo odbc_result($rs, "shop_order_no"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>CUSTOMER</th><td> <?php echo odbc_result($rs, "apex_code"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>CD Date</th><td> <?php echo date("Y-m-d", strtotime(odbc_result($rs, "cd_date"))); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>PD Date</th><td> <?php if (odbc_result($rs, "pd_date") <> "") echo date("Y-m-d", strtotime(odbc_result($rs, "pd_date"))); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>ABCDE</th><td> <?php echo $abcde; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Status</th><td> <?php echo $date_in_hend; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>ARTICLE</td><td> <?php echo odbc_result($rs, "apex_sales_part"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>LAST</td><td> <?php echo odbc_result($rs, "last"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>SOCKS</td><td> <?php echo odbc_result($rs, "socks"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>OUTSOLE</td><td> <?php echo odbc_result($rs, "outsole_article"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>LINING</th><td> <?php echo odbc_result($rs, "lining"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>LINING 2</th><td> <?php echo odbc_result($rs, "lining2"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <th colspan=2 text-align="center">UPPER MATERIAL</th>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">1</span></td>
                                                                    <td> <?php echo odbc_result($rs, "upper_leather_1"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">2</span></td>
                                                                    <td> <?php echo odbc_result($rs, "upper_leather_2"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">3</span></td>
                                                                    <td> <?php echo odbc_result($rs, "upper_leather_3"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">4</span></td>
                                                                    <td> <?php echo odbc_result($rs, "upper_leather_4"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="badge">5</span></td>
                                                                    <td> <?php echo odbc_result($rs, "upper_leather_5"); ?> </td>
                                                                </tr>

                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            TEST LIST FOR THE CUSTOMER ZONE <?PHP echo $zone; ?>
                                                        </div>
                                                        <div class="padded">
                                                            <?php
                                                            $sql = "SELECT test, method, limit FROM [tbl_testing_zone_wise_test] where zone='$zone' ";
                                                            $res = odbc_exec($conn_db, $sql);
                                                            $sTable = 'class="table table-condensed table-bordered datatable" id="datatable-1"';
                                                            $sRow = '';

                                                            echo ODBCToHTMLTable($res, $sTable, $sRow);
                                                            ?>

                                                        </div>
                                                    </div>	
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            TEST REQUEST 
                                                        </div>
                                                        <div class="padded">
                                                            <input type="hidden" name="sample_req_code" value="<?PHP echo $sample_req_code; ?>">
                                                            <label ><span class="label label-default" >LAB:</span></label>
                                                            <input type="text" class="test_lab form-control" name="test_lab" id="test_lab" placeholder="Spacebar for Search" value="<?php echo odbc_result($rs, "lab_name") ?>" required >
                                                            <label  ><span class="label label-default" >Test Package:</span></label>
                                                            <input type="text" name="package_code" id="package_code" class=" form-control package_code" value="<?php echo odbc_result($rs, "test_package") ?>"/></td>
                                                            <label for="trf_req_date"   ><span class="label label-default" >Request Date:</span></label>
                                                            <input type="text" id="trf_req_date" name="trf_req_date" class="form-control" readonly="readonly" value="<?php echo date("Y-m-d") ?>" />
                                                            <label for="trf_result_due_date"   ><span class="label label-default" >Result Due Date:</span></label>
                                                            <input type="text" id="trf_result_due_date" name="trf_result_due_date" class="form-control datepicker" required="required" />
															<label for="trf_file_up" ><span class="label label-default" >Select Upload File</span></label>
                                                            <input type="file" name="trf_file" id="trf_file">
															<table cellpadding="4" cellspacing="4">
															<tbody style="display: none;">
															<tr>
															<td style="margin:0;padding-left: 0;"><label for="trf_result_lab_code" ><span class="label label-default" >Lab Code:</span></label>
                                                            <input type="text" id="trf_result_lab_code" name="trf_result_lab_code" class="form-control trf_result_lab_code input-mini" /></td>
															<td>
															<?php
															$season = odbc_result($rs, "ord_season");
															$season_year = odbc_result($rs, "ord_season_year");
															//$trf_se_serial = ReturnFieldValue ( "tbl_test_result_status", "[season]='$season' AND [season_year] =  $season_year", "MAX(trf_no_serial)" );
															//$trf_season_serial = $trf_se_serial + 1;
															?>
															<label for="trf_season" ><span class="label label-default input-mini" >Season:</span></label>
															<select class="input-mini" name="trf_season" id="trf_season"  >
																<option></option>
																<option value="SS" <?php //if($season == "SS"){echo "Selected";} ?>>SS</option>
																<option value="AW" <?php //if($season == "AW"){echo "Selected";} ?>>AW</option>
															</select></td>
															<td><label for="trf_season_year" ><span class="label label-default input-mini">Year:</span></label>
															<select class="input-mini" name="trf_season_year" id="trf_season_year"  >
																<option></option>
																<?php
																$i = date("y") - 1;
																$j = date("y") + 2;
																for ($i; $i < ($j); $i++) {
																	//echo '<option value="'.$i.'"  '. ($i == $season_year ? "Selected" : "") . '>'.$i.'</option>';
																	echo '<option value="'.$i.'"  '. '>'.$i.'</option>';
																}
																?>
															</select></td>
															<td><label for="trf_serial" ><span class="label label-default" >Serial</span></label>
                                                            <!--<input type="text" name="trf_season_serial" id="trf_season_serial" class=" form-control trf_season_serial" class="input-mini" value="<?php //echo $trf_season_serial; ?>" readonly />-->
															<select class="input-mini" name="trf_serial" id="trf_serial"  >
																<option></option>
																<?php
																$i = 1;
																$j = 101;
																for ($i; $i < ($j); $i++) {
																	echo '<option value="'.$i.'" >'.$i.'</option>';
																}
																?>
															</select>
															</td>
															
															</tr>
															
												<tr>
													<td colspan="4" bgcolor="#c2c2c2">TRF # &nbsp; <span id="trf_test_lab_code"></span>-<span id="DisplayValueSea"></span>-<span id="DisplayValueyear"></span>-<span id="DisplayValueSerial"></span></td>
												</tr>
															</tbody>
															</table>
															
                                                        </div>
                                                    </div>	
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
								<script>
									$("document").ready(function(){
										
										$("body").on("blur","#test_lab",function(){
											
										var test_lab=$("#test_lab").val();
										
										if(test_lab!=""){
											$.ajax({
												url:"include/testing/testing_department.php",
												data:{token:"GET_LAB_CODE", lab_name:test_lab},
												success:function(result){
													$("#trf_test_lab_code").val(result);
													$("#trf_result_lab_code").val(result);
												}
											})
										}
										
										});
										
										$(document).on('change', '#trf_season', function(){
											$('#trf_test_lab_code').html($('#trf_result_lab_code').val());
										});
										$(document).on('change', '#trf_season', function(){
											$('#DisplayValueSea').html($('#trf_season').val());
										});
										$(document).on('change', '#trf_season_year', function(){
											$('#DisplayValueyear').html($('#trf_season_year').val());
										});
										$(document).on('change', '#trf_serial', function(){
										$('#DisplayValueSerial').html($('#trf_serial').val());
									});
										
										
									})
								</script>

                                <?php
                            }

                            function test_request_form_submit() { //mj

                                include("admin/connection.php");
                                $user_id = $_SESSION['SESS_MEMBER_ID'];

                                if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                    $msg = "Form Already Submitted ";
                                    message($msg);
                                    return false;
                                endif;
                                $_SESSION['prevFormID'] = $_POST['user_from_id'];

                                $sample_req_code = $_POST['sample_req_code'];
                                $trf_no = 'TRF' . $_POST['sample_req_code'];
                                $trf_req_date = $_POST['trf_req_date'];
                                $trf_result_due_date = $_POST['trf_result_due_date'];
                                $entry_date = date("Y-m-d");

                                $order_id = $_POST['order_id'];
                                $package_code = $_POST['package_code'];
                               $test_lab = $_POST['test_lab'];
								

                                $trf_lab_code = $_POST['trf_result_lab_code'];
                                $trf_season = $_POST['trf_season'];
                                $trf_season_year = $_POST['trf_season_year'];
                                //$trf_file = $_POST['trf_file'];
								
								
								//$trf_serial = ReturnFieldValue ( "tbl_test_result_status", "[season]='$season' AND [season_year] = $season_year", "MAX(self_trf_no_serial)" );
								//$trf_season_serial = $trf_season_serial + 1;
								/*
                                $trf_season_serial = $_POST['trf_serial'];
								$test_trf_no = $trf_lab_code."-".$trf_season."-".$trf_season_year."-". $trf_season_serial;
								*/
                                  $orderid = $order_id;
                               


                               $trf_season = ReturnFieldValue("tbl_order","order_id=$orderid","ord_season");
                               $trf_season_year = ReturnFieldValue("tbl_order","order_id=$orderid","ord_season_year");
                             //   $trf_season_serial = ReturnFieldValue ( "tbl_test_result_status", "[season]='$trf_season' AND [season_year] = $trf_season_year", "MAX(isnull(trf_no_serial,0))" );


  $trf_season_serial = ReturnFieldValue ( "tbl_test_result_status tr, [tbl_testing_sample] ts ", "tr.sample_req_code=ts.sample_req_code AND  tr.[season]='$trf_season' AND tr.[season_year] = $trf_season_year  AND ts.[test_lab]='$test_lab'", "isnull(max(tr.trf_no_serial),0)" );

                                $trf_season_serial = $trf_season_serial + 1;
                            $test_trf_no = $trf_lab_code."-".$trf_season."-".$trf_season_year."-". $trf_season_serial;
                                
                                
							exit;	
								
							$trf_attachment = "";
							$trf_attachment_path = "";

							if (isset($_FILES['trf_file'])) {
								if ($_FILES["trf_file"]["error"] > 0) {
									$newName = "";
									$pathAndName = "";
									echo "Error: " . $_FILES["trf_file"]["error"]." - No Attachment Include.";
								} else {
									$file_name = $_FILES["trf_file"]["name"];
									$extension = pathinfo($file_name, PATHINFO_EXTENSION);
									//$newName =  'trf_'.uniqid($user_id). '.' .$extension;
                                        $newName= 'trf_'.$test_trf_no.'.' .$extension;
									$pathAndName = "upload_test/" . $newName;
									move_uploaded_file($_FILES["trf_file"]["tmp_name"],"upload_test/" . $newName);
								}
								$trf_attachment = $newName;
								$trf_attachment_path = $pathAndName;
							}
								
								
								
                                //Lab & Package Update
								//mojjammal
								
								
								$lab_update_time = date("Y-m-d h:i:s A");
								
								// TEST Request History Update
                                $SQL = "INSERT INTO tbl_test_request_history "
                                        . " SELECT * FROM tbl_test_request "
                                        . " WHERE order_id=$order_id";
                                odbc_exec($conn_db, $SQL);
								
                                $SQL = "UPDATE tbl_test_request"
                                        . " SET [package_code]='$package_code'"
                                        . ", [test_lab]='$test_lab'"
										. ", [status]='Sample in Lab'"
										. ", [update_time]='$lab_update_time'"
                                        . " WHERE order_id=$order_id ";
                                odbc_exec($conn_db, $SQL);

                                
                                /**
                                Sample Wise Test Lab update
                                Date: 15 April, 218
                                **/

                                $SQL = "UPDATE tbl_testing_sample"
                                        . " SET  [test_lab]='$test_lab'"
                                        . " WHERE sample_order_no='$sample_order_no' ";
                                odbc_exec($conn_db, $SQL);


                                $SQL = "
								INSERT INTO [tbl_test_result_status]
									   ([trf_no]
									   ,[trf_no_old]
									   ,[trf_no_serial]
									   ,[sample_req_code]
									   ,[trf_req_date]
									   ,[trf_result_due_date]
									   ,[user_id]
									   ,[entry_date]
									   ,[season]
									   ,[season_year]
									   ,[trf_file_name]
									   ,[trf_file_path]
									   )
								 VALUES
									   ('$test_trf_no'
										,'$trf_no'
										,$trf_season_serial
										,'$sample_req_code'
										,'$trf_req_date'
										,'$trf_result_due_date'
										,'$user_id'
										,'$entry_date'
										,'$trf_season'
										,$trf_season_year
										,'$trf_attachment'
										,'$trf_attachment_path'
										)";
								odbc_exec($conn_db, $SQL);

                                if (!odbc_error()) {
                                    odbc_commit($conn_db);
                                    echo '<script language="javascript">    alert("'.$test_trf_no.' Save Successfully.");   </script>';
                                } else
                                    odbc_rollback($conn_db);
                                odbc_close($conn_db);
                            }
							?>

							
							
							
							
							
							
							
							
<?php
function test_result_pending_list() { //mojjammal
?>
<div class="sidebar">
	<ul>
		<li><a href="home_testing.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home_testing.php?m=test_result_pending_list"><img alt="" src="images/search.png" title="Search"></a></li>		
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>TEST RESULT & PAYMENT UPDATE</h4>
			</div>
		</div>
		<div class="row-fluid">
			<form method="POST" action="home_testing.php" id="search_form_for_test" >
				<input type="hidden" name="sql" value="test_result_pending_list_search_result">
				<div class="col-sm-2"></div>
				<div class="col-sm-4">
					<div class="widget">
						<div class="widget-title">SEARCH CUSTOMER CRITERIA</div>
						<div class="padded">
							<div class="row-fluid">
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
									<label for="chk_season">SEASON</label>
								</div>
								<div class="col-sm-12">
									<select class="input-small" name="ord_season" >
										<option></option>
										<option value="SS">SS</option>
										<option value="AW">AW</option>
									</select>
									<select class="input-small" name="ord_season_year" >
										<option></option>
										<?php
										include('admin/connection.php');
										$rs = odbc_exec($conn_db, "SELECT distinct ord_season_year FROM tbl_order where ord_season_year is not null order by ord_season_year");
										while (odbc_fetch_row($rs)) {
										$ord_season_year = odbc_result($rs, "ord_season_year");
										echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
										}
										?>
									</select>
								</div>
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_cust_name" name="chk_cust_name" value="season" class="styled" type="checkbox">
									<label for="chk_cust_name">CUSTOMER NAME</label>
								</div>
								<div class="col-sm-12">
									<SELECT type="text" class="form-control" id="cust_name1" name="cust_code"><option></option>
										<?php
										$sql = "SELECT * FROM tbl_customer  Order by cust_name";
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
								</div>
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_cust_item_no" name="chk_cust_item_no" value="season" class="styled" type="checkbox">
									<label for="chk_cust_item_no">CUSTOMER ITEM NO</label>
								</div>
								<div class="col-sm-12">
									<input type="text" class="form-control" name="cust_item_no" id="cust_item_no" placeholder="CUSTOMER ITEM NO">
								</div>
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_cust_po_number" name="chk_cust_po_number" value="season" class="styled" type="checkbox">
									<label for="chk_cust_po_number">CUSTOMER PO NUMBER</label>
								</div>
								<div class="col-sm-12">
									<input type="text" class="form-control" name="cust_po_number" id="cust_po_number" placeholder="CUSTOMER PO NUMBER">
								</div>
							</div>
						</div>
						<div class="widget-title">
							<div class="pull-right"></div>
						</div>
					</div>
				</div>

				<div class="col-sm-4">
					<div class="widget">
						<div class="widget-title">SEARCH OTHER CRITERIA</div>
						<div class="padded">
							<div class="row-fluid">
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_cd_date" name="chk_cd_date" value="season" class="styled" type="checkbox">
									<label for="chk_cd_date">CD DATE</label>
								</div>
								<div class="col-sm-6">
									<input type="text" class="form-control datepicker" name="date_from" id="date_from" placeholder="FROM">
								</div>
								<div class="col-sm-6">
									<input type="text" class="form-control datepicker" name="date_to" id="date_to"  placeholder="TO">
								</div>
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_invoice_number" name="chk_invoice_number" value="season" class="styled" type="checkbox">
									<label for="chk_invoice_number">INVOICE NUMBER</label>
								</div>
								<div class="col-sm-12">
									<input type="text" class="form-control" name="invoice_number" id="invoice_number" placeholder="INVOICE NUMBER">
								</div>
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_request_code" name="chk_request_code" value="season" class="styled" type="checkbox">
									<label for="chk_request_code">REQUEST CODE</label>
								</div>
								<div class="col-sm-12">
									<input type="text" class="form-control" name="request_code" id="request_code" placeholder="REQUEST CODE">
								</div>
								<div class="col-sm-12 checkbox checkbox-info">
									<input id="chk_result_no" name="chk_result_no" value="season" class="styled" type="checkbox">
									<label for="chk_result_no">RESULT NO</label>
								</div>
								<div class="col-sm-12">
									<input type="text" class="form-control" name="result_no" id="result_no" placeholder="RESULT NO">
								</div>
							</div>
						</div>
						<div class="widget-title">
							<div class="pull-right"><button class="btn btn-primary" type="submit">Search</button></div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
<?php
}
?>

							
							<?php
                            function test_result_pending_list_search_result() { //mojjammal
							$condition = '';
                            if (isset($_POST['chk_season'])) {
                                $ord_season = $_POST['ord_season'];
                                $ord_season_year = $_POST['ord_season_year'];
                                $condition.=" AND tbl_order.ord_season='$ord_season' AND tbl_order.ord_season_year=$ord_season_year ";
                            }
                            if (isset($_POST['chk_cust_name'])) {
                                $cust_code = $_POST['cust_code'];
                                $condition.=" AND tbl_order.cust_code='$cust_code' ";
                            }
							if (isset($_POST['chk_cust_item_no'])) {
                                $cust_item_no = $_POST['cust_item_no'];
                                $condition.=" AND dbo.tbl_order.cust_item_no='$cust_item_no' ";
                            }
							if (isset($_POST['chk_cust_po_number'])) {
                                $cust_po_number = $_POST['cust_po_number'];
                                $condition.=" AND dbo.tbl_order.cust_po_no='$cust_po_number' ";
                            }
                            if (isset($_POST['chk_cd_date'])) {
                                $date_from = $_POST['date_from'];
                                $date_to = $_POST['date_to'];

                                $condition.=" AND tbl_order.cd_date BETWEEN '$date_from' AND '$date_to' ";
                            }
							if (isset($_POST['chk_invoice_number'])) {
                                $invoice_number = $_POST['invoice_number'];
                                $condition.=" AND dbo.tbl_test_result_status.invoice_no='$invoice_number' ";
                            }
							if (isset($_POST['chk_request_code'])) {
                                $request_code = $_POST['request_code'];
                                $condition.=" AND dbo.tbl_testing_sample.sample_req_code='$request_code' ";
                            }
							if (isset($_POST['chk_result_no'])) {
                                $result_no = $_POST['result_no'];
                                $condition.=" AND dbo.tbl_test_result_status.test_result_no='$result_no' ";
                            }
							//echo $condition;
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
                                                <h4>TEST RESULT & PAYMENT UPDATE</h4>
                                            </div>
                                        </div>
										
                                        <div class="row-fluid">
                                             <div id="table_details" class="col-sm-12">
                                                <div class="" id="result_for_release">
                                                </div>
                                                <form method="POST" action="home_testing.php" enctype="multipart/form-data"  role="form">
                                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                                                    <input type="hidden" name="sql" value="test_result_and_payment_form">

                                                    <div class="widget">

                                                        <div class="padded">

                                                            <div class="table-responsive">
                                                                <?php
                                                                include('admin/connection.php');

                                                                /* Get release order data from OM */
$sql = "SELECT
	dbo.tbl_test_request.sl,
	dbo.tbl_test_request.tr_id,
	dbo.tbl_test_request.order_id,
	dbo.tbl_test_request.status,
	dbo.tbl_test_request.user_id,
	dbo.tbl_test_request.tswd_date,
	dbo.tbl_test_request.tswd_remarks,
	dbo.tbl_test_request.update_time as reqest_date,
	dbo.tbl_order.cust_code,
	dbo.tbl_order.cust_name,
	dbo.tbl_order.ord_season,
	dbo.tbl_order.ord_season_year,
	dbo.tbl_order.cust_po_no,
	dbo.tbl_order.po_ref_no,
	dbo.tbl_order.cd_date,
	dbo.tbl_order.pd_date,
	dbo.tbl_order.cust_po_date,
	dbo.tbl_order.shop_order_no,
	dbo.tbl_order.Priority,
	dbo.tbl_order.cust_item_no,
	dbo.tbl_order.apex_sales_part,
	dbo.tbl_order.old_apex_aritcle,
	dbo.tbl_order.last,
	dbo.tbl_order.upper_leather_1,
	dbo.tbl_order.upper_leather_2,
	dbo.tbl_order.upper_leather_3,
	dbo.tbl_order.upper_leather_4, 
	dbo.tbl_order.upper_leather_5,
	dbo.tbl_order.socks,
	dbo.tbl_order.lining,
	dbo.tbl_order.lining2,
	dbo.tbl_order.outsole_article,
	dbo.tbl_order.apex_code,
	dbo.tbl_testing_zone.zone, 
	dbo.tbl_testing_zone.test_package,
	dbo.tbl_testing_lab.lab_code,
	dbo.tbl_testing_lab.lab_name,
	dbo.tbl_testing_lab.address,
	dbo.tbl_testing_lab.contact,
	dbo.tbl_testing_sample.sample_req_code,
	dbo.tbl_testing_sample.pd_start_date,
	dbo.tbl_testing_sample.pd_status,
	dbo.tbl_testing_sample.pd_complete_date,
	dbo.tbl_test_result_status.trf_no,
	dbo.tbl_test_result_status.trf_req_date,
	dbo.tbl_test_result_status.trf_result_due_date,
	dbo.tbl_test_result_status.status,
	dbo.tbl_test_result_status.test_result_no,
	dbo.tbl_test_result_status.invoice_no,
	dbo.tbl_test_result_status.payment_approval_status,
	tbl_test_result_status.result,
    tbl_test_result_status.trf_file_path,
	tbl_order.cd_date-45 abcd_date
FROM
	dbo.tbl_test_request
LEFT OUTER JOIN
	dbo.tbl_order ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
LEFT OUTER JOIN
	dbo.tbl_testing_zone  ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code 
LEFT OUTER JOIN
	dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code 
RIGHT OUTER JOIN
	dbo.tbl_testing_sample ON dbo.tbl_testing_sample.order_id = dbo.tbl_test_request.order_id
RIGHT OUTER JOIN
	dbo.tbl_test_result_status ON dbo.tbl_testing_sample.sample_req_code = dbo.tbl_test_result_status.sample_req_code  and(isnull(dbo.tbl_test_result_status.payment_approval_status,0) in(0))
WHERE
	dbo.tbl_order.order_status = 1 $condition ";

                                                                $rs2 = odbc_exec($conn_db, $sql);
                                                                $rs = odbc_exec($conn_db, $sql);

                                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                                                if (odbc_num_rows($rs2) > 0) {
                                                                    ?><a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>

                                                                    <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-4">
                                                                        <thead>
                                                                            <tr><th></th>
                                                                                <th>Request Code</th>
																				<th>Season</th>
																				<th>Customer</th>
                                                                                <th>Article</th>
                                                                                <th>Last</th>
                                                                                <th>UPPER 1</th>
                                                                                <th>Cust. Item</th>
                                                                                <th>Result No</th>
                                                                                <th>Test Result</th>
                                                                                <th>Invoice No</th>
																				<th>CD Date</th>
                                                                                <th>PD Date</th>
                                                                                <th style="background-color:#EEEEEE;">Sample Complete</th>
                                                                                <th>TRF No</th>
                                                                                <!--<th>PO No</th>
                                                                                <th> ABCDE </th>
                                                                                <th style="background-color:#EEEEEE;">Test Request Date</th>
                                                                                <th style="background-color:#EEEEEE;">Result Due Date</th>-->
                                                                                <th></th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            while (odbc_fetch_row($rs)) {

                                                                                $ord_season = odbc_result($rs, "ord_season");
																				$ord_season_year = odbc_result($rs, "ord_season_year");
																				$invoice_no = odbc_result($rs, "invoice_no");
																				$test_result_no = odbc_result($rs, "test_result_no");
																				$test_result = odbc_result($rs, "result");
																				
																				$sl = odbc_result($rs, "sl");
                                                                                $sample_req_code = odbc_result($rs, "sample_req_code");
                                                                                $order_id = odbc_result($rs, "order_id");
                                                                                $cust_name = odbc_result($rs, "apex_code");
                                                                                $cust_po_no = odbc_result($rs, "cust_po_no");
                                                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                                                $last = odbc_result($rs, "last");
                                                                                $cust_item_no = odbc_result($rs, "cust_item_no");
                                                                                $shop_order_no = odbc_result($rs, "shop_order_no");
                                                                                $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                                                $cd_date = odbc_result($rs, "cd_date");
                                                                                $pd_date = odbc_result($rs, "pd_date");
                                                                                $test_package = odbc_result($rs, "test_package");
                                                                                $cd_alt_pd_date = '';
                                                                                //$pd_date='2015-10-12';
                                                                                if ($pd_date == '') {
                                                                                    $cd_alt_pd_date = $cd_date;
                                                                                } else {
                                                                                    $cd_alt_pd_date = $pd_date;
                                                                                }
                                                                                $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
                                                                                $date = new DateTime($cd_alt_pd_date);
                                                                                $date->add(new DateInterval('P45D'));
                                                                                $abcde = $date->format('Y-m-d');

                                                                                $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

                                                                                $date_in_hend = '';
                                                                                $date1 = new DateTime();
                                                                                $date2 = new DateTime($abcde);
                                                                                $diff = $date1->diff($date2);
                                                                                if ($diff->y > 0) {
                                                                                    $date_in_hend.= $diff->y . " years, ";
                                                                                }
                                                                                if ($diff->m > 0) {
                                                                                    $date_in_hend.= $diff->m . " month, ";
                                                                                }
                                                                                if ($diff->d > 0) {
                                                                                    $date_in_hend.= $diff->d . " days ";
                                                                                }
                                                                                if ($date1 > $date2) {
                                                                                    $date_in_hend.= " over ";
                                                                                    $style = "label label-warning";
                                                                                } else {
                                                                                    $date_in_hend.= " left ";
                                                                                    $style = "label label-success";
                                                                                }

                                                                                $tswd_date = odbc_result($rs, "tswd_date");
                                                                                $tswd_remarks = odbc_result($rs, "tswd_remarks");
                                                                                $reqest_date = odbc_result($rs, "reqest_date");

                                                                                $pd_status = odbc_result($rs, "pd_status");
                                                                                $pd_start_date = odbc_result($rs, "pd_start_date");
                                                                                $pd_complete_date = odbc_result($rs, "pd_complete_date");

                                                                                $trf_no = odbc_result($rs, "trf_no");
                                                                                $trf_req_date = odbc_result($rs, "trf_req_date");
                                                                                $trf_file_path = odbc_result($rs, "trf_file_path");

                                                                                $trf_result_due_date = odbc_result($rs, "trf_result_due_date");
                                                                                ?>
                                                                                <tr><td><input type="checkbox" class="srcode" name="srcode[]" value="<?php echo $sample_req_code; ?>">
                                                                                <input type="hidden" name="order_id_<?php echo $sample_req_code; ?>" value="<?php echo $order_id; ?>"></td>
                                                                                    <td>
                                                                                        <a id="<?php echo $sample_req_code; ?>" class="btn tr_td_material_dtls btn-primary"><?php echo $sample_req_code; ?> <i class="fa fa-eye"></i></a>
                                                                                    </td>
                                                                                    <td><?php echo $ord_season.$ord_season_year; ?></td>
																					<td><?php echo $cust_name; ?></td>
                                                                                    <td><?php echo $apex_sales_part; ?></td>
                                                                                    <td><?php echo $last; ?></td>
                                                                                    <td><?php echo $upper_leather_1; ?></td>
                                                                                    <td><?php echo $cust_item_no; ?></td>
																					<td><?php
																					$test_result_file_path = '';
																					$test_result_file_path = ReturnFieldValue("tbl_test_result_status", "sample_req_code='$sample_req_code'", "file_path");
																					
																					echo '<a href="'.$test_result_file_path.'">'.$test_result_no.'</a>';
																					
																					?></td>
																					<td><?php echo $test_result; ?></td>
																					<td><?php
																					$test_result_inv_file_path = '';
																					$test_result_inv_file_path = ReturnFieldValue("tbl_test_result_status", "sample_req_code='$sample_req_code'", "inv_file_path");
																					
																					echo '<a href="'.$test_result_inv_file_path.'">'.$invoice_no.'</a>';

																					?></td>
                                                                                    <td><?php echo date("Y-m-d", strtotime($cd_date)); ?></td>
                                                                                    <td><?php echo ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date); ?></td>
                                                                                    <td style="background-color:#FFFFFF;"><?php echo date('Y-m-d', strtotime($pd_complete_date)); ?></td>
                                                                                    <?php if($trf_file_path==""){

                                                                                         echo '<td>'.$trf_no.'</td>';

                                                                                    }else{
                                                                                        echo '<td><a href="'.$trf_file_path.'">'.$trf_no.'</a></td>';


                                                                                    }
                                                                                    ?>
                                                                                    
                                                                                    <!--<td><?php //echo $cust_po_no; ?></td>
                                                                                    <td><?php //echo $abcde; ?></td>
                                                                                    <td style="background-color:#FFFFFF;"><?php //echo date("Y-m-d", strtotime($trf_req_date)); ?></td>
                                                                                    <td style="background-color:#FFFFFF;"><?php //echo date("Y-m-d", strtotime($trf_result_due_date)); ?></td>-->
                                                                                    <td> <a href="home_testing.php?m=<?php echo md5("test_result_entry_form"); ?>&id=<?php echo $sample_req_code; ?>" class="btn btn-primary"><i class="fa fa-arrow-right"></i></a></td>			
                                                                                </tr>
                                                                                <?php
                                                                            }
                                                                            ?>
                                                                        </tbody>
                                                                    </table>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>


                                            <div id="frm" class="col-md-3" style="display:none;" >
                                                <div class="widget">
                                                    <div class="widget-title"><button type="submit" class="btn btn-success pull-right" >Submit</button></div>
                                                    <div class="padded">

                                                        <div class="inbox">
                                                            <span class="label">Result No:</span> <br/>
                                                            <input type="text" name="test_result_no" id="test_result_no" class="form-control ">
                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Attach Result:</span> 
                                                            <div id="file_path"></div>
                                                            <br/>
                                                            <input type="file" name="file"  class="" /> 
                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Test Result:</span> 
                                                            <Select name="test_result" class="form-control " id="test_result">
                                                                <option value="Pass">Pass</option>
                                                                <option value="Need">Need</option>
                                                            </select>

                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Result Date: </span> <br/>
                                                            <input type="text" name="result_date" id="result_date" class="datepicker form-control "/>      

                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Invoice No:</span> <br/>
                                                            <input type="text" name="invoice_no" id="invoice_no" class="form-control " />


                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Attach Invoice:</span> 
                                                         <div id="invoice_file"></div>
                                                            <br/>
                                                            <input type="file" name="invoice_file" >
                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Invoice Value</span> <br/>
                                                            <input type="text" name="invoice_value" id="invoice_value" class="form-control" />
                                                        </div>
                                                        <div class="inbox">

                                                            <span class="label">Currency</span> <br/>

                                                            <Select name="inv_currency" class="form-control" id="inv_currency" >
                                                                <option value=""></option>
                                                                <option value="EUR">EUR</option>
                                                                <option value="USD">USD</option>
                                                                <option value="BDT">BDT</option>
                                                            </select>

                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Inv. Receive Date</span> <br/>
                                                            <input type="text" id="inv_rec_date" name="inv_rec_date" class="form-control datepicker"/>
                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Inv. Send Date</span> <br/>

                                                            <input type="text" id="inv_send_date" name="inv_send_date" class="form-control datepicker" />
                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Inv. Payment Date</span> <br/>

                                                            <input type="text" id="inv_payment_date" name="inv_payment_date" class="form-control datepicker" />
                                                        </div>
                                                        <div class="inbox">
                                                            <span class="label">Payment Approval Need:</span> 
                                                        <Select name="payment_status" class="form-control" id="payment_status">
                                                            <option value=""></option>
                                                            <option value="1">YES</option>
                                                            <option value="2">NO</option>
                                                        </select>
                                                    </div>
                                                </div>  

                                            </div>
                                        </div>
                                        </form> <!--Form close-->
                                    </div>
                                </div>
                                <div id="s_r_m_dtls" style="display:none">
                                    <div id="s_r_m_dtls_data"></div>
                                </div>



                                <script type="text/javascript">
                                    $(function () {


                                        $('body').on('click', '.tr_td_material_dtls', function () {
                                            var sample_req_code = $(this).attr("id");
                                            console.log(sample_req_code);
                                            $("#s_r_m_dtls").dialog({
                                                modal: true,
                                                width: "100%",
                                                position: ['center', 20],
                                                title: "Release Test Sample Rid: " + sample_req_code,
                                                open: function (event) {
                                                    $.ajax({
                                                        url: "include/testing/testing_dept_material_details.php",
                                                        type: "GET",
                                                        data: {sample_req_code: sample_req_code},
                                                        success: function (result) {
                                                            $("#s_r_m_dtls_data").html(result);
                                                        }
                                                    });

                                                }, buttons: {
                                                    Cancel: function () {
                                                        $(this).dialog("close");
                                                    }
                                                }
                                            });

                                        });



                                        $('.srcode').change(function() {
                                            if ($('.srcode:checked').length) {
                                                $("#table_details").switchClass( "col-md-12", "col-md-9", 1000, "easeInOutQuad" );
                                                $("#frm").show( 1000 );
                                                //$('#form_submit_btn').removeAttr('disabled');
                                                var sample_req_code=$(this).val();
                                                $.ajax({
                                                        url: "include/testing/testing_department.php",
                                                        type: "GET",
                                                        data: {token:"GET_test_result_status",sample_req_code: sample_req_code},
                                                        dataType:"json",
                                                        success: function (result) {
                                                            $("#test_result_no").val(result["test_result_no"]);
                                                            $("#test_result").val(result["test_result"]);
                                                            var result_date='';
                                                            if(result["result_date"].substring(0, 10)!='1970-01-01')
                                                                result_date=result["result_date"].substring(0, 10);


                                                            $("#result_date").val(result_date);
                                                            $("#invoice_no").val(result["invoice_no"]);
                                                            $("#inv_currency").val(result["inv_currency"]);

                                                            var inv_rec_date='';
                                                            if((result["inv_rec_date"].substring(0, 10)!='1970-01-01')){
                                                                inv_rec_date=result["inv_rec_date"].substring(0, 10);
                                                            }

                                                            $("#inv_rec_date").val(inv_rec_date);

                                                            var inv_send_date='';
                                                            if((result["inv_send_date"].substring(0, 10)!='1970-01-01')){
                                                                inv_send_date=result["inv_send_date"].substring(0, 10);
                                                            }

                                                            $("#inv_send_date").val(inv_send_date);

                                                            var inv_payment_date='';
                                                            if((result["inv_payment_date"].substring(0, 10)!='1970-01-01')){
                                                                inv_payment_date=result["inv_payment_date"].substring(0, 10);
                                                            }

                                                            $("#inv_payment_date").val(inv_payment_date);

                                                            $("#payment_status").val(result["payment_status"]);
															
															$("#invoice_value").val(result["invoice_value"]);


                                                            
                                                            if(result["inv_file_path"]!=''){
                                                              var inv_file_path='<a  target="_blank" href="'+result["inv_file_path"]+'">Invoice File</a>';  
                                                                $("#invoice_file").html(inv_file_path);
                                                            }


                                                            if(result["file_path"]!=''){
                                                              var file_path='<a  target="_blank" href="'+result["file_path"]+'">Result File</a>';  
                                                                $("#file_path").html(file_path);
                                                            }


                                                            
                                                            

                                                        }
                                                    });
    
                                                


                                            } else {
                                                //$('#form_submit_btn').attr('disabled', 'disabled');
                                                $("#frm").hide(1000);
                                                 $("#table_details").switchClass( "col-md-9", "col-md-12", 1000, "easeInOutQuad" );
                                            }
                                        });




                                    });
                                </script>
                                <?php
                            }


                               //abid 13 03 2018
function test_result_and_payment_form(){

include ("admin/connection.php");

$user_id = $_SESSION['SESS_MEMBER_ID'];

if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
    $msg = "Form Already Submitted ";
    message($msg);
    return false;
endif;

$_SESSION['prevFormID'] = $_POST['user_from_id'];

$test_result = $_POST['test_result'];
$result_date = $_POST['result_date'];
$invoice_no = $_POST['invoice_no'];
$invoice_value = $_POST['invoice_value'];

if ($invoice_value == '')
    {
    $invoice_value = 0;
    }

$test_result_no = $_POST['test_result_no'];
$inv_currency = $_POST['inv_currency'];
$inv_rec_date = $_POST["inv_rec_date"];
$inv_send_date = $_POST["inv_send_date"];
$inv_payment_date = $_POST["inv_payment_date"];
$entry_date = date("Y-m-d");
$entry_time = date("Y-m-d h:i:s A");
$update_time = date("Y-m-d h:i:s A");
$payment_status = $_POST["payment_status"];
$target_path = '';

$target_path = ReturnFieldValue("tbl_test_result_status", "test_result_no='$test_result_no'", "top 1 file_path");


if (isset($_FILES['file']) && $_FILES['file']['name'] != '')
    { // If File selected then the following operation will be happen.
    $_FILES['file']['name'];
  echo  $target_path = "test_result_attachment/" .  $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
    }

$inv_target_path = '';
$inv_target_path = ReturnFieldValue("tbl_test_result_status", "invoice_no='$invoice_no'", "top 1 inv_file_path");

if (isset($_FILES['invoice_file']) && $_FILES['invoice_file']['name'] != '')
    { // If File selected then the following operation will be happen.
    $_FILES['invoice_file']['name'];
  echo  $inv_target_path = "test_result_inv_attachment/" .$_FILES['invoice_file']['name'];
    move_uploaded_file($_FILES['invoice_file']['tmp_name'], $inv_target_path);
    }


foreach ($_POST["srcode"] as $key => $sample_req_code) {

            $order_id_testr = $_POST['order_id_'.$sample_req_code];


 $SQL = "UPDATE [tbl_test_result_status]
                                                                SET 
                                                                 result='$test_result'
                                                                ,result_date='$result_date'
                                                                ,invoice_no='$invoice_no'
                                                                ,invoice_value=$invoice_value
                                                                ,inv_currency='$inv_currency'
                                                                ,payment_approval_status='$payment_status'
                                                                ,payment_status='Not Paid'
                                                                ,inv_rec_date='$inv_rec_date'
                                                                ,inv_send_date='$inv_send_date'
                                                                ,inv_payment_date='$inv_payment_date'
                                                                ,file_path='$target_path'
                                                                ,test_result_no='$test_result_no'
                                                                ,inv_file_path='$inv_target_path'
                                                                ,update_by='$user_id'   
                                                                ,update_time='$update_time'
                                                        WHERE
                                                                sample_req_code='$sample_req_code'";



/*      $SQL = "UPDATE [tbl_test_result_status]
                SET 
                result='$test_result'
                ,result_date='$result_date'
                ,invoice_no='$invoice_no'
                ,invoice_value=$invoice_value
                ,inv_currency='$inv_currency'
                ,payment_status='$payment_status'
                ,inv_rec_date='$inv_rec_date'
                ,inv_send_date='$inv_send_date'
                ,inv_payment_date='$inv_payment_date'
                ,file_path='$target_path'
                ,test_result_no='$test_result_no'
                ,inv_file_path='$inv_target_path'
                ,update_by='$user_id'   
                ,update_time='$update_time'
                WHERE
                sample_req_code='$sample_req_code'";*/

        // ,update_time='$update_time'

        odbc_exec($conn_db, $SQL);
        $value = "";
        $lab_update_time = date("Y-m-d h:i:s A");


         $SQL = "UPDATE tbl_testing_sample  SET [status]='Report Completed.' WHERE sample_req_code='$sample_req_code' ";
    //    odbc_exec($conn_db, $SQL);

        // TEST Request History Update

        $SQL = "INSERT INTO tbl_test_request_history " . " SELECT * FROM tbl_test_request " . " WHERE order_id=$order_id_testr";
        odbc_exec($conn_db, $SQL);
        $SQL = "UPDATE tbl_test_request" . " SET [status]='Report Completed.'" . ", [update_time]='$lab_update_time'" . " WHERE order_id=$order_id_testr ";
        odbc_exec($conn_db, $SQL);

} // End foreach loop

if (!odbc_error())
    {
    odbc_commit($conn_db);
    echo '<script language="javascript">    alert("Operation Successfully Complete");   </script>';
    }
  else odbc_rollback($conn_db);
odbc_close($conn_db);
}

                            function test_result_entry_form($sample_req_code) { //mj


                                include("admin/connection.php");

                             $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                                                dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
                                                                dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                                                                dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year, dbo.tbl_testing_zone.zone, 
                                                                dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date,
                                                                trs.trf_no, trs.trf_req_date, trs.trf_result_due_date, trs.status	,  trs.result,	 payment_by, inv_rec_date,inv_send_date,  inv_payment_date, tbl_test_request.test_lab, tbl_test_request.package_code
                                          FROM         dbo.tbl_testing_zone 
                                                                                    RIGHT OUTER JOIN  dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code 
                                                                                    RIGHT OUTER JOIN  dbo.tbl_test_request 
                                                                                    LEFT OUTER JOIN   dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                                                                RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
                                                                RIGHT OUTER JOIN tbl_test_result_status trs ON tts.sample_req_code=trs.sample_req_code 

                                          WHERE     (dbo.tbl_order.order_status = 1 AND trs.sample_req_code='$sample_req_code' )";
                                $rs = odbc_exec($conn_db, $sql);

                                $cd_date = odbc_result($rs, "cd_date");
                                $pd_date = odbc_result($rs, "pd_date");
                                $order_id = odbc_result($rs, "order_id");
								$order_id_testr = odbc_result($rs, "order_id");
                                $zone = odbc_result($rs, "zone");
                                $result=odbc_result($rs, "result");
//$pd_date='2015-10-12';
                                if ($pd_date == '') {
                                    $cd_alt_pd_date = $cd_date;
                                } else {
                                    $cd_alt_pd_date = $pd_date;
                                }
                                $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
                                $date = new DateTime($cd_alt_pd_date);
                                $date->add(new DateInterval('P45D'));
                                $abcde = $date->format('Y-m-d');

                                $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

                                $date_in_hend = '';
                                $date1 = new DateTime();
                                $date2 = new DateTime($abcde);
                                $diff = $date1->diff($date2);
                                if ($diff->y > 0) {
                                    $date_in_hend.= $diff->y . " years, ";
                                }
                                if ($diff->m > 0) {
                                    $date_in_hend.= $diff->m . " month, ";
                                }
                                if ($diff->d > 0) {
                                    $date_in_hend.= $diff->d . " days ";
                                }
                                if ($date1 > $date2) {
                                    $date_in_hend.= " over ";
                                    $style = "label label-warning";
                                } else {
                                    $date_in_hend.= " left ";
                                    $style = "label label-success";
                                }

                                $trf_no = odbc_result($rs, "trf_no");
                                $trf_req_date = odbc_result($rs, "trf_req_date");
                                $trf_result_due_date = odbc_result($rs, "trf_result_due_date");
                                ?>
                                <form method="POST" action="home_testing.php" enctype="multipart/form-data"  role="form" >
                                    <input type="hidden" name="sql" value="test_result_form_submit">
                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]); ?>">
									<input type="hidden" name="order_id_testr" value="<?php echo $order_id_testr; ?>">
                                    <div class="sidebar">
                                        <ul>
                                            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                            <!-- <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li> -->
                                            <button type="submit" id="submit" value="Save">
                                                <li><a ><i class="fa fa-save fa-2x"></i></a></li>
                                            </button>
                                        </ul>
                                    </div>

                                    <div class="main-area">
                                        <div class="table-content">
                                            <div class="headerbar">
                                                <div style="padding:1px;">
                                                    <h4>TEST REQUEST FORM [TEST REQUEST : <?php echo $trf_no; ?>]</h4>
                                                </div>
                                            </div>
                                            <div class="row-fluid">
                                                <div class="col-md-3" id="part_info">
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            ORDER INFORMATION 
                                                        </div>
                                                        <div class="padded ">
                                                            <table class="table table-condensed">
                                                                <tr>
                                                                    <th>REQUEST ID</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"><?php echo odbc_result($rs, "ord_season") . odbc_result($rs, "ord_season_year") . "/" . odbc_result($rs, "order_id") . "/" . $sample_req_code; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Order ID</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> &#09;<input type="hidden" name="order_id" value="<?php echo $order_id = odbc_result($rs, "order_id"); ?>"> <?php echo odbc_result($rs, "order_id"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>SHOP ORDER NO.</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> &#09;<?php echo odbc_result($rs, "shop_order_no"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>CUSTOMER</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> &#09; <?php echo odbc_result($rs, "apex_code"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>CD Date</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> &#09;<?php echo date("Y-m-d", strtotime(odbc_result($rs, "cd_date"))); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>PD Date</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> &#09;<?php
                                                                        if (odbc_result($rs, "pd_date") <> "") {
                                                                            echo date("Y-m-d", strtotime(odbc_result($rs, "pd_date")));
                                                                        }
                                                                        ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>ABCDE</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> &#09;<?php echo $abcde; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Status</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> &#09;<?php echo $date_in_hend; ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>ARTICLE</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> <?php echo odbc_result($rs, "apex_sales_part"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>LAST</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> <?php echo odbc_result($rs, "last"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>SOCKS</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> <?php echo odbc_result($rs, "socks"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>OUTSOLE</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> <?php echo odbc_result($rs, "outsole_article"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>LINING</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> <?php echo odbc_result($rs, "lining"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>LINING 2</th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="padding-left:30px;"> <?php echo odbc_result($rs, "lining2"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <th colspan=2 text-align="center">UPPER MATERIAL</th>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">1</span> <?php echo odbc_result($rs, "upper_leather_1"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">2</span> <?php echo odbc_result($rs, "upper_leather_2"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">3</span> <?php echo odbc_result($rs, "upper_leather_3"); ?> </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="badge">4</span><?php echo odbc_result($rs, "upper_leather_4"); ?> </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="badge">5</span> <?php echo odbc_result($rs, "upper_leather_5"); ?> </td>
                                                                </tr>

                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-9" id="part_dtls">
                                                    <div class="widget">
                                                        <div class="widget-title">

                                                            <table width=100%>
                                                                <tr>
                                                                    <td><div id="coll" class="btn btn-default" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div></td>
                                                                    <td>
                                                                        

                                                                        <input type="hidden" name="test_trf_no" value="<?PHP echo $trf_no; ?>">
                                                                        <input type="hidden" name="sample_req_code" value="<?PHP echo $sample_req_code; ?>">
                                                                        <span class="label label-default" >Test Package:</span> <br/>
                                                                        <?php echo odbc_result($rs, "package_code") ?>
                                                                    </td>
                                                                    <td>
                                                                        <span class="label label-default" >LAB:</span> <br/>
                                                                        <?php echo odbc_result($rs, "test_lab") ?>
                                                                    </td>
                                                                    <td>
                                                                        <span class="label label-default" >Request Date:</span> <br/>
                                                                        <?php echo (odbc_result($rs, "trf_req_date") == "" ? "" : date("Y-M-d", strtotime(odbc_result($rs, "trf_req_date")))); ?>
                                                                    </td>
                                                                    <td>
                                                                        <span class="label label-default" >Result Due Date:</span> <br/>
                                                                        <?php echo (odbc_result($rs, "trf_result_due_date") == "" ? "" : date("Y-M-d", strtotime(odbc_result($rs, "trf_result_due_date")))); ?>
                                                                    </td>

                                                                    <td>
                                                                        <span class="label label-default" >Payment By:</span> <br/>
                                                                        <?php echo $payment_by = odbc_result($rs, "payment_by"); ?>
                                                                    </td>
                                                                </tr>
                                                            </table>

                                                        </div>

                                                        <?php
                                                        //$sql = "SELECT * FROM tbl_test_result_status Where trf_no='$trf_no'";
                                                        $sql = "SELECT * FROM tbl_test_result_status Where sample_req_code='$sample_req_code'";

                                                        $r = odbc_exec($conn_db, $sql);
                                                        ?>

                                                        <div class="row-fluid">

                                                            <div class="<?php
                                                            if (odbc_result($r, "result") == "Pass") {
                                                                echo "col-sm-6 col-sm-offset-3";
                                                            } else {
                                                                echo "col-sm-3";
                                                            }
                                                            ?> box_part widget">
                                                                <div class="inbox">
                                                                    <span class="label">Result No:</span> <br/>
                                                                    <input type="text" name="test_result_no" class="form-control " value="<?php echo odbc_result($r, 'test_result_no'); ?>" >
                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Attach Result:</span> 
                                                                    <?php
                                                                    $file_path = odbc_result($r, 'file_path');
                                                                    if ($file_path != '') {
                                                                        echo '<a  target="_blank" href="' . $file_path . '">Result File</a>';
                                                                    }
                                                                    ?>
                                                                    <br/>
                                                                    <input type="file" name="file"  class="" />	
                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Test Result:</span> 
                                                                    <Select name="test_result" class="form-control " id="test_result">
                                                                        <option value="Pass" <?php
                                                                        if (odbc_result($r, "result") == "Pass") {
                                                                            echo "selected";
                                                                        }
                                                                        ?> >Pass</option>
                                                                        <option value="Fail" <?php
                                                                        if (odbc_result($r, "result") == "Fail") {
                                                                            echo "selected";
                                                                        }
                                                                        ?>>Fail</option>
                                                                        <option value="Need" <?php
                                                                        if (odbc_result($r, "result") == "Need") {
                                                                            echo "selected";
                                                                        }
                                                                        ?>>Need</option>
                                                                    </select>

                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Result Date: </span> <br/>
                                                                    <input type="text" name="result_date" class="datepicker form-control "   value="<?php
                                                                    if (odbc_result($r, 'result_date') != '') {
                                                                        echo date('Y-m-d', strtotime(odbc_result($r, 'result_date')));
                                                                    }
                                                                    ?>" />		

                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Invoice No:</span> <br/>
                                                                    <input type="text" name="invoice_no" id="invoice_no" class="form-control "  value="<?php echo odbc_result($r, 'invoice_no'); ?>" />


                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Attach Invoice:</span> 
                                                                    <?php
                                                                    $inv_file_path = odbc_result($r, 'inv_file_path');
                                                                    if ($inv_file_path != '') {
                                                                        echo '<a target="_blank" href="' . $inv_file_path . '">Invoice File</a>';
                                                                    }
                                                                    ?>
                                                                    <br/>
                                                                    <input type="file" name="invoice_file" >
                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Invoice Value</span> <br/>
                                                                    <input type="text" name="invoice_value" class="form-control" id="invoice_value"  value="<?php echo odbc_result($r, 'invoice_value'); ?>" />
                                                                </div>
                                                                <div class="inbox">

                                                                    <span class="label">Currency</span> <br/>

                                                                    <Select name="inv_currency" class="form-control" id="inv_currency" >
																		<option value=""></option>
                                                                        <option value="EUR" <?php
                                                                        if (odbc_result($r, "result") == "EUR") {
                                                                            echo "selected";
                                                                        }
                                                                        ?> >EUR</option>
                                                                        <option value="USD" <?php
                                                                        if (odbc_result($r, "result") == "USD") {
                                                                            echo "selected";
                                                                        }
                                                                        ?>>USD</option>
                                                                        <option value="BDT" <?php
                                                                        if (odbc_result($r, "result") == "BDT") {
                                                                            echo "selected";
                                                                        }
                                                                        ?>>BDT</option>
                                                                    </select>

                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Inv. Receive Date</span> <br/>
                                                                    <input type="text" id="inv_rec_date" name="inv_rec_date"  class="form-control datepicker"  value="<?php
                                                                    if ((odbc_result($r, 'inv_rec_date') != '') && (odbc_result($r, 'inv_rec_date') > '1970-01-01')) {
                                                                        echo date('Y-m-d', strtotime(odbc_result($r, 'inv_rec_date')));
                                                                    }
                                                                    ?>"/>
                                                                </div>
                                                                <div class="inbox">
                                                                    <span class="label">Inv. Send Date</span> <br/>

                                                                    <input type="text" id="inv_send_date" name="inv_send_date" class="form-control datepicker"  value="<?php
                                                                    if ((odbc_result($r, 'inv_send_date') != '') && (odbc_result($r, 'inv_send_date') > '1970-01-01')) {
                                                                        echo date('Y-m-d', strtotime(odbc_result($r, 'inv_send_date')));
                                                                    }
                                                                    ?>"/>
                                                                </div>
                                                                <div class="inbox">
                                                                   
                                                                    
                                                                </div>
                                                                <div class="inbox">
                                                                    <!-- <span class="label">Inv. Payment Date</span> <br/> -->
 
                                                                    <input type="hidden" id="inv_payment_date" name="inv_payment_date" class="form-control datepicker"  value="<?php
                                                                    if ((odbc_result($r, 'inv_payment_date') != '') && (odbc_result($r, 'inv_payment_date') > '1970-01-01')) {
                                                                        echo date('Y-m-d', strtotime(odbc_result($r, 'inv_payment_date')));
                                                                    }
                                                                    ?>"/>

                                                                    <span class="label">Payment Approval Need:</span> 


                                                                    <!--<input type="radio" name="payment_status" checked value="Not Paid" >No 
                                                                    <input type="radio" name="payment_status" <?php //if (isset($payment_by) && $payment_by == "Customer" && odbc_result($r, "payment_approval_status") == "") echo "checked"; ?>  value="Paid">Yes 
                                                                    <br/>
																	<button id="SendButton" type="button" class="btn btn-primary btn-sm" name="SendButton" ><i class="fa fa-send"></i></button>-->
                                                                    <Select name="payment_status" class="form-control" >
                                                                    <option value=""></option>
                                                                    <option value="1" <?php if (odbc_result($r, "payment_approval_status") == 1) { echo "selected"; } ?> >YES</option>
                                                                    <option value="2" <?php if (odbc_result($r, "payment_approval_status") == 2) { echo "selected"; } ?>>NO</option>
                                                                    </select>
                                                                </div>
                                                            </div>	

                                                            <div class="col-sm-9 "  id="result_parameter" style="<?php
                                                            if (odbc_result($r, "result") == "Pass") {
                                                                echo "display:none; margin-top:10px;";
                                                            }
                                                            ?>" 
                                                                 >
                                                                <div class="my-box col-sm-12 table-responsive" id="my-box" style="height:200px; overflow:auto; ">
                                                                    <table id="table_dynamic" class="table table-fixed table-condensed table-bordered table-hover"  >
                                                                        <thead>
                                                                            <tr>
                                                                                    <!-- <th>MATERIAL</th><th>ITEM</th><th>TEST</th><th>METHOD</th><th>LIMIT</th><th>Result</th><th></th> -->
                                                                                <th>MATERIAL</th><th>TEST </th><th>METHOD</th><th>LIMIT</th><th>RESULT</th><th>REMARKS</th><th></th>
                                                                            </tr>

                                                                            <?php
                                                                            $trid = 100;
                                                                            if (odbc_result($r, "result") == "Fail") {

                                                                                $dtlQry = "SELECT * FROM [tbl_test_result_details] where trf_no='$trf_no'";
                                                                                $rd = odbc_exec($conn_db, $dtlQry);
                                                                                while (odbc_fetch_row($rd)) {


                                                                                    echo '<tr id="' . $trid . '"><td><input type="hidden" class="test_dup" name="sl[]" value="' . $trid . '"/>';
                                                                                    echo '<input type="hidden" name="material[]" value="' . odbc_result($rd, "MATERIAL") . '"/>' . odbc_result($rd, "MATERIAL") . '</td>';

                                                                                    echo'<td><input type="hidden" name="test[]" value="' . odbc_result($rd, "test_name") . '"/>' . odbc_result($rd, "test_name") . '</td>';
                                                                                    echo'<td><input type="hidden" name="method[]" value="' . odbc_result($rd, "method") . '"/>' . odbc_result($rd, "method") . '</td>';
                                                                                    echo'<td><input type="hidden" name="limit[]" value="' . odbc_result($rd, "limit") . '"/>' . odbc_result($rd, "limit") . '</td>';
                                                                                    echo'<td><input type="hidden" name="result_test_wise[]" value="' . odbc_result($rd, "result_test_wise") . '"/>' . odbc_result($rd, "result_test_wise") . '</td>';
                                                                                    echo'<td><input type="hidden" name="remarks[]" value="' . odbc_result($rd, "remarks") . '"/>' . odbc_result($rd, "remarks") . '</td>';
                                                                                    echo'<td><i class="deleteButton fa fa-close"><i/></td></tr>';
                                                                                }
                                                                            }
                                                                            ?>

                                                                        </thead>
                                                                        <tbody>
                                                                            <tr id="trid_0">
                                                                            <tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class="col-sm-12">
                                                                    <table class="table">
                                                                        <tr>
                                                                            <td>
                                                                                <span class="label label-primary">Material</span><br/>
                                                                                <?php
                                                                                $query_string = " select ORDER_ID, MATERIAL, MATERIALDESC, SUPPLIER from	  dbo.tbl_test_request_material where order_id=$order_id group by ORDER_ID, MATERIAL, MATERIALDESC, SUPPLIER";
                                                                                $mrs = odbc_exec($conn_db, $query_string);
                                                                                echo '<select class="form-control" id="material">';
                                                                                echo '<option value=""></option>';
                                                                                while (odbc_fetch_row($mrs)) {
                                                                                    $MATERIAL = odbc_result($mrs, "MATERIAL");
                                                                                    $MATERIALDESC = odbc_result($mrs, "MATERIALDESC");
                                                                                    $SUPPLIER = odbc_result($mrs, "SUPPLIER");
                                                                                    ECHO '<option VALUE="' . $MATERIAL . '">' . $MATERIALDESC . ' [' . $SUPPLIER . ']</option>';
                                                                                }
                                                                                ?>
                                                                                </select>
                                                                            </td>
                                                                            <td>
                                                                                <span class="label label-primary">TEST</span><br/>
                                                                                <select id="test" type="text" class=" form-control" placeholder="TEST">
                                                                                    <?php
                                                                                    $sql = "SELECT DISTINCT test_name FROM [tbl_testing_fail_parameter]";
                                                                                    $rs = odbc_exec($conn_db, $sql);
                                                                                    echo '<option value=""></option>';
                                                                                    while (odbc_fetch_row($rs)) {
                                                                                        echo '<option value="' . odbc_result($rs, "test_name") . '">' . odbc_result($rs, "test_name") . '</option>';
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </td>
                                                                            <td>
                                                                                <span class="label label-primary">METHOD</span><br/> <span id="method" ></span>
                                                                                <input id="h_method" type="hidden" class=" form-control" placeholder="Article" />
                                                                            </td>
                                                                            <td><span class="label label-primary">LIMIT</span><br/><!--<span id="limit" ></span>-->
                                                                                <input id="h_limit" type="text" class=" form-control" placeholder="Limit" />
                                                                                <input type="hidden" name="h_sl" id="sl">
                                                                            </td>
                                                                            <td>
                                                                                <span class="label label-primary">RESULT</span><br/>
                                                                                <input type="text" name="test_wise_result" id="test_wise_result" class=" form-control" />    
                                                                            </td>
                                                                            <td>
                                                                                <span class="label label-primary">Remarks</span><br/>

                                                                                <select id="remarks">
                                                                                    <option value="Advice For Retest">Advice For Retest</option>
                                                                                    <option value="Accept By Customer">Accept By Customer</option>
                                                                                </select>
                                                                            </td>
                                                                            <td>
                                                                                <button id="addButton" type="button" class="btn btn-primary btn-sm" ><i class="fa fa-plus"></i></button>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>			
                                                        </div>
                                                    </div>
                                                </div>	
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            </form>

                            <script type="text/javascript">

                                $(function () {

                                    //$("#result_parameter").fadeOut();

                                    $(".inbox").addClass("col-sm-12");

                                    $("body").on("change", "#test_result", function () {
                                        var test_result = $(this).val();
                                        if (test_result == "Fail") {
                                            $("#result_parameter").fadeIn();
                                            $(".box_part").removeClass("col-sm-6 col-sm-offset-3");
                                            $(".box_part").addClass("col-sm-3");


                                        } else {
                                            $("#result_parameter").fadeOut();
                                            $(".box_part").addClass("col-sm-6 col-sm-offset-3");
                                            $(".box_part").removeClass("col-sm-3");

                                        }
                                    });

                                    $("body").on("change", "#item", function () {
                                        var item = $(this).val();
                                        $("#test").html("");
                                        $.ajax({
                                            url: "include/testing/ajax_test_list.php",
                                            type: "GET",
                                            data: {item: item, token: "get_test"},
                                            success: function (data) {
                                                $("#test").append(data);
                                            }
                                        });
                                    }); //end item


                                    $("body").on("change", "#test", function () {
                                        var test = $(this).val();
                                        var item = $("#item").val();
                                        console.log(test);

                                        $.ajax({
                                            url: "include/testing/ajax_test_list.php",
                                            type: "GET",
                                            beforeSend: function () {
                                                $("#addButton").prop('disabled', true);
                                            },
                                            /*data:{item:item, test:test, token:"get_method_limit"},*/
                                            data: {test: test, token: "get_method_limit"},
                                            dataType: "json",
                                            success: function (dtl_data) {

                                                $("#method").html(dtl_data.method);
                                                $("#h_method").val(dtl_data.method);
                                                $("#limit").html(dtl_data.limit);
                                                $("#h_limit").val(dtl_data.limit);
                                                $("#sl").val(dtl_data.sl);

                                                $("#addButton").prop('disabled', false);

                                            }
                                        });
                                    }); //end item

                                    function clear_text() {
                                        $("#method").html("");
                                        $("#h_method").val("");
                                        $("#limit").html("");
                                        $("#h_limit").val("");
                                        $("#sl").val("");
                                        $("#addButton").prop('disabled', true);

                                    }


                                    var trid = 10;

                                    $("#addButton").click(function () {

                                        //var item = $("#item").val();
                                        var sl = $("#sl").val();
                                        var method = $("#h_method").val();
                                        var limit = $("#h_limit").val();
                                        var material = $("#material").val();

                                        var test_wise_result = $("#test_wise_result").val();
                                        var remarks = $("#remarks").val();
                                        var r = "0";

                                        /*if(item==''){
                                         alert("Sorry!!! Please Select Item.");
                                         $("#item").focus();
                                         return;
                                         }*/
                                        var test = $("#test").val();
                                        if (test == '') {
                                            alert("Sorry!!! Please Select Item.");
                                            $("#test").focus();
                                            return;
                                        }


                                        if (test_wise_result == '') {
                                            alert("Sorry!!! Result Field is blank.");
                                            $("#test_wise_result").focus();
                                            return;
                                        }

                                        /* 	$(".test_dup").each(function(){
                                         var chk_med=$(this).val();
                                         if(sl==chk_med){
                                         alert("Sorry!!! This Test already added into list...");
                                         r="1";
                                         return;
                                         }
                                         });
                                         if(r=="1"){
                                         return;
                                         }
                                         */

                                        var new_row;
                                        new_row = '<tr id="' + trid + '"><td><input type="hidden" class="test_dup" name="sl[]" value="' + sl + '"/>';
                                        new_row += '<input type="hidden" name="material[]" value="' + material + '"/>' + material + '</td>';

                                        new_row += '<td><input type="hidden" name="test[]" value="' + test + '"/>' + test + '</td>';
                                        new_row += '<td><input type="hidden" name="method[]" value="' + method + '"/>' + method + '</td>';
                                        new_row += '<td><input type="hidden" name="limit[]" value="' + limit + '"/>' + limit + '</td>';
                                        new_row += '<td><input type="hidden" name="result_test_wise[]" value="' + test_wise_result + '"/>' + test_wise_result + '</td>';
                                        new_row += '<td><input type="hidden" name="remarks[]" value="' + remarks + '"/>' + remarks + '</td>';
                                        new_row += '<td><i class="deleteButton fa fa-close"><i/></td></tr>';


                                        $("#table_dynamic").append(new_row);
                                        clear_text();

                                        $("#test").focus();


                                        trid++;

                                    });





                                    function Remove_all_row() {
                                        $('.deleteButton').each(function () {
                                            $(this).closest('tr').remove();
                                        });

                                    }

                                    $('body').on("click", ".deleteButton", function (e) {
                                        var target = e.target;
                                        $(target).closest('tr').remove();
                                        //total_cal();


                                    });
									
									
									$("#invoice_no").on("change",function(){
										if($(this).val()!=''){
											$("#invoice_value").attr("required", true);
											$("#inv_rec_date").attr("required", true);
											$("#inv_send_date").attr("required", true);
											$("#inv_currency").attr("required", true);
											
											
										}else{
											$("#invoice_value").attr("required", false);
											$("#inv_rec_date").attr("required", false);
											$("#inv_send_date").attr("required", false);
											$("#inv_currency").attr("required", false);
										}
									})




                                });

                            </script>



                            <?php
                        }

                    function test_result_form_submit() {//mj
                    							
                            $order_id_testr = $_POST['order_id_testr'];

                            include("admin/connection.php");
                            $user_id = $_SESSION['SESS_MEMBER_ID'];

                            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                            $msg = "Form Already Submitted ";
                            message($msg);
                            return false;
                            endif;
                            $_SESSION['prevFormID'] = $_POST['user_from_id'];

                            $sample_req_code = $_POST['sample_req_code'];
                            $trf_no = $_POST['test_trf_no'];
                            $trf_no_old = 'TRF' . $_POST['sample_req_code'];
                            $test_result = $_POST['test_result'];
                            $result_date = $_POST['result_date'];
                            $invoice_no = $_POST['invoice_no'];
                            $invoice_value = $_POST['invoice_value'];
                            if ($invoice_value == '') {
                            $invoice_value = 0;
                            }
                            $test_result_no = $_POST['test_result_no'];
                            $inv_currency = $_POST['inv_currency'];

                            $inv_rec_date = $_POST["inv_rec_date"];
                            $inv_send_date = $_POST["inv_send_date"];
                            $inv_payment_date = $_POST["inv_payment_date"];



                            $entry_date = date("Y-m-d");
                            $entry_time = date("Y-m-d h:i:s A");
                            $update_time = date("Y-m-d h:i:s A");
                            $payment_status = $_POST["payment_status"];

                            $target_path = '';
                            $target_path = ReturnFieldValue("tbl_test_result_status", "sample_req_code='$sample_req_code'", "file_path");
                            if (isset($_FILES['file']) && $_FILES['file']['name'] != '') { // If File selected then the following operation will be happen.
                            $_FILES['file']['name'];
                            $target_path = "test_result_attachment/" . $_FILES['file']['name'];
                            move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                            }

                            $inv_target_path = '';
                            $inv_target_path = ReturnFieldValue("tbl_test_result_status", "sample_req_code='$sample_req_code'", "inv_file_path");
                            if (isset($_FILES['invoice_file']) && $_FILES['invoice_file']['name'] != '') { // If File selected then the following operation will be happen.
                            $_FILES['invoice_file']['name'];
                            $inv_target_path = "test_result_inv_attachment/" . $_FILES['invoice_file']['name'];
                            move_uploaded_file($_FILES['invoice_file']['tmp_name'], $inv_target_path);
                            }
                            $SQL = "UPDATE [tbl_test_result_status]
                                                            SET 
                                                             result='$test_result'
                                                            ,result_date='$result_date'
                                                            ,invoice_no='$invoice_no'
                                                            ,invoice_value=$invoice_value
                                                            ,inv_currency='$inv_currency'
                                                            ,payment_approval_status='$payment_status'
                                                            ,payment_status='Not Paid'
                                                            ,inv_rec_date='$inv_rec_date'
                                                            ,inv_send_date='$inv_send_date'
                                                            ,inv_payment_date='$inv_payment_date'
                                                            ,file_path='$target_path'
                                                            ,test_result_no='$test_result_no'
                                                            ,inv_file_path='$inv_target_path'
                                                            ,update_by='$user_id'	
                                                            ,update_time='$update_time'
                                                    WHERE
                                                            sample_req_code='$sample_req_code'";

                            //,update_time='$update_time'
                            odbc_exec($conn_db, $SQL);

                            $value = "";
                            // Delete Previous Data
                            odbc_exec($conn_db, "DELETE FROM [tbl_test_result_details] WHERE trf_no='$trf_no'");
                            					

                            if ($test_result == 'Fail') {
                            if (isset($_POST["sl"])) {

                                $sl = $_POST["sl"];

                                foreach ($sl as $key => $val) {

                                    $t_sl = $val;
                                    $material = $_POST['material'][$key];
                                    //	$item=$_POST['item'][$key];
                                    $test = $_POST['test'][$key];
                                    $method = $_POST['method'][$key];
                                    $limit = $_POST['limit'][$key];
                                    $result_test_wise = $_POST['result_test_wise'][$key];
                                    $remarks = $_POST['remarks'][$key];

                                    $value.="('$trf_no', '$sample_req_code',$t_sl,'$material','$test','$method','$limit','$result_test_wise','$remarks','$user_id','$entry_date','$entry_time','$trf_no_old') ,";
                                }
                            }
                            $value = rtrim($value, " ,");



                            //History Table Update
                            $qry = "INSERT INTO tbl_test_result_details_history(sl,[trf_no]
                                                        ,[sample_req_code]
                                                        ,[t_sl]
                                                        ,[MATERIAL]
                                                        ,[test_name]
                                                        ,[method]
                                                        ,[limit]
                                                        ,[result_test_wise]
                                                        ,[remarks]
                                                        ,[user_id]
                                                        ,[entry_date]
                                                        ,[entry_time]
                            							,[trf_no_old])
                                                        SELECT sl, [trf_no]
                                                        ,[sample_req_code]
                                                        ,[t_sl]
                                                        ,[MATERIAL]
                                                        ,[test_name]
                                                        ,[method]
                                                        ,[limit]
                                                        ,[result_test_wise]
                                                        ,[remarks]
                                                        ,[user_id]
                                                        ,[entry_date]
                                                        ,[entry_time]
                            							,[trf_no_old]
                                                        FROM
                                                        [tbl_test_result_details]
                                                        WHERE
                                                        sample_req_code='$sample_req_code' ";
                            odbc_exec($conn_db, $qry);

                            $SQL = "INSERT INTO [tbl_test_result_details]
                                                                ([trf_no]
                                                                ,[sample_req_code]
                                                                ,[t_sl]
                                                                ,[MATERIAL]
                                                                ,[test_name]
                                                                ,[method]
                                                                ,[limit]
                                                                ,[result_test_wise]
                                                                ,[remarks]
                                                                ,[user_id]
                                                                ,[entry_date]
                                                                ,[entry_time]
                            									,[trf_no_old])
                                                          VALUES
                                                          $value ";

                            odbc_exec($conn_db, $SQL);
                            }

                            //mojjammal
                            if ($test_result == 'Fail') {
                            $lab_update_time = date("Y-m-d h:i:s A");
                            // TEST Request History Update
                            $SQL = "INSERT INTO tbl_test_request_history "
                                    . " SELECT * FROM tbl_test_request "
                                    . " WHERE order_id=$order_id_testr";
                            odbc_exec($conn_db, $SQL);

                            $SQL = "UPDATE tbl_test_request"
                            . " SET [status]='Report Completed.'"
                            		. ", [update_time]='$lab_update_time'"
                                    . " WHERE order_id=$order_id_testr ";
                            odbc_exec($conn_db, $SQL);
                            // TEST Request History Update
                            /* $SQL = "INSERT INTO tbl_test_request_history "
                                    . " SELECT * FROM tbl_test_request "
                                    . " WHERE order_id=$order_id_testr";
                            odbc_exec($conn_db, $SQL); */

                            $Q="UPDATE tbl_testing_sample SET [status]='Report Completed.' WHERE sample_req_code='$sample_req_code'";
                            odbc_exec($conn_db, $Q);

                            } else {
                            $lab_update_time = date("Y-m-d h:i:s A");
                            // TEST Request History Update
                            $SQL = "INSERT INTO tbl_test_request_history "
                                    . " SELECT * FROM tbl_test_request "
                                    . " WHERE order_id=$order_id_testr";
                            odbc_exec($conn_db, $SQL);

                            $SQL = "UPDATE tbl_test_request"
                                    . " SET [status]='Report Completed.'"
                            		. ", [update_time]='$lab_update_time'"
                                    . " WHERE order_id=$order_id_testr ";
                            odbc_exec($conn_db, $SQL);

                            // TEST Request History Update
                            /* $SQL = "INSERT INTO tbl_test_request_history "
                                    . " SELECT * FROM tbl_test_request "
                                    . " WHERE order_id=$order_id_testr";
                            odbc_exec($conn_db, $SQL); */

                            $Q="UPDATE tbl_testing_sample SET [status]='Report Completed.' WHERE sample_req_code='$sample_req_code'";
                            odbc_exec($conn_db, $Q);

                            }

                            if (!odbc_error()) {
                            odbc_commit($conn_db);
                            echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
                            } else
                            odbc_rollback($conn_db);
                            odbc_close($conn_db);
                        }

                        function time_string($ptime) {
                            $etime = time() - $ptime;
                            $a = array(365 * 24 * 60 * 60 => 'year',
                                30 * 24 * 60 * 60 => 'month',
                                24 * 60 * 60 => 'day',
                                60 * 60 => 'hour',
                                60 => 'minute',
                                1 => 'second'
                            );
                            $a_plural = array('year' => 'years',
                                'month' => 'months',
                                'day' => 'days',
                                'hour' => 'hours',
                                'minute' => 'minutes',
                                'second' => 'seconds'
                            );

                            if ($etime < 1) {
                                foreach ($a as $secs => $str) {
                                    $d = abs($etime / $secs);

                                    if ($d >= 1) {
                                        $r = round($d);
                                        return $r . ' ' . ($r > 1 ? $a_plural[$str] : $str) . ' left';
                                    }
                                }
                            } else {
                                foreach ($a as $secs => $str) {
                                    $d = $etime / $secs;

                                    if ($d >= 1) {
                                        $r = round($d);
                                        return $r . ' ' . ($r > 1 ? $a_plural[$str] : $str) . ' ago';
                                    }
                                }
                            }
                        }

                        /**
                         * Retest Code Start
                         */
                        function retest_list() {
                            include('admin/connection.php'); // include database connectivity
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
                                            <h4>LIST FOR RETEST</h4>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="col-sm-12">
                                            <div class="" id="result_for_release">
                                            </div>
                                            <form method="POST" action="home_testing.php">
                                                <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                                                <input type="hidden" name="sql" value="test_request_submit">

                                                <div class="widget">

                                                    <div class="padded">
                                                        <div class="table-responsive">
                                                            <?php
                                                            include('admin/connection.php');

                                                            /* Get release order data from OM */


                                                            $sql = "SELECT    ord.order_id, ord.cust_code, ord.cust_name, 
                                                                    ord.cust_po_no, ord.po_ref_no, ord.cd_date, ord.pd_date, ord.cust_po_date, ord.shop_order_no, ord.Priority, 
                                                                    ord.cust_item_no, ord.apex_sales_part, ord.old_apex_aritcle, ord.last, ord.upper_leather_1, ord.upper_leather_2, 
                                                                    ord.upper_leather_3, ord.upper_leather_4, ord.upper_leather_5, ord.socks, ord.lining, ord.lining2, ord.outsole_article, 
                                                                    ord.apex_code, vsa.approval,  ord.priority,  tr.payment_by, tr.package_code, tr.test_lab, tr.ref_articles
                                            from  tbl_test_result_status trs
                                                            join tbl_testing_sample ts on ts.sample_req_code=trs.sample_req_code
                                                            join tbl_order ord on ts.order_id=ord.order_id
                                                            left outer join  tbl_test_request tr on tr.order_id=ts.order_id
                                                            left outer join dbo.VIEW_SAMPLE_ALL vsa ON vsa.sample_order_no = ord.sample_order_no
                                            where trs.status is null 
                                            and trs.sample_req_code in(
                                                                    select distinct sample_req_code 
                                                                    from tbl_test_result_details 
                                                                    where remarks='Advice For Retest'
                                                                    )";



                                                            $rs2 = odbc_exec($conn_db, $sql);
                                                            $rs = odbc_exec($conn_db, $sql);

                                                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                                            if (odbc_num_rows($rs2) > 0) {
                                                                ?>
                                                                <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>

                                                                <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-4">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Order ID</th>
                                                                            <th>Customer</th>
                                                                            <th>Article</th>
                                                                            <th>Last</th>
                                                                            <th>Cust. Item</th>
                                                                            <th>Priority</th>
                                                                            <th>CD Date</th>
                                                                            <th>PD Date</th>
                                                                            <th> ABCDE </th>
                                                                            <th> Status </th>
                                                                            <th> Approval </th>
                                                                            <th> Payment By </th>
                                                                            <th> Package </th>
                                                                            <th>Ref. Articles</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        while (odbc_fetch_row($rs)) {

                                                                            $order_id = odbc_result($rs, "order_id");
                                                                            $cust_name = odbc_result($rs, "apex_code");
                                                                            $cust_po_no = odbc_result($rs, "cust_po_no");
                                                                            $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                                            $last = odbc_result($rs, "last");
                                                                            $cust_item_no = odbc_result($rs, "cust_item_no");
                                                                            $shop_order_no = odbc_result($rs, "shop_order_no");
                                                                            $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                                            $cd_date = odbc_result($rs, "cd_date");
                                                                            $pd_date = odbc_result($rs, "pd_date");
                                                                            $package_code = odbc_result($rs, "package_code");
                                                                            $payment_by = odbc_result($rs, "payment_by");
                                                                            $approval = odbc_result($rs, "approval");
                                                                            $priority = odbc_result($rs, "priority");
                                                                            $ref_articles = odbc_result($rs, "ref_articles");
                                                                            $cd_alt_pd_date = '';

                                                                            if ($pd_date == '') {
                                                                                $cd_alt_pd_date = $cd_date;
                                                                            } else {
                                                                                $cd_alt_pd_date = $pd_date;
                                                                            }
                                                                            $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
                                                                            $date = new DateTime($cd_alt_pd_date);
                                                                            $date->add(new DateInterval('P45D'));
                                                                            $abcde = $date->format('Y-m-d');

                                                                            $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

                                                                            $date_in_hend = '';
                                                                            $date1 = new DateTime();
                                                                            $date2 = new DateTime($abcde);
                                                                            $diff = $date1->diff($date2);
                                                                            if ($diff->y > 0) {
                                                                                $date_in_hend.= $diff->y . " years, ";
                                                                            }
                                                                            if ($diff->m > 0) {
                                                                                $date_in_hend.= $diff->m . " month, ";
                                                                            }
                                                                            if ($diff->d > 0) {
                                                                                $date_in_hend.= $diff->d . " days ";
                                                                            }
                                                                            if ($date1 > $date2) {
                                                                                $date_in_hend.= " over ";
                                                                                $style = "label label-warning";
                                                                            } else {
                                                                                $date_in_hend.= " left ";
                                                                                $style = "label label-success";
                                                                            }

                                                                            echo '<tr>
                                                            <td>' . $order_id . '</td>
                                                            <td>' . $cust_name . '</td>
                                                            <td>' . $apex_sales_part . '</td>
                                                            <td>' . $last . '</td>
                                                            <td>' . $cust_item_no . '</td>
                                                            <td>' . $priority . '</td>
                                                            <td>' . date("Y-m-d", strtotime($cd_date)) . '</td>
                                                            <td>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
                                                            <td>' . $abcde . '</td>
                                                            <td><span class = "' . $style . '">' . $date_in_hend . '</span></td>
                                                            <td><span >' . $approval . '</span></td>
                                                            <td><span >' . $payment_by . '</span></td>
                                                            <td><span >' . $package_code . '</span></td>
                                                                <td><span>' . $ref_articles . '</span></td>
                                                            <td><a href = "home_testing.php?m=' . md5("tr_material_entry") . '&id=' . $order_id . '&stage=Retest" class = "btn btn-primary">go <i class = "fa fa-arrow-right"></i></a></td>
                                                            </tr>';
                                                                        }
                                                                        ?>
                                                                    </tbody>
                                                                </table>
                                                                <?php
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                    </form> <!--Form close-->
                                </div>
                            </div>
                            <?php
                        }

                        /**
                         * Retest Code End
                         */




                        function duplicate_ref_article_check (){
                            include("admin/connection.php");

                            $q="select o.cust_item_no, t.order_id own_order_id,  a.order_id used_as_ref_with_Order_id, o.ord_season, o.ord_season_year from tbl_test_request t
                                left outer join tbl_order o on o.order_id=t.order_id
                                left outer join 
                                (select rf.*, l.ord_season, l.ord_season_year from tbl_test_request_ref_articles rf left outer join tbl_order l on l.order_id=rf.order_id  ) a
                                 on a.ref_articles=o.cust_item_no and a.ord_season=o.ord_season and a.ord_season_year=o.ord_season_year
                                where 
                                a.order_id is not null and t.order_id<>a.order_id
                                order by o.ord_season_year desc, o.ord_season 
                                ";

                                $r=odbc_exec($conn_db, $q);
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
                                            <h4></h4>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="col-sm-12">
                                            <div class="col-md-offset-3 col-sm-6">
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    LIST OF CUSTOMER ARTICLE FOR REMOVE FROM REFERANCE
                                                </div>
                                                
                                                <div class="panel-body">

                                <?php
                                echo ODBCToHTMLTable($r,'class="table table-datatable table-bordered table-condensed" id="datatable-1"','');
                                
                              //  odbc_result_all($r,'class="table table-datatable table-bordered table-condensed" id="datatable-1"');
                                ?>
                                </div>
                                </div>
                                </div>
                                </div>
                                </div>
                                <?php
                        }
                        ?> 

                        <script>
                            $(function () {

                                var c = 0;
                                $('body').on('click', '#coll', function () {
                                    if (c == 0) {
                                        $('#part_info').removeClass();
                                        $('#part_info').hide();

                                        $('#part_dtls').removeClass("col-md-9");
                                        $('#part_dtls').addClass("col-md-12");
                                        $(this).html('<i class="fa fa-compress"></i>');
                                        c = 1;
                                    } else {
                                        $('#part_info').addClass("col-md-3");
                                        $('#part_info').show();

                                        $('#part_dtls').removeClass("col-md-12");
                                        $('#part_dtls').addClass("col-md-9");
                                        $(this).html('<i class="fa fa-expand"></i>');
                                        c = 0;
                                    }
                                });
                            });
                        </script>

