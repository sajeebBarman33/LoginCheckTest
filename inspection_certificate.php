<?php
include("admin/connection.php");
include("include/function_common.php");
$file_name="MDL_SRF_PDF_".date("Y_M_d_h_i_A");

$condition ="";
$withand="";
$withwhere="";

$cus=0;

$shop_order_no=$_GET["shop_order_no"];

 $gquery=" SELECT im.insp_id, im.insp_date, im.insp_qty, im.insp_result, im.insp_no, im.report_no, im.aql, im.aql_critical, im.aql_major, im.aql_minor, im.rslt_major, im.rslt_minor, im.rslt_critical, im.insp_remarks,im.insp_by_dtls, im.qc_name, o.* FROM tbl_ins_master im
 	 LEFT OUTER JOIN view_im_order_with_sample o ON im.shop_order_no=o.shop_order_no
  WHERE im.shop_order_no='$shop_order_no'";

$rs=odbc_exec($conn_db, $gquery);

if(best_odbc_num_rows($rs)>0){


$header='<table class="table"><tr>
<td width=20%  style="text-align:center;">
			<img class="image-responsive" style="width:100px;  max-height: 100px;" src="images/logo_afl_01.png" />

</td>
<td  width=60% style="text-align:center; font-size:16px;">
<br/>
<h3>APEX FOOTWEAR LIMITED</h3>
<address style="font-size:10px;">House No. 06, Road No. 137, Block SE(D), Gulshan-1<br/> Dhaka-1212, Bangladesh</address>
</td>
<td style="text-align:right" width=20%></td></tr></table>
<hr style="margin-top:-20px;"/> ';




$table = '<meta Content-Type: text/html; charset=utf-8> ';
$table.='<br/><h4 align=center >INSPECTION CERTIFICATE</h4> ';
$table .='<br><h5 style=" padding:5px;" align=center><strong>ORDER DETAILS<strong></h5>

<table class="table table-bordered"  autosize="1">
	<tr>
		<th style="height:25px" width=20%>Report No.</th><td width=30%> '.odbc_result($rs, "report_no").'</td>
		<th style="height:25px" width=25%>Last Name</th><td width=35%> '.odbc_result($rs, "last").'</td>
	</tr>
	<tr>
		<th style="height:25px">Inspection Date</th><td> '.date("d M,Y",strtotime(odbc_result($rs, "insp_date"))).'</td>
		<th >Customer Article/Style</th><td> '.odbc_result($rs, "cust_item_no").'</td>
	</tr><tr>
		<th style="height:25px">Customer Name</th><td> '.odbc_result($rs, "cust_name").'</td>
		<th >Shop order Quantity</th><td> '.odbc_result($rs, "totalqty").'</td>
	</tr><tr>
		<th style="height:25px">Shop order</th><td> '.odbc_result($rs, "shop_order_no").'</td>
		<th>PD/RD Date</th><td> '.date("d M,Y",strtotime(odbc_result($rs, "pd_date"))).'</td>
	</tr><tr>
		<th style="height:25px">Color</th><td> '.odbc_result($rs, "upper_leather_1").'</td>
		<th>Inspected Qnty</th><td> '.odbc_result($rs, "insp_qty").'</td>
	</tr><tr>
		<th style="height:25px">CD Date</th><td> '.date("d M,Y",strtotime(odbc_result($rs, "cd_date"))).'</td>
		<th>Inspection Result</th><td> '.odbc_result($rs, "insp_result").'</td>
	</tr><tr>
		<th style="height:25px">Upper Detail</th><td> '.odbc_result($rs, "upper_leather_1").'</td>
		<th>Apex Salse Part</th><td> '.odbc_result($rs, "apex_sales_part").'</td>
	</tr><tr>
		<th style="height:25px">Lining Detail</th><td> '.odbc_result($rs, "lining").'</td>
		<th>Inspection Stage</th><td> '.odbc_result($rs, "insp_no").'</td>
	</tr>
</table> ';


$table .='<br><h5 style=" padding:5px;" align=center><strong>INSPECTION DETAILS<strong></h5> ';

$table.='<table class="table table-bordered">
	<tr>
		<th style="text-align: center; vertical-align: middle;">AQL</th>
		<th style="text-align: center; vertical-align: middle;">Cretical</th>
		<th style="text-align: center; vertical-align: middle;">Major</th>
		<th style="text-align: center; vertical-align: middle;">Minor</th>
		</tr>
		<tr>
		<td  style="text-align: center; vertical-align: middle;"> '.odbc_result($rs, "aql").'</td>
		<td  style="text-align: center; vertical-align: middle;"> '.odbc_result($rs, "aql_critical").'</td>
		<td  style="text-align: center; vertical-align: middle;"> '.odbc_result($rs, "aql_major").'</td>
		<td  style="text-align: center; vertical-align: middle;"> '.odbc_result($rs, "aql_minor").'</td>
	</tr>

</table> ';



$table.='<table class="table table-bordered" text-align=center>
	<tr  style="background-color:#cdc">
		<th style="text-align: center; vertical-align: middle;">Checking Area</th>
		<th style="text-align: center; vertical-align: middle;">Cretical</th>
		<th style="text-align: center; vertical-align: middle;">Major</th>
		<th style="text-align: center; vertical-align: middle;">Minor</th>
		</tr> ';
 $insp_id=odbc_result($rs, "insp_id");
		 $sql="SELECT * from tbl_ins_details WHERE insp_id=$insp_id order by area";
$r=odbc_exec($conn_db, $sql);
$pre_area="";

	while (odbc_fetch_row($r)) {
		$area=odbc_result($r, "area");
		if($pre_area=="" || $pre_area!=$area)
			$table.='<tr style="background-color:#cdc"><th colspan=4> '.$area.'</th></tr> ';

			$table.='<tr style="padding:3px;">
						<td style="height:30px" > '.odbc_result($r, "checking_area").'</td>
						<td style="text-align: center; vertical-align: middle;"> '.odbc_result($r, "critical").'</td>
						<td style="text-align: center; vertical-align: middle;"> '.odbc_result($r, "major").'</td>
						<td style="text-align: center; vertical-align: middle;"> '.odbc_result($r, "minor").'</td>
					</tr> ';

		$pre_area=$area;
	}

	$table.='<tr>
		<th>Total</th>
		<th style="text-align: center; vertical-align: middle;"> '.odbc_result($rs, "rslt_critical").'</td>
		<th style="text-align: center; vertical-align: middle;"> '.odbc_result($rs, "rslt_major").'</td>
		<th style="text-align: center; vertical-align: middle;"> '.odbc_result($rs, "rslt_minor").'</td>
	</tr> ';
		

$table.='</table> ';

$table.='<h5><strong>REMARKS</strong></h5> ';

$table.='<div style="border:1px solid #cdc; padding:10px;"> '.odbc_result($rs, "insp_remarks").'</div> ';

require_once 'mpdf_helper.php';

$html = $table;
$filename = $shop_order_no;
$footer='<table width=100%><tr>
<td  width=35%>'.odbc_result($rs, "qc_name").'<br/><i style="border-top: 1px dotted #000;">QC Name & Signature</i></td>
<td width=30%></td>
<td style="text-align:right;"  width=35%><i style="border-top: 1px dotted #000;">Authorized Name & Signature</i></td>
</tr></table> ';

$footer.="<div align='center' style='font-size:10px;'>Page {PAGENO} of {nbpg}</div><div align:'right' style='font-size:8px;'>Print:".date("Y-m-d H i s")."</div>";
$m_top=30; // TOP margin for header part add;
$css="";

$stylesheet = file_get_contents('css/bootstrap.css');

pdf_create_ins_certificate ( $html, $filename,"P", "P", $header,$footer,$m_top,$stylesheet );

//echo $header.$table. $footer;

}else{
	echo "NO DATA FOUND";
}

function pdf_create_ins_certificate($html, $filename, $stream = FALSE,$orientation='P',$header, $footer, $m_top=20,$stylesheet="")
{
	
    require_once('mpdf/mpdf.php');
    
   
    //$mpdf = new mPDF('utf-8');
    
    $mpdf=new mPDF();
    $mpdf->useAdobeCJK=true;
    $mpdf->SetAutoFont(AUTOFONT_ALL);
   
    $mpdf->SetHTMLHeader($header);
    
    $mpdf->SetHTMLFooter($footer);
    
    
     $mpdf->AddPage($orientation, // L - landscape, P - portrait
            '', '', '', '',
            10, // margin_left
            10, // margin right
            $m_top, // margin top
            12, // margin bottom
            5, // margin header
            5); // margin footer */

    $mpdf->SetAutoFont(AUTOFONT_ALL);

   $mpdf->allow_charset_conversion = true;
   $mpdf->charset_in = 'iso-8859-4';
    // LOAD a stylesheet
   $mpdf->WriteHTML($stylesheet,1); // The parameter 1 tells that this is css/style only and no body/html/text
   $mpdf->WriteHTML($html,2);
   $mpdf->Output('./temp/' . $filename . '.pdf', 'F');
   print "<embed src='./temp/" . $filename . ".pdf' height=600px width=100%>";

}


