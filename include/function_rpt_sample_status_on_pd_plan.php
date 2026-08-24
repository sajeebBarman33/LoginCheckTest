<?php
/**
*  order summary Report
*/

function rpt_sample_status_on_pd_plan(){

	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="rpt_sample_status_on_pd_plan">
		<input type="hidden" name="sql" value="sql_rpt_sample_status_on_pd_plan">
		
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
				<h4>SAMPLE STATUS BASED ON PRODUCTION PLAN</h4>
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
								<input type="text" name="date_from"  class="datepicker" placeholder="yyyy-mm-dd" />
								</td>
								</tr>
								
							<tr>
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to" class="datepicker" placeholder="yyyy-mm-dd"  />
								</td>
								</tr>
								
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


function sql_rpt_sample_status_on_pd_plan(){

	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];
	$cust_code	=$_POST["cust_code"];
	$cust_name	='All';
	$condition='';
	if($cust_code=='All'){
			$condition='';
	}else{
			$condition="AND cust_code in('$cust_code')";
	}
	

?>
<script> document.title = "SAMPLE STATUS BASED ON PRODUCTION PLAN"; </script>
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
				<h4>SAMPLE STATUS BASED ON PRODUCTION PLAN [<i>Date between : <?php echo $from ." AND ". $to;  ?></i>]</h4>
			</div>
		</div>
		
		<div class="panel">
			<div class="panel-body table-responsive">
	
	
<?php	

	
 $SQL="SELECT 
      sample_order_id,
      order_id,
      sample_order_no,
      SHOP_ORDER_NO,
      cust_name,
      cust_po_no,
      cust_item_no,
      order_type,
      apex_sales_part,
      last,
      upper_leather_1,
      totalqty,
      pd_date,
      approval,
      sample_cat,
      sample_cat_status,
      sample_type,
      pd_sl_no,
      pd,
      group_no,
      release_status AS bom_status,
      SpecSheetStatus
      FROM [view_im_order_with_sample]
	where pd_date between '$from' and '$to'
	";
	$SQL.=$condition;
	
	$rs2=odbc_exec($conn_db,$SQL);
	
	$rs_oms=odbc_exec($conn_db,$SQL);		
	if($rs_oms){
		
						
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
					
					
					echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
							<thead>
								<tr>
									<th class="alert alert-success">Sample Order ID</th>
									<th class="alert alert-success">Sample Order No</th>
									
									<th class="alert alert-success">Com. Order ID</th>
									<th class="alert alert-success">Shop Order No</th>
									<th class="alert alert-success">Customer</th>
									<th class="alert alert-success">Cust. PO</th>
									<th class="alert alert-success">Cust. Item No</th>
									<th class="alert alert-success">Order Type</th>
									<th class="alert alert-success">Article</th>
									<th class="alert alert-success">Last</th>
									<th class="alert alert-success">Upper</th>
									<th class="alert alert-success">Order Qty</th>
									<th class="alert alert-info">Approval</th>
									<th class="alert alert-info">Sample Category</th>

									<th class="alert alert-info">PD</th>
									<th class="alert alert-info">Group No</th>
									<th class="alert alert-info">BOM Status</th>
									<th class="alert alert-info">Spec Status</th>
									<th class="alert alert-info">Sample Status</th>
									<th class="alert alert-warning">PD Date</th>
									<th class="alert alert-warning">Production Start Date</th>
									<th class="alert alert-success">pd sl no</th>
									
								</tr>
							</thead><tbody>';
										
					
					
					while($k<=$j){
					
					$shop_order_no=	substr(${'shop_order_no'.$k},3);
					
					 $Query="SELECT 
								SO.ORDER_NO SHOP_ORDER_NO, SO.RELEASE_NO, SO.SEQUENCE_NO, SO.EARLIEST_START_DATE ,
								SO.CLOSE_DATE from ifsapp.SHOP_ORD so 
							WHERE SO.ORDER_NO in('$shop_order_no')";
				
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
						
						$shop='';

						$i=0;
						
						foreach($array1 as $key => $value){

							$shop=$value['SHOP_ORDER_NO'];
							  $i++;
							  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
								
									$vorder_id=$value["ORDER_ID"];
									$sample_order_id=$value["SAMPLE_ORDER_ID"];
									$sample_order_no=$value["SAMPLE_ORDER_NO"];
									$pd_sl_no=$value["PD_SL_NO"];
									$vcust_name=$value["CUST_NAME"];
									$vcust_po_no=$value["CUST_PO_NO"];
									$vcust_item_no=$value["CUST_ITEM_NO"];
									$vorder_type=$value["ORDER_TYPE"];
									$vapex_sales_part=$value["APEX_SALES_PART"];
									$vlast=$value["LAST"];
									$vupper_leather_1=$value["UPPER_LEATHER_1"];
									$vtotalqty=$value["TOTALQTY"];
									$vpd_date=date("Y-m-d",strtotime($value["PD_DATE"]));
									if($vpd_date=='1970-01-01')
									$vpd_date='';
									
									$vapproval=$value["APPROVAL"];
									$vsample_cat=$value["SAMPLE_CAT"];
									$vsample_cat_status=$value["SAMPLE_CAT_STATUS"];
									$vpd_sl_no=$value["PD_SL_NO"];

									$vpd=$value["PD"];
									$vgroup_no=$value["GROUP_NO"];
									$vbom_status=$value["BOM_STATUS"];
									$vspec_status=$value["SPECSHEETSTATUS"];

								
									if(!empty($nResults)){
									
										foreach($nResults as $k=>$v){
										echo '<tr class="row_order">		
											<td>'.$sample_order_id.'</td>
											<td>'.$sample_order_no.'</td>
											
											<td>'.$vorder_id.'</td>
											<td>'.$shop.'</td>
											<td>'.$vcust_name.'</td>
											<td>'.$vcust_po_no.'</td>
											<td>'.$vcust_item_no.'</td>
											<td>'.$vorder_type.'</td>
											<td>'.$vapex_sales_part.'</td>
											<td>'.$vlast.'</td>
											<td>'.$vupper_leather_1.'</td>
											<td>'.$vtotalqty.'</td>
											<td>'.$vapproval.'</td>
											<td>'.$vsample_cat.'</td>

											<td>'.$vpd.'</td>
											<td>'.$vgroup_no.'</td>
											<td>'.$vbom_status.'</td>
											<td>'.$vspec_status.'</td>




											<td>'.$vsample_cat_status.'</td>


											<td>'.$vpd_date.'</td>
											';
										
										$vtotalqty=0;
										$EARLIEST_START_DATE=date("Y-m-d",strtotime($v["EARLIEST_START_DATE"]));
											if($EARLIEST_START_DATE=='1970-01-01')
											$EARLIEST_START_DATE='';
											
										echo '<td>'.$EARLIEST_START_DATE.'</td>';
										echo '<td>'.$pd_sl_no.'</td>';

										
										echo '</tr>';
											
										}
										
									}else{
										echo '<tr class="row_order">		
											<td>'.$sample_order_id.'</td>
											<td>'.$sample_order_no.'</td>
											<td>'.$vorder_id.'</td>
											<td>'.$shop.'</td>
											<td>'.$vcust_name.'</td>
											<td>'.$vcust_po_no.'</td>
											<td>'.$vcust_item_no.'</td>
											<td>'.$vorder_type.'</td>
											<td>'.$vapex_sales_part.'</td>
											<td>'.$vlast.'</td>
											<td>'.$vupper_leather_1.'</td>
											<td>'.$vtotalqty.'</td>
											<td>'.$vapproval.'</td>
											<td>'.$vsample_cat.'</td>
											
											<td>'.$vpd.'</td>
											<td>'.$vgroup_no.'</td>
											<td>'.$vbom_status.'</td>
											<td>'.$vspec_status.'</td>

											<td>'.$vsample_cat_status.'</td>


											<td>'.$vpd_date.'</td>
											';
											
										$vtotalqty=0;
										echo '<td></td>';
										echo '<td>'.$pd_sl_no.'</td>';
									echo '</tr>';
									}	
								}
							

	}
echo '</tbody></table>';
echo '
	</div>
	</div>
	</div>

';
}
?>