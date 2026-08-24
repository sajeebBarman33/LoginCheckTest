
<?php
include("admin/connection.php");

if (isset($_POST["token"]) && $_POST["token"]=="get_element") {
    $query = " select  element from tbl_part_material order by element";
    $rs = odbc_exec($conn_db, $query);
    while (odbc_fetch_row($rs)) {
        $val = odbc_result($rs, 'element');
        echo '<option value="' . $val . '">' . $val . '</option>';
    }
    exit;
}
/* $columns='';
$query=" select  element from [view_sample] group by element order by element ;";
$rs=odbc_exec($conn_db,$query);
	while(odbc_fetch_row($rs)){
		$val=odbc_result($rs,'element');
		echo '<option value="'.$val.'">'.$val.'</option>';
	} */
	
	 $query = " select  element from tbl_part_material order by element";
    $rs = odbc_exec($conn_db, $query);
    while (odbc_fetch_row($rs)) {
        $val = odbc_result($rs, 'element');
        echo '<option value="' . $val . '">' . $val . '</option>';
    }
?>

