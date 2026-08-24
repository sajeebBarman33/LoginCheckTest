
<?php

function part_code_search(){
	
	?>

		<form method="POST" action="reports.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="part_code_search_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
	<div class="sidebar">
		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<li>
			
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">
		
	<div class="table-content">
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				
				<div class="widget">
					<div class="widget-title">
						<strong> PART CODE SEARCH </strong><button type="submit" class="btn pull-right">Search</button>
					</div>
			
					<div class="padded">
                        <div class="form-group">
                            <label>PART NO</label>
                            <input type="text" class="form-control" name="partNo" />
                        </div>
                        <div class="form-group">
                            <label>PART DESCRIPTION</label>
                            <input type="text" name="partDescription" class="form-control" />
                        </div>
                        
					</div>
				</div>
			</div>



		</form>

	<?php
}



function part_code_search_submit(){
	include("admin/connection.php");
?>
<script type="text/javascript">
    $(document).ready(function() {
        $(this).attr("title", "PART CODE SEARCH");
    });
</script>

<div class="span9">
				
				<div class="widget">
					<div class="widget-title">
						<strong><a class="btn" href="write_excel.php" target="_Blank"><i class="fa fa-file-excel-o"></i> </a> </strong>
					</div>
			
					<div class="padded">
						<div class="table-responsive" style="overflow-y: auto;">
				<?php


						$user_id=$_SESSION["SESS_MEMBER_ID"];
                        $partNo = htmlspecialchars($_POST['partNo']);
                        $partDescription = htmlspecialchars($_POST['partDescription']);
                    

					
						$q=" SELECT * from material_list where part_no like '$partNo' or description like '$partDescription'";

						$r=odbc_exec($conn_db, $q);

						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$q;
						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='Material Search'.date("Y_m_D_H_i_s");
						
                        ?>
                        <table class="table table-bordered table-condensed" id="datatable-3">
                            <tr></tr>
                        </table>
					echo	ODBCToHTMLTable($r,' class="table table-bordered table-condensed" id="datatable-3"',"");


	echo'</div>
		</div>
	</div>
</div>';
}
?>