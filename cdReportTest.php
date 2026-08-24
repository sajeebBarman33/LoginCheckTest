<?php

include('admin/connection.php');

$output_file_name = "testdata";

$getData = "SELECT * FROM view_cdInvoice_create ORDER BY PO, modelCode";
$res = odbc_exec($conn_db, $getData);

export_to_xls($output_file_name, $res);

function export_to_xls($file_name, $rs)
{
    require_once 'Classes/PHPExcel.php';

    error_reporting(E_ALL);
    ini_set('display_errors', 0); // IMPORTANT

    // Clear output buffer
    if (ob_get_length()) {
        ob_end_clean();
    }

    $objPHPExcel = new PHPExcel();

    $objPHPExcel->getProperties()
        ->setCreator("Sajeeb")
        ->setLastModifiedBy("Sajeeb")
        ->setTitle("Excel Export")
        ->setSubject("Excel Export");

    $sheet = $objPHPExcel->setActiveSheetIndex(0);

    $x = "A";

    $cFields = odbc_num_fields($rs);

    // Header row
    for ($n = 1; $n <= $cFields; $n++) {

        $sheet->setCellValue(
            $x . "1",
            str_replace("_", " ", odbc_field_name($rs, $n))
        );

        $x++;
    }

    $cell_no = 2;

    // Data rows
    while (odbc_fetch_row($rs)) {

        $x = "A";

        for ($n = 1; $n <= $cFields; $n++) {

            $cell = odbc_result($rs, $n);

            if (is_numeric($cell)) {
                $cell = round($cell, 4);
            }

            $sheet->setCellValue($x . $cell_no, $cell);

            $x++;
        }

        $cell_no++;
    }

    // Headers
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $file_name . '.xlsx"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');

    exit;
}
?>