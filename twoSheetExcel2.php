<?php

require_once 'Classes/PHPExcel.php';
require_once 'Classes/PHPExcel/IOFactory.php';
include('admin/connection.php');

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
date_default_timezone_set('Europe/London');

if (PHP_SAPI == 'cli') {
    die('Run from browser only');
}

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);
$sheet->setTitle("Sheet1");

/* ================= SQL ================= */
$sql1 = "SELECT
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
LEFT JOIN tbl_model_master b ON a.modelCode = b.modelCode
LEFT JOIN tbl_model_details c ON b.modelCode = c.modelId
LEFT JOIN (
    SELECT 
        modelCode,
        REPLACE(sizeName, 'size', '') AS sizeCode,
        quantity
    FROM tbl_delivery_plan
    UNPIVOT (
        quantity FOR sizeName IN (
            size29,size30,size31,size32,size33,size34,
            size35,size36,size37,size38,size39,size40,
            size41,size42,size43,size44,size45,size46,
            size47,size48
        )
    ) AS unpvt
) d 
ON a.modelCode = d.modelCode
AND d.sizeCode = c.size
WHERE ISNULL(d.quantity, 0) > 0";

$res = odbc_exec($conn_db, $sql1);

/* ================= HEADER ================= */
$x = "A";
$fields = odbc_num_fields($res);

for ($i = 1; $i <= $fields; $i++) {
    $sheet->setCellValue($x . "1", str_replace("_", " ", odbc_field_name($res, $i)));
    $x++;
}

/* ================= GROUP DATA BY PO ================= */
$poGroups = [];

while ($row = odbc_fetch_array($res)) {
    $po = $row['PO'];
    $poGroups[$po][] = $row;
}

/* ================= WRITE EXCEL ================= */

$rowNo = 2;

$grandQty = 0;
$grandCost = 0;

foreach ($poGroups as $po => $rows) {

    $startRow = $rowNo;

    $poQty = 0;
    $poCost = 0;

    foreach ($rows as $row) {

        $col = 'A';
        $colIndex = 0;

        foreach ($row as $cell) {
            $colIndex++;

            // Column G = quantity
            if ($colIndex == 7) {
                $poQty += $cell;
                $grandQty += $cell;
            }

            // Column I = cost
            if ($colIndex == 9) {
                $poCost += $cell;
                $grandCost += $cell;
            }

            $sheet->setCellValue($col . $rowNo, $cell);
            $col++;
        }

        $rowNo++;
    }

    $endRow = $rowNo - 1;

    /* ================= MERGE PO COLUMN (A) ================= */
    $sheet->mergeCells("A$startRow:A$endRow");

    $sheet->getStyle("A$startRow:A$endRow")
        ->getAlignment()
        ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
        ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
}

/* ================= TOTAL ROW ================= */
$sheet->setCellValue("F$rowNo", "TOTAL");
$sheet->setCellValue("G$rowNo", $grandQty);
$sheet->setCellValue("I$rowNo", $grandCost);

$sheet->getStyle("F$rowNo:I$rowNo")->getFont()->setBold(true);

$rowNo += 3;

/* ================= AMOUNT IN WORDS ================= */
$amount = number_format($grandCost, 2, '.', '');
list($whole, $decimal) = explode('.', $amount);

$words = numberToWords((int)$whole);

if ((int)$decimal > 0) {
    $words .= " and " . numberToWords((int)$decimal) . " cents";
}

$words .= " only";

$sheet->setCellValue("A$rowNo", "Amount in Words :");
$sheet->setCellValue("B$rowNo", strtoupper($words));

/* ================= OUTPUT ================= */
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="PO_Report.xls"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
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