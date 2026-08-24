<?php
//include("home.php");
//include("admin/auth.php");

if(isset($_POST["searchArt"])){
	
	$apex_sales_part = $_POST["apex_sales_part"];
	$order_status = $_POST["order_status"];
	
}
function search_sales_part_wise_data(){
?>


	 <form method="POST" action="order_of_sales_part.php" target="_blank">



	<div class="sidebar">

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
			
		</ul>

	</div>

	
		<div class="main-area">


			
		<div class="table-content">
		
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Sales Part Order History</h4>
			</div>
		</div>		
		<div class="container-fluid">
    
		<div class="row-fluid">
		  
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>Search Article</h5>
					</div>
			
					<div class="padded">	
	                 <div class="form-group">
	                 	<label>Sales Part</label>
	                 	
						 <select name="apex_sales_part" class="form-control">
							<option></option>
													<?php
							include ('admin/connection.php');
							
							$sql2 = "SELECT distinct apex_sales_part FROM [tbl_order] ORDER BY apex_sales_part";
							
							$rs2 = odbc_exec ( $conn_db, $sql2 );
							if (! $rs2) {
								exit ( "Error in SQL" . $rs2 );
							}
							
							while ( odbc_fetch_row ( $rs2 ) ) {
								$art = odbc_result ( $rs2, "apex_sales_part" );
								
								echo '<option value="' . $art . '">' . $art . '</option>';
							}
							?>
						</select>
	                 </div>
					 <div class="form-group">
					 <label>Order Status</label>
					 <select name="order_status">
					 <option></option>
					 <option value="1">Active</option>
					 <option value="0">Cancel</option>
					 </select>
					 
					 </div>
	                 
                
	                

	                 
	                 <div class="form-group">
	                 	<input type="submit" name="searchArt"  >
	                 </div>
						</form>
					</div>
				</div>
			</div>
					</div>
				</div>
			</div>
		</div>
</div>
<?php
}
?>
		