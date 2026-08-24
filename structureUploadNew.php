<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of structureUpload
 *
 * @author abid0_000
 */

class structureUpload {

	//put your code here

	public $db_ifs;
	public $db_oms;
	public $qry;
	public $site;

	function __construct() {
		include "admin/connReportApp.php";
		include "admin/connection.php";
		$this->db_ifs = $raCon;
		$this->db_oms = $conn_db;
		$this->site = "UNIT1";
	}

	function revision($article) {

		$sql = 'BEGIN  SP_GET_PS_ARTICLE_REVISION(:site, :article, :revision_no); END;';
		$stmt = oci_parse($this->db_ifs, $sql);
		oci_bind_by_name($stmt, ':site', $this->site, 32);
		oci_bind_by_name($stmt, ':article', $article, 32);
		oci_bind_by_name($stmt, ':revision_no', $revision_no, 32);
		oci_execute($stmt);
		return $revision_no;

	}

	function alternation($article, $revision_no, $alter_desc) {

		//$revision_no = $this->revision($article);

		$x_alt = '';

		$sql = 'BEGIN  SP_GET_PS_ARTICLE_ALTERNATE(:site, :article, :revision_no, :alternative_no, :alternate ); END;';
		$stmt = oci_parse($this->db_ifs, $sql);
		oci_bind_by_name($stmt, ':site', $this->site, 32);
		oci_bind_by_name($stmt, ':article', $article, 32);
		oci_bind_by_name($stmt, ':revision_no', $revision_no, 32);
		oci_bind_by_name($stmt, ':alternative_no', $x_alt, 32);
		oci_bind_by_name($stmt, ':alternate', $alternate, 32);
		oci_execute($stmt);

		if ($alternate > 0) {

			$sql = 'BEGIN  SP_GET_PS_ALTERNATIVE_NO(:site, :article, :revision_no,  :alternative_no ); END;';
			$stmt_a = oci_parse($this->db_ifs, $sql);
			oci_bind_by_name($stmt_a, ':site', $this->site, 32);
			oci_bind_by_name($stmt_a, ':article', $article, 32);
			oci_bind_by_name($stmt_a, ':revision_no', $revision_no, 32);
			oci_bind_by_name($stmt_a, ':alternative_no', $alternative_no, 32);
			oci_execute($stmt_a);

			//echo "Alternative_no: " . $alternative_no;

			return $this->create_alternete($article, $revision_no, $alternative_no, $alter_desc);

		} else {
			return "*";
		}

	}

	function create_alternete($article, $revision_no, $alternate_no, $alter_desc) {

		$sql = 'BEGIN  SP_CREATE_PS_ALTERNATE( :article, :revision_no, :alternate,:alter_desc, :site ); END;';
		$stmt_c = oci_parse($this->db_ifs, $sql);

		oci_bind_by_name($stmt_c, ':article', $article, 32);
		oci_bind_by_name($stmt_c, ':revision_no', $revision_no, 32);
		oci_bind_by_name($stmt_c, ':alternate', $alternate_no, 32);
		oci_bind_by_name($stmt_c, ':alter_desc', $alter_desc, 32);
		oci_bind_by_name($stmt_c, ':site', $this->site, 32);

		oci_execute($stmt_c);

		return $alternate_no;
	}

	function create_structure($bom_no) {

		$qry = "select * from tbl_bom_master where bom_no='$bom_no'";
		$r = odbc_exec($this->db_oms, $qry);

		$article = odbc_result($r, "APEX_SALES_PART");

		if ($article != '') {

			echo $revision_no = $this->revision($article);
			echo $altern_no = $this->alternation($article, $revision_no, $bom_no);

			$sql = " SELECT [APEX_SALES_PART] as PART_NO
                    ,ltrim(rtrim([MATERIAL])) as COMPONENT_PART
                    ,round([QUANTITY],3) as  [QTY_PER_ASSEMBLY]
                    ,[element_ifs_code] as 	[INFO1]
                    ,bom.op_no as 	[OP_NO]
                    ,bom.stampa_code as [NOTE_TEXT]
                FROM [tbl_BOM] bom
                JOIN tbl_part_material ele on bom.ELEMENT=ele.element and bom.ELEMENT_SECTION=ele.section
                 where BOM_NO in(
                 '$bom_no'
              ) and bom.[QUANTITY]>0
              order by cast(bom.op_no as int), bom.element_code, bom.QUANTITY";

			$rs = odbc_exec($this->db_oms, $sql);

			while (odbc_fetch_row($rs)) {

				$PART_NO = trim(odbc_result($rs, "PART_NO"));
				$COMPONENT_PART = odbc_result($rs, "COMPONENT_PART");
				$QTY_PER_ASSEMBLY = round(odbc_result($rs, "QTY_PER_ASSEMBLY"), 3);
				$INFO1 = odbc_result($rs, "INFO1");
				$NOTE_TEXT = odbc_result($rs, "NOTE_TEXT");
				$OP_NO = odbc_result($rs, "OP_NO");

				$sql = 'BEGIN  SP_CREATE_PS_ITEM( :article, :site,  :revision_no, :alternate, :part, :qty,  :info1, :po_no, :note); END;';
				$stmt = oci_parse($this->db_ifs, $sql);

				oci_bind_by_name($stmt, ':article', $PART_NO, 32);
				oci_bind_by_name($stmt, ':site', $this->site, 32);
				oci_bind_by_name($stmt, ':revision_no', $revision_no, 32);
				oci_bind_by_name($stmt, ':alternate', $altern_no, 32);
				oci_bind_by_name($stmt, ':part', $COMPONENT_PART, 32);
				oci_bind_by_name($stmt, ':qty', $QTY_PER_ASSEMBLY, 32);
				oci_bind_by_name($stmt, ':info1', $INFO1, 32);
				oci_bind_by_name($stmt, ':po_no', $OP_NO, 32);
				oci_bind_by_name($stmt, ':note', $NOTE_TEXT, 32);

				oci_execute($stmt);

			}

			/**
			 *
			 */
			if ($revision_no == "1" && $altern_no == "*") {

				$sql = 'BEGIN  SP_INI_ALTERNATE_PS_UPDATE(:spec_no, :article, :site); END;';
				$stmt = oci_parse($this->db_ifs, $sql);

				oci_bind_by_name($stmt, ':spec_no', $bom_no, 32);
				oci_bind_by_name($stmt, ':article', $PART_NO, 32);
				oci_bind_by_name($stmt, ':site', $this->site, 32);

				oci_execute($stmt);

			}

			$SQL = "UPDATE tbl_bom SET REVISION='$revision_no', ALTERNATIVENO='$altern_no' where BOM_No='$bom_no'";
			@odbc_exec($this->db_oms, $SQL);

			$SQL = "UPDATE tbl_bom_master SET REVISION='$revision_no', ALTERNATIVENO='$altern_no' where BOM_No='$bom_no'";
			@odbc_exec($this->db_oms, $SQL);

		}

		if (!odbc_error()) {
			//odbc_commit($this->db_ifs);
			return "BOM " . $bom_no . " Upload Successfully Completed. <br/> <table border=1><tr><td>PART NO </td><td>Revision</td><td>ALTERNATIVENO </td></tr><tr><td>" . $PART_NO . "  </td><td>" . $revision_no . "</td><td>" . $altern_no . " </td></tr></table>";
		} else {
			odbc_rollback($this->db_ifs);
			echo $massege = odbc_errormsg($this->db_ifs);
		}
		odbc_close($this->db_ifs);
	}
}

if (isset($_POST["bom_no"])) {

	$upload_struc = new structureUpload();

	$bom = trim($_POST["bom_no"]);

	echo $upload_struc->create_structure($bom);

}

?>



<html>
    <body>
        <form method="POST">
            BOM No : <input type="text" name="bom_no" />
            <button type="submit">Submit</button>
        </form>
    </body>
</html>

