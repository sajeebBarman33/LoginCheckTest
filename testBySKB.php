<?php 
include("admin/connection.php");
$sql = "SELECT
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
$rs = odbc_exec($conn_db, $sql);
$sTable="class='table table-bordered report datatable ' nowrap id='datatable-1'";
$sRow="";
ODBCToHTMLTable($rs,$sTable,$sRow);
// function ODBCToHTMLTable($res, $sTable, $sRow) {
//         $cFields = odbc_num_fields($res);
//         $strTable = "<table $sTable ><thead><tr>";
//         for ($n = 1; $n <= $cFields; $n++) {
//             $strTable .= "<th $sRow><b>" . strtoupper(str_replace("_", " ", odbc_field_name($res, $n))) . "</b></th>";
//         }
//         $strTable .= "</tr></thead><tbody>";
//         while (odbc_fetch_row($res)) {
//             $strTable .= "<tr>";
//             for ($n = 1; $n <= $cFields; $n++) {
//                 $cell = odbc_result($res, $n);
//                 if ($cell == '') {
//                     $strTable .= "<td $sRow>&nbsp;</td>";
//                 } else {
//                     $strTable .= "<td $sRow>" . $cell . "</td>";
//                 }
//             }
//             $strTable .= "</tr>";
//         }
//         $strTable .= "</tbody></table>";
//         echo $strTable;
//         //Return $strTable;
       
//     }

function ODBCToHTMLTable($res, $sTable, $sRow)
{
    $cFields = odbc_num_fields($res);

    $strTable = "<table $sTable><thead><tr>";

    for ($n = 1; $n <= $cFields; $n++) {
        $strTable .= "<th $sRow><b>" . strtoupper(str_replace("_", " ", odbc_field_name($res, $n))) . "</b></th>";
    }

    $strTable .= "</tr></thead><tbody>";

    /* ---------------- FETCH ALL DATA FIRST ---------------- */
    $buffer = array();
    $groupCount = array();

    while ($row = odbc_fetch_array($res)) {
        $buffer[] = $row;

        // first 2 columns key (for grouping)
        $values = array_values($row);
        $key = $values[0] . '|' . $values[1];

        if (!isset($groupCount[$key])) {
            $groupCount[$key] = 0;
        }

        $groupCount[$key]++;
    }

    /* ---------------- RENDER TABLE ---------------- */
    $printed = array();

    foreach ($buffer as $row) {

        $values = array_values($row);
        $key = $values[0] . '|' . $values[1];

        $strTable .= "<tr>";

        $colIndex = 0;

        foreach ($row as $cell) {

            $colIndex++;

            /* COLUMN 1 (MERGE) */
            if ($colIndex == 1) {
                if (!isset($printed[$key]['c1'])) {
                    $strTable .= "<td $sRow rowspan='" . $groupCount[$key] . "'>$cell</td>";
                    $printed[$key]['c1'] = true;
                }
                continue;
            }

            /* COLUMN 2 (MERGE) */
            if ($colIndex == 2) {
                if (!isset($printed[$key]['c2'])) {
                    $strTable .= "<td $sRow rowspan='" . $groupCount[$key] . "'>$cell</td>";
                    $printed[$key]['c2'] = true;
                }
                continue;
            }

            if ($colIndex == 3) {
                if (!isset($printed[$key]['c3'])) {
                    $strTable .= "<td $sRow rowspan='" . $groupCount[$key] . "'>$cell</td>";
                    $printed[$key]['c3'] = true;
                }
                continue;
            }

            /* OTHER COLUMNS */
            if ($cell == '' || $cell === null) {
                $strTable .= "<td $sRow>&nbsp;</td>";
            } else {
                $strTable .= "<td $sRow>" . $cell . "</td>";
            }
        }

        $strTable .= "</tr>";
    }

    $strTable .= "</tbody></table>";

    echo $strTable;
}

?>

<marquee direction="right" scrollamount="5">
    This is breaking news text running like TV channel ticker...
</marquee>