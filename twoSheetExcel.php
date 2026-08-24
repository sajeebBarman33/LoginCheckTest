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
$objPHPExcel->getActiveSheet()->setTitle("Invoice");
$sql1="
SELECT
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
    ON b.modelCode = c.modelId
LEFT JOIN (
    SELECT 
        PO,                      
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
    AND a.PO = d.PO              
   AND d.sizeCode = c.size
WHERE ISNULL(d.quantity, 0) > 0 order by po";
/* Example Query 1 */
$res = odbc_exec($conn_db, $sql1);

/* Header */
$x = "A";
$cFields = odbc_num_fields($res);

for ($n = 1; $n <= $cFields; $n++) {
   $sheet = $objPHPExcel->getActiveSheet()
        ->setCellValue($x . "1", str_replace("_", " ", odbc_field_name($res, $n)));
    $x++;
}


/* ================= GROUPING FIX ================= */
/* =====================================================
   🔥 FIX: GROUP BY PO + MODEL (IMPORTANT)
===================================================== */
$data = [];

while ($row = odbc_fetch_array($res)) {

    $key = $row['PO'] . '|' . $row['modelCode']; // ✅ MAIN FIX

    if (!isset($data[$key])) {
        $data[$key] = [
            'po' => $row['PO'],
            'model' => $row['modelCode'],
            'model_description' => $row['model_description'],
            'rows' => []
        ];
    }

    $data[$key]['rows'][] = $row;
}

/* ================= WRITE EXCEL ================= */

$rowNo = 2;

$grandQty = 0;
$grandCost = 0;

foreach ($data as $group) {

    $startRow = $rowNo;

    foreach ($group['rows'] as $row) {

        $col = 'A';
        $colIndex = 0;

        foreach ($row as $cell) {

            $colIndex++;

            // Qty column
            if ($colIndex == 7) {
                $grandQty += $cell;
            }

            // Cost column
            if ($colIndex == 9) {
                $grandCost += $cell;
            }

            $sheet->setCellValue($col . $rowNo, $cell);
            $col++;
        }

        $rowNo++;
    }

    $endRow = $rowNo - 1;

    /* ================= MERGE PO (COL A) ================= */
    $sheet->mergeCells("A$startRow:A$endRow");

    $sheet->getStyle("A$startRow:A$endRow")
        ->getAlignment()
        ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
        ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    /* ================= MERGE MODEL DESCRIPTION (COL B) ================= */
    $sheet->mergeCells("B$startRow:B$endRow");

    $sheet->getStyle("B$startRow:B$endRow")
        ->getAlignment()
        ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
        ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


    /* ================= MERGE MODEL (COL C) ================= */
    $sheet->mergeCells("C$startRow:C$endRow");

    $sheet->getStyle("C$startRow:C$endRow")
        ->getAlignment()
        ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
        ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
}

// FINAL TOTAL ROW
$sheet->setCellValue("F" . $rowNo, "TOTAL");

// Quantity total (column G = 7)
$sheet->setCellValue("G" . $rowNo, $grandQty);

// Cost total (column I = 9)
$sheet->setCellValue("I" . $rowNo, $grandCost);

// Make it bold
$sheet->getStyle("F{$rowNo}:I{$rowNo}")->getFont()->setBold(true);

$rowNo +=5;

$amount = number_format($grandCost, 2, '.', '');
list($whole, $decimal) = explode('.', $amount);

$words = numberToWords((int)$whole);

if ((int)$decimal > 0) {
    $words .= " and cents " . numberToWords((int)$decimal);
}

$words .= " only";

$sheet->setCellValue("A" . $rowNo,"Amount in Words : ");
$sheet->setCellValue("B" . $rowNo, strtoupper($words));



// ✅ Create new sheet
$objPHPExcel->createSheet();
$objPHPExcel->setActiveSheetIndex(1);
$sheet = $objPHPExcel->getActiveSheet();
$sheet->setTitle("Packing");

// ✅ QUERY
$sql2 = "SELECT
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
    ON b.modelCode = c.modelId
LEFT JOIN (
    SELECT pO,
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
    AND a.PO = d.PO
    AND d.sizeCode = c.size
WHERE ISNULL(d.quantity, 0) > 0
ORDER BY a.PO, a.modelCode"; // ✅ IMPORTANT FOR GROUPING

$res2 = odbc_exec($conn_db, $sql2);

// ✅ HEADER
$x = "A";
$fields = odbc_num_fields($res2);

for ($i = 1; $i <= $fields; $i++) {
    $sheet->setCellValue($x . "1", str_replace("_", " ", odbc_field_name($res2, $i)));
    $x++;
}

// ✅ STORE DATA + COUNT GROUPS
$data = array();
$groupCount = array();

while ($row = odbc_fetch_array($res2)) {
    $data[] = $row;

    $vals = array_values($row);
    $key = $vals[0] . '|' . $vals[1]; // PO + Model

    if (!isset($groupCount[$key])) {
        $groupCount[$key] = 0;
    }
    $groupCount[$key]++;
}

// ✅ WRITE DATA + MERGE
$rowNo = 2;
$printed = array();

foreach ($data as $row) {

    $vals = array_values($row);
    $key = $vals[0] . '|' . $vals[1];

    $col = 'A';
    $colIndex = 0;

    foreach ($row as $cell) {

        $colIndex++;

        // round numeric
        if (is_numeric($cell)) {
            $cell = round($cell, 4);
        }

        /* 🔹 COLUMN 1 MERGE (PO) */
        if ($colIndex == 1) {
            if (!isset($printed[$key]['c1'])) {

                $startRow = $rowNo;
                $endRow = $rowNo + $groupCount[$key] - 1;

                $sheet->setCellValue($col . $rowNo, $cell);

                if ($groupCount[$key] > 1) {
                    $sheet->mergeCells($col . $startRow . ":" . $col . $endRow);
                }

                $sheet->getStyle($col . $startRow . ":" . $col . $endRow)
                    ->getAlignment()
                    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
                    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

                $printed[$key]['c1'] = true;
            }

            $col++;
            continue;
        }

        /* 🔹 COLUMN 2 MERGE (Model) */
        if ($colIndex == 2) {
            if (!isset($printed[$key]['c2'])) {

                $startRow = $rowNo;
                $endRow = $rowNo + $groupCount[$key] - 1;

                $sheet->setCellValue($col . $rowNo, $cell);

                if ($groupCount[$key] > 1) {
                    $sheet->mergeCells($col . $startRow . ":" . $col . $endRow);
                }

                $sheet->getStyle($col . $startRow . ":" . $col . $endRow)
                    ->getAlignment()
                    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
                    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

                $printed[$key]['c2'] = true;
            }

            $col++;
            continue;
        }

        /* 🔹 OTHER COLUMNS */
        $sheet->setCellValue($col . $rowNo, $cell);
        $col++;
    }

    $rowNo++;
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

function numberToWords($number) {

    $conjunction = ' and ';
    $separator   = ' ';   // changed from comma to space
    
    $dictionary  = array(
        0 => 'zero',
        1 => 'one',
        2 => 'two',
        3 => 'three',
        4 => 'four',
        5 => 'five',
        6 => 'six',
        7 => 'seven',
        8 => 'eight',
        9 => 'nine',
        10 => 'ten',
        11 => 'eleven',
        12 => 'twelve',
        13 => 'thirteen',
        14 => 'fourteen',
        15 => 'fifteen',
        16 => 'sixteen',
        17 => 'seventeen',
        18 => 'eighteen',
        19 => 'nineteen',
        20 => 'twenty',
        30 => 'thirty',
        40 => 'forty',
        50 => 'fifty',
        60 => 'sixty',
        70 => 'seventy',
        80 => 'eighty',
        90 => 'ninety',
        100 => 'hundred',
        1000 => 'thousand',
        1000000 => 'million',
        1000000000 => 'billion'
    );

    if ($number < 21) {
        return $dictionary[$number];
    }

    if ($number < 100) {
        $tens  = ((int)($number / 10)) * 10;
        $units = $number % 10;
        return $dictionary[$tens] . ($units ? ' ' . $dictionary[$units] : '');
    }

    if ($number < 1000) {
        $hundreds  = (int)($number / 100);
        $remainder = $number % 100;

        return $dictionary[$hundreds] . ' hundred' .
               ($remainder ? $conjunction . numberToWords($remainder) : '');
    }

    foreach ([1000000000, 1000000, 1000] as $baseUnit) {
        if ($number >= $baseUnit) {
            $numBaseUnits = (int)($number / $baseUnit);
            $remainder    = $number % $baseUnit;

            return numberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit] .
                   ($remainder ? $separator . numberToWords($remainder) : '');
        }
    }

    return '';
}

?>