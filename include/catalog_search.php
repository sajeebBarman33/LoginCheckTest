<?php
//include("home.php");
//include("admin/auth.php");

if(isset($_POST["searchCat"])){
	$season = $_POST["ord_season"];
	$season_year = $_POST["ord_season_year"];
	$apex_sales_part = $_POST["article"];
	$gender = $_POST["gender"];
}
function price_catalog(){
?>


	 <form method="POST" action="catalog_fair.php" target="_blank">
<input type="hidden" name="sql" value="om_export_excel_result" />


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
				<h4>CATALOGUE</h4>
			</div>
		</div>		
		<div class="container-fluid">
    
		<div class="row-fluid">
		  
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>PRICE RECAP PDF</h5>
					</div>
			
					<div class="padded">	
                      <div class="form-group">
	                 	<label>Gender</label>
						<select name="gender" class="form-control">
						<option></option>
						<option value="MEN">MEN<option>
						<option value="WOMEN">WOMEN<option>
						</select>
	                 </div>

	                 <div class="form-group">
	                 	<label>Sales Part</label>
	                 	
						 <select name="article" class="form-control">
							<option></option>
							<?php
	include ('admin/connection.php');
	
	$sql2 = "SELECT distinct article FROM [tbl_fair_sample_recap] ORDER BY article";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	if (! $rs2) {
		exit ( "Error in SQL" . $rs2 );
	}
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$art = odbc_result ( $rs2, "article" );
		
		echo '<option value="' . $art . '">' . $art . '</option>';
	}
	?>
						</select>
	                 </div>
	                 <div class="form-group">
	                 	<label>LAST Name</label>
	                 	<select name="last" class="form-control">
							<option></option>
							<?php
	include ('admin/connection.php');
	
	$sql = "SELECT distinct last FROM [tbl_fair_sample_recap] ORDER BY last";
	
	$rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	while ( odbc_fetch_row ( $rs ) ) {
		$lst = odbc_result ( $rs, "last" );
		
		echo '<option value="' . $lst . '">' . $lst . '</option>';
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
	                 	<input type="submit" name="searchCat"  >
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
		