<!DOCTYPE html>
<script type="text/javascript">
    var start = new Date();
    var base_url="<?php echo base_url(); ?>";

</script>
<html lang="en">
<!--<![endif]-->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

<!-- Use the .htaccess and remove these lines to avoid edge case issues -->
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

<title>Apex Footwear Limited</title>
<meta name="description" content="">
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="<?php echo base_url(); ?>css/bootstrap.min.css"
	rel="stylesheet">

<!-- Select2 Add -->
<link href="<?php echo base_url(); ?>plugins/select/select2.min.css"
	rel="stylesheet" type="text/css">
	
<link
	href="<?php echo base_url(); ?>fonts/css/font-awesome.min.css"
	rel="stylesheet" type="text/css">
<link rel="stylesheet" href="<?php echo base_url(); ?>css/style.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>css/notifIt.css">



<link href="<?php echo base_url(); ?>css/fullcalendar.css"
	rel="stylesheet" type="text/css">
<link href="<?php echo base_url(); ?>css/fullcalendar.print.css"
	rel="stylesheet" media="print">

<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jquery-ui/jquery-ui.min.css">

<script type="text/javascript"
	src="<?php echo base_url(); ?>js/jquery.js"></script>
</head>

<body height=100%>
	<nav class="navbar navbar-inverse">
		<div class="navbar-inner">
			<div class="container">

                    <?php $this->dynamic_menu->cmenu(); ?>

                  

                    <div id="top_menu_notification"></div>


				<ul class="nav">

					<li class="dropdown"><a data-toggle="dropdown"
						class="dropdown-toggle" href="#"><i class="fa fa-question fa-lg"></i></a>
						<ul class="dropdown-menu">
							<li><a class=" view-pdf" target="_blank"
								href="manual/qc/QC MANUAL FOR IB AND QC ADMIN.pdf">QC Manual IB
									& QC Admin</a></li>
							<li><a class=" view-pdf" target="_blank"
								href="manual/qc/QC MANUAL FOR PRODUCTION TEAM USERS.pdf">QC
									MANUAL FOR PRODUCTION TEAM USERS</a></li>

						</ul></li>
				</ul>

				<ul class="nav pull-right">
					<li class="dropdown"><a data-toggle="dropdown"
						class="dropdown-toggle" href="#">Hi! 
                                <?php
																																if (isset ( $_SESSION ['SESS_NAME'] )) {
																																	echo $_SESSION ['SESS_NAME'];
																																} else {
																																	redirect ( base_url () . "login/logout_user" );
																																}
																																?><b class="caret"></b>
					</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>login/logout_user">Log out</a></li>
							<li><a href="home.php?m=<?php echo md5('change_pass') ?>">Change
									Password</a></li>

						</ul></li>
				</ul>

			</div>
		</div>
	</nav>