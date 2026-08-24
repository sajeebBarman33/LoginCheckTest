<?php

if(file_exists("../admin/connection.php"))
	include("../admin/connection.php");


if(isset($_GET["token"]) && $_GET["token"]=="get_ESTIMATE_COST"){


$shop_order_no=$_GET["shop_order_no"];

	 		$q=" SELECT ROUND(sum(TOTAL_UNIT_COST),2) ESTIMATE_COST FROM ifsapp.SHOP_ORDER_COST_BUCKET3 sob WHERE order_no='$shop_order_no'";

	 		$r=odbc_exec($conn_ifs, $q);

	 		ob_start(); // block printing table with results

			(int)$number=odbc_result_all($r);

			ob_clean(); // block printing table with results

			if($number>0){

	 		echo odbc_result($r, "ESTIMATE_COST");
			}else{
				echo "0";
			}

	exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="get_MATERIAL_COST"){



 $shop_order_no=$_GET["shop_order_no"];

 	$q="SELECT sum(Comm_COST) comm_cost,sum(dev_COST) dev_cost, sum(oh_cost) oh_cost,
						sum(Comm_COST+dev_COST+oh_cost ) other_cost, material_cost
						 from(
						   SELECT    
						   	case when COST_BUCKET_ID  IN ('1006','1007','1008','1009','1011','1014') then
						   		SUM(TOTAL_UNIT_COST)   else   0   end   Comm_COST,
							case when COST_BUCKET_ID  IN ('1004','1010','1013') then   
						      SUM(TOTAL_UNIT_COST)   else   0   end   dev_COST,
						   	case when COST_BUCKET_ID  IN ('1002','1003','1012','1015','1016','1017','1018','1019') then
						         SUM(TOTAL_UNIT_COST)   else   0   end   oh_cost
						   FROM 
						   ifsapp.SHOP_ORDER_COST_BUCKET3 socb ,  ifsapp.SHOP_ORD so
						        WHERE 
						        socb.order_no=so.order_no
									and socb.sequence_no=so.sequence_no
									and socb.release_no=so.release_no 
									AND  so.ORDER_NO='$shop_order_no'
									AND socb.contract = 'UNIT1'
									AND so.STATE = 'Closed'
									AND so.QTY_COMPLETE > 0
									group by COST_BUCKET_ID
						    
						) oc,				           
						(SELECT  round(SUM(ACCUM_COST)/QTY_COMPLETE,2)Material_Cost   
						FROM     ifsapp.SO_ACTUAL_COST_DETAILS_UIV SOCOST, ifsapp.SHOP_ORD so
						WHERE
						     so.order_no = socost.order_no
						         AND so.sequence_no = socost.sequence_no
						         AND so.release_no = socost.release_no
						         AND SOCOST.contract = 'UNIT1'
						         AND SO.STATE = 'Closed'
						         AND so.QTY_COMPLETE > 0
						         AND socost.order_no='$shop_order_no'
						         AND COST_BUCKET_ID  IN ('110','3001','3004')
						GROUP BY 
						    socost.ORDER_NO, so.QTY_COMPLETE,socost.sequence_no, socost.release_no
						) cm
						group by Material_Cost";

						$c=odbc_exec($conn_ifs, $q);
						


						

							$data=array();
							$result=array();

							ob_start(); // block printing table with results

							(int)$number=odbc_result_all($c);

							ob_clean(); // block printing table with results

							if($number>0){
								$data["comm_cost"]=odbc_result($c, "comm_cost");
								$data["dev_cost"]=odbc_result($c, "dev_cost");
								$data["oh_cost"]=odbc_result($c, "oh_cost");
								$data["other_cost"]=odbc_result($c, "other_cost");
								$data["material_cost"]=odbc_result($c, "material_cost");
								$data["ACTUAL_COST"]=odbc_result($c, "other_cost")+odbc_result($c, "material_cost");

							}else{
								$data["comm_cost"]=0;
								$data["dev_cost"]=0;
								$data["oh_cost"]=0;
								$data["other_cost"]=0;
								$data["material_cost"]=0;
								$data["ACTUAL_COST"]=0;

							}




						
						$array[]=$data;


						echo json_encode($array);




	exit;
}

function minimum_price_report(){

$user_id=$_SESSION["SESS_MEMBER_ID"];

include('admin/connection.php');

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>


	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>Price & Margin Summary</h4>
				</div>
			</div>
<div class="row-fluid">
	<div class="col-md-3">
		<form action="reports.php" method="POST">
			<input type="hidden" name="sql" value="minimum_price_report_submit">
		
		<div class="panel panel-default">
		    <div class="panel-heading">
		    	<input type="radio" name="report_Type" value="report">Report
		    	<input type="radio" name="report_Type" value="summary" checked="checked">Summary

		    	<button type="submit" class="btn pull-right">Submit</button>

		    </div>
		    <div class="panel-body">
		        <table class="table">
		            <tr>
		                <th>SEASON</th>
		                <td>
		                    <select name="season" class="input-mini">
		                        <option value="SS">SS</option>
		                        <option value="AW">AW</option>
		                    </select>
		                    <select name="season_year"  class="input-mini">
		                        <?php 
		                        for($i=date("y")+1;$i>14;$i--){
		                            echo '<option value="'.$i.'">'.$i.'</option>';
		                        }
		                        ?>
		                    </select>
		                </td>
		            </tr>

		            <tr>
		                <th>Customer</th>
		                <td>
		                	<select name="cust_code" class="form-control">
		                		<option value=""></option>
		                	
		                	<?php 
		                	$sql="select c.* from tbl_customer c, tbl_customer_access ca where c.cust_code =ca.cust_code and ca.user_id='$user_id'";
		                		$r=odbc_exec($conn_db, $sql);
		                		while (odbc_fetch_row($r)) {
		                			$cust_code=odbc_result($r, "cust_code");
		                			$cust_name=odbc_result($r, "cust_name");
		                            echo '<option value="'.$cust_code.'">'.$cust_name.'</option>';
		                        }
		                        ?>
		                        </select>
		                </td>
		            </tr>

		            <tr>
		                <th>date 
		                	<select name="based_on" class="input-mini">
		                		<option value="cd_date">CD</option>
		                		<option value="pd_date">PD</option>
		                	</select>

		                </th>
		                <td>
		                	<input type="text" name="date_from" class="input-small datepicker">
		                	<input type="text" name="date_to" class="input-small datepicker">
		                </td>
		            </tr>
		            <tr>
		                <th>Article</th>
		                <td>
		                	<input type="text" name="apex_sales_part" class="form-control">
		                </td>
		            </tr>
		            <tr>
		                <th>Last</th>
		                <td>
		                	<input type="text" name="last" class="form-control">
		                </td>
		            </tr>
		            <tr>
		                <th>Group</th>
		                <td>
		                	<select name="group_no" class="form-control">
		                		<option value=""></option>
		                		<option value="Group 1">Group 1</option>
		                		<option value="Group 2">Group 2</option>
		                		<option value="Group 3">Group 3</option>
		                	</select>
		                </td>
		            </tr>
		        </table>
		    </div>

		</div>
	</form>
	</div>
</div>

<?php

}

//minimum_price_report_submit_old()
function minimum_price_report_submit(){

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>



	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>Price & Margin Summary</h4>
				</div>
			</div>
	<div class="row-fluid">
	<div class="panel panel-default">
		    <div class="panel-heading">
		    	<a href="reports.php?m=minimum_price_report" class="btn">Back to Search</a>
		    </div>
		    <div class="panel-body table-responsive" style="overflow-y: auto;">

		<?php

		$user_id=$_SESSION["SESS_MEMBER_ID"];
		include('admin/connection.php');


		$season=$_POST["season"];
		$season_year=$_POST["season_year"];

		$cond="";

		$cust_code=$_POST["cust_code"];
		if($cust_code!="")
			$cond=" AND o.cust_code='$cust_code'";

		$based_on=$_POST["based_on"];


		$date_from=$_POST["date_from"];
		$date_to=$_POST["date_to"];
		if($date_from!="" && $date_to!=""){
			$cond="AND $based_on between '$date_from' AND '$date_to'";
		}
		$apex_sales_part=$_POST["apex_sales_part"];
		if($apex_sales_part!="")
			$cond=" AND apex_sales_part='$apex_sales_part'";
		$last=$_POST["last"];
		if($last!="")
			$cond=" AND last='$last'";
		$group_no=$_POST["group_no"];
		if($group_no!="")
			$cond=" AND group_no='$group_no'";

		 $sql="SELECT order_id,	cust_name, cd_date,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	totalqty,	price,	currency,	Minimum_Price,	Adjusted_Price, pre_cost
		 FROM view_im_order_with_sample o
		 where ord_season='$season' and ord_season_year=$season_year $cond";


		 $sql="SELECT order_id,	o.cust_name, cd_date,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	totalqty,	price,	currency,	Minimum_Price,	 pre_cost
		,effective_percent
		, case when  ISNULL(c.effective_percent,0)=0 then price else price-(c.effective_percent/100)*price end Adjusted_Price
		 FROM view_im_order_with_sample o
		 left outer join tbl_customer_ncd_comm c on o.cust_code=c.cust_code and o.ord_season=c.season and o.ord_season_year=c.season_year
		 where ord_season='$season' and ord_season_year=$season_year $cond";

		    
		 $r=odbc_exec($conn_db, $sql);

		 $f=odbc_num_fields($r);

		 echo '<script>document.title = "Season’s Minimum Price List";</script>'; 

		 if($_POST["report_Type"]=="summary"){


			echo '<script>document.title = "Season’s Margin Summary";</script>'; 

		 	echo '<table class="table table-borderd table-condensed table-datatable" id="datatable-3">
		 		<thead>';

		 		for($i=1;$i<=$f;$i++){
		 			echo '<th>'. strtoupper(str_replace("_", " ",  odbc_field_name($r, $i))).'</th>';
		 		}
		 		echo '<th>MARGIN ON MINIMUM PRICE</th><th>MARGIN ON MINIMUM PRICE(%)</th>';
		 		echo '<th>MARGIN ON PRECOST</th><th>MARGIN ON PRECOST(%)</th>';
		 		echo '<th>ESTIMATE COST</th><th>ESTIMATE MARGIN</th><th>ESTIMATE MARGIN(%)</th>';
		 		echo '<th>MATERIAL COST</th><th>COMMON MATERIAL COST</th><th>DEV. COST</th><th>OVERHEAD COST</th>';
		 		echo '<th>ACTUAL COST</th><th>ACTUAL MARGIN</th><th>ACTUAL MARGIN(%)</th>';
		 		echo '</thead>
		 		<tbody>
		 		';

		 		$cd_m=date("m");
		 		$cd_y=date("Y");

		 		$rq="SELECT CURRENCY_RATE FROM ifsapp.CURRENCY_RATE WHERE TO_NUMBER(to_char(VALID_FROM,'MM'))=$cd_m AND TO_NUMBER(to_char(VALID_FROM,'YYYY'))=$cd_y AND CURRENCY_CODE='EUR' AND CURRENCY_TYPE='1'";
		 		$rt=odbc_exec($conn_ifs, $rq);
		 		 $rate_eur=odbc_result($rt, 1);

				$rq="SELECT CURRENCY_RATE FROM ifsapp.CURRENCY_RATE WHERE TO_NUMBER(to_char(VALID_FROM,'MM'))=$cd_m AND TO_NUMBER(to_char(VALID_FROM,'YYYY'))=$cd_y AND CURRENCY_CODE='USD' AND CURRENCY_TYPE='1'";
		 		$rt=odbc_exec($conn_ifs, $rq);
		 		 $rate_usd=odbc_result($rt, 1);

		 	while (odbc_fetch_row($r)) {
		 		$shop_order_no=odbc_result($r, "shop_order_no");
		 		$currency=odbc_result($r, "currency");
		 		$cd_date=odbc_result($r, "cd_date");
		 		$price=odbc_result($r,"price");
		 		$Adjusted_Price=odbc_result($r, "Adjusted_Price");

		 		$minimum_price=odbc_result($r, "Minimum_Price");
		 		$pre_cost=odbc_result($r, "pre_cost");

		 		//$rate=ReturnFieldValueIFS("ifsapp.CURRENCY_RATE","TO_NUMBER(to_char(VALID_FROM,'MM'))=$cd_m AND TO_NUMBER(to_char(VALID_FROM,'YYYY'))=$cd_y AND CURRENCY_CODE='$currency' AND CURRENCY_TYPE='1'","CURRENCY_RATE");

		 		
		 		$ESTIMATE_COST=0;
		 		$ACTUAL_COST=0;

		 		$comm_cost=0;
		 		$dev_cost=0;
		 		$oh_cost=0;
		 		$other_cost=0;
		 		$material_cost=0;

		 		if($shop_order_no!=""){

		 			//Query Modified by: Grirish
		 			// Date 18 02 2019

		 			$q="SELECT sum(Comm_COST) comm_cost,sum(dev_COST) dev_cost, sum(oh_cost) oh_cost,
						sum(Comm_COST+dev_COST+oh_cost ) other_cost, material_cost
						 from(
						   SELECT    
						   	case when COST_BUCKET_ID  IN ('1006','1007','1008','1009','1011','1014') then
						   		SUM(TOTAL_UNIT_COST)   else   0   end   Comm_COST,
							case when COST_BUCKET_ID  IN ('1004','1010','1013') then   
						      SUM(TOTAL_UNIT_COST)   else   0   end   dev_COST,
						   	case when COST_BUCKET_ID  IN ('1002','1003','1012','1015','1016','1017','1018','1019') then
						         SUM(TOTAL_UNIT_COST)   else   0   end   oh_cost
						   FROM 
						   ifsapp.SHOP_ORDER_COST_BUCKET3 socb ,  ifsapp.SHOP_ORD so
						        WHERE 
						        socb.order_no=so.order_no
									and socb.sequence_no=so.sequence_no
									and socb.release_no=so.release_no 
									AND  so.ORDER_NO='$shop_order_no'
									AND socb.contract = 'UNIT1'
									AND so.STATE = 'Closed'
									AND so.QTY_COMPLETE > 0
									group by COST_BUCKET_ID
						    
						) oc,				           
						(SELECT  round(SUM(ACCUM_COST)/QTY_COMPLETE,2)Material_Cost   
						FROM     ifsapp.SO_ACTUAL_COST_DETAILS_UIV SOCOST, ifsapp.SHOP_ORD so
						WHERE
						     so.order_no = socost.order_no
						         AND so.sequence_no = socost.sequence_no
						         AND so.release_no = socost.release_no
						         AND SOCOST.contract = 'UNIT1'
						         AND SO.STATE = 'Closed'
						         AND so.QTY_COMPLETE > 0
						         AND socost.order_no='$shop_order_no'
						         AND COST_BUCKET_ID  IN ('110','3001','3004')
						GROUP BY 
						    socost.ORDER_NO, so.QTY_COMPLETE,socost.sequence_no, socost.release_no
						) cm
						group by Material_Cost";

						$c=odbc_exec($conn_ifs, $q);

						$comm_cost=odbc_result($c, "comm_cost");
						$dev_cost=odbc_result($c, "dev_cost");
						$oh_cost=odbc_result($c, "oh_cost");
						$other_cost=odbc_result($c, "other_cost");
						$material_cost=odbc_result($c, "material_cost");


						$ACTUAL_COST=$other_cost+$material_cost;









		 		/*$ac_src=" ifsapp.SO_ACTUAL_COST_DETAILS_UIV SOCOST, ifsapp.SHOP_ORD so";
		 		$ac_condi=" so.order_no = socost.order_no
		         AND so.sequence_no = socost.sequence_no
		         AND so.release_no = socost.release_no
		         AND SOCOST.contract = 'UNIT1'
		         AND SO.STATE = 'Closed'
		         AND so.QTY_COMPLETE > 0
		         AND socost.order_no='$shop_order_no'
				GROUP BY socost.ORDER_NO, so.QTY_COMPLETE";
		 		$ac_return=" ROUND (SUM (ACCUM_COST) / QTY_COMPLETE,2) ACTUAL_COST";

		 		$ACTUAL_COST=ReturnFieldValueIFS($ac_src,$ac_condi,$ac_return);*/
		 		
		 		if($currency=="EURO"){
		 			$ACTUAL_COST= round($ACTUAL_COST/$rate_eur,2);

		 			$comm_cost= round($comm_cost/$rate_eur,2);
		 			$dev_cost= round($dev_cost/$rate_eur,2);
		 			$oh_cost= round($oh_cost/$rate_eur,2);
		 			$material_cost= round($material_cost/$rate_eur,2);

		 		}else{
		 			$ACTUAL_COST= round($ACTUAL_COST/$rate_usd,2);

		 			$comm_cost= round($comm_cost/$rate_usd,2);
		 			$dev_cost= round($dev_cost/$rate_usd,2);
		 			$oh_cost= round($oh_cost/$rate_usd,2);
		 			$material_cost= round($material_cost/$rate_usd,2);
		 		}
		 		
		 		$ac_src=" ifsapp.SO_ACTUAL_COST_DETAILS_UIV SOCOST, ifsapp.SHOP_ORD so";
		 		$ac_condi=" so.order_no = socost.order_no
		         AND so.sequence_no = socost.sequence_no
		         AND so.release_no = socost.release_no
		         AND SOCOST.contract = 'UNIT1'
		         AND SO.STATE = 'Closed'
		         AND so.QTY_COMPLETE > 0
		         AND socost.order_no='$shop_order_no'
				GROUP BY socost.ORDER_NO, so.QTY_COMPLETE";
		 		$ac_return=" ROUND (SUM (nval(ACCUM_COST,0)) / QTY_COMPLETE,2) ACTUAL_COST";

		 		$ESTIMATE_COST=ReturnFieldValueIFS("ifsapp.SHOP_ORDER_COST_BUCKET3 sob","order_no='$shop_order_no'","ROUND(sum(TOTAL_UNIT_COST),2) ESTIMATE_COST");
		 		if($currency=="EURO"){
		 			$ESTIMATE_COST= round($ESTIMATE_COST/$rate_eur,2);
		 		}else{
		 			$ESTIMATE_COST= round($ESTIMATE_COST/$rate_usd,2);
		 		}
		 		
		 		}// end if

		 		echo '<tr>';

		 		for($i=1;$i<=$f;$i++){
		 			echo '<td nowrap>'.odbc_result($r,$i).'</td>';
		 		}

				$std_margin=0;
				$std_margin_p=0;
		 		if($ESTIMATE_COST>0){
		 		$std_margin=$Adjusted_Price-$ESTIMATE_COST;	
		 		$std_margin_p=round(($std_margin*100)/$Adjusted_Price,2);
		 		}
		 		
		 		
		 		$act_margin=0;
		 		$act_margin_p=0;
		 		if($ACTUAL_COST>0){
		 		$act_margin=$Adjusted_Price-$ACTUAL_COST;
		 		$act_margin_p=round(($act_margin*100)/$Adjusted_Price,2);
		 		}

		 		$min_margin=0;
		 		$min_margin_p=0;
		 		if($minimum_price>0){
		 			$min_margin=$Adjusted_Price-$minimum_price;
		 			$min_margin_p=round(($min_margin*100)/$Adjusted_Price,2);
		 		}

		 		$pre_margin=0;
		 		$pre_margin_p=0;
		 		if($pre_cost>0){
		 			$pre_margin=$Adjusted_Price-$pre_cost;
		 			$pre_margin_p=round(($pre_margin*100)/$Adjusted_Price,2);
		 		}


		 		echo '<td>'.$min_margin.'</td>
		 			  <td>'.$min_margin_p.'</td>

		 			  <td>'.$pre_margin.'</td>
		 			  <td>'.$pre_margin_p.'</td>

		 			  <td>'.$ESTIMATE_COST.'</td>
		 			  <td>'.$std_margin.'</td>
		 			  <td>'.$std_margin_p.'</td>
		 			  <td>'.$material_cost.'</td>
		 			  <td>'.$comm_cost.'</td>
		 			  <td>'.$dev_cost.'</td>
		 			  <td>'.$oh_cost.'</td>
		 			  <td>'.$ACTUAL_COST.'</td>
		 			  <td>'.$act_margin.'</td>
		 			  <td>'.$act_margin_p.'</td>
		 			  </tr>';


		 		
		 	}
		 	echo '</tbody></table>';


		 }else{
		 	ECHO '<a href="write_excel.php" id="excel" class="btn btn-mini btn-primary" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true">Excel</i></a>';

			$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'minimum_price_report';
		    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

		 	$style='class="table table-borderd table-condensed table-datatable" id="datatable-4"';
		 	odbc_result_all($r, $style);
		 }

			?>
		</div>
		</div>
		</div>

	<?php
}



function minimum_price_report_submit_with_ajax(){

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>



	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>Price & Margin Summary</h4>
				</div>
			</div>
	<div class="row-fluid">
	<div class="panel panel-default">
		    <div class="panel-heading">
		    	<a href="reports.php?m=minimum_price_report" class="btn">Back to Search</a>
		    </div>
		    <div class="panel-body table-responsive" style="overflow-y: auto;">

		<style type="text/css">

			.myProgress {
			  width: 100%;
			  background-color: grey;
			  color:#FFFFFF;
			}

			#myBar {
			  width: 1%;
			  height: 20px;
			  background-color: green;
			  color:#FFFFFF;
			}

			#myProgressMaterial {
			  width: 100%;
			  background-color: grey;
			  color:#FFFFFF;
			}

			#MaterialBar {
			  width: 1%;
			  height: 20px;
			  background-color: green;
			  color:#FFFFFF;
			}
			
		</style>
			ESTIMATE COST
			<div  class="text-center myProgress">
			  <div id="myBar"  class="text-center"></div>
			</div>
			MATERIAL COST
			<div class="text-center myProgress">
			  <div id="MaterialBar"  class="text-center"></div>
			</div>

		<?php

		$user_id=$_SESSION["SESS_MEMBER_ID"];
		include('admin/connection.php');


		$season=$_POST["season"];
		$season_year=$_POST["season_year"];

		$cond="";

		$cust_code=$_POST["cust_code"];
		if($cust_code!="")
			$cond=" AND o.cust_code='$cust_code'";

		$based_on=$_POST["based_on"];


		$date_from=$_POST["date_from"];
		$date_to=$_POST["date_to"];
		if($date_from!="" && $date_to!=""){
			$cond="AND $based_on between '$date_from' AND '$date_to'";
		}
		$apex_sales_part=$_POST["apex_sales_part"];
		if($apex_sales_part!="")
			$cond=" AND apex_sales_part='$apex_sales_part'";
		$last=$_POST["last"];
		if($last!="")
			$cond=" AND last='$last'";
		$group_no=$_POST["group_no"];
		if($group_no!="")
			$cond=" AND group_no='$group_no'";

		 $sql="SELECT order_id,	cust_name, cd_date,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	totalqty,	price,	currency,	Minimum_Price,	Adjusted_Price, pre_cost
		 FROM view_im_order_with_sample o
		 where ord_season='$season' and ord_season_year=$season_year $cond";


		 $sql="SELECT order_id,	o.cust_name, cd_date,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	totalqty,	price,	currency,	Minimum_Price,	 pre_cost
		,effective_percent
		, case when  ISNULL(c.effective_percent,0)=0 then price else price-(c.effective_percent/100)*price end Adjusted_Price
		 FROM view_im_order_with_sample o
		 left outer join tbl_customer_ncd_comm c on o.cust_code=c.cust_code and o.ord_season=c.season and o.ord_season_year=c.season_year
		 where ord_season='$season' and ord_season_year=$season_year $cond";

		    
		 $r=odbc_exec($conn_db, $sql);

		 $f=odbc_num_fields($r);

		 echo '<script>document.title = "Season’s Minimum Price List";</script>'; 

		 if($_POST["report_Type"]=="summary"){


			echo '<script>document.title = "Season’s Margin Summary";</script>'; 

		 	echo '<table class="table table-borderd table-condensed table-datatable" id="datatable-3">
		 		<thead>';

		 		for($i=1;$i<=$f;$i++){
		 			echo '<th>'. strtoupper(str_replace("_", " ",  odbc_field_name($r, $i))).'</th>';
		 		}


		 		echo '<th>CURRENCY RATE</th><th>MARGIN ON MINIMUM PRICE</th><th>MARGIN ON MINIMUM PRICE(%)</th>';
		 		echo '<th>MARGIN ON PRECOST</th><th>MARGIN ON PRECOST(%)</th>';
		 		echo '<th>ESTIMATE COST</th><th>ESTIMATE MARGIN</th><th>ESTIMATE MARGIN(%)</th>';
		 		echo '<th>MATERIAL COST</th><th>COMMON MATERIAL COST</th><th>DEV. COST</th><th>OVERHEAD COST</th>';
		 		echo '<th>ACTUAL COST</th><th>ACTUAL MARGIN</th><th>ACTUAL MARGIN(%)</th>';
		 		echo '</thead>
		 		<tbody>
		 		';

		 		$cd_m=date("m");
		 		$cd_y=date("Y");

		 		$rq="SELECT CURRENCY_RATE FROM ifsapp.CURRENCY_RATE WHERE TO_NUMBER(to_char(VALID_FROM,'MM'))=$cd_m AND TO_NUMBER(to_char(VALID_FROM,'YYYY'))=$cd_y AND CURRENCY_CODE='EUR' AND CURRENCY_TYPE='1'";
		 		$rt=odbc_exec($conn_ifs, $rq);
		 		 $rate_eur=odbc_result($rt, 1);

				$rq="SELECT CURRENCY_RATE FROM ifsapp.CURRENCY_RATE WHERE TO_NUMBER(to_char(VALID_FROM,'MM'))=$cd_m AND TO_NUMBER(to_char(VALID_FROM,'YYYY'))=$cd_y AND CURRENCY_CODE='USD' AND CURRENCY_TYPE='1'";
		 		$rt=odbc_exec($conn_ifs, $rq);
		 		 $rate_usd=odbc_result($rt, 1);

		 		 $abid=0;

		 	while (odbc_fetch_row($r)) {
		 		$abid++;

		 		$shop_order_no=odbc_result($r, "shop_order_no");
		 		$currency=odbc_result($r, "currency");
		 		$cd_date=odbc_result($r, "cd_date");
		 		$price=odbc_result($r,"price");
		 		$Adjusted_Price=odbc_result($r, "Adjusted_Price");

		 		$minimum_price=odbc_result($r, "Minimum_Price");
		 		$pre_cost=odbc_result($r, "pre_cost");

		 		//$rate=ReturnFieldValueIFS("ifsapp.CURRENCY_RATE","TO_NUMBER(to_char(VALID_FROM,'MM'))=$cd_m AND TO_NUMBER(to_char(VALID_FROM,'YYYY'))=$cd_y AND CURRENCY_CODE='$currency' AND CURRENCY_TYPE='1'","CURRENCY_RATE");

		 		
		 		$ESTIMATE_COST=0;
		 		$ACTUAL_COST=0;

		 		$comm_cost=0;
		 		$dev_cost=0;
		 		$oh_cost=0;
		 		$other_cost=0;
		 		$material_cost=0;


		 		$rate=0;

		 		if($currency=="EURO"){
		 			$rate=$rate_eur;
		 		}else{
		 			$rate=$rate_usd;
		 		}
		 		

		 		echo '<tr>';

		 		for($i=1;$i<=$f;$i++){
		 			echo '<td nowrap class="'.odbc_field_name($r,$i).'">'.odbc_result($r,$i).'</td>';
		 		}
		 		echo '<td nowrap class="CURRENCY_RATE">'.$rate.'</td>';

				

		 		$min_margin=0;
		 		$min_margin_p=0;
		 		if($minimum_price>0){
		 			$min_margin=$Adjusted_Price-$minimum_price;
		 			$min_margin_p=round(($min_margin*100)/$Adjusted_Price,2);
		 		}

		 		$pre_margin=0;
		 		$pre_margin_p=0;
		 		if($pre_cost>0){
		 			$pre_margin=$Adjusted_Price-$pre_cost;
		 			$pre_margin_p=round(($pre_margin*100)/$Adjusted_Price,2);
		 		}


		 		echo '<td class="min_margin">'.$min_margin.'</td>
		 			  <td class="min_margin_p">'.$min_margin_p.'</td>

		 			  <td class="pre_margin">'.$pre_margin.'</td>
		 			  <td class="pre_margin_p">'.$pre_margin_p.'</td>

		 			  <td class="ESTIMATE_COST"></td>
		 			  <td class="std_margin"></td>
		 			  <td class="std_margin_p"></td>
		 			  <td class="material_cost"></td>
		 			  <td class="comm_cost"></td>
		 			  <td class="dev_cost"></td>
		 			  <td class="oh_cost"></td>
		 			  <td class="ACTUAL_COST"></td>
		 			  <td class="act_margin"></td>
		 			  <td class="act_margin_p"></td>
		 			  </tr>';


		 		
		 	}
		 	echo '</tbody></table>';


		 }else{
		 	ECHO '<a href="write_excel.php" id="excel" class="btn btn-mini btn-primary" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true">Excel</i></a>';

			$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'minimum_price_report';
		    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

		 	$style='class="table table-borderd table-condensed table-datatable" id="datatable-4"';
		 	odbc_result_all($r, $style);
		 }

			?>
		</div>
		<div id="total_row"><?php echo $abid;?></div>
		</div>
		</div>


<script >
	
	$("document").ready(function(){


		

		var es_row=0;
		var m_row=0;
		var total_row=parseInt($("#total_row").html());
		 var elem = document.getElementById("myBar"); 	
		var elemMaterial = document.getElementById("MaterialBar"); 	

		$(".shop_order_no").each(function(){

			var so=$(this);



			var shop_order_no=$(this).html();




			if(shop_order_no==""){
				
				es_row++;
				m_row++;

				var parcent=(es_row/total_row)*100;

				elem.style.width = parcent + '%'; 

				var mparcent=(m_row/total_row)*100;

				elemMaterial.style.width = mparcent + '%'; 



			}else{

				get_ESTIMATE_COST(so);
				get_MATERIAL_COST(so)
				
			}



		})


		function get_ESTIMATE_COST(so){

			var shop_order_no=so.html();

			$.ajax({
					url:"include/function_shop_order_price.php",
					data:{"token":"get_ESTIMATE_COST", shop_order_no:shop_order_no},
					success:function(data){

						var ESTIMATE_COST=parseFloat(data);

						var Adjusted_Price= parseFloat(so.closest("tr").find(".Adjusted_Price").html());
						var CURRENCY_RATE=parseFloat(so.closest("tr").find(".CURRENCY_RATE").html());


						ESTIMATE_COST= round(ESTIMATE_COST/CURRENCY_RATE,2);

					
					var std_margin=0;
					var std_margin_p=0;
			 		
			 		if(ESTIMATE_COST>0){
			 		std_margin=round(Adjusted_Price-ESTIMATE_COST,2);	
			 		std_margin_p= round((std_margin*100)/Adjusted_Price,2);
			 		}

			 		so.closest("tr").find(".ESTIMATE_COST").html(ESTIMATE_COST);
			 		so.closest("tr").find(".std_margin").html(std_margin);
			 		so.closest("tr").find(".std_margin_p").html(std_margin_p);


						es_row++;

						var parcent=(es_row/total_row)*100;

						elem.style.width = round(parcent,2) + '%'; 

						$("#myBar").html(""+ round(parcent,2) + '% COMPLETED');

					}
				})	
		}

	function get_MATERIAL_COST(s){

			var shop_order_no=s.html();

			$.ajax({
					url:"include/function_shop_order_price.php",
					data:{"token":"get_MATERIAL_COST", shop_order_no:shop_order_no},
					dataType:"JSON",
					success:function(result){

							data=result[0];

						console.log(data);	

						var comm_cost=data["comm_cost"];
						var dev_cost=data["dev_cost"];
						var oh_cost=data["oh_cost"];
						var material_cost=data["material_cost"];
						var ACTUAL_COST=data["ACTUAL_COST"];
						

						var Adjusted_Price= parseFloat(s.closest("tr").find(".Adjusted_Price").html());
						var CURRENCY_RATE=parseFloat(s.closest("tr").find(".CURRENCY_RATE").html());



						ACTUAL_COST= round(ACTUAL_COST/CURRENCY_RATE,2);

			 			comm_cost= round(comm_cost/CURRENCY_RATE,2);
			 			dev_cost= round(dev_cost/CURRENCY_RATE,2);
			 			oh_cost= round(oh_cost/CURRENCY_RATE,2);
			 			material_cost= round(material_cost/CURRENCY_RATE,2);

				 		var act_margin=0;
				 		var act_margin_p=0;
				 		if(ACTUAL_COST>0){
				 		act_margin=round(Adjusted_Price-ACTUAL_COST,2);
				 		act_margin_p=round((act_margin*100)/Adjusted_Price,2);
				 		}



						

					
				

			 		s.closest("tr").find(".comm_cost").html(comm_cost);
			 		s.closest("tr").find(".dev_cost").html(dev_cost);
			 		s.closest("tr").find(".oh_cost").html(oh_cost);
			 		s.closest("tr").find(".material_cost").html(material_cost);
			 		s.closest("tr").find(".ACTUAL_COST").html(ACTUAL_COST);
			 		s.closest("tr").find(".act_margin").html(act_margin);
			 		s.closest("tr").find(".act_margin_p").html(act_margin_p);


						m_row++;

						var parcent=(m_row/total_row)*100;

						elemMaterial.style.width = round(parcent,2) + '%'; 

						$("#MaterialBar").html(""+ round(parcent,2) + '% COMPLETED');

					}
				})	
		}






	})

	 function round(value, decimals) {
                    return Number(Math.round(value + 'e' + decimals) + 'e-' + decimals);
                }


</script>



	<?php
}



function minimum_price_report_submit_2(){

	$user_id=$_SESSION["SESS_MEMBER_ID"];

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>



	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>Price & Margin Summary</h4>
				</div>
			</div>
	<div class="row-fluid">
	<div class="panel panel-default">
		    <div class="panel-heading">
		    	<a href="reports.php?m=minimum_price_report" class="btn">Back to Search</a>
		    </div>
		    <div class="panel-body table-responsive" style="overflow-y: auto;">

		<style type="text/css">

			.myProgress {
			  width: 100%;
			  background-color: grey;
			  color:#FFFFFF;
			}

			#myBar {
			  width: 1%;
			  height: 20px;
			  background-color: green;
			  color:#FFFFFF;
			}

			#myProgressMaterial {
			  width: 100%;
			  background-color: grey;
			  color:#FFFFFF;
			}

			#MaterialBar {
			  width: 1%;
			  height: 20px;
			  background-color: green;
			  color:#FFFFFF;
			}
			
		</style>
			ESTIMATE COST
			<div  class="text-center myProgress">
			  <div id="myBar"  class="text-center"></div>
			</div>
			MATERIAL COST
			<div class="text-center myProgress">
			  <div id="MaterialBar"  class="text-center"></div>
			</div>

		<?php

		$user_id=$_SESSION["SESS_MEMBER_ID"];
		include('admin/connection.php');


		$season=$_POST["season"];
		$season_year=$_POST["season_year"];

		$cond="";

		$cust_code=$_POST["cust_code"];
		if($cust_code!="")
			$cond=" AND o.cust_code='$cust_code'";

		$based_on=$_POST["based_on"];


		$date_from=$_POST["date_from"];
		$date_to=$_POST["date_to"];
		if($date_from!="" && $date_to!=""){
			$cond="AND $based_on between '$date_from' AND '$date_to'";
		}
		$apex_sales_part=$_POST["apex_sales_part"];
		if($apex_sales_part!="")
			$cond=" AND apex_sales_part='$apex_sales_part'";
		$last=$_POST["last"];
		if($last!="")
			$cond=" AND last='$last'";
		$group_no=$_POST["group_no"];
		if($group_no!="")
			$cond=" AND group_no='$group_no'";



		 $sql="SELECT order_id,	o.cust_name, cd_date,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	totalqty,	price,	currency,	Minimum_Price,	 pre_cost
		,effective_percent
		, case when  ISNULL(c.effective_percent,0)=0 then price else price-(c.effective_percent/100)*price end Adjusted_Price
		 FROM view_im_order_with_sample o
		 left outer join tbl_customer_ncd_comm c on o.cust_code=c.cust_code and o.ord_season=c.season and o.ord_season_year=c.season_year
		 where ord_season='$season' and ord_season_year=$season_year $cond";

		    
		 $r=odbc_exec($conn_db, $sql);

		 $f=odbc_num_fields($r);


		 odbc_exec($conn_rpt_app, "DELETE FROM OMS_TMP_ORDER_FOR_SO_PRICE WHERE USER_ID='$user_id'");

		 echo '<script>document.title = "Season’s Minimum Price List";</script>'; 

		 $insert_value="";

		 if($_POST["report_Type"]=="summary"){

		 	while (odbc_fetch_row($r)) {

		 	$order_id=odbc_result($r,'order_id');
			$cust_name=odbc_result($r,'cust_name');
			$cd_date=odbc_result($r,'cd_date');
			$cust_po_no=odbc_result($r,'cust_po_no');
			$po_ref_no=odbc_result($r,'po_ref_no');
			$shop_order_no=odbc_result($r,'shop_order_no');
			$cust_item_no=odbc_result($r,'cust_item_no');
			$apex_sales_part=odbc_result($r,'apex_sales_part');
			$old_apex_aritcle=odbc_result($r,'old_apex_aritcle');
			$last=odbc_result($r,'last');
			$upper_leather_1=odbc_result($r,'upper_leather_1');
			$upper_leather_2=odbc_result($r,'upper_leather_2');
			$upper_leather_3=odbc_result($r,'upper_leather_3');
			$upper_leather_4=odbc_result($r,'upper_leather_4');
			$upper_leather_5=odbc_result($r,'upper_leather_5');
			$socks=odbc_result($r,'socks');
			$lining=odbc_result($r,'lining');
			$lining2=odbc_result($r,'lining2');
			$outsole_article=odbc_result($r,'outsole_article');
			$totalqty=odbc_result($r,'totalqty');
			$price=odbc_result($r,'price');
			$currency=odbc_result($r,'currency');
			$Minimum_Price=odbc_result($r,'Minimum_Price');
			$pre_cost=odbc_result($r,'pre_cost');

			$insert_value.=" SELECT $order_id,
									'$cust_name',
									'$cd_date',
									'$cust_po_no',
									'$po_ref_no',
									'$shop_order_no',
									'$cust_item_no',
									'$apex_sales_part',
									'$old_apex_aritcle',
									'$last',
									'$upper_leather_1',
									'$upper_leather_2',
									'$upper_leather_3',
									'$upper_leather_4',
									'$upper_leather_5',
									'$socks',
									'$lining',
									'$lining2',
									'$outsole_article',
									$totalqty,
									$price,
									'$currency',
									$Minimum_Price,
									$pre_cost,
									'$user_id'
							FROM DUAL UNION ALL ";

		 		
		 	}
		 	
		 	 $insert_value=rtrim($insert_value," UNION ALL ")."UAL";


		 	$q=" INSERT INTO OMS_TMP_ORDER_FOR_SO_PRICE(order_id,
							cust_name,
							cd_date,
							cust_po_no,
							po_ref_no,
							shop_order_no,
							cust_item_no,
							apex_sales_part,
							old_apex_aritcle,
							last,
							upper_leather_1,
							upper_leather_2,
							upper_leather_3,
							upper_leather_4,
							upper_leather_5,
							socks,
							lining,
							lining2,
							outsole_article,
							totalqty,
							price,
							currency,
							Minimum_Price,
							pre_cost,
							user_id) 
							". 
							$insert_value ;

odbc_exec($conn_rpt_app, $q);

echo "Data Inserted";

		 

		 }else{
		 	ECHO '<a href="write_excel.php" id="excel" class="btn btn-mini btn-primary" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true">Excel</i></a>';

			$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'minimum_price_report';
		    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

		 	$style='class="table table-borderd table-condensed table-datatable" id="datatable-4"';
		 	odbc_result_all($r, $style);
		 }

			?>
		</div>
		<div id="total_row"></div>
		</div>
		</div>


	<?php
}