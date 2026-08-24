<?php

function minimum_price_report_before_05082019(){

$user_id=$_SESSION["SESS_MEMBER_ID"];

include('admin/connection.php');

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<!-- <li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li> -->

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
		    	<!-- <input type="radio" name="report_Type" value="report">Report
		    	<input type="radio" name="report_Type" value="summary" checked="checked">Summary
 -->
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

function minimum_price_report_submit_root(){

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


 $sql="SELECT order_id,	o.cust_name, cd_date,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article, group_no,	totalqty,	price,	currency,	Minimum_Price,	 pre_cost
,effective_percent
, case when  ISNULL(c.effective_percent,0)=0 then price else price-(c.effective_percent/100)*price end Adjusted_Price
, min_price_remarks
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
 		
 		echo '<th>ESTIMATE MATERIAL COST</th><th>ESTIMATE COMM MATERIAL COST</th><th>ESTIMATE OVERHEAD COST</th>';
 		echo '<th>ESTIMATE DEV COST</th><th>FORWARDING COST</th>';

 		echo '<th>ESTIMATE COST</th><th>ESTIMATE MARGIN</th><th>ESTIMATE MARGIN(%)</th>';
 		echo '<th>MATERIAL COST</th><th>COMMON MATERIAL COST</th><th>DEV. COST</th><th>OVERHEAD COST</th>';
 		echo '<th>ACTUAL COST</th><th>ACTUAL MARGIN</th><th>ACTUAL MARGIN(%)</th>';
 		echo '<th>RATE</th>
 		<th>RM STATUS</th>
 		</thead>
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

 		 $rate=0;

 	while (odbc_fetch_row($r)) {
 		$shop_order_no=odbc_result($r, "shop_order_no");
 		$currency=odbc_result($r, "currency");
 		$cd_date=odbc_result($r, "cd_date");
 		$price=odbc_result($r,"price");
 		$Adjusted_Price=odbc_result($r, "Adjusted_Price");

 		$minimum_price=odbc_result($r, "Minimum_Price");
 		$pre_cost=odbc_result($r, "pre_cost");

 		if($currency=="EURO"){
 			$rate=$rate_eur;

 			$c_price= round($price*$rate_eur,2);
 			$c_pre_cost= round($pre_cost*$rate_eur,2);
 			$c_minimum_price= round($minimum_price*$rate_eur,2);
 			$c_Adjusted_Price= round($Adjusted_Price*$rate_eur,2);
 			
 		}else{
 			$rate=$rate_usd;

 			$c_price= round($price*$rate_usd,2);
 			$c_pre_cost= round($pre_cost*$rate_usd,2);
 			$c_minimum_price= round($minimum_price*$rate_usd,2);
 			$c_Adjusted_Price= round($Adjusted_Price*$rate_usd,2);
 		}

 		//$rate=ReturnFieldValueIFS("ifsapp.CURRENCY_RATE","TO_NUMBER(to_char(VALID_FROM,'MM'))=$cd_m AND TO_NUMBER(to_char(VALID_FROM,'YYYY'))=$cd_y AND CURRENCY_CODE='$currency' AND CURRENCY_TYPE='1'","CURRENCY_RATE");

 		
 		$ESTIMATE_COST=0;
 		$ACTUAL_COST=0;

 		$comm_cost=0;
 		$dev_cost=0;
 		$oh_cost=0;
 		$other_cost=0;
 		$material_cost=0;
 		$ESTIMATE_COST=0;
 		$est_Material_cost=0;
 		$est_comm_Material_cost=0;
 		$est_OH_cost=0;
 		$est_dev_cost=0;
 		$forwarding_cost=0;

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



				 $q="SELECT est_Material_cost, est_comm_Material_cost, est_OH_cost,  est_dev_cost, 12.3 forwarding_cost,  sum(Comm_COST) comm_cost,sum(dev_COST) dev_cost, sum(oh_cost) oh_cost,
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
                ,(
                  SELECT  sum(est_Material_cost) est_Material_cost, sum(est_comm_Material_cost) est_comm_Material_cost, sum(est_OH_cost) est_OH_cost, sum(est_dev_cost) est_dev_cost
                   from ( SELECT
                  CASE WHEN  COST_BUCKET_ID IN ('110', '3001', '3004') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_Material_cost,
                  CASE WHEN  COST_BUCKET_ID IN ('1006','1007','1008','1009','1011','1014') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_comm_Material_cost,
                  CASE WHEN  COST_BUCKET_ID IN ('1002','1003','1012','1015','1016','1017','1018','1019') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_OH_cost,
                  CASE WHEN COST_BUCKET_ID IN ('1004','1010','1013') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_dev_cost
                  
                             FROM ifsapp.SHOP_ORDER_COST_BUCKET3 sob
                            WHERE     sob.order_no = '$shop_order_no'
                             group by COST_BUCKET_ID
                             )
                )
                group by Material_Cost,est_Material_cost, est_comm_Material_cost, est_OH_cost,  est_dev_cost";


                $q="SELECT est_Material_cost, est_comm_Material_cost, est_OH_cost,  est_dev_cost, 12.3 forwarding_cost,  sum(Comm_COST) comm_cost,sum(dev_COST) dev_cost, sum(oh_cost) oh_cost,
                sum(Comm_COST+dev_COST+oh_cost ) other_cost, material_cost
                 from
                 (
                  SELECT SHOP_ORDER,  sum(est_Material_cost) est_Material_cost, sum(est_comm_Material_cost) est_comm_Material_cost, sum(est_OH_cost) est_OH_cost, sum(est_dev_cost) est_dev_cost
                   from ( SELECT  sob.order_no SHOP_ORDER,
                  CASE WHEN  COST_BUCKET_ID IN ('110', '3001', '3004') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_Material_cost,
                  CASE WHEN  COST_BUCKET_ID IN ('1006','1007','1008','1009','1011','1014') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_comm_Material_cost,
                  CASE WHEN  COST_BUCKET_ID IN ('1002','1003','1012','1015','1016','1017','1018','1019') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_OH_cost,
                  CASE WHEN COST_BUCKET_ID IN ('1004','1010','1013') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_dev_cost
                  
                             FROM ifsapp.SHOP_ORDER_COST_BUCKET3 sob
                            WHERE     sob.order_no = '$shop_order_no'
                             group by COST_BUCKET_ID,sob.order_no
                             ) est GROUP BY SHOP_ORDER
                ) est_cost
                LEFT OUTER JOIN
                 
                 (
                 
                 
                   SELECT    socb.order_no,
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
                            group by COST_BUCKET_ID,socb.order_no
                    
                ) oc ON est_cost.SHOP_ORDER=oc.order_no  
                LEFT OUTER JOIN
                          
                (SELECT socost.order_no, round(SUM(ACCUM_COST)/QTY_COMPLETE,2)Material_Cost   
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
                ) cm                ON est_cost.SHOP_ORDER=cm.order_no 
                group by Material_Cost,est_Material_cost, est_comm_Material_cost, est_OH_cost,  est_dev_cost";

				$c=odbc_exec($conn_ifs, $q);

				$comm_cost=odbc_result($c, "comm_cost");
				$dev_cost=odbc_result($c, "dev_cost");
				$oh_cost=odbc_result($c, "oh_cost");
				$other_cost=odbc_result($c, "other_cost");
				$material_cost=odbc_result($c, "material_cost");

				$ACTUAL_COST=$other_cost+$material_cost;

				$est_Material_cost=odbc_result($c, "est_Material_cost");
				$est_comm_Material_cost=odbc_result($c, "est_comm_Material_cost");
				$est_OH_cost=odbc_result($c, "est_OH_cost");
				$est_dev_cost=odbc_result($c, "est_dev_cost");
				$forwarding_cost=odbc_result($c, "forwarding_cost");

				$ESTIMATE_COST=$est_Material_cost+$est_comm_Material_cost+$est_OH_cost+$est_dev_cost+$forwarding_cost;

				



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
 		
 		/*if($currency=="EURO"){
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
 		}*/
 		
 		}// end if

 		echo '<tr>';

 		for($i=1;$i<=$f;$i++){
 			echo '<td nowrap>'.odbc_result($r,$i).'</td>';
 		}

		$std_margin=0;
		$std_margin_p=0;
 		if($ESTIMATE_COST>0){
 		$std_margin=$c_Adjusted_Price-$ESTIMATE_COST;	
 		$std_margin_p=round(($std_margin*100)/$c_Adjusted_Price,2);
 		}
 		
 		
 		$act_margin=0;
 		$act_margin_p=0;
 		if($ACTUAL_COST>0){
 		$act_margin=$c_Adjusted_Price-$ACTUAL_COST;
 		$act_margin_p=round(($act_margin*100)/$c_Adjusted_Price,2);
 		}

 		$min_margin=0;
 		$min_margin_p=0;
 		if($minimum_price>0){
 			$min_margin=$c_Adjusted_Price-$c_minimum_price;
 			$min_margin_p=round(($min_margin*100)/$c_Adjusted_Price,2);
 		}

 		$pre_margin=0;
 		$pre_margin_p=0;
 		if($pre_cost>0){
 			$pre_margin=$c_Adjusted_Price-$c_pre_cost;
 			$pre_margin_p=round(($pre_margin*100)/$c_Adjusted_Price,2);
 		}

//$ESTIMATE_COST=$est_Material_cost+$est_comm_Material_cost+$est_OH_cost+$est_dev_cost+$forwarding_cost;
//select STATE RM_STATUS from ifsapp.SHOP_MATERIAL_ALLOC where order_no='1263-6-AW19' AND ROWNUM = 
 	$RM_STATUS=ReturnFieldValueIFS("ifsapp.SHOP_MATERIAL_ALLOC","order_no='$shop_order_no' AND ROWNUM = 1",  "STATE RM_STATUS");



 		echo '<td>'.$min_margin.'</td>
 			  <td>'.$min_margin_p.'</td>

 			  <td>'.$pre_margin.'</td>
 			  <td>'.$pre_margin_p.'</td>

 			  
 			  <td>'.$est_Material_cost.'</td>
 			  <td>'.$est_comm_Material_cost.'</td>
 			  <td>'.$est_OH_cost.'</td>
 			  <td>'.$est_dev_cost.'</td>
 			  <td>'.$forwarding_cost.'</td>
 			  <td>'.$ESTIMATE_COST.'</td>

 			  <td>'.$std_margin.'</td>
 			  <td>'.$std_margin_p.'</td>
 			  <td>'.$material_cost.'</td>
 			  <td>'.round($comm_cost,2).'</td>
 			  <td>'.round($dev_cost,2).'</td>
 			  <td>'.round($oh_cost,2).'</td>
 			  <td>'.round($ACTUAL_COST,2).'</td>
 			  <td>'.round($act_margin,2).'</td>
 			  <td>'.round($act_margin_p,2).'</td>
 			  <td>'.$rate.'</td>
 			  <td>'.$RM_STATUS.'</td>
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

/***********************************************************************************************
* Shop Order Price Report
* Modification Desc: Data source has been changed. New report data will pull from report app.
* 				   Order information daily pushed in REPORTAPP from OMS.
* 				   After push order cast information will pull from IFS using order info in a schedule.
* 				   Only Report will show from the processed data.
* Modification DAte: August 5, 2019
* Modification by  : Abid
* Query: Habib, Abid, Girish
***************************************************************************************************/


function minimum_price_report(){

$user_id=$_SESSION["SESS_MEMBER_ID"];

include('admin/connection.php');

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<!-- <li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li> -->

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
	<div class="col-md-offset-4 col-md-4">
		<form action="reports.php" method="POST">
			<input type="hidden" name="sql" value="minimum_price_report_submit">
		
		<div class="panel panel-default">
		    <div class="panel-heading">
		    	<!-- <input type="radio" name="report_Type" value="report">Report
		    	<input type="radio" name="report_Type" value="summary" checked="checked">Summary
 -->
		    <i>Report will be downloaded into excel</i>

		    </div>
		    <div class="panel-body">
		        <table width="100%">
		            <tr>
		                <th>SEASON</th>
		                <td>
		                    <select name="season" class="input-mini">
		                        <option value=""></option>
		                        <option value="SS">SS</option>
		                        <option value="AW">AW</option>
		                        
		                    </select>
		                    <select name="season_year"  class="input-mini">
		                        <?php 
		                        echo '<option value=""></option>';
		                        for($i=date("y")+1;$i>14;$i--){
		                            echo '<option value="'.$i.'">'.$i.'</option>';
		                        }
		                        
		                        ?>
		                    </select>
		                </td>
		            </tr>

		            <tr>
		                <th>CUSTOMER</th>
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
		                <th>DATE 
		                	

		                </th>
		                <td>
		                	<select name="based_on" class="input-small">
		                		<option value="cd_date">CD</option>
		                		<option value="ex_factory">Ex Factory</option>
		                	</select>
		                	<input type="text" name="date_from" class="input-small datepicker">
		                	<input type="text" name="date_to" class="input-small datepicker">
		                </td>
		            </tr>
		            <tr>
		                <th>ARTICLE</th>
		                <td>
		                	<input type="text" name="apex_sales_part" class="form-control">
		                </td>
		            </tr>
		            <tr>
		                <th>LAST</th>
		                <td>
		                	<input type="text" name="last" class="form-control">
		                </td>
		            </tr>
		            <!-- <tr>
		                <th>Group</th>
		                <td>
		                	<select name="group_no" class="form-control">
		                		<option value=""></option>
		                		<option value="Group 1">Group 1</option>
		                		<option value="Group 2">Group 2</option>
		                		<option value="Group 3">Group 3</option>
		                	</select>
		                </td>
		            </tr> -->
		        </table>
		    </div>
		    <div class="panel-footer">
		    		<button type="submit" class="btn">Submit</button>
		    </div>

		</div>
	</form>
	</div>
</div>

<?php

}

function minimum_price_report_submit(){

$user_id=$_SESSION["SESS_MEMBER_ID"];
include('admin/connection.php');


$param="";

$cond="";
$season=$_POST["season"];
$season_year=$_POST["season_year"];

$order_season=$season.$season_year;

if($order_season!=""){
			$cond=" AND   B.ord_season='$season' AND B.ord_season_year=$season_year";
			$param.= " [SEASON :".$order_season."] ";
		}



$cust_code=$_POST["cust_code"];
if($cust_code!=""){
	$cust_name=ReturnFieldValue("tbl_customer","cust_code='$cust_code'","cust_name");
	//$cond=" AND cust_code='$cust_code'";
	$cond.=" AND B.cust_name='$cust_name'";
	$param.= " [Customer:".$cust_name."] ";
}

$based_on=$_POST["based_on"];


$date_from=$_POST["date_from"];
$date_to=$_POST["date_to"];

if($based_on=="cd_date" && $date_from!="" && $date_to!=""){
	$cond.="AND B.$based_on between to_date('$date_from','yyyy-mm-dd') and to_date('$date_to','yyyy-mm-dd')";

	$param.= " [CD DATE Betweeon ".$date_from.' AND '.$date_to.'] ';

}

/*if($based_on=="cd_date"){

		
}*/



$apex_sales_part=$_POST["apex_sales_part"];
if($apex_sales_part!=""){
	$cond.=" AND B.apex_sales_part='$apex_sales_part'";
	$param.= " [APEX SALES PART:".$apex_sales_part.'] ';
}
$last=$_POST["last"];
if($last!=""){
	$cond.=" AND B.last='$last'";
	$param.= " [LAST:".$last.'] ';
}


/*
$group_no=$_POST["group_no"];
if($group_no!="")
	$cond=" AND group_no='$group_no'";
*/


$query="SELECT 
B.ORDER_ID,	B.CUST_NAME,	B.CD_DATE,	B.CUST_PO_NO,	B.PO_REF_NO,	B.SHOP_ORDER_NO,	B.CUST_ITEM_NO,	B.APEX_SALES_PART,	B.OLD_APEX_ARITCLE,	B.LAST,	B.UPPER_LEATHER_1,	B.UPPER_LEATHER_2,	B.UPPER_LEATHER_3,	B.UPPER_LEATHER_4,	B.UPPER_LEATHER_5,	B.SOCKS,	B.LINING,	B.LINING2,	B.OUTSOLE_ARTICLE,	O.GROUP_NO,	B.TOTALQTY,	B.PRICE,	B.CURRENCY,	B.MINIMUM_PRICE,	B.PRE_COST,	B.EFFECTIVE_PERCENT,	B.ADJUSTED_PRICE,	B.MIN_PRICE_REMARKS,O.MIN_PRICE_SEASON, O.MIN_PRICE_COMBINATION, O.PRE_COST_REMARKS,	B.MARGIN_ON_MINIMUM_PRICE,	B.MARGIN_ON_MINIMUM_PRICE_PER,	B.MARGIN_ON_PRECOST,	B.MARGIN_ON_PRECOST_PER ,	B.ADJUSTED_BDT_PRICE, 	B.ESTIMATE_MATERIAL_COST,	B.ESTIMATE_COMM_MATERIAL_COST,	B.ESTIMATE_OVERHEAD_COST,	B.ESTIMATE_DEV_COST,	B.FORWARDING_COST,	B.ESTIMATE_COST,	B.ESTIMATE_MARGIN,	B.ESTIMATE_MARGIN_PER,	B.MATERIAL_COST,	B.COMMON_MATERIAL_COST,	B.DEV_COST,	B.OVERHEAD_COST,	B.ACTUAL_FORWARDING_COST,	B.ACTUAL_COST,	B.ACTUAL_MARGIN,	B.ACTUAL_MARGIN_PER,	B.RATE,	B.RM_STATUS,	B.STATUS
 FROM SCH_OMS_COST_MARGIN B
 LEFT OUTER JOIN TBL_ORDER_OMS O ON B.ORDER_ID=O.ORDER_ID
  WHERE B.order_id is not null ".$cond;

if($based_on=="ex_factory"){
	$param.= " [EX FACTORY DATE Between ".$date_from.' AND '.$date_to.'] ';

 $query="SELECT B.ORDER_ID,	B.CUST_NAME,	B.CD_DATE,	B.CUST_PO_NO,	B.PO_REF_NO,	B.SHOP_ORDER_NO,	B.CUST_ITEM_NO,	B.APEX_SALES_PART,	B.OLD_APEX_ARITCLE,	B.LAST,	B.UPPER_LEATHER_1,	B.UPPER_LEATHER_2,	B.UPPER_LEATHER_3,	B.UPPER_LEATHER_4,	B.UPPER_LEATHER_5,	B.SOCKS,	B.LINING,	B.LINING2,	B.OUTSOLE_ARTICLE,	O.GROUP_NO,	B.TOTALQTY,	B.PRICE,	B.CURRENCY,	B.MINIMUM_PRICE,	B.PRE_COST,	B.EFFECTIVE_PERCENT,	B.ADJUSTED_PRICE,	B.MIN_PRICE_REMARKS,O.MIN_PRICE_SEASON, O.MIN_PRICE_COMBINATION, O.PRE_COST_REMARKS,	B.MARGIN_ON_MINIMUM_PRICE,	B.MARGIN_ON_MINIMUM_PRICE_PER,	B.MARGIN_ON_PRECOST,	B.MARGIN_ON_PRECOST_PER,	B.ESTIMATE_MATERIAL_COST,	B.ESTIMATE_COMM_MATERIAL_COST,	B.ESTIMATE_OVERHEAD_COST,	B.ESTIMATE_DEV_COST,	B.FORWARDING_COST,	B.ESTIMATE_COST,	B.ESTIMATE_MARGIN,	B.ESTIMATE_MARGIN_PER,	B.MATERIAL_COST,	B.COMMON_MATERIAL_COST,	B.DEV_COST,	B.OVERHEAD_COST,	B.ACTUAL_FORWARDING_COST,	B.ACTUAL_COST,	B.ACTUAL_MARGIN,	B.ACTUAL_MARGIN_PER,	B.RATE,	B.RM_STATUS,	B.STATUS,	B.ADJUSTED_BDT_PRICE,A.INVOICED_QTY from	(
select  coi.IDENTITY Customer_ID,coi.ORDER_NO, coi.CATALOG_NO,  sum(coi.INVOICED_QTY)  INVOICED_QTY
from CUSTOMER_ORDER_INV_JOIN@PROD coi where
coi.CHARGE_GROUP is null and coi.SERIES_ID='CD' and coi.INVOICE_DATE between to_date('$date_from','yyyy-mm-dd') and to_date('$date_to','yyyy-mm-dd')
and coi.IDENTITY like 'U1CEX%' and coi.CONTRACT='UNIT1'
group by coi.IDENTITY  ,coi.ORDER_NO, coi.CATALOG_NO

) A left outer join 
	SCH_OMS_COST_MARGIN
	B on A.ORDER_NO=B.SHOP_ORDER_NO and A.CATALOG_NO=B.APEX_SALES_PART
	LEFT OUTER JOIN TBL_ORDER_OMS O ON B.ORDER_ID=O.ORDER_ID
 WHERE b.order_id is not null ".$cond;

}

 

	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'minimum_price_report';
	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";

?>

<script>
	window.open("write_excel_conn.php");

	$("document").ready(function(){
		//$('<a herf="write_excel_conn.php" target="_blank">Download</a>')[0].click();	
	})
	
</script>
<?php



minimum_price_report();


}

function minimum_price_report_submit_before_05082019(){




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

$order_season=$season.$season_year;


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





odbc_exec($conn_db, "DELETE FROM tmp_shop_order_cost WHERE USER_ID='$user_id'");

// Insert shop order material cost and status into temporary table from IFS



$sql="SELECT est_cost.SHOP_ORDER, nvl(est_Material_cost,0)est_Material_cost, nvl(est_comm_Material_cost,0)est_comm_Material_cost, nvl(est_OH_cost,0)est_OH_cost,  nvl(est_dev_cost,0)est_dev_cost, 12.3 forwarding_cost,  nvl(sum(Comm_COST),0) comm_cost,nvl(sum(dev_COST),0) dev_cost, nvl(sum(oh_cost),0) oh_cost,
                nvl(sum(Comm_COST+dev_COST+oh_cost ),0) other_cost, nvl(material_cost,0) material_cost, STATE s_status, so_stat.SO_STATUS
                 from
                 (
                  SELECT SHOP_ORDER,  sum(est_Material_cost) est_Material_cost, sum(est_comm_Material_cost) est_comm_Material_cost, sum(est_OH_cost) est_OH_cost, sum(est_dev_cost) est_dev_cost
                   from ( SELECT  sob.order_no SHOP_ORDER,
                  CASE WHEN  COST_BUCKET_ID IN ('110', '3001', '3004') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_Material_cost,
                  CASE WHEN  COST_BUCKET_ID IN ('1006','1007','1008','1009','1011','1014') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_comm_Material_cost,
                  CASE WHEN  COST_BUCKET_ID IN ('1002','1003','1012','1015','1016','1017','1018','1019') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_OH_cost,
                  CASE WHEN COST_BUCKET_ID IN ('1004','1010','1013') then  nvl(round( SUM (TOTAL_UNIT_COST),2),0) else 0 end est_dev_cost
                  
                             FROM ifsapp.SHOP_ORDER_COST_BUCKET3 sob
                            WHERE     sob.order_no like  '%$order_season'
                             group by COST_BUCKET_ID,sob.order_no
                             ) est GROUP BY SHOP_ORDER
                ) est_cost
                LEFT OUTER JOIN
                 
                 (
                 
                   SELECT    socb.order_no,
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
                            AND  so.ORDER_NO like  '%$order_season'
                            AND socb.contract = 'UNIT1'
                            AND so.STATE = 'Closed'
                           AND so.QTY_COMPLETE > 0
                            group by COST_BUCKET_ID,socb.order_no
                    
                ) oc ON est_cost.SHOP_ORDER=oc.order_no  
                LEFT OUTER JOIN
                          
                (SELECT socost.order_no, round(SUM(ACCUM_COST)/QTY_COMPLETE,2)Material_Cost   
                FROM     ifsapp.SO_ACTUAL_COST_DETAILS_UIV SOCOST, ifsapp.SHOP_ORD so
                WHERE
                     so.order_no = socost.order_no
                         AND so.sequence_no = socost.sequence_no
                         AND so.release_no = socost.release_no
                         AND SOCOST.contract = 'UNIT1'
                         AND SO.STATE = 'Closed'
                        AND so.QTY_COMPLETE > 0
                         AND socost.order_no like  '%$order_season'
                         AND COST_BUCKET_ID  IN ('110','3001','3004')
                GROUP BY 
                    socost.ORDER_NO, so.QTY_COMPLETE,socost.sequence_no, socost.release_no
                ) cm                ON est_cost.SHOP_ORDER=cm.order_no 
                LEFT OUTER JOIN
                (SELECT  order_no,'RELEASED' state FROM ifsapp.SHOP_MATERIAL_ALLOC WHERE order_no like  '%$order_season' GROUP BY order_no)  s
                ON s.order_no=est_cost.SHOP_ORDER

                LEFT OUTER JOIN (select so.ORDER_NO, so.STATE SO_STATUS from shop_ord_cfv@prod so,
							(select count(order_no) Count_no ,ORDER_NO,release_no, sequence_no from SHOP_MATERIAL_ALLOC@prod  group by order_no,release_no, sequence_no) SO_C
 								where so.order_no =SO_C.ORDER_NO and so.release_no=SO_C.release_no and  so.sequence_no=SO_C.sequence_no and so_C.Count_no>0
 							and so.order_no like '%$order_season' ) so_stat 
 							  ON est_cost.SHOP_ORDER=so_stat.ORDER_NO 

                group by Material_Cost,est_Material_cost, est_comm_Material_cost, est_OH_cost,  est_dev_cost, est_cost.SHOP_ORDER, s.STATE, so_stat.SO_STATUS";


                $sc=odbc_exec($conn_ifs, $sql);

                while (odbc_fetch_row($sc)) {

                	$SHOP_ORDER=odbc_result($sc,'SHOP_ORDER');
					$EST_MATERIAL_COST=odbc_result($sc,'EST_MATERIAL_COST');
					$EST_COMM_MATERIAL_COST=odbc_result($sc,'EST_COMM_MATERIAL_COST');
					$EST_OH_COST=odbc_result($sc,'EST_OH_COST');
					$EST_DEV_COST=odbc_result($sc,'EST_DEV_COST');
					$FORWARDING_COST=odbc_result($sc,'FORWARDING_COST');
					$COMM_COST=odbc_result($sc,'COMM_COST');
					$DEV_COST=odbc_result($sc,'DEV_COST');
					$OH_COST=odbc_result($sc,'OH_COST');
					$OTHER_COST=odbc_result($sc,'OTHER_COST');
					$MATERIAL_COST=odbc_result($sc,'MATERIAL_COST');
					$S_STATUS=odbc_result($sc,'S_STATUS');
					$SO_STATUS=odbc_result($sc,'SO_STATUS');

					$q="INSERT INTO tmp_shop_order_cost (SHOP_ORDER,EST_MATERIAL_COST,EST_COMM_MATERIAL_COST,EST_OH_COST,EST_DEV_COST,FORWARDING_COST,COMM_COST,DEV_COST,OH_COST,OTHER_COST,MATERIAL_COST,S_STATUS,SO_STATUS,USER_ID)
					VALUES
					('$SHOP_ORDER',$EST_MATERIAL_COST,$EST_COMM_MATERIAL_COST,$EST_OH_COST,$EST_DEV_COST,$FORWARDING_COST,$COMM_COST,$DEV_COST,$OH_COST,$OTHER_COST,$MATERIAL_COST,'$S_STATUS','$SO_STATUS','$user_id')";

					odbc_exec($conn_db, $q);

                	
                }



 $sql="SELECT order_id,	upper(o.cust_name) cust_name, cd_date,	cust_po_no,	po_ref_no,	shop_order_no,	cust_item_no,	apex_sales_part,	old_apex_aritcle,	last,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article, group_no,	totalqty,	price,	currency,	Minimum_Price,	 pre_cost
,effective_percent
, case when  ISNULL(c.effective_percent,0)=0 then price else price-(c.effective_percent/100)*price end Adjusted_Price
, min_price_remarks
,EST_MATERIAL_COST,EST_COMM_MATERIAL_COST,EST_OH_COST,EST_DEV_COST,FORWARDING_COST,COMM_COST,DEV_COST,OH_COST,OTHER_COST,MATERIAL_COST,S_STATUS, SO_STATUS
 FROM view_im_order_with_sample o
 left outer join tbl_customer_ncd_comm c on o.cust_code=c.cust_code and o.ord_season=c.season and o.ord_season_year=c.season_year
 left outer join tmp_shop_order_cost sc on o.shop_order_no=sc.shop_order and sc.user_id='$user_id'

 where ord_season='$season' and ord_season_year=$season_year $cond";

    
 $r=odbc_exec($conn_db, $sql);

 $f=odbc_num_fields($r);

 echo '<script>document.title = "Season’s Minimum Price List";</script>'; 

 if($_POST["report_Type"]=="summary"){


	echo '<script>document.title = "Season’s Margin Summary";</script>'; 

 	echo '<table class="table table-borderd table-condensed table-datatable" id="datatable-3">
 		<thead>';

 		echo '<tr><th>ORDER ID</th>
				<th>CUST NAME</th>
				<th>CD DATE</th>
				<th>CUST PO NO</th>
				<th>PO REF NO</th>
				<th>SHOP ORDER NO</th>
				<th>CUST ITEM NO</th>
				<th>APEX SALES PART</th>
				<th>OLD APEX ARITCLE</th>
				<th>LAST</th>
				<th>UPPER LEATHER 1</th>
				<th>UPPER LEATHER 2</th>
				<th>UPPER LEATHER 3</th>
				<th>UPPER LEATHER 4</th>
				<th>UPPER LEATHER 5</th>
				<th>SOCKS</th>
				<th>LINING</th>
				<th>LINING2</th>
				<th>OUTSOLE ARTICLE</th>
				<th>GROUP NO</th>
				<th>TOTALQTY</th>
				<th>PRICE</th>
				<th>CURRENCY</th>
				<th>MINIMUM PRICE</th>
				<th> PRE COST</th>
				<th>EFFECTIVE PERCENT</th>
				<th>ADJUSTED PRICE</th>
				<th> MIN PRICE REMARKS</th>

				';

 		echo '<th>MARGIN ON MINIMUM PRICE</th><th>MARGIN ON MINIMUM PRICE(%)</th>';
 		echo '<th>MARGIN ON PRECOST</th><th>MARGIN ON PRECOST(%)</th>';
 		
 		echo '<th>ESTIMATE MATERIAL COST</th><th>ESTIMATE COMM MATERIAL COST</th><th>ESTIMATE OVERHEAD COST</th>';
 		echo '<th>ESTIMATE DEV COST</th><th>FORWARDING COST</th>';

 		echo '<th>ESTIMATE COST</th><th>ESTIMATE MARGIN</th><th>ESTIMATE MARGIN(%)</th>';
 		echo '<th>MATERIAL COST</th><th>COMMON MATERIAL COST</th><th>DEV. COST</th><th>OVERHEAD COST</th><th>ACTUAL FORWARDING COST</th>';
 		echo '<th>ACTUAL COST</th><th>ACTUAL MARGIN</th><th>ACTUAL MARGIN(%)</th>';
 		echo '<th>RATE</th>
 		<th>RM STATUS</th>
 		<th>SO STATUS</th>
 		</tr>
 		</thead>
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

 		 $rate=0;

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
		$group_no=odbc_result($r,'group_no');
		$totalqty=odbc_result($r,'totalqty');
		$price=odbc_result($r,'price');
		$currency=odbc_result($r,'currency');
		$Minimum_Price=odbc_result($r,'Minimum_Price');
		$pre_cost=odbc_result($r,'pre_cost');
		$effective_percent=odbc_result($r,'effective_percent');
		$Adjusted_Price=odbc_result($r,'Adjusted_Price');
		$min_price_remarks=odbc_result($r,'min_price_remarks');


 		$shop_order_no=odbc_result($r, "shop_order_no");
 		$currency=odbc_result($r, "currency");
 		$cd_date=odbc_result($r, "cd_date");
 		$price=odbc_result($r,"price");
 		$Adjusted_Price=odbc_result($r, "Adjusted_Price");

 		$minimum_price=odbc_result($r, "Minimum_Price");
 		$pre_cost=odbc_result($r, "pre_cost");

 		if($currency=="EURO"){
 			$rate=$rate_eur;

 			$c_price= round($price*$rate_eur,2);
 			$c_pre_cost= round($pre_cost*$rate_eur,2);
 			$c_minimum_price= round($minimum_price*$rate_eur,2);
 			$c_Adjusted_Price= round($Adjusted_Price*$rate_eur,2);
 			
 		}else{
 			$rate=$rate_usd;

 			$c_price= round($price*$rate_usd,2);
 			$c_pre_cost= round($pre_cost*$rate_usd,2);
 			$c_minimum_price= round($minimum_price*$rate_usd,2);
 			$c_Adjusted_Price= round($Adjusted_Price*$rate_usd,2);
 		}

 		


					$est_Material_cost=odbc_result($r,'EST_MATERIAL_COST');
					$est_comm_Material_cost=odbc_result($r,'EST_COMM_MATERIAL_COST');
					$est_OH_cost=odbc_result($r,'EST_OH_COST');
					$est_dev_cost=odbc_result($r,'EST_DEV_COST');
					$forwarding_cost=odbc_result($r,'FORWARDING_COST');
					$comm_cost=odbc_result($r,'COMM_COST');
					$dev_cost=odbc_result($r,'DEV_COST');
					$oh_cost=odbc_result($r,'OH_COST');
					$other_cost=odbc_result($r,'OTHER_COST');
					$material_cost=odbc_result($r,'MATERIAL_COST');
					$S_STATUS=odbc_result($r,'S_STATUS');
					$SO_STATUS=odbc_result($r,'SO_STATUS');

 		
 		$ESTIMATE_COST=0;
 		$ACTUAL_COST=0;

 		$ACTUAL_COST=$other_cost+$material_cost+$forwarding_cost;
 		
 		$ESTIMATE_COST=$est_Material_cost+$est_comm_Material_cost+$est_OH_cost+$est_dev_cost+$forwarding_cost;





 		

 		echo '<tr>
				<td nowrap>'.$order_id.'</td>
				<td nowrap>'.$cust_name.'</td>
				<td nowrap>'.$cd_date.'</td>
				<td nowrap>'.$cust_po_no.'</td>
				<td nowrap>'.$po_ref_no.'</td>
				<td  nowrap>'.$shop_order_no.'</td>
				<td  nowrap>'.$cust_item_no.'</td>
				<td  nowrap>'.$apex_sales_part.'</td>
				<td  nowrap>'.$old_apex_aritcle.'</td>
				<td  nowrap>'.$last.'</td>
				<td  nowrap>'.$upper_leather_1.'</td>
				<td  nowrap>'.$upper_leather_2.'</td>
				<td  nowrap>'.$upper_leather_3.'</td>
				<td  nowrap>'.$upper_leather_4.'</td>
				<td  nowrap>'.$upper_leather_5.'</td>
				<td  nowrap>'.$socks.'</td>
				<td  nowrap>'.$lining.'</td>
				<td  nowrap>'.$lining2.'</td>
				<td  nowrap>'.$outsole_article.'</td>
				<td  nowrap>'.$group_no.'</td>
				<td  nowrap>'.$totalqty.'</td>
				<td  nowrap>'.$price.'</td>
				<td  nowrap>'.$currency.'</td>
				<td  nowrap>'.$Minimum_Price.'</td>
				<td  nowrap>'.$pre_cost.'</td>
				<td  nowrap>'.$effective_percent.'</td>
				<td  nowrap>'.$Adjusted_Price.'</td>
				<td  nowrap>'.$min_price_remarks.'</td>

				';




/* 		for($i=1;$i<=$f;$i++){
 			echo '<td nowrap>'.odbc_result($r,$i).'</td>';
 		}
*/
		$std_margin=0;
		$std_margin_p=0;
 		if($ESTIMATE_COST>0){
 		$std_margin=$c_Adjusted_Price-$ESTIMATE_COST;	
 		$std_margin_p=round(($std_margin*100)/$c_Adjusted_Price,2);
 		}
 		
 		
 		$act_margin=0;
 		$act_margin_p=0;
 		if($ACTUAL_COST>0){
 		$act_margin=$c_Adjusted_Price-$ACTUAL_COST;
 		$act_margin_p=round(($act_margin*100)/$c_Adjusted_Price,2);
 		}


 		$pre_margin=0;
 		$pre_margin_p=0;
 		if($pre_cost>0){
 			$pre_margin=$c_Adjusted_Price-$c_pre_cost;
 			$pre_margin_p=round(($pre_margin*100)/$c_Adjusted_Price,2);
 		}


 		$min_margin=0;
 		$min_margin_p=0;
 		if($minimum_price>0){
 			$min_margin=$c_minimum_price-$c_pre_cost;
 			$min_margin_p=round(($min_margin/$c_minimum_price)*100,2);
 		}

 	$RM_STATUS=odbc_result($r,"S_STATUS");
 	$SO_STATUS=odbc_result($r,'SO_STATUS');



 		echo '<td>'.$min_margin.'</td>
 			  <td>'.$min_margin_p.'</td>

 			  <td>'.$pre_margin.'</td>
 			  <td>'.$pre_margin_p.'</td>

 			  <td>'.$est_Material_cost.'</td>
 			  <td>'.$est_comm_Material_cost.'</td>
 			  <td>'.$est_OH_cost.'</td>
 			  <td>'.$est_dev_cost.'</td>
 			  <td>'.$forwarding_cost.'</td>
 			  <td>'.$ESTIMATE_COST.'</td>

 			  <td>'.$std_margin.'</td>
 			  <td>'.$std_margin_p.'</td>
 			  <td>'.$material_cost.'</td>
 			  <td>'.round($comm_cost,2).'</td>
 			  <td>'.round($dev_cost,2).'</td>
 			  <td>'.round($oh_cost,2).'</td>
 			   <td>'.$forwarding_cost.'</td>
 			  <td>'.round($ACTUAL_COST,2).'</td>
 			  <td>'.round($act_margin,2).'</td>
 			  <td>'.round($act_margin_p,2).'</td>
 			  <td>'.$rate.'</td>
 			  <td>'.$RM_STATUS.'</td>
 			  <td>'.$SO_STATUS.'</td>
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


function minimum_price_report_new(){

$user_id=$_SESSION["SESS_MEMBER_ID"];

include('admin/connection.php');

?>
	<div class="sidebar">

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<!-- <li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li> -->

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
	<div class="col-md-offset-4 col-md-4">
		<form action="reports.php" method="POST">
			<input type="hidden" name="sql" value="minimum_price_report_new_submit">
		
		<div class="panel panel-default">
		    <div class="panel-heading">
		    	<!-- <input type="radio" name="report_Type" value="report">Report
		    	<input type="radio" name="report_Type" value="summary" checked="checked">Summary
 -->
		    <i>Report will be downloaded into excel</i>

		    </div>
		    <div class="panel-body">
		        <table width="100%">
		            <tr>
		                <th>SEASON</th>
		                <td>
		                    <select name="season" class="input-mini season" id="season">
		                        <option value=""></option>
		                        <option value="SS">SS</option>
		                        <option value="AW">AW</option>
		                        
		                    </select>
		                    <select name="season_year"  class="input-mini season" id="season_year">
		                        <?php 
		                        echo '<option value=""></option>';
		                        for($i=date("y")+1;$i>14;$i--){
		                            echo '<option value="'.$i.'">'.$i.'</option>';
		                        }
		                        
		                        ?>
		                    </select>
		                </td>
		            </tr>

		            <tr>
		                <th>CUSTOMER</th>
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
		                <th>DATE 
		                	

		                </th>
		                <td>
		                	<select name="based_on" class="input-small">
		                		<option value="cd_date">CD</option>
		                		<option value="ex_factory">Ex Factory</option>
		                	</select>
		                	<input type="text" name="date_from" class="input-small datepicker">
		                	<input type="text" name="date_to" class="input-small datepicker">
		                </td>
		            </tr>
		            <tr>
		                <th>ARTICLE</th>
		                <td>
		                	<input type="text" name="apex_sales_part" class="form-control">
		                </td>
		            </tr>
		            <tr>
		                <th>LAST</th>
		                <td>
		                	<input type="text" name="last" class="form-control">
		                </td>
		            </tr>
		            <!-- <tr>
		                <th>Group</th>
		                <td>
		                	<select name="group_no" class="form-control">
		                		<option value=""></option>
		                		<option value="Group 1">Group 1</option>
		                		<option value="Group 2">Group 2</option>
		                		<option value="Group 3">Group 3</option>
		                	</select>
		                </td>
		            </tr> -->


		            <tr>
		        		<th colspan="2">Cost [BDT]</th>
		        	</tr>
		        	
		        	<tr>
		        		<td>Overhead</td><td><input type="text" id="OVERHEAD_COST" name="OVERHEAD_COST" class="form-control input-small" required="required"></td>
		        		</tr>
		        	<tr><td>Development</td>
		        		<td><input type="text" id="DEVELOPMENT_COST" name="DEVELOPMENT_COST"  class="form-control input-small"  required="required"></td>
		        		</tr>
		        	<tr><td>Forwarding</td>
		        		<td><input type="text" id="FORWARDING_COST" name="FORWARDING_COST"  class="form-control input-small" required="required"></td>
		        	</tr>


		        </table>


		    </div>
		    <div class="panel-footer">
		    		<button type="submit" class="btn">Submit</button>
		    </div>

		</div>
	</form>
	</div>
</div>


<script type="text/javascript">
	$("document").ready(function(){

		var season="";
		var season_year="";

		$("body").on("change",".season",function(){
			var season_year=$("#season_year").val();
			var season=$("#season").val();

			$.ajax({
				url:"include/order/basic_setup_margin_report.php",
				data:{token:"get_season_dev_over_forward",SEASON:season, SEASON_YEAR:season_year},
				beforeSend:function(){
					$("#OVERHEAD_COST").val(0);
					$("#FORWARDING_COST").val(0);
					$("#DEVELOPMENT_COST").val(0);
				},
				success:function(result){
					var data=$.parseJSON(result);
					
					$("#OVERHEAD_COST").val(data.OVERHEAD_COST);
					$("#FORWARDING_COST").val(data.FORWARDING_COST);
					$("#DEVELOPMENT_COST").val(data.DEVELOPMENT_COST);
				}
			})

		})



	})
</script>

<?php

}

function minimum_price_report_new_submit(){

$user_id=$_SESSION["SESS_MEMBER_ID"];
include('admin/connection.php');


$param="";

$cond="";
$season=$_POST["season"];
$season_year=$_POST["season_year"];

$OVERHEAD_COST=$_POST["OVERHEAD_COST"];
$DEVELOPMENT_COST=$_POST["DEVELOPMENT_COST"];
$FORWARDING_COST=$_POST["FORWARDING_COST"];

if($OVERHEAD_COST=="")
	$OVERHEAD_COST=0;

if($DEVELOPMENT_COST=="")
	$DEVELOPMENT_COST=0;

if($FORWARDING_COST=="")
	$FORWARDING_COST=0;



$param.="[OVERHEAD COST:".$OVERHEAD_COST." ";
$param.="DEVELOPMENT COST:".$DEVELOPMENT_COST." ";
$param.="FORWARDING COST:".$FORWARDING_COST."]";

$order_season=$season.$season_year;

if($order_season!=""){
			$cond=" AND   B.ord_season='$season' AND B.ord_season_year=$season_year";
			$param.= " [SEASON :".$order_season."] ";
		}



$cust_code=$_POST["cust_code"];
if($cust_code!=""){
	$cust_name=ReturnFieldValue("tbl_customer","cust_code='$cust_code'","cust_name");
	//$cond=" AND cust_code='$cust_code'";
	$cond.=" AND B.cust_name='$cust_name'";
	$param.= " [Customer:".$cust_name."] ";
}

$based_on=$_POST["based_on"];


$date_from=$_POST["date_from"];
$date_to=$_POST["date_to"];

if($based_on=="cd_date" && $date_from!="" && $date_to!=""){
	$cond.="AND B.$based_on between to_date('$date_from','yyyy-mm-dd') and to_date('$date_to','yyyy-mm-dd')";

	$param.= " [CD DATE Betweeon ".$date_from.' AND '.$date_to.'] ';

}

/*if($based_on=="cd_date"){

		
}*/



$apex_sales_part=$_POST["apex_sales_part"];
if($apex_sales_part!=""){
	$cond.=" AND B.apex_sales_part='$apex_sales_part'";
	$param.= " [APEX SALES PART:".$apex_sales_part.'] ';
}
$last=$_POST["last"];
if($last!=""){
	$cond.=" AND B.last='$last'";
	$param.= " [LAST:".$last.'] ';
}


/*
$group_no=$_POST["group_no"];
if($group_no!="")
	$cond=" AND group_no='$group_no'";
*/


echo $query="SELECT 
B.ORDER_ID,	B.CUST_NAME,	B.CD_DATE,	B.CUST_PO_NO,	B.PO_REF_NO,	B.SHOP_ORDER_NO,	B.CUST_ITEM_NO,	B.APEX_SALES_PART,	B.OLD_APEX_ARITCLE,	B.LAST,	B.UPPER_LEATHER_1,	B.UPPER_LEATHER_2,	B.UPPER_LEATHER_3,	B.UPPER_LEATHER_4,	B.UPPER_LEATHER_5,	B.SOCKS,	B.LINING,	B.LINING2,	B.OUTSOLE_ARTICLE,	O.GROUP_NO,	B.TOTALQTY,	B.PRICE,	B.CURRENCY,	B.MINIMUM_PRICE,	B.PRE_COST,	B.EFFECTIVE_PERCENT,	B.ADJUSTED_PRICE,	B.MIN_PRICE_REMARKS,O.MIN_PRICE_SEASON, O.MIN_PRICE_COMBINATION, O.PRE_COST_REMARKS,	B.MARGIN_ON_MINIMUM_PRICE,	B.MARGIN_ON_MINIMUM_PRICE_PER,	B.MARGIN_ON_PRECOST,	B.MARGIN_ON_PRECOST_PER ,	B.ADJUSTED_BDT_PRICE, 	B.ESTIMATE_MATERIAL_COST,	B.ESTIMATE_COMM_MATERIAL_COST,
	".$OVERHEAD_COST." ESTIMATE_OVERHEAD_COST,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 0 ELSE ".$DEVELOPMENT_COST." END
	 ESTIMATE_DEV_COST,
	".$FORWARDING_COST." FORWARDING_COST,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 
	(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$FORWARDING_COST.") ELSE 
	(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$DEVELOPMENT_COST."+".$FORWARDING_COST.") END
	ESTIMATE_COST,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 
	B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$FORWARDING_COST.")
	ELSE
	B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$DEVELOPMENT_COST."+".$FORWARDING_COST.") END	 
	 ESTIMATE_MARGIN,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 
 ((B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$FORWARDING_COST."))/B.ADJUSTED_BDT_PRICE)*100
	ELSE
	((B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$DEVELOPMENT_COST."+".$FORWARDING_COST."))/B.ADJUSTED_BDT_PRICE)*100 END
	ESTIMATE_MARGIN_PER,

	B.MATERIAL_COST,
	B.COMMON_MATERIAL_COST,	B.DEV_COST,	B.OVERHEAD_COST,	B.ACTUAL_FORWARDING_COST,	B.ACTUAL_COST,	B.ACTUAL_MARGIN,	B.ACTUAL_MARGIN_PER,	B.RATE,	B.RM_STATUS,	B.STATUS
 FROM SCH_OMS_COST_MARGIN B
 LEFT OUTER JOIN TBL_ORDER_OMS O ON B.ORDER_ID=O.ORDER_ID
  WHERE B.order_id is not null ".$cond;

if($based_on=="ex_factory"){
	$param.= " [EX FACTORY DATE Between ".$date_from.' AND '.$date_to.'] ';

 $query="SELECT B.ORDER_ID,	B.CUST_NAME,	B.CD_DATE,	B.CUST_PO_NO,	B.PO_REF_NO,	B.SHOP_ORDER_NO,	B.CUST_ITEM_NO,	B.APEX_SALES_PART,	B.OLD_APEX_ARITCLE,	B.LAST,	B.UPPER_LEATHER_1,	B.UPPER_LEATHER_2,	B.UPPER_LEATHER_3,	B.UPPER_LEATHER_4,	B.UPPER_LEATHER_5,	B.SOCKS,	B.LINING,	B.LINING2,	B.OUTSOLE_ARTICLE,	O.GROUP_NO,	B.TOTALQTY,	B.PRICE,	B.CURRENCY,	B.MINIMUM_PRICE,	B.PRE_COST,	B.EFFECTIVE_PERCENT,	B.ADJUSTED_PRICE,	B.MIN_PRICE_REMARKS,O.MIN_PRICE_SEASON, O.MIN_PRICE_COMBINATION, O.PRE_COST_REMARKS,	B.MARGIN_ON_MINIMUM_PRICE,	B.MARGIN_ON_MINIMUM_PRICE_PER,	B.MARGIN_ON_PRECOST,	B.MARGIN_ON_PRECOST_PER,	B.ESTIMATE_MATERIAL_COST,	B.ESTIMATE_COMM_MATERIAL_COST,
 	".$OVERHEAD_COST." ESTIMATE_OVERHEAD_COST,
".$OVERHEAD_COST." ESTIMATE_OVERHEAD_COST,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 0 ELSE ".$DEVELOPMENT_COST." END
	 ESTIMATE_DEV_COST,
	".$FORWARDING_COST." FORWARDING_COST,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 
	(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$FORWARDING_COST.") ELSE 
	(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$DEVELOPMENT_COST."+".$FORWARDING_COST.") END
	ESTIMATE_COST,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 
	B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$FORWARDING_COST.")
	ELSE
	B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$DEVELOPMENT_COST."+".$FORWARDING_COST.") END	 
	 ESTIMATE_MARGIN,
	CASE WHEN O.GROUP_NO='GROUP 3' THEN 
 ((B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$FORWARDING_COST."))/B.ADJUSTED_BDT_PRICE)*100
	ELSE
	((B.ADJUSTED_BDT_PRICE-(B.ESTIMATE_MATERIAL_COST+	B.ESTIMATE_COMM_MATERIAL_COST
	+".$OVERHEAD_COST."+".$DEVELOPMENT_COST."+".$FORWARDING_COST."))/B.ADJUSTED_BDT_PRICE)*100 END
	ESTIMATE_MARGIN_PER,
	
 			B.MATERIAL_COST,	B.COMMON_MATERIAL_COST,	B.DEV_COST,	B.OVERHEAD_COST,	B.ACTUAL_FORWARDING_COST,	B.ACTUAL_COST,	B.ACTUAL_MARGIN,	B.ACTUAL_MARGIN_PER,	B.RATE,	B.RM_STATUS,	B.STATUS,	B.ADJUSTED_BDT_PRICE,A.INVOICED_QTY from	(
select  coi.IDENTITY Customer_ID,coi.ORDER_NO, coi.CATALOG_NO,  sum(coi.INVOICED_QTY)  INVOICED_QTY
from CUSTOMER_ORDER_INV_JOIN@PROD coi where
coi.CHARGE_GROUP is null and coi.SERIES_ID='CD' and coi.INVOICE_DATE between to_date('$date_from','yyyy-mm-dd') and to_date('$date_to','yyyy-mm-dd')
and coi.IDENTITY like 'U1CEX%' and coi.CONTRACT='UNIT1'
group by coi.IDENTITY  ,coi.ORDER_NO, coi.CATALOG_NO

) A left outer join 
	SCH_OMS_COST_MARGIN
	B on A.ORDER_NO=B.SHOP_ORDER_NO and A.CATALOG_NO=B.APEX_SALES_PART
	LEFT OUTER JOIN TBL_ORDER_OMS O ON B.ORDER_ID=O.ORDER_ID
 WHERE b.order_id is not null ".$cond;

}

 

	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'minimum_price_report';
	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";

?>

<script>
	window.open("write_excel_conn.php");

	$("document").ready(function(){
		//$('<a herf="write_excel_conn.php" target="_blank">Download</a>')[0].click();	
	})
	
</script>
<?php



minimum_price_report();


}