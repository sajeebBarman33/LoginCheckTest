<?php

if(isset($_GET['token']) && $_GET['token']=='load_material_data'){


	
require('admin/connection.php');
require('include/function_common.php');

$sql="delete from MATERIAL_LIST";

odbc_exec($conn_db,$sql);
	

 $ifsSQL="SELECT  IP.PART_NO, IP.DESCRIPTION, IP.UNIT_MEAS
    FROM ifsapp.inventory_part IP
	WHERE  CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND PART_STATUS='A'";

	$ifs_rs2=odbc_exec($conn_ifs,$ifsSQL);
	$total=best_odbc_num_rows($ifs_rs2);
	
$ifs_rs=odbc_exec($conn_ifs,$ifsSQL);

$i=1;
while(odbc_fetch_row($ifs_rs)){
echo $i;

	$PART_NO=str_replace ("'","",odbc_result($ifs_rs,"PART_NO"));
	$DESCRIPTION=str_replace ("'","", odbc_result($ifs_rs,"DESCRIPTION"));
    $UNIT_MEAS=odbc_result($ifs_rs,"UNIT_MEAS");
	
	$sql="INSERT INTO MATERIAL_LIST (PART_NO, DESCRIPTION, UNIT_MEAS) VALUES ('$PART_NO', '$DESCRIPTION', '$UNIT_MEAS')";

	odbc_exec($conn_db,$sql);

	/* $percent = intval(($i*100)/$total)."%";
	
			echo '<script language="javascript"> document.getElementById("progress").innerHTML="<div style=\"width:'.$percent.';height:20px;background-color:gray;\">&nbsp;</div>";';
		
				echo 'document.getElementById("information").innerHTML= " Inserting Part : '.$PART_NO.' ....";	</script>';
				
				if(usleep(1000)!=0)
				{
				echo "sleep failed script terminating"; 
				break;
				}
				
			flush();
			ob_flush();
	 */
$i++;
}

/* 

odbc_exec($conn_db,"DELETE FROM [tbl_product_structure_ifs]");


$sql="SELECT ROWNUM,PART_NO,ENG_CHG_LEVEL,ALTERNATIVE_NO,LINE_ITEM_NO, CONSUMPTION_ITEM,COMPONENT_PART,
IFSAPP.INVENTORY_PART_API.Get_Description(Contract,COMPONENT_PART) COMPONENT_DESC,
PRINT_UNIT, QTY_PER_ASSEMBLY,CREATE_DATE, LAST_ACTIVITY_DATE from IFSAPP.PROD_STRUCTURE 
";

$ins_val='';
$result=odbc_exec($conn_ifs,$sql);

	while(odbc_fetch_row($result)){
		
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
	 */
	echo 'Product structure & Material Update Completed at '.date('Y-m-d h:i:s');
exit;
}




?>




<html>
	<head>
		<link rel="stylesheet" href="compiled/flipclock.css">

		<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>

		<script src="compiled/flipclock.js"></script>
	</head>
	<body>
	<div class="clock" style="margin:2em;"></div>
	<div class="message"></div>

	<script type="text/javascript">
		var clock;
		
		$(document).ready(function() {
			var clock;
			var inv_data;

			clock = $('.clock').FlipClock({
		        clockFace: 'DailyCounter',
		        autoStart: false,
		        callbacks: {
		        	 
		        	stop: function() {
		        		
		        		clock.setTime(60*60*24);
		    			clock.setCountdown(true);
		    			
		        	
						$.ajax({
								data:{token:'load_material_data'},
								beforeSend:function(){
									$('.message').html('Loading data. Please wait.....');
									$('.clock').hide();
										},
								success: function(result){
	
									 invoice_data();
									 
										
									},
								complete: function(){
									$('.clock').show();
										clock.start();
									//setTimeout(load_material_data, 1000*60*60*24);
								}
								
							}); 
						
						
		
					}
		        }
		    });
				    
		    clock.setTime(5);
		    clock.setCountdown(true);
		    clock.start();
			
			function invoice_data(){
			$.ajax({
				url:"invoice_update.php",
				success:function(result){
					shipment_data();
					$('.message').html(result);
				}
			});
			}
			
			function shipment_data(){
			$.ajax({
				url:"shipment_data_reload.php",
				success:function(result){
					$('.message').html(result);
				}
			});
			}

		});
	</script>
	
	</body>
</html>







