
<?php

include('admin/conneciton.php');

$sql="
select ord.cust_item_no+','+ isnull(tr.ref_articles,'') articles from tbl_order ord
LEFT OUTER JOIN tbl_test_request tr
ON tr.order_id=ord.order_id
Where ord.order_status=1
";

$r=odbc_exec($conn_db,$sql);

var $articles="";
while(odbc_fetch_row($r)){
	$articles.=odbc_result($r,'articles');
}

	$sql_tb="
SELECT
	ord.order_id
	,ord.shop_order_no
	,ord.cust_name
	,ord.apex_sales_part
	,ord.cust_item_no
	,ord.cust_po_no
	,ord.last
	,CASE
		WHEN ISNULL(ci.cust_item_no, '') = '' THEN
			'NO'
		ELSE
			'YES'
	END as PLT
	,ci.result
	,ci.trf_req_date SIL
	,ci.trf_result_due_date ERD
	,ci.remarks
	,ord.totalqty
	,CASE
		WHEN ISNULL(ci.request_date,'')<>'' THEN 
		CASE
			WHEN ISNULL(ord.pd_date,'')='' THEN
				DATEDIFF(day,ci.request_date,ord.cd_date) - 45
			ELSE
				DATEDIFF(day,ci.request_date,ord.pd_date) - 45
		END
	END as TRTV
	,ci.request_date
	,ord.cd_date
	,ord.pd_date
	,ord.rd_date RD
FROM
	tbl_order ord
	LEFT OUTER JOIN
	(SELECT
		o.cust_item_no
		,ts.sample_req_code
		,tr.result
		,tr.trf_result_due_date
		,tr.trf_req_date
		,trr.remarks
		,r.entry_date request_date
	FROM 
		tbl_order o left outer join tbl_test_request r
		
			ON o.order_id=r.order_id
			LEFT OUTER JOIN
			tbl_testing_sample ts
				ON r.order_id = ts.order_id
				LEFT OUTER JOIN
				tbl_test_result_status tr
					ON tr.sample_req_code = ts.sample_req_code 
					LEFT OUTER JOIN
					(SELECT
						DISTINCT sample_req_code,remarks
					FROM
						tbl_test_result_details) trr
						ON trr.sample_req_code = ts.sample_req_code
	) ci 
		ON ord.cust_item_no = ci.cust_item_no
WHERE
	".$condition."
ORDER BY
	ord.order_id";
  
	$rs_fps = odbc_exec($conn_db,$sql_tb);		
	if($rs_fps){
		echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
			<thead>
				<tr>
					<th class="alert alert-success">Order ID</th>
					<th class="alert alert-success">Shop Order</th>
					<th class="alert alert-success">Customer Name</th>
					<th class="alert alert-success">Apex Article</th>
					<th class="alert alert-success">Customer Item</th>
					<th class="alert alert-success">Customer<br/>PO.No</th>
					<th class="alert alert-success">Last</th>
					<th class="alert alert-info">Proposed Lab Test</th>
					<th class="alert alert-info">Report<br/>Status</th>
					<th class="alert alert-info">Sample in Lab</th>
					<th class="alert alert-info">Est. Result Date</th>
					<th class="alert alert-success">Remarks</th>
					<th class="alert alert-success">Quantity</th>
					<th class="alert alert-info">TRTV</th>
					<!-- <th class="alert alert-warning">Req Date</th> -->
					<th class="alert alert-warning">CD Date</th>
					<th class="alert alert-warning">PD Date</th>
					<th class="alert alert-warning">RD Date</th>
				</tr>
			</thead>
		<tbody>';
		$array=fetch2DArray($rs_fps);
		//echo "<pre>";
		//print_r($array);
		//echo "</pre>";
		foreach($array as $key => $value){
			$order_id = $value["ORDER_ID"];
			$shop_order = $value["SHOP_ORDER_NO"];
			$cust_name = $value["CUST_NAME"];
			$apex_sales_part = $value["APEX_SALES_PART"];
			$cust_item_no = $value["CUST_ITEM_NO"];
			$cust_po_no = $value["CUST_PO_NO"];
			$last = $value["LAST"];
			$PLT = $value["PLT"];
			$RS = $value["RESULT"];
			$SIL = $value["SIL"];
			$ERD = $value["ERD"];
			$Remarks = $value["REMARKS"];
			$Quantity = $value["TOTALQTY"];
			$TRTV = $value["TRTV"];
			$req_date = $value["REQUEST_DATE"];
			$cd_date = $value["CD_DATE"];
			$pd_date = $value["PD_DATE"];
			$RD = $value["RD"];
			echo '<tr class="row_order">		
			<td>'.$order_id.'</td>
			<td>'.$shop_order.'</td>
			<td>'.$cust_name.'</td>
			<td>'.$apex_sales_part.'</td>
			<td>'.$cust_item_no.'</td>
			<td>'.$cust_po_no.'</td>
			<td>'.$last.'</td>
			<td>'.$PLT.'</td>
			<td>'.$RS.'</td>
			<td>'.$SIL.'</td>
			<td>'.$ERD.'</td>
			<td>'.$Remarks.'</td>
			<td>'.$Quantity.'</td>
			<td>'.$TRTV.'</td>
			<!-- <td>'.$req_date.'</td> -->
			<td>'.$cd_date.'</td>
			<td>'.$pd_date.'</td>
			<td>'.$RD.'</td>';
			echo '</tr>';
		}
	}
	echo '</tbody></table>';
	echo '</div></div></div>';
