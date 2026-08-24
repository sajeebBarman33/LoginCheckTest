<?php
/**
*  Last Form Start
* 
*/

function last_from(){
	?>
	
	
			<form method="POST" action="home.php" name="sql_add_last" autocomplete="off" >
	
<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<button type="submit" id="submit" value="Save">
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
					</button>
				<!--
				</button>
				
					
				<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
				
				-->
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>

		</div>

<div class="main-area">

			
		<div class="table-content">

		<div class="containt-fluid">
			<div class="row-fluid">
				<div class="span6">
					<div class="widget">
						<div class="widget-title">
									<h4> Add Article with Last </h4>
						</div>
						<div class="padded">
						<input type="hidden" name="sql" value="sql_add_last">
							<input type="hidden" name="action" value="Save">
							
							<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
							
							<table>
								
								<tr><td><label>APEX SALES PART</label></td><td><input required="required" type="text" id="sales_part" name="apex_sales_part"></td></tr>
								<tr><td><label>OLD APEX ARTICLE</label></td><td><input id="old_apex_aritcle" type="text" name="old_apex_article"></td></tr>
								<tr><td><label>LAST</label></td><td><input required="required" 	type="text" name="Last" id="last"></td></tr>
							
								<tr>
									<td>
										<label>Status</label>		
									</td>
									<td>
										<input type="radio" name="status" id="status" value="1" checked>Active
										<input type="radio" name="status" id="status" value="0" >Inactive
									</td>
								</tr>
								<tr>
								<td>

								</td>
								</tr>
							</table>
							<div id="message1"></div>
						</div>
					</div>
				</div>
		
			</div>
		</div>
			
		
		</form>
			
	

		</div>
		</div>

	

		
	<?php
	
}

/**
*  Last Form End
* 
*/


/**
*  Last Save Start
* 
*/


function last_save(){

	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	
	include('admin/connection.php');
	
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$apex_sales_part=$_POST['apex_sales_part'];
	$old_apex_article=$_POST['old_apex_article'];
	$last=$_POST['Last'];
	$status=$_POST['status'];
	$user_id= $_SESSION["SESS_MEMBER_ID"];
	$entry_date= date('Y-m-d H:i:s');
	
	if(SeekRecord("tbl_article_last","apex_sales_part='$apex_sales_part' AND old_apex_article='$old_apex_article' and last='$last'")==True):
		$msg="Sorry, Apex Sales Part".$apex_sales_part ."already available in database.";
		message($msg);
		return false;
	endif;
	
	
		$sql="
		INSERT INTO [tbl_article_last]
           ([apex_sales_part]
           ,[old_apex_article]
           ,[last]
		   ,[status]
           ,[entry_date]
           ,[user_id])
     VALUES
           ('$apex_sales_part'
           ,'$old_apex_article'
           ,'$last'
		   , $status
		   ,'$entry_date'
           ,'$user_id')
		   ";
		 
	odbc_exec($conn_db,$sql);
	
		if (!odbc_error())
			{
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Last '.$last.' Save Successfully");	</script>';
		//		echo '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> Last '.$last.' Save successfully. </div>';
			}
		else
			odbc_rollback($conn_db);

		odbc_close($conn_db);
	}




/**
*  Last Save Start
* 
*/



/**
*  Last Edit Form Start
* 
*/


function last_search(){

if(!isset($_GET['id']))
{

?>

<div class="sidebar">


<form method="POST" action="home.php" name="sql_add_last" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_edit_last">
		<input type="hidden" name="action" value="Save">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
					
				<!--
				</button>
				
					
				<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
				
				-->
				
			</ul>

		</div>

<div class="main-area">

			
		<div class="table-content">

		<div class="headerbar">
		<div style="padding:1px;">
			<h4> SEARCH FOR UPDATE </h4>
		</div>
	
		</div>		

		
		
		<div class="navbar-inner">
		<div style="customer" style="display:table-cell;vertical-align:middle;">
		




<?php
}

include('admin/connection.php');
//$t=trim($_GET["top"]);
//$emp=trim($_GET["q"]);

	// Select Data From Table
$sql="SELECT * FROM tbl_article_last";
		   
// where last like('%$emp%')";


	$rs=odbc_exec($conn_db,$sql);
	
	
	if(!$rs)
		{exit("Error in SQL".$rs);}
	$count=odbc_num_rows($rs);
	if($count>0){
		

		echo "<table class='table table-bordered' id='order_summary'>";
		echo "<tr><th>ID</th>";
		echo "<th>Apec Sales Part</th>";
		echo "<th>Old Apex Article</th>";
		echo "<th>Last</th>";
		echo "<th>Status</th>";
		echo "<th>Action</th>";
		echo "</tr>";
		$sl=1;
		 while (odbc_fetch_row($rs))
            {
        
			
			$sl= odbc_result($rs,"id");
			$apex_sales_part= odbc_result($rs,"apex_sales_part");
			$old_apex_article= odbc_result($rs,"old_apex_article");
			$last= odbc_result($rs,"last");
			$status= odbc_result($rs,"status");
				  				  
			$stus=($status > 0 ? 'Active' : 'inactive');
				  
    	  echo  '<tr><td>'.$sl.'</td>';
		  echo  '<td>'.$apex_sales_part.'</td>';
		  echo  '<td>'.$old_apex_article.'</td>';
		  echo  '<td>'.$last.'</td>';
		  echo  '<td>'.$stus.'</td>';
		  echo  '<td><a href=home.php?m=edit_last&id='.$sl.'> Edit </a></td></tr>';
		  $sl++;
		}
	
	echo '</table>';
	}else{
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> No Result Found </div>';
	}

		
	
}


/**
*  Last Edit Form End
* 
*/


/**
* Last Edit Form Start
* 
*/


function last_edit_form(){
	
	
	if((isset($_GET['id']))&& (isset($_GET['m'])) && ($_GET['m']== "edit_last")){
	
	$id=$_GET['id'];
	
	$sql="SELECT * FROM tbl_article_last    where id=$id";

include('admin/connection.php');
	$rs=odbc_exec($conn_db,$sql);
	
	
	if(!$rs)
		{exit("Error in SQL".$rs);}
	$count=odbc_num_rows($rs);
	if($count>0){
		
		
		 while (odbc_fetch_row($rs))
            {
        
			
			$id= odbc_result($rs,"id");
			$apex_sales_part= odbc_result($rs,"apex_sales_part");
			$old_apex_article= odbc_result($rs,"old_apex_article");
			$last= odbc_result($rs,"last");
			
			$status= odbc_result($rs,"status");
		}
	
	
	?>
	
		
<div class="sidebar">


<form method="POST" action="home.php" name="sql_add_last" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_edit_last">
		<input type="hidden" name="action" value="Save">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
					<li><a><img alt="" src="images/datatransfer.png" title="Save"></a></li>
				<button type="submit" id="last_update_submit" value="Save">
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
					</button>
				<!--
				</button>
				
					
				<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
				
				-->
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>

		</div>

<div class="main-area">

			
		<div class="table-content">

		<div class="headerbar">
		<div style="padding:1px;">
			<h4> SEARCH FOR UPDATE </h4>
		</div>
	
		</div>		

		
		
		<div class="navbar-inner">
		<div style="customer" style="display:table-cell;vertical-align:middle;">
		
			
	
		
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
	
				<table>
			
			<tr><td><label>APEX SALES PART</label></td><td><input type="text" name="apex_sales_part" value="<?php echo $apex_sales_part; ?>"></td></tr>
			<tr><td><label>OLD APEX ARTICLE</label></td><td><input type="text" name="old_apex_article" value="<?php echo $old_apex_article; ?>"></td></tr>
			<tr><td><label>LAST</label></td><td><input type="text" name="last" value="<?php echo $last; ?>"></td></tr>
		
			<tr>
				<td>
					<label>Status</label>		
				</td>
				<td>
					<input type="radio" name="status" id="status" value="1" <?php if($status=="1") echo "checked";?> >Active
					<input type="radio" name="status" id="status" value="0" <?php if($status=="0") echo "checked";?>>Inactive
				</td>
			</tr>
			<tr>
			<td>
			
		<input type="hidden" name="id" value="<?php echo $id; ?>">
		<button type="submit" id="submit" value="Update"  onKeyPress="return disableEnterKey(event)" data-confirm="Are you sure you want to submit the form?">Update</button>
			</td>
			</tr>
		</table>
		
		</form>

		
	<?php
	
	}	
		
	}	
}




/**
* Last Edit Form End
* 
*/



/**
* Last Edit Qyery Start
* 
*/

function last_update_qry(){
	
	
	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	

	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$id=$_POST['id'];
	$apex_sales_part=$_POST['apex_sales_part'];
	$old_apex_article=$_POST['old_apex_article'];
	$last=$_POST['last'];
	$status=$_POST['status'];
	$user_id= $_SESSION["SESS_MEMBER_ID"];
	$entry_date= date('Y-m-d H:i:s');
	$updateUser='Update By'.$user_id;
	if(isset($_POST['id'])){
		
		$sql="
				UPDATE [tbl_article_last]
		   SET [last] = '$last'
			  ,[apex_sales_part] = '$apex_sales_part'
			  ,[old_apex_article] = '$old_apex_article'
			  ,[status] = $status
			  ,[entry_date] = '$entry_date'
			  ,[user_id] = '$updateUser'
		 WHERE [id]=$id
				   ";
		
	odbc_exec($conn_db,$sql);
	
		if (!odbc_error())
			{
			odbc_commit($conn_db);
		//	echo '<script language="javascript">	alert("Last '.$last.' Save Successfully");	</script>';
			echo '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Success!!</strong> Last '.$last.' Update successfully. </div>';
			}
		else
			odbc_rollback($conn_db);
		odbc_close($conn_db);
	}

	
}


/**
* Last Edit Qyery End
* 
*/

?>

 <script type="text/javascript">
		
            $(function($) {
		
				$('#sales_part').on("change",function(){
					var src = $(this).val();
					
					//$("#last").val(src);

						 $.ajax({                                      
							  url: 'ajax.php',                  //the script to call to get data          
							  type:'POST',
							 data:  { name:src, chk:"last" },          //you can insert url argumnets here to pass to api.php
															   //for example "id=5&parent=6"
							  dataType: 'json',                //data format      
							  success: function(data)          //on recieve of reply
							  {
								console.log(data);
								if(data){
								var x = data.old;           //get name
								var y = data.rtnlast;           //get name
								
								$("#message1").html("<div class='alert alert-info text-left'><span class='label label-warning'><storng>  Info :</strong></span><i> Article <span class='label label-success'><storng>" + src +"</strong></span> is available in article list with Last  <span class='label label-success'><storng>"+ y +"</strong></span>.</i></div>");
								}else{
								$("#message1").html("");
								}
							  } 
							  
							});	
							
				});
				
			});
	</script>
