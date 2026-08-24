
<?php
	require_once('../../admin/auth.php');
	
include('../../admin/connection.php');

$input=trim($_GET["input"]);
$user_id=trim($_GET["user_id"]);
$field_name=trim($_GET["field_name"]);



		if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
			$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE [update_status]=1 and a.$field_name like('%$input%') order by order_id desc ";
		}else{
			$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer_access b ON a.cust_code=b.cust_code  WHERE [update_status]=1 and a.$field_name like('%$input%') and   b.user_id in('$user_id') order by order_id desc ";
		}
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
	
		$count= odbc_num_rows($rs);
		
		if($count<1){
		echo '<div class="alert alert-worning"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!! </strong> There is no result found where '.$field_name.' like '.$input.' </div>';
		
		}else{
		
		echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
	
		echo "<table class='table' id='order_summary'>";
		echo "<tr><th>Order ID</th>";
		echo "<th>Cust Code</th>";
		echo "<th>Cust. Name</th>";
		echo "<th>Apex Artical</th>";
		echo "<th>Old Artical</th>";
		echo "<th>Customer Item</th>";
		echo "<th>Customer Po.No</th>";
		echo "<th>Last</th>";
		echo "<th width='70px'>Action</th><tr>";
		
		while (odbc_fetch_array($rs)){
		
		$sl=odbc_result($rs,"sl");
		$order_id=odbc_result($rs,"order_id");
		$cust_code=odbc_result($rs,"cust_code");
		$cust_name=odbc_result($rs,"cust_name");
		$cust_po_no=odbc_result($rs,"cust_po_no");
		$po_ref_no=odbc_result($rs,"po_ref_no");
		$order_receive_date=odbc_result($rs,"order_receive_date");
		$cd_date=odbc_result($rs,"cd_date");
		$cwd_date=odbc_result($rs,"cwd_date");
		$shop_order_no=odbc_result($rs,"shop_order_no");
		$work_status=odbc_result($rs,"work_status");
		$confirm_status=odbc_result($rs,"confirm_status");
		$order_type=odbc_result($rs,"order_type");
		$Priority=odbc_result($rs,"Priority");
		$cust_item_no=odbc_result($rs,"cust_item_no");
		$apex_sales_part=odbc_result($rs,"apex_sales_part");
		$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
		$last=odbc_result($rs,"last");
		$upper_leather_1=odbc_result($rs,"upper_leather_1");
		$upper_leather_2=odbc_result($rs,"upper_leather_2");
		$lining=odbc_result($rs,"lining");
		$outsole_article=odbc_result($rs,"outsole_article");
		$socks=odbc_result($rs,"socks");
		$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
		$currency=odbc_result($rs,"currency");
		$totalqty=odbc_result($rs,"totalqty");
		$price=odbc_result($rs,"price");
		$update_status=odbc_result($rs,"update_status");
	
	echo "<tr><td>".$order_id."</td>";
		echo "<td>".$cust_code."</td>";
		echo "<td>".$cust_name."</td>";
		echo "<td>".$apex_sales_part."</td>";
		echo "<td>".$old_apex_aritcle."</td>";
		echo "<td>".$cust_item_no."</td>";
		echo "<td>".$cust_po_no."</td>";
		echo "<td>".$last."</td>";
	
	echo "<td>";
		
		if(SeekRecord("tbl_om_data","order_id=$order_id AND  technical_sheet_status='Delivered to Floor' ")==false or $_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
		
		echo "<form method='POST' action='home_ib.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>
		<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form>";
		
		}else{
		echo "T.S. in Floor";
		}
		echo "</td><tr>";
			
		}
		
		echo "</table>";
	}	
	?>
		 </div>
	
	</form>
	</div>
	
	<?php

function SeekRecord($Table,$Condition)
{
include('../../admin/connection.php');

	if(isset($Table)){
		if(isset($Condition)){
			$query="SELECT * FROM $Table WHERE $Condition";
		}else{
		$query="SELECT * FROM $Table";
		}

		$result=odbc_exec($conn_db,$query);
		$num= best_odbc_num_rows($result);
		if($num>0){
			return true;
		}else{
			return false;
		}
	}
}


function best_odbc_num_rows($r1)  {

ob_start(); // block printing table with results

(int)$number=odbc_result_all($r1);

ob_clean(); // block printing table with results

return $number;

}



	
	?>
	