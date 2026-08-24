<?php

if(isset($_GET['token']) && $_GET['token']=='article_group_check' && isset($_GET['article']) && isset($_GET['current_season'])){
	$s=$_GET["current_season"];

	
	$season=substr($s,0,2);
	$season_year=substr($s,2,2);

	$apex_sales_part=$_GET['article'];
	
	$checkSeason= new SeasonCheck();
		$checkSeason->check_season($season,$season_year,$apex_sales_part);


exit;
}
?>


<!DOCTYPE html>
<html>
<script type="text/javascript" src="js/jquery.js"></script>

<?php

Class SeasonCheck{



function SeekRecord($Table,$Condition)
{


	$conn_db=odbc_connect("odbc_afldb", "sa", "admin@123");


	if(isset($Table)){
		if(isset($Condition)){
			$query="SELECT * FROM $Table WHERE $Condition";
		}else{
		$query="SELECT * FROM $Table";
		}
		
		$result=odbc_exec($conn_db,$query);
		$num= odbc_num_rows($result);
		if($num>0){
			return true;
		}else{
			return false;
		}
	}
}
function check_season($season,$season_year,$apex_sales_part){
	
  $season_seq="1";
  if($season=="AW")
    $season_seq="2";

  $season_as_number=$season_year.$season_seq;

	
 	$p=substr($apex_sales_part,0,1);
  	$a=substr($apex_sales_part,3,6);

  $past=$p."_".$a;


  $season_seq="1";
  if($season=="AW")
    $season_seq="2";

  $season_as_number=$season_year.$season_seq;

  $p=substr($apex_sales_part,0,1);
  $a=substr($apex_sales_part,3,6);

  $past=$p."_".$a;

	//echo $season."----".$season_year."----".$apex_sales_part."----".$part;

  /*  if($this->SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND season='$season' AND season_year='$season_year' ")==True){
      echo "GROUP 1";

    }elseif($this->SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True ){
      echo "GROUP 3";
    }elseif($this->SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True || $this->SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, season_year)+case when season='AW' then '2' else '1' end) as int)<$season_as_number)")==True){
      echo "GROUP 2";
    }else{
    	echo "milena";
    }
*/



   if($this->SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True ){
      echo "GROUP 3";
    }elseif($this->SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND( cast((CONVERT(nvarchar, o.ord_season_year)+case when o.ord_season='AW' then '2' else '1' end) as int)<$season_as_number)")==True || $this->SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part'  AND( cast((CONVERT(nvarchar, season_year)+case when season='AW' then '2' else '1' end) as int)<$season_as_number)")==True){
      echo "GROUP 2";
    }else{
    	 echo "GROUP 1";
    }
	
}

}

$conn_db=odbc_connect("odbc_afldb", "sa", "admin@123");
	//	$chk_season= new season_check();

 $query="SELECT  last, apex_sales_part, group_no, season_year, season from view_sample_all where season='SS' and season_year=20
  and isnull(group_no,'')='GROUP 2'
 group by last, apex_sales_part, group_no, season_year, season
  order by last, apex_sales_part";

$r=odbc_exec($conn_db,$query);

//<td>Sample Order No</td>
//		<td>Last</td>

//<td>Entry Date</td>
		

echo '<button type="button" id="chk_btn">Check</button><table>
	<tr>
		<td>Apex Sales Part</td>
		
		<td>Existing Group</td>
		<td>Season</td>
		<td>Season Year</td>
		<td>Suggest Group</td>
	</tr>
';
while(odbc_fetch_row($r)){
	//$ac=$chk_season->check_season(odbc_result($r,"season"), odbc_result($r,"season_year"),odbc_result($r,"apex_sales_part"));
	
	//<td>'.odbc_result($r,"sample_order_no").'</td>
	//<td>'.odbc_result($r,"last").'</td>
	//<td>'.odbc_result($r,"entry_date").'</td>
	
	echo '<tr class="row">
	
	<td class="apex_sales_part">'.odbc_result($r,"apex_sales_part").'</td>
	
	<td class="group_no">'.odbc_result($r,"group_no").'</td>
	<td>'.odbc_result($r,"season").'</td>
	<td>'.odbc_result($r,"season_year").'</td>
	<td class="ajax_result"></td>
	</tr>';
	
}
echo '</table>';

?>
<script>

$("document").ready(function(){

	$("body").on("click","#chk_btn",function(){

	$(".apex_sales_part").each(function(i){
		setInterval(call_dealy($(this)),5000);
	})


	
	function call_dealy($this){

			var article=$this.html().trim();
		
		var r=$this;
		var pg=$this.closest("tr").find(".group_no").html().trim();
		$.ajax({
				url:"season_check.php",
				type:"GET",
				data:{token:"article_group_check",article:article, current_season:"SS20"},
				success:function(result){
					var x= $.trim(result);
					if(x==pg){
						r.closest("tr").remove();
					}else{
					r.closest("tr").find(".ajax_result").html(x);
					}
				}
				
			})
	}

	})
	
})

</script>

</html>
