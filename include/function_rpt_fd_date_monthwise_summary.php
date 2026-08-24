<style>
.report td{
padding:5px;
}
</style>

<?php 



/**
*  order summary Report
*/

function fd_date_wise_monthly_summary(){

?>
		<div class="sidebar">

		<form method="POST" action="home.php" name="order_summary">
		<input type="hidden" name="sql" value="sql_fd_date_wise_monthly_summary">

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
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
							<h5>Planned Delivery Date wise Summary Report</h5>
						</div>
				
						<div class="padded">					
						
							<table class="report">
							<tr>
							<td>
							<div  style="text-align:right">Date From : </div>
							</td>
							<td>
							<input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" />
							</td>
							<td>
							<input type="checkbox" name="Last_wise_monthly" value="Last_wise_monthly" > Last </input>
							</td>
							<td>
							<input type="checkbox" name="article" value="article" > Article </input>
							</td>
													
							</tr>
							
							<tr>
							<td>
							<div  style="text-align:right">Date To : </div>
							</td>
							<td>
							<input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  />
							</td>
							<td>
							<input type="checkbox" name="cust_wise_monthly" value="cust_wise_monthly" > Customer</input>
							</td>	
							
							<td>
							<input type="checkbox" name="type" value="type" > Type </input>
							</td>
							
							</tr>
							<tr>
							<td>
							<button type="submit"> Submit </button>
							
							</td>
							<td colspan=3 >
							<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Note :</strong> For table view submit without any option. </div>
							</td>
							</tr>
							</table>
							
							</form>
						
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php		




}

/**
* * Oder
* 
*/



/**
* ** Function order monthly summary start
* 
*/

function sql_fd_date_wise_monthly_summary(){

?>

<?php	
	
	include('admin/connection.php');
	
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];
	
$query=" SELECT * FROM   tbl_order tbl_order INNER JOIN tbl_order_quantity tbl_order_quantity 
	ON tbl_order.order_id=tbl_order_quantity.order_id WHERE tbl_order.order_status=1 AND tbl_order.pd_date BETWEEN '$from' AND '$to'";

	 $daterange="Planned Delivery Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));
	
	if(!isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && !isset($_POST["article"]))
	{
		 $filename='fd_cross_last_month'; 
		$title="Month->Last wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
			
	}elseif(isset($_POST["cust_wise_monthly"]) && !isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && !isset($_POST["article"]))
	{
		$filename='fd_cross_cust_month';
		$title="Month->Customer wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
		
	}elseif(isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && !isset($_POST["article"]))
	{
		
		$filename='fd_cross_cust_last_month'; 
		$title="Month->Customer-> wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
		
	}elseif(isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && isset($_POST["type"]) && !isset($_POST["article"]))
	{
		$filename='fd_cross_cust_last_type_month'; 
		$title="Month->Customer->Last->Type wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}elseif(!isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && isset($_POST["type"]) && !isset($_POST["article"]))
	{
		$filename='fd_cross_last_type_month'; 
		$title="Month->Last->Type wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}elseif(isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && isset($_POST["type"]) && isset($_POST["article"]))
	{
		$filename='fd_cross_cust_last_type_article_month'; 
		$title="Month->Last->Type->Article->Customer wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
		
	}elseif(!isset($_POST["cust_wise_monthly"]) && !isset($_POST["Last_wise_monthly"]) && isset($_POST["type"]) && isset($_POST["article"]))
	{
		$filename='fd_cross_type_article_month'; 
		$title="Month-Article->Type-> wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
		
	}elseif(!isset($_POST["cust_wise_monthly"]) && !isset($_POST["Last_wise_monthly"]) && isset($_POST["type"]) && !isset($_POST["article"]))
	{
		$filename='fd_cross_type_month'; 
		$title="Month-Type-> wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
		
	}elseif(isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && isset($_POST["article"]))
	{
		$filename='fd_cross_last_article_cust_month'; 
		$title="Month->Last->Article->Customer wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}elseif(!isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && isset($_POST["article"]))
	{
		$filename='fd_cross_last_article_month'; 
		$title="Month->Last->Article wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}elseif(!isset($_POST["cust_wise_monthly"]) && isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && isset($_POST["article"]))
	{
		$filename='fd_cross_last_article_month'; 
		$title="Month->Last->Article wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}elseif(!isset($_POST["cust_wise_monthly"]) && !isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && isset($_POST["article"]))
	{
		$filename='fd_cross_article_month'; 
		$title="Month->Article wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
	}elseif(isset($_POST["cust_wise_monthly"]) && !isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && isset($_POST["article"]))
	{
		$filename='fd_cross_article_cust_month'; 
		$title="Month->Article->Customer wise Quantity";
		crystalreport($filename,$query,$title,$daterange);
	}
	
	elseif(!isset($_POST["cust_wise_monthly"]) && !isset($_POST["Last_wise_monthly"]) && !isset($_POST["type"]) && !isset($_POST["article"]))
	{
	include('admin/connection.php');
	$sql="SELECT 
       [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
	  ,[old_apex_aritcle]
      ,[last]
      ,[pd_date]
      ,[im_status]
	  ,[cust_po_no]
      ,SUM(CASE WHEN order_type IS null THEN [totalqty] ELSE 0 END ) as [BLANK]
      ,SUM(CASE WHEN order_type='NEW' THEN [totalqty] ELSE 0 END ) as [NEW]
      ,SUM(CASE WHEN order_type='REPEAT' THEN [totalqty] ELSE 0 END ) as [REPEAT]
      ,SUM(CASE WHEN order_type='REPEAT ARTICLE' THEN [totalqty] ELSE 0 END ) as [R/A]
      ,SUM(CASE WHEN order_type='REPEAT WITH MODIFICATION' THEN [totalqty] ELSE 0 END ) as [R/M]
      ,SUM([totalqty]) as TotalQty
    FROM [tbl_order]
	WHERE order_status=1 AND pd_date BETWEEN '$from' AND '$to'
    GROUP BY 
    [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
	  ,[old_apex_aritcle]
      ,[last]
      ,[pd_date]
      ,[im_status]
	  ,[cust_po_no]";
	  
	  		$rs=odbc_exec($conn_db,$sql);
		if(!$rs)
			{exit("Error in SQL".$rs);}
		
			$count= odbc_num_rows($rs);
			if($count<1)
			{
				echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between '.$from.' and '.$to.' </div>';
			}
			else{
			
			?>
			
			<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_order_release" id="im_order_release" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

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
		<div style="padding:1px;">
		<input type="button" onclick="tableToExcel('order_type_wise_summary', 'Order Type Wise Summary')" value="Export to Excel">
	</div>
	</div>
				<div class="row-fluid">
					<div class="span12">
						<div class="widget">
							<div class="widget-title">
					
								<h5><table class="table table-bordered report" id="order_type_wise_summary" width=100%></h5>
								<tr><td colspan="13"><h4> Date range between <?php echo $from  .' and '.$to; ?> </h4></td></tr>
							</div>
					
							<div class="padded">					
							
								
								<tr>
									<th rowspan="2">CUSTOMER</th>
									<th rowspan="2">LAST</th>
									<th rowspan="2">ARTICLE</th>
									<th rowspan="2">OLD APEX ARTICLE</th>
									<th rowspan="2">ORDER ID</th>
									<th rowspan="2">IM STATUS</th>
									<th rowspan="2">PD DATE</th>
									<th rowspan="2">PO No.</th>
									<th colspan="5">ORDER TYPE</th>
									<th rowspan="2">TOTAL QTY</th>
								</tr>
								<tr>
									<th>BLANK</th>
									<th>NEW</th>
									<th>REPEAT</th>
									<th>REPEAT ARTICLE</th>
									<th>R W M</th>
								</tr>
						<?php								
									while (odbc_fetch_array($rs)){
								
									echo '<tr><td>'. $cust_name=odbc_result($rs,"cust_name");
									//echo '</td><td>'. $cust_code=odbc_result($rs,"cust_code");
									echo '</td><td>'. $last=odbc_result($rs,"last");
									echo '</td><td>'. $apex_sales_part=odbc_result($rs,"apex_sales_part");
									echo '</td><td>'. $old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
									echo '</td><td>'. $order_id=odbc_result($rs,"order_id");
									echo '</td><td>'. $im_status=odbc_result($rs,"im_status");
									$pd_date=odbc_result($rs,"pd_date");
									echo '</td><td>'. date("Y-m-d", strtotime($pd_date));
									echo '</td><td>'. $cust_po_no=odbc_result($rs,"cust_po_no");
									echo '</td><td>'. $BLANK=odbc_result($rs,"BLANK");
									echo '</td><td>'. $NEW=odbc_result($rs,"NEW");
									echo '</td><td>'. $REPEAT=odbc_result($rs,"REPEAT");
									echo '</td><td>'. $RepArt=odbc_result($rs,"R/A");
									echo '</td><td>'. $RWM=odbc_result($rs,"R/M");
									echo '</td><td>'. $TotalQty=odbc_result($rs,"TotalQty");
									echo '</td></tr>';
									}
													
								
			echo 				'</table>
								
							</div>
						</div>';
						?>
						<input type="button" onclick="tableToExcel('order_type_wise_summary', 'Order Type Wise Summary')" value="Export to Excel">
						<?php
			echo	'</div>
				</div>
			</div>
			';
			}
		
	}
	
	
}




/**
* * order monthly summary end
* 
*/



?>