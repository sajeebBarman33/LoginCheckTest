<?php

function cn_credit_note_list_for_release(){

include('../admin/connection.php');
$user_id=$_SESSION["SESS_MEMBER_ID"];

$sql="select * from tbl_cn_credit_note_master where cn_status in(1,4) AND user_id='$user_id' ";

//$sql="select * from tbl_cn_credit_note_master where cn_status in(1,4) ";


$rs=odbc_exec($conn_db,$sql);

echo '<div class="box">
		<div class="box-header">
			<h2>Credit Note List For Releae</h2>

			<div class="box-icon">
						<a class="btn-close"><i class="fa fa-times"></i></a>
					</div><!--box-icon-->
		</div>
		<div class="box-content table-responsive">
		<table class="table table-condensed" id="cn_list_for_release">
			<thead>
				<tr>
					<th>CN No.</th>
					<th>Customer </th>
					<th>Season </th>
					<th>CN Type</th>
					<th>Discount Amount</th>
					<th>Release</th>
				</tr>
			</thead>
			<tbody>';
		while(odbc_fetch_row($rs)){
			$cn_type=odbc_result($rs,"cn_type");
			$cn_no=odbc_result($rs,"cn_no");
			echo '<input type="hidden" name="cn_no" id="cn_no_'.$cn_no.'" value="'.$cn_no.'"><input type="hidden" name="cn_type" id="cn_type_'.$cn_no.'"  value="'.$cn_type.'">';
			echo '<tr>
					<td>'.$cn_no.'</td>
					<td>'.odbc_result($rs,"cust_code").'</td>
					<td>'.odbc_result($rs,"season").'</td>
					<td>'.$cn_type.'</td>
					<td>'.round(odbc_result($rs,"total_discount"),2).'</td>
					<td><button class="cn_details" id="'.$cn_no.'" value="?token='.md5("cn_release").'&sl='.odbc_result($rs,"cn_no").'"><i class=" fa  fa-arrow-right" ></i></button></td>
					
				</tr>';
		}
			
echo '
			</tbody>
		</table>
		</div>
	</div>
';



?>

	
<script type="text/javascript">
	
	$(function() {
				
		

		$(".cn_details").on("click", function(e) {
		    var link = $(this).val();

		    e.preventDefault();
		    var sl=$(this).attr("id");
		    var cn_type=$("#cn_type_"+sl).val();

		    $.ajax({
		    	url:"credit_note_details.php",
		    	type:"GET",
		    	data:{sl:sl, cn_type:cn_type},
		    	success:function(result){

		    		$("<div>"+result+"</div>").dialog({
				    	title:"Credit Note Details",
				    	height:"auto",
				    	width:"100%",
				        buttons: {
		            "Release": function() {


		            	$(" <div class='alert alert-warning'>Do you want to release this credit note??</div> ").dialog({
		            		position: ['center',20],
                            title: "Confirmation",
		            		buttons:{
		            			"Ok": function(){

		                			window.location = link;
		            			},
		            			"Cancel": function(){
		            				 $(this).dialog("close");
		            			}
		            		}
		            	})

		            },
		            "Cancel": function() {
		                $(this).dialog("close");
		            }
		        }
		    });

		    	}
		    })


		});

	});
</script>

<?php 
} // End cn_credit_note_list_for_release 
 ?>




 <?php 

 	function cn_release($cn_no){

 		require("../admin/connection.php");
		/* GET Current Status */
		$currnet_status= ReturnFieldValue("tbl_cn_credit_note_master","cn_no=$cn_no","cn_status");
		//If Current status "4-Review" then status will be "7 - Release after Review" Else it will be "1-release"
		if($currnet_status==4){
 		$SQL="UPDATE [tbl_cn_credit_note_master] SET cn_status=7 WHERE cn_no=$cn_no";
		}else{
		$SQL="UPDATE [tbl_cn_credit_note_master] SET cn_status=2 WHERE cn_no=$cn_no";
			
		}
 		odbc_exec($conn_db,$SQL);



	$userid= $_SESSION['SESS_MEMBER_ID'];
	$username= $_SESSION['SESS_NAME'];
	$user_email= $_SESSION['SESS_EMAIL'];

	$SQL="SELECT a.[sl]
      ,a.[cn_no]
      ,a.[cust_code]
      ,b.[cust_name]
      ,a.[payment]
      ,a.[ncd]
      ,a.[Commission1]
      ,a.[Commission2]
      ,a.[user_id]
      ,a.[entry_date]
      ,a.[season]
      ,a.[cn_type]
      ,a.[cn_status]
      ,a.[total_discount]
  	FROM [tbl_cn_credit_note_master] a
	LEFT OUTER JOIN tbl_customer b
	ON a.cust_code=b.cust_code
   	WHERE cn_no=$cn_no";

	$rs=odbc_exec($conn_db,$SQL);
	$email_body='';
	$r_email='';
	$r_name='';
	
	$r_email=ReturnFieldValue("tbl_user","[user_level]='IM Admin'","user_email");
	$r_name=ReturnFieldValue("tbl_user","[user_level]='IM Admin'","user_name");
	
		
	$email_body.='Dear '.$r_name.',<br />'
			.$username.	' has been sent a credit note for your approval. Please see below for details.
			<br/>
			<br/>
			';	
		$email_body.='<table class="table table-bordered table-condensed">
			<tr>
				<th>Season</th>
				<th>Customer</th>
				<th>Credit Note Type</th>
				<th>Discount Amout</th>
				
			</tr>
		';
	
		WHILE(odbc_fetch_row($rs)){
				
				
					$email_body.= '<tr>
									<td>'.odbc_result($rs,"season").'</td>
									<td>'.odbc_result($rs,"cust_name").'</td>
									<td>'.odbc_result($rs,"cn_type").'</td>
									<td>'.round(odbc_result($rs,"total_discount")).'</td>
									
								 </tr>';
					}
				$email_body.='</table>';
			
		 $email_body.=' <br>
						To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/>
						<br/>
						Thanks.<br>
						Order Management System
						<br/>

						<br/>
						<i>*** This is system generated notification. Please do not reply. ***</i>';

		 $email_body;
		
		
		$to=$r_email;
		$cc=$user_email;
		$subject="Credit Note no. " .$cn_no. " release notiticaton.";
		$email_message=$email_body;
		
	//e_mail($to,$cc,$subject,$email_message);
	
	
	
 
	$e_code= uniqid();
	$user_id=$_SESSION['SESS_MEMBER_ID'];	

	$d_time= date('Y-m-d H:i:s');

	 $SQL="INSERT INTO [tbl_email]
	           ([e_from]
	           ,[e_sub]
	           ,[e_body]
	           ,[e_code]
	           ,[entry_date])
	     VALUES
	           ('$cc'
	           ,'$subject'
	           ,'$email_message'
	           ,'$e_code'
			   ,'$d_time')";

	odbc_exec($conn_db,$SQL);

	$eml=$to."','".$cc;
	$sql="SELECT[sl]
	      ,[user_id]
	      ,[user_name]
	      ,[user_pass]
	      ,[user_email]
	      ,[user_level]
	      ,[user_area]
	  FROM [tbl_user]
	  WHERE user_email in('$eml')
	  ";
	  
	$rs=odbc_exec($conn_db,$sql);

	$value="(
	      '$e_code'
	      ,'$to'
	      ,'$user_id'
	      ,1
	      ,'$d_time'),";

	while (odbc_fetch_row($rs)){
		$e_user_id=odbc_result($rs,'user_id');
		$e_user_email=odbc_result($rs,'user_email');
		
		$value.=" (
	      '$e_code'
	      ,'$e_user_email'
	      ,'$e_user_id'
	      ,1
	      ,'$d_time'),";
		
	}
	$value= rtrim($value,",");

	$Query="INSERT INTO [tbl_email_status]
	           ([e_code]
	           ,[e_receiver]
	           ,[e_receiver_id]
	           ,[e_status]
	           ,[e_update])
	     VALUES
	           $value
	";

	odbc_exec($conn_db,$Query);
		
} // Release Mail





function e_mail($to,$cc,$subject,$body){

		ini_set('smtp_port',25);
		ini_set('SMTP','mail.apexfootwearltd.com');
		ini_set('sendmail_from','ordermanage@apexfootwearltd.com');
		
		$email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
		$email_subject = $subject;
		$email_message = $body;
		$email_to = $to;
		$headers = "From: ".$email_from . "\r\n";
		$headers .= 'Cc: '.$cc . "\r\n";
//		$headers .= 'Bcc: nizam@apexfootwearltd.com' . "\r\n";
//		$headers .= 'Bcc: qnhossain@apexfootwearltd.com' . "\r\n";
		$headers .= 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
		$ok = @mail($email_to, $email_subject, $email_message, $headers);

		if($ok)
			{
				return true;
			}
		else
			{
				return false;
			}
		}




  ?>






<?php

function cn_credit_note_approval_pending_list(){

include('../admin/connection.php');
$user_id=$_SESSION["SESS_MEMBER_ID"];

/*	GET the request list for approval where status 2-release or 7-release after review */

$sql="select a.*, b.user_name as ib_responsible from tbl_cn_credit_note_master a LEFT OUTER JOIN  tbl_user b ON a.user_id=b.user_id where cn_status in(2,7) ";

$rs=odbc_exec($conn_db,$sql);

echo '<div class="box">
		<div class="box-header">
			<h2>Credit Note List For Approval</h2>

			<div class="box-icon">
						<a class="btn-close"><i class="fa fa-times"></i></a>
					</div><!--box-icon-->
		</div>
		<div class="box-content table-responsive">
		<table class="table table-condensed" >
			<thead>
				<tr>
					<th>CN No.</th>
					<th>Customer </th>
					<th>Season </th>
					<th>CN Type</th>
					<th>Discount Amount</th>
					<th>IB Responsable</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>';
		while(odbc_fetch_row($rs)){
			$cn_type=odbc_result($rs,"cn_type");
			$cn_no=odbc_result($rs,"cn_no");
			echo '<input type="hidden" name="cn_no" id="cn_no_'.$cn_no.'" value="'.$cn_no.'"><input type="hidden" name="cn_type" id="cn_type_'.$cn_no.'"  value="'.$cn_type.'">';
			echo '<tr>
					<td><a class="btn btn-primary"  target="__blank" id="' . $cn_no . '" href="?token=' . md5 ( "cn_print" ) . '&sl=' . odbc_result ( $rs, "cn_no" ) . '&cn_type=' . md5 ( $cn_type ) . '"><i class=" fa  fa-print" ></i></a>'.$cn_no.'</td>
					<td>'.odbc_result($rs,"cust_code").'</td>
					<td>'.odbc_result($rs,"season").'</td>
					<td>'.$cn_type.'</td>
					<td>'.round(odbc_result($rs,"total_discount"),2).'</td>
					<td>'.odbc_result($rs,"ib_responsible").'</td>
					<td><button class="cn_details" id="'.$cn_no.'" value="?token='.md5("cn_release").'&sl='.odbc_result($rs,"cn_no").'"><i class=" fa  fa-arrow-right" ></i></button>

						

					</td>
					
				</tr>';
		}
			
echo '
			</tbody>
		</table>
		</div>
	</div>
';



?>

	
<script type="text/javascript">
	
	$(function() {
				
		$("#cn_list_for_release").dataTable();

		$(".cn_details").on("click", function(e) {
		    var link = $(this).val();

		    e.preventDefault();
		    var sl=$(this).attr("id");
		    var cn_type=$("#cn_type_"+sl).val();

		    $.ajax({
		    	url:"credit_note_details.php",
		    	type:"GET",
		    	data:{sl:sl, cn_type:cn_type},
		    	success:function(result){

		    		$("<div>"+result+"</div>").dialog({
				    	title:"Credit Note Details",
				    	height:"auto",
				    	width:"100%",
				        buttons: {
		            "Approved": function() {


		            	$(" <div class='alert alert-warning'>Do you want to Approved this credit note??</div> ").dialog({
		            		position: ['center',20],
                            title: "Confirmation",
		            		buttons:{
		            			"Ok": function(){

		                			window.location = "?token=<?php echo md5('approval');?>&status=approved&sl="+sl;
		            			},
		            			"Cancel": function(){
		            				 $(this).dialog("close");
		            			}
		            		}
		            	})

		            },
		            "Review":function(){

		            	$(" <div class='alert alert-warning'>Do you want to send this credit note for Review??</div> ").dialog({
		            		position: ['center',20],
                            title: "Confirmation",
		            		buttons:{
		            			"Ok": function(){

		                			window.location = "?token=<?php echo md5('approval');?>&status=review&sl="+sl;
		            			},
		            			"Cancel": function(){
		            				 $(this).dialog("close");
		            			}
		            		}
		            	})
		            },
		            "Cancel": function() {
		                $(this).dialog("close");
		            }
		        }
		    });

		    	}
		    })


		});

	});
</script>

<?php 
} // End cn_credit_note_list_for_release 
 ?>


 <?php 

 function approval_process($status,$sl){

 	require("../admin/connection.php");

 	if($status=="approved"){

 		$SQL="UPDATE tbl_cn_credit_note_master SET cn_status=3 where cn_no=$sl";

 		odbc_exec($conn_db,$SQL);

	 		approved_email($status,$sl);


 	}else{ // status=="Review";

 		$SQL="UPDATE tbl_cn_credit_note_master SET cn_status=4 where cn_no=$sl";

 		odbc_exec($conn_db,$SQL);

 		approved_email($status,$sl);
 	}

 } //approval_process End

  ?>


  <?php 

  	function approved_email($status,$cn_no){

  	require("../admin/connection.php");

	$userid= $_SESSION['SESS_MEMBER_ID'];
	$username= $_SESSION['SESS_NAME'];
	$user_email= $_SESSION['SESS_EMAIL'];
	
	$email_body='';
	$r_email='';
	$r_name='';
	
	$to='';
	$cc='';
	$subject='';
	$r_notifi='';
 	if($status=="approved"){

 		$sql="SELECT * FROM tbl_user WHERE [user_area]='Commercial'";
 		$rs2=odbc_exec($conn_db,$sql);

 		
 		
 		while(odbc_fetch_row($rs2)){
 			$r_email.= odbc_result($rs2, "user_email")." ,";
 			$r_notifi.=odbc_result($rs2, "user_email")."' ,'";
 		} 
 		$r_email=rtrim($r_email," ,");
 		$r_notifi=rtrim($r_notifi,"' ,'");

 		$ib_user_id=ReturnFieldValue("tbl_cn_credit_note_master","cn_no=$cn_no","user_id");
 		$ib_email=ReturnFieldValue("tbl_user","user_id='$ib_user_id'","user_email");

		$to=$r_email;
		$cc=$user_email;
		$subject="Credit Note no. " .$cn_no. " approval notiticaton.";

	$email_body.='Dear Commercal Team ,<br />'
			.$username.	' has been approved a credit note for take your necessary step. Please see below for details.
			<br/>
			<br/>
			';	
	}else{



 		$ib_user_id=ReturnFieldValue("tbl_cn_credit_note_master","cn_no=$cn_no","user_id");
 		$ib_email=ReturnFieldValue("tbl_user","user_id='$ib_user_id'","user_email");
 		$ib_name=ReturnFieldValue("tbl_user","user_id='$ib_user_id'","user_name");

		$to=$ib_email;
		$cc=$user_email;
		$r_notifi=$ib_email;
		$subject="Credit Note no. " .$cn_no. " Review notiticaton.";

	$email_body.='Dear '.$ib_name.' ,<br />'
			.$username.	' has been sent a credit note for your review. Please see below for details.
			<br/>
			<br/>
			';	


	}



	$SQL="SELECT a.[sl]
      ,a.[cn_no]
      ,a.[cust_code]
      ,b.[cust_name]
      ,a.[payment]
      ,a.[ncd]
      ,a.[Commission1]
      ,a.[Commission2]
      ,a.[user_id]
      ,a.[entry_date]
      ,a.[season]
      ,a.[cn_type]
      ,a.[cn_status]
      ,a.[total_discount]
  	FROM [tbl_cn_credit_note_master] a
	LEFT OUTER JOIN tbl_customer b
	ON a.cust_code=b.cust_code
   	WHERE cn_no=$cn_no";

	$rs=odbc_exec($conn_db,$SQL);
	

		$email_body.='<table class="table table-bordered table-condensed">
			<tr>
				<th>Season</th>
				<th>Customer</th>
				<th>Credit Note Type</th>
				<th>Discount Amout</th>
				
			</tr>
		';
	
		WHILE(odbc_fetch_row($rs)){
				
				
					$email_body.= '<tr>
									<td>'.odbc_result($rs,"season").'</td>
									<td>'.odbc_result($rs,"cust_name").'</td>
									<td>'.odbc_result($rs,"cn_type").'</td>
									<td>'.round(odbc_result($rs,"total_discount")).'</td>
									
								 </tr>';
					}
				$email_body.='</table>';
			
		 $email_body.=' <br>
						To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/>
						<br/>
						Thanks.<br>
						Order Management System
						<br/>

						<br/>
						<i>*** This is system generated notification. Please do not reply. ***</i>';

		 $email_body;
		

		$email_message=$email_body;
		
//	e_mail($to,$cc,$subject,$email_message);
	
	
	
 
	$e_code= uniqid();
	$user_id=$_SESSION['SESS_MEMBER_ID'];	

	$d_time= date('Y-m-d H:i:s');

	 $SQL="INSERT INTO [tbl_email]
	           ([e_from]
	           ,[e_sub]
	           ,[e_body]
	           ,[e_code]
	           ,[entry_date])
	     VALUES
	           ('$cc'
	           ,'$subject'
	           ,'$email_message'
	           ,'$e_code'
			   ,'$d_time')";

	odbc_exec($conn_db,$SQL);

	$eml=$r_notifi."','".$cc;

	$sql="SELECT[sl]
	      ,[user_id]
	      ,[user_name]
	      ,[user_pass]
	      ,[user_email]
	      ,[user_level]
	      ,[user_area]
	  FROM [tbl_user]
	  WHERE user_email in('$eml')
	  ";
	  
	$rs=odbc_exec($conn_db,$sql);

	$value="(
	      '$e_code'
	      ,'$to'
	      ,'$user_id'
	      ,1
	      ,'$d_time'),";

	while (odbc_fetch_row($rs)){
		$e_user_id=odbc_result($rs,'user_id');
		$e_user_email=odbc_result($rs,'user_email');
		
		$value.=" (
	      '$e_code'
	      ,'$e_user_email'
	      ,'$e_user_id'
	      ,1
	      ,'$d_time'),";
		
	}
	$value= rtrim($value,",");

	$Query="INSERT INTO [tbl_email_status]
	           ([e_code]
	           ,[e_receiver]
	           ,[e_receiver_id]
	           ,[e_status]
	           ,[e_update])
	     VALUES
	           $value
	";

	odbc_exec($conn_db,$Query);
		


  	} 
  ?>