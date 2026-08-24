
<?php

/* Show  C_MANUF_INFO1_TAB*/


if(isset($_GET['PART_NO']) && isset($_GET['RIVISION']) && isset($_GET['ALTERNATIVE_NO']) && $_GET['TOKEN']=='Product_structure'){

include('admin/connection.php');

odbc_exec($conn_db,"DELETE FROM [tbl_product_structure_ifs]");

$PART_NO=$_GET['PART_NO'];
$RIVISION=$_GET['RIVISION'];
$ALTERNATIVE_NO=$_GET['ALTERNATIVE_NO'];

$sql="SELECT ROWNUM,PART_NO,ENG_CHG_LEVEL,ALTERNATIVE_NO,LINE_ITEM_NO, CONSUMPTION_ITEM,COMPONENT_PART,
IFSAPP.INVENTORY_PART_API.Get_Description(Contract,COMPONENT_PART) COMPONENT_DESC,
PRINT_UNIT, QTY_PER_ASSEMBLY,CREATE_DATE, LAST_ACTIVITY_DATE from IFSAPP.PROD_STRUCTURE 
";

// PART_NO='$PART_NO' AND ENG_CHG_LEVEL='$RIVISION' AND ALTERNATIVE_NO='$ALTERNATIVE_NO'
$ins_val='';
$result=odbc_exec($conn_ifs,$sql);
	
	echo '<table class="table table-bordered table-condensed" contenteditable="true">
			<thead>
				<tr>';
		$num_field= odbc_num_fields($result);
			for($i=1;$i<=$num_field;$i++){
				echo '<th>'. str_replace("_","",odbc_field_name($result, $i)) . '</th>';
			}
	echo'		</tr>
			</thead>
			<tbody>
	';
	
	while(odbc_fetch_row($result)){
		
/* 		echo '<tr>';
		$ins_val='(';
		
		
		for($i=1;$i<=$num_field;$i++){
				echo '<td>'. odbc_result($result, $i) . '</td>';
				
				$ins_val.=odbc_result($result, $i) . ', ';
			}
			
		$ins_val= RTRIM($ins_val,", ");
		$ins_val.= ")";
		echo '</tr>'; */
		
		$ROWNUM= odbc_result($result, 'ROWNUM');
		$PART_NO= odbc_result($result, 'PART_NO');
		$ENG_CHG_LEVEL= odbc_result($result, 'ENG_CHG_LEVEL');
		$ALTERNATIVE_NO= odbc_result($result, 'ALTERNATIVE_NO');
		$LINE_ITEM_NO= odbc_result($result, 'LINE_ITEM_NO');
		$CONSUMPTION_ITEM= odbc_result($result, 'CONSUMPTION_ITEM');
		$COMPONENT_PART= odbc_result($result, 'COMPONENT_PART');
		$COMPONENT_DESC= odbc_result($result, 'COMPONENT_DESC');
		$PRINT_UNIT= odbc_result($result, 'PRINT_UNIT');
		$QTY_PER_ASSEMBLY= odbc_result($result, 'QTY_PER_ASSEMBLY');
		$CREATE_DATE= odbc_result($result, 'CREATE_DATE');
	
	$SQL="INSERT INTO [tbl_product_structure_ifs]
           ([sl]
           ,[APEX_SALES_PART]
           ,[RIVISION]
           ,[ALTERNATIVENO]
           ,[LINEITEMNO]
           ,[CONSUMPTIONITEM]
           ,[MATERIAL]
           ,[MATERIALDESC]
           ,[UOM]
           ,[QUANTITY]
           ,[CREATEDATE])
		
		VALUES(
			$ROWNUM
		   ,'$PART_NO'
		   ,'$ENG_CHG_LEVEL'
		   ,'$ALTERNATIVE_NO'
		   ,$LINE_ITEM_NO
		   ,'$CONSUMPTION_ITEM'
		   ,'$COMPONENT_PART'
		   ,'$COMPONENT_DESC'
		   ,'$PRINT_UNIT'
		   ,$QTY_PER_ASSEMBLY
		   ,'$CREATE_DATE'
		   
		) ";
	
	
	odbc_exec($conn_db,$SQL);
		
		
	}
	
	echo '</tbody></table>';

}
?>	

<!DOCTYPE html>
<html lang="en">

<link href="css/bootstrap.css" rel="stylesheet">
<div class="container-fluid">
<div class="nav nav-bar">
<div id="timer">abid</div>
<a href="#">abid</a>
</div>


</div>

<div class="hero-unit">
</div>


<script src="js/bootstrap.js"></script>
<script type="text/javascript" src="js/jquery.js"></script>

<script type="text/javascript">



$(function(){
	
	function datee() {
    var now = new Date(),
        now = now.getHours()+':'+now.getMinutes()+':'+now.getSeconds();
    $('#timer').html(now);
}

	
	$('body').on('click','.nav-bar', function(){
		
		$.ajax({
			data:{PART_NO:'WU54-04103',RIVISION:'1',ALTERNATIVE_NO:'*',TOKEN:'Product_structure'},
			beforeSend: function(){
					
						setInterval(function(){
						datee()	
						},100)
			},				
			
			success: function(result){
				$('.hero-unit').html(result);
				
			}
		});
		
		
	});
	

	
});
</script>

 
</html>