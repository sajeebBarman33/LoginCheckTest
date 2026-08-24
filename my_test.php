<?php
	if(isset($_POST['source'])){
		
		require('admin/connection.php');
		$SQL="SELECT * FROM tbl_order";
		echo  odbc_result_all(odbc_exec($conn_db,$SQL));
		
		exit;
	}
?>

<!DOCTYPE html>

<html>
	<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
	
	<a href="#" id="test">Test Link</a>

	<div id="dialog-form" style="display:none;">
		<span class="msg"></span>
	</div>

</html>

<script type="text/javascript" src="js/jquery.js"></script>
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>

<script  type="text/javascript">

function search_helper(source,condition,result,destination){
	$(function(){
		$("#dialog-form").dialog({
					height: 360,
					width: 500,
					modal: true,
					title:"something",
					open: function(){
						$.ajax({
							url:'my_test.php',
							type:"POST",
							data:{source:source,condition:condition,result:result},
							beforeSend: function(){
								$('.msg').html("Loading.....");
							},
							success:function(result){
								$('.msg').html(result);
							}
						});
					}		
		});
	});
}

$(function(){
	$('#test').on('click',function(){
		var source,condition,result,destination;
		source='<?php echo base64_encode("tbl_order");?>';
		
		search_helper(source,condition,result,destination);
		
	});
});



</script>


