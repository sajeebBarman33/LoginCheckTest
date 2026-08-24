<?php 
include "mpdf_helper.php";
$html="<h1>Abid</h1>";
 pdf_create($html, "filename", FALSE, 'P',"", "", 20,"");