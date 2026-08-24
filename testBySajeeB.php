<?php
include('admin/connection.php');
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
$res = odbc_exec($conn_db, $sql1);
require_once 'Classes/PHPExcel.php';

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

$cFields = odbc_num_fields($res);

/* ---------------- HEADER ---------------- */
$x = 'A';
for ($n = 1; $n <= $cFields; $n++) {
    $sheet->setCellValue($x . "1", strtoupper(str_replace("_", " ", odbc_field_name($res, $n))));
    $x++;
}

/* ---------------- LOAD DATA FIRST ---------------- */
$data = array();
$groupCount = array();

while ($row = odbc_fetch_array($res)) {
    $data[] = $row;

    $vals = array_values($row);
    $key = $vals[0] . '|' . $vals[1];

    if (!isset($groupCount[$key])) {
        $groupCount[$key] = 0;
    }
    $groupCount[$key]++;
}

/* ---------------- WRITE + MERGE ---------------- */
$rowNo = 2;
$printed = array();
$sumQty = array();
$sumCost = array();
$grandQty = 0;
$grandCost = 0;


foreach ($data as $row) {

    $vals = array_values($row);
    $key = $vals[0] . '|' . $vals[1];

    $col = 'A';
    $colIndex = 0;

    foreach ($row as $cell) {

        $colIndex++;

        /* COLUMN 1 MERGE */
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

        /* COLUMN 2 MERGE */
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

        if ($colIndex == 3) {
            if (!isset($printed[$key]['c3'])) {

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

                $printed[$key]['c3'] = true;
            }

            
            $col++;
            continue;
        }

        // Column 7 = Quantity
            if ($colIndex == 7) {
                if (!isset($sumQty[$key])) $sumQty[$key] = 0;
                $sumQty[$key] += $cell;
                $grandQty += $cell;
            }

            // Column 9 = Cost
            if ($colIndex == 9) {
                if (!isset($sumCost[$key])) $sumCost[$key] = 0;
                $sumCost[$key] += $cell;
                $grandCost += $cell;
            }

        /* OTHER COLUMNS */
        $sheet->setCellValue($col . $rowNo, $cell);
        $col++;
    }
    
    $rowNo++;
   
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
    $words .= " and " . numberToWords((int)$decimal) . " cents";
}

$words .= " only";

$sheet->setCellValue("A" . $rowNo,"Amount in Words : ");
$sheet->setCellValue("B" . $rowNo, strtoupper($words));

/* ---------------- OUTPUT EXCEL ---------------- */
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="report.xls"');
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