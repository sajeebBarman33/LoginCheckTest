<?php

function cust_last_summary(){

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
			<div style="padding:1px;">
				<h4>ORDER SUMMARY REPORT</h4>
			</div>
		</div>		

		<div class="row-fluid">
			<div class="span12">


  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#size_wise"><h4>SIZE WISE</h4></a></li>
    <li><a data-toggle="tab" href="#last_month"><h4>LAST + MONTH WISE </h4></a></li>
  </ul>

  <div class="tab-content">
    <div id="size_wise" class="tab-pane fade in active">
     
      	<div class="row-fluid">
			<div class="col-md-8 col-md-offset-2">
				<div class="widget">
					<div class="widget-title">
						 <h4>SIZE WISE ORDER SUMAMRY</h4>
					</div>
			
					<div class="padded">					
						<form method="POST" action="home.php" name="cust_last_summary">
							<input type="hidden" name="sql" value="sql_cust_last_summary">

							<table CLASS="table"  style="padding:5px" class="report">
							<tr>
								<td style="text-align:right; padding:5px">PO Date From</td>
								<td><input type="text" align="right" name="date_from" id="date_from" placeholder="yyyy-mm-dd" required="required" /></td>
								
								<td><input type="checkbox" name="month_wise" value="month_wise" id="month_wise" /> Month Wise</td>
								<td><input type="checkbox" name="last" value="last"" id="last" /> Last</td>
								
							</tr>
							
							<tr>
								<td  style="text-align:right; padding:5px">Date To</td>
								<td><input type="text"  name="date_to" id="date_to" placeholder="yyyy-mm-dd" required="required"  />	</td>
							
							<td><input type="checkbox" name="customer" value="customer"" id="customer" /> Customer </td>
							<td><input type="checkbox" name="apex_sales_part" value="name="apex_sales_part" /> Apex Sales Part </td>
							</tr>
							</table>
								
							<button type="submit"> Submit </button>
						</form>

					</div>
				</div>	
			</div>	 
		</div>
    </div>
    
    <div id="last_month" class="tab-pane fade">
     
		<div class="row-fluid">
			<div class="col-md-8 col-md-offset-2">
				<div class="widget">
					<div class="widget-title ">
						 <h4>LAST + MONTH WISE ORDER SUMMARY </h4>
					</div>
					<div class="padded">
						
						<form method="POST" action="home.php" name="cust_last_summary">
							<input type="hidden" name="sql" value="last_month_summary_submit">
							<table class="table">
								<tr>
									<td>
								
								  <input type="radio" name="optionsRadios" id="optionsRadios1" value="season_wise" checked>
								  	
								SEASON WISE:<br/> 
									<select class="input-mini" name="season" >
										<option></option>
										<option value="SS">SS</option>
										<option value="AW">AW</option>
									</select>
									<select class="input-mini" name="season_year" >
										<option></option>
										<?php 
											
										$i=date("y")-5;
										$j=date("y")+2;
										for($i;$i<($j);$i++){
											echo '<option value="'.$i.'">'.$i.'</option>';
										}
										?>
									</select>

								</td>
								</tr>
								<tr>
								<td>
								
							
								  <input type="radio" name="optionsRadios" id="optionsRadios2" value="date_wise">
								  PO Date Wise <br/>
								 FROM 	<input type="text"  align="right" class="datepicker input-medium" name="date_from" id="cwd_date" placeholder="yyyy-mm-dd" />
								 TO		<input type="text"  name="date_to"  class="date-picker input-medium" id="cd_date" placeholder="yyyy-mm-dd"  />
							
								</td>
								</tr>
								<tr>
								<td>
									<span class="pull-right"><button type="submit" class="btn btn-primary">Submit</button></span>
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


function cust_last_summary_result(){

	 $from=$_POST['date_from'];
	 $to=$_POST['date_to'];
	 
	
/*	 
	$month_wise="";
	$customer="";
	$apex_sales_part="";
	$last="";

	$month_wise=$_POST['month_wise'];
	$customer=$_POST['customer'];
	$apex_sales_part=$_POST['apex_sales_part'];
	$last=$_POST["last"];

	
echo "month_wise".$month_wise." , customer". $customer .", apex_sales_part ".$apex_sales_part." ,last" .	$last=$_POST["last"];
	
*/
	/**
	* 
	* @var 
$query=" SELECT tbl_order.*, tbl_order.cd_date, tbl_order_dtls.qty, tbl_size.size_eur, tbl_size.size_us
	 FROM   (tbl_order tbl_order INNER JOIN AFLDB.dbo.tbl_order_dtls tbl_order_dtls ON tbl_order.order_id=tbl_order_dtls.order_id) INNER JOIN tbl_size tbl_size ON tbl_order_dtls.id=tbl_size.size_code
	 WHERE tbl_order.cd_date BETWEEN '$from' AND '$to' ";
	 
	* 
	*/
	
	

	$query=" SELECT tbl_order_quantity.size32, tbl_order_quantity.size33, tbl_order_quantity.size34, tbl_order_quantity.size35, tbl_order_quantity.size36, tbl_order_quantity.size37, tbl_order_quantity.size38, tbl_order_quantity.size39, tbl_order_quantity.size40, tbl_order_quantity.size41, tbl_order_quantity.size42, tbl_order_quantity.size43, tbl_order_quantity.size44, tbl_order_quantity.size45, tbl_order_quantity.size46, tbl_order_quantity.size47, tbl_order_quantity.size48, tbl_order_quantity.size31, tbl_order.last, tbl_order.cust_code, tbl_order.apex_sales_part, tbl_order.cd_date
 FROM   tbl_order tbl_order INNER JOIN tbl_order_quantity tbl_order_quantity ON tbl_order.order_id=tbl_order_quantity.order_id WHERE tbl_order.order_status=1 AND tbl_order.cust_po_date BETWEEN '$from' AND '$to'";

	$daterange="Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));
	
	
	if(isset($_POST["month_wise"]) && isset($_POST["last"]) && isset($_POST["apex_sales_part"])&& isset($_POST["customer"]) )
	{		
		$filename='month_last_article_customer_size'; 
		$title="Month->Last->Article->Customer wise size";
		crystalreport($filename,$query,$title,$daterange);
			
	}elseif(isset($_POST["month_wise"]) && isset($_POST["last"]) && isset($_POST["apex_sales_part"])&& !isset($_POST["customer"]) )
	{
		
		$filename='month_last_article_size'; 
		$title="Month->Last->Article wise size";
		crystalreport($filename,$query,$title,$daterange);
		
	}elseif(isset($_POST["month_wise"]) && isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& !isset($_POST["customer"]) )
	{
		
		$filename='month_last_size'; 
		$title="Month->Last wise size";
		crystalreport($filename,$query,$title,$daterange);
	
			
	}elseif(isset($_POST["month_wise"]) && !isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& !isset($_POST["customer"]) )
	{
		
		$filename='month_size'; 
		$title="Month wise size";
		crystalreport($filename,$query,$title,$daterange);
		
	}elseif(!isset($_POST["month_wise"]) && !isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& !isset($_POST["customer"]) )
	{
		
		
		$filename='size'; 
		$title="Size wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
			
	}
	
	elseif(isset($_POST["month_wise"]) && isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& isset($_POST["customer"]) )
	
	{// MONTH last Customer wise size
		
		$filename='Month_last_customer_size'; 
		$title="Month -> Last -> Customer wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
		elseif(isset($_POST["month_wise"]) && !isset($_POST["last"]) && isset($_POST["apex_sales_part"])&& isset($_POST["customer"]) )
	
	{// MONTH last Customer wise size
		
		$filename='Month_article_customer_size'; 
		$title="Month -> Article -> Customer wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
	elseif(!isset($_POST["month_wise"]) && isset($_POST["apex_sales_part"]) && isset($_POST["last"]) && !isset($_POST["customer"]) )
	
	{//article last Customer wise size
		
		 $query="SELECT tbl_order.apex_sales_part, tbl_order.last, tbl_order_quantity.size31, tbl_order_quantity.size32, tbl_order_quantity.size33, tbl_order_quantity.size34, tbl_order_quantity.size35, tbl_order_quantity.size36, tbl_order_quantity.size37, tbl_order_quantity.size38, tbl_order_quantity.size39, tbl_order_quantity.size40, tbl_order_quantity.size41, tbl_order_quantity.size42, tbl_order_quantity.size43, tbl_order_quantity.size44, tbl_order_quantity.size45, tbl_order_quantity.size46, tbl_order_quantity.size47, tbl_order_quantity.size48
 FROM   {oj AFLDB.dbo.tbl_order tbl_order LEFT OUTER JOIN AFLDB.dbo.tbl_order_quantity tbl_order_quantity ON tbl_order.order_id=tbl_order_quantity.order_id}
 WHERE tbl_order.order_status=1 AND tbl_order.cd_date BETWEEN '$from' AND '$to'
 ORDER BY tbl_order.last, tbl_order.apex_sales_part";
		
		
		$filename='last_article_size'; 
		$title="Last -> Article wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}

	elseif(!isset($_POST["month_wise"]) && isset($_POST["apex_sales_part"]) && isset($_POST["last"]) && isset($_POST["customer"]) )
	
	{//article last Customer wise size
		
		$filename='article_last_customer_size'; 
		$title="Article -> Last -> Customer wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
	elseif(!isset($_POST["month_wise"]) && isset($_POST["apex_sales_part"]) && !isset($_POST["last"]) && !isset($_POST["customer"]) )
	
	{//article last Customer wise size
		
		$filename='article_size'; 
		$title="Article wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
	elseif(!isset($_POST["month_wise"]) && isset($_POST["apex_sales_part"]) && !isset($_POST["last"]) && isset($_POST["customer"]) )
	
	{//article last Customer wise size
		
		$filename='article_customer_size'; 
		$title="Article -> Last -> Customer wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
		elseif(!isset($_POST["month_wise"]) && isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& isset($_POST["customer"]) )
	
	{//  last Customer wise size
		
		$filename='last_customer_size'; 
		$title="Last wise Customer wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
		elseif(!isset($_POST["month_wise"]) && isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& !isset($_POST["customer"]) )
	
	{//  last Customer wise size
		
		$filename='last_size'; 
		$title="Last wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
	elseif(isset($_POST["month_wise"]) && !isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& isset($_POST["customer"]) )
	
	{// MONTH Customer wise size
		
		$filename='Month_customer_size'; 
		$title="Size wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
	elseif(isset($_POST["month_wise"]) && !isset($_POST["last"]) && isset($_POST["apex_sales_part"])&& !isset($_POST["customer"]) )
	
	{// MONTH article wise size
		
		$filename='month_article_size'; 
		$title="Month wise article wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
	
	elseif(!isset($_POST["month_wise"]) && !isset($_POST["last"]) && !isset($_POST["apex_sales_part"])&& isset($_POST["customer"]))
	{// Customer wise size
		
		$filename='customer_size'; 
		$title=" Customer wise Size wise Total Quantity";
		crystalreport($filename,$query,$title,$daterange);
	
	}
}

/*++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++*/



function last_month_summary_submit(){
	
		
	include('admin/connection.php');
	
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];
	
	 $optionsRadios=$_POST['optionsRadios'];
	 $season=$_POST['season'];
	 $season_year=$_POST['season_year'];

	 $condition='';
	 $title='';
	if($optionsRadios=='season_wise'){
		$condition=" ord.ord_season='$season' AND ord.ord_season_year=$season_year";
		$title='<h3>SEASION WISE</h3>SEASON :'.$season. $season_year;
	}else{
		$condition=" ord.cust_po_date between '$from' and '$to' ";
		$title='<h3>PO DATE WISE</h3>PO Date between '.$from.' and '.$to;
	}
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
	<div class="panel panel-default">
		<div class="panel-heading">
	
		<div class="row">
			<div class="col-md-3">
				<a class="btn btn-primary" href="home.php?m=report"><i class="fa fa-arrow-left"> </i> Back to Search</a>	
			</div>
			<div class="col-md-6 text-center">
				<?php echo $title; ?>
			</div>
	
			<div class="col-md-3 text-right" >
				<button class="btn btn-primary export_xls">Export to Excel <i class="fa fa-file-excel-o"></i></button>
			</div>
		</div>
	
	
	<?php
	
	echo '</div>
		<div class="panel-body">
	';

/*
	$Query="SELECT last,jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, dec
			FROM (
				SELECT 
				   last,left(datename(month,cust_po_date),3)as [month], 
					totalQty as totalQty 
				FROM tbl_order
				where order_status=1 AND $condition
			) as s
			PIVOT
			(
				SUM(totalQty)
				FOR [month] IN (jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, dec)
			)AS x";
*/

	$Query="SELECT last,last_part_code,jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, dec
			FROM (
				SELECT 
				   ord.last,lst.last_part_code,left(datename(month,ord.cust_po_date),3)as [month], 
					ord.totalQty as totalQty 
				FROM tbl_order ord 
				LEFT OUTER JOIN tbl_article_last lst
				ON ord.last=lst.last
				where ord.order_status=1 AND $condition
			) as s
			PIVOT
			(
				SUM(totalQty)
				FOR [month] IN (jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, dec)
			)AS x";
			
$res=odbc_exec($conn_db,$Query);

	echo '<table class="table table-bordered table-condensed table-hover" id="tblExport">
			<tr>
				<th>LAST</th>
				<th>LAST PART CODE</th>
				<th>LAST CREATED</th>
				<th>JAN</th>
				<th>FEB</th>
				<th>MAR</th>
				<th>APR</th>
				<th>MAY</th>
				<th>JUN</th>
				<th>JUL</th>
				<th>AUG</th>
				<th>SEP</th>
				<th>OCT</th>
				<th>NOV</th>
				<th>DEC</th>
				<th>TOTAL</th>
			</tr>
	';
while(odbc_fetch_row($res)){
	$last=strtoupper(trim(odbc_result($res,'last')));
	$last_part_code=strtoupper(trim(odbc_result($res,'last_part_code')));
	$PART_NO='66-'.$last;

	$last_create_date=ReturnFieldValueIFS("ifsapp.inventory_part","PART_NO='$last_part_code'","CREATE_DATE");
	
	//$last_create_date=ReturnFieldValueIFS("ifsapp.inventory_part","PART_NO ('60%') AND description like ('%$last%')","CREATE_DATE");
	
	//$last_create_date=ReturnFieldValueIFS("ifsapp.inventory_part","PART_NO like('60%') AND description like ('%$last%')","CREATE_DATE");
	
	$last_create_date=date("M, Y",strtotime($last_create_date));
	if($last_create_date=="Jan, 1970"){
		$last_create_date='';
	}
	$jan=odbc_result($res,'jan');
	$feb=odbc_result($res,'feb');
	$mar=odbc_result($res,'mar');
	$apr=odbc_result($res,'apr');
	$may=odbc_result($res,'may');
	$jun=odbc_result($res,'jun');
	$jul=odbc_result($res,'jul');
	$aug=odbc_result($res,'aug');
	$sep=odbc_result($res,'sep');
	$oct=odbc_result($res,'oct');
	$nov=odbc_result($res,'nov');
	$dec=odbc_result($res,'dec');
	$total=$jan+$feb+$mar+$apr+$may+$jun+$jul+$aug+$sep+$oct+$nov+$dec;
	
	echo '<tr>
			<td>'.$last.'</td>
			<td>'.$last_part_code.'</td>
			<td>'.$last_create_date.'</td>
			<td>'.$jan.'</td>
			<td>'.$feb.'</td>
			<td>'.$mar.'</td>
			<td>'.$apr.'</td>
			<td>'.$may.'</td>
			<td>'.$jun.'</td>
			<td>'.$jul.'</td>
			<td>'.$aug.'</td>
			<td>'.$sep.'</td>
			<td>'.$oct.'</td>
			<td>'.$nov.'</td>
			<td>'.$dec.'</td>
			<td>'.$total.'</td>
			
	</tr>';
}
echo '</table>
	
		</div>
		</div>

';
}




?>