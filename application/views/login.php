<!DOCTYPE html>
<script type="text/javascript">
    var start = new Date();
</script>
<html  lang="en"><!--<![endif]-->
    <head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

        <!-- Use the .htaccess and remove these lines to avoid edge case issues -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title>Apex Footwear Limited </title>
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css"> 
        <link href="<?php echo base_url(); ?>font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.js"></script>
        <script src="<?php echo base_url(); ?>js/bootstrap.js"></script>


        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.css">


    </head>

    <body>


        <div class="header">
            <div class="container">
                <div class="row">
                    <div class="logo span3">
                    </div>
                    <div class="span6">

                        <h2>ORDER MANAGEMENT SYSTEM </h2>
                    </div>
                    <div class="links span3">
                        <img src="<?php echo base_url(); ?>images/logo_afl_01.png" style="height:60px;" />
                    </div>
                </div>
            </div>
        </div>

        <div class="register-container container">
            <div class="row">
                <div class="register offset8 span4">
<!--                    <form class="form-horizontal" id="login_form" style="padding-top:20px;" accept-charset="UTF-8" action="<?php echo base_url(); ?>login/login_user" method="post">-->
                        <form class="form-horizontal" id="login_form" style="padding-top:20px;" accept-charset="UTF-8" >
                        <h2><img src="<?php echo base_url(); ?>images/oms_logo.png" style="height:60px; width:60px;" /> <span class="red"> <strong> Login</strong></span></h2>

                        <?php if (isset($error) && $error): ?>
                            <div class="alert alert-warning">
                                <a class="close" data-dismiss="alert" href="#">×</a>Incorrect Username or Password!
                            </div>
                        <?php endif; ?>
                        <div class="row-fluid">
                            <div class="span4">
                                <span>
                                    <label><strong>SITE</strong></label>
                                </span>
                            </div>
                            <div class="span8">
								<select name="side" id="side" class="form-control" required="required" style="width:209px; color: #888; font-family: 'PT Sans',Helvetica,Arial,sans-serif; font-size: 16px; height: 34px; background: #fcfcfc;border: 1px solid #ddd; border-radius: 1px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1) inset;">
									<option></option>
									<option value="unit1">UNIT 1</option>
									<option value="unit2">UNIT 2</option>
								</select>
                            </div>
                        </div>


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

                        
                    
                    <div class="input-group" style="padding:15px;" >
                        <button class="btn btn-primary" href="javascript: void(0);loadAjax();"  name="btn_login" id="login_submit">Login</button>
                    </div>
                    <p style="text-align: center">&copy; Apex Footwear Limited.-<?php echo date("Y"); ?> .
                        <br />
                        <span class="label label-primary"  >Developed By : Apex IT</span>
                    </p>	
</form>
                </div>
            </div>
        </div>

        <div class="modal hide" id="loading_modal">

           

        </div>


        <!-- Javascript -->
        <script src="<?php echo base_url(); ?>assets/js/jquery-1.8.2.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery.backstretch.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/js/scripts.js"></script>


        <script type="text/javascript">
    $(function () {
        $('#loginname').focus();


    /*
        Background slideshow
    */
    $.backstretch([
      "<?php echo base_url();?>assets/img/backgrounds/1.jpg"
    , "<?php echo base_url();?>assets/img/backgrounds/2.jpg"
    , "<?php echo base_url();?>assets/img/backgrounds/3.jpg"
    , "<?php echo base_url();?>assets/img/backgrounds/4.jpg"
    , "<?php echo base_url();?>assets/img/backgrounds/5.jpg"
    , "<?php echo base_url();?>assets/img/backgrounds/6.jpg"
    , "<?php echo base_url();?>assets/img/backgrounds/7.jpg"
    , "<?php echo base_url();?>assets/img/backgrounds/8.jpg"
    ], {duration: 3000, fade: 750});



        $("body").on("click", "#login_submit", function (event) {
            event.preventDefault();
            var form = $("#login_form");

            $.ajax({
                url: "<?php echo base_url();?>login/login_user",
                type: "POST",
                beforeSend: function () {
                    $("#loading_modal").modal("show");

                },
                data: form.serialize(),
                success: function (r) {

                    $.ajax({
                        url: "<?php echo base_url(); ?>admin/login-exec.php",
                        type: "POST",
                        data: form.serialize(),
                        success: function (o) {
                            window.location.href = '<?php echo base_url() ?>dashboard';
                        },
                        complete:function(){
                                 $("#loading_modal").modal("hide","1000");
                        }

                    });

                },
                complete: function () {
               

                }

            });

        });






    });
        </script>

    </body>























</head>

<div class="modal fade" id="login" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Please Sign In</h4>
            </div>
            <div class="modal-body">


                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-warning">
                        <a class="close" data-dismiss="alert" href="#">×</a>Incorrect Username or Password!
                    </div>
                <?php endif; ?>

                <?php echo form_open('login/login_user') ?>

                <input type="text" id="email" class="form-control" name="email" placeholder="Email Address">
                <input type="password" id="password" class="form-control" name="password" placeholder="Password">

                <!--<label class="checkbox">
                  <input type="checkbox" name="remember" value="1"> Remember Me
                </label>-->

            </div>
            <div class="modal-footer">

                <!--   <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> -->
                <button type="submit" name="submit" class="btn btn-info">Sign in</button>

            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->



