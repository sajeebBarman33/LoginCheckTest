<?php
function production_planning_digitalization(){
	
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	
	<div class="container" style="margin-top:80px;">
	<h2>PRODUCTION PLANNING DIGITALIZATION</h2>
	<hr>
	<div class="card">
	<div>
	
	</div>
	<div class="card-body">
	<button type="button" class="btn" ><a href="http://192.168.11.106:9988/rework/reworklist" target="_blank">Pending Rework Report</a></button>
	
	<button type="button" class="btn" ><a href="http://192.168.11.106:9988/Cutting/CuttingBase" target="_blank">Cutting Base</a></button>
	</div>
	</div>
	</div>
<?php
}
?>