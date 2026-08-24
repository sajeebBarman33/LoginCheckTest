<?php
include('admin/connection.php'); // your DB connection

$elementOptions = "";
$rsTemp = odbc_exec($conn_db, "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element");

while (odbc_fetch_row($rsTemp)) {
    $el = odbc_result($rsTemp, "ELEMENT");
    $optCode = odbc_result($rsTemp, "CODE");
    $optSl = odbc_result($rsTemp, "SL");
    $optSection = odbc_result($rsTemp, "SECTION");

    $elementOptions .= "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection'>$el</option>";
}

echo $elementOptions;
?>
