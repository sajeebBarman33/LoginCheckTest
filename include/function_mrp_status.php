<?php
/**
*  Last Form Start
* 
*/

function mrp_status_from(){
	?>
	
	
			<form method="POST" action="home.php" name="frm_mrp_status" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	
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

		<div class="headerbar">
		<div style="padding:1px;">
			<h4> Add MRP Status </h4>
		</div>
	
		</div>		
		
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span5">
					<div class="widget">
						<div class="widget-title">
							Add MRP Status
						</div>
						
						<div class="panned">

						<input type="hidden" name="sql" value="sql_mrp_status">
						<input type="hidden" name="action" value="Save">
						
						<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
						
						<table>
							
							<tr><td><label>MRP Status</label></td><td><input required="required" type="text" name="mrp_status"></td></tr>
							<tr><td><label>Status Details</label></td><td><input type="text" class="input-large" name="mrp_status_dtls"></td></tr>
							
						</table>
						
						</form>
							
						</div>
					</div>
				</div>
			</div>
		</div>

	

		
	<?php
	
}



/**
*  mrp Save Start
* 
*/


function mrp_status_save(){

	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	
	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$mrp_status=$_POST['mrp_status'];
	$mrp_status_dtls=$_POST['mrp_status_dtls'];
	$user_id= $_SESSION["SESS_MEMBER_ID"];
	$entry_date= date('Y-m-d H:i:s');

		
		$sql="
		INSERT INTO [tbl_mrp_status]
           ([mrp_status]
           ,[mrp_status_dtls]
           ,[user_id]
           ,[entry_date])
     VALUES
           ('$mrp_status'
           ,'$mrp_status_dtls'
           ,'$user_id'
           ,'$entry_date')
		   ";
		 
	odbc_exec($conn_db,$sql);
	
		if (!odbc_error())
			{
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("MRP Status '.$mrp_status.' Save Successfully");	</script>';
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


function mrp_status_search(){
	
if(!isset($_GET['id']))
{

?>

<div class="sidebar">


<form method="POST" action="home.php" name="sql_add_last" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_edit_mrp_status">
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
$sql="SELECT * FROM tbl_mrp_status";
		   
// where last like('%$emp%')";


	$rs=odbc_exec($conn_db,$sql);
	
	
	if(!$rs)
		{exit("Error in SQL".$rs);}
	$count=odbc_num_rows($rs);
	if($count>0){
		
		echo '
		<div class="span8">
					<div class="widget">
						<div class="widget-title">
							List of MRP Status
						</div>
						
						<div class="panned">

		
		';
		echo "<table class='table table-bordered' id='order_summary'>";
		echo "<tr><th>ID</th>";
		echo "<th>MRP Status</th>";
		echo "<th>MRP Status Details</th>";
		echo "<th>Action</th>";
		echo "</tr>";
		$sl=1;
		 while (odbc_fetch_row($rs))
            {
        
			
			$sl= odbc_result($rs,"sl");
			$mrp_status= odbc_result($rs,"mrp_status");
			$mrp_status_dtls= odbc_result($rs,"mrp_status_dtls");
			
				  
    	  echo  '<tr><td>'.$sl.'</td>';
		  echo  '<td>'.$mrp_status.'</td>';
		  echo  '<td>'.$mrp_status_dtls.'</td>';
		  echo  '<td><a href=home.php?m=edit_mrp_status&id='.$sl.'> Edit </a></td></tr>';
		  $sl++;
		}
	
	echo '</table>';
	
	echo '</div></div></div>';
	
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


function mrp_status_edit_form(){
	
	
	if((isset($_GET['id']))&& (isset($_GET['m'])) && ($_GET['m']== "edit_mrp_status")){
	
	$id=$_GET['id'];
	
	$sql="SELECT * FROM tbl_mrp_status   where sl=$id";

include('admin/connection.php');
	$rs=odbc_exec($conn_db,$sql);
	
	
	if(!$rs)
		{exit("Error in SQL".$rs);}
	$count=odbc_num_rows($rs);
	if($count>0){
		
		
		 while (odbc_fetch_row($rs))
            {
        
			
			$sl= odbc_result($rs,"sl");
			$mrp_status= odbc_result($rs,"mrp_status");
			$mrp_status_dtls= odbc_result($rs,"mrp_status_dtls");
		
		}
	
	
	?>
	
		
<div class="sidebar">


<form method="POST" action="home.php" name="mrp_status_edit_sql" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="mrp_status_edit_sql">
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

			
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span4">
					<div class="widget">
						<div class="widget-title">
							MRP Status Edit Form
						</div>
						
						<div class="panned">

		
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
	
	
	
							<table>
							
							<tr><td><label>MRP Status</label></td><td><input required="required" type="text" name="mrp_status" value="<?php echo $mrp_status; ?>"></td></tr>
							<tr><td><label>Status Details</label></td><td><input type="text" class="input-large" name="mrp_status_dtls" value="<?php echo $mrp_status_dtls; ?>"></td></tr>
							
						</table>

				</form>
				</div>
				</div>
				</div>
				</div>

		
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

function mrp_status_update_qry(){
	
	
	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	

	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$mrp_status= $_POST['mrp_status'];
	$mrp_status= $_POST['mrp_status'];
	
			$mrp_status_dtls= odbc_result($rs,"mrp_status_dtls");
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
		
//	odbc_exec($conn_db,$sql);
	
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