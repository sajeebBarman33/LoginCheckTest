<?php
//include("home.php");
if(isset($_POST["create_pi_list"])){
	$cust_name = $_POST["cust_name"];
	$ord_season = $_POST["ord_season"];
        $ord_season_year =  $_POST["ord_season_year"];
	
}
function create_pi(){
?>


<form method="POST" action="available_for_pi.php" target="_blank">

            <div class="main-area">
               <div class="table-content">
		
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>PI SEARCH</h4>
			</div>
		</div>		
		<div class="container-fluid">
    
		<div class="row-fluid">
		  
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>PI  LIST</h5>
					</div>
			
					<div class="padded">	


	                 <div class="form-group">
	                 	<label>Customer</label>
	                 	
						 <select name="cust_name" class="form-control">
							<option></option> 
							<?php
	include ('admin/connection.php');
	
	$sql2 = "SELECT distinct cust_name FROM [tbl_customer] ORDER BY cust_name";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	if (! $rs2) {
		exit ( "Error in SQL" . $rs2 );
	}
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$cust_name = odbc_result ( $rs2, "cust_name" );
		
		echo '<option value="' . $cust_name . '">' . $cust_name . '</option>';
	}
	?> 
						</select>
	                 </div>
	                 
					 <tabel>
						<tr><td><label>Order Season</label></td></tr>
	                 <tr><td><div class="form-group">
	                 	
	                 	<select  name="ord_season" required>
	                 		<option value=""></option>
	                 		<option value="AW">AW</option>
                            <option value="SS">SS</option>
	                 	</select> 

	                  
                    
                   	
                    </td><td>
	                 <select name="ord_season_year" required >
	                 	    <option value=""></option>
							<option value="21">21</option>
	                 		<option value="22">22</option>
	                 		<option value="23">23</option>
	                 		<option value="24">24</option> 
                            <option value="25">25</option>
                            <option value="26">26</option> 							
							
                            
	                 	</select>
	                 

	                 </div>
					 </td></tr>
	                 </tabel>
                
	                

	                 
	                 <div class="form-group">
	                 	<input type="submit" name="create_pi_list"  >
	                 </div>
						
					</div>
				</div>
			</div>
					</div>
				</div>
			</div>
		</div>
</form>
<?php
}
?>