

<?php


function search_for_sample_tag_report(){

?>


 <div class="sidebar">
        <ul>
            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

        </ul>
    </div>

    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>SEARCH SAMPLE ORDER</h4>
                </div>
            </div>
                <div class="row-fluid">

	                <form method="post" action="home.php">
	                <div class="col-sm-3 widget">
		            	<input type="hidden" name="sql" value="submit_search_for_sample_tag_report">
	        
	                	<div class="widget-title">
	                		<button type="submit"><i class="fa fa-search"></i> Search</button>
	                	</div>
	                    <div class="padded">
	                    	Season
	                    	<select name="season" class="input-mini">
	                    		<option>SS</option>
	                    		<option>AW</option>
	                    	</select>
	                    	<select name="season_year"  class="input-mini">

	                    		<?php
	                    			for($y=date("y")+1;$y>14;$y--){
	                    				echo '<option>'.$y.'</option>';
	                    			}
	                    		?>

	                    	</select>
	                    	<label for="cusstomer">Customer</label>
	                    	<select name="cust_code">

	                    		<option></option>
	                    		<?php
	                    		 include("admin/connection.php");
	                    		 $r=odbc_exec($conn_db, "SELECT * FROM tbl_customer");
	                    			while (odbc_fetch_row($r)) {
	                    				echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
	                    			}
	                    			for($y=date("y")+1;$i>14;$y--){
	                    				
	                    			}
	                    		?>
	                    	</select>

	                    	<label for="cusstomer">Sample Order No</label>
	                    	<input type="text" name="sample_order_no">

		                </div>
		            </div>
		          </form>
		       
      
<?php	



}


function submit_search_for_sample_tag_report(){
	
	include("admin/connection.php");

	$season=$_POST["season"];
	$season_year=$_POST["season_year"];
	$cust_code=$_POST["cust_code"];
	$sample_order_no=$_POST["sample_order_no"];

	$q="SELECT * FROM tbl_sample_info WHERE season='$season' AND season_year=$season_year AND cust_code like '%$cust_code%' AND sample_order_no like '%$sample_order_no%' ";

	$r=odbc_exec($conn_db, $q);

	?>
	<form method="post" action="home.php">
		<input type="hidden" name="sql" value="tag_report_generate">
		
	
	<div class="col-md-9">
		<div class="widget">
			<div class="widget-title">
				<button type="submit">Generate</button>
			</div>
			<div class="padded">
				<table class="table table-bordered">
					<thead>
						<th></th>
						<th>SAMPLE ORDER NO</th>
						<th>CUSTOMER</th>
						<th>APEX SALES PART</th>
						<th>LAST</th>
						<th>DELIVERY DATE</th>
						<th>PRODUCTION QTY</th>
						<th>PRINT QTY</th>
					</thead>
					<tbody>
						<?php
							$x=0;
							while (odbc_fetch_row($r)) {
								$x++;
								$PQTY=odbc_result($r, "productionQty");
								if($PQTY==''){
									$pPQTY=1;
								}
								else{
								$pPQTY=$PQTY;
								}
								echo '<tr>
							<td><input type="checkbox" name="chk[]" value="'.$x.'">
								<input type="hidden" name="srf_'.$x.'" value="'.odbc_result($r, "sample_order_no").'"></td>
							<td>'.odbc_result($r, "sample_order_no").'</td>
							<td>'.odbc_result($r, "cust_name").'</td>
							<td>'.odbc_result($r, "apex_sales_part").'</td>
							<td>'.odbc_result($r, "last").'</td>
							<td>'.odbc_result($r, "delivery_date").'</td>
							<td>'.$PQTY.'</td>
							<td><input type="number" class="input-mini" name="copy_'.$x.'" value="'.round($pPQTY*2).'"> </td>
						</tr>';
							}
							?>

					</tbody>
				</table>
			</div>
		</div>
	</div>
	</form>
	<?php
}

function tag_report_generate(){
	include("admin/connection.php");

	$user_id=$_SESSION["SESS_MEMBER_ID"];

	odbc_exec($conn_db, "DELETE FROM tmp_sample_tag_print WHERE user_id='$user_id'");

	if(isset($_POST["chk"])){
		foreach ($_POST["chk"] as $key => $value) {
			$sample_order_no=$_POST{"srf_".$value};
			$copy=$_POST{"copy_".$value};
			$i=1;
			for($i;$i<=$copy;$i++){
				$q="INSERT INTO tmp_sample_tag_print (sample_order_no,no_of_copy,user_id) values('$sample_order_no',$copy,'$user_id')";
				odbc_exec($conn_db, $q);
			}
		}
	}



		$query="SELECT tbl_sample_info.sample_order_no, tbl_sample_info.apex_sales_part, tbl_sample_info.last,
		 view_mdl_srf_material_pivot.*, tmp_sample_tag_print.no_of_copy, tmp_sample_tag_print.sample_order_no FROM 
		  tmp_sample_tag_print tmp_sample_tag_print LEFT OUTER JOIN tbl_sample_info tbl_sample_info 
		  ON tmp_sample_tag_print.sample_order_no=tbl_sample_info.sample_order_no
		  LEFT OUTER JOIN view_mdl_srf_material_pivot view_mdl_srf_material_pivot 
		  ON tbl_sample_info.BOM_no=view_mdl_srf_material_pivot.BOM_NO
		   WhERE tmp_sample_tag_print.user_id='$user_id' ORDER BY tmp_sample_tag_print.sample_order_no";

		 $filename="DEICHMAN_TAG";

		echo '<div class="col-md-9">';
		 crystalreport($filename, $query, "", "", "sample_tag", "show");
		 echo '</div>';

}