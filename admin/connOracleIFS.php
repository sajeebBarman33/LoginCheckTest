<?php

// Create connection to Oracle
//APP10PROD
//$Oconn_IFS=odbc_connect('odbc_IFS2','ifsapp','ast2024');
$Oconn_IFS =odbc_connect('odbc_IFS','ifsdev','ifsapex');
if (!$Oconn_IFS) {
   //$m = oci_error();
   echo $m['message'], "\n";
   exit;
}
else {
 //  print "Connected to Oracle!";
}

// Close the Oracle connection
//oci_close($Oconn);

?>
