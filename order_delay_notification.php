
<?php

if (isset($_GET["notification"]) && $_GET["notification"] == "order_delay") {

    order_delay_body();
	exit;
}



function order_delay_table() {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND user_id='$user_id' ";
	}

	$q = "select cd_month,cust_name,last,user_id,totalqty,delay_days from (Select DATENAME(month, cd_date)as 'cd_month',cust_name,last,user_id,totalqty,
    datediff(day,cd_date,pd_date)as delay_days from tbl_order  where datediff(month, cd_date, getdate()) between -1 and 1 and pd_date>cd_date and rd_date =' '
    union all
    Select DATENAME(month, cd_date)as 'cd_month',cust_name,last,user_id,totalqty,
    datediff(day,cd_date,pd_date)as delay_days 
    from tbl_order   where datediff(month, cd_date, getdate()) between -1 and 1 and rd_date>cd_date and rd_date !='') p where delay_days !=0 and delay_days>0 order by cd_month";
	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> CD MONTH  </th>
			<th> CUSTOMER NAME  </th>
			<th> LAST </th>
			<th> AC OWNER </th>
			<th> QUANTITY  </th>
			<th> DELAY DAYS </th>
			</tr></thead> <tbody>';
	

	while ($r = odbc_fetch_array($rs)) {
		$ac = $r["user_id"];
		$cd_month = $r['cd_month'];
        $cust_name = $r['cust_name'];
        $last = $r['last'];
        $ac_owner = $r['user_id'];
        $qty = $r['totalqty'];
        $delay = $r['delay_days'];

		$table .= '
			<tr>
				
				<td style="text-align:center;">'. $cd_month .'</td>
				<td style="text-align:center;">' . $cust_name . '</td>
				<td style="text-align:center;">' . $last . '</td>
				<td style="text-align:center;">' . $ac_owner . '</td>
				<td style="text-align:center;">' . $qty . '</td>
				<td style="text-align:center;">'.$delay.'</td>
			</tr>';

	}
	$table .= '</tbody><table>';
			

	return $table;
}






function order_delay_body() {

	include "include/function_common.php";

	//$curr_season=ReturnFieldValue("tbl_serial_manage","","season");
	//$curr_season_year=ReturnFieldValue("tbl_serial_manage","","season_year");
	//$ord_season = 'SS';
	//$ord_season_year = 22;
	$delay_table = order_delay_table();
	
	$html = generate_mail_body($delay_table);

	include "admin/connection.php";
	$query="SELECT email FROM tbl_order_cycle_mail_receipent WHERE mail_id='GLOBAL DELAY REPORT' ";

	$rs=odbc_exec($conn_db,$query);

	$receipent="";
	while(odbc_fetch_row($rs)){
		$receipent.=odbc_result($rs,"email").",";
	}

	$cc_to=array();
	while (odbc_fetch_row($rs))
		{
			$r_email	= odbc_result($rs,"email");
			$c=$r_email;
			$cc_to[] = $c;		
		}

	$cc = implode(", ", $cc_to);

	$receipent=rtrim($receipent,",");

	 $receipent;




	//	echo $html;

	e_mail($receipent, "", "GLOBAL DELAY REPORT", $html);

//account_owner_opening_body($curr_season, $curr_season_year);

}

function account_owner_opening_body($curr_season, $curr_season_year) {

	include "admin/connection.php";

	$sql = "SELECT user_id,email FROM tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING'";

	$r = odbc_exec($conn_db, $sql);

	while (odbc_fetch_row($r)) {
		$e_mail = odbc_result($r, "email");
		$user_id = odbc_result($r, "user_id");

		$delay_table = order_delay_table($user_id);
		$html = generate_mail_body($delay_table);


		$subject = "ORDER DELAY INFO - ".strtoupper($user_id);

		//$e_mail="abid@apexfootwearltd.com";
			e_mail($e_mail, "", $subject, $html);

	}

}

function generate_mail_body($delay_table) {
	$html = '

		<!DOCTYPE html>
		<html>
		<head>
			<meta charset="utf-8">
			<title></title>
		</head>
		<body>

			<style type="text/css">
				/* CLIENT-SPECIFIC STYLES */
				body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
				table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
				img { -ms-interpolation-mode: bicubic; }

				/* RESET STYLES */
				img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
				table { border-collapse: collapse !important; }
				body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
			</style>

			<div id="email" style="width:800px;margin: auto;background:white;">


		<!-- Header -->
		
		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A4BD" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Delay Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Delay Days -->

		' . $delay_table . '
		<br/>

		

		
		<!-- Footer -->
		<table role="presentation"  width="100%" cellspacing="0">
			<tr>
				<td style="padding: 10px 10px;">
					<p style="margin:0 0 12px 0; font-size:16px; line-height:24px; color: #99ACC2; font-family:Avenir"> Updated at ' . date("Y L d h:m:i") . '</p>
				</td>
				</tr>
			</table>
		</div>

		</body>
		</html>';

	return $html;
}


function e_mail($to, $cc, $subject, $body) {

	

	$email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
	$email_subject = $subject;
	$email_message = $body;
	$email_to = $to;
	$headers = "From: " . $email_from . "\r\n";
	$headers .= 'Cc: ' . $cc . "\r\n";
	
//	$headers .= 'Bcc: debraj.ghosh@apexfootwearltd.com' . "\r\n";
	//$headers .= 'Bcc: mojjammal.hoque@apexfootwearltd.com' . "\r\n";
	$headers .= 'Bcc: sajeeb.kumar@apexfootwearltd.com' . "\r\n";
	$headers .= 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
	$ok = @mail($email_to, $email_subject, $email_message, $headers);

	if ($ok) {
		return true;
	} else {
		return false;
	}
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Order Delay Days Notification</title>
	<style type="text/css">

@import url(https://fonts.googleapis.com/css?family=Titillium+Web:400,200,200italic,300,300italic,900,700italic,700,600italic,600,400italic);

body {
  font-family: 'Titillium Web', cursive;
  width: 800px;
  margin: 0 auto;
  text-align: center;
  color: white;
  background: #222;
  font-weight: 100;
}

div {
  display: inline-block;
  line-height: 1;
  padding: 20px;
  font-size: 40px;
}

span {
  display: block;
  font-size: 20px;
  color: white;
}

.days {
  font-size: 100px;
  color: #db4844;
}
.hours {
  font-size: 100px;
  color: #f07c22;
}
.minutes {
  font-size: 100px;
  color: #f6da74;
}
.seconds {
  font-size: 50px;
  color: #abcd58;
}
	</style>
	<script type="text/javascript" src="js/jquery.js"></script>
</head>
<body>

<h1>Order Delay Information</h1>

<h2>Next <strong style="font-size: xx-large;">Opening</strong> after </h2>
<h1 id="delay_process"></h1>

<div id="stimer">
  <div id="sdays" class="days"></div>
  <div id="shours" class="hours"></div>
  <div id="sminutes" class="minutes"></div>
  <div id="sseconds" class="seconds"></div>
</div>

<br/>


</body>
<script>


var interval_time=1000;

function order_delay(){
	$.ajax({
		url:"order_delay_notification.php",
		type:"GET",
		data:{"notification":"order_delay"},
		beforeSend:function(){
			$("#delay_process").html("Processing");
			interval_time=0;
		},
		success:function(){
			$("#delay_process").html("");
			interval_time=1000;
		}
	})
}





function openingTimer() 
{

	//		var endTime = new Date("29 April 2118 10:50:50 GMT+06:00");
		var endTime = new Date("29 April 2118  16:05:00 GMT+06:00");
			endTime = (Date.parse(endTime) / 1000);

			var now = new Date();
			now = (Date.parse(now) / 1000);

			var timeLeft = endTime - now;

			var days = Math.floor(timeLeft / 86400);
			var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
			var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600 )) / 60);
			var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));

			if (hours < "10") { hours = "0" + hours; }
			if (minutes < "10") { minutes = "0" + minutes; }
			if (seconds < "10") { seconds = "0" + seconds; }

			//$("#sdays").html(days + "<span>Days</span>");
			$("#shours").html(hours + "<span>Hours</span>");
			$("#sminutes").html(minutes + "<span>Minutes</span>");
			$("#sseconds").html(seconds + "<span>Seconds</span>");


		if(hours=="00" && minutes=="00" && seconds=="00"){

			order_delay();
	
		}

}

var x=setInterval(function() {
	openingTimer();
	//closingTimer();
}, interval_time);

</script>
</html>
