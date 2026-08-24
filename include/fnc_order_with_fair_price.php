

<?php 

/*
	File Name: fnc_order_with_fair_price.php
	Author: Abid Hasan
	Mathod: season_wise_order_with_fair_price
	Param: ord_season, ord_season_year

*/




	function season_wise_order_with_fair_price(){

		?>
				<div class="sidebar">

					<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
					<input type="hidden" name="sql" value="season_wise_order_with_fair_price_submit" />
					<ul>
						<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
						<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
					</ul>

				</div>

			<div class="main-area">			
				<div class="table-content">
					<div class="container-fluid">
						<div class="row-fluid">
							<div class="span2" style="text-align:right;">
								<div class="widget">
									<div class="widget-title">
										<h4>Search</h4>
									</div>
									<div class="padded">
										<div>
											<label>SEASON</label>
											<select class="input-mini" name="ord_season" required>
												<option></option>
												<option value="SS">SS</option>
												<option value="AW">AW</option>
											</select>
											<select class="input-mini" name="ord_season_year" required>
												<option></option>
												<?php 
												$i=date("y")-1;
												$j=date("y")+2;
												for($i;$i<($j);$i++){
													echo '<option value="'.$i.'">'.$i.'</option>';
												}
												?>
											</select>

										</div>
									</div>
									<div class="widget-title">
										<button type="submit">Search</button>
									</div>
								</div>
								</form>				
							</div>
							
							

		<?php
	}



function season_wise_order_with_fair_price_submit(){

	include("admin/connection.php");

	$ord_season 	=$_POST['ord_season'];
	$ord_season_year=$_POST['ord_season_year'];


	$SQL="select ord.last, ord.apex_sales_part,ord.cust_code, ord.cust_name,ord.price, SUM(ord.totalQty) totalQty
		,ncd.NCD,SUM(ord.price-(ord.price*ncd.NCD*.01)) as withoutNCD, 
		ncd.Commission1, SUM((ord.price-(ord.price*ncd.NCD*.01))-((ord.price-(ord.price*ncd.NCD*.01))*ncd.Commission1*.01)) after_commision1, 
		ncd.Commission2,SUM(((ord.price-(ord.price*ncd.NCD*.01))-((ord.price-(ord.price*ncd.NCD*.01))*ncd.Commission1*.01))-(((ord.price-(ord.price*ncd.NCD*.01))-((ord.price-(ord.price*ncd.NCD*.01))*ncd.Commission1*.01))*ncd.Commission2*.01)) after_commision2
		 ,isnull(fp.[f_Price],0) [f_Price]
		 ,isnull(fp.[f_Price2],0) [f_Price2]
		 ,isnull(fp.[f_Price3],0) [f_Price3]
		from tbl_order ord
		left outer join tbl_cn_ncd_commission ncd on ncd.cust_code=ord.cust_code
		left outer join tbl_Fair_Price fp on fp.[Article ]=ord.apex_sales_part AND ord.ord_season=fp.season and ord.ord_season_year=fp.season_year
		where ord.order_status=1
		and ord_season='$ord_season' and ord_season_year=$ord_season_year
		group by ord.last, ord.apex_sales_part,ord.cust_code, ord.cust_name,ord.price
		, ncd.NCD, ncd.Commission1, ncd.Commission2 ,fp.[f_Price]
			  ,fp.[f_Price2]
			  ,fp.[f_Price3] 
		order by ord.last, ord.apex_sales_part,ord.cust_code";

	$rs=odbc_exec($conn_db, $SQL);

	?>
<div class="span10">
	<div class="widget" >

		<div class="padded table-responsive">
										
		<table class="table table-bordered table-condensed" id="datatable-3">
			<thead>
				<th> LAST </th>
				<th> APEX SALES PART </th>
				<th> CUST CODE </th>
				<th> CUST NAME </th>
				<th> PRICE </th>
				<th> TOTALQTY </th>
				<th> NCD(%) </th>
				<th> WITHOUTNCD </th>
				<th> COMMISSION1(%) </th>
				<th> AFTER COMMISION1 </th>
				<th> COMMISSION2 (%) </th>
				<th> AFTER COMMISION2 </th>
				<th> F PRICE </th>
				<th> F PRICE2 </th>
				<th> F PRICE3 </th>
			</thead>
			<tbody>

	<?php
	while(odbc_fetch_row($rs)){

		$last 				=odbc_result($rs, "last");
		$apex_sales_part 	=odbc_result($rs, "apex_sales_part");
		$cust_code 			=odbc_result($rs, "cust_code");
		$cust_name 			=odbc_result($rs, "cust_name");
		$price 				=odbc_result($rs, "price");
		$totalQty 			=odbc_result($rs, "totalQty");
		$NCD 				=odbc_result($rs, "NCD");
		$withoutNCD 		=$price-($price*$NCD*.01);
		$Commission1 		=odbc_result($rs, "Commission1");
		$after_commision1	=$withoutNCD-($withoutNCD*$Commission1*.01);
		$Commission2 		=odbc_result($rs, "Commission2");
		$after_commision2	=$after_commision1-($after_commision1*$Commission2*.01);
		$f_Price 			=odbc_result($rs, "f_Price");
		$f_Price2 			=odbc_result($rs, "f_Price2");
		$f_Price3 			=odbc_result($rs, "f_Price3");

		echo '
			<tr>
				<td>'.$last.'</td>
				<td>'.$apex_sales_part.'</td>
				<td>'.$cust_code.'</td>
				<td>'.$cust_name.'</td>
				<td>'.$price.'</td>
				<td>'.$totalQty.'</td>
				<td>'.$NCD.'</td>
				<td>'.$withoutNCD.'</td>
				<td>'.$Commission1.'</td>
				<td>'.$after_commision1.'</td>
				<td>'.$Commission2.'</td>
				<td>'.$after_commision2.'</td>
				<td>'.$f_Price.'</td>
				<td>'.$f_Price2.'</td>
				<td>'.$f_Price3.'</td>
			</tr>
		';

	}

	?>

			</tbody>
		</table>


			</div>
		</div>
	</div>
</div>
	<?php

}


