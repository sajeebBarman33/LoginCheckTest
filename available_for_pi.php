<?php
include("home.php");

$user_id = $_SESSION['SESS_MEMBER_ID'];

if (isset($_POST["pi_submit"])) {
    $pre = date("Y");
    include("admin/connection.php");
    $sql = "SELECT MAX(sl) + 1 AS total FROM tbl_pi_main";
    $rs = odbc_exec($conn_db, $sql);
    $total = 1; // Default value in case there are no existing rows
    if (odbc_fetch_row($rs)) {
        $total = odbc_result($rs, "total");
    }

    $pi_no = $pre . '/' . $total;
    echo $pi_no;
    $currdate = date("Y/m/d");
    $remarks = trim($_POST["remarks"]);
    $InsertsqlMain = "Insert into tbl_pi_main values('$pi_no','','','','','$user_id','$currdate','',1,'$remarks') ";
    $maininsertResult = odbc_exec($conn_db, $InsertsqlMain);

    if (isset($_POST["selected_orders"])) {
        $selectedOrders = $_POST["selected_orders"];

        foreach ($selectedOrders as $index => $orderId) {
            $orderId = intval($orderId);
            $deliveryDate = date('Y-m-d', strtotime($_POST["deliveryDate"][$index]));

            $sql = "SELECT a.order_id, a.apex_code, a.cust_code, f.cust_address, a.cust_name, a.apex_sales_part, a.cust_item_no, a.order_receive_date, 
                    (a.upper_leather_1 + '/ ' + a.lining + '/' + a.outsole_article) AS Data, a.cd_date, b.carton_qty, c.Size_range, a.totalqty, a.price, 
                    (a.totalqty * a.price) AS Total_cost, a.po_ref_no, (a.totalqty * d.gross_weight) AS Gross_weight, (a.totalqty * d.net_weight) AS Net_weight, 
                    (a.totalqty * d.cbm) AS CBM, a.currency, e.NCD, ((a.totalqty * a.price) * (e.NCD / 100)) AS discount, a.order_status 
                    FROM tbl_order a 
                    JOIN view_total_carton_qty b ON a.order_id = b.order_id 
                    JOIN view_for_size_range c ON a.shop_order_no = c.ORDER_NO 
                    JOIN tbl_PI_weight_info d ON a.apex_sales_part = d.apex_sales_part 
                    JOIN tbl_cn_ncd_commission e ON a.cust_code = e.cust_code 
                    JOIN tbl_customer f ON a.cust_code = f.cust_code 
                    WHERE a.order_id = $orderId";

            $result = odbc_exec($conn_db, $sql);

            if ($result && odbc_fetch_row($result)) {
                $order_id = odbc_result($result, "order_id");
                $cust_code = odbc_result($result, "cust_code");
                $cust_name = odbc_result($result, "cust_name");
                $apex_code = odbc_result($result, "apex_code");
                $cust_address = odbc_result($result, "cust_address");
                $po_ref_no = odbc_result($result, "po_ref_no");
                $apex_sales_part = odbc_result($result, "apex_sales_part");
                $cust_item_no = odbc_result($result, "cust_item_no");
                $order_receive_date = odbc_result($result, "order_receive_date");
                $carton_qty = odbc_result($result, "carton_qty");
                $size_range = odbc_result($result, "Size_range");
                $totalqty = odbc_result($result, "totalqty");
                $price = odbc_result($result, "price");

                $insertSql = "INSERT INTO [AFLDB].[dbo].[tbl_PI_list]
                              ([pi_no], [order_id], [cust_code], [cust_name], [cust_address], [apex_code], [po_ref_no], [apex_sales_part], [cust_item_no], 
                               [order_receive_date], [data], [carton_qty], [size], [totalqty], [pi_status], [user_id], [delivery_date])
                              VALUES
                              ('$pi_no', '$orderId', '$cust_code', '$cust_name', '$cust_address', '$apex_code', '$po_ref_no', '$apex_sales_part', '$cust_item_no', 
                               '$order_receive_date', '', '$carton_qty', '$size_range', '$totalqty', 1, '$user_id', '$deliveryDate')";
                $insertResult = odbc_exec($conn_db, $insertSql);

                if ($insertResult) {
                    echo "Data for Order ID $orderId saved into tbl_pi_list.<br>";
                } else {
                    echo "Error saving data for Order ID $orderId into tbl_pi_list.<br>";
                }
            } else {
                echo "Error fetching data for Order ID $orderId.<br>";
            }
        }

        odbc_close($conn_db);
        header("Location: home.php?m=create_pi");
    }
}
?>

<div>
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
        </ul>
    </div>
    <form method="POST" action="">
        <div class="container-fluid" style="margin-left:90px ; margin-right:90px;">
            <h1 align="center">PI Info Dashboard</h1>
            <div class="scrollable-table-container" style="max-height: 400px; overflow-y: auto;">
                <div class="col-sm-6">
                    <div><button type="submit" name="pi_submit" class="btn btn-primary">Submit <i class="fa fa-arrow-right"></i></button></div>
                </div>
                <table class="table table-striped table-bordered table-responsible" id="datatable_PI">
                    <thead>
                        <th></th>
                        <th>CUSTOMER NAME</th>
                        <th>CUST PO REF</th>
                        <th>APEX SALES PART</th>
                        <th>CUSTOMER SALES PART</th>
                        <th>ORDER DATE</th>
                        <th>CUSTOMER DATE</th>
                        <th>DELIVERY DATE</th>
                        <th>DESCRIPTION</th>
                        <th>CART</th>
                        <th>SIZE</th>
                        <th>QTY</th>
                        <th>PRICE</th>
                    </thead>
                    <tbody>
                        <?php
                        include "admin/connection.php";
                        $cust_name = $_REQUEST["cust_name"] ;
                        $ord_season = $_REQUEST["ord_season"];
                        $ord_season_year = $_REQUEST["ord_season_year"];

                        $condition = "";
                        if ($cust_name != "") {
                            $condition .= " AND a.cust_name='$cust_name'";
                        }
                        if ($ord_season != "" && $ord_season_year != "") {
                            $condition .= " AND a.ord_season='$ord_season' AND a.ord_season_year='$ord_season_year'";
                        }

                        $sql = "SELECT
                            a.order_id,
                            a.apex_code,
                            a.cust_code,
                            a.cust_name,
                            a.apex_sales_part,
                            a.cust_item_no,
                            a.order_receive_date,
                            (a.upper_leather_1 + '/ ' + a.lining + '/' + a.outsole_article) AS Data,
                            a.ord_season,
                            a.ord_season_year,
                            a.cd_date,
                            b.carton_qty,
                            c.Size_range,
                            a.totalqty,
                            a.price,
                            (a.totalqty * a.price) AS Total_cost,
                            a.po_ref_no,
                            (a.totalqty * d.gross_weight) AS Gross_weight,
                            (a.totalqty * d.net_weight) AS Net_weight,
                            (a.totalqty * d.cbm) AS CBM,
                            a.currency,
                            e.NCD,
                            ((a.totalqty * a.price) * (e.NCD / 100)) AS discount,
                            a.order_status
                        FROM
                            tbl_order a
                        JOIN
                            view_total_carton_qty b ON a.order_id = b.order_id
                        JOIN
                            view_for_size_range c ON a.shop_order_no = c.ORDER_NO
                        JOIN
                            tbl_PI_weight_info d ON a.apex_sales_part = d.apex_sales_part
                        JOIN
                            tbl_cn_ncd_commission e ON a.cust_code = e.cust_code
                        WHERE
                            NOT EXISTS (
                                SELECT 1
                                FROM tbl_pi_list f
                                WHERE a.order_id = f.order_id
                            ) AND a.order_status = 1 $condition";
                        $rs = odbc_exec($conn_db, $sql);

                        while (odbc_fetch_row($rs)) {
                            $apex_code = odbc_result($rs, "apex_code");
                            $cust_code = odbc_result($rs, "cust_code");
                            $cust_name = odbc_result($rs, "cust_name");
                            $sales_part = odbc_result($rs, "apex_sales_part");
                            $cust_item_no = odbc_result($rs, "cust_item_no");
                            $order_receive_date = odbc_result($rs, "order_receive_date");
                            $cd_date = odbc_result($rs, "cd_date");
                            $carton_qty = odbc_result($rs, "carton_qty");
                            $Size_range = odbc_result($rs, "Size_range");
                            $totalqty = odbc_result($rs, "totalqty");
                            $price = odbc_result($rs, "price");
                            $po_ref_no = odbc_result($rs, "po_ref_no");
                            $data = odbc_result($rs, "data");
                        ?>
                            <tr>
                                <td><input type='checkbox' name='selected_orders[]' value="<?php echo odbc_result($rs, "order_id") ?>"></td>
                                <td><?php echo $cust_name ?></td>
                                <td><?php echo $po_ref_no ?></td>
                                <td><?php echo $sales_part ?></td>
                                <td><?php echo $cust_item_no ?></td>
                                <td><?php echo $order_receive_date ?></td>
                                <td><?php echo $cd_date ?></td>
                                <td><input type="date" name="deliveryDate[]" class="form-control" /></td>
                                <td><?php echo $data ?></td>
                                <td><?php echo $carton_qty ?></td>
                                <td><?php echo $Size_range ?></td>
                                <td><?php echo $totalqty ?></td>
                                <td><?php echo $price ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="container-fluid" style="margin-left:70px; margin-right:70px">
            <label>Remarks</label>
            <input type="text" name="remarks" class="form-control">
        </div>
    </form>
</div>
