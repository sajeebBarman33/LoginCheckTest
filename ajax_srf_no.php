<?php

/* if(isset($_GET['abid'])){
	 $input = trim($_GET['abid']);
} else
 */
	if (isset($_POST['name'])) {
    $input = trim($_POST['name']);
} else {
    $input = '';
}



$result = array();

include('admin/connection.php');
include('include/function_common.php');
$BOM_no = ReturnFieldValue("[tbl_sample_info]", "[sample_order_no]='$input'", "[BOM_no]");

if (SeekRecord("view_sample_all", "[sample_order_no]='$input'") == false) {
    $return_val[] = 0;
    echo json_encode($return_val);
    return json_encode($return_val);
    

    exit;
}

$bom_status = ReturnFieldValue("[view_sample_all]", "[sample_order_no]='$input'", "release_status");

if (strlen($BOM_no) > 0) {

//			$sql="	SELECT 
//				sample_order_id,sample_order_no,
//				approval,
//				remarks, remarks2, remarks3,
//				[BOM_no],[APEX_SALES_PART],[LAST],
//				[LEATHER-1], [LEATHER-2],[LEATHER-3],[LEATHER-4],[LEATHER-5], 
//				[LINING-1(LEATHER)], [LINING-1(SYNTHETIC)],
//				[OUT SOLE], [SOCKS  MATERIAL 1]
//					from ( 
//					SELECT b.sample_order_id, b.sample_order_no, b.approval ,b.remarks, b.remarks2, b.remarks3,	a.[BOM_no],a.[APEX_SALES_PART],a.[LAST],a.[ELEMENT],a.[MATERIAL] 
//					FROM [tbl_BOM] a , tbl_sample_info b
//					where a.BOM_NO=b.BOM_no and b.bom_no='$BOM_no' and [sample_order_no]='$input'
//					) as X 
//					PIVOT ( min([MATERIAL]) for [ELEMENT] in ([LEATHER-1], [LEATHER-2], [LEATHER-3], [LEATHER-4], [LEATHER-5], 
//				[LINING-1(LEATHER)], [LINING-1(SYNTHETIC)], [OUT SOLE], [SOCKS  MATERIAL 1]) ) as PVT ";
//				
    $sql = "	SELECT 
				sample_order_id,sample_order_no,
				approval,
				remarks, remarks2, remarks3,group_no,
				[BOM_no],[APEX_SALES_PART],[LAST],
				[LEATHER-1], [LEATHER-2],[LEATHER-3],[LEATHER-4],[LEATHER-5], 
				[LINING-1], [LINING-2],
				[OUT SOLE],  ISNULL([SOCKS MATERIAL 1],'')+ ISNULL([SOCKS MATERIAL(PRE-ATTACHED)],'') AS [SOCKS MATERIAL 1]
					from ( 
					SELECT b.sample_order_id, b.sample_order_no, b.approval ,b.remarks, b.remarks2, b.remarks3,b.group_no,	a.[BOM_no],a.[APEX_SALES_PART],a.[LAST],a.[ELEMENT],a.[MATERIAL] 
					FROM  (select bom.[BOM_no],bom.[APEX_SALES_PART],bom.[LAST],bom.[ELEMENT],bom.[MATERIAL] 
						from [tbl_BOM] bom 
						union all
						select s_bom.[BOM_no],s_bom.[APEX_SALES_PART],s_bom.[LAST],s_bom.[ELEMENT],s_bom.[MATERIAL] 
						from tbl_BOM_SAMPLE_TMP s_bom, tbl_sample_info s where s.valid=1 and s.[sample_order_no]='$input' and s_bom.BOM_NO=s.BOM_no
						) a , tbl_sample_info b 
					where a.BOM_NO=b.BOM_no and b.bom_no='$BOM_no' and [sample_order_no]='$input'
					) as X 
					PIVOT ( min([MATERIAL]) for [ELEMENT] in ([LEATHER-1], [LEATHER-2], [LEATHER-3], [LEATHER-4], [LEATHER-5], 
				[LINING-1], [LINING-2], [OUT SOLE], [SOCKS MATERIAL 1],[SOCKS MATERIAL(PRE-ATTACHED)]  ) ) as PVT ";



    $rs = odbc_exec($conn_db, $sql);
    if (!$rs) {
        exit("Error in SQL" . $rs);
    }
    $count = odbc_num_rows($rs);
    if ($count > 0) {

        //$sl=odbc_result($rs,"sl");        
        $sample_order_id = odbc_result($rs, "sample_order_id");
        $sample_order_no = odbc_result($rs, "sample_order_no");
        $approval = odbc_result($rs, "approval");
        $remarks = odbc_result($rs, "remarks");
        $remarks2 = odbc_result($rs, "remarks2");
        $remarks3 = odbc_result($rs, "remarks3");
        $upper_Leather_1 = odbc_result($rs, "LEATHER-1");
        $upper_Leather_2 = odbc_result($rs, "LEATHER-2");
        $upper_Leather_3 = odbc_result($rs, "LEATHER-3");
        $upper_Leather_4 = odbc_result($rs, "LEATHER-4");
        $upper_Leather_5 = odbc_result($rs, "LEATHER-5");
        $lining_1 = odbc_result($rs, "LINING-1");
        $lining_2 = odbc_result($rs, "LINING-2");
        $socks = odbc_result($rs, "SOCKS MATERIAL 1");
        $sole = odbc_result($rs, "OUT SOLE");
        $group_no = odbc_result($rs, "group_no");

        $apex_sales_part = trim(odbc_result($rs, "apex_sales_part"));
        $return_val['apex_sales_part'] = odbc_result($rs, "apex_sales_part");
        $return_val['old_apex_aritcle'] = ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "old_apex_article");
        $return_val['last'] = odbc_result($rs, "last");


        $return_val['sample_order_id'] = $sample_order_id;
        $return_val['approval'] = $approval;
        $return_val['remarks'] = $remarks;
        $return_val['remarks2'] = $remarks2;
        $return_val['remarks3'] = $remarks3;
        $return_val['upper_Leather_1'] = $upper_Leather_1;
        $return_val['upper_Leather_2'] = $upper_Leather_2;
        $return_val['upper_Leather_3'] = $upper_Leather_3;
        $return_val['upper_Leather_4'] = $upper_Leather_4;
        $return_val['upper_Leather_5'] = $upper_Leather_5;
        $return_val['lining_1'] = $lining_1;
        $return_val['lining_2'] = $lining_2;
        $return_val['socks'] = $socks;
        $return_val['sole'] = $sole;
        $return_val['group_no'] = $group_no;
        $return_val['bom_status'] = $bom_status;




        $qry = "SELECT 	[LEATHER-1] [sLEATHER-1], [LEATHER-2] [sLEATHER-2],[LEATHER-3] [sLEATHER-3],[LEATHER-4] [sLEATHER-4],[LEATHER-5] [sLEATHER-5], 
                [LINING-1] [sLINING-1], [LINING-2] [sLINING-2],
                [OUT SOLE] [sOUT SOLE], [SOCKS  MATERIAL 1] [sSOCKS  MATERIAL 1]
                        from ( 
                        SELECT a.[ELEMENT],a.[stampa_code] 
                        from [tbl_BOM] a where a.BOM_NO='$BOM_no'
                        ) as X 
                        PIVOT ( min([stampa_code]) for [ELEMENT] in ([LEATHER-1], [LEATHER-2], [LEATHER-3], [LEATHER-4], [LEATHER-5], 
                [LINING-1], [LINING-2], [OUT SOLE], [SOCKS  MATERIAL 1]) ) as PVT";
        $r = odbc_exec($conn_db, $qry);
        if (odbc_num_rows($r) > 0) {
            $return_val['stampa_upper1'] = odbc_result($r, "sLEATHER-1");
            $return_val['stampa_upper2'] = odbc_result($r, "sLEATHER-2");
            $return_val['stampa_upper3'] = odbc_result($r, "sLEATHER-3");
            $return_val['stampa_upper4'] = odbc_result($r, "sLEATHER-4");
            $return_val['stampa_upper5'] = odbc_result($r, "sLEATHER-5");
            $return_val['stampa_lining1'] = odbc_result($r, "sLINING-1");
            $return_val['stampa_lining2'] = odbc_result($r, "sLINING-2");
            $return_val['stampa_socks'] = odbc_result($r, "sSOCKS  MATERIAL 1");
            $return_val['stampa_sole'] = odbc_result($r, "sOUT SOLE");
        }

        echo json_encode($return_val);
        return json_encode($return_val);
    } else {

        $return_val[] = 'null';
        return json_encode($return_val);
    }


    exit;
} else {
    //$sql="SELECT * FROM tbl_sample_order where [sample_order_no]='$input'";
   $sql = "select [sample_order_id],[sample_order_no],[apex_sales_part] ,[old_apex_aritcle] 
,[last] ,[LEATHER-1] ,[LEATHER-2] ,[LEATHER-3] ,[LEATHER-4] ,[LEATHER-5] ,[LINING-1] ,[LINING-2] 
,SOCKS ,[OUT SOLE] ,remarks ,remarks2 ,remarks3 ,approval ,group_no 
from ( SELECT	material,element,sample_order_id,[sample_order_no],[apex_sales_part] 
,[old_apex_aritcle] ,[last] ,remarks,remarks2,remarks3,approval,group_no
 FROM [view_sample] 
 WHERE user_name is not null and valid=1 and sample_order_no='$input') 
 as X PIVOT ( min(material) for element in (
 [LEATHER-1] ,[LEATHER-2] ,[LEATHER-3] ,[LEATHER-4] ,[LEATHER-5] ,[LINING-1] ,[LINING-2] 
,SOCKS ,[OUT SOLE] ) ) as PVT order by sample_order_id
";

    $rs = odbc_exec($conn_db, $sql);
    if (!$rs) {
        exit("Error in SQL" . $rs);
    }
    $count = odbc_num_rows($rs);
    if ($count > 0) {

        while (odbc_fetch_row($rs)) {
            //$sl=odbc_result($rs,"sl");        
            $sample_order_id = odbc_result($rs, "sample_order_id");
            $sample_order_no = odbc_result($rs, "sample_order_no");
            $approval = odbc_result($rs, "approval");
            $remarks = odbc_result($rs, "remarks");
            $remarks2 = odbc_result($rs, "remarks2");
            $remarks3 = odbc_result($rs, "remarks3");
            $upper_Leather_1 = odbc_result($rs, "LEATHER-1");
            $upper_Leather_2 = odbc_result($rs, "LEATHER-2");
            $upper_Leather_3 = odbc_result($rs, "LEATHER-3");
            $upper_Leather_4 = odbc_result($rs, "LEATHER-4");
            $upper_Leather_5 = odbc_result($rs, "LEATHER-5");
            $lining_1 = odbc_result($rs, "LINING-1");
            $lining_2 = odbc_result($rs, "LINING-2");
            $socks = odbc_result($rs, "SOCKS");
            $sole = odbc_result($rs, "OUT SOLE");
            $group_no = odbc_result($rs, "group_no");

            $return_val['apex_sales_part'] = odbc_result($rs, "apex_sales_part");
            $return_val['old_apex_aritcle'] = odbc_result($rs, "old_apex_aritcle");
            $return_val['last'] = odbc_result($rs, "last");


            $return_val['sample_order_id'] = $sample_order_id;
            $return_val['approval'] = $approval;
            $return_val['remarks'] = $remarks;
            $return_val['remarks2'] = $remarks2;
            $return_val['remarks3'] = $remarks3;
            $return_val['upper_Leather_1'] = $upper_Leather_1;
            $return_val['upper_Leather_2'] = $upper_Leather_2;
            $return_val['upper_Leather_3'] = $upper_Leather_3;
            $return_val['upper_Leather_4'] = $upper_Leather_4;
            $return_val['upper_Leather_5'] = $upper_Leather_5;
            $return_val['lining_1'] = $lining_1;
            $return_val['lining_2'] = $lining_2;
            $return_val['socks'] = $socks;
            $return_val['sole'] = $sole;
            $return_val['group_no'] = $group_no;


            $return_val['bom_status'] = $bom_status;


            echo json_encode($return_val);
            return json_encode($return_val);
        }
    } else {

        $return_val[] = 'null';
        return json_encode($return_val);
    }
    exit;
}
?>