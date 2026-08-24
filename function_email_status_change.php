 <?php
 include('admin/connection.php');
 include('admin/auth.php');
 $user_id = $_SESSION['SESS_MEMBER_ID'];
 
 $e_code = $_REQUEST['ecode'];
 


 $sql="UPDATE tbl_email_status SET e_status=2 WHERE e_code = $e_code and e_receiver_id='palash'";  
$re =odbc_exec($conn_db,$sql);
//if($re){
	//echo "submitted";
//}
//else
	//echo "Error";

header('location:home.php?m=change_management');
?>