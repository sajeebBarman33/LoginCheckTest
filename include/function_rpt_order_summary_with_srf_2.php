<?php

/**
 *  order summary Report
 */
function pd_order_summary_with_srf() {


    include('admin/connection.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    ?>
    <form method="POST" action="home.php" name="pd_order_summary_with_srf">
        <input type="hidden" name="sql" value="sql_pd_order_summary_with_srf">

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
                    <div style="padding:1px;" class="navbar">
                        <h4>Planned Delivery Date Range wise Order List with SRF info </h4>
                    </div>
                </div>

                <div class="container-fluid">
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget">
                                <div class="widget-title">
                                    <h4>Select Date Range</h4>
                                </div>

                                <div class="padded">
                                    <table class="report">
                                        <tr>
                                            <td>Date From :</td>
                                            <td><input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" /></td>
                                        </tr>

                                        <tr>
                                            <td>Date To :</td>
                                            <td><input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  /></td>
                                        </tr>

                                        <tr><td> CUSTOMER</td><td>
                                                <SELECT class="input-big" required="required" id="cust" name="cust_code" >
                                                    <option value="All">All</option> 
                                                    <?php
                                                    if ($_SESSION["SESS_PREVELIGE"] == "admin") {

                                                        $sql = "SELECT * FROM tbl_customer order by cust_code";
                                                    } else {
                                                        $sql = "SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') order by cust_code";
                                                    }

                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }

                                                    while (odbc_fetch_row($rs)) {
                                                        $sl = odbc_result($rs, "sl");
                                                        $cust_code = odbc_result($rs, "cust_code");
                                                        $cust_name = odbc_result($rs, "cust_name");

                                                        echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
                                                    }
                                                    ?>

                                                </select></td></tr>

                                        <tr>							
                                            <td>
                                                <button type="submit"> Submit </button>
                                            </td>

                                        </tr>
                                    </table>

                                </div>
                            </div>
                        </div>				
                    </div>		
                    </form>
                    <?php
                }

                function pd_order_summary_with_srf_result() {

                    include('admin/connection.php');

                    $from = $_POST['date_from'];
                    $to = $_POST['date_to'];
                    $cust_code = $_POST["cust_code"];
                    $cust_name = 'All';
                    $condition = '';
                    if ($cust_code == 'All') {
                        $condition = '';
                    } else {
                        $condition = "AND cust_code in('$cust_code')";
                    }
                    $sql = "SELECT *
	  FROM [view_im_order_with_sample]
	  WHERE [pd_date] BETWEEN '$from' AND '$to' ";
                    $sql.=$condition;

                    $table_name = "order_with_smaple_info";

                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                    $rs = odbc_exec($conn_db, $sql);
                    if (!$rs) {
                        exit("Error in SQL" . $rs);
                    }

                    $count = odbc_num_rows($rs);
                    if ($count < 1) {
                        echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
                    } else {
                        echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
                        ?>
                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                        <?php
                        echo '
	
					</div>
			
					<div class="padded">
			';
                        echo "<table class='table table-bordered report ' id='order_summary'><tr><h4>Planned Delivery Date between $from and $to </h4></tr>";
                        echo "<tr><th>Order ID</th>";

                        echo "<th>Shop Order</th>";
                        echo "<th>Cust. Code</th>";
                        echo "<th>Cust. Name</th>";
                        echo "<th>Apex Article</th>";
                        echo "<th>Old Article</th>";
                        echo "<th>Customer Item</th>";
                        echo "<th>Customer Po.No</th>";
                        echo "<th>Last</th>";
                        echo "<th>Currency</th>";
                        echo "<th>Price</th>";
                        echo "<th>Quantity</th>";
                        echo "<th width='70px'>CD Date</th>";
                        echo "<th width='70px'>PD Date</th>";
                        echo "<th width='70px'>RD Date</th></tr>";

                        while (odbc_fetch_array($rs)) {

                            $order_id = odbc_result($rs, "order_id");
                            $cust_code = odbc_result($rs, "cust_code");
                            $cust_name = odbc_result($rs, "cust_name");
                            $cust_po_no = odbc_result($rs, "cust_po_no");
                            $po_ref_no = odbc_result($rs, "po_ref_no");
                            $order_receive_date = odbc_result($rs, "order_receive_date");
                            $cd_date = odbc_result($rs, "cd_date");
                            $pd_date = odbc_result($rs, "pd_date");
                            $shop_order_no = odbc_result($rs, "shop_order_no");
                            $work_status = odbc_result($rs, "work_status");
                            $confirm_status = odbc_result($rs, "confirm_status");
                            $order_type = odbc_result($rs, "order_type");
                            $Priority = odbc_result($rs, "Priority");
                            $cust_item_no = odbc_result($rs, "cust_item_no");
                            $apex_sales_part = odbc_result($rs, "apex_sales_part");
                            $old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
                            $last = odbc_result($rs, "last");
                            $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                            $upper_leather_2 = odbc_result($rs, "upper_leather_2");
                            $lining = odbc_result($rs, "lining");
                            $outsole_article = odbc_result($rs, "outsole_article");
                            $socks = odbc_result($rs, "socks");
                            $pre_shop_order_ref = odbc_result($rs, "pre_shop_order_ref");
                            $currency = odbc_result($rs, "currency");
                            $totalqty = odbc_result($rs, "totalqty");
                            $price = round(odbc_result($rs, "price"), 2);
                            $update_status = odbc_result($rs, "update_status");
                            $rd_date = odbc_result($rs, "rd_date");
                            $r = date("d-M-Y", strtotime($rd_date));
                            if ($r == '01-Jan-1970') {
                                $r = '';
                            }
                            $PD = date("d-M-Y", strtotime($pd_date));
                            if ($PD == '01-Jan-1970') {
                                $PD = '';
                            }
                            echo "<tr><td>" . $order_id . "</td>";
                            echo "<td>" . $shop_order_no . "</td>";
                            echo "<td>" . $cust_code . "</td>";
                            echo "<td>" . $cust_name . "</td>";
                            echo "<td>" . $apex_sales_part . "</td>";
                            echo "<td>" . $old_apex_aritcle . "</td>";
                            echo "<td>" . $cust_item_no . "</td>";
                            echo "<td>" . $cust_po_no . "</td>";
                            echo "<td>" . $last . "</td>";
                            echo "<td>" . $currency . "</td>";
                            echo "<td>" . $price . "</td>";
                            echo "<td>" . $totalqty . "</td>";
                            $x = date("d-M-Y", strtotime($cd_date));
                            echo "<td>'" . $x . "</td>";
                            echo "<td>'" . $PD . "</td>";
                            echo "<td>'" . $r . "</td></tr>";
                        }
                        echo "</table>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                        ?> <input type="button" onclick="tableToExcel('order_summary', 'Order Summary')" value="Export to Excel"> <?php
                        }
                        /*
                          else{

                          $query=" SELECT *
                          FROM [view_im_order_with_sample]
                          WHERE [pd_date] BETWEEN '$from' AND '$to' ";";

                          $query.=$condition; //Add condition with query

                          $daterange="PD Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));


                          $filename='order_summary';
                          $title="Planned Delivery Date wise Order Summary";
                          crystalreport($filename,$query,$title,$daterange);

                          } // end if
                         */
                    }
                    ?>


                <?php

                /**
                 *  order summary Report
                 */
                function season_wise_order_summary_with_srf() {


                    include('admin/connection.php');
                    $user_id = $_SESSION['SESS_MEMBER_ID'];
                    ?>
                    <form method="POST" action="home.php" name="season_wise_order_summary_with_srf">
                        <input type="hidden" name="sql" value="sql_season_wise_order_summary_with_srf">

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
                                    <div style="padding:1px;" class="navbar">
                                        <h4>Season wise Order List with SRF info [PD] </h4>
                                    </div>
                                </div>


                                <div class="row-fluid">
                                    <div class="span2">


                                        <div class="widget">
                                            <div class="widget-title">
                                                <span class="label">SEASON</span>
                                            </div>
                                            <div class="padded">
                                                <SELECT name="season" class="form-control">
                                                    <?php
                                                    require("admin/connection.php");
                                                    $SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";

                                                    $rs = odbc_exec($conn_db, $SQL);

                                                    while (odbc_fetch_row($rs)) {
                                                        $season = odbc_result($rs, 'ord_season') . odbc_result($rs, 'ord_season_year');
                                                        echo '<option value="' . $season . '">' . $season . '</option>';
                                                    }
                                                    ?>
                                                </SELECT>
                                            </div>
                                            <button type="submit"> Submit </button>
                                        </div>

                                        </form>			
                                    </div>

                                    <?php
                                }

                                function sql_season_wise_order_summary_with_srf() {

                                    include('admin/connection.php');

                                    $season = $_POST['season'];


                         echo           $sql = "SELECT *
                                                FROM [view_im_order_with_sample]
                                            WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season' ";

                                    $table_name = "order_with_smaple_info";

                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                                    $rs = odbc_exec($conn_db, $sql);
                                    if (!$rs) {
                                        exit("Error in SQL" . $rs);
                                    }

                                    $count = odbc_num_rows($rs);
                                    if ($count < 1) {
                                        echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
                                    } else {
                                        echo '
			
			

		
			<div class="span10">
				<div class="widget">
					<div class="widget-title">';
                                        ?>
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                        <?php
                                        echo '
						<h4 class="pull-right">Season : ' . $season . '</h4>
					</div>
			
					<div class="padded table-responsive">
			';
                                        echo "<table class='table table-bordered report datatable ' id='datatable-1'><thead>";
                                        echo "<tr><th nowrap>Order ID</th>";

                                        echo "<th nowrap>Shop Order</th>";
                                        echo "<th nowrap>Cust. Code</th>";
                                        echo "<th nowrap>Cust. Name</th>";
                                        echo "<th nowrap>Apex Article</th>";
                                        echo "<th nowrap>Old Article</th>";
                                        echo "<th nowrap>Customer Item</th>";
                                        echo "<th nowrap>Customer Po.No</th>";
                                        echo "<th>Last</th>";
                                        echo "<th>Currency</th>";
                                        echo "<th>Price</th>";
                                        echo "<th>Quantity</th>";
                                        echo "<th width='70px'nowrap>CD Date</th>";
                                        echo "<th width='70px'nowrap>PD Date</th>";
                                        echo "<th width='70px' nowrap>RD Date</th></tr>";
                                        echo "</thead><tbody>";
                                        while (odbc_fetch_array($rs)) {

                                            $order_id = odbc_result($rs, "order_id");
                                            $cust_code = odbc_result($rs, "cust_code");
                                            $cust_name = odbc_result($rs, "cust_name");
                                            $cust_po_no = odbc_result($rs, "cust_po_no");
                                            $po_ref_no = odbc_result($rs, "po_ref_no");
                                            $order_receive_date = odbc_result($rs, "order_receive_date");
                                            $cd_date = odbc_result($rs, "cd_date");
                                            $pd_date = odbc_result($rs, "pd_date");
                                            $shop_order_no = odbc_result($rs, "shop_order_no");
                                            $work_status = odbc_result($rs, "work_status");
                                            $confirm_status = odbc_result($rs, "confirm_status");
                                            $order_type = odbc_result($rs, "order_type");
                                            $Priority = odbc_result($rs, "Priority");
                                            $cust_item_no = odbc_result($rs, "cust_item_no");
                                            $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                            $old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
                                            $last = odbc_result($rs, "last");
                                            $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                            $upper_leather_2 = odbc_result($rs, "upper_leather_2");
                                            $lining = odbc_result($rs, "lining");
                                            $outsole_article = odbc_result($rs, "outsole_article");
                                            $socks = odbc_result($rs, "socks");
                                            $pre_shop_order_ref = odbc_result($rs, "pre_shop_order_ref");
                                            $currency = odbc_result($rs, "currency");
                                            $totalqty = odbc_result($rs, "totalqty");
                                            $price = round(odbc_result($rs, "price"), 2);
                                            $update_status = odbc_result($rs, "update_status");
                                            $rd_date = odbc_result($rs, "rd_date");
                                            $r = date("d-M-Y", strtotime($rd_date));
                                            if ($r == '01-Jan-1970') {
                                                $r = '';
                                            }
                                            $PD = date("d-M-Y", strtotime($pd_date));
                                            if ($PD == '01-Jan-1970') {
                                                $PD = '';
                                            }
                                            echo "<tr><td>" . $order_id . "</td>";
                                            echo "<td nowrap>" . $shop_order_no . "</td>";
                                            echo "<td>" . $cust_code . "</td>";
                                            echo "<td nowrap>" . $cust_name . "</td>";
                                            echo "<td nowrap>" . $apex_sales_part . "</td>";
                                            echo "<td>" . $old_apex_aritcle . "</td>";
                                            echo "<td nowrap>" . $cust_item_no . "</td>";
                                            echo "<td nowrap>" . $cust_po_no . "</td>";
                                            echo "<td>" . $last . "</td>";
                                            echo "<td>" . $currency . "</td>";
                                            echo "<td>" . $price . "</td>";
                                            echo "<td>" . $totalqty . "</td>";
                                            $x = date("d-M-Y", strtotime($cd_date));
                                            echo "<td nowrap>'" . $x . "</td>";
                                            echo "<td nowrap>'" . $PD . "</td>";
                                            echo "<td nowrap>'" . $r . "</td></tr>";
                                        }
                                        echo "</tbody></table>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "</div>";
                                        ?>  
                                        <?php
                                    }
                                }

                                function pd_order_with_smaple() {

                                    include('admin/connection.php');
                                    $user_id = $_SESSION['SESS_MEMBER_ID'];
                                    ?>
                                    <form method="POST" action="home.php" name="season_wise_order_summary_with_srf">
                                        <input type="hidden" name="sql" value="pd_order_with_smaple_submit">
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
                                                    <div style="padding:1px;" class="navbar">
                                                        <h4>Season wise Order List with SRF info </h4>
                                                    </div>
                                                </div>

                                                <div class="row-fluid">
                                                    <div class="span2">
                                                        <div class="widget">
                                                            <div class="widget-title">
                                                                <span class="label">SEASON</span>
                                                            </div>
                                                            <div class="padded">
                                                                <SELECT name="season" class="form-control">
                                                                    <?php
                                                                    require("admin/connection.php");
                                                                    $SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";

                                                                    $rs = odbc_exec($conn_db, $SQL);

                                                                    while (odbc_fetch_row($rs)) {
                                                                        $season = odbc_result($rs, 'ord_season') . odbc_result($rs, 'ord_season_year');
                                                                        echo '<option value="' . $season . '">' . $season . '</option>';
                                                                    }
                                                                    ?>
                                                                </SELECT>
																<br/>
                                                                   <input type="checkbox" value="AVAILABLE" name="sample_cat_status"> Hide available sample order.


																
                                                            </div>
                                                            <button type="submit"> Submit </button>
                                                        </div>
                                                        </form>			
                                                    </div>

                                                    <?php
                                                }

                                                function pd_order_with_smaple_submit() {

                                                    pd_order_with_smaple();

                                                    include('admin/connection.php');

                                                    $season = $_POST['season'];



                                                    $condition = '';
                                                    if (isset($_POST['sample_cat_status']) && $_POST['sample_cat_status'] == 'AVAILABLE') {
                                                        $approval = $_POST['sample_cat_status'];
                                                        $condition.=" AND sample_cat_status <> '$approval' ";
                                                    }


                                                    $sql = "SELECT ord.*, po.file_name, po.file_path	  FROM [view_im_order_with_sample] ord
                                                            LEFT OUTER JOIN [tbl_ref_file_path] po ON ord.order_id=po.order_id and field_name='PO' and status=1
                                                            WHERE (ord.ord_season+CONVERT(varchar,ord.ord_season_year))='$season'"
                                                            . " AND ord.order_id not in(SELECT order_id from [tbl_pd_order_with_sample_check]) "
                                                            . $condition;



                                                    /*   $sql = "SELECT *	  FROM [view_im_order_with_sample]
                                                      WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'"
                                                      . " AND order_id not in(SELECT order_id from [tbl_pd_order_with_sample_check]) "; */

                                                    $table_name = "order_with_smaple_info";

                                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }

                                                    $count = odbc_num_rows($rs);
                                                    if ($count < 1) {
                                                        echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> </div>';
                                                    } else {
                                                        ?>


                                                        <form method="post" action="home.php">
                                                            <input type="hidden" name="sql" value="pd_hide_order_with_sample">
                                                            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                                                            <div class="span10">
                                                                <div class="widget">
                                                                    <div class="widget-title ">
                                                                        <div class="row">
                                                                            <div class="col-md-2">
                                                                                <h4 class="pull-center">Season : <?php echo $season; ?> </h4>

                                                                                <a href="write_excel.php" class="btn btn-success" id="excel" target="_blank">Export  <i class="fa fa-file-excel-o" title="Export to Excel" > </i></a>
                                                                            </div>
                                                                            <div class="col-md-10 text-right">
                                                                                <button type="submit" class="btn btn-link ">Click here </button> for don't Show Checked Order(s) Next time..
                                                                            </div>

                                                                        </div>
                                                                    </div>

                                                                    <div class = "padded table-responsive">

                                                                        <table class = 'table table-bordered report datatable ' id = 'datatable-4'>
                                                                            <tr><th nowrap><input type = 'checkbox' id = 'checkall' class = 'chk'>Order ID</th>
                                                                                <th nowrap>Shop Order</th>
                                                                                <th nowrap>Sample Order No</th>
																				<th nowrap>Sample Order ID</th>
                                                                                <th nowrap>PD SL NO</th>
																				<th nowrap>Available Status</th>
                                                                                <th nowrap>Cust. Code</th>
                                                                                <th nowrap>Cust. Name</th>
                                                                                <th nowrap>Apex Article</th>
                                                                                <th nowrap>Old Article</th>
                                                                                <th nowrap>Customer Item</th>
                                                                                <th nowrap>Customer Po.No</th>
                                                                                <th>Last</th>
                                                                                <th>Currency</th>
                                                                                <th>Price</th>
                                                                                <th>Quantity</th>
                                                                                <th width = '70px'nowrap>CD Date</th>
                                                                                <th width = '70px'nowrap>PD Date</th>
                                                                                <th width = '70px' nowrap>RD Date</th></tr>
                                                                            <thead></thead><tbody>
                                                                                <?php
                                                                                while (odbc_fetch_array($rs)) {

                                                                                    $order_id = odbc_result($rs, "order_id");
                                                                                    $sample_order_no = odbc_result($rs, "sample_order_no");
                                                                                    $cust_code = odbc_result($rs, "cust_code");
                                                                                    $cust_name = odbc_result($rs, "cust_name");
                                                                                    $cust_po_no = odbc_result($rs, "cust_po_no");
                                                                                    $po_ref_no = odbc_result($rs, "po_ref_no");
                                                                                    $order_receive_date = odbc_result($rs, "order_receive_date");
                                                                                    $cd_date = odbc_result($rs, "cd_date");
                                                                                    $pd_date = odbc_result($rs, "pd_date");
                                                                                    $shop_order_no = odbc_result($rs, "shop_order_no");
                                                                                    $work_status = odbc_result($rs, "work_status");
                                                                                    $confirm_status = odbc_result($rs, "confirm_status");
                                                                                    $order_type = odbc_result($rs, "order_type");
                                                                                    $Priority = odbc_result($rs, "Priority");
                                                                                    $cust_item_no = odbc_result($rs, "cust_item_no");
                                                                                    $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                                                    $old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
                                                                                    $last = odbc_result($rs, "last");
                                                                                    $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                                                    $upper_leather_2 = odbc_result($rs, "upper_leather_2");
                                                                                    $lining = odbc_result($rs, "lining");
                                                                                    $outsole_article = odbc_result($rs, "outsole_article");
                                                                                    $socks = odbc_result($rs, "socks");
                                                                                    $pre_shop_order_ref = odbc_result($rs, "pre_shop_order_ref");
                                                                                    $currency = odbc_result($rs, "currency");
                                                                                    $totalqty = odbc_result($rs, "totalqty");
                                                                                    $price = round(odbc_result($rs, "price"), 2);
                                                                                    $update_status = odbc_result($rs, "update_status");
                                                                                    $rd_date = odbc_result($rs, "rd_date");
                                                                                    
                                                                                    $file_path=odbc_result($rs, "file_path");
                                                                                    $file_name=odbc_result($rs, "file_name");
																					$available_status=odbc_result($rs,"sample_cat_status");
																					$sample_order_id=odbc_result($rs,"sample_order_id");

                                                                                    $pd_sl_no = odbc_result($rs, "pd_sl_no");

                                                                                    $r = date("d-M-Y", strtotime($rd_date));
                                                                                    if ($r == '01-Jan-1970') {
                                                                                        $r = '';
                                                                                    }
                                                                                    $PD = date("d-M-Y", strtotime($pd_date));
                                                                                    if ($PD == '01-Jan-1970') {
                                                                                        $PD = '';
                                                                                    }
                                                                                    echo "<tr><td><input type='checkbox' class='chk' name='order_id[]' value='" . $order_id . "'>  " . $order_id . "</td>";
                                                                                    echo "<td nowrap>" . $shop_order_no . "</td>";
                                                                                    echo "<td nowrap>" . $sample_order_no . "</td>";
                                                                                    echo "<td nowrap>" . $sample_order_id . "</td>";
                                                                                    
																					echo "<td nowrap>" . $pd_sl_no . "</td>";
																					echo "<td nowrap>" . $available_status . "</td>";

                                                                                    echo "<td>" . $cust_code . "</td>";
                                                                                    echo "<td nowrap>" . $cust_name . "</td>";
                                                                                    echo "<td nowrap>" . $apex_sales_part . "</td>";
                                                                                    echo "<td>" . $old_apex_aritcle . "</td>";
                                                                                    echo "<td nowrap>" . $cust_item_no . "</td>";
                                                                                    if($file_name==''){
                                                                                        echo "<td nowrap>" . $cust_po_no . "</td>";
                                                                                    }else{
                                                                                        echo '<td nowrap class="text-right"><a target = "_blank" href="' . $file_path . '">' . $cust_po_no . '<span class="text-right"></a></span></td>';
                                                                                    }
                                                                                    
                                                                                    echo "<td>" . $last . "</td>";
                                                                                    echo "<td>" . $currency . "</td>";
                                                                                    echo "<td>" . $price . "</td>";
                                                                                    echo "<td>" . $totalqty . "</td>";
                                                                                   
                                                                                    $x = date("d-M-Y", strtotime($cd_date));
                                                                                    echo "<td nowrap>'" . $x . "</td>";
                                                                                    echo "<td nowrap>'" . $PD . "</td>";
                                                                                    echo "<td nowrap>'" . $r . "</td></tr>";
                                                                                }
                                                                                ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>


                                                    <script type="text/javascript">
                                                        $(function () {
                                                            $("#checkall").on("change", function () {
                                                                if ($(this).is(":checked")) {
                                                                    $(".chk").prop("checked", true);
                                                                } else {
                                                                    $(".chk").prop("checked", false);

                                                                }
                                                            });
                                                        })
                                                    </script>
                                                    <?php
                                                }
                                            }


                                            function pd_hide_order_with_sample() {

                                                include('admin/connection.php');
                                                $user_id = $_SESSION['SESS_MEMBER_ID'];

                                                if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                                    $msg = "Form Already Submitted ";
                                                    message($msg);
                                                    return false;
                                                endif;
                                                $_SESSION['prevFormID'] = $_POST['user_from_id'];
                                                $Return = odbc_autocommit($conn_db, FALSE);

                                                 if (isset($_POST['order_id'])) {
                                                    $val = "";
                                                    foreach ($_POST['order_id'] as $value) {
                                                        //$val.="($value,'$user_id'), ";
                                                        
                                                         $sql="INSERT INTO tbl_pd_order_with_sample_check(order_id, user_id) values ($value,'$user_id') ";
                                                    odbc_exec($conn_db,$sql);
                                                    }
//                                                    $val=rtrim($val,", ");
//                                                    $sql="INSERT INTO tbl_pd_order_with_sample_check(order_id, user_id) values ".$val;
//                                                    odbc_exec($conn_db,$sql);
                                                }
                                                if (!odbc_error()) {
                                                    odbc_commit($conn_db);
                                                    echo '<script language="javascript"> alert("Operation Successfully Complete"); </script>';
                                                } else
                                                    odbc_rollback($conn_db);
                                                odbc_close($conn_db);


//                                                echo "<pre>";
//                                                print_r($_POST);
//                                                echo "</pre>";
                                            }
                                            