<style>
	.table-responsive
{
    overflow-x: auto;
    overflow-y: auto;
}
</style>
<?php
/* Function for GET Invoice Information form IFS */


function search_inv_wise_order(){

	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="search_inv_wise_order">
		<input type="hidden" name="sql" value="sql_search_inv_wise_order">
		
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
			<h4> Customer Order with Invoice </h4>
		</div>
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
						<h4>Customer Date wise Delivery Status</h4>
						
						</div>
						
						<div class="padded">
						
							<button type="submit"> Submit </button>
	
								<table class="report">
								<tr>
								<td>
								CD Date From : 
								</td>
								<td>
								<input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd" required="required"/>
								</td>

							</tr>
								
							<tr>
								<td>
								CD Date To :
								</td>
								<td>
								<input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"  required="required"/>
								</td>
							</tr>
								
							<tr>
							<tr><td> CUSTOMER</td><td>
								 <SELECT class="input-big" required="required" id="cust" name="cust_code" >
								<option value="All">All</option> 
								<?php
									
									if($_SESSION["SESS_PREVELIGE"]=="admin"){
									
									$sql="SELECT * FROM tbl_customer order by cust_code";
									
									}else{
									$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') order by cust_code";			
									}
									
									
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$sl=odbc_result($rs,"sl");
												$cust_code=odbc_result($rs,"cust_code");
												$cust_name=odbc_result($rs,"cust_name");
												
												echo '<option value="'.$cust_code.'">'.$cust_name.'</option>';			
											}
											
								?>
								
								</select></td></tr>
								
								<tr><td> Shop Order No</td><td>
								 <SELECT class="input-big" required="required" id="shop_order_no" name="shop_order_no" >
								<option value="All">All</option> 
								<?php
									
									
									$sql="SELECT shop_order_no FROM tbl_order GROUP BY shop_order_no order by shop_order_no";
									
									
									
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$shop_order_no=odbc_result($rs,"shop_order_no");
												
												echo '<option value="'.$shop_order_no.'">'.$shop_order_no.'</option>';			
											}
											
								?>
								
								</select></td></tr>
								
							</table>
						</div>
					</div>
				</div>
				
			</div>
		
		</form>
		<?php
}


function sql_search_inv_wise_order(){


	require("admin/connection.php");
	
	$user_id		=$_SESSION["SESS_MEMBER_ID"];
	$from			=$_POST["date_from"];
	$to				=$_POST["date_to"];
	$cust_code		=$_POST["cust_code"];
	$shop_order_no	=$_POST["shop_order_no"];
	
	$condition='';
	if($cust_code<>'All'){
		$condition.=" AND cust_code ='$cust_code'";
	}
	
	if($shop_order_no<>'All'){
		$condition.=" AND shop_order_no = '$shop_order_no'";
	}
	
	$SQL="SELECT [sl]
      ,[order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[cwd_date]
      ,[shop_order_no]
      ,right([shop_order_no],4) as SEASON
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
      ,[sample_order_id]
      ,[sample_order_no]
	  FROM tbl_order
			WHERE order_status=1 AND cd_date BETWEEN '$from' AND '$to'
			";
	$SQL.=$condition;
	$SQL.="ORDER BY agent_responsible,pd_date";
	
	$rs_oms=odbc_exec($conn_db,$SQL);
	if($rs_oms){
		
	?>
		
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
			<h4>Customer Order With Invoice Information </h4>
		</div>
	</div>
	
	<div class="container-fluid">
		<div class="row-fluid">
				
		<div class="widget">
			<div class="widget-title">
				<h4>Result</h4>
					<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('order_with_invoice', 'order_with_invoice')"></a>
			
			</div>
						
		<div class="padded">
			<div id="progress" style=" height:5px;border:1px solid #ccc;"></div>
			<div id="information" style=""></div>
			
			<div class="table-responsive table-bordered">			
				<table class="table table-condensed" id="order_with_invoice" width=100%>
				<tr>
					<th>Order ID</th>
					<th>Season</th>
					<th>Shop Order No</th>
					<th>Customer</th>
					<th>Agent</th>
					<th>Article</th>
					<th>Last</th>
					<th>Upper</th>
					<th>Lining</th>
					<th>Lining 2</th>
					<th>Sock</th>
					<th>Outsole</th>
					<th>Cust. Item</th>
					<th>cust. Order</th>
					<th>Price</th>
					<th>CD Date</th>
					<th>PD Date</th>
					<th>Order Qty</th>
					<th class="alert-success">Invoice No</th>
					<th class="alert-success">Invoice Date</th>
					<th class="alert-success">Invoice Qty</th>
				</tr>
		<?php
			
			 $Invoice_Date='';
			 $Invoice_No='';
			 $Invoice_Qty='';
		
		$total=odbc_num_rows($rs_oms);
		$i=0;
			
		while(odbc_fetch_row($rs_oms)){
			
			$order_id		= odbc_result($rs_oms,'order_id');
			$cust_code		= odbc_result($rs_oms,'cust_code');
			$season			= odbc_result($rs_oms,'season');
			$cust_name		= odbc_result($rs_oms,'cust_name');
			$agent_responsible= odbc_result($rs_oms,'agent_responsible');
			$shop_order_no	= odbc_result($rs_oms,'shop_order_no');
			$apex_sales_part= odbc_result($rs_oms,'apex_sales_part');
			$last			= odbc_result($rs_oms,'last');
			$upper_leather_1= odbc_result($rs_oms,'upper_leather_1');
			$lining			= odbc_result($rs_oms,'lining');
			$lining_2		= odbc_result($rs_oms,'lining2');
			$socks			= odbc_result($rs_oms,'socks');
			$outsole_article= odbc_result($rs_oms,'outsole_article');
			$cust_item_no	= odbc_result($rs_oms,'cust_item_no');
			$cust_po_no		= odbc_result($rs_oms,'cust_po_no');
			$price			= round(odbc_result($rs_oms,'price'),2);
			$cd_date		= odbc_result($rs_oms,'cd_date');
			$pd_date		= odbc_result($rs_oms,'pd_date');
			$totalqty		= odbc_result($rs_oms,'totalqty');
			
			$Query="select  coi.IDENTITY Cust_Id, coi.NAME Cust_Name, coi.DESCRIPTION Apex_Sales_Part, coi.ORDER_NO Shop_Order_No, sh.APEX_INV_NO Invoice_No, to_char(coi.INVOICE_DATE,'yyyy-mm-dd') Invoice_Date, sum(coi.INVOICED_QTY) Invoice_Qty
				From ifsapp.CUSTOMER_ORDER_INV_JOIN coi
				, ifsapp.SHIPMENT_ORDER_LINE sol, ifsapp.SHIPMENT sh
				where coi.IDENTITY like 'U1CEX%'
				and coi.ORDER_NO like nvl ('$shop_order_no','%')
				and coi.DESCRIPTION like nvl ('$apex_sales_part','%')
				and coi.IDENTITY like nvl ('$cust_code','%')
				and COI.CLIENT_STATE in ('PaidPosted','PostedAuth')
				and SOL.SHIPMENT_ID=SH.SHIPMENT_ID
				and SOL.ORDER_NO=coi.ORDER_NO
				and DECODE(nvl(coi.charge_seq_no, coi.rma_charge_no) ,null, 'FALSE', 'TRUE') = 'FALSE'
				group by  coi.IDENTITY , coi.NAME , coi.DESCRIPTION , coi.ORDER_NO , sh.APEX_INV_NO ,coi.INVOICE_DATE";
			$tt=0;
			$trs=odbc_exec($conn_ifs,$Query);
			$tt=best_odbc_num_rows($trs);
			
			 if($tt>0){
			 $rs=odbc_exec($conn_ifs,$Query);
					while(odbc_fetch_row($rs)){
					
						echo '<tr>
							<td>'.$order_id.'</td>
							<td>'.$season.'</td>
							<td>'.$shop_order_no.'</td>
							<td>'.$cust_name.'</td>
							<td>'.$agent_responsible.'</td>
							<td>'.$apex_sales_part.'</td>
							<td>'.$last.'</td>
							<td>'.$upper_leather_1.'</td>
							<td>'.$lining.'</td>
							<td>'.$lining_2.'</td>
							<td>'.$socks.'</td>
							<td>'.$outsole_article.'</td>
							<td>'.$cust_item_no.'</td>
							<td>'.$cust_po_no.'</td>
							<td>'.$price.'</td>';
							if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
								echo '<td></td>';
							}else{
								echo '<td>'.date('d-M-Y',strtotime($cd_date)).'</td>';
							}
							if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
								echo '<td></td>';
							}else{
								echo '<td>'.date('d-M-Y',strtotime($pd_date)).'</td>';
							}
							
					echo '	<td>'.$totalqty.'</td>
							<td class="alert-success">'.odbc_result($rs,'Invoice_No').'</td>
							<td class="alert-success">'.date('d-M-Y',strtotime(odbc_result($rs,'Invoice_Date'))).'</td>
							<td class="alert-success">'.odbc_result($rs,'Invoice_Qty').'</td>
						  </tr>';
					
					}
				}else{
				
						echo '<tr>
							<td>'.$order_id.'</td>
							<td>'.$season.'</td>
							<td>'.$shop_order_no.'</td>
							<td>'.$cust_name.'</td>
							<td>'.$agent_responsible.'</td>
							<td>'.$apex_sales_part.'</td>
							<td>'.$last.'</td>
							<td>'.$upper_leather_1.'</td>
							<td>'.$lining.'</td>
							<td>'.$lining_2.'</td>
							<td>'.$socks.'</td>
							<td>'.$outsole_article.'</td>
							<td>'.$cust_item_no.'</td>
							<td>'.$cust_po_no.'</td>
							<td>'.$price.'</td>';
							
							if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
								echo '<td></td>';
							}else{
								echo '<td>'.date('d-M-Y',strtotime($cd_date)).'</td>';
							}
							if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
								echo '<td></td>';
							}else{
								echo '<td>'.date('d-M-Y',strtotime($pd_date)).'</td>';
							}
							
					echo '	<td>'.$totalqty.'</td>
							<td class="alert-primary"></td>
							<td class="alert-primary"></td>
							<td class="alert-primary"></td>
						  </tr>';
					
				}
			
				$i++;
					$percent = intval(($i*100)/$total)."%";
					// Javascript for updating the progress bar and information
					echo '<script language="javascript"> document.getElementById("progress").innerHTML="<div style=\"width:'.$percent.';height:5px;background-color:green;\">&nbsp;</div>";';
					if ($i!=$total)
					echo 'document.getElementById("information").innerHTML="'.$i.' row(s) processed on '.$total.'. Process '.$percent.' completed";</script>';
					else
					echo 'document.getElementById("information").innerHTML=" Process '.$percent.' Completed .";	</script>';
					// document.getElementById("progress").innerHTML="<div style=\"width:0%;height:5px;background-color:green;\">&nbsp;</div>";
			}	
		echo '</table>';
	}
	
	
	?>
		</div>
	</div>
	</div>
	
	<?php
}


?>

