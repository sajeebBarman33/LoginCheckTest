


<?php

include("include/header.php");


if(isset($_GET["key"])){

	switch ($_GET["key"]) {
		case 'minimum_price_report':
			minimum_price_report();
			break;
	}
}


if(isset($_POST["sql"])){

	switch ($_POST["sql"]) {
		case 'minimum_price_report_submit':
			minimum_price_report_submit();
			break;
	}
}

function minimum_price_report(){

$user_id=$_SESSION["SESS_MEMBER_ID"];
include('include/function_common.php');
include('admin/connection.php');

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>
	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>MINIMUM PRICE REPORT</h4>
				</div>
			</div>
<div class="row-fluid">
	<div class="col-md-3">
		<form action="RDC.php" method="POST">
			<input type="hidden" name="sql" value="minimum_price_report_submit">
		
		<div class="panel panel-default">
		    <div class="panel-heading">
		    	<input type="radio" name="report_Type" value="report">Report
		    	<input type="radio" name="report_Type" value="summary">Summary

		    </div>
		    <div class="panel-body">
		        <table class="table">
		            <tr>
		                <th>SEASON</th>
		                <td>
		                    <select name="season" class="input-mini">
		                        <option value="SS">SS</option>
		                        <option value="AW">AW</option>
		                    </select>
		                    <select name="season_year"  class="input-mini">
		                        <?php 
		                        for($i=date("y")+1;$i>14;$i--){
		                            echo '<option value="'.$i.'">'.$i.'</option>';
		                        }
		                        ?>
		                    </select>
		                </td>
		            </tr>

		            <tr>
		                <th>Customer</th>
		                <td>
		                	<select name="cust_code" class="form-control">
		                		<option value=""></option>
		                	
		                	<?php 
		                	$sql="select c.* from tbl_customer c, tbl_customer_access ca where c.cust_code =ca.cust_code and ca.user_id='$user_id'";
		                		$r=odbc_exec($conn_db, $sql);
		                		while (odbc_fetch_row($r)) {
		                			$cust_code=odbc_result($r, "cust_code");
		                			$cust_name=odbc_result($r, "cust_name");
		                            echo '<option value="'.$cust_code.'">'.$cust_name.'</option>';
		                        }
		                        ?>
		                        </select>
		                </td>
		            </tr>

		            <tr>
		                <th>date 
		                	<select name="based_on" class="input-mini">
		                		<option value="cd_date">CD</option>
		                		<option value="pd_date">PD</option>
		                	</select>

		                </th>
		                <td>
		                	<input type="text" name="date_from" class="input-small datepicker">
		                	<input type="text" name="date_to" class="input-small datepicker">
		                </td>
		            </tr>
		            <tr>
		                <th>Article</th>
		                <td>
		                	<input type="text" name="apex_sales_part" class="form-control">
		                </td>
		            </tr>
		            <tr>
		                <th>Last</th>
		                <td>
		                	<input type="text" name="last" class="form-control">
		                </td>
		            </tr>
		            <tr>
		                <th>Group</th>
		                <td>
		                	<select name="group_no" class="form-control">
		                		<option value=""></option>
		                		<option value="Group 1">Group 1</option>
		                		<option value="Group 2">Group 2</option>
		                		<option value="Group 3">Group 3</option>
		                	</select>
		                </td>
		            </tr>
		        </table>
		    </div>
		    <div class="panel-footer">
		    	<button type="submit" class="btn btn-primary">Submit</button>
		    </div>
		</div>
	</form>
	</div>
</div>

<?php

}

function minimum_price_report_submit(){

?>
<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>
	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>MINIMUM PRICE REPORT</h4>
				</div>
			</div>
<div class="row-fluid">
	<div class="panel panel-default">
		    <div class="panel-heading">
		    	
		    </div>
		    <div class="panel-body table-responsive">

<?php

$user_id=$_SESSION["SESS_MEMBER_ID"];
include('include/function_common.php');
include('admin/connection.php');


$season=$_POST["season"];
$season_year=$_POST["season_year"];

$cond="";

$cust_code=$_POST["cust_code"];
if($cust_code!="")
	$cond=" AND cust_code='$cust_code'";

$based_on=$_POST["based_on"];


$date_from=$_POST["date_from"];
$date_to=$_POST["date_to"];
if($date_from!="" && $date_to!=""){
	$cond="AND $based_on between '$date_from' AND '$date_to'";
}
$apex_sales_part=$_POST["apex_sales_part"];
if($apex_sales_part!="")
	$cond=" AND apex_sales_part='$apex_sales_part'";
$last=$_POST["last"];
if($last!="")
	$cond=" AND last='$last'";
$group_no=$_POST["group_no"];
if($group_no!="")
	$cond=" AND group_no='$group_no'";

 $sql="SELECT order_id,	cust_name,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	totalqty,	price,	currency,	Minimum_Price,	Adjusted_Price
 FROM view_im_order_with_sample
 where ord_season='$season' and ord_season_year=$season_year $cond";


    
 $r=odbc_exec($conn_db, $sql);

 $f=odbc_num_fields($r);

 if($_POST["report_Type"]=="summary"){

 	echo '<table class="table table-borderd table-condensed table-datatable" id="datatable-3">
 		<thead>';

 		for($i=1;$i<=$f;$i++){
 			echo '<th>'. strtoupper(str_replace("_", " ",  odbc_field_name($r, $i))).'</th>';
 		}
 		echo '<th>ESTIMATE COST</th><th>ACTUAL COST</th>';
 		echo '</thead>
 		<tbody>
 		';

 	while (odbc_fetch_row($r)) {
 		$shop_order_no=odbc_result($r, "shop_order_no");
 		$ESTIMATE_COST=0;
 		$ACTUAL_COST=0;

 		if($shop_order_no!=""){
 		$ac_src=" ifsapp.SO_ACTUAL_COST_DETAILS_UIV SOCOST, ifsapp.SHOP_ORD so";
 		$ac_condi=" so.order_no = socost.order_no
         AND so.sequence_no = socost.sequence_no
         AND so.release_no = socost.release_no
         AND SOCOST.contract = 'UNIT1'
         AND SO.STATE = 'Closed'
         AND so.QTY_COMPLETE > 0
         AND socost.order_no='$shop_order_no'
		GROUP BY socost.ORDER_NO, so.QTY_COMPLETE";
 		$ac_return=" ROUND (SUM (ACCUM_COST) / QTY_COMPLETE,2) ACTUAL_COST";

 		$ACTUAL_COST=ReturnFieldValueIFS($ac_src,$ac_condi,$ac_return);

 		$ac_src=" ifsapp.SO_ACTUAL_COST_DETAILS_UIV SOCOST, ifsapp.SHOP_ORD so";
 		$ac_condi=" so.order_no = socost.order_no
         AND so.sequence_no = socost.sequence_no
         AND so.release_no = socost.release_no
         AND SOCOST.contract = 'UNIT1'
         AND SO.STATE = 'Closed'
         AND so.QTY_COMPLETE > 0
         AND socost.order_no='$shop_order_no'
		GROUP BY socost.ORDER_NO, so.QTY_COMPLETE";
 		$ac_return=" ROUND (SUM (ACCUM_COST) / QTY_COMPLETE,2) ACTUAL_COST";

 		$ESTIMATE_COST=ReturnFieldValueIFS("ifsapp.SHOP_ORDER_COST_BUCKET3 sob","order_no='$shop_order_no'","ROUND(sum(TOTAL_UNIT_COST),2) ESTIMATE_COST");
 		}// end if

 		echo '<tr>';

 		for($i=1;$i<=$f;$i++){
 			echo '<td>'.odbc_result($r,$i).'</td>';
 		}
 		echo '<td>'.$ESTIMATE_COST.'</td>
 			  <td>'.$ACTUAL_COST.'</td>
 			  </tr>';


 		
 	}
 	echo '</tbody></table>';


 }else{
 	ECHO '<a href="write_excel.php" id="excel" class="btn btn-mini btn-primary" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true">Excel</i></a>';

	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'minimum_price_report';
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

 	$style='class="table table-borderd table-condensed table-datatable" id="datatable-4"';
 	odbc_result_all($r, $style);
 }

	?>
</div>
</div>
</div>
	<?php
}





include("include/footer.php");

