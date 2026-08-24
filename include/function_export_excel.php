


<?php
function om_export_excel(){
?>




<form method="POST" action="home.php" id="frm_om_export_excel" name="frm_om_export_excel">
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
				<h4>Export</h4>
			</div>
		</div>		
		<div class="container-fluid">
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">
						<h5>List for Export to Excel</h5>
					</div>
			
					<div class="padded">	

	

						<div class="dropdown">
							<a class="dropdown-toggle btn" data-toggle="dropdown" href="#">
								Check Order ID from Drop Down
								<b class="caret"></b>
							</a>
							<ul class="dropdown-menu left dropdown-menu-form" role="menu">
							  
							  <?php
									
								include('admin/connection.php');
								$user_id=$_SESSION['SESS_MEMBER_ID'];
									$sql="SELECT order_id from tbl_om_data ";
									$r=0;
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
											echo '<table style="margin-left:5px;" class="table table-border"><tr>';
											while (odbc_fetch_row($rs))
											{
												
												$order_id=odbc_result($rs,"order_id");
												
											/*	echo '
												
													<label class="checkbox">
														<input type="checkbox" name="order_id[]" value="'.$order_id.'">
														'.$order_id.'
													</label>
												</li>';
											*/
											echo '<td> <input type="checkbox" name="order_id[]" value="'.$order_id.'"> '.$order_id.'</td>';
											if (($r%5)==0){
												echo "</tr><tr>";
											}
												
											$r++;
											}
											echo '</tr></table>';
											
								?>
							  

							</ul>
						</div>

						<input type="submit" name="submit"/>
							
						</form>
					</div>
				</div>
			</div>
		</div>

<?php
}


function om_export_excel_result(){
	
	include("admin/connection.php");
		$order_id_Arr = array();
		$order_id="";
		
		
		if(!isset($_POST['order_id'])){
		
		echo '<div class="alert alert-alert"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Information </strong> Sorry You have not select any Order id for export.	</div>';
		
		}else{
		
			$sl=$_POST['order_id'];
			
			
			foreach($_POST['order_id'] as $i => $sl) 
			{ 
				// Get values from post.
				$id = mysql_real_escape_string($_POST['order_id'][$i]);
				$order_id_Arr[]=$id;	
			} 
		
			$order_id .= implode(',', $order_id_Arr);
			
	/*			
	$sql="SELECT *
	  FROM [tbl_order] a, tbl_order_quantity b, tbl_om_data c
	  WHERE a.order_id=b.order_id and c.order_id=a.order_id and c.order_id in($order_id)";
	*/
			
	$sql="SELECT * from view_om where order_id in($order_id)";

	  
		$rs=odbc_exec($conn_db,$sql);
		$table_name="export_all";
		
			?>
				
			
			
			<div class="container-fluid">
			<div class="row-fluid">
			
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
							
							<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name;?>', 'Order Summary')"></a>
							
						</div>
				
						<div class="padded">					

	<?php
		
		echo ODBCToHTML($rs, $table_name, '1000');
			
		echo '</div></div>';
			
		}
	
	
}

	function ODBCToHTML($res, $sTable, $sRow)
		{
			$cFields = odbc_num_fields($res);
				
			 $strTable = "<table id='$sTable' name='$sTable' class='table' ><tr>";  
			 for ($n=1; $n<=$cFields; $n++)
			   {$strTable .= "<td $sRow><b>". str_replace("_", " ", odbc_field_name($res, $n)) . "</b></td>";}
			   $strTable .= "</tr>";
			   while(odbc_fetch_row($res))
			   { $strTable .= "<tr>";
			      for ($n=1; $n<=$cFields; $n++)
			             {$cell = odbc_result($res, $n);
			    if ($cell=='') {$strTable .= "<td $sRow>&nbsp;</td>";}
			             else {$strTable .= "<td $sRow>". $cell . "</td>";}}
			     $strTable .= "</tr>";}
			 
			 $strTable .= "</table>";
			 Return $strTable;
			 } 


?>

<style>
	ul.dropdown-menu-form {
   /* padding: 5px 10px 0; */
    max-height: 400px;
	width:600px;
    overflow-y: scroll;
}
</style>

<script>
$(function(){
	
	$('.dropdown-menu').on('click', function(e) {
			    if($(this).hasClass('dropdown-menu-form')) {
			        e.stopPropagation();
			    }
			});
});

/*
		$( "#frm_om_export_excel" ).submit(function( event ) {
				
				var r= confirm("Do you want submit this form?");
				if(r==true){
				if($(this).is(':checked'))
				if($('input[type="checkbox"]').is(':checked')==false){
				alert("Sorry! check order id not selected.");
							event.preventDefault();
				}
				
				else{
							return;
						}					
				}	
				
			});
			
	*/
	
</script>