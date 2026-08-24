

<?php
function price_catalog(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	if(isset($_POST["submit"])){
	$season = $_POST["ord_season"];
	$season_year = $_POST["ord_season_year"];
	$apex_sales_part = $_POST["article"];
	$gender = $_POST["gender"];
    }
?>
	<form action="catalog_fair.php" target="_blank" method="POST"> 
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>PRICE CATALOGUE</h4>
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
						<option></option>
	                              <?php
							$i = 14;
							$j = date ( "y" ) + 1;
							for($j; $j > ($i); $j --) {
								echo '<option value="' . $j . '">' . $j . '</option>';
							}
							?>
	                    </select>
	                 

	                 </div>
					 </td></tr>
	                 </tabel>
                
	                

	                 
	                 <div class="form-group">
	                 	<input type="submit" name="Submit" value="Submit" >
	                 </div>
						
					</div>
				</div>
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


	

	