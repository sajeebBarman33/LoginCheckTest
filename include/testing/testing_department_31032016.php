<?php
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

                                    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                                        dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
                                                        dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                                                        dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
                                                        dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, dbo.tbl_order.priority
                                    FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
                                                        dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
                                                        dbo.tbl_test_request LEFT OUTER JOIN
                                                        dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                                    WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='New Request')";

                                    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                                dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date, dbo.tbl_order.pd_date, dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, 
                                                dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, 
                                                dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, 
                                                dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, 
                                                dbo.tbl_testing_lab.contact, VIEW_SAMPLE_ALL.approval, dbo.tbl_test_request.payment_by, dbo.tbl_test_request.package_code
                                    FROM         dbo.VIEW_SAMPLE_ALL RIGHT OUTER JOIN
                                                dbo.tbl_order ON dbo.VIEW_SAMPLE_ALL.sample_order_no = dbo.tbl_order.sample_order_no LEFT OUTER JOIN
                                                dbo.tbl_testing_zone ON dbo.tbl_order.cust_code = dbo.tbl_testing_zone.cust_code RIGHT OUTER JOIN
                                                dbo.tbl_test_request ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id CROSS JOIN
                                                dbo.tbl_testing_lab
                                    WHERE     (dbo.tbl_order.order_status = 1) AND (dbo.tbl_test_request.status = 'New Request')";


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

                                        <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-3">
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
                                                            <td><a href = "home_testing.php?m=' . md5("tr_material_entry") . '&id=' . $order_id . '" class = "btn btn-primary">go <i class = "fa fa-arrow-right"></i></a></td>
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

function tr_material_entry_old($order_id) {

    include('admin/connection.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year,
		                      dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
		                      dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
		                      dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
		                      dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tbl_test_request.ref_articles
		FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
		                      dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
		                      dbo.tbl_test_request LEFT OUTER JOIN
		                      dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
		WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='New Request' AND tbl_test_request.order_id=$order_id)";

    $rs = odbc_exec($conn_db, $sql);

    $cd_date = odbc_result($rs, "cd_date");
    $pd_date = odbc_result($rs, "pd_date");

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
    <form method="POST" action="home_testing.php" name="tr_material_entry_submit">
        <input type="hidden" name="sql" value="tr_material_entry_submit"/>
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
        <input type="hidden" name="tr_id" value="<?php echo odbc_result($rs, 'tr_id'); ?>">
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
                        <h4>MATERIAL ENTRY FORM</h4>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="col-sm-3">
                        <div class="widget">
                            <div class="widget-title">
                                WITH ORDER INFORMATION
                            </div>
                            <div class="padded">
                                <table class="table table-condensed">
                                    <tr>
                                        <th>REQUEST ID</th><td> <?php echo odbc_result($rs, "ord_season") . odbc_result($rs, "ord_season_year") . "/" . odbc_result($rs, "order_id") . "/" . odbc_result($rs, "order_id"); ?> </td>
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
                                        <th>REF. ARTICLES</td><td> <?php echo odbc_result($rs, "ref_articles"); ?> </td>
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
                    <div class="col-md-9">
                        <div class="widget">
                            <div class="widget-title">
                            </div>
                            <div class="padded">


                                <span id="load"></span>
                                <div role="tabpanel">
                                    <ul class="nav nav-tabs" role="tablist">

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

                                            echo '<li ' . $cls . '><a href = "#' . mb_strtoupper($section) . '" data-toggle = "tab" >' . mb_strtoupper($section) . '</a></li>';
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
                                        <div role = "tabpanel" class = "tab-pane fade ' . $act . ' " id = "' . $sec . '">
                                        <div class = "row-fluid">
                                        ';

                                            $sql = "SELECT * FROM tbl_part_material WHERE section='$sec' order by element_type desc, code asc";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }
                                            $section_array = array();
                                            $total = odbc_num_rows($rs);
                                            echo '
                                        <div class = "row my-border">
                                        <div class = "col-xs-1 col-sm-1 " style = " text-align:center">
                                        <label>Total:' . $total . '</label>
                                        </div>
                                        <div class = "col-sm-2 " style = "text-align:center">
                                        <label>Element</label>
                                        </div>
                                        <div class = "col-sm-2 " style = "text-align:center">
                                        <label>Material Code</label>
                                        </div>
                                        <div class = "col-sm-4 " style = "text-align:center">
                                        <label>Material</label>
                                        </div>

                                        <!--
                                        <div class = "col-sm-1">
                                        <label>Quantity</label>
                                        </div>
                                        <div class = "col-sm-1 ">
                                        <label>UM</label>
                                        </div>
                                        -->
                                        <div class = "col-sm-2">
                                        <label>SUPPLIER</label>
                                        </div>
                                        </div>';

                                            echo '<div class = "row-fluid section">';

                                            while (odbc_fetch_row($rs)) {
                                                $sl = odbc_result($rs, "sl");
                                                $code = odbc_result($rs, "code");
                                                $element = odbc_result($rs, "element");
                                                $element_type = odbc_result($rs, "element_type");
                                                $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                if ($element_type != 'COMMON') {
                                                    $bgcolor = "#3E3e3e";
                                                } else {
                                                    $bgcolor = "#645383";
                                                }

                                                echo '
                                        <div class = "row" style = "padding-left:25px; " id = "' . $sl . '" >

                                        <div class = "col-sm-1 label " style = "text-align:right; background-color:' . $bgcolor . ';">
                                        <input type = "hidden" name = "element_sl[]" value = "' . $sl . '" />
                                        <label>' . $code . '</label>
                                        <input type = "hidden" name = "code' . $sl . '" value = "' . $code . '" />
                                        <input type = "hidden" name = "section' . $sl . '" value = "' . $sec . '" />
                                        <input type = "hidden" name = "element' . $sl . '" value = "' . $element . '" />
                                        <input type = "hidden" class = "hidden_code" id = "startingcode_' . $sl . '" value = "' . $STARTING_CODE . '">
                                        </div>
                                        <div class = "col-sm-2 label " style = "text-align:right; background-color:' . $bgcolor . ';">
                                        <label>' . $element . '</label>
                                        </div>

                                        <div class = " col-sm-2">
                                        <div class = "input-group">
                                        <input type = "text" class = "material form-control clr" id = "material_' . $sl . '" name = "material' . $sl . '" />
                                        <span class = "input-group-btn" ><label class = "btn btn-material" id = "btn-material_' . $sl . '">...</label>
                                        </span>
                                        </div>
                                        </div>
                                        <div class = " col-sm-4">
                                        <input type = "text" class = "form-control MATERIALDESC clr" id = "MATERIALDESC_' . $sl . '" name = "MATERIALDESC' . $sl . '" />
                                        </div>
                                        <!--
                                        <div class = "col-sm-1">
                                        <input type = "text" class = "form-control input-mini clr" name = "quantity' . $sl . '" id = "quantity' . $sl . '" onkeypress = "return isNumberKey(event)" />
                                        </div>
                                        <div class = "col-sm-1">
                                        <input type = "text" class = "form-control input-mini clr" name = "um' . $sl . '" id = "um' . $sl . '" />
                                        </div>
                                        -->

                                        <div class = "col-sm-2">
                                        <input type = "text" class = "form-control supplier input-medium clr" name = "supplier' . $sl . '" id = "supplier' . $sl . '" />
                                        </div>
                                        </div>';
                                            }


                                            echo '</div>
                                        </div>
                                        </div>
                                        ';
                                        }
                                        ?>
                                    </div>
                                    Remarks:
                                    <textarea class="form-control" name="materialRemarks"> </textarea>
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
                                // var dataSource='<?php echo base64_encode("inventory_part");
                                    ?>';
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
                            var uom_id = "um" + des_id[1];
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
                            var uom_id = "um" + mat_id[1];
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
			
			
			
			
function tr_material_entry($order_id) {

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
		WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='New Request' AND tbl_test_request.order_id=$order_id)";

    $rs = odbc_exec($conn_db, $sql);

    $cd_date = odbc_result($rs, "cd_date");
    $pd_date = odbc_result($rs, "pd_date");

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

    $sample_order_no=odbc_result($rs,"sample_order_no");
    $bom_no=  ReturnFieldValue("tbl_sample_info", "sample_order_no='$sample_order_no'", "BOM_No");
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
        <input type="hidden" name="tr_id" value="<?php echo odbc_result($rs, 'tr_id'); ?>">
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
                        <h4>MATERIAL ENTRY FORM</h4>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="col-sm-3">
                        <div class="widget">
                            <div class="widget-title">
                                WITH ORDER INFORMATION
                            </div>
                            <div class="padded">
                                <table class="table table-condensed">
                                    <tr>
                                        <th>REQUEST ID</th><td> <?php echo odbc_result($rs, "ord_season") . odbc_result($rs, "ord_season_year") . "/" . odbc_result($rs, "order_id") . "/" . odbc_result($rs, "order_id"); ?> </td>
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
                                        <th>REF. ARTICLES</td><td> <?php echo odbc_result($rs, "ref_articles"); ?> </td>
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
                    <div class="col-md-9">
                        <div class="widget">
                            <div class="widget-title">
                            </div>
                            <div class="padded">


                                <span id="load"></span>
                                <div role="tabpanel">
                                    <ul class="nav nav-tabs" role="tablist">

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

                                            echo '<li ' . $cls . '><a href = "#' . mb_strtoupper($section) . '" data-toggle = "tab" >' . mb_strtoupper($section) . '</a></li>';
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
                                        <div role = "tabpanel" class = "tab-pane fade ' . $act . ' " id = "' . $sec . '">
                                        <div class = "row-fluid">
                                        ';
                                            
                                            

                                    //    $sql = "SELECT * FROM tbl_part_material WHERE section='$sec' order by element_type desc, code asc";

                                       $sql="SELECT p.*,b.MATERIAL, b.MATERIALDESC,b.quantity, b.UOM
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
                                            echo '
                                        <div class = "row my-border">
                                        <div class = "col-xs-1 col-sm-1 " style = " text-align:center">
                                        <label>Total:' . $total . '</label>
                                        </div>
                                        <div class = "col-sm-2 " style = "text-align:center">
                                        <label>Element</label>
                                        </div>
                                        <div class = "col-sm-2 " style = "text-align:center">
                                        <label>Material Code</label>
                                        </div>
                                        <div class = "col-sm-4 " style = "text-align:center">
                                        <label>Material</label>
                                        </div>
                                        <div class = "col-sm-2">
                                        <label>SUPPLIER</label>
                                        </div>
                                        </div>';

                                            echo '<div class = "row-fluid section">';

                                            while (odbc_fetch_row($rs)) {
                                                $sl = odbc_result($rs, "sl");
                                                $code = odbc_result($rs, "code");
                                                $element = odbc_result($rs, "element");
                                                $element_type = odbc_result($rs, "element_type");
                                                $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                $MATERIAL= odbc_result($rs, "MATERIAL");
                                                $MATERIALDESC =odbc_result($rs, "MATERIALDESC");
                                                $quantity=odbc_result($rs, "quantity");
                                                $UOM=odbc_result($rs,"UOM");
                                                if ($element_type != 'COMMON') {
                                                    $bgcolor = "#3E3e3e";
                                                } else {
                                                    $bgcolor = "#645383";
                                                }

                                                echo '
                                        <div class = "row" style = "padding-left:25px; " id = "' . $sl . '" >

                                        <div class = "col-sm-1 label " style = "text-align:right; background-color:' . $bgcolor . ';">
                                        <input type = "hidden" name = "element_sl[]" value = "' . $sl . '" />
                                        <label>' . $code . '</label>
                                        <input type = "hidden" name = "code' . $sl . '" value = "' . $code . '" />
                                        <input type = "hidden" name = "section' . $sl . '" value = "' . $sec . '" />
                                        <input type = "hidden" name = "element' . $sl . '" value = "' . $element . '" />
                                        <input type = "hidden" class = "hidden_code" id = "startingcode_' . $sl . '" value = "' . $STARTING_CODE . '">
                                        </div>
                                        <div class = "col-sm-2 label " style = "text-align:right; background-color:' . $bgcolor . ';">
                                        <label>' . $element . '</label>
                                        </div>

                                        <div class = " col-sm-2">
                                        <div class = "input-group">
                                        <input type = "text" class = "material form-control clr" id = "material_' . $sl . '" name = "material' . $sl . '" value="'.$MATERIAL.'" />
                                        <span class = "input-group-btn" ><label class = "btn btn-material" id = "btn-material_' . $sl . '">...</label>
                                        </span>
                                        </div>
                                        </div>
                                        <div class = " col-sm-4">
                                        <input type = "text" class = "form-control MATERIALDESC clr" id = "MATERIALDESC_' . $sl . '" name = "MATERIALDESC' . $sl . '"  value="'.$MATERIALDESC.'" />
                                        </div>
                                        <!--
                                        <div class = "col-sm-1">
                                        <input type = "text" class = "form-control input-mini clr" name = "quantity' . $sl . '" id = "quantity' . $sl . '" onkeypress = "return isNumberKey(event)" value="'.$quantity.'" />
                                        </div>
                                        <div class = "col-sm-1">
                                        <input type = "text" class = "form-control input-mini clr" name = "um' . $sl . '" id = "um' . $sl . '"   value="'.$UOM.'" />
                                        </div>
                                        -->

                                        <div class = "col-sm-2">
                                        <input type = "text" class = "form-control supplier input-medium clr" name = "supplier' . $sl . '" id = "supplier' . $sl . '" />
                                        </div>
                                        </div>';
                                            }


                                            echo '</div>
                                        </div>
                                        </div>
                                        ';
                                        }
                                        ?>
                                    </div>
                                    Remarks:
                                    <textarea class="form-control" name="materialRemarks"> </textarea>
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
                                // var dataSource='<?php echo base64_encode("inventory_part");
                                    ?>';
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
                            var uom_id = "um" + des_id[1];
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
                            var uom_id = "um" + mat_id[1];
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

			

            function tr_material_entry_submit() {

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
                $entry_date = date("Y-m-d");
                $update_time = date("Y-m-d h:i:s A");

                $materialRemarks = $_POST["materialRemarks"];

                $sql = "INSERT INTO tbl_test_request_history select * from tbl_test_request  WHERE order_id='$order_id'";
                odbc_exec($conn_db, $sql); // create a history for table tbl_test_request //

                /* Status Update "New Release" to "Material Engry" */
                $sqlstr = "UPDATE tbl_test_request SET status='Material Entry', [update_by]='$user_id' , update_time='$update_time' WHERE order_id='$order_id' ";
                odbc_exec($conn_db, $sqlstr);

                $sample_req_code = "SR" . $order_id; // this sample_req_code will be changed when test result will fail.

                $str = "INSERT INTO [tbl_testing_sample]
		           ([tr_id],[order_id] ,[sample_req_code],[user_id],[materialRemarks],[entry_date])
				VALUES
				('$tr_id','$order_id','$sample_req_code','$user_id','$materialRemarks','$entry_date')";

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

                    if (strlen($material) > 0) {

                        $value.=" ('$tr_id','$order_id','$sample_req_code',$sl,'$section','$code','$element','$material','$MATERIALDESC', '$supplier','$entry_date','$user_id') ,";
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
			           ,[SUPPLIER]
			           ,[CREATEDATE]
			           ,[user_id]
			           )
			 VALUES
					$value";


                odbc_exec($conn_db, $sql);

                if (!odbc_error()) {
                    odbc_commit($conn_db);
                    echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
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


                                                $sql = "SELECT    dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
									dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date, dbo.tbl_order.pd_date, dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, 
									dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, 
									dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, 
									dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, dbo.tbl_testing_zone.test_package, VIEW_SAMPLE_ALL.approval, dbo.tbl_test_request.payment_by, dbo.tbl_test_request.package_code, dbo.tbl_test_request.test_lab, dbo.tbl_testing_sample.sample_req_code, tbl_test_request.ref_articles
						FROM  dbo.tbl_test_request
						LEFT OUTER JOIN dbo.tbl_order ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
						LEFT OUTER JOIN dbo.VIEW_SAMPLE_ALL  ON dbo.VIEW_SAMPLE_ALL.sample_order_no = dbo.tbl_order.sample_order_no
						LEFT OUTER JOIN dbo.tbl_testing_zone ON dbo.tbl_order.cust_code = dbo.tbl_testing_zone.cust_code 
						           JOIN dbo.tbl_testing_sample  ON tbl_testing_sample.order_id=dbo.tbl_test_request.order_id
						WHERE     (dbo.tbl_order.order_status = 1) AND (dbo.tbl_test_request.status = 'Material Entry')";



                                                $rs2 = odbc_exec($conn_db, $sql);
                                                $rs = odbc_exec($conn_db, $sql);

                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                                if (odbc_num_rows($rs2) > 0) {
                                                    ?>
                                                    <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>\
                                                    <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-3">
                                                        <thead>
                                                            <tr><th>Req Code </th>
                                                                <th>Order ID</th>
                                                                <th>Customer</th>
                                                                <th>PO No</th>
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
											<td>' . $apex_sales_part . '</td>
											<td>' . $last . '</td>
											<td>' . $upper_leather_1 . '</td>
											<td>' . $cust_item_no . '</td>
											<td>' . date("Y-m-d", strtotime($cd_date)) . '</td>
											<td>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
											<td>' . $abcde . '</td>
											<td><span class="' . $style . '">' . $date_in_hend . '</span></td>
											<td>
												<a href="home_testing.php?m=' . md5("tr_material_edit") . '&id=' . $sample_req_code . '" class="btn btn-primary"><i class="fa fa-edit"></i></a>
												<a id="' . $sample_req_code . '" class="btn release_to_pd btn-primary"><i class="fa fa-arrow-right"></i></a>
											</td>
											
                                                                </tr>';
                                                            }
                                                            echo '</tbody></table>';
                                                        }
                                                        ?></div></div>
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
                                                            <input type="hidden" name="ORDER_ID" value="<?php echo $order_id; ?>">
                                                            <input type="hidden" name="sample_req_code" value="<?php echo $sample_req_code; ?>">

                                                            Sample Wanted Date :<input type="text" name="tswd_date" id="tswd_date" class="form-control datepicker ">
                                                            Sample Quantity :<input type="text" name="sample_qty" id="sample_qty" class="form-control ">
                                                            Remarks:<textarea name="remarks" class="form-control" cols="5" rows="5"></textarea>
                                                        </form>

                                                    </div>


                                                    <script type="text/javascript">
                                                        $(function () {


                                                            $("body").on("click", ".release_to_pd", function () {

                                                                var sample_req_code = $(this).attr("id");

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

                                                function testing_release_to_pd_email($sample_req_code) {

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
                                                    $SQL = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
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

                                                    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year,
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

                                                    $rs = odbc_exec($conn_db, $sql);

                                                    $cd_date = odbc_result($rs, "cd_date");
                                                    $pd_date = odbc_result($rs, "pd_date");


                                                    $materialRemarks = odbc_result($rs, "materialRemarks");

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
                                                        <input type="hidden" name="tr_id" value="<?php echo odbc_result($rs, 'tr_id'); ?>">
                                                        <input type="hidden" name="sample_req_code"  value="<?php echo odbc_result($rs, 'sample_req_code'); ?>">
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
                                                                    <div class="col-sm-3" id="part_info">
                                                                        <div class="widget">
                                                                            <div class="widget-title">
                                                                                WITH ORDER INFORMATION
                                                                            </div>
                                                                            <div class="padded">
                                                                                <table class="table table-condensed">
                                                                                    <tr>
                                                                                        <th>REQUEST ID</th><td> <?php echo odbc_result($rs, "ord_season") . odbc_result($rs, "ord_season_year") . "/" . odbc_result($rs, "order_id") . "/" . odbc_result($rs, "order_id"); ?> </td>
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
                                                                                        <th>PD Date</th><td> <?php
                                                                                            if (odbc_result($rs, "pd_date") <> "") {
                                                                                                echo date("Y-m-d", strtotime(odbc_result($rs, "pd_date")));
                                                                                            }
                                                                                            ?> </td>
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
                                                                    <div class="col-md-9" id="part_dtls">
                                                                        <div class="widget">
                                                                            <div class="widget-title">
                                                                            </div>
                                                                            <div class="padded">


                                                                                <span id="load"></span>
                                                                                <div role="tabpanel">
                                                                                    <ul class="nav nav-tabs" role="tablist">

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

                                                                                            echo '<li ' . $cls . '><a href="#' . mb_strtoupper($section) . '" data-toggle="tab" >' . mb_strtoupper($section) . '</a></li>';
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
							<div role="tabpanel" class="tab-pane fade ' . $act . ' " id="' . $sec . '">
									<div class="row-fluid">
									';

                                                                                            $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.STARTING_CODE, AA.SUPPLIER
									   FROM 
											(SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE , a.SUPPLIER
												FROM tbl_part_material  b   
												LEFT OUTER JOIN tbl_test_request_material a 
												ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.sample_req_code='$sample_req_code'
											) AA 
									  WHERE AA.section ='$sec' ORDER BY AA.CODE";

                                                                                            $rs = odbc_exec($conn_db, $sql);
                                                                                            if (!$rs) {
                                                                                                exit("Error in SQL" . $rs);
                                                                                            }
                                                                                            $section_array = array();
                                                                                            $total = odbc_num_rows($rs);
                                                                                            ?>
                                                                                            <div class="row my-border">
                                                                                                <div class="col-xs-1 col-sm-1 " style=" text-align:center">
                                                                                                    <label>Total:<?php echo $total; ?></label>
                                                                                                </div>
                                                                                                <div class="col-sm-2 " style="text-align:center">
                                                                                                    <label>Element</label>
                                                                                                </div>
                                                                                                <div class="col-sm-6 " style="text-align:center">
                                                                                                    <label>Material</label>
                                                                                                </div>
                                                                                                <div class="col-sm-2 ">
                                                                                                    <label>SUPPLIER</label>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="row-fluid section">		
                                                                                                <?php
                                                                                                while (odbc_fetch_row($rs)) {
                                                                                                    $sl = odbc_result($rs, "SL");
                                                                                                    $code = odbc_result($rs, "CODE");
                                                                                                    $element = odbc_result($rs, "ELEMENT");
                                                                                                    $material = odbc_result($rs, "MATERIAL");
                                                                                                    $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
                                                                                                    $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                                                                    $um = odbc_result($rs, "UOM");
                                                                                                    $supplier = odbc_result($rs, "SUPPLIER");
                                                                                                    $quantity = round(odbc_result($rs, "QUANTITY"), 2);
                                                                                                    $element_type = odbc_result($rs, "ELEMENT_TYPE");

                                                                                                    if ($element_type == 'COMMON') {
                                                                                                        $bgcolor = "#645383";
                                                                                                    } else {
                                                                                                        $bgcolor = "#3E3e3e";
                                                                                                    }

                                                                                                    $style = '';
                                                                                                    if (strlen($material) > 0)
                                                                                                        $style = 'style="color:GREEN;"';

                                                                                                    echo '
													<div class="row" >
														
														<div class="col-sm-1 label " style="text-align:right; background-color:' . $bgcolor . ';">
															<input type="hidden" name="element_sl[]" value="' . $sl . '" />
															<label>' . $code . '</label>
															<input type="hidden" name="code' . $sl . '" value="' . $code . '" />
															<input type="hidden" name="section' . $sl . '" value="' . $sec . '" />
															<input type="hidden" name="element' . $sl . '" value="' . $element . '" />
															<input type="hidden" class="hidden_code" id="startingcode_' . $sl . '" value="' . $STARTING_CODE . '">
														</div>
														
														<div class="col-sm-2 label " style="text-align:right; background-color:' . $bgcolor . ';">
															<label>' . $element . '</label>
														</div>
														
														<div class=" col-sm-2">
															<div class="input-group">
															<input type="text" class="material form-control clr" id="material_' . $sl . '" name="material' . $sl . '" value="' . $material . '"/>
															<span class="input-group-btn" ><label class="btn btn-material" id="' . $sec . $sl . '">...</label>
															  </span>
															</div>
														</div>
														<div class=" col-sm-4">
															  <input type="text" class="form-control MATERIALDESC clr" id="MATERIALDESC_' . $sl . '" name="MATERIALDESC' . $sl . '" value="' . $MATERIALDESC . '"/>
														</div>
															<div class="col-sm-2">
															<input type="text" class="form-control supplier input-medium clr"  name="supplier' . $sl . '" id="supplier' . $sl . '" value="' . $supplier . '"  />
														</div>
													</div>'
                                                                                                    ;
                                                                                                }

                                                                                                echo "</div>
										</div>
									</div>";
                                                                                            }

                                                                                            echo "Remarks:
										<textarea class='form-control' name='materialRemarks' >" . $materialRemarks . "</textarea>'
										";
                                                                                            ?>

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
                                                                                                        var uom_id = "um" + des_id[1];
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
                                                                                                        var uom_id = "um" + mat_id[1];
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

                                                                                                if (strlen($material) > 0) {

                                                                                                    $value.=" ('$tr_id','$order_id','$sample_req_code',$sl,'$section','$code','$element','$material','$MATERIALDESC', '$supplier','$entry_date','$user_id') ,";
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
                                                            ,[SUPPLIER]
                                                            ,[CREATEDATE]
                                                            ,[user_id]
                                                            )
                                                            VALUES
                                                            $value";


                                                                                            odbc_exec($conn_db, $sql);

                                                                                            if (!odbc_error()) {
                                                                                                odbc_commit($conn_db);
                                                                                                echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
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

                                                                                                                            $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
										                      dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
										                      dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
										                      dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
										                      dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date	
										FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
										                      dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
										                      dbo.tbl_test_request LEFT OUTER JOIN
										                      dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
										                      RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
										WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='Sample Complete')
										and ('TRFSR'+ convert(varchar, tbl_order.order_id) not in (select trf_no from tbl_test_result_status))";

                                                                                                                            $rs2 = odbc_exec($conn_db, $sql);
                                                                                                                            $rs = odbc_exec($conn_db, $sql);

                                                                                                                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                                                                                                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                                                                                                            if (odbc_num_rows($rs2) > 0) {
                                                                                                                                ?>
                                                                                                                                <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>';

                                                                                                                                <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-3">
                                                                                                                                    <thead>
                                                                                                                                        <tr>
                                                                                                                                            <th>Request Code</th>
                                                                                                                                            <th>Customer</th>
                                                                                                                                            <th>PO No</th>
                                                                                                                                            <th>Article</th>
                                                                                                                                            <th>Last</th>
                                                                                                                                            <th>UPPER 1</th>
                                                                                                                                            <th>Cust. Item</th>
                                                                                                                                            <th>CD Date</th>
                                                                                                                                            <th>PD Date</th>
                                                                                                                                            <th> ABCDE </th>
                                                                                                                                            <th style="background-color:#EEEEEE;">Sample Req. Date</th>
                                                                                                                                            <th style="background-color:#EEEEEE;">Wanted Date</th>
                                                                                                                                            <th style="background-color:#EEEEEE;">Complete</th>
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


                                                                                                                                            echo '<tr>
											<td>
											<a id="' . $sample_req_code . '" class="btn tr_td_material_dtls btn-primary">' . $sample_req_code . ' <i class="fa fa-eye"></i></a>
											</td>
											<td>' . $cust_name . '</td>
											<td>' . $cust_po_no . '</td>
											<td>' . $apex_sales_part . '</td>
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

                                                                                                });
                                                                                            </script>
                                                                                            <?php
                                                                                        }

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
                                                                                            ?>
                                                                                            <form method="POST" action="home_testing.php">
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
                                                                                                                        <label for="test_request_date"  ><span class="label label-default" >Test Package:</span></label>
                                                                                                                        <?php echo odbc_result($rs, "test_package") ?>
                                                                                                                        <label for="test_request_date"  ><span class="label label-default" >LAB:</span></label>
                                                                                                                        <?php echo odbc_result($rs, "lab_name") ?>
                                                                                                                        <label for="trf_req_date"   ><span class="label label-default" >Request Date:</span></label>
                                                                                                                        <input type="text" id="trf_req_date" name="trf_req_date" class="form-control" readonly="readonly" value="<?php echo date("Y-m-d") ?>" />
                                                                                                                        <label for="trf_result_due_date"   ><span class="label label-default" >Result Due Date:</span></label>
                                                                                                                        <input type="text" id="trf_result_due_date" name="trf_result_due_date" class="form-control datepicker" required="required" />
                                                                                                                    </div>
                                                                                                                </div>	
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </form>

                                                                                            <?php
                                                                                        }

                                                                                        function test_request_form_submit() {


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


                                                                                            $SQL = "
		INSERT INTO [tbl_test_result_status]
	           ([trf_no]
	           ,[sample_req_code]
	           ,[trf_req_date]
	           ,[trf_result_due_date]
	           ,[user_id]
	           ,[entry_date]
	           )
	     VALUES
	           ('$trf_no'
	           	,'$sample_req_code'
	           	,'$trf_req_date'
	           	,'$trf_result_due_date'
	           	,'$user_id'
	           	,'$entry_date'
	           	)";

                                                                                            odbc_exec($conn_db, $SQL);

                                                                                            if (!odbc_error()) {
                                                                                                odbc_commit($conn_db);
                                                                                                echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
                                                                                            } else
                                                                                                odbc_rollback($conn_db);
                                                                                            odbc_close($conn_db);
                                                                                        }

                                                                                        function test_result_pending_list() {

                                                                                            include('admin/connection.php'); // include database connectivity

                                                                                            echo '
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
	<div class="col-sm-12">
		<div class="" id="result_for_release">
		</div>
	<form method="POST" action="home_testing.php">
					<input type="hidden" name="user_from_id" value="' . uniqid($_SESSION['SESS_MEMBER_ID']) . '" >
					<input type="hidden" name="sql" value="test_request_submit">
								
	<div class="widget">

				<div class="padded">
				<div class="table-responsive">
	                    ';

                                                                                            include('admin/connection.php');

                                                                                            /* Get release order data from OM */

//$sql="SELECT tbl_order.*, tz.zone, tz.test_package FROM tbl_order tbl_order LEFT OUTER JOIN tbl_testing_zone tz  ON tz.cust_code=tbl_order.cust_code WHERE order_id is not null $condition ";

                                                                                            $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
      dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
      dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
      dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
      dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date,
      trs.trf_no, trs.trf_req_date, trs.trf_result_due_date, trs.status	, trs.payment_status
FROM   dbo.tbl_test_request
 LEFT OUTER JOIN  dbo.tbl_order ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
 LEFT OUTER JOIN  dbo.tbl_testing_zone  ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code 
	LEFT OUTER JOIN   dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code 
      RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
      RIGHT OUTER JOIN tbl_test_result_status trs ON tts.sample_req_code=trs.sample_req_code  and( trs.payment_status is null or trs.payment_status ='Not Paid')

WHERE     dbo.tbl_order.order_status = 1 ";

                                                                                            $rs2 = odbc_exec($conn_db, $sql);
                                                                                            $rs = odbc_exec($conn_db, $sql);

                                                                                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                                                                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                                                                            if (odbc_num_rows($rs2) > 0) {
                                                                                                echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>';

                                                                                                echo '
									<table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-3">
										<thead>
											<tr>
												<th>Request Code</th>
												<th>TRF No</th>
												<th>Customer</th>
												<th>PO No</th>
												<th>Article</th>
												<th>Last</th>
												<th>UPPER 1</th>
												<th>Cust. Item</th>
												<th>CD Date</th>
                                                <th>PD Date</th>
                                                <th> ABCDE </th>
												<th style="background-color:#EEEEEE;">Sample Complete</th>
                                                <th style="background-color:#EEEEEE;">Test Request Date</th>
                                                <th style="background-color:#EEEEEE;">Result Due Date</th>
                                                <th></th>
                                            </tr>
										</thead>
										<tbody>
									';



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
                                                                                                    $trf_result_due_date = odbc_result($rs, "trf_result_due_date");


                                                                                                    echo '<tr>
											<td>
											<a id="' . $sample_req_code . '" class="btn tr_td_material_dtls btn-primary">' . $sample_req_code . ' <i class="fa fa-eye"></i></a>
											</td>
											<td>' . $trf_no . '</td>
											<td>' . $cust_name . '</td>
											<td>' . $cust_po_no . '</td>
											<td>' . $apex_sales_part . '</td>
											<td>' . $last . '</td>
											<td>' . $upper_leather_1 . '</td>
											<td>' . $cust_item_no . '</td>
											<td>' . date("Y-m-d", strtotime($cd_date)) . '</td>
											<td>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
											<td>' . $abcde . '</td>
											<td style="background-color:#FFFFFF;">' . date('Y-m-d', strtotime($pd_complete_date)) . '</td>
											<td style="background-color:#FFFFFF;">' . date("Y-m-d", strtotime($trf_req_date)) . '</td>
											<td style="background-color:#FFFFFF;">' . date("Y-m-d", strtotime($trf_result_due_date)) . '</td>
											<td> <a href="home_testing.php?m=' . md5("test_result_entry_form") . '&id=' . $sample_req_code . '" class="btn btn-primary"><i class="fa fa-arrow-right"></i></a></td>			
                                         </tr>';
                                                                                                }
                                                                                                echo '</tbody></table>';
                                                                                            }
                                                                                            echo '</div></div>
						</div>
						</div>
					</div>
					</form> <!--Form close-->
				</div>
			</div>';
                                                                                            ?>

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

                                                                                                });
                                                                                            </script>
                                                                                            <?php
                                                                                        }

                                                                                        function test_result_entry_form($sample_req_code) {


                                                                                            include("admin/connection.php");

                                                                                            $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
										                      dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
										                      dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
										                      dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year, dbo.tbl_testing_zone.zone, 
										                      dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date,
										                      trs.trf_no, trs.trf_req_date, trs.trf_result_due_date, trs.status	,  trs.result,	 payment_by, inv_rec_date,inv_send_date,  inv_payment_date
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


                                                                                            $trf_no = odbc_result($rs, "trf_no");
                                                                                            $trf_req_date = odbc_result($rs, "trf_req_date");
                                                                                            $trf_result_due_date = odbc_result($rs, "trf_result_due_date");
                                                                                            ?>
                                                                                            <form method="POST" action="home_testing.php" enctype="multipart/form-data"  role="form" >
                                                                                                <input type="hidden" name="sql" value="test_result_form_submit">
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
                                                                                                                                <td>
                                                                                                                                    <div id="coll" class="btn btn-default" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div>

                                                                                                                                    <input type="hidden" name="sample_req_code" value="<?PHP echo $sample_req_code; ?>">
                                                                                                                                    <span class="label label-default" >Test Package:</span> <br/>
                                                                                                                                    <?php echo odbc_result($rs, "test_package") ?>
                                                                                                                                </td>
                                                                                                                                <td>
                                                                                                                                    <span class="label label-default" >LAB:</span> <br/>
                                                                                                                                    <?php echo odbc_result($rs, "lab_name") ?>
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
                                                                                                                    $sql = "SELECT * FROM tbl_test_result_status Where trf_no='$trf_no'";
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
                                                                                                                                <input type="text" name="invoice_no" class="form-control "  value="<?php echo odbc_result($r, 'invoice_no'); ?>" />


                                                                                                                            </div>
                                                                                                                            <div class="inbox">
                                                                                                                                <span class="label">Invoice Value</span> <br/>
                                                                                                                                <input type="text" name="invoice_value" class="form-control"  value="<?php echo odbc_result($r, 'invoice_value'); ?>" />
                                                                                                                            </div>
                                                                                                                            <div class="inbox">

                                                                                                                                <span class="label">Currency</span> <br/>

                                                                                                                                <Select name="inv_currency" class="form-control">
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
                                                                                                                                <span class="label">Inv. Receive Date</span> <br/>
                                                                                                                                <input type="text" id="inv_rec_date" name="inv_rec_date" class="form-control datepicker"  value="<?php
                                                                                                                                if (odbc_result($r, 'inv_rec_date') != '') {
                                                                                                                                    echo date('Y-m-d', strtotime(odbc_result($r, 'inv_rec_date')));
                                                                                                                                }
                                                                                                                                ?>"/>
                                                                                                                            </div>
                                                                                                                            <div class="inbox">
                                                                                                                                <span class="label">Inv. Send Date</span> <br/>

                                                                                                                                <input type="text" id="inv_send_date" name="inv_send_date" class="form-control datepicker"  value="<?php
                                                                                                                                if (odbc_result($r, 'inv_send_date') != '') {
                                                                                                                                    echo date('Y-m-d', strtotime(odbc_result($r, 'inv_send_date')));
                                                                                                                                }
                                                                                                                                ?>"/>
                                                                                                                            </div>
                                                                                                                            <div class="inbox">
                                                                                                                                <span class="label">Inv. Payment Date</span> <br/>

                                                                                                                                <input type="text" id="inv_payment_date" name="inv_payment_date" class="form-control datepicker"  value="<?php
                                                                                                                                if (odbc_result($r, 'inv_payment_date') != '') {
                                                                                                                                    echo date('Y-m-d', strtotime(odbc_result($r, 'inv_payment_date')));
                                                                                                                                }
                                                                                                                                ?>"/>
                                                                                                                            </div>
                                                                                                                            <div class="inbox">
                                                                                                                                <span class="label">Payment:</span> 
                                                                                                                                <input type="radio" name="payment_status" checked value="Not Paid" >No 
                                                                                                                                <input type="radio" name="payment_status" <?php if (isset($payment_by) && $payment_by == "Customer" && odbc_result($r, "payment_status") == "") echo "checked"; ?>  value="Paid">Yes 
                                                                                                                                <br/>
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




                                                                                            });

                                                                                        </script>



                                                                                        <?php
                                                                                    }

                                                                                    function test_result_form_submit() {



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
                                                                                            $target_path = "test_result_attachment/" . $sample_req_code . "~" . $_FILES['file']['name'];
                                                                                            move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                                                                                        }

                                                                                        $inv_target_path = '';
                                                                                        $inv_target_path = ReturnFieldValue("tbl_test_result_status", "sample_req_code='$sample_req_code'", "inv_file_path");
                                                                                        if (isset($_FILES['invoice_file']) && $_FILES['invoice_file']['name'] != '') { // If File selected then the following operation will be happen.
                                                                                            $_FILES['invoice_file']['name'];
                                                                                            $inv_target_path = "test_result_inv_attachment/" . $sample_req_code . "~" . $_FILES['invoice_file']['name'];
                                                                                            move_uploaded_file($_FILES['invoice_file']['tmp_name'], $inv_target_path);
                                                                                        }
                                                                                        $SQL = "
                                                        UPDATE [tbl_test_result_status]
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

                                                                                                    $value.="('$trf_no', '$sample_req_code',$t_sl,'$material','$test','$method','$limit','$result_test_wise','$remarks','$user_id','$entry_date','$entry_time') ,";
                                                                                                }
                                                                                            }
                                                                                            $value = rtrim($value, " ,");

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
                                                                    ,[entry_time])
                                                              VALUES
                                                              $value ";

                                                                                            odbc_exec($conn_db, $SQL);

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
                                                            ,[entry_time])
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
                                                            FROM
                                                            [tbl_test_result_details]
                                                            WHERE
                                                            sample_req_code='$sample_req_code' ";
                                                                                            odbc_exec($conn_db, $qry);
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

                                        <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-3">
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

