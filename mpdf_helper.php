<?php



function pdf_create($html, $filename, $stream = FALSE,$orientation='P',$header, $footer, $m_top=20,$stylesheet="")
{
	
    require_once('mpdf/mpdf.php');
    
   
    //$mpdf = new mPDF('utf-8');
    
    $mpdf=new mPDF();
    $mpdf->useAdobeCJK=true;
    $mpdf->SetAutoFont(AUTOFONT_ALL);
    //$mpdf->SetAutoPageBreak(false);
    $mpdf->SetHTMLHeader($header);
    
    $mpdf->SetHTMLFooter($footer);
    
    
     $mpdf->AddPage($orientation, // L - landscape, P - portrait
            '', '', '', '',
            10, // margin_left
            10, // margin right
            $m_top, // margin top
            12, // margin bottom
            5, // margin header
            5); // margin footer */

           // $mpdf->WriteHTML($html);
          //  $mpdf->Output();
           // die();
    //$mpdf->SetAutoFont();
    //$mpdf->useAdobeCJK = true;
    $mpdf->SetAutoFont(AUTOFONT_ALL);

   $mpdf->allow_charset_conversion = true;
   $mpdf->charset_in = 'iso-8859-4';

    // LOAD a stylesheet
   $mpdf->WriteHTML($stylesheet,1); // The parameter 1 tells that this is css/style only and no body/html/text

   $mpdf->WriteHTML($html,2);
   
 
        $mpdf->Output('./temp/' . $filename . '.pdf', 'F');
       print "<embed src='./temp/" . $filename . ".pdf' height=600px width=100%>";

}

?>