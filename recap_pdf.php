

<style>
table {
    border-collapse: collapse;
}

table, td, th {
    border: 1px solid black;
}
</style>

<?php
include "admin/connection.php";

  
	 $season = $_POST ['ord_season'];
	 $season_year = $_POST ['ord_season_year'];
	 $apex_sales_part = $_POST ['apex_sales_part'];
	 $last = $_POST ['last'];
	 $referance_no = $_POST['referance_no'];
	 $cust_name = $_POST['cust_name'];
	// $group_no = $_POST ["group_no"];
	// $user=$_POST["user_id"];
	
	$condition = "";
	 if ($apex_sales_part != "")
	 	$condition .= " AND r.apex_sales_part='$apex_sales_part'";

	 if($season !=" " && $season_year !="")
	 $condition .= " AND r.season='$season' AND r.season_year= $season_year";
	
     if ($last != "")
	 	$condition .= " AND r.last='$last'";
	
	 if ($referance_no != "")
	 	$condition .= " AND r.referance_no like '$referance_no%'";
	
	 if ($cust_name != "")
		$condition .= " AND r.cust_name='$cust_name'";
	


//$sql="SELECT  r.apex_sales_part, r.last, count(r.last) rows FROM tbl_recap r  where r.recap_status='Active' $condition group by r.apex_sales_part, r.last order by r.last, r.apex_sales_part ";
$sql="SELECT  r.apex_sales_part,v.[LEATHER-1], r.last,r.referance_no FROM tbl_recap r ,tbl_bom_master m,view_bom_material_pivot  v   where  r.bom_no=m.bom_no and  v.bom_no=m.bom_no and  r.recap_status='Active' $condition";
$rs=odbc_exec($conn_gsdb, $sql);
$part_chk='';
$table='';

$header='<table width=100%><tr><td width=20%  style="text-align:center;"><img class="image-responsive" style="width:100px;  max-height: 100px;" src="images/logo_afl_01.jpg" /><br/><span style="font-size:8px;">Apex Footwear Limited</span><br/>
<span style="font-size:8px;">Email: marketing@apexfootwearltd.com</span></td><td  width=60% style="text-align:center; font-size:16px;"><h3>SAMPLE RECAP </h3></td><td style="text-align:right">DATE :'. date('d-m-Y').'</td></tr></table>';

$table = '<meta Content-Type: text/html; charset=utf-8>';
	$table.= '<table style="font-size:8px; width:1200px; border-collapse: collapse;" id="bom_with_price_dtls">';
$i=0;
while (odbc_fetch_row($rs)) {
$i++;
	$article=odbc_result($rs,"apex_sales_part");

    $srf = odbc_result($rs,"referance_no");

 //  echo $srf;
 //  echo $article;
//   $img = $article;
    $leather = odbc_result($rs,"LEATHER-1");
   $img =$article.'_'.$leather;

 //   echo trim($img);
	$last=odbc_result($rs,"last");
   // echo $last;
  //  $rows=odbc_result($rs, "rows")+2;
    $rows =3;

	$margerows=$rows;
	if($margerows<6)
		$margerows=6;

	$table.= '  
				<tr>
				<th rowspan="'.$rows.'" style=" border: 1px solid black;">'.$i.'</th>
              
                
                 <th rowspan="'.$rows.'" style=" border: 1px solid black;"><img class="image-responsive" style="width:150px; max-height: 150px;" src="recap_images/'.$img.'.jpg" /></th>
 				<th style=" font-size:10px; border: 1px solid black;">ARTICLE :</th><th colspan="4" style=" font-size:10px; text-align:left; border: 1px solid black;  text-align:center;">'.$article.'</td>
                
                 <th style=" font-size:10px; border: 1px solid black;">LAST :</th><th colspan="4" style=" font-size:10px; text-align:left; border: 1px solid black;  text-align:center;">'.$last.'</td>
                 <th style=" font-size:10px; border: 1px solid black;">SRF :</th><th colspan="4" style=" font-size:10px; text-align:left; border: 1px solid black;  text-align:center;">'.$srf.'</td>
                
                </tr>';
		
             //   echo '<img class="image-responsive" style="width:150px; max-height: 150px;" src="article_image/'.$img.'.jpg" />';
		$table.= '<tr>		
                     
					<th style=" border: 1px solid black;">SOLE</th>
					<th style=" border: 1px solid black;">UPPER 1</th>
					<th style=" border: 1px solid black;">UPPER 2</th>
					<th style=" border: 1px solid black;">UPPER 3</th>
					<th style=" border: 1px solid black;">UPPER 4</th>
					<th style=" border: 1px solid black;">UPPER 5</th>
					<th style=" border: 1px solid black;">UPPER 6</th>
					<th style=" border: 1px solid black;">LINING 1</th>
					<th style=" border: 1px solid black;">LINING 2</th>
					<th style=" border: 1px solid black;">SOCKS/MATERIAL</th>
					<th style=" border: 1px solid black;">SIZE</th>
					
					<th style=" border: 1px solid black;">ETD</th>
					<th style=" border: 1px solid black;">QTY</th>
					<th style=" border: 1px solid black;">PRICE</th>
					<th style=" border: 1px solid black;">REMARKS</th>
					
				</tr>
			
			
			';
		

	$query="SELECT r.apex_sales_part, r.last, r.size, r.pair, r.price, r.request_date, 
				v.[LEATHER-1],v.[LEATHER-2],v.[LEATHER-3],v.[LEATHER-4],v.[LEATHER-5],v.[LEATHER-6],v.[LINING-1],v.[LINING-2],v.[OUT SOLE],case when v.[SOCKS MATERIAL 1] IS null then  v.[SOCKS MATERIAL(PRE-ATTACHED)] 
				else v.[SOCKS MATERIAL 1] end [SOCKS]
			FROM tbl_recap r inner join tbl_bom_master m on r.bom_no=m.bom_no
			inner join view_bom_material_pivot  v on v.bom_no=m.bom_no 
			WHERE r.apex_sales_part='$article' AND r.last='$last' and r.referance_no='$srf' and r.recap_status='Active' $condition	
			order by  r.last,r.apex_sales_part";

	$r=odbc_exec($conn_gsdb, $query);

	while (odbc_fetch_row($r)) {

		$APEX_SALES_PART=odbc_result($r,1);

		$table.= '<tr>';
			if($part_chk!=$APEX_SALES_PART){
				//$table.= '	<td rowspan='.$rows.'><img class="image-responsive" style="width:150px; height:auto;" 
				//src="article_image/'.$APEX_SALES_PART.'.jpg" /></td>';
				$part_chk=$APEX_SALES_PART;
			}
			$table.='<td style=" border: 1px solid black;  text-align:center;" >'.odbc_result($r,"OUT SOLE").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LEATHER-1").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LEATHER-2").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LEATHER-3").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LEATHER-4").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LEATHER-5").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LEATHER-6").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LINING-1").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"LINING-2").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"SOCKS").'</td>
					<td style=" border: 1px solid black; text-align:center; ">'.odbc_result($r,"size").'</td>
					
					<td style=" border: 1px solid black;"></td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"pair").'</td>
					<td style=" border: 1px solid black;  text-align:center;">'.odbc_result($r,"price").'</td>
					<td style=" border: 1px solid black;"></td>
					';
			
			$table.= '		
				</tr>
			';
		
	}

}

$table.='</table>';

require_once 'mpdf_helper.php';

$html = $table;
$filename = "Fair Sample Recap";

$footer="<div align='center' style='font-size:10px;'><b>Page {PAGENO} of {nbpg}</b></div>";
$m_top=25; // TOP margin for header part add;
pdf_create ( $html, $filename,"L", "L", $header,$footer,$m_top );

//echo $table;



