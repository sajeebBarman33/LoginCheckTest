<?php
session_start();
?>

<!DOCTYPE html>

<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta charset="utf-8">
		<title>Apex Footwear Ltd.</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="description" content="">
		<meta name="author" content="">

		<link href="css/bootstrap.min.css" rel="stylesheet">
		<link href="css/style.css" rel="stylesheet">
        <script type="text/javascript" src="js/jquery-1.7.1.min.js"></script>
		
<script type="text/javascript" src="js/jquery.js"></script> 
<script type="text/javascript" src="js/bootstrap.js"></script> 
		<style>
			body {
			/*	padding-top: 60px;  60px to make the container go all the way to the bottom of the topbar */
			}
		</style>

		<!--[if lt IE 9]>
		  <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
		<![endif]-->
        
        <script type="text/javascript">
            $(function() { $('#loginname').focus(); });
        </script>

	</head>

	<body>

	<div id="login">
		<div class="navbar-inner">
         <div class="container-fluid">
		<div class="row-fluid">
		<div class="span2">
         <img src="images/oms_logo.png" style="height:60px; width:60px;" />
		</div>
		<div class="span8">
		</div>
		<div class="span2">
         <img src="images/logo_afl_01.png" style="height:40px;" />
		</div>
		</div>
		</div>
	
	<div><h1 >Order Management System</h1></div>
	<div style="margin-top:-20px;" align="center"><strong>VERSION: 2014.1.0 </strong></div>
	
<style>
	.span6{
		padding:10px;
	}
	.label-version{
		background-color:#cdcdcd;
		text-align:center;
		
	}
</style>
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span6">
							<form class="form-horizontal" accept-charset="UTF-8" action="admin/login-exec.php" method="post">
							
								<div class="rpw-fluid">
									<div class="span6">
										User ID
									</div>
									<div class="span6">
									
										<input  name="loginname" id="loginname" type="text" placeholder="User ID" required="required"/>
									</div>
								</div>

								<div class="rpw-fluid">
									<div class="span6">
										Password
									</div>
									<div class="span6">
								
										<input  name="mypassword" type="password" style="margin-top: 8px; height:30px;" placeholder="Passsword" required="required"/>
									</div>
								</div>
								
								<div class="rpw-fluid">
									<div class="span6">
										<img src="CaptchaSecurityImages.php?width=80&height=40&characters=2" />
									</div>
									<div class="span6">
										<input id="security_code" name="security_code" type="text" class="textfield" required="required" />
									</div>
								</div>
								<div class="rpw-fluid">
									<div class="span12" style="align:right;" >
										<input type="submit" name="btn_login" value="Login" class="btn btn-primary">
									</div>
								</div>

							</form>

					</div>
					<div class="span6">
					<ul style="text-align:left; margin-left:50px; list-style: none;">
					<br />
					<li> <span style="glyphicon glyphicon-star"></span>DO NOT share your password with anyone else.</li>
					<li><span style="glyphicon glyphicon-star"></span>Change your password regularly. We recommend changing your password every 60 to 90 days.</li>
					<li><span style="glyphicon glyphicon-star"></span>For any query please call IT Department or mail to it@apexfootwearltd.com</li>

					</ul>
					</div>
			</div>
		</div>
		
			
         <p style="text-align: center">All Rights Reserved &copy; Apex Footwear Limited.-<?php echo date("Y"); ?> .
		 <br />
		 <span class="label"  >Developed By : Apex Group IT</span>
		 </p>
         
		</div>		
		
	</div><!--end.container-->

	
</body></html>