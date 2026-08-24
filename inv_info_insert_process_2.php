
<?php

/* Show  C_MANUF_INFO1_TAB*/

if(isset($_GET['TOKEN']) && $_GET['TOKEN']=='invoice_info'){
	include('admin/connection.php');
	date_default_timezone_get("Asia/Dhaka");
		echo date('Y-m-d H:s');
		
	 $sql_oms="select SHIPMENT_ID from IFS_SHIPMENT";
	 $rso=odbc_exec($conn_db,$sql_oms);
	 $array_oms=array();
		 while (odbc_fetch_row($rso)){
			 $array_oms[]=odbc_result($rso,"SHIPMENT_ID");
		 }
	 
	 $sql_ifs="SELECT  SH.SHIPMENT_ID From IFSAPP.SHIPMENT sh	where sh.STATE = 'Closed'";
	 $rsi=odbc_exec($conn_ifs ,$sql_ifs);
	 $array_ifs=array();
		 while (odbc_fetch_row($rsi)){
			 $array_ifs[]=odbc_result($rsi,"SHIPMENT_ID");
		 }
		 
	$result=array_diff($array_ifs,$array_oms);

	if(!empty($result)){
		$list='';
			foreach($result as $k=>$v){
				$list.=$v." ,";
			} 
		echo $list=rtrim($list,",");
		
	}
	 
}
?>	

<!DOCTYPE html>
<html lang="en">

<link href="css/bootstrap.css" rel="stylesheet">
<div class="container-fluid">
<div class="nav nav-bar">
<div id="timer"></div>
<div id="Result"></div>
<a href="#" class="btn "><button class="btn">Load Data</button></a>
</div>


</div>

<div class="hero-unit">
</div>

<script src="js/bootstrap.js"></script>
<script type="text/javascript" src="js/jquery.js"></script>

<script type="text/javascript">

$(function(){
	function datee() {
    var x=0;
	
	//var now = new Date();
    //    now = now.getHours()+':'+now.getMinutes()+':'+now.getSeconds();
	x++;
		$('#timer').html(x);
	
	}
	$('body').on('click','.nav-bar', function(){
		
			load_data();
		
	});	
	
	
	
		function load_data(){
		
			$.ajax({
				//url:"inv_info_insrt_process.php",
				//type:"get",
				data:{TOKEN:'invoice_info'},
				beforeSend:function(){
					$('#Result').html('loading.....');
					},
				success: function(result){

						$('#Result').html("Last Update Successfully completed at :"+result);
				},
				complete: function(){
					setTimeout(load_data, 1000*60*5);
				}
				
			});
		}
	

	
});
</script>

 
</html>