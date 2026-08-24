<form class="form-horizontal" method="POST" id="login_form" style="padding-top:20px;" accept-charset="UTF-8" >
                        <h2><img src="images/oms_logo.png" style="height:60px; width:60px;" /> <span class="red"> <strong>User Login</strong></span></h2>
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).ready(function(){
        alert("working1");
$("body").on("click", "#login_submit", function (event) {
            event.preventDefault();

            alert("Working");
            
            var side=$("#side").val();
             var form = $("#login_form");

             console.log(form);
            
    //         if(side=="unit1"){

    //                login_url=base+"/omsM/admin/login-exec.php";

    //                    $.ajax({
    //                         type:"POST",
    //                         url:base+"/omsM/login/login_check",
    //                         data:form.serialize(),
    //                         success:function(r){
	// 							console.log(r);
    //                            // console.log(data);
    //                             if(r==1){
    //                                $.ajax({
	// 									type:"POST",
	// 									url:login_url,
	// 									data:form.serialize(),
	// 									success:function(dd){
	// 										 window.location.href = base+'/oms/home.php?m=dashboard';
	// 									}
	// 							   });
                        
    //                         }else{
    //                           alert("User ID or Password is not correct.")  
    //                         }

    //                         }

    //                    });


    //             }else  if(side=="unit2"){
                     
    //                  login_url=base+"/oms_u2/admin/login-exec.php"
          
    //                    $.ajax({
    //                         type:"POST",
    //                         url:base+"/oms_u2/login/login_check",
    //                         data:form.serialize(),
    //                         success:function(r){
    //                             if(r==1){
                                  
    //                             $.post(login_url,form.serialize()
    //                                  , function(data, status){
    //                                     if(status=="success"){
    //                                          window.location.href = base+'/oms_u2/home.php?m=dashboard';
    //                                     }
                                       
    //                                     }
    //                                 );
	// 							}else{
	// 							  alert("User ID or Password is not correct.")  
	// 							}

    //                         }

    //                    });
    //             }else{
	// 				 alert("Select Site Please.");
	// 			}

     });
    });