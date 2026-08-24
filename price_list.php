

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

$conn_db=odbc_connect("odbc_afldb", "sa", "admin@123");




$sql=" SELECT  Last,article_p1 FROM [AW20_PRICE_LIST] group by  Last,article_p1 order by Last,article_p1 ";

$rs=odbc_exec($conn_db, $sql);
$part_chk='';
$table='';

while (odbc_fetch_row($rs)) {
	$Last=odbc_result($rs,"Last");
	$article_p1=odbc_result($rs,"article_p1");

	$sql_c="SELECT distinct article_p2 FROM [AW20_PRICE_LIST]
	 where Last='$Last' and article_p1='$article_p1' ";

  $rc=odbc_exec($conn_db, $sql_c);
 $columns = '';
 $cfield='';
  	while (odbc_fetch_row($rc)) {
  		 $val = odbc_result($rc, 'article_p2');
        $columns.= "[" . $val . "],";
        $cfield.="'".$val."',";
  	}

  	$columns = rtrim($columns, ",");
  	$cfield = rtrim($cfield, ",");

 $sql_d="SELECT [Outsole],[leather],[lining],[socks], $columns
 from (SELECT  [sl],[group],[Last],[article],[Outsole],[leather],[lining],[socks]
 ,[price],[costPrice],[article_p1],[article_p2]
 FROM [AW20_PRICE_LIST] where Last='$Last' and article_p1='$article_p1')as X
  PIVOT (sum(price) for article_p2 in ($columns)) as PVT
  GROUP BY [Outsole],[leather],[lining],[socks], $columns";

  $sql_d=trim($sql_d);

	$rss=odbc_exec($conn_db, $sql_d);
	$r=odbc_exec($conn_db, $sql_d);

	$fields = odbc_num_fields($rss);

	echo 'LAST NAME :'.$Last;
	echo 'LAST NAME :'.$article_p1;

	echo '<div class="table-responsive"><table class="table table-condensed table-hover table-heading table-datatable" id="datatable-2">
				<thead>
					<tr>';
    echo '';

    for ($x = 1; $x <= $fields; $x++) {

        echo '<th>' . odbc_field_name($r, $x) . '</th>';
    }
    echo '		</tr>
				</thead>
				<tbody>';

	while (odbc_fetch_row($r)) {

		 for ($x = 1; $x <= $fields; $x++) {

            echo '<td nowrap>' . odbc_result($r, $x) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
		


}

exit;

$header='<table width=100%><tr><td width=20%  style="text-align:center;"><img class="image-responsive" style="width:110px;  max-height: 100px;" src="images/logo_afl_01.jpg" /><br/><span style="font-size:8px;">Apex Footwear Limited</span><br/><span style="font-size:8px;">marketing@apexfootwearltd.com</span></td><td  width=80% style="text-align:center; font-size:16px;"><h3>SEASON '.$season.$season_year.' FAIR SAMPLE RECAP</h3></td></tr></table>';

$table = '<meta Content-Type: text/html; charset=utf-8>';
	$table.= '<table style="font-size:8px; width:1200px; border-collapse: collapse;" id="bom_with_price_dtls">';

while (odbc_fetch_row($rs)) {

	$article=odbc_result($rs,"apex_sales_part");
	$last=odbc_result($rs,"last");
	$rows=odbc_result($rs, "rows")+2;

	$margerows=$rows;
	if($margerows<6)
		$margerows=6;

	$table.= '
				<tr>
<th rowspan="'.$rows.'" style=" border: 1px solid black;"><img class="image-responsive" style="width:120px; max-height: 150px;" src="article_image/'.$article.'.jpg" /></th>
				<th style="text-align:left; font-size:10px; border: 1px solid black;">ARTICLE :</th><th colspan="10" style="text-align:left; font-size:10px; border: 1px solid black;" >'.$article.'</th>
				<th style=" font-size:10px; border: 1px solid black;">LAST : '.$last.'</th>
				
				</tr>';
		
	
		$table.= '<tr>		
					<th style=" border: 1px solid black;">SOLE</th>
					<th style=" border: 1px solid black;">UPPER1</th>
					<th style=" border: 1px solid black;">UPPER2</th>
					<th style=" border: 1px solid black;">UPPER3</th>
					<th style=" border: 1px solid black;">LINING</th>
					<th style=" border: 1px solid black;">SOCKS</th>
					<th style=" border: 1px solid black;  width:30px;">SIZE</th>
					<th style=" border: 1px solid black;">SRD</th>
					<th style=" border:k 1px solid black;">ETD</th>
					<th style=" border: 1px solid black;  width:30px;">QTY</th>
					<th style=" border: 1px solid black;  width:30px;">PRICE</th>
					<th style=" border: 1px solid black; width:170px;">REMARKS</th>
					
				</tr>
			
			
			';
		

$query="SELECT r.apex_sales_part, r.last, r.size, r.pair, r.price, r.request_date, 
				v.[LEATHER-1],v.[LEATHER-2],v.[LEATHER-3],v.[LINING-1],v.[OUT SOLE], v.[SOCKS MATERIAL 1] [SOCKS]
			FROM tbl_recap r inner join tbl_bom_master m on r.bom_no=m.bom_no
			inner join view_bom_material_pivot  v on v.bom_no=m.bom_no 
			WHERE r.apex_sales_part='$article' AND r.last='$last' AND r.recap_status='Active' $condition	
			order by  r.last,r.apex_sales_part";

	$r=odbc_exec($conn_db, $query);

	while (odbc_fetch_row($r)) {

		$APEX_SALES_PART=odbc_result($r,1);

		$table.= '<tr>';
			if($part_chk!=$APEX_SALES_PART){
				//$table.= '	<td rowspan='.$rows.'><img class="image-responsive" style="width:150px; height:auto;" 
				//src="article_image/'.$APEX_SALES_PART.'.jpg" /></td>';
				$part_chk=$APEX_SALES_PART;
			}
			$table.= '
					<td style=" border: 1px solid black;">'.odbc_result($r,"OUT SOLE").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"LEATHER-1").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"LEATHER-2").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"LEATHER-3").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"LINING-1").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"SOCKS").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"size").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"request_date").'</td>
					<td style=" border: 1px solid black;"></td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"pair").'</td>
					<td style=" border: 1px solid black;">'.odbc_result($r,"price").'</td>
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

$footer="<footer style='font-size:9px;'><i> Print By: ".$user." @ ". date('M d, Y [l] h:i:s A')."</i></footer><div align='center'><b>Page {PAGENO} of {nbpg}</b></div>";
$m_top=25; // TOP margin for header part add;
pdf_create ( $html, $filename,"L", "L", $header,$footer,$m_top );

//echo $table;

