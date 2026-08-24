<?php



function so_code_pdf($html,$orientation,$filename){


    require_once('mpdf/mpdf.php');
    
// Define a page size/format by array - page will be 190mm wide x 236mm height
$mpdf=new mPDF('utf-8', array(54,28));
    $mpdf->useAdobeCJK=true;
    $mpdf->SetAutoFont(AUTOFONT_ALL);
    
     $mpdf->AddPage($orientation, // L - landscape, P - portrait
            '', '', '', '',
            0, // margin_left
            2, // margin right
            3, // margin top
            2, // margin bottom
            0, // margin header
            0); // margin footer */

           
    $mpdf->SetAutoFont(AUTOFONT_ALL);
  // LOAD a stylesheet
 //   $mpdf->WriteHTML('',1); // The parameter 1 tells that this is css/style only and no body/html/text

   $mpdf->WriteHTML($html,2);
 
        $mpdf->Output('./temp/' . $filename . '.pdf', 'F');
       print "<embed src='./temp/" . $filename . ".pdf' height=600px width=100%>";
}