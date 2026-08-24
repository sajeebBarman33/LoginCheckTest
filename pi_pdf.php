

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


$cust_name = $_REQUEST["cust_name"];
$bank_name = $_REQUEST["bank_name"];
//echo"apex sales Part . $apex_sales_part. ";
//$gender ='MEN';
$serialNo=0;

$title = getcwd ();

	
	  $condition = "";
	  if($cust_name !=" ")
	  $condition .= " AND view_PI_generation.cust_name='$cust_name'";
	 // if($season !=" " && $season_year !="")
	 // $condition .= " AND tbl_fair_sample_recap.season='$season' AND tbl_fair_sample_recap.season_year= $season_year";
	 // if ($apex_sales_part != "")
	// 	$condition .= " AND tbl_fair_sample_recap.article='$apex_sales_part'";
    //  if ($last != "")
	// 	$condition .= " AND tbl_fair_sample_recap.last='$last'";
	
	// if ($gender != "")
	// 	$condition .= " AND tbl_fair_sample_recap.gender='$gender'";
	



$query="SELECT view_PI_generation.totalqty, view_PI_generation.Total_cost, view_PI_generation.CBM, view_PI_generation.cust_name, view_PI_generation.NCD, view_PI_generation.discount, view_PI_generation.currency, view_PI_generation.Net_weight, view_PI_generation.Gross_weight, view_PI_generation.po_ref_no, view_PI_generation.price, view_PI_generation.Size_range, view_PI_generation.carton_qty, view_PI_generation.cd_date, view_PI_generation.order_receive_date, view_PI_generation.cust_item_no, view_PI_generation.apex_sales_part
 FROM   AFLDB.dbo.view_PI_generation view_PI_generation Where view_PI_generation.order_status=1 and view_PI_generation.pi_status=1 $condition order by view_PI_generation.cd_date";

$filename = 'PI_PDF';
	
	//$daterange = $season.$season_year;
	$daterange = 'AW24';
	//echo $title;
	//echo $query;
	//echo $daterange;
	  crystalreport ( $filename, $query, $bank_name, $daterange );
	  
	   $updateQuery1 = "Update tbl_pi_list set pi_status=2 where cust_name='$cust_name' and pi_status=1";
	  
	  $result1 = odbc_exec($conn_db,$updateQuery1);
	  
	  $updateQuery = "Update tbl_pi_main set bank_name='$bank_name',pi_status=2 where  pi_status=1";
	  
	  $result = odbc_exec($conn_db,$updateQuery);
	  
	 
function crystalreport($filename, $query, $bank_name, $daterange, $output_name=Null, $show="") {
	$date = date("Y-m-d h:i:sa");
    $b = $filename;
   // $username = $_SESSION['SESS_NAME'];
   $username ='Sajeeb';
   
    if($output_name==Null){
    $pdf_file = $b ;
    }else{
    $pdf_file = $output_name;
    }

    $t = $bank_name;

    $companyName = "Apex Footwear Limited.";
    $address = "House # 6,Road # 137,Block#SE(D),Gulshan 1,Dhaka-1212.";
	$tel = "Tel. +88028820300/8828258" ;
   // $tel .="Email. marketing@apexfootwearltd.com";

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
    $res = @$field->SetCurrentValue($tel); //companyName //$tel

    $field2 = $creport->ParameterFields(2);
    $res = @$field2->SetCurrentValue($companyName); //address

    $field3 = $creport->ParameterFields(3);
    $res = @$field3->SetCurrentValue($address);


    $field4 = $creport->ParameterFields(4);
    $res = @$field4->SetCurrentValue($bank_name);
	
	//$field5 = $creport->ParameterFields(5);
  //  $res = @$field5->SetCurrentValue();

   // $field5 = $creport->ParameterFields(5);
  //  $res = @$field5->SetCurrentValue($username);
     // $res = @$field5->SetCurrentValue('abid');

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
