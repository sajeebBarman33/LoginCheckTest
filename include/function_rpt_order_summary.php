<?php
/**
*  order summary Report
Included functions

1. order_summary
2. order_summary_result

3. size_summary
4. size_summary_result

*/

function order_summary(){

	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="order_summary">
		<input type="hidden" name="sql" value="sql_order_summary">
		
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
			<h4> Date Range wise Summary </h4>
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
										SELECT DATE FIELD
								</td>
								<td>
									<SELECT name="date_field">
										<OPTION value="cd_date">CD Date</option>
										<OPTION value="cust_po_date">PO Date</option>
									</SELECT>
								</td>
								<td>
								</td>
								</tr>
								
								
								<tr>
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" />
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
								<input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  />
								</td>
								<td>
								<input type="radio" name="report_type" value="pdf"> PDF </input>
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


function order_summary_result(){
	
	include('admin/connection.php');
	
	$date_field=$_POST['date_field'];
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
	
	$type=$_POST['report_type'];
	
	if($type=="table"){
		
	$sql="SELECT [sl]
		  ,[order_id]
		  ,[cust_code]
		  ,[cust_name]
		  ,[cust_po_no]
		  ,[po_ref_no]
		  ,[order_receive_date]
		  ,[cd_date]
		  ,[pd_date]
		  ,[shop_order_no]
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
		  ,[lining]
		  ,[socks]
		  ,[outsole_article]
		  ,[pre_shop_order_ref]
		  ,[totalqty]
		  ,[price]
		  ,[currency]
		  ,[update_status]
		  ,[rd_date]
		  ,[cust_po_date]
	  FROM [tbl_order]
	  WHERE order_status=1 and $date_field BETWEEN '$from' AND '$to'";
	$sql.=$condition;
		$rs=odbc_exec($conn_db,$sql);
		if(!$rs)
			{exit("Error in SQL".$rs);}
		
			$count= odbc_num_rows($rs);
			if($count<1)
			{
				echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between '.$from.' and '.$to.' </div>';
			}
			else{
			echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
					?>
						
						<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('order_summary', 'Order Summary')"></a>
						<?php
						echo '
	
					</div>
			
					<div class="padded table-responsive">
			
			
			
			';
			echo "<table class='table table-bordered report ' id='order_summary'><tr><h4>".strtoupper($date_field)."  range between ".$from." and ".$to." </h4></tr>";
			echo "<tr><th>Order ID</th>";
			
			echo "<th>Shop Order</th>";
			echo "<th>Cust. Code</th>";
			echo "<th>Cust. Name</th>";
			echo "<th>Apex Article</th>";
			echo "<th>Old Article</th>";
			echo "<th>Customer Item</th>";
			echo "<th>Customer Po.No</th>";
			echo "<th>Last</th>";
			echo "<th>Currency</th>";
			echo "<th>Price</th>";
			echo "<th>Quantity</th>";
			echo "<th width='70px'>PO Date</th>";
			echo "<th width='70px'>CD Date</th>";
			echo "<th width='70px'>PD Date</th>";
			echo "<th width='70px'>RD Date</th></tr>";
			
			while (odbc_fetch_array($rs)){
			
			$order_id=odbc_result($rs,"order_id");
			$cust_code=odbc_result($rs,"cust_code");
			$cust_name=odbc_result($rs,"cust_name");
			$cust_po_no=odbc_result($rs,"cust_po_no");
			$po_ref_no=odbc_result($rs,"po_ref_no");
			$order_receive_date=odbc_result($rs,"order_receive_date");
			$po_date=date("d-M-Y",strtotime(odbc_result($rs,"cust_po_date")));
			$cd_date=odbc_result($rs,"cd_date");
			
			$pd_date=odbc_result($rs,"pd_date");
			$PD=date("d-M-Y",strtotime($pd_date));
		//	$cwd_date=odbc_result($rs,"cwd_date");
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
			$price=round(odbc_result($rs,"price"),2);
			$update_status=odbc_result($rs,"update_status");
			$rd_date=odbc_result($rs,"rd_date");
			$r=date("d-M-Y",strtotime($rd_date));
			
			if($r=='01-Jan-1970'){
				$r='';
			}
			
			if($po_date=='01-Jan-1970'){
				$po_date='';
			}
			
			
			if($PD=='01-Jan-1970'){
				$PD='';
			}
			
			echo "<tr><td>".$order_id."</td>";
			echo "<td>".$shop_order_no."</td>";
			echo "<td>".$cust_code."</td>";
			echo "<td>".$cust_name."</td>";
			echo "<td>".$apex_sales_part."</td>";
			echo "<td>".$old_apex_aritcle."</td>";
			echo "<td>".$cust_item_no."</td>";
			echo "<td>".$cust_po_no."</td>";
			echo "<td>".$last."</td>";
			echo "<td>".$currency."</td>";
			echo "<td>".$price."</td>";
			echo "<td>".$totalqty."</td>";
			echo "<td>".$po_date."</td>";
			$x=date("d-M-Y", strtotime($cd_date));
			echo "<td>'".$x."</td>";
			echo "<td>'".$PD."</td>";
			echo "<td>'".$r."</td></tr>";
			
			}
			echo "</table>";
			echo "</div>";
			echo "</div>";
			echo "</div>";
			
		?> <input type="button" onclick="tableToExcel('order_summary', 'Order Summary')" value="Export to Excel"> <?php
		}
	}else{
	
		$query=" SELECT 
			[order_id]
		  ,[cust_code]
		  ,[cust_name]
		  ,[cust_po_no]
		  ,[cust_po_date]
		  ,[po_ref_no]
		  ,[order_receive_date]
		  ,[cd_date]
		  ,[pd_date]
		  ,[shop_order_no]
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
		  ,[lining]
		  ,[socks]
		  ,[outsole_article]
		  ,[pre_shop_order_ref]
		  ,[totalqty]
		  ,[price]
		  ,[currency]
		  ,[update_status]
		  ,[rd_date] from  tbl_order WHERE order_status=1 and  tbl_order.$date_field BETWEEN '$from' AND '$to'";
	$query.=$condition;
	$daterange="Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));
	
	
		$filename='order_summary'; 
		$title=$date_field."Wise Order Summary";
		crystalreport($filename,$query,$title,$daterange);

	} // end if
}


function size_summary(){

echo '<h3 class="title">Date Range wise Size Summary</h3>
	  <div class="container-fluid navbar-inner">
		<div><p></p></div>
		<form method="POST" action="home.php" name="size_summary">
		<input type="hidden" name="sql" value="sql_size_summary">
		
			<div class="row-fluid">
			<div class="span2" style="text-align:right">Date From : </div>
			<div class="span3"><input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" /></div>
			<div class="span2"><input type="radio" name="field" value="last" class="radio" checked="checked"/> Last</div>
			<div class="span2"><input type="radio" name="field" value="cust_code" class="radio" /> Customer</div>
			<div class="span2"><input type="radio" name="field" value="apex_sales_part" class="radio" /> Apex Sales Part</div>
			</div>
		<div class="row-fluid"><div class="span2" style="text-align:right">	Date To : </div>
		<div class="span3"><input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  /></div>
		<div class="span2"><input type="radio" name="field" value="cust_po_no" class="radio" /> Customer PO No</div>
		</div>
		
		<button type="submit"> Submit </button></form></div>';


}

function size_summary_result(){

include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];
	$field=$_POST['field'];

$sql="Select c.$field as $field,
	sum(case when b.size_code=1 then  a.qty else 0 end) as size31
	,sum(case when b.size_code=2 then  a.qty else 0 end) as size32
	,sum(case when b.size_code=3 then  a.qty else 0 end) as size33
	,sum(case when b.size_code=4 then  a.qty else 0 end) as size34
	,sum(case when b.size_code=5 then  a.qty else 0 end) as size35
	,sum(case when b.size_code=6 then  a.qty else 0 end) as size36
	,sum(case when b.size_code=7 then  a.qty else 0 end) as size37
	,sum(case when b.size_code=8 then  a.qty else 0 end) as size38
	,sum(case when b.size_code=9 then  a.qty else 0 end) as size39
	,sum(case when b.size_code=10 then  a.qty else 0 end) as size40
	,sum(case when b.size_code=11 then  a.qty else 0 end) as size41
	,sum(case when b.size_code=12 then  a.qty else 0 end) as size42
	,sum(case when b.size_code=13 then  a.qty else 0 end) as size43
	,sum(case when b.size_code=14 then  a.qty else 0 end) as size44
	,sum(case when b.size_code=15 then  a.qty else 0 end) as size45
	,sum(case when b.size_code=16 then  a.qty else 0 end) as size46
	,sum(case when b.size_code=17 then  a.qty else 0 end) as size47
	,sum(case when b.size_code=18 then  a.qty else 0 end) as size48
	,sum( a.qty) as [total]
FROM tbl_order_dtls a left join tbl_size b
ON a.id=b.size_code
left join tbl_order c on a.order_id=c.order_id
WHERE c.[cd_date] BETWEEN '$from' AND '$to'
GROUP BY 
c.$field
";

$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
	
		$count= odbc_num_rows($rs);
		if($count<1)
		{
			echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in '.$field.' and  date range between '.$from.' & '.$to.' </div>';
		}
		else{
		
		echo "<table class='table table-bordered' id='size_summary'><tr><h4> $field wise result. Date range between $from and $to </h4></tr>";
		echo "<tr><th>".$field."</th>";
		echo "<th>31</th>";
		echo "<th>32</th>";
		echo "<th>33</th>";
		echo "<th>34</th>";
		echo "<th>35</th>";
		echo "<th>36</th>";
		echo "<th>37</th>";
		echo "<th>38</th>";
		echo "<th>39</th>";
		echo "<th>40</th>";
		echo "<th>41</th>";
		echo "<th>42</th>";
		echo "<th>43</th>";
		echo "<th>44</th>";
		echo "<th>45</th>";
		echo "<th>46</th>";
		echo "<th>47</th>";
		echo "<th>48</th>";
		echo "<th>Total</th><tr>";
		
		while (odbc_fetch_array($rs)){	
		
			$field_val=odbc_result($rs,$field);
			
			if($field=='cust_code'){
				$cust_name=ReturnFieldValue("tbl_customer","cust_code='$field_val'","cust_name");
				echo "<tr><td>".$field_val." # ".$cust_name."</td>";
			} else{
				echo "<tr><td>".$field_val."</td>";
			}
			for($i=31;$i<49;$i++){
				$size="size".$i;
				echo "<td>".odbc_result($rs,$size)."</td>";
			}	
			echo "<td>".odbc_result($rs,"total")."</td><tr>";
		}
		echo "</table>";
		
	?> <input type="button" onclick="tableToExcel('size_summary', 'Size Summary')" value="Export to Excel"> <?php
	}
}


function rpt_order_with_image(){

include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];
	$q="SELECT c.* FROM tbl_customer c, tbl_customer_access a WHERE c.cust_code=a.cust_code and a.user_id='$user_id' ";
	$r=odbc_exec($conn_db, $q);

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
			<h4>  </h4>
		</div>
	</div>
	
	
	
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span4">

				<form method="POST" action="order_with_image_excel.php" name="rpt_order_with_image_search" target="_blank">
				<input type="hidden" name="sql" value="rpt_order_with_image_search_submit">
						

					<div class="widget">
						<div class="widget-title">
						<h4>Order With Image</h4>
						
						</div>
						<div class="padded">
							<label>Season</label>
							<select name="ord_season"  class="input-mini">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
							<select name="ord_season_year" class="input-mini">
								<?php
								for($i=date("y")+1;$i>14;$i--){
									echo '<option value="'.$i.'">'.$i.'</option>';
								}
								?>
							</select>

							<label>Cusstomer</label>
							<select name="cust_code">
								<option value="">All</option>
							<?php
							while (odbc_fetch_row($r)) {
								echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
							}
							?>
							</select>
						</div>
						<div class="panel-footer">
						<button type="submit">Submit</button>
						</div>
					</div>

					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
	
}


?>