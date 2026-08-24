

<style>
table {
  
}

table, td, th {
    border: 1px solid black;
}
</style>
<!--<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script> -->
<?php
include "admin/connection.php";

$season = $_REQUEST["ord_season"];
$season_year = $_REQUEST["ord_season_year"];
$apex_sales_part =$_REQUEST["article"];
$last = $_REQUEST["last"];
//echo"apex sales Part . $apex_sales_part. ";
//$gender ='MEN';
$serialNo=0;

	
	  $condition = "";
	  if($season !=" " && $season_year !="")
	  $condition .= " AND r.season='$season' AND r.season_year= $season_year";
	  if ($apex_sales_part != "")
	 	$condition .= " AND r.article='$apex_sales_part'";
      if ($last != "")
	 	$condition .= " AND r.last='$last'";
	
	// if ($gender != "")
	//	$condition .= " AND r.gender='$gender'";
	



$sql="SELECT  r.article, r.last, count(r.last) rows FROM tbl_fair_sample_recap r where r.status='Active' $condition   group by r.article, r.last order by r.last, r.article";

$rs=odbc_exec($conn_db, $sql);
$part_chk='';
$table='';

$header='<table width=100%><tr><td width=20%  style="text-align:center;"><img class="image-responsive" style="width:100px;  max-height: 100px;" src="images/logo_afl_01.jpg" /><br/><span style="font-size:8px;">Apex Footwear Limited</span><br/>
<span style="font-size:8px;">Email: marketing@apexfootwearltd.com</span></td><td  width=60% style="text-align:center; font-size:16px;"><h3>AW24 PRICE CATALOGUE</h3></td><td style="text-align:right">DATE :'. date('d-m-Y').'</td></tr></table>';

$table = '<meta Content-Type: text/html; charset=utf-8>';
	$table.= '<table style="font-size:8px; width:1200px; border-collapse: collapse;">';
$i=0;

while (odbc_fetch_row($rs)) {
$i++;

	$article=odbc_result($rs,"article");
    $article;
    $img = $article;
	$last=odbc_result($rs,"last"); 
   // $gender = 'WOMEN';	// echo $last;
    $rows=odbc_result($rs, "rows")+2;
	$margerows=$rows;
	if($margerows<6)
		$margerows=6;

        
	$table.= '<tr><td colspan="2" style=" font-style:bold;font-size:12px; border: 2px solid black; text-align:center;">LAST : '.$last.'</td></tr>
				<tr>
				<th rowspan="'.$rows.'" style=" border: 1px solid black;">'.$i.'</th>
                 <th rowspan="'.$rows.'" style=" border: 1px solid black;"><img class="image-responsive" style="width:150px; max-height: 150px;" src="catalog_images/'.$img.'.jpg" /></th>
 				<th style=" font-size:10px; border: 1px solid black; text-align:center;;">ARTICLE :</th><th colspan="1" style=" font-size:10px; text-align:center; border: 1px solid black;">'.$article.'</td>
                </tr>';
		$table.= '<tr>		
                     <th style=" border: 1px solid black;">SL</th>
					<th style=" border: 1px solid black;">SOLE</th>
					<th style=" border: 1px solid black;">UPPER 1</th>
					<th style=" border: 1px solid black;">UPPER 2</th>
					<th style=" border: 1px solid black;">LINING 1</th>
                    <th style=" border: 1px solid black;">LINING 2</th>
					<th style=" border: 1px solid black;">SOCKS</th>
					<th style=" border: 1px solid black;">FOB</th>
					<th style=" border: 1px solid black;">SRF</th>
					<th colspan="4" style=" border: 1px solid black;">REMARKS</th>
                    </tr>';


    $query = "Select * from tbl_fair_sample_recap r WHERE r.article='$article' AND r.last='$last' order by  r.last,r.article";

	$r=odbc_exec($conn_db, $query);

	while (odbc_fetch_row($r)) {
		$serialNo++;
		$article=odbc_result($r,"article");

		$table.= '<tr>';
			if($part_chk!=$article){
				
				$serialNo = 1;
				$part_chk=$article;
			}

			
			$table.='<td style=" border: 1px solid black; text-align:center;" >'.$serialNo.'</td>
                    <td style=" border: 1px solid black; text-align:center; " >'.odbc_result($r,"OUTSOLE").'</td>
					<td style=" border: 1px solid black; text-align:center;">'.odbc_result($r,"LEATHER_1").'</td>
					<td style=" border: 1px solid black; text-align:center;">'.odbc_result($r,"LEATHER_2").'</td>
					
					<td style=" border: 1px solid black; text-align:center;">'.odbc_result($r,"LINING_1").'</td>
                    <td style=" border: 1px solid black; text-align:center;">'.odbc_result($r,"LINING_2").'</td>
					<td style=" border: 1px solid black; text-align:center; ">'.odbc_result($r,"SOCKS_MATERIAL").'</td>
					<td style=" border: 1px solid black; text-align:center;">'.odbc_result($r,"fob").'</td>
					<td style=" border: 1px solid black; text-align:center;">'.odbc_result($r,"srf_no").'</td>
					<td  colspan="4" style="width: 70px; border: 1px solid black; text-align:left; ">'.odbc_result($r,"REMARKS").'</td>
                   
					';
			
			$table.= '	
           
				</tr>
			';
		
	}
	

}

$table.='</table>';

require_once 'mpdf_helper.php';

$html = $table;
$filename = "Fair Sample Price Catalog";

$footer="<div align='center' style='font-size:10px;'><b>Page {PAGENO} of {nbpg}</b></div>";
$m_top=25; // TOP margin for header part add;
pdf_create ( $html, $filename,"L", "L", $header,$footer,$m_top );
//echo $header;
//echo $table;
?>
<script>
//$(document).ready(function(){
	//new DataTable('#data_table', {
 //   info: false,
  //  ordering: false,
  //  paging: false
//});
//})

</script>



