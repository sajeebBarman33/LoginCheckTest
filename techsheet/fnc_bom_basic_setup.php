<?php

	if(isset($_GET['t']) && $_GET['t']=='element_edit' && isset($_GET['id'])){
		 require('../admin/connection.php');
		$sl=$_GET['id'];
		$sql="SELECT  [sl]
	  ,[code]
      ,[section]
      ,[element]
      ,[element_type]	
      ,[starting_code]
      ,[sub_category] FROM [tbl_part_material] where sl=$sl";
		$rs=odbc_exec($conn_db, $sql);
		
		$section=odbc_result($rs,"section");
		$element_type=odbc_result($rs,"element_type");
		$element=odbc_result($rs,"element");
		if(isset($section)){
		echo '<form action="techsheet.php" method="post">
				<input type="hidden" name="sl" value="'.$sl.'"/>
				<input type="hidden" name="sql" value="element_update_form_submit"/>
				<input type="hidden"  name="user_from_id" value="'.uniqid('_').'" />
				<button type="submit" class="btn pull-right">Update</button>
				<table class="table table-condensed table-bordered">
					<tr>
						<td>SECTION</td>
						<td>'.$section.'</td>
					</tr>
					<tr>
						<td>ELEMENT TYPE</td>
						<td>'.$element_type.'</td>
					</tr>
					<tr>
						<td>ELEMENT</td>
						<td>
							<input type="text" required="required" name="element" id="element_data" value="'.$element.'"/>							
						</td>
					</tr>
				</table>
		</form>';
		}
		exit; // Edit form
	}
?>	
	<div id="element_entry_form" style="display:none">
		<form method="POST" action="techsheet.php">
			<input type="hidden" name="sql" value="element_entry_form_submit"/>
			<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
							<div class="pull-right"><button type="submit" class="btn">Save</button></div>
					
							<table class="table table-condensed">
								<tr>
									<td>SECTION</td>
									<td>
											<?php
												require('admin/connection.php');
												$SQL="SELECT [sl]
													  ,[code]
													  ,[element_section]
												  FROM [tbl_element_section]
												";
											echo '	<select name="section">';
												$rs=odbc_exec($conn_db,$SQL);
												while(odbc_fetch_row($rs)){
													
													echo '<option value="'.odbc_result($rs,"element_section").'">'.odbc_result($rs,"element_section").'</option>';
													
												}
												
											?>
											</select>
									</td>
								</tr>
								<tr>
									<td>ELEMENT TYPE</td>
									<td>
										<select name="element_type">
											<option value="COMMON">COMMON</option>
											<option value="MAJOR">MAJOR</option>
										</select>
									</td>
								</tr>
								<tr>
									<td>ELEMENT</td>
									<td>
										<input type="text" required="required" name="element" />
									</td>
								</tr>
								
							</table>
						</div>
					
			</form>

	</div>

	<?php


function element_entry_form_submit(){

    $element=clean(strtoupper($_POST['element']));
    $section=clean(strtoupper($_POST['section']));
    $element_type=clean(strtoupper($_POST['element_type']));
	
require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$code=ReturnFieldValue("tbl_part_material","section='$section'","MAX(code)");
		
		$new_code=$code+1;
		
	$sql="INSERT INTO [tbl_part_material]
			   ([code]
			   ,[section]
			   ,[element]
			   ,[element_type])
			VALUES
			   ('$new_code',
			   '$section',
			   '$element',
			   '$element_type'
			   )";
			   
		odbc_exec($conn_db, $sql);
		
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
}


function element_list(){
	
	?>
	<div class="sidebar">
	<ul>
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>
	</div>
	<div class="main-area">
	<div class="table-content">
	<div class="row-fluid">
		<div class="col-sm-6">
	<div class="padded">
	<span id="load"></span>
	<div id="tabs">
		<ul>
			
		<?php
			include('admin/connection.php');
								
				$sql=" select * from tbl_element_section ";

				
				
				$rs=odbc_exec($conn_db,$sql);
				if(!$rs)
					{exit("Error in SQL".$rs);}
						$section_array=array();
						while (odbc_fetch_row($rs))
						{
							$section=trim(odbc_result($rs,"element_section"));
							
							echo '<li><a href="#'.mb_strtoupper($section).'">'.mb_strtoupper($section).'</a></li>';
							$section_array[]=mb_strtoupper($section);
						}
			?>
		<li class="btn pull-right" ><button id="add_element" >Add New</button></li>	
		</ul>
		
			
		
		<!-- for dynamic tab sheet-->
		<?php
		$i=0;
			foreach($section_array as $key=>$sec){
				$i++;
				echo '<div id="'.$sec.'">
						<div class="row">
						<div class="col-xs-12 col-sm-12">
						';
				
					$sql="SELECT * FROM tbl_part_material WHERE section='$sec' order by code";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$section_array=array();
							$total=odbc_num_rows($rs);
							
							echo '<table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-'.$i.'" >
									<thead>
									<tr>
										<th>Code</th>
										<th>Type</th>
										<th>Element</th>
										<th>Action</th>
									</tr>
									</thead>
								<tbody>
							';	
							
							while (odbc_fetch_row($rs))
							{
								$sl=odbc_result($rs,"sl");
								$code=odbc_result($rs,"code");
								$element=odbc_result($rs,"element");
								$element_type=odbc_result($rs,"element_type");
								
								if($element_type=='COMMON'){
									$bgcolor="#645383";
								}else{
									$bgcolor="#3E3e3e";
								}
							
							echo '<tr>
									<td><label>'.$code.'</label></td>
									<td><label>'.$element_type.'</label></td>
									<td><label>'.$element.'</label></td>
									<td><span class="btn element_edit" id="'.$sl.'"><i class="fa fa-edit"></></span></td>
								</tr>';
							}
					echo '</tbody>
						</table>
					';
				
				echo '
				
			
		</div>';
}
					
/* End Element List */
					


?>
<!-- for dynamic tab sheet-->
					
</div>
				
				<div id="bom_element_edit_form" style="display:none">
					<div class="edit_box pull-center">
					</div>
				</div>

				<script>
					$(function(){
						
						$('body').on('click','#add_element',function(){
							$('#element_entry_form').dialog({
								modal:true,
								width:	'auto',
								height: 'auto',
								title: 	"ELEMENT ENTRY FORM"
							});
						});
						
						$('body').on('click','.element_edit', function(){
							var f_id=$(this).attr('id');
							$.ajax({
								url:"techsheet/fnc_bom_basic_setup.php",
								type:"GET",
								data:{t:"element_edit",id:f_id},
								asyn:"true",
								beforeSend: function(){
									$('#bom_element_edit_form').dialog({
										modal:true,
										width:'auto',
										height: 'auto',
										title: "UPDATE ELEMENT",
										buttons:{
											"Cancle": function(){
												$( this ).dialog( "close" );										
											}
										}
									});
	
								$('.edit_box').fadeIn();
								$('.edit_box').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
						
								},
								success: function(result){
									$('.edit_box').html(result);
									$('input').focus();
								}
							});
							
						});	
					});
				</script>
	
	<?php
	
	
}