<?php

require_once 'Classes/PHPExcel.php';
require_once 'Classes/PHPExcel/IOFactory.php';
include('admin/connection.php');
/** Error reporting */
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
date_default_timezone_set('Europe/London');

if (PHP_SAPI == 'cli') {
    die('This example should only be run from a Web Browser');
}

/* ---------------- CREATE EXCEL OBJECT ---------------- */
$objPHPExcel = new PHPExcel();

/* ======================================================
   SHEET 1
====================================================== */
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setTitle("Sheet1");
$sql1="SELECT
    a.PO,
    a.model_description,
    a.modelCode,
    b.HsCode,
    c.sizeCode,
    c.invoiceSize,
    ISNULL(d.quantity, 0) AS quantity,
    a.FOB,
    ISNULL(d.quantity, 0) * a.FOB AS Cost
FROM tbl_delivery_plan a
LEFT JOIN tbl_model_master b 
    ON a.modelCode = b.modelCode
LEFT JOIN tbl_model_details c 
    ON b.id = c.modelId
LEFT JOIN (
    SELECT 
        modelCode,
        REPLACE(sizeName, 'size', '') AS sizeCode,
        quantity
    FROM tbl_delivery_plan
    UNPIVOT (
        quantity FOR sizeName IN (
            size29, size30, size31, size32, size33, size34,
            size35, size36, size37, size38, size39, size40,
            size41, size42, size43, size44, size45, size46,
            size47, size48
        )
    ) AS unpvt
) d 
    ON a.modelCode = d.modelCode
    AND d.sizeCode = c.size
WHERE ISNULL(d.quantity, 0) > 0";
/* Example Query 1 */
$rs = odbc_exec($conn_db, $sql1);

/* Header */
$x = "A";
$cFields = odbc_num_fields($rs);

for ($n = 1; $n <= $cFields; $n++) {
    $objPHPExcel->getActiveSheet()
        ->setCellValue($x . "1", str_replace("_", " ", odbc_field_name($rs, $n)));
    $x++;
}

/* Data */
$cell_no = 2;

while (odbc_fetch_row($rs)) {
    $x = "A";

    for ($n = 1; $n <= $cFields; $n++) {
        $cell = odbc_result($rs, $n);

        if (is_numeric($cell)) {
            $cell = round($cell, 4);
        }

        $objPHPExcel->getActiveSheet()
            ->setCellValue($x . $cell_no, $cell);

        $x++;
    }

    $cell_no++;
}


/* ======================================================
   SHEET 2
====================================================== */
$objPHPExcel->createSheet();
$objPHPExcel->setActiveSheetIndex(1);
$objPHPExcel->getActiveSheet()->setTitle("Sheet2");
$sql2="SELECT
    a.PO,
    a.modelCode,
    c.invoiceSize,
    CONCAT('1 - ', (d.quantity / c.pcb)) AS Carton_sl,
    d.quantity/c.pcb as Total_carton,
    c.pcb,
    ISNULL(d.quantity, 0) AS quantity,
    b.boxLength,
    b.boxWidth,
    b.boxHeight,
    ((b.boxLength*b.boxWidth*b.boxHeight* (d.quantity/c.pcb))/1000000) as totalcbm,
    c.grossWeight,
    (c.grossWeight * ( d.quantity/c.pcb)) as totalGrossWeight,
    c.netWeight,
    (c.netWeight * ( d.quantity/c.pcb)) as totalNetWeight
   
FROM tbl_delivery_plan a
LEFT JOIN tbl_model_master b 
    ON a.modelCode = b.modelCode
LEFT JOIN tbl_model_details c 
    ON b.id = c.modelId
LEFT JOIN (
    SELECT 
        modelCode,
        REPLACE(sizeName, 'size', '') AS sizeCode,
        quantity
    FROM tbl_delivery_plan
    UNPIVOT (
        quantity FOR sizeName IN (
            size29, size30, size31, size32, size33, size34,
            size35, size36, size37, size38, size39, size40,
            size41, size42, size43, size44, size45, size46,
            size47, size48
        )
    ) AS unpvt
) d 
    ON a.modelCode = d.modelCode
    AND d.sizeCode = c.size
WHERE ISNULL(d.quantity, 0) > 0";
/* Example Query 2 */
$rs2 = odbc_exec($conn_db, $sql2);

/* Header */
$x = "A";
$cFields2 = odbc_num_fields($rs2);

for ($n = 1; $n <= $cFields2; $n++) {
    $objPHPExcel->getActiveSheet()
        ->setCellValue($x . "1", str_replace("_", " ", odbc_field_name($rs2, $n)));
    $x++;
}

/* Data */
$cell_no = 2;

while (odbc_fetch_row($rs2)) {
    $x = "A";

    for ($n = 1; $n <= $cFields2; $n++) {
        $cell = odbc_result($rs2, $n);

        if (is_numeric($cell)) {
            $cell = round($cell, 4);
        }

        $objPHPExcel->getActiveSheet()
            ->setCellValue($x . $cell_no, $cell);

        $x++;
    }

    $cell_no++;
}


/* ---------------- BACK TO SHEET 1 ---------------- */
$objPHPExcel->setActiveSheetIndex(0);


/* ---------------- DOWNLOAD EXCEL ---------------- */
$file_name = "report";

//header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $file_name . '.xlsx"');
header('Cache-Control: max-age=0');
header('Cache-Control: max-age=1');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Cache-Control: cache, must-revalidate');
header('Pragma: public');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');

exit;


?>