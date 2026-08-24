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

$file_name="JB_PDF_".date("Y_M_d_h_i_A");
$cus=0;
$order_no="";
$seq_no="";
$op_no="";

if(isset($_GET['order_no']))
$order_no=$_GET['order_no'];//'1216-1-SS17';

if(isset($_GET['seq_no']))
$seq_no=$_GET['seq_no'];

if(isset($_GET['op_no']))
$op_no=$_GET['op_no'];





$header='<html>';
    $table = '<meta Content-Type: text/html; charset=utf-8>';
	$table.='<body>';
	
	
	$sql="select order_no,SEQ_NO from REPORTAPP.JOBCARD_PARTS ps where order_no='$order_no' 
and OP_NU like nvl($op_no,'%') 
 group by order_no,SEQ_NO order by SEQ_NO";
 	$st = oci_parse($Oconn, $sql);
	oci_execute($st);

//echo $sql;

	while ($rw = oci_fetch_array($st, OCI_ASSOC+OCI_RETURN_NULLS)) {
	 $SEQ_NO=$rw["SEQ_NO"];
	 
	
	
	
	
  $query="select ORDER_NO,
	PART_NO,
	sma.".'"CF$_CUSTOMER_NAME"'. " CUSTOMER_NAME,
	sma.".'"CF$_LAST"'. " LAST  ,
	REVISED_QTY_DUE ,
	release_no, sequence_no
  
	from ifsapp.shop_ord_cfv@prod sma
	where order_no=('$order_no') and state<>'Cancelled'";
	
	$stid = oci_parse($Oconn, $query);
oci_execute($stid);

 $i=0;
$release_no="";
$sequene_no="";


while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS)) {
	 
	 if(($i==6) && $i!=0){
		 
	   $table.= "<pagebreak/>";

  }
$i++;
$release_no=$row["RELEASE_NO"];
$sequene_no=$row["SEQUENCE_NO"];


$table.='
		<h4 style="text-align:center; margin-top:-10px;">AFL JOB CARD</h4>';
	
$table.='<table width=100% style="border-collapse: collapse; padding-top:15px;">';	

$table.='<tr  style="padding:5px;">
		<th >Order No</td><td style="border: 1px solid black; text-align:left">'.$row["ORDER_NO"].'</td>
		<th >Part</td><td style="border: 1px solid black; text-align:left">'.$row["PART_NO"].'</td>
		<th >Customer</td><td style="border: 1px solid black; text-align:left">'.$row["CUSTOMER_NAME"].'</td>
		<th >Last</td><td style="border: 1px solid black; text-align:left">'.$row["LAST"].'</td>
		<th >Lot Size</td><td style="border: 1px solid black; text-align:left">'.$row["REVISED_QTY_DUE"].'</td>
		</tr>';
$table.='</table>';

$order=$row["ORDER_NO"];
//$seq=$row["SEQ_NO"];



// Size Detail start ---------------------------------------------------



$q_size=" select shoe_size from 
 ifsapp.SHOP_ORD_SHOE_SIZE_DTL@prod sd
  where order_no='$order' and release_no='$release_no' and sequence_no='$sequene_no'";
//echo $q_size;
$stid3 = oci_parse($Oconn, $q_size);
oci_execute($stid3);
$si="";
$sih="";
while ($row3 = oci_fetch_array($stid3, OCI_ASSOC+OCI_RETURN_NULLS)) {
$si.=$row3["SHOE_SIZE"].",";
$sih.='<th style="border: 1px solid black;"  >'.$row3["SHOE_SIZE"].'</th>';
}



$si=rtrim($si,",");

$qrySize="select * from
 (
select SHOE_SIZE, QUANTITY from 
 ifsapp.SHOP_ORD_SHOE_SIZE_DTL@prod sd
where sd.order_no='$order' and release_no='$release_no' and sequence_no='$sequene_no'
)
PIVOT (
 SUM (QUANTITY)
 FOR SHOE_SIZE IN  ($si)
 )";
  
///echo $qrySize;

$stid2 = oci_parse($Oconn, $qrySize);
oci_execute($stid2);

$table.='<table width=100%  style="border-collapse: collapse; border: 1px solid black; margin-top:10px;">';
$table.='<tr style="border: 1px solid black;">
			<th style="border: 1px solid black;" rowspan=2>Size</th>';
$table.=$sih;
			
$table.='	
		</tr><tr>';	
		$t="";
		while (($row2 = oci_fetch_array($stid2, OCI_BOTH)) != false)
	{
	$f=oci_num_fields($stid2);
	$t.='<tr><td></td>';
	for($i=0;$i<=$f-1;$i++){
		$t.='<td style="border: 1px solid black; text-align: center;">'.$row2[$i].'</td>';
	}

	 $t.='</tr>';
	
$table.=$t;	
	 
$table.='</table>';	 
	  // Component Part Sart ------------------------------

$qrySize="select distinct COMPONENT_PART,
INFO1 from 
REPORTAPP.JOBCARD_PARTS ps
where order_no='$order' and
OP_NU like nvl('$op_no','%') 
and SEQ_NO= $SEQ_NO
";


	//echo($qrySize);
	$stid1 = oci_parse($Oconn, $qrySize);
oci_execute($stid1);

 

$table.='<table style="border-collapse: collapse; border: 1px solid black; margin-top:10px;">';
$table.='<tr  style="border: 1px solid black;">
			<th  style="border: 1px solid black;">Material</th>
			<th  style="border: 1px solid black;">Info</th>
		</tr>';	
while ($row1 = oci_fetch_array($stid1, OCI_ASSOC+OCI_RETURN_NULLS)) {


$table.='<tr>
		<td  style="border: 1px solid black;">'.$row1["COMPONENT_PART"].'</td>
		<td  style="border: 1px solid black;">'.$row1["INFO1"].'</td>
		</tr>';
} //Size Loop

$table.='</table>';

// Component Part End 

	 
		
} //Size Loop end



$table.='</table>';

$table.='</div>';	
$table.='<br/><br/><br/>';
  
}// jobcard loop

	} // SEQ_NO Loop End
//echo $table;
//exit;
require_once 'mpdf_helper.php';

$html = $table;
$filename = $file_name;



$footer="<div align='center' style='font-size:10px;'>Page {PAGENO} of {nbpg}</div><div align:'right' style='font-size:8px;'>Print:".date("Y-m-d H i s")."</div>";
$footer="";
$m_top=10; // TOP margin for header part add;
pdf_create ( $html, $filename,"P", "P", $header,$footer,$m_top );
