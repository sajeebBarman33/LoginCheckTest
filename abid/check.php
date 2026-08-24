
<?php
include('../include/function_common.php');
include('../admin/connection.php');

$r=odbc_exec($conn_db, "select * from tbl_serial_manage");
$s_s=odbc_result($r, "season");
$s_y=odbc_result($r, "season_year");
echo $sy=$s_s.$s_y;

$sql="SELECT  * from view_sample_all where sample_order_no like '".$sy."%' and sample_order_no='AW19-183/4'

 order by sl desc";
$r=odbc_exec($conn_db, $sql);
echo '<table width=100%>';
while (odbc_fetch_row($r)) {
    $apex_sales_part=trim(odbc_result($r,"apex_sales_part"));
    $season=odbc_result($r,"season");
    $season_year=odbc_result($r,"season_year");
    $sample_order_no=odbc_result($r,"sample_order_no");

    $season1=substr($sample_order_no,0,2);
    $season_year1=substr($sample_order_no,2,2);
    $sl=odbc_result($r,"sl");


    $group_no="";

    $group_no=get_season_wise_article_group($apex_sales_part,$season1,$season_year1);


//    $q="UPDATE tbl_sample_info SET group_no='$group_no' where sl=$sl and sample_order_no='$sample_order_no'";

 //   odbc_exec($conn_db, $q);

//$os="UPDATE tbl_sample_info SET group_no='$group_no' where sample_order_no='$sample_order_no'";

//    odbc_exec($conn_db, $os);

if(odbc_result($r,"group_no")!=$group_no){
    echo '<tr>
    <td>'.odbc_result($r,"sl").'</td>
    <td>'.odbc_result($r,"sample_order_no").'</td>
    <td>'.odbc_result($r,"season").'</td>
    <td>'.odbc_result($r,"season_year").'</td>
    <td>'.odbc_result($r,"apex_sales_part").'</td>
    <td>'.odbc_result($r,"group_no").'</td>
    <td>'.$season1.'</td>
    <td>'.$season_year1.'</td>
    <td>'.$group_no.'</td>
    </tr>';

    $os="UPDATE tbl_sample_order SET group_no='$group_no' where sample_order_no='$sample_order_no'";

  odbc_exec($conn_db, $os);

   $os="UPDATE tbl_sample_info SET group_no='$group_no' where sample_order_no='$sample_order_no'";

  odbc_exec($conn_db, $os);
}


}
echo '</table>';




function get_season_wise_article_group($apex_sales_part,$season,$season_year ){

  //SS19-32/16    SS  19  WS-253R01       GROUP 1

  $s=$season.$season_year;
  $past=substr($apex_sales_part,0,6);
  if($apex_sales_part==""){
    return 'Please Entry Valid "Sales Part"';
    
  }
  
  
/*  
  if(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND ltrim(rtrim(o.apex_sales_part)) like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s') AND o.ord_season_year<=$season_year")==False){
      return "GROUP 1";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND ltrim(rtrim(o.apex_sales_part))='$apex_sales_part'  AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s') AND o.ord_season_year<=$season_year")==True ){
      return "GROUP 3";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND ltrim(rtrim(o.apex_sales_part)) like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s') AND o.ord_season_year<=$season_year")==True || SeekRecord("tbl_article_last"," ltrim(rtrim(apex_sales_part))='$apex_sales_part' AND (season+CONVERT(nvarchar, season_year)<>'$s') ")==True){
      return "GROUP 2";
    }else{
        return "";
    }
*/

      if((SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==false)){
      return "GROUP 1";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True ){
      return "GROUP 3";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True || SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND (season+CONVERT(nvarchar, season_year)<>'$s')")==True){
      return "GROUP 2";
    }else{
      return "";
    }
  
}

//include("../include/header.php");





exit;

/*

$q="SELECT * from tbl_order where order_id in(
29479,
29484,
29482,
29488,
29505,
29491,
29496,
29494,
29529,
29511,
29532,
29506,
29508,
29510,
29514,
29528,
29525,
29515,
29518,
29520,
29522,
29524,
29530,
29531,
29533,
29476,
25741,
25739,
25740,
25738,
28519,
28533,
28532)";

$r=odbc_exec($conn_db, $q);
while (odbc_fetch_row($r)) {
  $order_id=odbc_result($r,"order_id");
  $shop_order_no=odbc_result($r, "shop_order_no");
  $socode=encode_soCode($shop_order_no);
  echo $shop_order_no." -> ".$socode;
  $q1="UPDATE tbl_order SET SO_CODE ='$socode' where order_id=$order_id";
  odbc_exec($conn_db, $q1);

  $q2="UPDATE tbl_released_order_om SET SO_CODE ='$socode' where order_id=$order_id";
  odbc_exec($conn_db, $q2);

}

exit;
*/




?>
