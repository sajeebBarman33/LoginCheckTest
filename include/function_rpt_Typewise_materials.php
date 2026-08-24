<?php
/**
*  order Material Report
INCLUDED FUNCTIONS
	1. type_wise_material
	2. type_wise_material_result
	
*/

function type_wise_material(){

echo '
		<form method="POST" action="home.php" name="typewise_material">
		<input type="hidden" name="sql" value="sql_typewise_material">
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<!--
					<li><a><img alt="" src="images/datatransfer.png" title="Save"></a></li>
				<button type="submit" id="o_m_s" value="Save">
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
					</button>
				
				</button>
				<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
				
				-->
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
				<li>
				</li>
			</ul>

		</div>

<div class="main-area">


<div class="headerbar">
		<div class="container-fluid">
			<div class="row-fluid">
			
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
							Type Wise Material
						</div>
						<div class="padded">

							<table class="report">
										<tr>
										<td>
										Date From : 
										</td>
										<td>
										<input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" />
										</td>
										<td>
										Order Type :<select name="order_type" id="order_type" >
												<option value="NEW"> NEW </option>
												<option value="REPEAT"> REPEAT </option>
												<option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
												<option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
												<option value="ALL"> ALL </option>
											</select>
										
										</td>
										</tr>
										
									<tr>
										<td>
										Date To :
										</td>
										<td>
										<input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  />
										</td>
										
										</tr>
										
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
			

		</form>';

}


function type_wise_material_result(){
	echo '
	<div class="row-fluid">
	
		<div class="span12">
			<div class="widget">
				<div class="widget-title">
				
						<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>		
				</div>
				<div class="padded">';
	
	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];
	
	$order_type=$_POST['order_type'];
		if($order_type=='ALL'){
		$query=" SELECT tbl_order.last, tbl_order.apex_sales_part, tbl_order.upper_leather_1, tbl_order.upper_leather_2, tbl_order.upper_leather_3, tbl_order.upper_leather_4, tbl_order.upper_leather_5, tbl_order.socks, tbl_order.lining, tbl_order.lining2, tbl_order.outsole_article, tbl_order.cust_code, tbl_order.order_type, tbl_order.totalqty, tbl_order.cust_name, tbl_order.order_id,tbl_order.shop_order_no
				 FROM   tbl_order tbl_order
				 WHERE tbl_order.cd_date BETWEEN '$from' AND '$to'
				 ORDER BY tbl_order.order_type, tbl_order.last, tbl_order.apex_sales_part, tbl_order.cust_code ";
				 
		}else{
		$query=" SELECT tbl_order.last, tbl_order.apex_sales_part, tbl_order.upper_leather_1, 		tbl_order.upper_leather_2, tbl_order.upper_leather_3, tbl_order.upper_leather_4, tbl_order.upper_leather_5, tbl_order.socks, tbl_order.lining, tbl_order.lining2, tbl_order.outsole_article, tbl_order.cust_code, tbl_order.order_type, tbl_order.totalqty, tbl_order.cust_name, tbl_order.order_id,tbl_order.shop_order_no
				 FROM   tbl_order tbl_order
				 WHERE tbl_order.cd_date BETWEEN '$from' AND '$to' and tbl_order.order_type='$order_type'
				 ORDER BY tbl_order.order_type, tbl_order.last, tbl_order.apex_sales_part, tbl_order.cust_code ";

		}
	
$table_name="order_with_smaple_info";
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='MATERIAL DETAILS';
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query;
	
		
		
	$daterange="Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));
	
		$filename='orodertype_wise_material'; 
		$title="Order Type [ ".$order_type." ] wise Material Details";
		crystalreport($filename,$query,$title,$daterange);
		
		
		echo '
				</div>
			</div>
		</div>
	</div>
	</div>
	';
}

?>