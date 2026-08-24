<?php  
//include('include/function_common.php');
include('admin/connection.php');
// $result = SeekRecord("tbl_sample_info", "bom_no='35959' and release_status='COMPLETE'");
// if($result) {
//     echo "Yes got it!";
//     // Record exists, do something
// } else {
//     // No matching record
//     echo "Not getting any data";
// }
$dispatch_date = date("Y-m-d H:i:s");

echo $dispatch_date;

$datetime = date("Ymd");

// Build the SQL query
$query = "SELECT invoice_no FROM tbl_sample_invoice_head WHERE invoice_no LIKE '" . $datetime . "%'";
echo $query . "<br>";

// Execute the query
$result = odbc_exec($conn_db, $query);

$new_invoice = $datetime . '001'; // default invoice if none found

if ($result) {
    $max_suffix = 0;
    while (odbc_fetch_row($result)) {
        $invoice_no = odbc_result($result, "invoice_no");
        
        // Extract the numeric suffix (after the date)
        $suffix = substr($invoice_no, 8); // assuming invoice_no format is YYYYMMDD###
        
        if (is_numeric($suffix) && (int)$suffix > $max_suffix) {
            $max_suffix = (int)$suffix;
        }
    }

    // If max_suffix was found, increment and format it
    if ($max_suffix > 0) {
        $new_suffix = str_pad($max_suffix + 1, 3, '0', STR_PAD_LEFT);
        $new_invoice = $datetime . $new_suffix;
    }
}

echo "New Invoice Number: " . $new_invoice;







?>