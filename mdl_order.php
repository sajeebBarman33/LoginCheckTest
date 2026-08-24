


<?php
$conn_db=odbc_connect("odbc_afldb", "sa", "admin@123");
$file_name="MDL_SRF_PDF_".date("Y_M_d_h_i_A");

$condition ="";
$withand="";
$withwhere="";

$cus=0;

$gPREFISSO=$_GET["PREFISSO"];
$gNORDCLI=$_GET["NORDCLI"];
$gNRIGOCL=$_GET["NRIGOCL"];

  $gquery="	SELECT c.[PREFISSO]
      ,c.[NORDCLI]
      ,c.[NRIGOCL]
      ,[CLIFOR_CODCF]
      ,c.[RAGSOC]
      ,[LEG_INDIR]
      ,[LEG_CAP]
      ,c.[LOCALITA]
      ,c.[COD_INDIR]
      ,c.[INDIR_SPED]
      ,c.[CODART]
      ,[RESA]
      ,[DESCR_PAGAM]
      ,c.[CODVAL]
      ,c.[RIFARTCL]
      ,[PRZVEND]
      ,c.[QTORD]
      ,c.[NOTE]
      ,[DTCONSR]
      ,[CAMP_PREF]
      ,[CAMP_NORD]
      ,[CAMP_NRIG]
      ,c.[ART_SOTTOP]
      ,[TIMBR_FODERA]
      ,c.[MARCA_SOTTOP]
      ,[MARCA_SCATOLA]
      ,c.[RIFORDCLI]
      ,c.[CUSTOMER_ORDER]
  FROM [MDL_V_CUSTOMER_ORDER] c left outer join  MDL_V_SAMPLE_ORDER s ON 
  c.CAMP_PREF=s.PREFISSO AND c.CAMP_NORD=s.NORDCLI AND c.CAMP_NRIG=s.NRIGOCL 
  where c.PREFISSO='$gPREFISSO' AND c.NORDCLI=$gNORDCLI and c.NRIGOCL=$gNRIGOCL
   ";

$rs=odbc_exec($conn_db, $gquery);



$header='<table class="table"><tr>
<td width=20%  style="text-align:center;">
			<img class="image-responsive" style="width:100px;  max-height: 100px;" src="images/logo_afl_01.png" /><br/><span style="font-size:8px;">Apex Footwear Limited</span><br/>
</td>
<td  width=60% style="text-align:center; font-size:16px;"><h3>Customer Order '.odbc_result($rs,"CUSTOMER_ORDER").' </h3></td>
<td style="text-align:right">Date :'.date("d/m/Y").'</td></tr></table>';

$table = '<meta Content-Type: text/html; charset=utf-8>';

$table.='<table width=100% style="font-size:10px;">';
$table.='<tr>
			<td width=30%><strong><i>DELIVERY TERMS</i></strong></td><td width=30%><strong><i>DELIVERY DATE</i></strong></td ><td width=40%><strong><i>CUSTOMER</i></strong></td>
		</tr>';
$table.='<tr>
			<td>'.odbc_result($rs,"RESA").'</td><td>'.date("d/m/Y",strtotime(odbc_result($rs,"DTCONSR"))).'</td><td>'.odbc_result($rs,"RAGSOC").'<br>'.odbc_result($rs,"LEG_INDIR").'<br>'.odbc_result($rs,"LEG_CAP").'</td>
		</tr>';
$table.='<tr>
			<td><strong><i>TERMS OF PAYMENT</i></strong></td><td></td><td><strong><i>DESTINATION OF GOODS</i></strong></td>
		</tr>';


$table.='<tr>
			<td colspan=2>
			'.odbc_result($rs,"DESCR_PAGAM").'
				<table width=100%>
				<tr>
					<th><i>MDL ORDER#</i></th>
					<td>'. odbc_result($rs,"PREFISSO") .' '. round(odbc_result($rs,"NORDCLI")) .' / '. round(odbc_result($rs,"NRIGOCL")) .'</td>
					<th><i>SAMPLE ORDER#</i></th>
					<td>'. odbc_result($rs,"CAMP_PREF") .' '. round(odbc_result($rs,"CAMP_NORD")) .' / '. round(odbc_result($rs,"CAMP_NRIG")) .'</td>
				</tr>
				</table>
			</td><td>'.odbc_result($rs,"INDIR_SPED").'</td>
		</tr>';

$src="";
/*if(file_exists("article_image/".odbc_result($rs,"CODART")."jpg")){
$src="article_image/".odbc_result($rs,"CODART")."jpg";  
}else{
*/
$src="http://192.168.8.100/scheduler/article_test.php?token=get_image&apex_sales_part=".odbc_result($rs,"CODART");

/*}*/

$table.='</table>';

$table.='<table class="table " style="font-size:10px;">';
$table.='<tr>
          <td rowspan=2 width=20%><img src="'.$src.'" style="max-height:150px; width:auto;" ></td>
          <td width=80%>
            <table class="table table-bordered table-condensed">
              <tr>
                <th width=20%>ARTICLE</th>
                <th  width=30%>APEX ART. NUMBER</th>
                <th  width=29%>CUSTOMER ART.NUMBER</th>
                <th  width=7%>PAIRS</th>
                <th  width=7%>VAL</th>
                <th  width=7%>PRICE</th>
              </tr>
              <tr>
                <td>'.odbc_result($rs,"CODART").'</td>
                <td></td>
                <td>'.odbc_result($rs,"RIFARTCL").'</td>
                <td>'.odbc_result($rs,"QTORD").'</td>
                <td>'.odbc_result($rs,"CODVAL").'</td>
                <td>'.round(odbc_result($rs,"PRZVEND"),2).'</td>
              </tr>
            </table>
          </td>
        </tr>';
$table.='<tr>
          <td>
            <table class="table table-bordered table-condensed">';
$table.=      '<tr>';
          $CAMP_PREF=odbc_result($rs,"CAMP_PREF");
          $CAMP_NORD=round(odbc_result($rs,"CAMP_NORD"));
          $CAMP_NRIG=round(odbc_result($rs,"CAMP_NRIG"));

       $qry="SELECT ELEM_ING, CODART FROM MDL_V_CUSTOMER_ELEM_ORDER 
       WHERE PREFISSO='$CAMP_PREF' AND NORDCLI=$CAMP_NORD  AND NRIGOCL=$CAMP_NRIG order by id";
        $r=odbc_exec($conn_db, $qry);


        $i=0;
        while (odbc_fetch_row($r)) {
          if($i%2==0)
$table.=       '</tr><tr>';

$table.=       '<td><strong>'.odbc_result($r,"ELEM_ING").'</strong></td>
                <td>'.odbc_result($r,"CODART").'</td>';

              $i++;
        }
        if($i==0){
$table.=       '<td colspan=2><h1 style="background-color:red">Sample information is not available.</h1></td>';

        }

$table.=    '</tr>
            </table>
          </td>
        </tr>';
$table.='</table>';


$table.='<table class="table" style="font-size:10px;">';
$table.='<tr>
            <td width=15%><strong><u>SOCKS BRAND</u></strong></td>
            <td  width=25%>'.odbc_result($rs, "MARCA_SOTTOP").'</td>
            <td><strong><u>PICTOGRAM CODE AND LINING STAMPING</u></strong></td>
            <td>'.odbc_result($rs, "TIMBR_FODERA").'</td>
            
        </tr>';
$table.='</table>';

$table.='<table class="table" style="font-size:10px;">';
$table.='<tr>
            <td><strong><u>SHOE BOX BRAND :</u></strong> '.odbc_result($rs, "MARCA_SCATOLA").'</td> 
        </tr>';
$table.='<tr>
            <td><strong><u>REMARKS :</u></strong> '.odbc_result($rs, "NOTE").'</td> 
        </tr>';
$table.='</table>';

          $PREFISSO=odbc_result($rs,"PREFISSO");
          $NORDCLI=round(odbc_result($rs,"NORDCLI"));
          $NRIGOCL=round(odbc_result($rs,"NRIGOCL"));



 $qty_field="SELECT  distinct  [CODMIS],[QUANT] FROM [View_MDL_V_CUSTOMER_QUANT_ORDER]
  where PREFISSO='$PREFISSO' AND NORDCLI= $NORDCLI and NRIGOCL=$NRIGOCL";

  $rc=odbc_exec($conn_db, $qty_field);
$fields="";
$field="";
$col_head="";
$col_size_total_qty="";
while ( odbc_fetch_row($rc)) {
$CODMIS= odbc_result($rc, "CODMIS");
$QUANT= round(odbc_result($rc, "QUANT"));
if($QUANT==0){
  $QUANT="";
}
$col_head.="<th>".$CODMIS."</th>";
$col_size_total_qty.="<th>".$QUANT."</th>";
  $fields.="[".odbc_result($rc, "CODMIS")."],";
  $field.="'".odbc_result($rc, "CODMIS")."',";
}
 $fields=rtrim($fields,",");
$field=rtrim($field,",");



 $qry_assort_pack_total="SELECT distinct [PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL]
      ,[NCOLLI]
      ,[ID_PROGR]
      ,[TOT]
      ,[RIFID]
  FROM [MDL_V_CUSTOMER_IMBT_ORDER] where PREFISSO='$PREFISSO' AND NORDCLI= $NORDCLI and NRIGOCL=$NRIGOCL ORDER BY [ID_PROGR]";


  $rt=odbc_exec($conn_db, $qry_assort_pack_total);

$table.='<table class="table table-bordered" style="font-size:10px;">';

$table.='<tr>';
$table.='<td>REF ID</td>'.$col_head.'<td>CARTON</td><td>PAIR/CARTON</td><td>Total</td>';
$table.='</tr>';

 while (odbc_fetch_row($rt)) {
   
        $RIFID=odbc_result($rt,"RIFID");
        $ID_PROGR=round(odbc_result($rt,"ID_PROGR"));
        $total_carton=round(odbc_result($rt, "NCOLLI"));
        $total_qty=round(odbc_result($rt, "TOT"));
        $prsperqty=ceil($total_qty/$total_carton);
         
        $table.='<tr>';
        $table.='<td width=15%>'.$RIFID.'</td>';

        $qty_assort="SELECT $fields
                FROM
                (
                    SELECT [QUANT],[CODMIS]
                      FROM [View_MDL_V_CUSTOMER_IMBR_ORDER]
                    where PREFISSO='$PREFISSO' AND NORDCLI= $NORDCLI and NRIGOCL=$NRIGOCL AND ID_PROGR=$ID_PROGR

                ) as SourceTable
                PIVOT
                (
                    MAX(QUANT) FOR CODMIS in($fields)
                ) as PivotTable ";

          $rq=odbc_exec($conn_db, $qty_assort);

       $f=odbc_num_fields($rq);
         

                while (odbc_fetch_row($rq)) {
                  for($i=1;$i<=$f;$i++){
                    $qty=round(odbc_result($rq, $i));
                    if($qty==0){
                      $qty="";
                    }
                      $table.='<td  align="center">'.$qty.'</td>';
                    }
                  }
                

        $table.='<td  width=10%>'.$total_carton.'</td>';
        $table.='<td  width=10%>'.$prsperqty.'</td>';
        $table.='<td  width=10%>'.$total_qty.'</td>';
        $table.='</tr>';
 } // assort package loop
        
        $table.='<tr>';
        $table.='<td></td>'.$col_size_total_qty.'<td></td><td></td><td></td>';
        $table.='</tr>';

$table.='</table>';

require_once 'mpdf_helper.php';

$html = $table;
$filename = $file_name;

$footer="<div align='center' style='font-size:10px;'>Page {PAGENO} of {nbpg}</div><div align:'right' style='font-size:8px;'>Print:".date("Y-m-d H i s")."</div>";
$m_top=25; // TOP margin for header part add;
$css="";

$stylesheet = file_get_contents('css/bootstrap.css');
pdf_create ( $html, $filename,"P", "P", $header,$footer,$m_top,$stylesheet );

//echo $table;

