<?php

//include("home.php");
if(isset($_POST["pi_Submit"])){
	$cust_name = $_POST["cust_name"];
	$bank_name = $_POST["bank_name"];
	
}
function pi_search(){
?>


<form method="POST" action="pi_pdf.php" target="_blank">





	
		<div class="main-area">


			
		<div class="table-content">
		
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>PI Genarate</h4>
			</div>
		</div>		
		<div class="container-fluid">
    
		<div class="row-fluid">
		  
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>PI  PDF</h5>
					</div>
			
					<div class="padded">	


	                 <div class="form-group">
	                 	<label>Customer</label>
	                 	
						 <select name="cust_name" class="form-control" required>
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
	                 <div class="form-group">
	                 	<label>Bank Name</label>
	                 	<select name="bank_name" class="form-control" required>
							<option></option>
							<?php
	include ('admin/connection.php');
	
	$sql = "SELECT distinct bank_name FROM [tbl_bank_info] ORDER BY bank_name";
	
	$rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	while ( odbc_fetch_row ( $rs ) ) {
		$bank = odbc_result ( $rs, "bank_name" );
		
		echo '<option value="' . $bank . '">' . $bank . '</option>';
	}
	?>
						</select>
	                 </div>
					 <tabel>
						<tr><td><label>Order Season</label></td></tr>
	                 <tr><td><div class="form-group">
	                 	
	                 	<select  name="ord_season" >
	                 		<option value=""></option>
	                 		<option value="AW">AW</option>
                            <option value="SS">SS</option>
	                 	</select> 

	                  
                    
                   	
                    </td><td>
	                 <select name="ord_season_year" >
	                 	    <option value=""></option>
	                 		<option value="22">22</option>
	                 		<option value="21">21</option>
	                 		 <option value="23">23</option>
	                 		<option value="24">24</option>                          	         <option value="20">20</option>
                            <option value="19">19</option>
	                 		<option value="18">18</option>
                            <option value="17">17</option>
	                 	</select>
	                 

	                 </div>
					 </td></tr>
	                 </tabel>
                
	                

	                 
	                 <div class="form-group">
	                 	<input type="submit" name="pi_Submit"  >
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