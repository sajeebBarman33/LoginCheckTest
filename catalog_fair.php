

<style>
table {
    border-collapse: collapse;
}

table, td, th {
    border: 1px solid black;
}
</style>

<?php
include "admin/connection.php";

$season = $_REQUEST["ord_season"];
$season_year = $_REQUEST["ord_season_year"];
$apex_sales_part =$_REQUEST["article"];
$last = $_REQUEST["last"];
$gender = $_REQUEST["gender"];
//echo"apex sales Part . $apex_sales_part. ";
//$gender ='MEN';
$serialNo=0;

$title = getcwd ();

	
	  $condition = "";
	  if($season !=" " && $season_year !="")
	  $condition .= " AND tbl_fair_sample_recap.season='$season' AND tbl_fair_sample_recap.season_year= $season_year";
	  if ($apex_sales_part != "")
	 	$condition .= " AND tbl_fair_sample_recap.article='$apex_sales_part'";
      if ($last != "")
	 	$condition .= " AND tbl_fair_sample_recap.last='$last'";
	
	 if ($gender != "")
	 	$condition .= " AND tbl_fair_sample_recap.gender='$gender'";
	



$query=" SELECT tbl_fair_sample_recap.article,tbl_fair_sample_recap.collection
 FROM   AFLDB.dbo.tbl_fair_sample_recap tbl_fair_sample_recap where tbl_fair_sample_recap.status='ACTIVE'  $condition 
 ORDER BY tbl_fair_sample_recap.last, tbl_fair_sample_recap.article ";

$filename = 'rpt_catalog';
	
	$daterange = $season.$season_year;
	//echo $title;
	//echo $query;
	//echo $daterange;
	  crystalreport ( $filename, $query, $title, $daterange );
	 
function crystalreport($filename, $query, $title, $daterange, $output_name=Null, $show="") {
	$date = date("Y-m-d h:i:sa");
    $b = $filename;
   // $username = $_SESSION['SESS_NAME'];
   $username ='Sajeeb';
   
    if($output_name==Null){
    $pdf_file = $b ;
    }else{
    $pdf_file = $output_name;
    }

    $t = $title;

    $companyName = "Apex Footwear Limited.";
    $address = "House # 6, Lane # 137, Gulshan 1, Dhaka.";


    $my_report = "";
    $my_pdf = "";
    $my_report = getcwd() . "\\crystal\\" . $b . ".rpt"; //rpt source file
    $my_pdf = getcwd() . "\\temp_catalog\\" . $pdf_file . ".pdf"; // RPT export to pdf file

    $filename = "temp_catalog/" . $pdf_file . ".pdf";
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
<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong><i>Information </i></strong> It appears you do not have PDF support in this web browser.<a href="temp_catalog/' . $pdf_file . '.pdf" target="_blank">Click here to download the document.</a></div>
';
if($show!=""){
    print "<embed src='temp_catalog/" . $pdf_file . ".pdf' height=600px width=100%>";
}
}	
?>
