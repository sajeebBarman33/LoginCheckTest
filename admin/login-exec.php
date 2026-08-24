<?php
	//Start session
	session_start();

	//Include database connection details
	include('connection.php');
	
	//Array to store validation errors
	$errmsg_arr = array();
	
	//Validation error flag
	$errflag = false;
	
	//Function to sanitize values received from the form. Prevents SQL injection
	function clean($str) {
	return	$str = @trim($str);
		/* if(get_magic_quotes_gpc()) {
			$str = stripslashes($str);
		}
		return mysql_real_escape_string($str); */
	}
	
	
	
	//Sanitize the POST values
	$site = clean($_POST['side']);
	echo $site;
	$login = clean($_POST['loginname']);
	$password = clean($_POST['mypassword']);
	
	//Input Validations
	if($login == '') {
		$errmsg_arr[] = 'Login ID missing';
		$errflag = true;
	}
	if($password == '') {
		$errmsg_arr[] = 'Password missing';
		$errflag = true;
	}
	if($site ==''){
		$errmsg_arr[] = 'Site missing';
		$errflag = true;
	}
	
	
	
	//Create query
	$qry="SELECT * FROM tbl_user WHERE user_id='$login' AND user_pass='".md5($password)."'";
	
	//echo $qry;
	$rs=odbc_exec($conn_db,$qry);
	
	if($rs) {
	         session_regenerate_id();
			while (odbc_fetch_row($rs))
            {
			 // ini_set("session.cookie_lifetime",0);

			
           
			$_SESSION['SESS_MEMBER_ID'] =odbc_result($rs,"user_id");
			$_SESSION['SESS_NAME'] = odbc_result($rs,"user_name");
			$_SESSION['SESS_EMAIL'] = odbc_result($rs,"user_email");
			$_SESSION['SESS_PREVELIGE'] = odbc_result($rs,"user_level");
			$_SESSION['SESS_AREA'] = odbc_result($rs,"user_area");
			
			$_SESSION['prevFormID']='test';
			$_SESSION['SITE'] = $site;

			
			
			
			
            }
			
			
		$SQL="	SELECT [user_id] ,[menu],[entry_date] FROM [tbl_menu_previlize] where user_id='$login' order by menu ";
		$SET=odbc_exec($conn_db,$SQL);
		while(odbc_fetch_row($SET)){
		$MENU[]=odbc_result($SET,'menu');
		}
		$_SESSION['MENU']=$MENU;

		session_write_close();
            
		return "success";
		}else{
			return "fail";
		}
	
	
?>