<?php

function sendEmailBulk($to,$cc,$subject,$message){
	if(file_exists('PHPMailer/src/phpmailer.php')){
		require 'PHPMailer/src/phpmailer.php';
		require 'PHPMailer/src/smtp.php';
	}
else{
	require '../PHPMailer/src/phpmailer.php';
    require '../PHPMailer/src/smtp.php';
}
 
// Create a new PHPMailer instance
$mail = new PHPMailer\PHPMailer\PHPMailer;

// Set up SMTP
$mail->isSMTP();
$mail->Host = 'mail.apexfootwearltd.com'; // Your SMTP server
$mail->SMTPAuth = true;
$mail->Username = 'ordermanage@apexfootwearltd.com'; // SMTP username
$mail->Password = 'oms2014'; // SMTP password
$mail->SMTPSecure = 'ssl'; // Enable TLS encryption, `ssl` also accepted
$mail->Port = 465; // TCP port to connect to

// Set up email
$mail->setFrom('ordermanage@apexfootwearltd.com', 'Order Management System');

//foreach ($cc as $ccAddress) {
 //   $mail->addAddress($cc);
 //   echo $cc;
//}
//$mail->addAddress($to);
//$mail->addAddress('sajeeb.kumar@apexfootwearltd.com', 'Recipient Name'); // Add a recipient
//$mail->addCC($to);
///$mail->addReplyTo('your_email@example.com', 'Your Name'); // Add a reply-to address
$mail->addAddress($to);
//$mail->addCC($cc);
$ccRecipients = explode(',', $cc);
    foreach ($ccRecipients as $ccRecipient) {
        $mail->addCC(trim($ccRecipient));
    }
$mail->isHTML(true); // Set email format to HTML
$mail->Subject = $subject;
$mail->Body =$message;

// Send the email
if (!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
  //  echo 'Message has been sent';
}
}
	///----- Crystal report ---->

function home_s(){

?>

<div class="sidebar">

			<ul>
				
				<button class="btn">
				<li ><a  href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				</button>
				<br />
			<!--	
				<li><a href="#"><img alt="" src="images/order.png" title="Order"></a></li>
				<li><a href="#"><img alt="" src="images/quotes24x24.png" title="Quotes"></a></li>
				<li><a href="#"><img alt="" src="images/invoices24x24.png" title="Invoices"></a></li>
				<li><a href="#"><img alt="" src="images/payments24x24.png" title="Payments"></a></li>
			-->
			</ul>

		</div>
<?php

}
	

	

function encode_soCode($shop_order_no){

	$so = explode("-", $shop_order_no);
		$so[0];
		$so[1];
		$so[2];
		$season=substr($so[2], 0,2);
		$seasoncode=2;
		if($season=="SS"){
			$seasoncode=1;
		}else{
			$seasoncode=2;
		}
		$season_year=substr($so[2], 2,4);

 	$num_code=$so[0].$so[1].$seasoncode.$season_year;

 return strtoupper(dechex($num_code));

}

function decode_soCode($so_code){

	$num_code= hexdec($so_code);
	$len=strlen($num_code);
	$ord=substr($num_code, 0,4);
	$seq=substr($num_code, 4,$len-7);
	$seasoncode=substr($num_code, $len-3,1);
	$season='AW';
	if($seasoncode==1){
		$season='SS';
	}else{
		$season='AW';
	}

	$season_year=substr($num_code, $len-2,2);
	return $shop_order_no=$ord."-".$seq."-".$season.$season_year;

}
	
	
function crystalreport($filename, $query, $title, $daterange, $output_name=Null, $show="") {
    $b = $filename;
    $username = $_SESSION['SESS_NAME'];
    if($output_name==Null){
    $pdf_file = $b . "_" . $_SESSION['SESS_MEMBER_ID'];
    }else{
    $pdf_file = $output_name. "_" . $_SESSION['SESS_MEMBER_ID'];
    }

    $t = $title;

    $companyName = "Apex Footwear Limited.";
    $address = "House # 6, Lane # 137, Gulshan 1, Dhaka.";


    $my_report = "";
    $my_pdf = "";
    $my_report = getcwd() . "\\crystal\\" . $b . ".rpt"; //rpt source file
    $my_pdf = getcwd() . "\\temp\\" . $pdf_file . ".pdf"; // RPT export to pdf file

    $filename = "temp/" . $pdf_file . ".pdf";
    if (file_exists($filename)) {
        unlink($filename);
    }
    /*
      $OBJ="CrystalReports115.ObjectFactory.1";
      $ObjectFactory= new COM($OBJ) or die ("Error on load"); // call COM port
      $crapp = $ObjectFactory-> CreateObject("CrystalDesignRunTime.Application"); // create an instance for Crystal
      $creport = $crapp->OpenReport($my_report, 1); // call rpt report
     */


    $creport = new com("CrystalRuntime.Application.11") or die("cannot load cr com");

    $creport = $creport->OpenReport($my_report, 1);

    $DSNName = "odbc_afldb";
    $creport->DiscardSavedData;
    $creport->Database->Tables(1)->SetLogOnInfo($DSNName, "AFLDB", "sa", "admin@123");

    $Query = $query;

    $creport->EnableParameterPrompting = 0;
    $creport->SQLQueryString = $Query;


    $field = $creport->ParameterFields(1);
    $res = @$field->SetCurrentValue($companyName);

    $field2 = $creport->ParameterFields(2);
    $res = @$field2->SetCurrentValue($address);

    $field3 = $creport->ParameterFields(3);
    $res = @$field3->SetCurrentValue($t);


    $field4 = $creport->ParameterFields(4);
    $res = @$field4->SetCurrentValue($daterange);

    $field5 = $creport->ParameterFields(5);
    $res = @$field5->SetCurrentValue($username);

    $creport->ReadRecords();
    $creport->ExportOptions->DiskFileName = $my_pdf; //export to pdf
    $creport->ExportOptions->PDFExportAllPages = true;
    $creport->ExportOptions->DestinationType = 1; // export to file
    $creport->ExportOptions->FormatType = 31; // PDF type
//$o_CrReport->ExportOptions->FormatType = 31; // 31 = PDF, 36 = XLS, 14 = DOC


    $creport->Export(false);
    $creport = null;
    $crapp = null;
    $ObjectFactory = null;


    echo'
<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong><i>Information </i></strong> It appears you do not have PDF support in this web browser.<a href="temp/' . $pdf_file . '.pdf" target="_blank">Click here to download the document.</a></div>
';
if($show!=""){
    print "<embed src='temp/" . $pdf_file . ".pdf' height=600px width=100%>";
}
}

////--- end
//---------------------------------




//*****

function xls_crystalreport($filename,$query,$title,$daterange)
{

$b=$filename;
$username=$_SESSION['SESS_NAME'];	
$pdf_file=$b."_".$_SESSION['SESS_MEMBER_ID'];


$t=$title;

$companyName="Apex Footwear Limited.";
$address="House # 6, Lane # 137, Gulshan 1, Dhaka.";


$my_report="";
$my_pdf="";
$my_report = getcwd()."\\crystal\\".$b.".rpt"; //rpt source file
$my_pdf = getcwd()."\\temp\\".$pdf_file.".xls"; // RPT export to pdf file
$OBJ="CrystalReports115.ObjectFactory.1";
$ObjectFactory= new COM($OBJ) or die ("Error on load"); // call COM port
$crapp = $ObjectFactory-> CreateObject("CrystalDesignRunTime.Application"); // create an instance for Crystal

$creport = $crapp->OpenReport($my_report, 1); // call rpt report

$DSNName = "odbc_afldb";
$creport->DiscardSavedData;
$creport->Database->Tables(1)->SetLogOnInfo ($DSNName, "AFLDB", "web", "admin@123");

$Query= $query;

$creport->EnableParameterPrompting = 0;
$creport->SQLQueryString = $Query;


$field=$creport->ParameterFields(1);
$res=@$field->SetCurrentValue($companyName);

$field2=$creport->ParameterFields(2);
$res=@$field2->SetCurrentValue($address);

$field3=$creport->ParameterFields(3);
$res=@$field3->SetCurrentValue($t);


$field4=$creport->ParameterFields(4);
$res=@$field4->SetCurrentValue($daterange);

$field5=$creport->ParameterFields(5);
$res=@$field5->SetCurrentValue($username);

$creport->ReadRecords();
$creport->ExportOptions->DiskFileName=$my_pdf; //export to pdf
$creport->ExportOptions->PDFExportAllPages=true;
$creport->ExportOptions->DestinationType=1; // export to file
$creport->ExportOptions->FormatType=29; // excel type

//$o_CrReport->ExportOptions->FormatType = 31; // 31 = PDF, 36 = XLS, 14 = DOC


$creport->Export(false);
$creport = null;
$crapp = null;
$ObjectFactory = null;


echo'
<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong><i>Information </i></strong> It appears you do not have PDF support in this web browser.<a href="temp/'.$pdf_file.'.pdf" target="_blank">Click here to download the document.</a></div>
';
/*
//print "<embed src='temp/".$pdf_file.".xls' height=600px width=100%>";
*/

}


function ReturnFieldValue($Table,$Condition,$returnField)
{
	if(file_exists("admin/connection.php")){
		include('admin/connection.php');		
	}else if(file_exists("../admin/connection.php")){
		include('../admin/connection.php');
	}else{
		include('../../admin/connection.php');
	}
$value="";
	if(isset($Table) && isset($returnField))
	{
		if(isset($Condition)&&$Condition!="")
		{
			$query="SELECT $returnField FROM $Table WHERE $Condition";
		}
		else
		{
		$query="SELECT $returnField FROM $Table";
		}
		
		$result=odbc_exec($conn_db,$query);
		
		$i=0;
		while (odbc_fetch_array($result))
		{
			$value=odbc_result($result,1);
			$i++;
		}
	
	}
	
	return $value;
	
}



function ReturnFieldValueIFS($Table,$Condition,$returnField)
{
	if(file_exists("admin/connection.php")){
		include('admin/connection.php');		
	}else if(file_exists("../admin/connection.php")){
		include('../admin/connection.php');
	}else{
		include('../../admin/connection.php');
	}
$value="";
	if(isset($Table) && isset($returnField))
	{
		if(isset($Condition)&&$Condition!="")
		{
			$query="SELECT $returnField FROM $Table WHERE $Condition";
		}
		else
		{
		$query="SELECT $returnField FROM $Table";
		}

		$result=odbc_exec($conn_ifs,$query);
		
		$i=0;
		while (odbc_fetch_array($result))
		{
			$value=odbc_result($result,1);
			$i++;
		}
	
	}
	
	return $value;
	
}


function SeekRecord($Table,$Condition)
{
	if(file_exists("admin/connection.php")){
		include('admin/connection.php');		
	}else if(file_exists("../admin/connection.php")){
		include('../admin/connection.php');
	}else{
		include('../../admin/connection.php');
	}
	if(isset($Table)){
		if(isset($Condition)){
			$query="SELECT * FROM $Table WHERE $Condition";
		}else{
		$query="SELECT * FROM $Table";
		}
		
		$result=odbc_exec($conn_db,$query);
		$num= best_odbc_num_rows($result);
		if($num>0){
			return true;
		}else{
			return false;
		}
	}
}


function SeekRecord_ifs($Table, $Condition) {
	if(file_exists("admin/connection.php")){
		include('admin/connection.php');		
	}else if(file_exists("../admin/connection.php")){
		include('../admin/connection.php');
	}else{
		include('../../admin/connection.php');
	}

	if (isset($Table)) {
		if (isset($Condition)) {
			$query = "SELECT * FROM $Table WHERE $Condition";
		} else {
			$query = "SELECT * FROM $Table";
		}
				
		$result = odbc_exec($conn_ifs, $query);
		$num = best_odbc_num_rows($result);
		if ($num > 0) {
			return true;
		} else {
			return false;
		}
	}
}
function best_odbc_num_rows($r1)  {

ob_start(); // block printing table with results

(int)$number=odbc_result_all($r1);

ob_clean(); // block printing table with results

return $number;

}


function message($msg){
	
echo ' <script type="text/javascript" language="javascript">
	alert("'.$msg.'")  
</script>';

}




	function clean($str) {
	 return	$str = @trim($str);
	//	if(get_magic_quotes_gpc()) {
	//		$str = stripslashes($str);
	//	}
	//	return mysql_real_escape_string($str);
	}


	
	function fetch2DArray($res){    
		$i = 0;
		$j = 0;

		$toReturn = "";
		
		while(odbc_fetch_row($res))
		{
		
			for ($j = 1; $j <= odbc_num_fields($res); $j++)
			{        
				 $field_name = strtoupper(odbc_field_name($res, $j));
				 $ar[$field_name] = odbc_result($res, $field_name);
			}

			$toReturn[$i] = $ar;
			$i++;
		}
		return $toReturn;    
	}

	
	function filter_by_value ($array, $index, $value){ 
	$newarray=array();
        if(is_array($array) && count($array)>0)  
        { 
            foreach(array_keys($array) as $key){ 
                $temp[$key] = $array[$key][$index]; 
                 
                if ($temp[$key] == $value){ 
                    $newarray[$key] = $array[$key]; 
                } 
            } 
          } 
      return $newarray; 
    } 
	
	
	
	
function image_format_convert($img_path){
 
//$img_src=getBaseUrl().$saveto;
$img_src=$img_path;
  $x = getimagesize($img_src);

   $typeok = TRUE;
  switch($x['mime'])
  {
  case "image/gif": $src = imagecreatefromgif($img_src); break;
  case "image/jpeg": // Both regular and progressive jpegs
  case "image/pjpeg": $src = imagecreatefromjpeg($img_src); break;
  case "image/png": $src = imagecreatefrompng($img_src); break;
  default: $typeok = FALSE; break;
  }
  if ($typeok){
  list($w, $h) = getimagesize($img_src);
  $max = 500; 
  // you can change this to desired product for height and width.
  $tw = $w;
  $th = $h;
  if ($w > $h && $max < $w)
  {      
  $th = $max / $w * $h;
  $tw = $max;
  }
  elseif ($h > $w && $max < $h)      
  {
  $tw = $max / $h * $w;
  $th = $max;
  }
  elseif ($max < $w)
  {
  $tw = $th = $max;
  }
  $tmp = imagecreatetruecolor($tw, $th);      
  imagecopyresampled($tmp, $src, 0, 0, 0, 0, $tw, $th, $w, $h);
  imageconvolution($tmp, array( // Sharpen image
  array(-1, -1, -1),
  array(-1, 16, -1),
  array(-1, -1, -1)
  ), 8, 0);
  imagejpeg($tmp, $img_path);
  imagedestroy($tmp);
  imagedestroy($src);

  }
  }

  
  function getBaseUrl() 
{
	// output: /myproject/index.php
	$currentPath = $_SERVER['PHP_SELF']; 
	
	// output: Array ( [dirname] => /myproject [basename] => index.php [extension] => php [filename] => index ) 
	$pathInfo = pathinfo($currentPath); 
	
	// output: localhost
	$hostName = $_SERVER['HTTP_HOST']; 
	
	// output: http://
	$protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https://'?'https://':'http://';
	
	// return: http://localhost/myproject/
	return $protocol.$hostName.$pathInfo['dirname']."/";
}
	


function ODBCToHTMLTable($res, $sTable, $sRow)
{$cFields = odbc_num_fields($res);
$strTable = "<table $sTable ><thead><tr>";  
for ($n=1; $n<=$cFields; $n++)
   {$strTable .= "<th $sRow><b>". strtoupper(str_replace("_", " ", odbc_field_name($res, $n))) . "</b></th>";}
   $strTable .= "</tr></thead><tbody>";
   while(odbc_fetch_row($res))
   { $strTable .= "<tr>";
      for ($n=1; $n<=$cFields; $n++)
             {$cell = odbc_result($res, $n);
    if ($cell=='') {$strTable .= "<td $sRow>&nbsp;</td>";}
             else {$strTable .= "<td $sRow>". $cell . "</td>";}}
     $strTable .= "</tr>";}
$strTable .= "</tbody></table>";
Return $strTable;} 

function getAdvertEndDate ($ad_startdate, $ad_duration){
    return date("Y-m-d", strtotime($ad_startdate) + ($ad_duration * 86400));
}

	
	
 function flip_row_col_array($array) {
    
    $out = array();
    
    foreach ($array as  $rowkey => $row) {
      
        foreach($row as $colkey => $col){
            $out[$colkey][$rowkey]=$colkey;
            $out[$colkey][$rowkey]=$col;
        }
    }
    return $out;
}

function build_table($array,$stable,$align=null) {
    // start table
    $html = '<table '.$stable.' >';
   if($align!="rotate"){
        $html .= sprintf("<tr><th>%s</th></tr>", join("</th><th>", array_keys($array[0])));
		}

    // data rows
    foreach( $array as $key=>$value){
        $html .= '<tr>';
		 if($align=="rotate"){
		 $html .= '<th>' . strtoupper(str_replace("_", " ", $key)) . '</th>';
		 }
        foreach($value as $key2=>$value2){
            $html .= '<td>' . $value2 . '</td>';
        }
        $html .= '</tr>';
    }

    // finish table and return it

    $html .= '</table>';
    return $html;
} 



	?>

