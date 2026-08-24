<?php
echo "Working";
include('admin/connection.php');
include('reports.php');

$getData = "SELECT * FROM view_cdInvoice_create ORDER BY PO, modelCode";
$res = odbc_exec($conn_db, $getData);

$data = [];

// ✅ Group data first
while ($row = odbc_fetch_array($res)) {

    $key = $row['PO'] . '_' . $row['modelCode'];

    $data[$key]['po'] = $row['PO'];
    $data[$key]['model_description'] = $row['model_description'];
    $data[$key]['modelCode'] = $row['modelCode'];
    $data[$key]['hsCode'] = $row['HsCode'];

    $data[$key]['sizes'][] = [
        'sizeCode' => $row['sizeCode'],
        'invoiceSize' => $row['invoiceSize'],
        'quantity' => $row['quantity'],
        'fob' => $row['FOB'],
        'cost' => $row['Cost']
    ];

}

?>

<style>
body { font-family: Arial; font-size: 12px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #000; padding: 5px; text-align: center; }
.header { font-weight: bold; background: #f2f2f2; }
.desc { background: #f5f5c6; font-weight: bold; }
.qty { background: #8cc84b; font-weight: bold; }
.right { text-align: right; }
.left { text-align: left; }
.section-title { font-weight: bold; text-align: right; border: none; }
.no-border { border: none; }
</style>

<table id="datatable-3">

<tr>
    <td colspan="6" class="no-border"></td>
    <td colspan="4" class="section-title">COUNTRY OF ORIGIN : BANGLADESH</td>
</tr>
<tr>
    <td colspan="6" class="no-border"></td>
    <td colspan="4" class="section-title">INCOTERM : FCA CHITTAGONG, BANGLADESH</td>
</tr>

<tr class="header">
    <th>ORDER NO.</th>
    <th>DESCRIPTION</th>
    <th>MODEL CODE</th>
    <th>CRITERION</th>
    <th>ITEM CODE</th>
    <th>SIZE</th>
    <th>QTY</th>
    <th>PRICE</th>
    <th>AMOUNT</th>
</tr>

<?php foreach ($data as $group): ?>

<?php 
$rowCount = count($group['sizes']);
$first = true;
?>

<?php foreach ($group['sizes'] as $row): ?>
<tr>

<?php if ($first): ?>
    <td rowspan="<?= $rowCount ?>"><?= $group['po'] ?></td>
    <td rowspan="<?= $rowCount ?>" class="desc"><?= $group['model_description'] ?></td>
    <td rowspan="<?= $rowCount ?>"><?= $group['modelCode'] ?></td>
    <td rowspan="<?= $rowCount ?>">H.S.Code: <?= $group['hsCode'] ?></td>
    <?php $first = false; ?>
<?php endif; ?>

    <td><?= $row['sizeCode'] ?></td>
    <td class="left"><?= $row['invoiceSize'] ?></td>
    <td class="qty"><?= $row['quantity'] ?></td>
    <td><?= $row['fob'] ?></td>
    <td class="right"><?= $row['cost'] ?></td>

</tr>
<?php endforeach; ?>

<?php endforeach; ?>

</table>


<br><br>

<br>

<table style="width:100%; border-collapse: collapse;">

    <!-- TOTAL ROW -->
    <tr style="background:#d9d9d9; font-weight:bold;">
        <td colspan="6" style="border:1px solid #000; text-align:right;">
            TOTAL :
        </td>
        <td style="border:1px solid #000; text-align:center;">
            <?= number_format("99999999") ?>
        </td>
        <td style="border:1px solid #000;"></td>
        <td style="border:1px solid #000; text-align:right;">
            <?= number_format("9999999", 2) ?>
        </td>
    </tr>

</table>

<!-- AMOUNT IN WORDS -->
<table style="width:100%; margin-top:5px;">
    <tr>
        <td style="border:none; font-weight:bold;">
            Amount in Words :
            <span style="color:blue; font-weight:bold;">
                USD <?= strtoupper("Nine") ?> ONLY.
            </span>
        </td>
    </tr>

    <!-- PAYMENT LINE -->
    <tr>
        <td style="border:1px solid #000; width:50%;">
            <b>PAYMENT TO BE MADE TO DESIPRO PTE LTD, SINGAPORE</b>
        </td>
    </tr>
</table>

<br>

<!-- PACKING DETAILS -->
<table style="width:40%; border-collapse: collapse;">

    <tr>
        <td style="border:none; text-align:left;">TOTAL PACK :</td>
        <td style="border:none; text-align:right;">
            <?= number_format("90") ?>
        </td>
        <td style="border:none;">CTNS</td>
    </tr>

    <tr>
        <td style="border:none;">TOTAL N.W :</td>
        <td style="border:none; text-align:right;">
            <?= number_format("900") ?>
        </td>
        <td style="border:none;">KGS</td>
    </tr>

    <tr>
        <td style="border:none;">TOTAL G.W :</td>
        <td style="border:none; text-align:right;">
            <?= number_format("900") ?>
        </td>
        <td style="border:none;">KGS</td>
    </tr>

    <tr>
        <td style="border:none;">VOLUME :</td>
        <td style="border:none; text-align:right;">
            <?= number_format("9000") ?>
        </td>
        <td style="border:none;">CBM</td>
    </tr>

    <tr>
        <td style="border:none;"><b>BL Number :</b></td>
        <td style="border-bottom:2px solid #000;" colspan="2">
            <?= "90000" ?>
        </td>
    </tr>

</table>

