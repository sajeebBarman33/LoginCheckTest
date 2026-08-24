
<?php


function change(){

/* 	require("admin/connection.php");
	
	$SQL="select sl,order_id,cust_code,cust_name,apex_sales_part,last,SHOP_ORDER_NO,totalqty from tbl_order where  order_status=1 and pd_date between '2014-11-20' and '2014-11-20' ";
	$rs=odbc_exec($conn_db, $SQL);
	$shop_order_no='';
	while(odbc_fetch_row($rs)){
		$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
				if(!empty($s_o_n))
				$shop_order_no.="','".$s_o_n;
		}
		
$shop_order_no=substr($shop_order_no,3);

 $Query="
			SELECT SO.ORDER_NO SHOP_ORDER_NO,
				SUM( CASE WHEN  SO.OPERATION_NO='101' THEN   SO.QUANTITY ELSE 0 END) Upper_cutting, 
				SUM( CASE WHEN  SO.OPERATION_NO='401' THEN   SO.QUANTITY ELSE 0 END) Upper_Sewing,
				SUM( CASE WHEN  SO.OPERATION_NO='402' THEN   SO.QUANTITY ELSE 0 END) Socks_Sewing,
				SUM( CASE WHEN  SO.OPERATION_NO='502' THEN   SO.QUANTITY ELSE 0 END) MOCCASIN_FORMING,
				SUM( CASE WHEN  SO.OPERATION_NO='601' THEN   SO.QUANTITY ELSE 0 END) Lasting
			FROM ifsapp.SHP_ORD_OPERATION_SIZE_DTL SO
			WHERE SO.ORDER_NO in ('$shop_order_no')
			AND SO.OPERATION_NO IN('101','401','402','502','601')
			GROUP BY SO.ORDER_NO
		";
	
	
	$ts=odbc_exec($conn_ifs,$Query);
	
	$rs2=odbc_exec($conn_db, $SQL);

	$array1=fetch2DArray($rs2);
	$array2=fetch2DArray($ts);
	
	$shop='';
	echo '
		<table class="table table-condensed table-bordered">
			<thead>
				<tr>
					<td>SL</td>
					<td>Order ID</td>
					<td>Cust Code</td>
					<td>Article</td>
					<td>Last</td>
					<td>Shop Order No</td>
					<td>Total Qty</td>
					<td>Cutting</td>
					<td>Sewing</td>
					<td>Lasting</td>
				</tr>
			</thead>
		<tbody>';
	$i=0;
	foreach($array1 as $key => $value){
	  $shop=$value['SHOP_ORDER_NO'];
	  $i++;
	  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
	  
	  echo '<tr>
				<td>'.$i.'</td>
				<td>'.$value["order_id"].'</td>
				<td>'.$value["cust_code"].'</td>
				<td>'.$value["apex_sales_part"].'</td>
				<td>'.$value["last"].'</td>
				<td>'.$shop.'</td>
				<td>'.$value["totalqty"].'</td>';
				
			if(!empty($nResults)){
				foreach($nResults as $k=>$v){
			echo '
				<td>'.$v["UPPER_CUTTING"].'</td>
				<td>'.$v["UPPER_SEWING"].'</td>
				<td>'.$v["LASTING"].'</td>';
				}
			}else{
			echo '
				<td>0</td>
				<td>0</td>
				<td>0</td>';
			}
		echo '</tr>';
		
	}
	echo '</tbody></table>';
	 */
/* 
	 require("admin/connection.php");
	
	$SQL="select sl,order_id,cust_code,cust_name,apex_sales_part,last,SHOP_ORDER_NO,totalqty from tbl_order where  order_status=1 and pd_date between '2014-11-20' and '2014-11-20' ";
	$rs=odbc_exec($conn_db, $SQL);
	$shop_order_no='';
	while(odbc_fetch_row($rs)){
		$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
				if(!empty($s_o_n))
				$shop_order_no.="','".$s_o_n;
		}
		
$shop_order_no=substr($shop_order_no,3);
	 $Query="
			SELECT to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,COH.IDENTITY Customer_ID, COH.NAME Customer_Name, 
				COU.ORDER_NO SHOP_ORDER_NO, COU.CATALOG_NO Article, COU.DESCRIPTION Article_Desc,COH.SHIPMENT_ID,SH.APEX_INV_NO,COH.INVOICE_NO,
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
				COH.PRINT_DATE, COH.IDENTITY, COH.NAME, COU.ORDER_NO, COU.CATALOG_NO,COU.DESCRIPTION, COH.SHIPMENT_ID, SH.APEX_INV_NO, COH.INVOICE_NO";

	
	
	$ts=odbc_exec($conn_ifs,$Query);
	
	$rs2=odbc_exec($conn_db, $SQL);

	$array1=fetch2DArray($rs2);
	$array2=fetch2DArray($ts);
	
	$shop='';
	echo '
		<table class="table table-condensed table-bordered">
			<thead>
				<tr>
					<td>SL</td>
					<td>Order ID</td>
					<td>Cust Code</td>
					<td>Article</td>
					<td>Last</td>
					<td>Shop Order No</td>
					<td>Total Qty</td>
					<td>Invoice No</td>
					<td>Invoice DAte</td>
					<td>Invoice Qty</td>
				</tr>
			</thead>
		<tbody>';
	$i=0;
	foreach($array1 as $key => $value){
	  $shop=$value['SHOP_ORDER_NO'];
	  $i++;
	  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
	  
	  echo '<tr>
				<td>'.$i.'</td>
				<td>'.$value["order_id"].'</td>
				<td>'.$value["cust_code"].'</td>
				<td>'.$value["apex_sales_part"].'</td>
				<td>'.$value["last"].'</td>
				<td>'.$shop.'</td>
				<td>'.$value["totalqty"].'</td>';
				
			if(!empty($nResults)){
				foreach($nResults as $k=>$v){
			echo '
				<td>'.$v["INVOICE_NO"].'</td>
				<td>'.$v["INVOICE_DATE"].'</td>
				<td>'.$v["INVOICED_QTY"].'</td>';
				}
			}else{
			echo '
				<td>0</td>
				<td>0</td>
				<td>0</td>';
			}
		echo '</tr>';
		
	}
	echo '</tbody></table>';
	
 */
?>

<?php	
	
	/* 
		echo '<tr>
					<td>'.$result[$key]['order_id'].'</td>
					<td>'.$result[$key]['cust_name'].'</td>
					<td>'.$result[$key]['shop_order_no'].'</td>
					<td>'.$result[$key]['total_qty'].'</td>
					<td>'.$result[$key]['upper_cutting'].'</td>
					<td>'.$result[$key]['upper_sewing'].'</td>
					<td>'.$result[$key]['lasting'].'</td>
					
					</tr>';
				 */
		

/* 
require('admin/connection.php');

$query_str="SELECT * FROM 
			view_im_order_with_sample 
			where 
			update_date between '2014-10-10' and '2014-10-30'
			";
		
			
$res=odbc_exec($conn_db,$query_str);
echo '<div class="row">';
echo '<div id="change_content">';	
$table_name='change_report';
?>										
	<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name;?>', '<?php echo $table_name;?>')"></a>
<?php

echo '<table class="table" id="'.$table_name.'">';
		
	while (odbc_fetch_row($res)){
		$order_id=odbc_result($res,'order_id');
		$approval=odbc_result($res,'approval');
		$Sample_remarks=odbc_result($res,'Sample_remarks');
		$Sample_remarks2=odbc_result($res,'Sample_remarks2');
		$Sample_remarks3=odbc_result($res,'Sample_remarks3');
		
		
	$SQL="SELECT top 2 
			*
			FROM tbl_order_history
			WHERE order_id=$order_id
			Order by update_date desc;
		";
		
	$rs=odbc_exec($conn_db,$SQL);
	
	if(odbc_num_rows($rs)>1){
		$rs=odbc_exec($conn_db,$SQL);
		$x=fetch2DArray($rs);
		
		$a1=$x[0];
		$a2=$x[1];
		$result=array_diff($a1,$a2);
		if(count($result)>0){
		
			echo '<tr>
				<td>
				<div id="no-more-tables">
				<table class="col-md-12 table-bordered table-striped table-condensed">
					<tr>
						<th class="alert-alert">Order id: '. $order_id.'</th>
						<th class="alert-alert"> Customer: '.odbc_result($res,'apex_code').' - '.odbc_result($res,'cust_name').'</th>
						<th class="alert-alert"> Article: '.odbc_result($res,'apex_sales_part').'</th>
						<th class="alert-alert"> Last: '.odbc_result($res,'last').'</th>
					</tr>
				</table>
				<table class="col-md-12 table-bordered table-striped table-condensed cf">
					<thead class="cf">
				
					<tr>
						<th class="alert-alert">Approval Status : '. $approval.'</th>
						<th class="alert-alert"> Remarks:  '.$Sample_remarks.'</th>
						<th class="alert-alert"> Remarks2:  '.$Sample_remarks2.'</th>
						<th class="alert-alert"> Remarks3: '.$Sample_remarks3.'</th>
					</tr>
				</table>
				</td>
			</tr>';

		echo '<tr><td>';
	
		
			echo '<table border=1 class="table table-bordered">
					<tr>
						<th alert-warning>Field</th>
						<th alert-danger>Old Value</th>
						<th alert-success>New Value</th>
					</tr>';		
					
			foreach($result as $key=>$value){
				echo '<tr>
						<td class="col-sm-2 alert-warning">'.strtoupper($key).'</td>
						<td class="col-sm-5 alert-danger">'.$x[1][$key].' </td>
						<td class="col-sm-5 alert-success">'.$x[0][$key].'</td>
					</tr>';
			}
			echo '</table>';
		}else{
		echo "There is no change. </br >";
		}
	}	
		
		
	}
	
			echo '</td></tr>
			</TABLE>
			';
 */

  //qc_request_form();

 graph_present();
 //c_n_g();
?>
<?php
}

function c_n_g(){

require('admin/connection.php');

$sql="SELECT 
		ord_h.order_id,ord_h.cust_code,ord_h.cust_name,ord_h.last,ord_h.apex_sales_part,ord_h.update_date,
		ord_h.upper_leather_1,ord_h.upper_leather_2,ord_h.upper_leather_3,ord_h.upper_leather_4,ord_h.upper_leather_5,
		ord_h.lining,ord_h.lining2, ord_h.outsole_article,ord_h.socks,ord_h.remarks,smp.approval, smp.remarks as [Sample Remarks],smp.remarks2 as [Sample Remarks2],smp.remarks3 as [Sample Remarks3]
		FROM tbl_order_history ord_h left outer join tbl_sample_order smp
		on ord_h.sample_order_id=smp.sample_order_id
		WHERE
		ord_h.cd_date between '2014-11-01' and '2015-11-20'
		order by ord_h.order_id,update_date
		";
//ord_h.cd_date between '2014-10-01' and '2015-12-20'

$res=odbc_exec($conn_db,$sql);

//$arr= fetch2DArray($rs);
$arr= array();
$i=0;
$j=0;
$field=array("upper_leather_1","upper_leather_2","upper_leather_3","upper_leather_4","upper_leather_5","socks","lining","lining2","outsole_article");
	
$arr2=array();
$arr3=array();
echo '
	<div class="span12">
		<div class="widget">
		<div class="widget-title">
		</div>
		<div class="padded">';
echo '<div class="table-responsive" id="no-more-tables">';
echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">';

echo "<thead><tr>";
	for ($z = 1; $z<= odbc_num_fields($res); $z++)
			{        
				echo "<th>". odbc_field_name($res, $z)."</th>";
			}
		echo "</tr></thead><tbody>";
		
while(odbc_fetch_row($res)){

	for ($j = 1; $j <= odbc_num_fields($res); $j++)
			{        
				 $field_name = odbc_field_name($res, $j);
				 $ar[$field_name] = odbc_result($res, $field_name);
			}

			
		if($i==0){

				$arr3=$ar;
				
				echo "<tr>";
				foreach($ar as $k=>$v){
					echo "<td>".$v."</td>";
				}
				echo "</tr>";
				
		}else{
				
				$sl=0;
				foreach($field as $key=>$val){
					if($arr3[$val]!=$ar[$val]){
					$sl++;	
					}
				}
				if($sl>0){				
					echo "<tr>";
					foreach($ar as $k=>$v){
						echo "<td>".$v."</td>";
					}
					echo "</tr>";
					$arr3=$ar;
				
				}
				
		}
	$i++;
}
echo "<tbody></table>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";
/* 
echo "<pre>";

	print_r($arr);

echo "</pre>";
 */
}


function graph_present(){

?>

				<div class="span6">			
					<div class="widget">
						<div class="widget-title">
						MONTHLY ORDER
						</div>
						<div class="padded">
							<div id="chartContainer" style="height: 300px;"></div>
						</div>
					</div>
				</div>
				<div class="span6">			
					<div class="widget">
						<div class="widget-title">
						PERFORMANCE CHART
						</div>
						<div class="padded">
							<div id="chartPerformance" style="height: 300px;"></div>
						</div>
					</div>
				</div>
				</div>
			</div>



<script type="text/javascript" src="js/jquery.canvasjs.min.js"></script>
<script type="text/javascript">
$(function () {
	
	//Better to construct options first and then pass it as a parameter
	
	var input='monthly_order';
	
	
	var data=$.ajax({
			url:		'data_for_chart.php',
			type:		'POST',
			data: 		{name:input},
			async: 		false,
			dataType: 	'json'
    });
    var msg=jQuery.parseJSON(data.responseText);
	
	
	/* Change type "column" to "bar", "area", "line" or "pie"*** */
	var options = {
		title: {
			text: "OREDER QUANTITY SS15"
		},
		data: [			 
				{ //dataSeries - second quarter

				  type: "pie",
				  name: "Production Qty",                
				  dataPoints: msg
				  
				}
		]
		};

	$("#chartContainer").CanvasJSChart(options);
	
	
	
	/* Performance chart */
	
	
	var input='performance';
	
	
	var data_performance=$.ajax({
			url:		'data_for_chart.php',
			type:		'POST',
			data: 		{name:input},
			async: 		false,
			dataType: 	'json'
    });
    var per=jQuery.parseJSON(data_performance.responseText);
	
	console.log(per);
	
	/* Change type "column" to "bar", "area", "line" or "pie"*** */
	var options2 = {
		title: {
			text: "OREDER QUANTITY SS15"
		},
		data: [			 
				{ //dataSeries - second quarter

				  type: "bar",
				  name: "Production Qty",                
				  dataPoints: per
				  
				}
		]
		};

	
	$("#chartPerformance").CanvasJSChart(options2);
	
	

});
</script>


<?php

}


	
function hilight_change_data($order_id){
	
require('admin/connection.php');

	$SQL="SELECT top 2 
			*
			FROM tbl_order_history
			WHERE order_id=$order_id
			Order by update_date desc;
		";
		
	$rs=odbc_exec($conn_db,$SQL);
	
	if(odbc_num_rows($rs)>1){
		$rs=odbc_exec($conn_db,$SQL);
		$x=fetch2DArray($rs);
		
		$a1=$x[0];
		$a2=$x[1];
		$result=array_diff($a1,$a2);
		if(count($result)>0){
			echo '<table border=1 class="table table-bordered">
					<tr>
						<th alert-warning>Field</th>
						<th alert-danger>Old Value</th>
						<th alert-success>New Value</th>
					</tr>';		
					
			foreach($result as $key=>$value){
				echo '<tr>
						<td class="col-sm-2 alert-warning">'.strtoupper($key).'</td>
						<td class="col-sm-5 alert-danger">'.$x[1][$key].' </td>
						<td class="col-sm-5 alert-success">'.$x[0][$key].'</td>
					</tr>';
			}
			echo '</table>';
		}else{
		echo "There is no change. </br >";
		}
	}else{
		echo "There is no change.</br >";
	}	
}


/* attachment change check */

/*  */

	
?>
