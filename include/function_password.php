<?php

/***
*http://www.youtube.com/watch?v=fxAaFENLzok
*
* User Password Change
*
*/

function change_password_form(){

?>

<div class="sidebar">

		<form id="user_entry" method="POST" action="home.php" name="change_password_query">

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
				<h4>Password Change Form</h4>
			</div>
		</div>		
		
				
		
		<div class="container-fluid">
		<div class="row-fluid">
		<div class="span3">
		</div>
			<div class="span6">
				<div class="widget">
					<div class="widget-title">
						<h5>Change Password</h5>
					</div>
			
					<div class="padded">					
<?php

		
		echo '<table ><tr>';
				
				echo '<input type="hidden"  name="sql" value="change_password_query">';
				echo '<input type="hidden"  name="action" value="change_pass">';
				
				echo '<tr><td>New Password</td>';
				echo '<td><input type="password" class="input-500" style="margin-top: 8px; height:30px;" name="user_pass" id="password" required="required"><td></tr>';
				echo '<tr><td>Confirm Password</td>';
				echo '<td><input type="password" class="input-500" style="margin-top: 8px; height:30px;" name="user_pass_confirm" id="confirm_password" required="required" ><td></tr>';

				echo '<tr><td></td><td><button type="submit" name="submit" value="update">Update </button></td></tr></table>';
				echo '</form>';

			
		echo '</div>';
		echo '</div>';
		echo '</div>';
		echo '</div>';


}

/***
*
*
* User Password Change End
*
*/



/***
*
*
* User Password Change Query Start
*
*/

function change_password_query(){
	include('admin/connection.php');
	$password=$_POST['user_pass'];

	$login= $_SESSION['SESS_MEMBER_ID'];

	$Return = odbc_autocommit($conn_db, FALSE);
		
	if (isset($_POST["user_pass"])){


		$qry="UPDATE tbl_user SET user_pass='".md5($password)."' WHERE user_id='$login'";
		
		
		odbc_exec($conn_db,$qry);
		
			if (!odbc_error())
				{
				odbc_commit($conn_db);
				echo '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Success!!</strong> Password Changed Successfully. </div>';
				}
			else
				odbc_rollback($conn_db);
				odbc_close($conn_db);

	}

}



/***
*
*
* User Password Change Query End
*
*/

?>