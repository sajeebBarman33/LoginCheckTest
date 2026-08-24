
<?php
require_once('admin/auth.php');

include('admin/connection.php');
include('include/function_common.php');

$input = trim($_GET["input"]);
$user_id = trim($_GET["user_id"]);
$field_name = trim($_GET["field_name"]);

/* For Details Export  Start */

$columns = '';
 $query = " SELECT  element from [view_sample] where isnull(element,'') <>'' group by element;";
$rs = odbc_exec($conn_db, $query);
while (odbc_fetch_row($rs)) {
    $val = odbc_result($rs, 'element');
    $columns.= $val . ",";
}

$columns = rtrim($columns, ",");

$sql_dtls = "select [sample_order_no] ,[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[pair],[size],[sock_label],[sock_design],[request_date]
      ,[delivery_date],[pd],[dispatch_date],[sample_status],[approval],[agent_responsable],[user_name],[entry_date],[update_date],[bom_no],  $columns  
	  from (
     SELECT	 material,element,sample_order_id,[sample_order_no],[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[pair],[size],[sock_label]
      ,[sock_design],[request_date],[delivery_date],[pd],[dispatch_date],[sample_status],[approval],[agent_responsable],[picture],[valid],[user_name]
	  ,[entry_date],[update_date],[bom_no]
	FROM [view_sample_all] WHERE  $field_name like('%$input%')
	) as X
	PIVOT (
    min(material)
    for element in ($columns)
	) as PVT order by sample_order_id;
	";

$table_name = "Sample_Search_Result";
$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = $table_name;
$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql_dtls;



if ($_SESSION['SESS_AREA'] == "IM") {
    $sql = "SELECT *  FROM [view_sample_all] a LEFT JOIN tbl_customer_access b ON a.cust_code=b.cust_code  WHERE  a.$field_name like('%$input%') and   b.user_id in('$user_id') order by sample_order_id desc ";
} else {

    $sql = "SELECT *  FROM [view_sample_all] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE  a.$field_name like('%$input%') order by sample_order_id desc ";
}



$rs = odbc_exec($conn_db, $sql);
if (!$rs) {
    exit("Error in SQL" . $rs);
}

$count = odbc_num_rows($rs);

if ($count < 1) {
    echo '<div class="alert alert-worning"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!! </strong> There is no result found where ' . $field_name . ' like ' . $input . ' </div>';
} else {
    //echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>	';
    echo '<div class="headerbar"><h5> Total ' . $count . ' record/s found.</h5></div>';

    echo "<table class='table' id='order_summary'>";
    echo "<tr><th>SL</th>";
    echo "<th>Order No</th>";
    echo "<th>Cust Code</th>";
    echo "<th>Cust. Name</th>";
    echo "<th>Apex Artical</th>";
    echo "<th>Old Artical</th>";
    echo "<th>Last</th>";
    echo "<th width='70px'>Action</th><tr>";

    while (odbc_fetch_array($rs)) {

        $sl = odbc_result($rs, "sl");
        $sample_order_id = odbc_result($rs, "sample_order_id");
        $sample_order_no = odbc_result($rs, "sample_order_no");
        $cust_code = odbc_result($rs, "cust_code");
        $cust_name = odbc_result($rs, "cust_name");

        $apex_sales_part = odbc_result($rs, "apex_sales_part");
        $old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
        $last = odbc_result($rs, "last");



        echo "<tr><td><a href='home.php?sample_id=" . $sample_order_id . "' target='__Blank'> " . $sample_order_id . "</a></td>";
        echo "<td>" . $sample_order_no . "</td>";
        echo "<td>" . $cust_code . "</td>";
        echo "<td>" . $cust_name . "</td>";
        echo "<td>" . $apex_sales_part . "</td>";
        echo "<td>" . $old_apex_aritcle . "</td>";
        echo "<td>" . $last . "</td>";

        echo "<td>";
        echo "<form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='sample_update'>
		<input type='hidden' name='action' value='Update'><input type='hidden' name='sample_order_id' value='" . $sample_order_id . "'><button type='submit' name='submit' value='Edit'>Edit</button></form>";

        echo "</td></tr>";


        //	echo "<td><form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>		<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td><tr>";
    }

    echo "</table>";
}
?>
</div>

</form>
</div>
