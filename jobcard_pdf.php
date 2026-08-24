<style>
table {
    border-collapse: collapse;
}

table, td, th {
    border: 1px solid black;
}
</style>

<?php

include("admin/connOracle.php");
include("admin/connection.php");

$file_name="JB_PDF_".date("Y_M_d_h_i_A");
$cus=0;
$order_no="";
$seq_no="";

if(isset($_GET['order_no']))
$order_no=$_GET['order_no'];//'1216-1-SS17';

if(isset($_GET['seq_no']))
$seq_no=$_GET['seq_no'];


$header='<html>';
    $table = '<meta Content-Type: text/html; charset=utf-8>';
	$table.='<body>';
 $query="SELECT 
				ID, 
				ORDER_NO,
				SEQ_NO,
				
				'' as CUSTOMER,
				ARTICLE,
				CASE OP_NO
					WHEN '101' THEN 'UPPER 1'
					WHEN '102' THEN 'UPPER 2'
					WHEN '103' THEN 'UPPER 3'
					WHEN '104' THEN 'UPPER 4'
					WHEN '105' THEN 'UPPER 5'
					WHEN '106' THEN 'LEATHER LINING'
					WHEN '106,108' THEN 'LEATHER LINING,SOCKS LINING'
					WHEN '108' THEN 'SOCKS CUTTING'
					WHEN '101,102' THEN 'UPPER 1, UPPER 2'
					WHEN '102,103' THEN 'UPPER 2,UPPER 3'
					WHEN '102,103,104' THEN 'UPPER 2,UPPER 3,UPPER 4'
					WHEN '102,104' THEN 'UPPER 2,UPPER 4'
					WHEN '101,102,103' THEN 'UPPER 1, UPPER 2,UPPER 3'
					WHEN '101,102,104' THEN 'UPPER 1, UPPER 2,UPPER 4'
					WHEN '101,102,103,104,105' THEN 'UPPER 1, UPPER 2,UPPER 3,UPPER 4,UPPER 5'
					WHEN '102,103,104,105' THEN 'UPPER 2,UPPER 3,UPPER 4,UPPER 5'
					WHEN '103,104,105' THEN 'UPPER 3,UPPER 4,UPPER 5'
					WHEN '103,104' THEN 'UPPER 3,UPPER 4'
					WHEN '104,105' THEN 'UPPER 4,UPPER 5'
					WHEN '105,106' THEN 'UPPER 5,LEATHER LINING'
					WHEN '101,102,103,104,105,106' THEN 'UPPER 1, UPPER 2,UPPER 3,UPPER 4,UPPER 5,LEATHER LINING'
					ELSE OP_NO
				END AS INFO_DESC,
				OP_NO,
				COM_PART,
				LOT_SIZE,
				QTY_PER_ASS,
				REQUIRED_QTY,
				LESS_QTY,
				TOTAL_REQ_QTY,
				CREATE_DATE,
				USER_ID,
				LAST,
				(SELECT ROUND(SUM(BUDGET_QTY) * 1.0 / COUNT(BUDGET_QTY), 2)
				FROM JOBCARD_SIZE JS 
				WHERE JO.ORDER_NO = JS.ORDER_NO AND JO.SEQ_NO = JS.SEQ_NO) AS BUDGET_QTY,
				
				(SELECT SUM(ORDER_QTY)
				FROM JOBCARD_SIZE 
				WHERE ORDER_NO = JO.ORDER_NO AND SEQ_NO = JO.SEQ_NO) AS ORDER_QTY

				FROM JOBCARD JO

       WHERE   
				ORDER_NO like '$order_no%'
			and SEQ_NO like '$seq_no%'
			order by ORDER_NO, SEQ_NO";

	//echo($query);
	$stid = odbc_exec($conn_db, $query);
//oci_execute($stid);

 $i=0;

while ($row = odbc_fetch_array($stid)) {
	 
	// if(($i==4) && $i!=0){
		 
	   //$table.= "<pagebreak/>";

 // }
$i++;
$table.='<br/> <br/><br/>
		<h4 style="text-align:center; margin-top:-15px;">AFL JOB CARD</h4>';
	
$table.='<table width=100% style="border-collapse: collapse; padding-top:15px;">';	

$table.='<tr  style="padding:5px;">
		<th >Shop Order</td><td style="border: 1px solid black; text-align:left">'.$row["ORDER_NO"].'</td>
		<th >Part</td><td style="border: 1px solid black; text-align:left">'.$row["ARTICLE"].'</td>
		<th >Order Qty</td><td style="border: 1px solid black; text-align:right">'.$row["LOT_SIZE"].'</td>
		</tr>';

$table.='<tr style="padding:5px;">
		<th >Customer</td><td style="border: 1px solid black; text-align:left">'.$row["CUSTOMER"].'</td>
			<th >Last</td><td style="border: 1px solid black; text-align:left">'.$row["LAST"].'</td>
			<th >Material</td><td style="border: 1px solid black; text-align:left">'.$row["COM_PART"].'</td>
		
		</tr>';
$table.='<tr style="padding:5px;">
		<th >Info Desc.</td><td style="border: 1px solid black; text-align:left">'.$row["INFO_DESC"].'</td>
		<th >Qty Per Ass.</td><td style="border: 1px solid black; text-align:right">'.$row["BUDGET_QTY"].'</td>
		<th >Total Qty.</td><td style="border: 1px solid black; text-align:right">'.$row["ORDER_QTY"].'</td>
		</tr>';
$table.='</table>';

$order=$row["ORDER_NO"];
$seq=$row["SEQ_NO"];




$q_size="select SHOE_SIZE from JOBCARD_SIZE JS where js.order_no='$order' and js.seq_no='$seq'";
//echo $q_size;
$stid3 = odbc_exec($conn_db, $q_size);
//oci_execute($stid3);
$si="";
$sih="";
while ($row3 = odbc_fetch_array($stid3)) {

	$size = $row3["SHOE_SIZE"];
    $si .= "[$size],"; // wrap in square brackets
    $sih .= '<th style="border: 1px solid black;">' . $size . '</th>';
// $si.=$row3["SHOE_SIZE"].",";
// $sih.='<th style="border: 1px solid black;">'.$row3["SHOE_SIZE"].'</th>';
}



$si=rtrim($si,",");



// $qrySize="select * from
//  (
// SELECT     
//   SHOE_SIZE,ORDER_QTY  ,   
//   (SELECT TOTAL_REQ_QTY FROM JOBCARD JO WHERE JO.order_no=JS.ORDER_NO AND JO.ID= JS.SEQ_NO) TOTAL_REQ_QTY
//   FROM JOBCARD_SIZE JS
// where js.order_no='$order' and js.ID='$seq'
// )
// PIVOT (
//  SUM (ORDER_QTY)
//  FOR SHOE_SIZE IN  ($si)
//  )";

 $qrySize = "SELECT * 
 FROM 
 (
	 SELECT 
		 SHOE_SIZE, 
		 ORDER_QTY, 
		 (SELECT TOTAL_REQ_QTY 
		  FROM JOBCARD JO 
		  WHERE JO.ORDER_NO = JS.ORDER_NO 
			AND JO.SEQ_NO = JS.SEQ_NO) AS TOTAL_REQ_QTY
	 FROM JOBCARD_SIZE JS 
	 WHERE JS.ORDER_NO ='$order'
	   AND JS.SEQ_NO ='$seq'
 ) AS SourceTable
 PIVOT 
 (
	 SUM(ORDER_QTY)
	 FOR SHOE_SIZE IN ($si)
 ) AS PivotTable";

// echo $qrySize ."<br>";
  

$stid2 = odbc_exec($conn_db, $qrySize);
//oci_execute($stid2);


 
$table.='<table width=100%  style="border-collapse: collapse; border: 1px solid black; margin-top:10px;">';
$table.='<tr style="border: 1px solid black;">
			<th style="border: 1px solid black;" rowspan=2>SIZE</th>
			<th style="border: 1px solid black;">Total Req. Qty</th>';
			
$table.=$sih;
			
$table.='<th style="border: 1px solid black;">Issued Qty.</th>
			
		</tr>';	
		$t="";
	while ($row2 = odbc_fetch_array($stid2))
	{
			// echo $row2;
	$f=odbc_num_fields($stid2);
	
	//echo $f;
	$t.='<tr>';
	foreach ($row2 as $key => $value) {
		$t .= '<td style="border: 1px solid black; text-align: center;">' . $value . '</td>';
	}
	// for($i=1;$i<=$f-1;$i++){
	// 	$t.='<td style="border: 1px solid black; text-align: center;">'.$row2[$i].'</td>';
		
	// }
		// $t.='<td style="border: 1px solid black;  text-align: center;">'.$row2[0].'</td>';
		 	$t.='<td style="border: 1px solid black;"></td>';
	 $t.='</tr>';
	 
    } //Size Loop end




$table.=$t;
$table.='</table>';
//$table.='<br/><i style="font-size:8px;">Print Date :'.date("d M Y H:i:s");  
$table.='</div>';	
$table.='<br/><br/><br/>';

 //if(($i==1) && $i!=0){
		 
	   $table.= "<pagebreak/>";
	///	$i=0;
 // }
// $table.='</div>';	
  
}// jobcard loop



require_once 'mpdf_helper.php';

$html = $table;
$filename = $file_name;

$footer="<div align='center' style='font-size:10px;'>Page {PAGENO} of {nbpg}</div><div align:'right' style='font-size:8px;'>Print:".date("Y-m-d H i s")."</div>";
$footer="";
$m_top=10; // TOP margin for header part add;
pdf_create ( $html, $filename,"P", "P", $header,$footer,$m_top );

//echo $table;

