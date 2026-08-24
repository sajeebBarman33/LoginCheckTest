<?php

//		ini_set('smtp_port',25);
//		ini_set('SMTP','mail.apexpharmabd.com');
//		ini_set('sendmail_from','abid@apexpharmabd.com');
		
		$email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
		$email_subject = "test mail form server";
		$email_message = "test mail";
		$email_to = 'abid06@gmail.com';
		$headers = "From: ".$email_from . "\r\n";
//		$headers .= 'Cc: '.$cc . "\r\n";
//		$headers .= 'Bcc: nizam@apexfootwearltd.com' . "\r\n";
//		$headers .= 'Bcc: qnhossain@apexfootwearltd.com' . "\r\n";
//		$headers .= 'MIME-Version: 1.0' . "\r\n";
//		$headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
		$ok = @mail($email_to, $email_subject, $email_message, $headers);

		if($ok)
			{
				echo "Mail Send Successfully";
			//	return true;
			}else{
				echo "mail send fail.";
			}
	?>	