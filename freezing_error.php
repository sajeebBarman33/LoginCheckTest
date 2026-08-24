<?php

function SAMPLE_DISPATCH_PENDING($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = "SELECT USER_ID, PD_YEAR,PD_MONTH, CUST_NAME, 
    sum([SAMPLE_DISPATCH_OVERDUE_5_DAYS]) [SAMPLE_DISPATCH_OVERDUE_5_DAYS],
    sum([SAMPLE_DISPATCH_OVERDUE_10_DAYS]) [SAMPLE_DISPATCH_OVERDUE_10_DAYS],
    sum([SAMPLE_DELIVERY_DATE_N/A]) [SAMPLE_DELIVERY_DATE_N_A]
    FROM (
    SELECT  c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date)  PD_MONTH,  month(pd_date)  PD_M, s.CUST_NAME,
    CASE WHEN isnull(approval,'')='' 
    AND (isnull(s.dispatch_date,'1970-01-01')='1970-01-01' OR s.dispatch_date='1900-01-01')
    AND (datediff (Day,sample_delivery_date,getdate() ) between 6 and 10)
    THEN s.totalqty ELSE 0 END [SAMPLE_DISPATCH_OVERDUE_5_DAYS],
    
    CASE WHEN isnull(approval,'')='' 
    AND (isnull(s.dispatch_date,'1970-01-01')='1970-01-01' OR s.dispatch_date='1900-01-01')
    AND (datediff (Day, sample_delivery_date,getdate()) between 11 and 500)
    THEN s.totalqty ELSE 0 END [SAMPLE_DISPATCH_OVERDUE_10_DAYS],
    
    CASE WHEN isnull(approval,'')='' 
    AND (isnull(s.sample_delivery_date,'1970-01-01')='1970-01-01' OR s.sample_delivery_date='1900-01-01')
    
    THEN s.totalqty ELSE 0 END [SAMPLE_DELIVERY_DATE_N/A]
    
    FROM view_im_order_with_sample s

	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
     $condition 
    )x
    GROUP BY USER_ID, PD_YEAR, PD_MONTH, CUST_NAME, PD_M
    HAVING sum([SAMPLE_DISPATCH_OVERDUE_5_DAYS]+[SAMPLE_DISPATCH_OVERDUE_10_DAYS]+[SAMPLE_DELIVERY_DATE_N/A])>0
    ORDER BY USER_ID,PD_YEAR, PD_M, CUST_NAME";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			'.($user_id==""?"<th> AO  </th>":"").'
            <th> CUSTOMER  </th>
			<th> SAMPLE DISPATCH OVERDUE 5 DAYS </th>
			<th> SAMPLE DISPATCH OVERDUE 10 DAYS </th>
            <th> SAMPLE DELIVERY DATE N/A  </th>
			
			</tr></thead> <tbody>';
            
			$SAMPLE_DISPATCH_OVERDUE_5_DAYS_T=0;
			$SAMPLE_DISPATCH_OVERDUE_10_DAYS_T=0;
			$SAMPLE_DELIVERY_DATE_N_A_T=0;
	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
        $CUST_NAME = $r["CUST_NAME"];
		$USER_ID=$r["USER_ID"];

		$SAMPLE_DISPATCH_OVERDUE_5_DAYS_T += $SAMPLE_DISPATCH_OVERDUE_5_DAYS = $r["SAMPLE_DISPATCH_OVERDUE_5_DAYS"];
		$SAMPLE_DISPATCH_OVERDUE_10_DAYS_T += $SAMPLE_DISPATCH_OVERDUE_10_DAYS = $r["SAMPLE_DISPATCH_OVERDUE_10_DAYS"];
		$SAMPLE_DELIVERY_DATE_N_A_T += $SAMPLE_DELIVERY_DATE_N_A = $r["SAMPLE_DELIVERY_DATE_N_A"];

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				'.($user_id==""?"<td>".strtoupper($USER_ID)."</td>":"").'
                <td>' . strtoupper($CUST_NAME) . '</td>
				<td style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_OVERDUE_5_DAYS) . '</td>
				<td style="text-align:right;">' . number_format($SAMPLE_DISPATCH_OVERDUE_10_DAYS) . '</td>
				<td style="text-align:right;">' . number_format($SAMPLE_DELIVERY_DATE_N_A) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>';
	$table .='<tr>'.($user_id==""?"<th colspan=4>":"<td colspan=3>").' TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DISPATCH_OVERDUE_5_DAYS_T).'</th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DISPATCH_OVERDUE_10_DAYS_T).'</th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DELIVERY_DATE_N_A_T).'</th>';

	$table .= "</tr></tfoot></table>";

	return $table;

}




function SAMPLE_APPROVAL_ETA_MISSING($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = " SELECT c.USER_ID, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M, s.CUST_NAME,
    sum(totalqty) [SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    left outer join [tbl_customer_label_pre_requisite_leadtime] l on l.cust_code=s.cust_code
    WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
    And isnull(approval,'') ='' 
    and datediff(Day,
		(case when (isnull(dispatch_date,'1970-01-01')='1970-01-01' OR dispatch_date='1900-01-01') then null else dispatch_date end)
	,getdate())>3
    AND (isnull(APPROVAL_ETA,'1970-01-01')='1970-01-01' OR APPROVAL_ETA='1900-01-01')
	 $condition 
    GROUP BY c.USER_ID, YEAR(pd_date), DATENAME(month, pd_date), month(pd_date), s.CUST_NAME
	ORDER BY c.USER_ID, YEAR(pd_date), month(pd_date)
	";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			'.($user_id==""?"<th> AO  </th>":"").'
            <th> CUSTOMER  </th>
			<th> SAMPLE DISPATCH DATE CROSSED 3 DAYS </th>
			</tr></thead> <tbody>';
            
			$SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_T=0;
	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
        $CUST_NAME = $r["CUST_NAME"];
		$USER_ID=$r["USER_ID"];

		$SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_T +=$SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS = $r["SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS"];

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				'.($user_id==""?"<td>".strtoupper($USER_ID)."</td>":"").'
                <td>' . strtoupper($CUST_NAME) . '</td>
				<td style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>';
	
	$table .='<tr>'.($user_id==""?"<th colspan=4>":"<td colspan=3>").' TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_T).'</th>';

	$table .= "</tr></tfoot></table>";

	return $table;

}




function SAMPLE_APPROVAL_PENDING($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = " SELECT c.USER_ID, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M, s.CUST_NAME,
    sum(totalqty) [FOLLOW_UP_REQUIRED]
    FROM view_im_order_with_sample s

	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE  s.pd_date>DATEADD(MONTH, -6, getdate())
    And (isnull(approval,'') ='' OR approval='NO')
    and datediff(Day,APPROVAL_ETA,getdate())>1
	 $condition 
    GROUP BY  c.USER_ID,YEAR(pd_date), DATENAME(month, pd_date), month(pd_date), s.CUST_NAME 
	ORDER BY  c.USER_ID, YEAR(pd_date), month(pd_date), s.CUST_NAME ";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			'.($user_id==""?"<th> AO  </th>":"").'
            <th> CUSTOMER  </th>
			<th> APPROVAL ETA CROSSED </th>
			</tr></thead> <tbody>';
            
			$FOLLOW_UP_REQUIRED_T=0;

	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
        $CUST_NAME = $r["CUST_NAME"];
		$USER_ID = $r["USER_ID"];

		$FOLLOW_UP_REQUIRED_T += $FOLLOW_UP_REQUIRED = $r["FOLLOW_UP_REQUIRED"];

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				'.($user_id==""?"<td>".strtoupper($USER_ID)."</td>":"").'
                <td>' . strtoupper($CUST_NAME) . '</td>
				<td style="text-align:right;" >' . number_format($FOLLOW_UP_REQUIRED) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>';

	$table .='<tr>'.($user_id==""?"<th colspan=4>":"<td colspan=3>").' TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($FOLLOW_UP_REQUIRED_T).'</th>';

	$table .= "</tr></tfoot></table>";

	return $table;

}



function SPEC_SHEET_PENDING($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = " SELECT USER_ID,
    PD_YEAR, PD_MONTH, CUST_NAME,
	sum([TOTAL PENDING SPEC SHEET STATUS]) [TOTAL_PENDING_SPEC_SHEET_STATUS],
    sum([APPROVED SPEC ETA CROSSED]) [APPROVED_SPEC_ETA_CROSSED], 
    sum([APPROVED SPEC ETA MISSING]) [APPROVED_SPEC_ETA_MISSING]
    FROM (
		SELECT c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) Pd_M, s.CUST_NAME,
    sum(totalqty) [TOTAL PENDING SPEC SHEET STATUS], 0 [APPROVED SPEC ETA CROSSED], 0 [APPROVED SPEC ETA MISSING]
                FROM view_im_order_with_sample s
				
				inner join tbl_customer_access c on s.cust_code= c.cust_code
				
                left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
                WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
                and s.spec_status IN(0,11,12) and s.release_status='Complete' 
              	$condition
                GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
    UNION ALL

    SELECT c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) Pd_M, s.CUST_NAME,
    0 [TOTAL PENDING SPEC SHEET STATUS], sum(totalqty) [APPROVED SPEC ETA CROSSED], 0 [APPROVED SPEC ETA MISSING]
                FROM view_im_order_with_sample s
				
				inner join tbl_customer_access c on s.cust_code= c.cust_code
				
                left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
                WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
                and s.spec_status=0 and s.release_status='Complete' 
                And (approval ='Yes' OR approval='Just For Info')
                and datediff(Day,TS_AVAILABILITY,getdate())>1
				$condition
                GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
    UNION ALL
                
    SELECT c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH,month(pd_date) Pd_M, s.CUST_NAME,
     0 [TOTAL PENDING SPEC SHEET STATUS], 0 [APPROVED SPEC ETA CROSSED], sum(totalqty) [APPROVED SPEC ETA MISSING]
                FROM view_im_order_with_sample s
				
				inner join tbl_customer_access c on s.cust_code= c.cust_code
				

                left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
                WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
                and s.spec_status=0 and s.release_status='Complete' 
                And (approval ='Yes' OR approval='Just For Info')
                AND (isnull(r.TS_AVAILABILITY,'1970-01-01')='1970-01-01' OR r.TS_AVAILABILITY='1900-01-01') 
				$condition 
                GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
                ) x
                GROUP BY USER_ID,PD_YEAR, PD_MONTH, CUST_NAME, Pd_M
				ORDER BY USER_ID, PD_YEAR, Pd_M, CUST_NAME
				 ";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			'.($user_id==""?"<th> AO  </th>":"").'
            <th> CUSTOMER  </th>
			<th> TOTAL PENDING SPEC SHEET STATUS</th>
			<th> APPROVED SPEC ETA CROSSED </th>
            <th> APPROVED SPEC ETA MISSING </th>
			</tr></thead> <tbody>';
            

			
			$APPROVED_SPEC_ETA_CROSSED_T=0;
			$APPROVED_SPEC_ETA_MISSING_T =0;
			$TOTAL_PENDING_SPEC_SHEET_STATUS_T=0;

	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
        $CUST_NAME = $r["CUST_NAME"];
		$USER_ID = $r["USER_ID"];

		$TOTAL_PENDING_SPEC_SHEET_STATUS_T +=$TOTAL_PENDING_SPEC_SHEET_STATUS = $r["TOTAL_PENDING_SPEC_SHEET_STATUS"];
		$APPROVED_SPEC_ETA_CROSSED_T += $APPROVED_SPEC_ETA_CROSSED = $r["APPROVED_SPEC_ETA_CROSSED"];
        $APPROVED_SPEC_ETA_MISSING_T += $APPROVED_SPEC_ETA_MISSING = $r["APPROVED_SPEC_ETA_MISSING"];

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				'.($user_id==""?"<td>".strtoupper($USER_ID)."</td>":"").'
                <td>' . strtoupper($CUST_NAME) . '</td>
				<td style="text-align:right;" >' . number_format($TOTAL_PENDING_SPEC_SHEET_STATUS) . '</td>
				<td style="text-align:right;" >' . number_format($APPROVED_SPEC_ETA_CROSSED) . '</td>
                <td style="text-align:right;" >' . number_format($APPROVED_SPEC_ETA_MISSING) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>';
	$table .='<tr>'.($user_id==""?"<th colspan=4>":"<td colspan=3>").' TOTAL </th>'
	.'<th style="text-align:right;">'.number_format($TOTAL_PENDING_SPEC_SHEET_STATUS_T).'</th>'
	.'<th style="text-align:right;">'.number_format($APPROVED_SPEC_ETA_CROSSED_T).'</th>'
	.'<th style="text-align:right;">'.number_format($APPROVED_SPEC_ETA_MISSING_T).'</th>';

	$table .= "</tr></tfoot></table>";
	return $table;

}



function LABEL_PENDING($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = "SELECT USER_ID,
    PD_YEAR, PD_MONTH, CUST_NAME,
	sum([TOTAL NOT RECEIVED LABEL]) [TOTAL_NOT_RECEIVED_LABEL],
    sum([FOLLOW UP REQUIRED]) [FOLLOW_UP_REQUIRED], 
    sum([LABEL ETA PENDING]) [LABEL_ETA_PENDING]
    FROM (

		SELECT c.user_id, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M
	, s.CUST_NAME,
    sum(totalqty) [TOTAL NOT RECEIVED LABEL], 0 [FOLLOW UP REQUIRED], 0 [LABEL ETA PENDING]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code

    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE 
    s.pd_date>DATEADD(MONTH, -6, getdate())
    and (isnull(LABEL_RECEIVING_STATUS,'Not received')='Not received' OR LABEL_RECEIVING_STATUS='')
  	$condition 
    GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)

	UNION ALL

    SELECT c.user_id, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M
	, s.CUST_NAME,
   0 [TOTAL NOT RECEIVED LABEL], sum(totalqty) [FOLLOW UP REQUIRED], 0 [LABEL ETA PENDING]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code
	

    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE 
    s.pd_date>DATEADD(MONTH, -6, getdate())
    and (isnull(LABEL_RECEIVING_STATUS,'Not received')='Not received' OR LABEL_RECEIVING_STATUS='')
    AND datediff(Day, r.LABELS_ETA, getdate())>1 
	$condition 
    GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
    union all
    SELECT c.user_id, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH,  month(pd_date) PD_M, s.CUST_NAME,
    0 [TOTAL NOT RECEIVED LABEL], 0 [FOLLOW UP REQUIRED], sum(totalqty) [LABEL ETA PENDING]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
    and (isnull(LABEL_RECEIVING_STATUS,'Not received')='Not received' OR LABEL_RECEIVING_STATUS='')
    AND (isnull(r.LABELS_ETA,'1970-01-01')='1970-01-01' OR r.LABELS_ETA='1900-01-01')
	 $condition  
    GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date) 
    ) x
    GROUP BY USER_ID,PD_YEAR, PD_MONTH, PD_M, CUST_NAME
	ORDER BY USER_ID,PD_YEAR, PD_M, CUST_NAME ";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			'.($user_id==""?"<th> AO  </th>":"").'
            <th> CUSTOMER  </th>
			<th> TOTAL NOT RECEIVED LABEL </th>
			<th> LABEL ETA CROSSED </th>
            <th> LABEL ETA PENDING </th>
			</tr></thead> <tbody>';
            
			$FOLLOW_UP_REQUIRED_T=0;
			$LABEL_ETA_PENDING_T =0;
			$TOTAL_NOT_RECEIVED_LABEL_T =0;

	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
        $CUST_NAME = $r["CUST_NAME"];
		$USER_ID = $r["USER_ID"];

		$FOLLOW_UP_REQUIRED_T += $FOLLOW_UP_REQUIRED = $r["FOLLOW_UP_REQUIRED"];
        $LABEL_ETA_PENDING_T += $LABEL_ETA_PENDING = $r["LABEL_ETA_PENDING"];
		$TOTAL_NOT_RECEIVED_LABEL_T += $TOTAL_NOT_RECEIVED_LABEL = $r["TOTAL_NOT_RECEIVED_LABEL"];
		
		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				'.($user_id==""?"<td>".strtoupper($USER_ID)."</td>":"").'
                <td>' . strtoupper($CUST_NAME) . '</td>
				<td style="text-align:right;" >' . number_format($TOTAL_NOT_RECEIVED_LABEL) . '</td>
				<td style="text-align:right;" >' . number_format($FOLLOW_UP_REQUIRED) . '</td>
                <td style="text-align:right;" >' . number_format($LABEL_ETA_PENDING) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>';

	$table .='<tr>'.($user_id==""?"<th colspan=4>":"<td colspan=3>").' TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($TOTAL_NOT_RECEIVED_LABEL_T).'</th>'
			.'<th style="text-align:right;">'.number_format($FOLLOW_UP_REQUIRED_T).'</th>'
			.'<th style="text-align:right;">'.number_format($LABEL_ETA_PENDING_T).'</th>';

	$table .= "</tr></tfoot></table>";


	return $table;

}



function SAMPLE_DISPATCH_PENDING_GROUP($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = "SELECT USER_ID, PD_YEAR,PD_MONTH, 
    sum([SAMPLE_DISPATCH_OVERDUE_5_DAYS]) [SAMPLE_DISPATCH_OVERDUE_5_DAYS],
    sum([SAMPLE_DISPATCH_OVERDUE_10_DAYS]) [SAMPLE_DISPATCH_OVERDUE_10_DAYS],
    sum([SAMPLE_DELIVERY_DATE_N/A]) [SAMPLE_DELIVERY_DATE_N_A]
    FROM (
    SELECT  c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date)  PD_MONTH,  month(pd_date)  PD_M, s.CUST_NAME,
    CASE WHEN isnull(approval,'')='' 
    AND (isnull(s.dispatch_date,'1970-01-01')='1970-01-01' OR s.dispatch_date='1900-01-01')
    AND (datediff (Day,sample_delivery_date,getdate() ) between 6 and 10)
    THEN s.totalqty ELSE 0 END [SAMPLE_DISPATCH_OVERDUE_5_DAYS],
    
    CASE WHEN isnull(approval,'')='' 
    AND (isnull(s.dispatch_date,'1970-01-01')='1970-01-01' OR s.dispatch_date='1900-01-01')
    AND (datediff (Day, sample_delivery_date,getdate()) between 11 and 500)
    THEN s.totalqty ELSE 0 END [SAMPLE_DISPATCH_OVERDUE_10_DAYS],
    
    CASE WHEN isnull(approval,'')='' 
    AND (isnull(s.sample_delivery_date,'1970-01-01')='1970-01-01' OR s.sample_delivery_date='1900-01-01')
    
    THEN s.totalqty ELSE 0 END [SAMPLE_DELIVERY_DATE_N/A]
    
    FROM view_im_order_with_sample s

	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
     $condition 
    )x
    GROUP BY USER_ID, PD_YEAR, PD_MONTH,  PD_M
    HAVING sum([SAMPLE_DISPATCH_OVERDUE_5_DAYS]+[SAMPLE_DISPATCH_OVERDUE_10_DAYS]+[SAMPLE_DELIVERY_DATE_N/A])>0
    ORDER BY PD_YEAR, PD_M, USER_ID";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			<th> AO  </th>
            <th> SAMPLE DISPATCH OVERDUE 5 DAYS </th>
			<th> SAMPLE DISPATCH OVERDUE 10 DAYS </th>
            <th> SAMPLE DELIVERY DATE N/A  </th>
			
			</tr></thead> <tbody>';
            
			$SAMPLE_DISPATCH_OVERDUE_5_DAYS_T=0;
			$SAMPLE_DISPATCH_OVERDUE_10_DAYS_T=0;
			$SAMPLE_DELIVERY_DATE_N_A_T=0;
            $month_year="";
            $SAMPLE_DISPATCH_OVERDUE_5_DAYS_S=0;
			$SAMPLE_DISPATCH_OVERDUE_10_DAYS_S=0;
			$SAMPLE_DELIVERY_DATE_N_A_S=0;

	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
     	$USER_ID=$r["USER_ID"];



        if($month_year!="" && $month_year!=$PD_MONTH." - ".$PD_YEAR){
            
            $table .= '
			<tr>
				<th colspan=2>' . strtoupper($month_year) . '</th>
				<th> SUBTOTAL </th>
				<th style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_OVERDUE_5_DAYS_S) . '</th>
				<th style="text-align:right;">' . number_format($SAMPLE_DISPATCH_OVERDUE_10_DAYS_S) . '</th>
				<th style="text-align:right;">' . number_format($SAMPLE_DELIVERY_DATE_N_A_S) . '</th>
			</tr>';

            $SAMPLE_DISPATCH_OVERDUE_5_DAYS_S=0;
			$SAMPLE_DISPATCH_OVERDUE_10_DAYS_S=0;
			$SAMPLE_DELIVERY_DATE_N_A_S=0;

        }

        $month_year=$PD_MONTH." - ".$PD_YEAR;

		$SAMPLE_DISPATCH_OVERDUE_5_DAYS_T += $SAMPLE_DISPATCH_OVERDUE_5_DAYS = $r["SAMPLE_DISPATCH_OVERDUE_5_DAYS"];
		$SAMPLE_DISPATCH_OVERDUE_10_DAYS_T += $SAMPLE_DISPATCH_OVERDUE_10_DAYS = $r["SAMPLE_DISPATCH_OVERDUE_10_DAYS"];
		$SAMPLE_DELIVERY_DATE_N_A_T += $SAMPLE_DELIVERY_DATE_N_A = $r["SAMPLE_DELIVERY_DATE_N_A"];

        
		$SAMPLE_DISPATCH_OVERDUE_5_DAYS_S += $SAMPLE_DISPATCH_OVERDUE_5_DAYS;
		$SAMPLE_DISPATCH_OVERDUE_10_DAYS_S += $SAMPLE_DISPATCH_OVERDUE_10_DAYS;
		$SAMPLE_DELIVERY_DATE_N_A_S += $SAMPLE_DELIVERY_DATE_N_A;

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				<td>'.strtoupper($USER_ID).'</td>
				<td style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_OVERDUE_5_DAYS) . '</td>
				<td style="text-align:right;">' . number_format($SAMPLE_DISPATCH_OVERDUE_10_DAYS) . '</td>
				<td style="text-align:right;">' . number_format($SAMPLE_DELIVERY_DATE_N_A) . '</td>
			</tr>';

	}

    $table .= '
    <tr>
        <th colspan=2>' . strtoupper($month_year) . '</th>
        <th> SUBTOTAL </th>
        <th style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_OVERDUE_5_DAYS_S) . '</th>
        <th style="text-align:right;">' . number_format($SAMPLE_DISPATCH_OVERDUE_10_DAYS_S) . '</th>
        <th style="text-align:right;">' . number_format($SAMPLE_DELIVERY_DATE_N_A_S) . '</th>
    </tr>';

	$table .= '</tbody><tfoot>';
	$table .='<tr><th colspan=3> TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DISPATCH_OVERDUE_5_DAYS_T).'</th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DISPATCH_OVERDUE_10_DAYS_T).'</th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DELIVERY_DATE_N_A_T).'</th>';

	$table .= "</tr></tfoot></table>";

	return $table;

}





function SAMPLE_APPROVAL_ETA_MISSING_GROUP($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = " SELECT c.USER_ID, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M, 
    sum(totalqty) [SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    left outer join [tbl_customer_label_pre_requisite_leadtime] l on l.cust_code=s.cust_code
    WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
    And isnull(approval,'') ='' 
    and datediff(Day,
		(case when (isnull(dispatch_date,'1970-01-01')='1970-01-01' OR dispatch_date='1900-01-01') then null else dispatch_date end)
	,getdate())>3
    AND (isnull(APPROVAL_ETA,'1970-01-01')='1970-01-01' OR APPROVAL_ETA='1900-01-01')
	 $condition 
    GROUP BY c.USER_ID, YEAR(pd_date), DATENAME(month, pd_date), month(pd_date)
	ORDER BY YEAR(pd_date), month(pd_date), c.USER_ID
	";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			<th> AO  </th>
           <th> SAMPLE DISPATCH DATE CROSSED 3 DAYS </th>
			</tr></thead> <tbody>';
            
			$SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_T=0;
            $SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_S=0;
            $month_year="";


	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
       $USER_ID=$r["USER_ID"];


        if($month_year!="" && $month_year!=$PD_MONTH." - ".$PD_YEAR){
            


            $table .= '
			<tr>
				<th colspan=2>' . strtoupper($month_year) . '</th>
				<th> SUBTOTAL </th>
				<th style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_S) . '</th>
			</tr>';

            $SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_S=0;
        }

        $month_year=$PD_MONTH." - ".$PD_YEAR;

		$SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_T +=$SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS = $r["SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS"];

        $SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_S +=$SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS;

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				<td>'.strtoupper($USER_ID).'</td>
            	<td style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS) . '</td>
			</tr>';

	}

    $table .= '
    <tr>
        <th colspan=2>' . strtoupper($month_year) . '</th>
        <th> SUBTOTAL </th>
        <th style="text-align:right;" >' . number_format($SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_S) . '</th>
    </tr>';

	$table .= '</tbody><tfoot>';
	
	$table .='<tr><td colspan=3> TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($SAMPLE_DISPATCH_DATE_CROSSED_3_DAYS_T).'</th>';

	$table .= "</tr></tfoot></table>";

	return $table;

}




function SAMPLE_APPROVAL_PENDING_GROUP($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = " SELECT c.USER_ID, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M, 
    sum(totalqty) [FOLLOW_UP_REQUIRED]
    FROM view_im_order_with_sample s

	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE  s.pd_date>DATEADD(MONTH, -6, getdate())
    And (isnull(approval,'') ='' OR approval='NO')
    and datediff(Day,APPROVAL_ETA,getdate())>1
	 $condition 
    GROUP BY  c.USER_ID,YEAR(pd_date), DATENAME(month, pd_date), month(pd_date)
	ORDER BY   YEAR(pd_date), month(pd_date),c.USER_ID";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			<th> AO  </th>
			<th> APPROVAL ETA CROSSED </th>
			</tr></thead> <tbody>';
            
			$FOLLOW_UP_REQUIRED_T=0;
            $FOLLOW_UP_REQUIRED_S=0;
            $month_year="";

	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
		$USER_ID = $r["USER_ID"];

        if($month_year!="" && $month_year!=$PD_MONTH." - ".$PD_YEAR){
            
            $table .= '
			<tr>
				<th colspan=2>' . strtoupper($month_year) . '</th>
				<th> SUBTOTAL </th>
				<th style="text-align:right;" >' . number_format($FOLLOW_UP_REQUIRED_S) . '</th>
			</tr>';

			$FOLLOW_UP_REQUIRED_S=0;

        }

        $month_year=$PD_MONTH." - ".$PD_YEAR;

		$FOLLOW_UP_REQUIRED_T += $FOLLOW_UP_REQUIRED = $r["FOLLOW_UP_REQUIRED"];
        $FOLLOW_UP_REQUIRED_S += $FOLLOW_UP_REQUIRED;

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				'.($user_id==""?"<td>".strtoupper($USER_ID)."</td>":"").'
                <td style="text-align:right;" >' . number_format($FOLLOW_UP_REQUIRED) . '</td>
			</tr>';

	}

      
    $table .= '
    <tr>
        <th colspan=2>' . strtoupper($month_year) . '</th>
        <th> SUBTOTAL </th>
        <th style="text-align:right;" >' . number_format($FOLLOW_UP_REQUIRED_S) . '</th>
    </tr>';

	$table .= '</tbody><tfoot>';

	$table .='<tr><td colspan=3> TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($FOLLOW_UP_REQUIRED_T).'</th>';

	$table .= "</tr></tfoot></table>";

	return $table;

}



function SPEC_SHEET_PENDING_GROUP($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

	$q = " SELECT USER_ID,
    PD_YEAR, PD_MONTH, 
	sum([TOTAL PENDING SPEC SHEET STATUS]) [TOTAL_PENDING_SPEC_SHEET_STATUS],
    sum([APPROVED SPEC ETA CROSSED]) [APPROVED_SPEC_ETA_CROSSED], 
    sum([APPROVED SPEC ETA MISSING]) [APPROVED_SPEC_ETA_MISSING]
    FROM (
		SELECT c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) Pd_M, s.CUST_NAME,
    sum(totalqty) [TOTAL PENDING SPEC SHEET STATUS], 0 [APPROVED SPEC ETA CROSSED], 0 [APPROVED SPEC ETA MISSING]
                FROM view_im_order_with_sample s
				
				inner join tbl_customer_access c on s.cust_code= c.cust_code
				
                left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
                WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
                and s.spec_status in(0,11,12) and s.release_status='Complete' 
              	$condition
                GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
    UNION ALL

    SELECT c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) Pd_M, s.CUST_NAME,
    0 [TOTAL PENDING SPEC SHEET STATUS], sum(totalqty) [APPROVED SPEC ETA CROSSED], 0 [APPROVED SPEC ETA MISSING]
                FROM view_im_order_with_sample s
				
				inner join tbl_customer_access c on s.cust_code= c.cust_code
				
                left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
                WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
                and s.spec_status=0 and s.release_status='Complete' 
                And (approval ='Yes' OR approval='Just For Info')
                and datediff(Day,TS_AVAILABILITY,getdate())>1
				$condition
                GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
    UNION ALL
                
    SELECT c.user_id,YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH,month(pd_date) Pd_M, s.CUST_NAME,
     0 [TOTAL PENDING SPEC SHEET STATUS], 0 [APPROVED SPEC ETA CROSSED], sum(totalqty) [APPROVED SPEC ETA MISSING]
                FROM view_im_order_with_sample s
				
				inner join tbl_customer_access c on s.cust_code= c.cust_code
				

                left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
                WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
                and s.spec_status=0 and s.release_status='Complete' 
                And (approval ='Yes' OR approval='Just For Info')
                AND (isnull(r.TS_AVAILABILITY,'1970-01-01')='1970-01-01' OR r.TS_AVAILABILITY='1900-01-01') 
				$condition 
                GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
                ) x
                GROUP BY USER_ID,PD_YEAR, PD_MONTH,  Pd_M
				ORDER BY PD_YEAR, Pd_M,  USER_ID
				 ";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			<th> AO  </th>
            <th> TOTAL PENDING SPEC SHEET STATUS</th>
			<th> APPROVED SPEC ETA CROSSED </th>
            <th> APPROVED SPEC ETA MISSING </th>
			</tr></thead> <tbody>';
            

			
			$APPROVED_SPEC_ETA_CROSSED_T=0;
			$APPROVED_SPEC_ETA_MISSING_T =0;
			$TOTAL_PENDING_SPEC_SHEET_STATUS_T=0;

            $month_year=0;

            
			$APPROVED_SPEC_ETA_CROSSED_S=0;
			$APPROVED_SPEC_ETA_MISSING_S =0;
			$TOTAL_PENDING_SPEC_SHEET_STATUS_S=0;


	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
       $USER_ID = $r["USER_ID"];

        

        if($month_year!="" && $month_year!=$PD_MONTH." - ".$PD_YEAR){
            
            $table .= '
			<tr>
				<th colspan=2>' . strtoupper($month_year) . '</th>
				<th> SUBTOTAL </th>
				<th style="text-align:right;">' . number_format($TOTAL_PENDING_SPEC_SHEET_STATUS_S) . '</th>
                <th style="text-align:right;" >' . number_format($APPROVED_SPEC_ETA_CROSSED_S) . '</th>
				<th style="text-align:right;">' . number_format($APPROVED_SPEC_ETA_MISSING_S) . '</th>
				
			</tr>';

            $APPROVED_SPEC_ETA_CROSSED_S=0;
			$APPROVED_SPEC_ETA_MISSING_S =0;
			$TOTAL_PENDING_SPEC_SHEET_STATUS_S=0;

        }

        $month_year=$PD_MONTH." - ".$PD_YEAR;

		$TOTAL_PENDING_SPEC_SHEET_STATUS_T +=$TOTAL_PENDING_SPEC_SHEET_STATUS = $r["TOTAL_PENDING_SPEC_SHEET_STATUS"];
		$APPROVED_SPEC_ETA_CROSSED_T += $APPROVED_SPEC_ETA_CROSSED = $r["APPROVED_SPEC_ETA_CROSSED"];
        $APPROVED_SPEC_ETA_MISSING_T += $APPROVED_SPEC_ETA_MISSING = $r["APPROVED_SPEC_ETA_MISSING"];

        $TOTAL_PENDING_SPEC_SHEET_STATUS_S +=$TOTAL_PENDING_SPEC_SHEET_STATUS;
		$APPROVED_SPEC_ETA_CROSSED_S += $APPROVED_SPEC_ETA_CROSSED;
        $APPROVED_SPEC_ETA_MISSING_S += $APPROVED_SPEC_ETA_MISSING;

		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				<td>' .strtoupper($USER_ID).'</td>
                <td style="text-align:right;" >' . number_format($TOTAL_PENDING_SPEC_SHEET_STATUS) . '</td>
				<td style="text-align:right;" >' . number_format($APPROVED_SPEC_ETA_CROSSED) . '</td>
                <td style="text-align:right;" >' . number_format($APPROVED_SPEC_ETA_MISSING) . '</td>
			</tr>';

	}
    $table .= '
			<tr>
				<th colspan=2>' . strtoupper($month_year) . '</th>
				<th> SUBTOTAL </th>
				<th style="text-align:right;">' . number_format($TOTAL_PENDING_SPEC_SHEET_STATUS_S) . '</th>
                <th style="text-align:right;" >' . number_format($APPROVED_SPEC_ETA_CROSSED_S) . '</th>
				<th style="text-align:right;">' . number_format($APPROVED_SPEC_ETA_MISSING_S) . '</th>
				
			</tr>';
	$table .= '</tbody><tfoot>';
	$table .='<tr><td colspan=3> TOTAL </th>'
	.'<th style="text-align:right;">'.number_format($TOTAL_PENDING_SPEC_SHEET_STATUS_T).'</th>'
	.'<th style="text-align:right;">'.number_format($APPROVED_SPEC_ETA_CROSSED_T).'</th>'
	.'<th style="text-align:right;">'.number_format($APPROVED_SPEC_ETA_MISSING_T).'</th>';

	$table .= "</tr></tfoot></table>";
	return $table;

}


function LABEL_PENDING_GROUP($user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND c.user_id='$user_id' ";
	}else{
		$condition = " AND c.user_id in(SELECT USER_ID FROM	tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING') ";
	}

    $q = "SELECT USER_ID,
    PD_YEAR, PD_MONTH, 
	sum([TOTAL NOT RECEIVED LABEL]) [TOTAL_NOT_RECEIVED_LABEL],
    sum([FOLLOW UP REQUIRED]) [FOLLOW_UP_REQUIRED], 
    sum([LABEL ETA PENDING]) [LABEL_ETA_PENDING]
    FROM (

		SELECT c.user_id, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M
	, s.CUST_NAME,
    sum(totalqty) [TOTAL NOT RECEIVED LABEL], 0 [FOLLOW UP REQUIRED], 0 [LABEL ETA PENDING]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code

    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE 
    s.pd_date>DATEADD(MONTH, -6, getdate())
    and (isnull(LABEL_RECEIVING_STATUS,'Not received')='Not received' OR LABEL_RECEIVING_STATUS='')
  	$condition 
    GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)

	UNION ALL

    SELECT c.user_id, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH, month(pd_date) PD_M
	, s.CUST_NAME,
   0 [TOTAL NOT RECEIVED LABEL], sum(totalqty) [FOLLOW UP REQUIRED], 0 [LABEL ETA PENDING]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code
	

    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE 
    s.pd_date>DATEADD(MONTH, -6, getdate())
    and (isnull(LABEL_RECEIVING_STATUS,'Not received')='Not received' OR LABEL_RECEIVING_STATUS='')
    AND datediff(Day, r.LABELS_ETA, getdate())>1 
	$condition 
    GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date)
    
    union all
    SELECT c.user_id, YEAR(pd_date) PD_YEAR, DATENAME(month, pd_date) PD_MONTH,  month(pd_date) PD_M, s.CUST_NAME,
    0 [TOTAL NOT RECEIVED LABEL], 0 [FOLLOW UP REQUIRED], sum(totalqty) [LABEL ETA PENDING]
    FROM view_im_order_with_sample s
	
	inner join tbl_customer_access c on s.cust_code= c.cust_code
	
    left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
    WHERE s.pd_date>DATEADD(MONTH, -6, getdate())
    and (isnull(LABEL_RECEIVING_STATUS,'Not received')='Not received' OR LABEL_RECEIVING_STATUS='')
    AND (isnull(r.LABELS_ETA,'1970-01-01')='1970-01-01' OR r.LABELS_ETA='1900-01-01')
	 $condition  
    GROUP BY c.user_id,YEAR(pd_date), DATENAME(month, pd_date), s.CUST_NAME, month(pd_date) 
    ) x
    GROUP BY USER_ID,PD_YEAR, PD_MONTH, PD_M
	ORDER BY PD_YEAR, PD_M ,  USER_ID";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';


	$table .= '<thead>
			<tr>
			<th> PD YEAR  </th>
			<th> PD MONTH  </th>
			<th> AO  </th>
            <th> TOTAL NOT RECEIVED LABEL </th>
			<th> LABEL ETA CROSSED </th>
            <th> LABEL ETA PENDING </th>
			</tr></thead> <tbody>';
            
			$FOLLOW_UP_REQUIRED_T=0;
			$LABEL_ETA_PENDING_T =0;
            $TOTAL_NOT_RECEIVED_LABEL_T=0;

            $month_year="";
            $FOLLOW_UP_REQUIRED_S=0;
			$LABEL_ETA_PENDING_S =0;
            $TOTAL_NOT_RECEIVED_LABEL_S=0;

	while ($r = odbc_fetch_array($rs)) {
		$PD_YEAR = $r["PD_YEAR"];
        $PD_MONTH = $r["PD_MONTH"];
      	$USER_ID = $r["USER_ID"];

        
        if($month_year!="" && $month_year!=$PD_MONTH." - ".$PD_YEAR){
            
            $table .= '
			<tr>
				<th colspan=2>' . strtoupper($month_year) . '</th>
				<th> SUBTOTAL </th>
				<th style="text-align:right;">' . number_format($TOTAL_NOT_RECEIVED_LABEL_S) . '</th>
                <th style="text-align:right;" >' . number_format($LABEL_ETA_PENDING_S) . '</th>
                <th style="text-align:right;" >' . number_format($LABEL_ETA_PENDING_S) . '</th>
			</tr>';

            $FOLLOW_UP_REQUIRED_S=0;
			$LABEL_ETA_PENDING_S =0;
            $TOTAL_NOT_RECEIVED_LABEL_S=0;

        }

		$FOLLOW_UP_REQUIRED_T += $FOLLOW_UP_REQUIRED = $r["FOLLOW_UP_REQUIRED"];
        $LABEL_ETA_PENDING_T += $LABEL_ETA_PENDING = $r["LABEL_ETA_PENDING"];
		$TOTAL_NOT_RECEIVED_LABEL_T += $TOTAL_NOT_RECEIVED_LABEL = $r["TOTAL_NOT_RECEIVED_LABEL"];

        $FOLLOW_UP_REQUIRED_S += $FOLLOW_UP_REQUIRED;
        $LABEL_ETA_PENDING_S += $LABEL_ETA_PENDING;
		$TOTAL_NOT_RECEIVED_LABEL_S += $TOTAL_NOT_RECEIVED_LABEL;

        $month_year=$PD_MONTH." - ".$PD_YEAR;

		
		$table .= '
			<tr>
				<td>' . strtoupper($PD_YEAR) . '</td>
				<td>' . strtoupper($PD_MONTH) . '</td>
				<td>' .strtoupper($USER_ID).'</td>
               <td style="text-align:right;" >' . number_format($TOTAL_NOT_RECEIVED_LABEL) . '</td>
				<td style="text-align:right;" >' . number_format($FOLLOW_UP_REQUIRED) . '</td>
                <td style="text-align:right;" >' . number_format($LABEL_ETA_PENDING) . '</td>
			</tr>';

	}

    $table .= '
    <tr>
        <th colspan=2>' . strtoupper($month_year) . '</th>
        <th> SUBTOTAL </th>
        <th style="text-align:right;">' . number_format($TOTAL_NOT_RECEIVED_LABEL_S) . '</th>
        <th style="text-align:right;" >' . number_format($LABEL_ETA_PENDING_S) . '</th>
        <th style="text-align:right;" >' . number_format($LABEL_ETA_PENDING_S) . '</th>
    </tr>';

	$table .= '</tbody><tfoot>';

	$table .='<tr><th colspan=3> TOTAL </th>'
			.'<th style="text-align:right;">'.number_format($TOTAL_NOT_RECEIVED_LABEL_T).'</th>'
			.'<th style="text-align:right;">'.number_format($FOLLOW_UP_REQUIRED_T).'</th>'
			.'<th style="text-align:right;">'.number_format($LABEL_ETA_PENDING_T).'</th>';

	$table .= "</tr></tfoot></table>";


	return $table;

}

freezing_error_body();

function freezing_error_body() {

    
    $SAMPLE_DISPATCH_PENDING=SAMPLE_DISPATCH_PENDING_GROUP();
    $SAMPLE_APPROVAL_ETA_MISSING=SAMPLE_APPROVAL_ETA_MISSING_GROUP();
    $SAMPLE_APPROVAL_PENDING=SAMPLE_APPROVAL_PENDING_GROUP();
    $SPEC_SHEET_PENDING=SPEC_SHEET_PENDING_GROUP();
    $LABEL_PENDING=LABEL_PENDING_GROUP();

	$html = generate_freezing_error_mail_body(
        $SAMPLE_DISPATCH_PENDING,
        $SAMPLE_APPROVAL_ETA_MISSING, 
        $SAMPLE_APPROVAL_PENDING,
        $SPEC_SHEET_PENDING
        );

	$label_html = generate_label_error_mail_body(
			$LABEL_PENDING
			);
	

	include "admin/connection.php";
	 $query="SELECT email FROM tbl_order_cycle_mail_receipent WHERE mail_id='GLOBAL FREEZING ERROR' ";

	$rs=odbc_exec($conn_db,$query);

	$receipent="";
	while(odbc_fetch_row($rs)){
		$receipent.=odbc_result($rs,"email").",";
	}

	$cc_to=array();
	while (odbc_fetch_row($rs))
		{
			$r_email	= odbc_result($rs,"email");
			$c=$r_email;
			$cc_to[] = $c;		
		}

    $cc = implode(", ", $cc_to);

	$receipent=rtrim($receipent,",");


   // echo $html;


  
   // $receipent='rokib.zaman@apexfootwearltd.com , tahseen@apexfootwearltd.com ';

	//	$receipent='abid@apexfootwearltd.com';

	e_mail($receipent, "", "FREEZING ERROR REPORT", $html);



	//echo   $label_html;

	e_mail($receipent, "", "LABEL ERROR REPORT", $label_html);


    account_owner_opening_body();

}

function account_owner_opening_body() {

	include "admin/connection.php";

	$sql = "SELECT user_id,email FROM tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING'";

	$r = odbc_exec($conn_db, $sql);

	while (odbc_fetch_row($r)) {
		$e_mail = odbc_result($r, "email");
		$user_id = odbc_result($r, "user_id");


		$SAMPLE_DISPATCH_PENDING=SAMPLE_DISPATCH_PENDING($user_id);
		$SAMPLE_APPROVAL_ETA_MISSING=SAMPLE_APPROVAL_ETA_MISSING($user_id);
		$SAMPLE_APPROVAL_PENDING=SAMPLE_APPROVAL_PENDING($user_id);
		$SPEC_SHEET_PENDING=SPEC_SHEET_PENDING($user_id);
		$LABEL_PENDING=LABEL_PENDING($user_id);
	
		
		$subject = "FREEZING ERROR REPORT - ".strtoupper($user_id);
		$html = generate_freezing_error_mail_body(
			$SAMPLE_DISPATCH_PENDING,
			$SAMPLE_APPROVAL_ETA_MISSING, 
			$SAMPLE_APPROVAL_PENDING,
			$SPEC_SHEET_PENDING
			);

		

	//	$e_mail="abid@apexfootwearltd.com";

	// $e_mail='rokib.zaman@apexfootwearltd.com , tahseen@apexfootwearltd.com ';

			e_mail($e_mail, "", $subject, $html);

	
				$label_subject = "LABEL STATUS - ".strtoupper($user_id);
				$label_html = generate_label_error_mail_body($LABEL_PENDING);
			

			e_mail($e_mail, "", $label_subject, $label_html);



	}

}



function generate_freezing_error_mail_body(
    $SAMPLE_DISPATCH_PENDING,
    $SAMPLE_APPROVAL_ETA_MISSING, 
    $SAMPLE_APPROVAL_PENDING,
    $SPEC_SHEET_PENDING
    ) {
	$html = '

		<!DOCTYPE html>
		<html>
		<head>
			<meta charset="utf-8">
			<title></title>
		</head>
		<body>

			<style type="text/css">
				/* CLIENT-SPECIFIC STYLES */
				body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
				table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
				img { -ms-interpolation-mode: bicubic; }

				/* RESET STYLES */
				img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
				table { border-collapse: collapse !important; }
				body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
			</style>

			<div id="email" style="width:800px;margin: auto;background:white;">

		<!-- Header -->
		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#2980B9" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Sample Dispatch Pending </h3>
			</tr>
			</td>
		</table>

		<!--Table -->

		' . $SAMPLE_DISPATCH_PENDING . '
		<br/>

		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#3498DB" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Sample Approval ETA Missing </h3>
			</tr>
			</td>
		</table>

		' . $SAMPLE_APPROVAL_ETA_MISSING . '
		<br/>



		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#5DADE2" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;">Dispatched, Sample Approval Pending </h3>
			</tr>
			</td>
		</table>

		' . $SAMPLE_APPROVAL_PENDING . '
		<br/>
	

		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#DC7633" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;">Spec Sheet Pending</h3>
			</tr>
			</td>
		</table>

		' . $SPEC_SHEET_PENDING . '
		<br/>



		<br/>
	<!-- Footer -->
		<table role="presentation"  width="100%" cellspacing="0">
			<tr>
				<td style="padding: 10px 10px;">
					<p style="margin:0 0 12px 0; font-size:16px; line-height:24px; color: #99ACC2; font-family:Avenir"> Updated at ' . date("Y L d h:m:i") . '</p>
				</td>
				</tr>
			</table>
		</div>

		</body>
		</html>';

	return $html;

    
}




function generate_label_error_mail_body($LABEL_PENDING) {
	$html = '

		<!DOCTYPE html>
		<html>
		<head>
			<meta charset="utf-8">
			<title></title>
		</head>
		<body>

			<style type="text/css">
				/* CLIENT-SPECIFIC STYLES */
				body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
				table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
				img { -ms-interpolation-mode: bicubic; }

				/* RESET STYLES */
				img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
				table { border-collapse: collapse !important; }
				body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
			</style>

			<div id="email" style="width:800px;margin: auto;background:white;">

		<!-- Header -->
		



		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#C39BD3" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Label Pending </h3>
			</tr>
			</td>
		</table>

		' . $LABEL_PENDING . '
		<br/>
	<!-- Footer -->
		<table role="presentation"  width="100%" cellspacing="0">
			<tr>
				<td style="padding: 10px 10px;">
					<p style="margin:0 0 12px 0; font-size:16px; line-height:24px; color: #99ACC2; font-family:Avenir"> Updated at ' . date("Y L d h:m:i") . '</p>
				</td>
				</tr>
			</table>
		</div>

		</body>
		</html>';

	return $html;

    
}



function e_mail($to, $cc, $subject, $body) {

	ini_set('smtp_port', 465);
	ini_set('SMTP', 'mail.apexfootwearltd.com');
	ini_set('sendmail_from', 'ordermanage@apexfootwearltd.com');

	$email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
	$email_subject = $subject;
	$email_message = $body;
	$email_to = $to;
	$headers = "From: " . $email_from . "\r\n";
	$headers .= 'Cc: ' . $cc . "\r\n";
	$headers .= 'Bcc: abid@apexfootwearltd.com' . "\r\n";
	$headers .= 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
	$ok = @mail($email_to, $email_subject, $email_message, $headers);

	if ($ok) {
		return true;
	} else {
		return false;
	}
}