<style>
/* 	.table-responsive
{
    overflow-x: auto;
    overflow-y: auto;
} */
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
								Based On : 
								</td>
								<td>
								<select name="based_on" required="required">
									<option value="cd_date" selected>CD Date</option>
									<option value="pd_date">PD Date</option>
									<option value="cust_po_date">PO Date</option>
								</select>
								</td>
								
								<td> Agent</td><td>
								 <SELECT class="input-big" required="required" id="agent_list" name="agent_responsible" >
								<option value="All">All</option> 
								<?php
									
									
									$sql="SELECT agent_responsible FROM tbl_order
										group by agent_responsible
									order by agent_responsible";
									
									
									
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$agent_responsible=odbc_result($rs,"agent_responsible");
												
												echo '<option value="'.$agent_responsible.'">'.$agent_responsible.'</option>';			
											}
											
								?>
								
								</select></td>

							</tr>
							
							<tr>
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd" required="required"/>
								</td>
								
								<td> CUSTOMER</td><td>
								 <SELECT class="input-big" required="required" id="cust_list" name="cust_code" >
									<option value="All">All</option> 
								</SELECT>
								</td>

							</tr>
								
							<tr>
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"  required="required"/>
								</td>
								
							<td align="right" >Shop Order No</td>
									<?php
/* 										
										$sql="SELECT shop_order_no FROM tbl_order where order_status=1";	
										$rs=odbc_exec($conn_db,$sql);
										if(!$rs)
											{exit("Error in SQL".$rs);}
											 $type_ahead_data='';
												while (odbc_fetch_row($rs))
												{
													$srf_no=odbc_result($rs,"shop_order_no");					
													$type_ahead_data.="&quot;".$srf_no."&quot;,";
												}
											 $type_ahead_data=rtrim($type_ahead_data,",");	 */
									?>
								<td>
								
								<input class="typeahead" id="shop_order_no" name="shop_order_no" type="text" data-provide="typeahead" autocomplete="off">
								<!--
								<input class="" id="shop" data-items="20" data-provide="typeahead" autocomplete="off" name="shop_order_no" placeholder="" data-source="[<?php echo $type_ahead_data;?>]" type="text">
								-->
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


function sql_search_inv_wise_order_OLD(){


	require("admin/connection.php");
	
	$user_id			=$_SESSION["SESS_MEMBER_ID"];
	$based_on			=$_POST["based_on"];
	$from				=$_POST["date_from"];
	$to					=$_POST["date_to"];
	$cust_code			=$_POST["cust_code"];
	$shop_order_no		=$_POST["shop_order_no"];
	$agent_responsible	=$_POST["agent_responsible"];
	
	$condition='';
	if($cust_code<>'All'){
		$condition.=" AND cust_code ='$cust_code'";
	}
	
	if($shop_order_no<>'All'){
		$condition.=" AND shop_order_no = '$shop_order_no'";
	}
	
	if($agent_responsible<>'All'){
		$condition.=" AND agent_responsible = '$agent_responsible'";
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
			WHERE order_status=1 AND $based_on BETWEEN '$from' AND '$to'
	";
	$SQL.=$condition;
	$SQL.="ORDER BY agent_responsible,cust_code, pd_date";
echo $SQL;	
	
	$rs_oms_2=odbc_exec($conn_db,$SQL);
	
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
				
				<h3>DELIVERY STATUS REPORT (<?php echo strtoupper($based_on); ?> WISE)</h3>
				<h5>Date Between :<?php echo $from. ' AND '. $to; ?></h4>
				<hr />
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
					<th class="alert-success">Sys. Invoice No</th>
					<th class="alert-success">Invoice No</th>
					<th class="alert-success">Invoice Date</th>
					<th class="alert-success">Invoice Qty</th>
					
				</tr>
		<?php
			
			 $Invoice_Date='';
			 $Invoice_No='';
			 $Invoice_Qty='';
		
		$total=odbc_num_rows($rs_oms_2);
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
			
	 $Query="
			SELECT to_char(COH.PRINT_DATE,'dd-Mon-yyyy') Invoice_Date,COH.IDENTITY Customer_ID, COH.NAME Customer_Name, 
				COU.ORDER_NO Shop_Order, COU.CATALOG_NO Article, COU.DESCRIPTION Article_Desc,COH.SHIPMENT_ID,SH.APEX_INV_NO,COH.INVOICE_NO,
				sum(COU.INVOICED_QTY) Invoice_Qty
			FROM 
				 ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH, 
				 ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou, 
				 ifsapp.SHIPMENT sh
			WHERE
				 COH.IDENTITY like 'U1CEX%' AND 
				 COH.SERIES_ID='CD' AND 
				 COU.INVOICE_ID=COH.INVOICE_ID AND 
				 COU.IDENTITY=COH.IDENTITY and cou.SALE_UM !='*'AND
				 SH.SHIPMENT_ID=COH.SHIPMENT_ID AND
				 SH.CONTRACT=COU.CONTRACT AND
				 COH.CONTRACT=COU.CONTRACT AND
				 COH.CONTRACT='UNIT1' AND
				 COU.DESCRIPTION='$apex_sales_part' AND
				 COU.ORDER_NO='$shop_order_no' AND
				 COH.IDENTITY='$cust_code'
			GROUP BY
				COH.PRINT_DATE, COH.IDENTITY, COH.NAME, COU.ORDER_NO, COU.CATALOG_NO,COU.DESCRIPTION, COH.SHIPMENT_ID, SH.APEX_INV_NO, COH.INVOICE_NO";
	

	// Add Date 08-11-2016
		$Query="
			SELECT S.ORDER_NO Shop_Order,  to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE, to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE, COH.IDENTITY Customer_ID, COH.NAME Customer_Name, 
                     COU.CATALOG_NO Article, COU.DESCRIPTION Article_Desc,COH.SHIPMENT_ID,SH.APEX_INV_NO,to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE, COH.INVOICE_NO,
                            sum(COU.INVOICED_QTY) INVOICED_QTY
               FROM   ifsapp.SHOP_ORD S left outer join ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on S.ORDER_NO= cou.order_no ,

                ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH,     ifsapp.SHIPMENT sh   
                            
                        WHERE   COH.IDENTITY like 'U1CEX%' 
                                AND COH.SERIES_ID='CD'
                                AND COU.INVOICE_ID=COH.INVOICE_ID 
                                AND COU.IDENTITY=COH.IDENTITY 
                                AND cou.SALE_UM !='*'
                                AND  SH.SHIPMENT_ID=COH.SHIPMENT_ID 
                                AND SH.CONTRACT=COU.CONTRACT 
                                AND COH.CONTRACT=COU.CONTRACT 
                                AND COH.CONTRACT='UNIT1' 
                                AND  S.ORDER_NO='$shop_order_no' 
                                 group by s.order_no,to_char(COH.PRINT_DATE,'dd-Mon-yyyy'), to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy')  , COH.IDENTITY  , COH.NAME  , 
                     COU.CATALOG_NO  , COU.DESCRIPTION  ,COH.SHIPMENT_ID,SH.APEX_INV_NO,to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy')  , COH.INVOICE_NO
                
		";
	
			$tt=0;
			$ts=odbc_exec($conn_ifs,$Query);
			$tt=best_odbc_num_rows($ts);
			
			//$trs=odbc_exec($conn_ifs,$Query);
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
							<td class="alert-success">'.odbc_result($rs,'INVOICE_NO').'</td>
							<td class="alert-success">'.odbc_result($rs,'APEX_INV_NO').'</td>
							<td class="alert-success">'.date('d-M-Y',strtotime(odbc_result($rs,'Invoice_Date'))).'</td>
							<td class="alert-success">'.odbc_result($rs,'Invoice_Qty').'</td>
							
						  </tr>';
							/* 
							<td class="alert-success">'.odbc_result($rs,'Upper_cutting').'</td>
							<td class="alert-success">'.odbc_result($rs,'Upper_Sewing').'</td>
							<td class="alert-success">'.odbc_result($rs,'Lasting').'</td>
							<td class="alert-success">'.odbc_result($rs,'Socks_Sewing').'</td>
							<td class="alert-success">'.odbc_result($rs,'MOCCASIN_FORMING').'</td>
						 */
					$totalqty=0;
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
					echo '<script language="javascript">
						console.log("'.$percent.'");
						document.getElementById("progress").innerHTML="<div style=\"width:'.$percent.';height:5px;background-color:green;\">&nbsp;</div>";';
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





function sql_search_inv_wise_order(){


	require("admin/connection.php");
	$user_id			=$_SESSION["SESS_MEMBER_ID"];
	$based_on			=$_POST["based_on"];
	$from				=$_POST["date_from"];
	$to					=$_POST["date_to"];
	$cust_code			=$_POST["cust_code"];
	$shop_order_no		=$_POST["shop_order_no"];
	$agent_responsible	=$_POST["agent_responsible"];
	
	$condition='';
		
	
	$title='';
	
	$title.=' <span class="label">AGENT :</span>'.$agent_responsible;
	
	if($agent_responsible<>'All'){
		$condition.=" AND agent_responsible = '$agent_responsible'";	
	}
	
	$title.=' <span class="label"> Customer :</span>'.$cust_code;
	if($cust_code<>'All'){
		$condition.=" AND cust_code ='$cust_code'";
	}
	
	
	if($shop_order_no<>''){
		$condition.=" AND shop_order_no = '$shop_order_no'";
		$title.=' <span class="label"> Shop Order :</span>'.$shop_order_no;
	}else{
	
		$title.=' <span class="label"> Shop Order :</span> All';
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
      ,[SHOP_ORDER_NO]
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
	  ,[rd_date]
      ,[cust_po_date]
       ,[sample_order_no]
	  FROM tbl_order
			WHERE order_status=1 AND $based_on BETWEEN '$from' AND '$to'
	";
	$SQL.=$condition;
 	$SQL.="ORDER BY agent_responsible,cust_code, pd_date";
	
	
	$rs2=odbc_exec($conn_db,$SQL);
	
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
		<div class="container-fluid">
			<div class="row-fluid">
					
			<div class="widget">
				<div class="widget-title">
					<div class="row">
						<div class="col-sm-8">
							<h3>DELIVERY STATUS REPORT (<?php echo strtoupper($based_on); ?> WISE)</h3>
								<h4><?php echo $title; ?></h4>
								<h5>Date Between :<?php echo $from. ' AND '. $to; ?></h4>							
						</div>
						<div class="col-sm-4">
							<div class="pull-right">
							<span class="label label-primary">Export : </span>
							<!--<a href="#" class="btn btn-primary " ><i onclick="tableToExcel('order_with_invoice_info', 'order_with_invoice_info')" class="fa fa-file-excel-o fa-2x"></i></a>
							&nbsp;&nbsp;&nbsp;-->
							
							<a href="#" class='export_table_to_csv btn btn-primary' ><i class="fa fa-file-excel-o fa-2x " title="Export to CSV"></i></a>
					 
							&nbsp;&nbsp;&nbsp;
							<a href="#" class='export_txt btn btn-primary' ><i class="fa fa-file-text fa-2x " title="Export to text"></i></a>
							
							</div>	
						</div>
					</div>
					
				</div>
							
				<div class="padded table-responsive">
									
							<table class="table table-bordered	 table-condensed" id="order_with_invoice_info" >
							<thead >
							<?php
							
							$rs=odbc_exec($conn_db, $SQL);
					
							$i=0;
							$j=0;
							
							$shop_order_no0='';
							
							while(odbc_fetch_row($rs)){
							$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
								if(!empty($s_o_n))
								${'shop_order_no'.$j}.="','".$s_o_n;
								
								if(($i%999)==0){
									$j++;
									${'shop_order_no'.$j}='';
								}
								$i++;
								
							}
							
					$k=0;
					$ifs_array=array();
					
					while($k<=$j){
					
					$shop_order_no=	substr(${'shop_order_no'.$k},3);
					
					 $Query="
								SELECT to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE, to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE, COH.IDENTITY Customer_ID, COH.NAME Customer_Name, 
									COU.ORDER_NO SHOP_ORDER_NO, COU.CATALOG_NO Article, COU.DESCRIPTION Article_Desc,COH.SHIPMENT_ID,SH.APEX_INV_NO,to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE, COH.INVOICE_NO,
									sum(COU.INVOICED_QTY) INVOICED_QTY
								FROM 
									 ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH, 
									 ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou, 
									 ifsapp.SHIPMENT sh
								WHERE
									 COH.IDENTITY like 'U1CEX%' AND 
									 COH.SERIES_ID='CD' AND 
									 COU.INVOICE_ID=COH.INVOICE_ID AND 
									 COU.IDENTITY=COH.IDENTITY and cou.SALE_UM !='*'AND
										SH.SHIPMENT_ID=COH.SHIPMENT_ID AND
									 SH.CONTRACT=COU.CONTRACT AND
									 COH.CONTRACT=COU.CONTRACT AND
									 COH.CONTRACT='UNIT1' AND
									 COU.ORDER_NO in('$shop_order_no')
								GROUP BY
									COH.PRINT_DATE, COH.IDENTITY, COH.NAME, COU.ORDER_NO, COU.CATALOG_NO,COU.DESCRIPTION, COH.SHIPMENT_ID, SH.APEX_INV_NO, sh.BL_AWB_DATE,sh.EX_FACTORY_DATE, COH.INVOICE_NO";


	// Add Date 08-11-2016
		$Query="
			SELECT s.order_no SHOP_ORDER_NO,  to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE, to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE, COH.IDENTITY Customer_ID, COH.NAME Customer_Name, 
                     COU.CATALOG_NO Article, COU.DESCRIPTION Article_Desc,COH.SHIPMENT_ID,SH.APEX_INV_NO,to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE, COH.INVOICE_NO,
                            sum(COU.INVOICED_QTY) INVOICED_QTY
               FROM   ifsapp.SHOP_ORD S left outer join ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on S.ORDER_NO= cou.order_no ,

                ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH,     ifsapp.SHIPMENT sh   
                            
                        WHERE   COH.IDENTITY like 'U1CEX%' 
                                AND COH.SERIES_ID='CD'
                                AND COU.INVOICE_ID=COH.INVOICE_ID 
                                AND COU.IDENTITY=COH.IDENTITY 
                                AND cou.SALE_UM !='*'
                                AND  SH.SHIPMENT_ID=COH.SHIPMENT_ID 
                                AND SH.CONTRACT=COU.CONTRACT 
                                AND COH.CONTRACT=COU.CONTRACT 
                                AND COH.CONTRACT='UNIT1' 
                                AND  S.ORDER_NO in('$shop_order_no') 
                                 group by s.order_no,to_char(COH.PRINT_DATE,'dd-Mon-yyyy'), to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy')  , COH.IDENTITY  , COH.NAME  , 
                     COU.CATALOG_NO  , COU.DESCRIPTION  ,COH.SHIPMENT_ID,SH.APEX_INV_NO,to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy')  , COH.INVOICE_NO
                
		";	

							$ts=odbc_exec($conn_ifs,$Query);
							
						$k++;
							
							${'ifs_array'.$k}=array();
							${'ifs_array'.$k}=fetch2DArray($ts);
							
							if(!empty(${'ifs_array'.$k})){
							$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
							}

						
						}
						
						$array2=$ifs_array;
						
						
						$rs2=odbc_exec($conn_db, $SQL);
						$array1=fetch2DArray($rs2);
						
						/* 
						echo '<pre>';
						
						print_r($array2);
					 */
						$shop='';
						echo '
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
									<th>PO Date</th>
									<th>CD Date</th>
									<th>PD Date</th>
									<th>RD Date</th>
									<th class="alert-warning">Order Qty</th>
									<th class="alert-success">Invoice No</th>
									<th class="alert-success">Invoice Date</th>
									<th class="alert-success">Ex. Fac. Date</th>
									<th class="alert-success">BL Date</th>
									<th class="alert-success">Invoice Qty</th>
									
								</tr>
							</thead>
							<tbody>';
						$i=0;
					if(!empty($array1)){	
						foreach($array1 as $key => $value){

							$shop=$value['SHOP_ORDER_NO'];
							  $i++;
							  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
								
									$vorder_id=$value["ORDER_ID"];
									$vSEASON=$value["SEASON"];
									$vcust_name=$value["CUST_NAME"];
									$vagent_responsible=$value["AGENT_RESPONSIBLE"];
									$vapex_sales_part=$value["APEX_SALES_PART"];
									$vcust_item_no=$value["CUST_ITEM_NO"];
									$vcust_po_no=$value["CUST_PO_NO"];
									$vlast=$value["LAST"];
									$vupper_leather_1=$value["UPPER_LEATHER_1"];
									$vlining=$value["LINING"];
									$vlining2=$value["LINING2"];
									$vsocks=$value["SOCKS"];
									$voutsole_article=$value["OUTSOLE_ARTICLE"];
									$vprice=$value["PRICE"];
								
									$po_date=$value["CUST_PO_DATE"];
									$cd_date=$value["CD_DATE"];
									$pd_date=$value["PD_DATE"];
									$rd_date=$value["RD_DATE"];
									if(date('d-M-Y',strtotime($po_date))=='01-Jan-1970'){
										$vpo_date='';
									}else{
										$vpo_date=date('d-M-Y',strtotime($po_date));
									}
									if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
										$vcd_date='';
									}else{
										$vcd_date=date('d-M-Y',strtotime($cd_date));
									}
									if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
										$vpd_date='';
									}else{
										$vpd_date=date('d-M-Y',strtotime($pd_date));
									}
									if(date('d-M-Y',strtotime($rd_date))=='01-Jan-1970'){
										$vrd_date='';
									}else{
										$vrd_date=date('d-M-Y',strtotime($rd_date));
									}
									
									$vtotalqty=$value["TOTALQTY"];
								
									if(!empty($nResults)){
									
										foreach($nResults as $k=>$v){
										echo '<tr>		
										<td>'.$vorder_id.'</td>
										<td>'.$vSEASON.'</td>
										<td>'.$shop.'</td>
										<td>'.$vcust_name.'</td>
										<td>'.$vagent_responsible.'</td>
										<td>'.$vapex_sales_part.'</td>
										<td>'.$vlast.'</td>
										<td>'.$vupper_leather_1.'</td>
										<td>'.$vlining.'</td>
										<td>'.$vlining2.'</td>
										<td>'.$vsocks.'</td>
										<td>'.$voutsole_article.'</td>
										<td>'.$vcust_item_no.'</td>
										<td>'.$vcust_po_no.'</td>
										<td>'.$vprice.'</td>
										<td>'.$vpo_date.'</td>
										<td>'.$vcd_date.'</td>
										<td>'.$vpd_date.'</td>
										<td>'.$vrd_date.'</td>
										<td class="alert-warning">'.$vtotalqty.'</td>';
									
										$vtotalqty=0;
									
										echo '
											<td class="alert-success">'.$v["APEX_INV_NO"].'</td>
											<td class="alert-success">'.$v["INVOICE_DATE"].'</td>
											<td class="alert-success">'.$v["EX_FACTORY_DATE"].'</td>
											<td class="alert-success">'.$v["BL_AWB_DATE"].'</td>
											<td class="alert-success">'.$v["INVOICED_QTY"].'</td>';
										
										echo '</tr>';
											
										}
										
									}else{
										echo '<tr>		
										<td>'.$vorder_id.'</td>
										<td>'.$vSEASON.'</td>
										<td>'.$shop.'</td>
										<td>'.$vcust_name.'</td>
										<td>'.$vagent_responsible.'</td>
										<td>'.$vapex_sales_part.'</td>
										<td>'.$vlast.'</td>
										<td>'.$vupper_leather_1.'</td>
										<td>'.$vlining.'</td>
										<td>'.$vlining2.'</td>
										<td>'.$vsocks.'</td>
										<td>'.$voutsole_article.'</td>
										<td>'.$vcust_item_no.'</td>
										<td>'.$vcust_po_no.'</td>
										<td>'.$vprice.'</td>
										<td>'.$vpo_date.'</td>
										<td>'.$vcd_date.'</td>
										<td>'.$vpd_date.'</td>
										<td>'.$vrd_date.'</td>
										<td class="alert-warning">'.$vtotalqty.'</td>';
									
										echo '
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>';
									echo '</tr>';
									}	
										
									
								}
					}else{
						echo '<tr><td>No Result Found</td></tr>';
					}
					echo '</tbody></table>';
						
						?>
							</div>
						</div>
	
	<?php
}
}


function season_wise_delivery_status(){
	
?>
<form method="POST" action="home.php" name="season_wise_delivery_status">
	<input type="hidden" name="sql" value="season_wise_delivery_status_submit">
		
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
			<h4> Season wise Delivery Status </h4>
		</div>
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
						<h4> Season wise Delivery Status</h4>
						<button type="submit" class="btn btn-primary"> Submit </button>
						</div>
						
						<div class="padded">
						
							
							SEASON
								<SELECT name="season">
								<?php
									require("admin/connection.php");
									$SQL="SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";
										
									$rs=odbc_exec($conn_db,$SQL);
									
									while(odbc_fetch_row($rs)){
										$season=odbc_result($rs,'ord_season').odbc_result($rs,'ord_season_year');
										echo '<option value="'.$season.'">'.$season.'</option>';
									}
								?>
								</SELECT>
						
							 <SELECT class="input-big" required="required" id="agent_list" name="agent_responsible" >
								<option value="All">All</option> 
								<?php
									
									
									$sql="SELECT agent_responsible FROM tbl_order
										group by agent_responsible
										order by agent_responsible";
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$agent_responsible=odbc_result($rs,"agent_responsible");
												
												echo '<option value="'.$agent_responsible.'">'.$agent_responsible.'</option>';			
											}
											
								?>
								
								</select>
							
						</div>
	
				
			</div>
		
		</form>
		<?php


}

/**
* Created bY Mojjammal
* Create on 29-08-2018
* shipment summary report
**/

function season_wise_pendding_shipment_summary(){
?>
<form method="POST" action="home.php" name="season_wise_pendding_shipment_summary">
<input type="hidden" name="sql" value="season_wise_pendding_shipment_summary_submit">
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
<h4> Season wise Delivery Status Summary</h4>
</div>
</div>
<div class="container-fluid">
<div class="row-fluid">
<div class="span12">
<div class="widget">
<div class="padded">SEASON
<SELECT name="season">
<?php
require("admin/connection.php");
$SQL="SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";
$rs=odbc_exec($conn_db,$SQL);
while(odbc_fetch_row($rs)){
$season=odbc_result($rs,'ord_season').odbc_result($rs,'ord_season_year');
echo '<option value="'.$season.'">'.$season.'</option>';
}
?>
</SELECT>
<SELECT class="input-big" required="required" id="agent_list" name="agent_responsible" >
<option value="All">All</option> 
<?php
$sql="SELECT agent_responsible FROM tbl_order
group by agent_responsible
order by agent_responsible";

$rs=odbc_exec($conn_db,$sql);
if(!$rs)
{exit("Error in SQL".$rs);}
while (odbc_fetch_row($rs))
{
$agent_responsible=odbc_result($rs,"agent_responsible");
echo '<option value="'.$agent_responsible.'">'.$agent_responsible.'</option>';			
}
?>
</select>
</div>
<div class="widget-title"><h4></h4>
<button type="submit" class="btn btn-primary"> Submit </button>
</div>
</div>
</form>
<?php
}

/**
* Created bY Mojjammal
* Create on 29-08-2018
* shipment summary report
**/

function season_wise_pendding_shipment_summary_submit(){
require('admin/connection.php');
$season				=$_POST["season"];
$agent_responsible	=$_POST["agent_responsible"];

$condition='';
if($agent_responsible<>'All'){
$condition.=" AND agent_responsible = '$agent_responsible'";	
}

$SQL="SELECT cust_code FROM tbl_customer WHERE cust_code is not null";
$SQL.=$condition;

$rs=odbc_exec($conn_db,$SQL);
$cust_code='';
while(odbc_fetch_row($rs)){
$cust_code.="'".odbc_result($rs,'cust_code')."',";
}

$cust_code=rtrim($cust_code,",");
$seas=substr($season,0,2);
$seas_y=substr($season,2,4);

$sql="SELECT sum(isnull(ord_inv.PO_Order_qty,0)) PO_Order_qty, sum(isnull(ord_inv.PO_INVOICED_QTY,0)) PO_INVOICED_QTY
FROM (
SELECT DISTINCT roo.totalqty as PO_Order_qty, roo.shop_order_no SHOP_ORDER, sum(iiq.INVOICED_QTY) PO_INVOICED_QTY, roo.ord_season_year SEASON_YEAR, roo.ord_season SEASON
FROM [tbl_released_order_om] roo
LEFT OUTER JOIN View_IFS_Invoice_Qty iiq on iiq.shop_order_no = roo.shop_order_no
WHERE roo.ord_season in ('SS','AW')
AND roo.order_status=1  
AND roo.ord_season='$seas'
AND roo.ord_season_year='$seas_y'
AND roo.cust_code in($cust_code)
GROUP BY roo.shop_order_no,roo.ord_season_year, roo.ord_season, roo.totalqty
) ord_inv";

$rs=odbc_exec($conn_db,$sql);
?> 
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;" class="navbar">
				<h4> Season wise Delivery Status Summary</h4>
			</div>
		</div>
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="table-responsive table-bordered">
					<span class="label label-primary">Export : </span>
					<a href="#" class="btn btn-primary " ><i onclick="tableToExcel('delivery_state_summary', 'delivery_state_summary')" class="fa fa-file-excel-o fa-2x"></i></a>
					<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="delivery_state_summary">
						<thead>
							<tr>
								<th>SEASON : <?php echo $season;?></th>
								<th>UPTO DATE : <?php echo DATE("d-M-Y h:i:m");?></th>
							</tr>
						</thead>
						<tbody>
						<?php
						WHILE (odbc_fetch_row($rs)){
							$ord_qty=odbc_result($rs,"PO_Order_qty");
							$inv_qty=odbc_result($rs,"PO_INVOICED_QTY");
							$rem_qty=$ord_qty-$inv_qty;
							//echo '<tr><th colspan=2>'.odbc_result($rs,"cust_code").'-'.odbc_result($rs,"cust_name").'</th></tr>';
							echo '<tr><th>TITLE</th><th>Quantity (Pair)</th></tr>
							<tr><td>TOTAL ORDERED QUANTITY</td><td>'.number_format($ord_qty, 0).'</td></tr>
							<tr><td>TOTAL SHIPMENT QUANTITY</td><td>'.number_format($inv_qty, 0).'</td></tr>
							<tr><td>TOTAL REMAINING SHIPMENT</td><td class="'.($rem_qty>0? "alert alert-error": "alert alert-info" ).'">'.number_format($rem_qty, 0).'</td></tr>';
						}
						?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
}



function season_wise_delivery_status_submit_old(){
	require('admin/connection.php');
	
		$season				=$_POST["season"];
		$agent_responsible	=$_POST["agent_responsible"];
		
		
		$condition='';
		if($agent_responsible<>'All'){
			$condition.=" AND agent_responsible = '$agent_responsible'";	
		}
		
		$SQL="SELECT cust_code FROM tbl_customer WHERE cust_code is not null ";
		
		$SQL.=$condition;
		
		$rs=odbc_exec($conn_db,$SQL);
		$cust_code='';
		while(odbc_fetch_row($rs)){
			$cust_code.="'".odbc_result($rs,'cust_code')."',";
		}
		
		$cust_code=rtrim($cust_code,",");
		
		
		 $Query="
			SELECT COH.IDENTITY Customer_ID, COH.NAME Customer_Name,
                sum(COL.BUY_QTY_DUE) ORDERED_QTY, 
                sum(COU.INVOICED_QTY) INVOICED_QTY
            FROM 
                 ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH, 
                 ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou,
                 ifsapp.CUSTOMER_ORDER_JOIN_UIV COL 
                 
            WHERE
                 COH.IDENTITY like 'U1CEX%' AND 
                 COH.SERIES_ID='CD' AND 
                 COU.INVOICE_ID=COH.INVOICE_ID 
                 AND COU.IDENTITY=COH.IDENTITY 
                 and cou.SALE_UM !='*'
				 AND COL.LINE_STATE  !='Cancelled'
                 AND   COH.CONTRACT=COU.CONTRACT AND
                 COH.CONTRACT='UNIT1' AND
                 COU.ORDER_NO= COL.ORDER_NO AND
                 COU.ORDER_NO like ('%$season%') AND
				 COH.IDENTITY in ($cust_code)
            GROUP BY
                COH.IDENTITY, COH.NAME";




		$ts=odbc_exec($conn_ifs,$Query);
/* 	echo '<pre>';
	print_r(odbc_result_all($ts));
	echo '</pre>';
	*/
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
			<h4> Season wise Delivery Status </h4>
		</div>
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
	
<div class="table-responsive table-bordered">	
					
					
						<span class="label label-primary">Export : </span>
					<a href="#" class="btn btn-primary " ><i onclick="tableToExcel('delivery_state', 'delivery_state')" class="fa fa-file-excel-o fa-2x"></i></a>
							<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="delivery_state">
								<thead>
									<th>SEASON : <?php echo $season;?></th>
									<th>UPTO DATE : <?php echo DATE("d-M-Y h:i:m");?></th>
								</thead>
								<tbody>
									<?php
									WHILE (odbc_fetch_row($ts)){
										$ord_qty=odbc_result($ts,"ORDERED_QTY");
										$inv_qty=odbc_result($ts,"INVOICED_QTY");
										$rem_qty=$ord_qty-$inv_qty;
									echo '<tr>
											<th colspan=2>'.odbc_result($ts,"Customer_ID").'-'.odbc_result($ts,"Customer_Name").'</th>
										</tr>
										<tr>
										<td>ORDERED QUANTITY</td>
										<td>'.odbc_result($ts,"ORDERED_QTY").'</td>
										</tr>
										<tr><td>SHIPMENT QUANTITY</td>
											<td>'.odbc_result($ts,"INVOICED_QTY").'</td>
										</tr>
										<tr>
										<td>REMAINING SHIPMENT</td>
											<td class="'.($rem_qty>0? "alert alert-error": "alert alert-info" ).'">'.$rem_qty.'</td>
										</tr>';
									}
									?>
								</tbody>
							</table>
							
						</div>
					</div>
				</div>
							
	
	<?php
}



function season_wise_delivery_status_submit(){
	require('admin/connection.php');
	
		$season				=$_POST["season"];
		$agent_responsible	=$_POST["agent_responsible"];
		
		
		$condition='';
		if($agent_responsible<>'All'){
			$condition.=" AND agent_responsible = '$agent_responsible'";	
		}
		
		$SQL="SELECT cust_code FROM tbl_customer WHERE cust_code is not null ";
		
		$SQL.=$condition;
		
		$rs=odbc_exec($conn_db,$SQL);
		$cust_code='';
		while(odbc_fetch_row($rs)){
			$cust_code.="'".odbc_result($rs,'cust_code')."',";
		}
		
		$cust_code=rtrim($cust_code,",");
		
/* 		
		 $Query="
			SELECT COH.IDENTITY Customer_ID, COH.NAME Customer_Name,
                sum(COL.BUY_QTY_DUE) ORDERED_QTY, 
                sum(COU.INVOICED_QTY) INVOICED_QTY
            FROM 
                 ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH, 
                 ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou,
                 ifsapp.CUSTOMER_ORDER_JOIN_UIV COL 
                 
            WHERE
                 COH.IDENTITY like 'U1CEX%' AND 
                 COH.SERIES_ID='CD' AND 
                 COU.INVOICE_ID=COH.INVOICE_ID 
                 AND COU.IDENTITY=COH.IDENTITY 
                 and cou.SALE_UM !='*'
				 AND COL.LINE_STATE  !='Cancelled'
                 AND   COH.CONTRACT=COU.CONTRACT AND
                 COH.CONTRACT='UNIT1' AND
                 COU.ORDER_NO= COL.ORDER_NO AND
                 COU.ORDER_NO like ('%$season%') AND
				 COH.IDENTITY in ($cust_code)
            GROUP BY
                COH.IDENTITY, COH.NAME";

		$ts=odbc_exec($conn_ifs,$Query); */
		
		$seas=substr($season,0,2);
		$seas_y=substr($season,2,4);
		
		$sql="select ord_inv.cust_code, ord_inv.cust_name,sum(isnull(ord_inv.PO_Order_qty,0)) PO_Order_qty
			, sum(isnull(ord_inv.PO_INVOICED_QTY,0)) PO_INVOICED_QTY
			from (select  
			distinct  roo.cust_code, roo.cust_name,roo.totalqty   as PO_Order_qty,
			 roo.shop_order_no SHOP_ORDER,sum(iiq.INVOICED_QTY) PO_INVOICED_QTY, 
			 roo.ord_season_year SEASON_YEAR, roo.ord_season SEASON
			 
			from [AFLDB].[dbo].[tbl_released_order_om] roo left outer join  
			[AFLDB].dbo.View_IFS_Invoice_Qty iiq 
			 on  iiq.shop_order_no =roo.shop_order_no
			where roo.ord_season in ('SS','AW')
			and roo.order_status=1  
			and roo.ord_season='$seas'
			and roo.ord_season_year='$seas_y'
			and roo.cust_code in($cust_code)
			group by roo.cust_code, roo.cust_name,roo.shop_order_no,roo.ord_season_year  
			, roo.ord_season,roo.totalqty) ord_inv
			group by ord_inv.cust_code, ord_inv.cust_name";
			
			$rs=odbc_exec($conn_db,$sql);
	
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
			<h4> Season wise Delivery Status </h4>
		</div>
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
	
<div class="table-responsive table-bordered">	
					
					
						<span class="label label-primary">Export : </span>
					<a href="#" class="btn btn-primary " ><i onclick="tableToExcel('delivery_state', 'delivery_state')" class="fa fa-file-excel-o fa-2x"></i></a>
							<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="delivery_state">
								<thead>
									<th>SEASON : <?php echo $season;?></th>
									<th>UPTO DATE : <?php echo DATE("d-M-Y h:i:m");?></th>
								</thead>
								<tbody>
								<?php
									WHILE (odbc_fetch_row($rs)){
										$ord_qty=odbc_result($rs,"PO_Order_qty");
										$inv_qty=odbc_result($rs,"PO_INVOICED_QTY");
										$rem_qty=$ord_qty-$inv_qty;
									echo '<tr>
											<th colspan=2>'.odbc_result($rs,"cust_code").'-'.odbc_result($rs,"cust_name").'</th>
										</tr>
										<tr>
										<td>ORDERED QUANTITY</td>
										<td>'.$ord_qty.'</td>
										</tr>
										<tr><td>SHIPMENT QUANTITY</td>
											<td>'.$inv_qty.'</td>
										</tr>
										<tr>
										<td>REMAINING SHIPMENT</td>
											<td class="'.($rem_qty>0? "alert alert-error": "alert alert-info" ).'">'.$rem_qty.'</td>
										</tr>';
									}
									?>
									
								</tbody>
							</table>
							
						</div>
					</div>
				</div>
							
	
	<?php
}




function ex_factory_date_wise(){
	?>
		<form method="POST" action="home.php" name="ex_factory_date_wise">
		<input type="hidden" name="sql" value="ex_factory_date_wise_submit">
		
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
			<h4> Ex Factory Date wise Order </h4>
		</div>
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span4">
					<div class="widget">
						<div class="widget-title">
						<h4>Customer Date wise Delivery Status</h4>
						
						</div>
						
						<div class="padded">
						
							<button type="submit"> Submit </button>
	
						<table class="report">
							<tr>
								<td>
								Based On : 
								</td>
								<td>
								<select name="based_on" required="required">
									<option value="ex_factory_date" selected>Ex Factory Date</option>
									
								</select>
								</td>
							</tr>
							
							<tr>
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd" required="required"/>
								</td>
								</tr>
								
							<tr>
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"  required="required"/>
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

function ex_factory_date_wise_submit(){


require("admin/connection.php");
	
	$user_id			=$_SESSION["SESS_MEMBER_ID"];
	$based_on			=$_POST["based_on"];
	$from				=$_POST["date_from"];
	$to					=$_POST["date_to"];
	
	$condition='';
	
	$title='';

?>
	<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
		<li>
			<a><span id="search_sample_for_catalog"><i class="fa fa-search fa-2x text-center"></i></a></span>
		</li>
				
		 <span id="load"></span>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">

	<div class="panel panel-default">
		<div class="panel-heading">
			<div class="row">
						<div class="col-sm-8">
							<h3>DELIVERY STATUS REPORT (<?php echo strtoupper($based_on); ?> WISE)</h3>
								<h4><?php echo $title; ?></h4>
								<h5>Date Between :<?php echo $from. ' AND '. $to; ?></h4>							
						</div>
						<div class="col-sm-4">
							<div class="pull-right">
							<span class="label label-primary">Export : </span>
							<!--<a href="#" class="btn btn-primary " ><i onclick="tableToExcel('order_with_invoice_info', 'order_with_invoice_info')" class="fa fa-file-excel-o fa-2x"></i></a>
							&nbsp;&nbsp;&nbsp;-->
							<a href="#" class='export_txt btn btn-primary' ><i class="fa fa-file-text fa-2x " title="Export to text"></i></a>
							&nbsp;&nbsp;&nbsp;
							<a href="#" class='export_table_to_csv btn btn-primary' ><i class="fa fa-file-excel-o fa-2x " title="Export to CSV"></i></a>
					 
							</div>	
						</div>
		</div>
		</div>
		<div class="panel-body table-responsive">
	<?php
		
	

	 $SQL="SELECT to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,COH.IDENTITY Customer_ID, COH.NAME Customer_Name, 
                COU.ORDER_NO SHOP_ORDER_NO, COU.CATALOG_NO Article, COU.DESCRIPTION Article_Desc,COH.SHIPMENT_ID,SH.APEX_INV_NO,
                to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
                to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE,
                 COH.INVOICE_NO,
                sum(COU.INVOICED_QTY) INVOICED_QTY
            FROM 
                 ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH, 
                 ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou, 
                 ifsapp.SHIPMENT sh
            WHERE
                 COH.IDENTITY like 'U1CEX%' AND 
                 COH.SERIES_ID='CD' AND 
                 COU.INVOICE_ID=COH.INVOICE_ID AND 
                 COU.IDENTITY=COH.IDENTITY and cou.SALE_UM !='*'AND
                    SH.SHIPMENT_ID=COH.SHIPMENT_ID AND
                 SH.CONTRACT=COU.CONTRACT AND
                 COH.CONTRACT=COU.CONTRACT AND
                 COH.CONTRACT='UNIT1' AND
                  to_char(sh.EX_FACTORY_DATE,'yyyy-mm-dd') BETWEEN '$from' AND '$to'
            GROUP BY
                COH.PRINT_DATE, COH.IDENTITY, COH.NAME, COU.ORDER_NO, COU.CATALOG_NO,COU.DESCRIPTION, COH.SHIPMENT_ID, SH.APEX_INV_NO, sh.BL_AWB_DATE, SH.EX_FACTORY_DATE, COH.INVOICE_NO
				order by SH.EX_FACTORY_DATE
                ";

                
		
			$rs=odbc_exec($conn_ifs,$SQL);

					
							$i=0;
							$j=0;
							
							$shop_order_no0='';
							
							while(odbc_fetch_row($rs)){
							$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
								if(!empty($s_o_n))
								${'shop_order_no'.$j}.="','".$s_o_n;
								
								if(($i%999)==0){
									$j++;
									${'shop_order_no'.$j}='';
								}
								$i++;
								
							}
							
					$k=0;


					$ifs_array=array();
					
					while($k<=$j){
					
					 $shop_order_no=	substr(${'shop_order_no'.$k},3);
					
					 $Query="SELECT ORDER_ID, AGENT_RESPONSIBLE, CD_DATE, PD_DATE, TOTALQTY, PRICE, SHOP_ORDER_NO from tbl_order where  SHOP_ORDER_NO in('$shop_order_no')";
								
							$ts=odbc_exec($conn_db,$Query);
							
						$k++;
							
							${'ifs_array'.$k}=array();
							${'ifs_array'.$k}=fetch2DArray($ts);
							
							if(!empty(${'ifs_array'.$k})){
							$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
							}

						
						}
						
						$array2=$ifs_array;
						
						
						$rs2=odbc_exec($conn_ifs, $SQL);
						$array1=fetch2DArray($rs2);
						
						$shop='';
						
						echo '<table class="table table-hover table-condensed" id="order_with_invoice_info">
								<thead>
									<tr>
										<th>CUST ID</th>
										<th>CUST NAME</th>
										<th>ARTICLE</th>
										<th>SHOP ORDER NO</th>
										<th>INVOICE NO</th>
										<th>INVOICE DATE</th>
										<th>APEX INVOICE NO</th>
										<th>EX. FACTORY DATE</th>
										<th>BL DATE</th>
										<th>INVOICE QTY</th>
										<th>ORDER ID</th>
										<th>CD DATE</th>
										<th>AGENT</th>
										<th>PRICE</th>
										<th>ORDER QTY</th>
										
									</tr>
								</head>
								<tbody>
								';
						
						if(!empty($array1)){
							
						/* 	echo '<pre>';
							print_r($array1);
							echo '</pre>';
						exit; */
						foreach($array1 as $key => $value){
							$Customer_ID=$value["CUSTOMER_ID"];
							$Customer_Name=$value["CUSTOMER_NAME"];
							$Article=$value["ARTICLE"];
							$SHOP_ORDER_NO=$value["SHOP_ORDER_NO"];
							$INVOICE_NO=$value["INVOICE_NO"];
							$INVOICE_DATE=$value["INVOICE_DATE"];
							$APEX_INV_NO=$value["APEX_INV_NO"];
							$EX_FACTORY_DATE=$value["EX_FACTORY_DATE"];
							$BL_AWB_DATE=$value["BL_AWB_DATE"];
							$INVOICED_QTY=$value["INVOICED_QTY"];
												
							$shop=$value['SHOP_ORDER_NO'];
							  $i++;
							  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
						
								if(!empty($nResults)){
									
									foreach($nResults as $k=>$v){
										
										
										echo '<tr>
												<td>'.$Customer_ID.'</td>
												<td>'.$Customer_Name.'</td>
												<td>'.$Article.'</td>
												<td>'.$SHOP_ORDER_NO.'</td>
												
												<td>'.$INVOICE_NO.'</td>
												<td>'.$INVOICE_DATE.'</td>
												<td>'.$APEX_INV_NO.'</td>
												<td>'.$EX_FACTORY_DATE.'</td>
												<td>'.$BL_AWB_DATE.'</td>
												<td>'.$INVOICED_QTY.'</td>
												<td>'.$v["ORDER_ID"].'</td>
												<td>'.date("d-M-Y",strtotime($v["CD_DATE"])).'</td>
												<td>'.$v["AGENT_RESPONSIBLE"].'</td>
												<td>'.ROUND($v["PRICE"],2).'</td>
												<td>'.$v["TOTALQTY"].'</td>
												
										</tr>
										';
										
										
									}
									
								}
							}
						}							


		  echo '</tbody></table>';
		 echo '</div></div></div>'; 		
	
}
?>




<?php
/* Function for GET Invoice Information form IFS */


function search_inv_wise_order_with_shipment_mode(){

	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" >
		<input type="hidden" name="sql" value="search_inv_wise_order_with_shipment_mode_sql">
		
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
			<h4> Customer Order with Invoice & Shipment Mode</h4>
		</div>
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="col-md-7 col-md-offset-2">
					<div class="widget">
						<div class="widget-title">
						<h4>Delivery Status</h4>
						
						</div>
						
						<div class="padded">
						<table class="report">
							<tr>
							<td>	
							SEASON
							</td>
							<td>
								<SELECT name="season">
									<option></option>
								<?php
									require("admin/connection.php");
									$SQL="SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year desc";
										
									$rs=odbc_exec($conn_db,$SQL);
									
									while(odbc_fetch_row($rs)){
										$season=odbc_result($rs,'ord_season').odbc_result($rs,'ord_season_year');
										echo '<option value="'.$season.'">'.$season.'</option>';
									}
								?>
								</SELECT>
								</td>
								
								
								<td> <input type="radio" name="view_type" value="sumamry"> Summary </td>
								<td> <input type="radio" name="view_type" value="details" checked> Invoice Details</td>
						
						
							</tr>
							<tr>
								<td>
								Based On : 
								</td>
								<td>
								<select name="based_on" required="required">
									<option value="cd_date" selected>CD Date</option>
									<option value="pd_date">PD Date</option>
									<option value="cust_po_date">PO Date</option>
								</select>
								</td>
								
								<td> Agent</td><td>
								 <SELECT class="input-big" required="required" id="agent_list" name="agent_responsible" >
								<option value="All">All</option> 
								<?php
									
									
									$sql="SELECT agent_responsible FROM tbl_order
										group by agent_responsible
									order by agent_responsible";
									
									
									
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$agent_responsible=odbc_result($rs,"agent_responsible");
												
												echo '<option value="'.$agent_responsible.'">'.$agent_responsible.'</option>';			
											}
											
								?>
								
								</select></td>

							</tr>
							
							<tr>
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd" />
								</td>
								
								<td> CUSTOMER</td><td>
								 <SELECT class="input-big" required="required" id="cust_list" name="cust_code" >
									<option value="All">All</option> 
								</SELECT>
								</td>

							</tr>
								
							<tr>
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"  />
								</td>
								
							<td align="right" >Shop Order No</td>
									
								<td>
								
								<input class="typeahead" id="shop_order_no" name="shop_order_no" type="text" data-provide="typeahead" autocomplete="off">
							</td>
								
							</tr>
								
							</table>
						</div>
						<div class="panel-footer">
						<button type="submit"> Submit </button>
						</div>
					</div>
				</div>
				
			</div>
		
		</form>
		<?php
}





function search_inv_wise_order_with_shipment_mode_sql(){


	require("admin/connection.php");
	$user_id			=$_SESSION["SESS_MEMBER_ID"];
	$based_on			=$_POST["based_on"];
	$from				=$_POST["date_from"];
	$to					=$_POST["date_to"];
	$cust_code			=$_POST["cust_code"];
	$shop_order_no		=$_POST["shop_order_no"];
	$agent_responsible	=$_POST["agent_responsible"];
	
	$season 			=$_POST["season"];
	
	$condition='';
		
	
	$title='';
	


	if($season<>''){
		$ord_season=substr($season, 0,2);
		$ord_season_year=substr($season, -2);
		
		$condition.=" AND ord_season = '$ord_season' AND ord_season_year='$ord_season_year' ";
		$title.=' <span class="label"> Season :</span>'.$season;
	}else{
	
		$title.=' <span class="label"> SEASON :</span> ';
	}

	if($from!="" || $to!=""){
		$condition.="AND $based_on BETWEEN '$from' AND '$to'";
	}

	
	$title.=' <span class="label">AGENT :</span>'.$agent_responsible;
	
	if($agent_responsible<>'All'){
		$condition.=" AND agent_responsible = '$agent_responsible'";	
	}
	//$condition.=" AND agent_responsible in('DIETMAR','FERNANDO')";	
	
	$title.=' <span class="label"> Customer :</span>'.$cust_code;
	if($cust_code<>'All'){
		$condition.=" AND cust_code ='$cust_code'";
	}
	
	
	if($shop_order_no<>''){
		$condition.=" AND shop_order_no = '$shop_order_no'";
		$title.=' <span class="label"> Shop Order :</span>'.$shop_order_no;
	}else{
	
		$title.=' <span class="label"> Shop Order :</span> All';
	}
	//,right([shop_order_no],4) as SEASON
	$SQL="SELECT [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[SHOP_ORDER_NO]
	  , ord_season+cast(ord_season_year as nvarchar(10)) as SEASON
      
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
      ,[totalqty]
      ,[price]
      ,[currency]
      ,[update_status]
      ,[remarks]
      ,[user_id]
      ,[rd_date]
      ,[rd_sys_update]
      ,[update_date]
      ,[pd_date]
	  ,[rd_date]
      ,[cust_po_date]
       ,[sample_order_no]
       ,[shipment_mode]
       ,[rda_date]
       ,[Priority]
       ,case when group_no='GROUP 3' then 'Available' else knife_status end knife_status
       ,[projection_status]
      FROM view_im_order_with_sample
			WHERE order_id>1
	";
	$SQL.=$condition;
 	$SQL.="ORDER BY agent_responsible,cust_code, pd_date";
	
	
	$rs2=odbc_exec($conn_db,$SQL);
	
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
			<div class="container-fluid">
				<div class="row-fluid">
						
				<div class="widget">
					<div class="widget-title">
						<div class="row">
							<div class="col-sm-8">
								<h3>DELIVERY STATUS REPORT WITH INVOICE <?php echo strtoupper($_POST['view_type']) ?></h3>
								<h3></h3>
								<h4><?php echo $title; ?></h4>
								<?php 
									if($from!=''){
										?>
										<h4><?php echo str_replace("_"," ", strtoupper($based_on)); ?> DATE BETWEEN <?php echo $from. ' AND '. $to; ?></h4>
									<?php
									}
								 ?> 
														
						</div>
						<div class="col-sm-4">
							<div class="pull-right">
							<!--
							<span class="label label-primary">Export : </span>
							<a href="write_excel_from_html_table.php" target="_blank" >Html to Excel</a>
							<a href="#" class='export_table_to_csv btn btn-primary' ><i class="fa fa-file-excel-o fa-2x " title="Export to CSV"></i></a>
					 <!--
					 <a href="#" class="btn btn-primary " ><i onclick="tableToExcel('inv_with_ship_table', 'inv_with_ship_table')" class="fa fa-file-excel-o fa-2x"></i></a>
							&nbsp;&nbsp;&nbsp;
							
							&nbsp;&nbsp;&nbsp;
							<a href="#" class='export_txt btn btn-primary' ><i class="fa fa-file-text fa-2x " title="Export to text"></i></a>
							-->
							</div>	
						</div>
					</div>
					
				</div>
						
				<div class="padded table-responsive">
			<!--
				<div class="progress">
				<div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

				</div>
				</div>
			-->	
				<div id="processed_result"><h3><i class="fa fa-spinner fa-spin" ></i> Loading. Please wait...</h3></div>
					
							
							<?php
							
							$table_data="";
							
							$table_data.='<table class="table table-bordered	 table-condensed " id="inv_with_ship_table">
							<thead >';
							
							
							
							
							$rs=odbc_exec($conn_db, $SQL);
					
							$i=0;
							$j=0;
							
							$shop_order_no0='';
							
							while(odbc_fetch_row($rs)){
							$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
								if(!empty($s_o_n))
								${'shop_order_no'.$j}.="','".$s_o_n;
								
								if(($i%999)==0){
									$j++;
									${'shop_order_no'.$j}='';
								}
								$i++;
								
							}
							
					$k=0;
					$ifs_array=array();
					
					
					
				if($_POST['view_type']=='details'){


					
					while($k<=$j){
					
					$shop_order_no=	substr(${'shop_order_no'.$k},3);


	/*$Query="select S.ORDER_NO SHOP_ORDER_NO,
			S.PART_NO Article, ifsapp.Inventory_Part_API.Get_Description(s.Contract,s.Part_No) Article_Desc,
			 COU.INVOICED_QTY INVOICED_QTY,
			to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,
			sh.SHIPMENT_ID,SH.APEX_INV_NO,
			to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE , COH.INVOICE_NO,
			to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
			 SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END)
			Upper_cutting,
			  SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)
			Upper_Sewing,
			 SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END)
			Socks_Sewing,
			  SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END)
			Lasting
			  FROM   ifsapp.SHOP_ORD s left outer join
			ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on  s.ORDER_NO=cou.ORDER_NO  
			and  cou.charge_seq_no is null and  cou.rma_charge_no is null
			  left outer join  ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV coh on COU.INVOICE_ID
			=coh.INVOICE_ID left outer join ifsapp.SHIPMENT sh   on
			sh.SHIPMENT_ID=coh.SHIPMENT_ID
			  left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod on s.ORDER_NO=sod.ORDER_NO 
			  where  s.Contract='UNIT1' AND
			   s.ORDER_NO in('$shop_order_no')
			 group by S.ORDER_NO, S.PART_NO ,s.Contract,sh.SHIPMENT_ID,SH.APEX_INV_NO
			 ,sh.BL_AWB_DATE,'dd-Mon-yyyy' , COH.INVOICE_NO, COH.PRINT_DATE, COU.INVOICED_QTY, sh.EX_FACTORY_DATE
 ";*/

 $Query="SELECT co.ORDER_NO SHOP_ORDER_NO,co.CATALOG_NO Article, ifsapp.Inventory_Part_API.Get_Description(co.Contract,co.CATALOG_NO) Article_Desc,
  COU.INVOICED_QTY INVOICED_QTY,
            to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,
            sh.SHIPMENT_ID,SH.APEX_INV_NO,
            to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE , COH.INVOICE_NO,
            to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
   SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END)
            Upper_cutting,
              SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)
            Upper_Sewing,
             SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END)
            Socks_Sewing,
              SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END)
            Lasting
          
 FROM IFSAPP.CUSTOMER_ORDER_JOIN_UIV co
  left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod
 on co.order_no= sod.order_no 
 and CO.line_no=sod.release_no and CO.REL_NO= sod.sequence_no 
     left outer join
            ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on  sod.ORDER_NO=cou.ORDER_NO       and  cou.charge_seq_no is null and  cou.rma_charge_no is null
  left outer join
                ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV coh on COU.INVOICE_ID     =coh.INVOICE_ID
             left outer join ifsapp.SHIPMENT sh   on
            sh.SHIPMENT_ID=coh.SHIPMENT_ID
	where 
	co.LINE_STATE <> 'Cancelled' and co.STATE <> 'Cancelled'
	and co.order_no in('$shop_order_no')

	   group by co.ORDER_NO, co.Contract, CO.CATALOG_NO ,sh.SHIPMENT_ID,SH.APEX_INV_NO
	             ,sh.BL_AWB_DATE,'dd-Mon-yyyy' , COH.INVOICE_NO, COH.PRINT_DATE, COU.INVOICED_QTY, sh.EX_FACTORY_DATE";


$Query="SELECT co.ORDER_NO SHOP_ORDER_NO,co.CATALOG_NO Article, ifsapp.Inventory_Part_API.Get_Description(co.Contract,co.CATALOG_NO) Article_Desc,
  COU.INVOICED_QTY INVOICED_QTY,
            to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,
            sh.SHIPMENT_ID,SH.APEX_INV_NO,
            to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE , COH.INVOICE_NO,
            to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
   SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END)
            Upper_cutting,
              SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)
            Upper_Sewing,
             SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END)
            Socks_Sewing,
              SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END)
            Lasting
          
 FROM IFSAPP.CUSTOMER_ORDER_JOIN co
  left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod
 on co.order_no= sod.order_no 
 and CO.line_no=sod.release_no and CO.REL_NO= sod.sequence_no 
     left outer join
            ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on  sod.ORDER_NO=cou.ORDER_NO       and  cou.charge_seq_no is null and  cou.rma_charge_no is null
  left outer join
                ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV coh on COU.INVOICE_ID     =coh.INVOICE_ID
             left outer join ifsapp.SHIPMENT sh   on
            sh.SHIPMENT_ID=coh.SHIPMENT_ID
    where 
    co.OBJSTATE <> 'Cancelled' and co.STATE <> 'Cancelled'
    and co.order_no in('$shop_order_no')

       group by co.ORDER_NO, co.Contract, CO.CATALOG_NO ,sh.SHIPMENT_ID,SH.APEX_INV_NO
                 ,sh.BL_AWB_DATE,'dd-Mon-yyyy' , COH.INVOICE_NO, COH.PRINT_DATE, COU.INVOICED_QTY, sh.EX_FACTORY_DATE";

							$ts=odbc_exec($conn_ifs,$Query);
							
						$k++;
							
							${'ifs_array'.$k}=array();
							${'ifs_array'.$k}=fetch2DArray($ts);
							
							if(!empty(${'ifs_array'.$k})){
							$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
							}

						
						}
						
						$array2=$ifs_array;
						
						
						$rs2=odbc_exec($conn_db, $SQL);
						$array1=fetch2DArray($rs2);
						
						/* 
						echo '<pre>';
						
						print_r($array2);
					 */
						$shop='';

/*$table_data.= '
<tr>
<th>Agent</th><th>Customer</th>
<th>Apex Code</th><th>PO Ref No</th>
<th>Cust. Item</th><th>Cust. PO No</th>
<th>Order ID</th><th>Shop Order No</th><th>Season</th>
<th>Article</th><th>Last</th><th>Upper</th><th>Lining</th>
<th>Lining 2</th><th>Sock</th><th>Outsole</th><th>Priority</th>
<th>Shipment Mode</th><th>Knife Status</th><th>Price</th>
<th>Currency</th><th>PO Date</th><th>CD Date</th><th>PD Date</th>
<th>RD Date</th><th>RDA Date</th><th class="alert-warning">Order Qty</th>
<th class="alert-info">Cutting</th><th class="alert-info">Sewing</th>
<th class="alert-info">Lasting</th><th class="alert-success">Invoice No</th>
<th class="alert-success">Invoice Date</th><th class="alert-success">Ex. Fac. Date</th>
<th class="alert-success">BL Date</th><th class="alert-success">Invoice Qty</th>
</tr>
</thead>
<tbody>';*/

						$table_data.= '
								<tr>

								<th>PO Date</th>
									<th>CD Date</th>
									<th>PD Date</th>
									<th>RD Date</th>
									<th>RDA Date</th>
									

									
									<th>Customer</th>
									<th>Apex Code</th>
									<th>PO Ref No</th>
									
									<th>Cust. Item</th>
									<th>Cust. PO No</th>
									
									<th>Order ID</th>
									<th>Shop Order No</th>
									<th>Season</th>
									<th>Article</th>
									<th>Last</th>
									
									<th>Upper</th>
									<th>Lining</th>
									
									<th>Sock</th>
									<th>Outsole</th>
									<th>Priority</th>
									<th>Projection Status</th>
									<th>Shipment Mode</th>
									
									<th>Price</th>
									<th>Currency</th>
									
									
									<th class="alert-warning">Order Qty</th>
									<th class="alert-info">Cutting</th>
									<th class="alert-info">Sewing</th>
									<th class="alert-info">Lasting</th>
									<th class="alert-success">Invoice No</th>
									<th class="alert-success">Invoice Date</th>
									<th class="alert-success">Ex. Fac. Date</th>
									<th class="alert-success">BL Date</th>
									<th class="alert-success">Invoice Qty</th>
									
									
								</tr>
							</thead>
							<tbody>';
						$i=0;
						$shop_order_val="";
					if(!empty($array1)){
							$rows=count($array1);
						foreach($array1 as $key => $value){
							

							$shop=$value['SHOP_ORDER_NO'];
							  $i++;
							  
							 
							  
							  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
								
									$vorder_id=$value["ORDER_ID"];
									$vSEASON=$value["SEASON"];
									$vcust_name=$value["CUST_NAME"];
									$vAPEX_CODE=$value["APEX_CODE"];
									$vPO_REF_NO=$value["PO_REF_NO"];
									$vagent_responsible=$value["AGENT_RESPONSIBLE"];
									$vapex_sales_part=$value["APEX_SALES_PART"];
									$vcust_item_no=$value["CUST_ITEM_NO"];
									$vcust_po_no=$value["CUST_PO_NO"];
									
									$vlast=$value["LAST"];
									$vupper_leather_1=$value["UPPER_LEATHER_1"];
									$vlining=$value["LINING"];
									$vlining2=$value["LINING2"];
									$vsocks=$value["SOCKS"];
									$voutsole_article=$value["OUTSOLE_ARTICLE"];
									$vprice=$value["PRICE"];
									$vcurrency=$value["CURRENCY"];

									$vPriority=$value["PRIORITY"];
									$vprojection_status=$value["PROJECTION_STATUS"];

									$vshipment_mode=$value["SHIPMENT_MODE"];

									$vknife_status=$value["KNIFE_STATUS"];
								
									$po_date=$value["CUST_PO_DATE"];
									$cd_date=$value["CD_DATE"];
									$pd_date=$value["PD_DATE"];
									$rd_date=$value["RD_DATE"];
									$rda_date=$value["RDA_DATE"];
									
									if(date('d-M-Y',strtotime($po_date))=='01-Jan-1970'){
										$vpo_date='';
									}else{
										$vpo_date=date('d-M-Y',strtotime($po_date));
									}
									if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
										$vcd_date='';
									}else{
										$vcd_date=date('d-M-Y',strtotime($cd_date));
									}
									if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
										$vpd_date='';
									}else{
										$vpd_date=date('d-M-Y',strtotime($pd_date));
									}
									if(date('d-M-Y',strtotime($rd_date))=='01-Jan-1970'){
										$vrd_date='';
									}else{
										$vrd_date=date('d-M-Y',strtotime($rd_date));
									}
									$vrda_date='';
									if(date('d-M-Y',strtotime($rda_date))=='01-Jan-1970'){
										$vrda_date='';
									}else{
										$vrda_date=date('d-M-Y',strtotime($rda_date));
									}
									

									$vtotalqty=$value["TOTALQTY"];
								
									if(!empty($nResults)){
									
										foreach($nResults as $k=>$v){
											$table_data.= '<tr>	
											<td>'.$vpo_date.'</td>
											<td>'.$vcd_date.'</td>
											<td>'.$vpd_date.'</td>
											<td>'.$vrd_date.'</td>
											<td>'.$vrda_date.'</td>	
											

											<td>'.$vcust_name.'</td>
											<td>'.$vAPEX_CODE.'</td>
											<td>'.$vPO_REF_NO.'</td>
											
											<td>'.$vcust_item_no.'</td>
											<td>'.$vcust_po_no.'</td>
											<td>'.$vorder_id.'</td>
											<td>'.$shop.'</td>

											<td>'.$vSEASON.'</td>
											<td>'.$vapex_sales_part.'</td>
											<td>'.$vlast.'</td>
											<td>'.$vupper_leather_1.'</td>
											<td>'.$vlining.'</td>
											<td>'.$vsocks.'</td>
											<td>'.$voutsole_article.'</td>
											
											<td>'.$vPriority.'</td>
											<td>'.$vprojection_status.'</td>
											<td>'.$vshipment_mode.'</td>
											
											<td>'.$vprice.'</td>
											<td>'.$vcurrency.'</td>
											
											<td>'.$vtotalqty.'</td>';
									
										$vtotalqty=0;
											
											if($shop_order_val==$shop){
											$table_data.= '	<td class="alert-info">0</td>
												<td class="alert-info">0</td>
												<td class="alert-info">0</td>';
												$shop_order_val=$shop;
											}else{
											$table_data.= '
												<td class="alert-info">'.$v["UPPER_CUTTING"].'</td>
												<td class="alert-info">'.$v["UPPER_SEWING"].'</td>
												<td class="alert-info">'.$v["LASTING"].'</td>';
												$shop_order_val=$shop;
											}
										
										$table_data.= '	
											<td class="alert-success">'.$v["APEX_INV_NO"].'</td>
											<td class="alert-success">'.$v["INVOICE_DATE"].'</td>
											<td class="alert-success">'.$v["EX_FACTORY_DATE"].'</td>
											<td class="alert-success">'.$v["BL_AWB_DATE"].'</td>
											<td class="alert-success">'.$v["INVOICED_QTY"].'</td>';
										
										$table_data.='</tr>';
											
										}
										
									}else{
										$table_data.= '<tr>	
										<td>'.$vpo_date.'</td>
										<td>'.$vcd_date.'</td>
										<td>'.$vpd_date.'</td>
										<td>'.$vrd_date.'</td>
										<td>'.$vrda_date.'</td>	

										
										<td>'.$vcust_name.'</td>
										<td>'.$vAPEX_CODE.'</td>
										<td>'.$vPO_REF_NO.'</td>
										
										<td>'.$vcust_item_no.'</td>
										<td>'.$vcust_po_no.'</td>
										<td>'.$vorder_id.'</td>
										<td>'.$shop.'</td>
										
										

										<td>'.$vSEASON.'</td>
										<td>'.$vapex_sales_part.'</td>
										<td>'.$vlast.'</td>
										<td>'.$vupper_leather_1.'</td>
										<td>'.$vlining.'</td>
										<td>'.$vsocks.'</td>
										<td>'.$voutsole_article.'</td>

										<td>'.$vPriority.'</td>
										<td>'.$vprojection_status.'</td>
										
										<td>'.$vshipment_mode.'</td>
										<td>'.$vprice.'</td>
										<td>'.$vcurrency.'</td>
										
										<td class="alert-warning">'.$vtotalqty.'</td>';
									
										$table_data.= '
										<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>';
									$table_data.= '</tr>';
									}	
										
									
								}
					}else{
						//$table_data.= '<tr><td>No Result Found</td></tr>';
					}
					$table_data.= '</tbody></table>';
						$table_data=str_replace(";","",$table_data);
						$table_data;
						?>
						
						 <script language="javascript">
						 $(document).ready(function(){
										$.ajax({
											url:"write_excel_from_html_table.php",
											beforeSend:function(){
												$("#processed_result").html('<h3><i class="fa fa-spinner fa-spin fa-2x" ></i> Loading. Please wait...</h3>');
											},
											success:function(result){
												$("#processed_result").html(result);
											}
											
										})
										});
										</script>
										<?php
										echo str_repeat(' ',1024*64);
										flush();
						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'HTML_TABLE']=$table_data;
						
						}else{




		while($k<=$j){
					
					$shop_order_no=	substr(${'shop_order_no'.$k},3);


	$Query="select S.ORDER_NO SHOP_ORDER_NO,

		DECODE(d.CATALOG_TYPE_DB, 'INV', d.QTY_SHIPPED, NULL) INVOICED_QTY,
			 SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END)
			Upper_cutting,
			  SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)
			Upper_Sewing,
			 SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END)
			Socks_Sewing,
			  SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END)
			Lasting
			  FROM   ifsapp.SHOP_ORD s 

			  left outer join ifsapp.CUSTOMER_ORDER_LINE d on s.ORDER_NO=d.ORDER_NO  AND s.Contract=d.Contract AND  d.STATE <>'Cancelled'
			  left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod on s.ORDER_NO=sod.ORDER_NO 
			  where  s.Contract='UNIT1' AND
			   s.ORDER_NO in('$shop_order_no')
			 group by S.ORDER_NO,d.CATALOG_TYPE_DB,d.QTY_SHIPPED
 ";

							$ts=odbc_exec($conn_ifs,$Query);
							
						$k++;
							
							${'ifs_array'.$k}=array();
							${'ifs_array'.$k}=fetch2DArray($ts);
							
							if(!empty(${'ifs_array'.$k})){
							$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
							}

						
						}
						
						$array2=$ifs_array;
						
						
						$rs2=odbc_exec($conn_db, $SQL);
						$array1=fetch2DArray($rs2);
						
						/* 
						echo '<pre>';
						
						print_r($array2);
					 */
						$shop='';
						$table_data.= '
								<tr>

									<th>Agent</th>
									<th>Customer</th>
									<th>Apex Code</th>
									<th>PO Ref No</th>
									
									<th>Cust. Item</th>
									<th>Cust. PO No</th>
									
									<th>Order ID</th>
									<th>Shop Order No</th>
									<th>Season</th>
									<th>Article</th>
									<th>Last</th>
									
									<th>Upper</th>
									<th>Lining</th>
									<th>Lining 2</th>
									<th>Sock</th>
									<th>Outsole</th>
									
									<th>Shipment Mode</th>
									<th>Price</th>
									<th>PO Date</th>
									<th>CD Date</th>
									<th>PD Date</th>
									<th>RD Date</th>
									<th class="alert-warning">Order Qty</th>
									<th class="alert-info">Cutting</th>
									<th class="alert-info">Sewing</th>
									<th class="alert-info">Lasting</th>
									<th class="alert-success">Invoice Qty</th>
									
									<th class="alert-success">Balance Qty</th>
								</tr>
							</thead>
							<tbody>';
						$i=0;
						$shop_order_val="";
					if(!empty($array1)){
							$rows=count($array1);
						foreach($array1 as $key => $value){
							

							$shop=$value['SHOP_ORDER_NO'];
							  $i++;
							  
							 
							  
							  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
								
									$vorder_id=$value["ORDER_ID"];
									$vSEASON=$value["SEASON"];
									$vcust_name=$value["CUST_NAME"];
									$vAPEX_CODE=$value["APEX_CODE"];
									$vPO_REF_NO=$value["PO_REF_NO"];
									$vagent_responsible=$value["AGENT_RESPONSIBLE"];
									$vapex_sales_part=$value["APEX_SALES_PART"];
									$vcust_item_no=$value["CUST_ITEM_NO"];
									$vcust_po_no=$value["CUST_PO_NO"];
									
									$vlast=$value["LAST"];
									$vupper_leather_1=$value["UPPER_LEATHER_1"];
									$vlining=$value["LINING"];
									$vlining2=$value["LINING2"];
									$vsocks=$value["SOCKS"];
									$voutsole_article=$value["OUTSOLE_ARTICLE"];
									$vprice=$value["PRICE"];

									$vshipment_mode=$value["SHIPMENT_MODE"];
								
									$po_date=$value["CUST_PO_DATE"];
									$cd_date=$value["CD_DATE"];
									$pd_date=$value["PD_DATE"];
									$rd_date=$value["RD_DATE"];
									if(date('d-M-Y',strtotime($po_date))=='01-Jan-1970'){
										$vpo_date='';
									}else{
										$vpo_date=date('d-M-Y',strtotime($po_date));
									}
									if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
										$vcd_date='';
									}else{
										$vcd_date=date('d-M-Y',strtotime($cd_date));
									}
									if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
										$vpd_date='';
									}else{
										$vpd_date=date('d-M-Y',strtotime($pd_date));
									}
									if(date('d-M-Y',strtotime($rd_date))=='01-Jan-1970'){
										$vrd_date='';
									}else{
										$vrd_date=date('d-M-Y',strtotime($rd_date));
									}
									
									$vtotalqty=$value["TOTALQTY"];
								
									if(!empty($nResults)){
									
										foreach($nResults as $k=>$v){
											$table_data.= '<tr>		
											<td>'.$vagent_responsible.'</td>
											
											<td>'.$vcust_name.'</td>
											<td>'.$vAPEX_CODE.'</td>
											<td>'.$vPO_REF_NO.'</td>
											
											<td>'.$vcust_item_no.'</td>
											<td>'.$vcust_po_no.'</td>
											<td>'.$vorder_id.'</td>
											<td>'.$shop.'</td>

											<td>'.$vSEASON.'</td>
											<td>'.$vapex_sales_part.'</td>
											<td>'.$vlast.'</td>
											<td>'.$vupper_leather_1.'</td>
											<td>'.$vlining.'</td>
											<td>'.$vlining2.'</td>
											<td>'.$vsocks.'</td>
											<td>'.$voutsole_article.'</td>
											
											<td>'.$vshipment_mode.'</td>
											<td>'.$vprice.'</td>
											<td>'.$vpo_date.'</td>
											<td>'.$vcd_date.'</td>
											<td>'.$vpd_date.'</td>
											<td>'.$vrd_date.'</td>
											<td>'.$vtotalqty.'</td>';
									
										$vtotalqty=0;
											
											if($shop_order_val==$shop){
											$table_data.= '	<td class="alert-info">0</td>
												<td class="alert-info">0</td>
												<td class="alert-info">0</td>';
												$shop_order_val=$shop;
											}else{
											$table_data.= '
												<td class="alert-info">'.$v["UPPER_CUTTING"].'</td>
												<td class="alert-info">'.$v["UPPER_SEWING"].'</td>
												<td class="alert-info">'.$v["LASTING"].'</td>';
												$shop_order_val=$shop;
											}
										
										$table_data.= '	
											<td class="alert-success">'.$v["INVOICED_QTY"].'</td>
											<td class="alert-success">'.($v["LASTING"]-$v["INVOICED_QTY"]).'</td>';
										
										$table_data.='</tr>';
											
										}
										
									}else{
										$table_data.= '<tr>		
										<td>'.$vagent_responsible.'</td>
										
										<td>'.$vcust_name.'</td>
										<td>'.$vAPEX_CODE.'</td>
										<td>'.$vPO_REF_NO.'</td>
										
										<td>'.$vcust_item_no.'</td>
										<td>'.$vcust_po_no.'</td>
										<td>'.$vorder_id.'</td>
										<td>'.$shop.'</td>

										<td>'.$vSEASON.'</td>
										<td>'.$vapex_sales_part.'</td>
										<td>'.$vlast.'</td>
										<td>'.$vupper_leather_1.'</td>
										<td>'.$vlining.'</td>
										<td>'.$vlining2.'</td>
										<td>'.$vsocks.'</td>
										<td>'.$voutsole_article.'</td>
										
										<td>'.$vshipment_mode.'</td>
										<td>'.$vprice.'</td>
										<td>'.$vpo_date.'</td>
										<td>'.$vcd_date.'</td>
										<td>'.$vpd_date.'</td>
										<td>'.$vrd_date.'</td>
										<td class="alert-warning">'.$vtotalqty.'</td>';
									
										$table_data.= '
										<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>';
									$table_data.= '</tr>';
									}	
										
									
								}
					}else{
						//$table_data.= '<tr><td>No Result Found</td></tr>';
					}
					$table_data.= '</tbody></table>';
						$table_data=str_replace(";","",$table_data);
						$table_data;
						?>
						
						 <script language="javascript">
						 $(document).ready(function(){
										$.ajax({
											url:"write_excel_from_html_table.php",
											beforeSend:function(){
												$("#processed_result").html('<h3><i class="fa fa-spinner fa-spin fa-2x" ></i> Loading. Please wait...</h3>');
											},
											success:function(result){
												$("#processed_result").html(result);
											}
											
										})
										});
										</script>
										<?php
										echo str_repeat(' ',1024*64);
										flush();
						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'HTML_TABLE']=$table_data;


					}


						?>
						
						
							</div>
						</div>
						

	<?php
}


}
?>

<script type="text/javascript">
	
	$(function(){
 function exportTableToCSV($table, filename) {
                var $headers = $table.find('tr:has(th)')
                    ,$rows = $table.find('tr:has(td)')
                    // Temporary delimiter characters unlikely to be typed by keyboard
                    // This is to avoid accidentally splitting the actual contents
                    ,tmpColDelim = String.fromCharCode(11) // vertical tab character
                    ,tmpRowDelim = String.fromCharCode(0) // null character
                    // actual delimiter characters for CSV format
                    ,colDelim = '","'
                    ,rowDelim = '"\r\n"';
                    // Grab text from table into CSV formatted string
                    var csv = '"';
                    csv += formatRows($headers.map(grabRow));
                    csv += rowDelim;
                    csv += formatRows($rows.map(grabRow)) + '"';
                    // Data URI
					console.log(csv);
                    //var csvData = 'data:application/csv;charset=utf-8,' + encodeURIComponent(csv);
                    var csvData = 'data:application/csv;charset=utf-8,' + encodeURIComponent(csv);
                $(this)
                    .attr({
                    'download': filename
                        ,'href': csvData
                        //,'target' : '_blank' //if you want it to open in a new window
                });
                //------------------------------------------------------------
                // Helper Functions 
                //------------------------------------------------------------
                // Format the output so it has the appropriate delimiters
                function formatRows(rows){
                    return rows.get().join(tmpRowDelim)
                        .split(tmpRowDelim).join(rowDelim)
                        .split(tmpColDelim).join(colDelim);
                }
                // Grab and format a row from the table
                function grabRow(i,row){
                     
                    var $row = $(row);
                    //for some reason $cols = $row.find('td') || $row.find('th') won't work...
                    var $cols = $row.find('td'); 
                    if(!$cols.length) $cols = $row.find('th');  
                    return $cols.map(grabCol)
                                .get().join(tmpColDelim);
                }
                // Grab and format a column from the table 
                function grabCol(j,col){
                    var $col = $(col),
                        $text = $col.text();
                    return $text.replace('"', '""'); // escape double quotes
                }
            }
            // This must be a hyperlink
            $(".export_table_to_csv").click(function (event) {
                // var outputFile = 'export'
                var outputFile = window.prompt("What do you want to name your output file..") || 'export';
                outputFile = outputFile.replace('.csv','') + '.csv'
                 
                // CSV
                exportTableToCSV.apply(this, [$('.table-responsive>table'), outputFile]);
                
                // IF CSV, don't do event.preventDefault() or return false
                // We actually need this to be a typical hyperlink
            });

	});

</script>