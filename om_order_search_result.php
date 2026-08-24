
<?php

include('admin/connection.php');
include('include/function_common.php');

$input=trim($_GET["input"]);
$user_id=trim($_GET["user_id"]);
$field_name=trim($_GET["field_name"]);


	include('admin/connection.php');
/*
$sql="SELECT *
  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code
  WHERE [update_status]=1 AND [order_status]=1 and a.$field_name like('%$input%') and 
  b.im_responsable in('$user_id') order by order_id desc ";
*/

                //Previous 2023/10/18
					$sql="SELECT sl, order_id, cwd_date, shop_order_no, work_status, ifs_entry_date, technical_sheet_status,
				 om_status, packing_status, cutting_knife, om_remarks,
				 user_id, entry_date FROM tbl_om_data where $field_name like('%$input%')"; 
				
				//modify by SKB20231018
			/*	$sql = "SELECT a.sl, a.order_id, a.shop_order_no,b.cust_name,b.apex_code,b.cd_date,b.pd_date,b.apex_sales_part,b.last,c.group_no,b.totalqty,b.ord_season+convert(varchar(20),b.ord_season_year)as Order_season, a.om_remarks,a.user_id, a.entry_date FROM tbl_om_data a, tbl_released_order_om b,tbl_sample_info c where a.order_id=b.order_id and b.sample_order_no=c.sample_order_no and $field_name like('%$input%')";   */
					
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							if($count<=0){
							echo '<div class="alert alert-worning"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!! </strong> There is no result found where '.$field_name.' like '.$input.' </div>';
	
							}else{
								
								echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
								
								echo "<table class='table' id='order_summary'>";
								echo "<tr><th>Order ID</th>";
								
								echo "<th>shop_order_no</th>";
								echo "<th>work_status</th>";
								echo "<th>OM_status</th>";
								
								echo "<th width='70px'>Action</th><tr>";
								
								while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
								$work_status=odbc_result($rs,"work_status");
								$shop_order_no=odbc_result($rs,"shop_order_no");
								$om_status=odbc_result($rs,"om_status");

								echo "<tr><td>".$order_id."</td>";
								echo "<td>".$shop_order_no."</td>";
								echo "<td>".$work_status."</td>";
								echo "<td>".$om_status."</td>";
								
								echo "<td><form method='POST' action='home.php' id='om_data_edit' name='om_data_edit'><input type='hidden' name='sql' value='om_data_update_form'>
								<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' id='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td><tr>";
							
							}
					}
	?>
		 </div>
	
	</form>
	</div>
	