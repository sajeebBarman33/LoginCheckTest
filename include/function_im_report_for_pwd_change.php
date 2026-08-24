<?php
function customer_wise_im_report_from_temp(){

	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="customer_wise_im_report">
		<input type="hidden" name="sql" value="sql_customer_wise_im_report_from_temp">
		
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
			<h4> Customer wise Order Report after CD date Change </h4>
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
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" required="required"/>
								</td>

								<td>
								<input type="radio" name="report_type" value="table" checked="checked"> Table </input>
								</td>
	
							</tr>
								
							<tr>
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  required="required"/>
								</td>

								<td>
								<input type="radio" name="report_type" value="pdf"> PDF </input>
								</td>

								</tr>
								
							<tr>
							<?php
							/*
									if($_SESSION["SESS_PREVELIGE"]=="admin"){
									$user_id='';
									echo "user: <select name='user_id'><option value='All'>All</option>";
									$sql="select user_id,user_name from tbl_user  where user_area='IM' order by user_id";			
										$rs=odbc_exec($conn_db,$sql);
										
										while(odbc_fetch_row($rs)){
											
											echo "<option value='".odbc_result($rs,'user_id')."'>".odbc_result($rs,'user_name')."</option>";
										
											$user_id.=",".odbc_result($rs,'user_id');
											
										}
									$user_id= substr($user_id, 1);
									echo "</select>";
									}
								*/
								
								?>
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

function sql_customer_wise_im_report_from_temp(){
	
	
	
	require("admin/connection.php");

	$user_id	=$_SESSION["SESS_MEMBER_ID"];
	$from		=$_POST["date_from"];
	$to			=$_POST["date_to"];
	$cust_code	=$_POST["cust_code"];
	$cust_name	='All';
	$report_type=$_POST["report_type"];
	
	
	if($report_type=='pdf'){
	
			if($_SESSION["SESS_PREVELIGE"]=="admin"){
											
					if($cust_code=='All'){
						$sql="  SELECT View_for_pwd_change.order_id, View_for_pwd_change.apex_code, View_for_pwd_change.cust_po_no, View_for_pwd_change.cust_item_no,
							View_for_pwd_change.cd_date, View_for_pwd_change.pwd_date_pre, View_for_pwd_change.shop_order_no, View_for_pwd_change.apex_sales_part, View_for_pwd_change.old_apex_aritcle,
							 View_for_pwd_change.last, View_for_pwd_change.upper_leather_1, View_for_pwd_change.lining, View_for_pwd_change.price, View_for_pwd_change.totalqty,
							 View_for_pwd_change.cd_date
							 FROM   AFLDB.dbo.View_for_pwd_change View_for_pwd_change
						 Where View_for_pwd_change.order_status=1 and View_for_pwd_change.cd_date between '$from' AND '$to'
						 ORDER BY View_for_pwd_change.cd_date, View_for_pwd_change.apex_code";
					 
					}else{
					$sql="  SELECT View_for_pwd_change.order_id, View_for_pwd_change.apex_code, View_for_pwd_change.cust_po_no, View_for_pwd_change.cust_item_no,
							View_for_pwd_change.cd_date, View_for_pwd_change.pwd_date_pre, View_for_pwd_change.shop_order_no, View_for_pwd_change.apex_sales_part, View_for_pwd_change.old_apex_aritcle,
							 View_for_pwd_change.last, View_for_pwd_change.upper_leather_1, View_for_pwd_change.lining, View_for_pwd_change.price, View_for_pwd_change.totalqty,
							 View_for_pwd_change.cd_date
							 FROM   AFLDB.dbo.View_for_pwd_change View_for_pwd_change
						 Where View_for_pwd_change.order_status=1 and View_for_pwd_change.cd_date between '$from' AND '$to'
						  AND View_for_pwd_change.cust_code in ('$cust_code' )
						 ORDER BY View_for_pwd_change.cd_date, View_for_pwd_change.apex_code";
						
						}
														
			}else{
					
					if($cust_code=='All'){
					
							$sql="  SELECT View_for_pwd_change.order_id, View_for_pwd_change.apex_code, View_for_pwd_change.cust_po_no, View_for_pwd_change.cust_item_no,
							 View_for_pwd_change.cd_date, View_for_pwd_change.pwd_date_pre, View_for_pwd_change.shop_order_no, View_for_pwd_change.apex_sales_part, View_for_pwd_change.old_apex_aritcle,
							 View_for_pwd_change.last, View_for_pwd_change.upper_leather_1, View_for_pwd_change.lining, View_for_pwd_change.price, View_for_pwd_change.totalqty,
							 View_for_pwd_change.cd_date
							 FROM   AFLDB.dbo.View_for_pwd_change View_for_pwd_change
						 Where View_for_pwd_change.order_status=1 and View_for_pwd_change.cd_date between '$from' AND '$to'
						  AND View_for_pwd_change.cust_code in (select cust_code FROM tbl_customer where IM_responsable in('$user_id') )
						 ORDER BY View_for_pwd_change.cd_date, View_for_pwd_change.apex_code";
					 
					}else{
					$sql="  SELECT View_for_pwd_change.order_id, View_for_pwd_change.apex_code, View_for_pwd_change.cust_po_no, View_for_pwd_change.cust_item_no,
							View_for_pwd_change.cd_date, View_for_pwd_change.pwd_date_pre, View_for_pwd_change.shop_order_no, View_for_pwd_change.apex_sales_part, View_for_pwd_change.old_apex_aritcle,
							 View_for_pwd_change.last, View_for_pwd_change.upper_leather_1, View_for_pwd_change.lining, View_for_pwd_change.price, View_for_pwd_change.totalqty,
							 View_for_pwd_change.cd_date
							 FROM   AFLDB.dbo.View_for_pwd_change View_for_pwd_change
						 Where View_for_pwd_change.order_status=1 and View_for_pwd_change.cd_date between '$from' AND '$to'
						  AND View_for_pwd_change.cust_code in ('$cust_code' )
						 ORDER BY View_for_pwd_change.cd_date, View_for_pwd_change.apex_code";
						
						}
						
			}
						
		$daterange="Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));
	
	
		
		$filename='customer_order_check_pwd_date'; 
		echo $title="Customer Order check CD Date change";
		
		crystalreport($filename,$sql,$title,$daterange);				
						
						
	}else{
			
			
			
			$gTotal=0;

			if($_SESSION["SESS_PREVELIGE"]=="admin"){
											
								if($cust_code=='All'){
									$sql="SELECT * FROM View_for_pwd_change  where order_status=1 and cd_date between '$from' AND '$to'
								  order by cd_date, apex_code
								  ";
								  
								}else{
									$sql="SELECT * FROM View_for_pwd_change  where order_status=1 and cust_code in ('$cust_code' ) and cd_date between '$from' AND '$to' 
									order by cd_date, apex_code
									";
									$cust_name=ReturnFieldValue("tbl_customer","cust_code='$cust_code'","cust_name");
								}
																
					}else{
											
			
									if($cust_code=='All'){
										$sql="SELECT *  FROM View_for_pwd_change  where order_status=1 and  cust_code in (select cust_code FROM tbl_customer where IM_responsable in('$user_id') ) and cd_date between '$from' AND '$to'
									  order by cd_date, apex_code ";
									}else{
										$sql="SELECT * FROM View_for_pwd_change  where order_status=1 and cust_code in ('$cust_code' ) and cd_date between '$from' AND '$to'
										order by cd_date, apex_code";
										$cust_name=ReturnFieldValue("tbl_customer","cust_code='$cust_code'","cust_name");
									}
					}
			
			$table_name="order_Search_Result";
			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']=$table_name;
			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;
			
			$rs=odbc_exec($conn_db,$sql);
			
			$count=odbc_num_rows($rs);
			
					echo '
					<div class="span12">
									<div class="widget">
										<div class="widget-title">
										<!--
										<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
										-->
										';
										?>
										
										<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name;?>', '<?php echo $table_name;?>')"></a>
										<?php
					
										echo '<h4>Result </h4> <i> No. of Record/s '.$count /* substr($condition, 4) */.'</i>
					
										
										</div>
										
										<div class="padded">';
			
			if($count>0){
				echo "<table class='table table-condensed' id=".$table_name.">
					 <tr><th colspan='11' style='text-align:center;'><STRONG>CUSTOMER DELIVERY DATE BETWEEN ".$from." AND ".$to.".</STRONG></BR>CUSTOMER : ".$cust_name."</th></tr>
					 <tr>
					 <th>Order ID</th>
					 <th>Apex Code</th>
					 <th>Customer PO No</th>
					 <th>Customer Item No</th>
					 <th>C.D. Date</th>
					 <th>Simulated Date</th>
					 <th >Shop order No</th>
					 <th>Apex Sales Part</th>
					 <th>Last</th>
					 <th>Price</th>
					 <th>Quantity</th>
					 </tr>";
				
				while(odbc_fetch_row($rs)){
				
					$cust_po_no=odbc_result($rs,"cust_po_no");
					$cd_date=date('d-m-Y',strtotime(odbc_result($rs,"cd_date")));
					$pwd_date_pre=date('d-m-Y',strtotime(odbc_result($rs,"pwd_date_pre")));
					$cust_code=odbc_result($rs,"cust_code");
					$cust_name=odbc_result($rs,"cust_name");
					$apex_code=odbc_result($rs,"apex_code");
					$price=round(odbc_result($rs,"price"),2);
					$apex_sales_part=odbc_result($rs,"apex_sales_part");
					$shop_order_no=odbc_result($rs,"shop_order_no");
					$cust_item_no=odbc_result($rs,"cust_item_no");
					$order_id=odbc_result($rs,"order_id");
					$last=odbc_result($rs,"last");
					$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
					$upper_leather_1=odbc_result($rs,"upper_leather_1");
					$upper_leather_2=odbc_result($rs,"upper_leather_2");
					$upper_leather_3=odbc_result($rs,"upper_leather_3");
					$upper_leather_4=odbc_result($rs,"upper_leather_4");
					$upper_leather_5=odbc_result($rs,"upper_leather_5");
					$lining=odbc_result($rs,"lining");
					$lining2=odbc_result($rs,"lining2");
					$totalqty=odbc_result($rs,"totalqty");
					
					$gTotal=$gTotal+$totalqty;
					$x='';
					if($cd_date!=$pwd_date_pre){
						$x=' class="alert alert-danger "';
					}
				echo '<tr>
					<td>'.$order_id.'</td>
					<td>'.$apex_code.'</td>
					<td>'.$cust_po_no.'</td>
					<td>'.$cust_item_no.'</td>
					<td>'.$cd_date.'</td>
					<td'.$x.'>'.$pwd_date_pre.'</td>
					<td>'.$shop_order_no.'</td>
					<td>'.$apex_sales_part.'</td>
					<td>'.$last.'</td>
					<td class="text-right" >'.$price.'</td>
					<td style="text-align:right;">'.$totalqty.'</td>
					</tr>';
					
				}
				echo "<strong><tr><td colspan='13'>Total</td><td style='text-align:right;'>".$gTotal."</td></tr></strong>";
				echo "</table>";
				
			}else{
			
				echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between '.$from.' and '.$to.' </div>';
			
			}
			
			echo '
					</div>
					</div>';
	}
}

?>