
<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <title>Order Management System</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="">

        <!-- CSS -->
        <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=PT+Sans:400,700'>
        <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Oleo+Script:400,700'>
        <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/style.css">

        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
            <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->

    </head>

    <body>

	
        <div class="header">
            <div class="container">
                <div class="row">
                    <div class="logo span3">
					<!-- 
						<img src="images/oms_logo.png" style="height:60px; width:60px;" />
						 -->
					</div>
                    <div class="span6">
					
                        <h1>ORDER MANAGEMENT SYSTEM <span class="red"></span></a></h1>
                    </div>
                    <div class="links span3">
					
						<img src="images/logo_afl_01.png" style="height:60px;" />
                        <!-- <a class="home" href="" rel="tooltip" data-placement="bottom" data-original-title="Home"></a>
                        <a class="blog" href="" rel="tooltip" data-placement="bottom" data-original-title="Blog"></a> -->
                    </div>
                </div>
            </div>
        </div>

        <div class="register-container container">
            <div class="row">
                <div class="register offset8 span4">
					<form class="form-horizontal" style="padding-top:20px;" accept-charset="UTF-8" action="admin/login-exec.php" method="post">
					<h2><img src="images/oms_logo.png" style="height:60px; width:60px;" /> <span class="red"> <strong> Login</strong></span></h2>
							<div class="row-fluid">
								<div class="span4">
									<span>
									  <label><strong>USER ID</strong></label>
								  </span>
								</div>
								<div class="span8">
								<input  name="loginname" id="loginname" class="form-control" type="text" placeholder="User ID" required="required"/>
								</div>
							</div>	
							<div class="row-fluid">
								<div class="span4">
									<span >
									  <label><strong>PASSWORD</strong></label>
								  </span>
								</div>
								<div class="span8">
								 <input  name="mypassword" type="password" class="form-control" placeholder="Passsword" required="required"/>
								</div>
							</div>	
							 
						<div class="row-fluid">
								<div class="span4">
									<span >
									<img src="CaptchaSecurityImages.php?width=100&height=50&characters=2" />
								  </span>
								</div>
								<div class="span8">
								<input id="security_code" name="security_code" type="text" class="form-control" required="required" />
								</div>
							</div>	
							 
						
							<div class="input-group" style="padding:15px;" >
							<button type="submit" name="btn_login">Login</button>
							</div>
					<p style="text-align: center">&copy; Apex Footwear Limited.-<?php echo date("Y"); ?> .
				 <br />
				 <span class="label label-primary"  >Developed By : Apex IT</span>
				 </p>	

					</form>
					
                    <!--  <form action="" method="post">
                        <h2>REGISTER TO <span class="red"><strong>iAPP</strong></span></h2>
                        <label for="firstname">First Name</label>
                        <input type="text" id="firstname" name="firstname" placeholder="enter your first name...">
                        <label for="lastname">Last Name</label>
                        <input type="text" id="lastname" name="lastname" placeholder="enter your first name...">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="choose a username...">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" placeholder="enter your email...">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="choose a password...">
                        <button type="submit">REGISTER</button>
                    </form> -->
                </div>
				
			<div class="row-fluid">
				 
			</div>
            </div>
        </div>

        <!-- Javascript -->
        <script src="assets/js/jquery-1.8.2.min.js"></script>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/js/jquery.backstretch.min.js"></script>
        <script src="assets/js/scripts.js"></script>
		
		
<script type="text/javascript">
            $(function() { 
				$('#loginname').focus(); 
			
			});
        </script>

    </body>

</html>

