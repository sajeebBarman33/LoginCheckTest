<?php
	//Start session
	session_start();
	
	//Unset the variables stored in session
	unset($_SESSION['SESS_MEMBER_ID']);
	unset($_SESSION['SESS_FIRST_NAME']);
	unset($_SESSION['SESS_LAST_NAME']);
	
	
	unset($_SESSION['SESS_MEMBER_ID']);
	unset($_SESSION['SESS_NAME']);
	unset($_SESSION['SESS_EMAIL']);
	unset($_SESSION['SESS_PREVELIGE']);
	unset($_SESSION['SESS_AREA']);
	unset($_SESSION['prevFormID']);

	session_destroy();
	
	
	//header("location: ../index.php");
	
	
	
	header("location:../login/logout_user");
?>

