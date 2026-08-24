<?php

if (isset($_GET["notification"]) && $_GET["notification"] == "global_opening") {

	global_opening_body();
	exit;
}


if (isset($_GET["notification"]) && $_GET["notification"] == "global_closing") {

	global_closing_body();

	exit;
}


//order_receiving('AW', 22);

function order_receiving($ord_season, $ord_season_year) {

	$p = "";
	if ($ord_season == 'SS') {
		$p = "EAPEX";
	} else {
		$p = "IAPEX";
	}

	$PREFISSO = (2000 + $ord_season_year) . $p;

	include "admin/connection.php";

	odbc_exec($conn_db, "DELETE FROM [tbl_order_cycle_order_receive] WHERE [operation]='order_receive_opening' and CAST(entry_date AS date)= CAST(getdate() AS date) AND season='$ord_season' AND season_year=$ord_season_year");

	$sql = " INSERT INTO [tbl_order_cycle_order_receive](
			user_id, ORDER_RECEIVING_TARGET,  CFW_ORDER_RECIEIVING,  PENDING_ORDER_TO_BE_RECEIVED,  TOTAL_ORDER_RECEIVED_TILL_DATE, entry_date, operation, season, season_year)

			SELECT  user_id ,sum( ORDER_RECEIVING_TARGET) ORDER_RECEIVING_TARGET, sum(CFW_ORDER_RECIEIVING) CFW_ORDER_RECIEIVING, sum(PENDING_ORDER_TO_BE_RECEIVED) PENDING_ORDER_TO_BE_RECEIVED, sum(TOTAL_ORDER_RECEIVED_TILL_DATE) TOTAL_ORDER_RECEIVED_TILL_DATE, GETDATE() entry_date, 'order_receive_opening' operation, '$ord_season' season, $ord_season_year season_year
		from
		( ";

	$sql .= "SELECT
		u.user_id ,sum(o.QTORD) ORDER_RECEIVING_TARGET, 0 CFW_ORDER_RECIEIVING, 0 PENDING_ORDER_TO_BE_RECEIVED, 0 TOTAL_ORDER_RECEIVED_TILL_DATE
		from MDL_V_CUSTOMER_ORDER o
		inner join MDL_CUSTOMER_MAP m on o.CLIFOR_CODCF=m.CODCF
		left outer join tbl_customer_access c on m.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1 AND u.user_area='IM' and user_level='user'
		left outer join tbl_order ord on ord.PREFISSO='$PREFISSO' and o.PREFISSO= ord.PREFISSO
		and o.NORDCLI=ord.NORDCLI and o.NRIGOCL=ord.NRIGOCL
		where o.PREFISSO='$PREFISSO' and ord.PREFISSO is null 
		group by u.user_id
		UNION ALL ";

	$sql .= " SELECT
		u.user_id ,0 ORDER_RECEIVING_TARGET,sum(o.QTORD) CFW_ORDER_RECIEIVING, 0 PENDING_ORDER_TO_BE_RECEIVED, 0 TOTAL_ORDER_RECEIVED_TILL_DATE
		from MDL_V_CUSTOMER_ORDER o
		inner join MDL_CUSTOMER_MAP m on o.CLIFOR_CODCF=m.CODCF
		left outer join tbl_customer_access c on m.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1 AND u.user_area='IM' and user_level='user'
		left outer join tbl_order ord on o.PREFISSO=ord.PREFISSO and o.NORDCLI=ord.NORDCLI and o.NRIGOCL= ord.NRIGOCL
		where o.PREFISSO='$PREFISSO'
		and DATEDIFF(day,o.DTCONSR,getdate())<=2
		and ord.NRIGOCL is null
		group by u.user_id UNION ALL ";

	$sql .= " SELECT u.user_id ,0 ORDER_RECEIVING_TARGET , 0 CFW_ORDER_RECIEIVING ,sum(o.QTORD) PENDING_ORDER_TO_BE_RECEIVED, 0 TOTAL_ORDER_RECEIVED_TILL_DATE
		from MDL_V_CUSTOMER_ORDER o
		inner join MDL_CUSTOMER_MAP m on o.CLIFOR_CODCF=m.CODCF
		left outer join tbl_customer_access c on m.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1 AND u.user_area='IM' and user_level='user'
		left outer join tbl_order ord on o.PREFISSO=ord.PREFISSO and o.NORDCLI=ord.NORDCLI and o.NRIGOCL= ord.NRIGOCL
		where o.PREFISSO='$PREFISSO'
		and DATEDIFF(day,o.DTCONSR,getdate())>2
		and ord.NRIGOCL is null
		group by u.user_id
		UNION ALL ";

	$sql .= " SELECT u.user_id ,0 ORDER_RECEIVING_TARGET, 0 CFW_ORDER_RECIEIVING, 0 PENDING_ORDER_TO_BE_RECEIVED, sum(o.totalqty) TOTAL_ORDER_RECEIVED_TILL_DATE
		FROM
		tbl_order o
		left outer join tbl_customer_access c on o.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1 and u.user_area='IM' and user_level='user'
		where o.ord_season='$ord_season' and o.ord_season_year=$ord_season_year AND (o.order_status = 1) 
		GROUP BY u.user_id
		) x
		GROUP BY user_id";


	//	echo $sql;

	odbc_exec($conn_db, $sql);

}

function order_receive_table($season, $season_year, $user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND user_id='$user_id' ";
	}

	$q = "SELECT  [sl], user_id, ORDER_RECEIVING_TARGET,  CFW_ORDER_RECIEIVING,  PENDING_ORDER_TO_BE_RECEIVED,  TOTAL_ORDER_RECEIVED_TILL_DATE, entry_date, operation
  	FROM [tbl_order_cycle_order_receive] WHERE [operation]='order_receive_opening' and CAST(entry_date AS date) = CAST(getdate() AS date)  AND season='$season' and season_year=$season_year " . $condition;

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> AO  </th>
			<th> ORDER RECEIVING TARGET  </th>
			<th> CFW ORDER RECEIVE </th>
			<th> PENDING ORDER TO BE RECEIVED  </th>
			<th> TOTAL RECEIVED ORDERS TILL DATE  </th>
			</tr></thead> <tbody>';
	$T_ORDER_RECEIVING_TARGET = 0;
	$T_CFW_ORDER_RECIEIVING = 0;
	$T_PENDING_ORDER_TO_BE_RECEIVED = 0;
	$T_TOTAL_ORDER_RECEIVED_TILL_DATE = 0;

	while ($r = odbc_fetch_array($rs)) {
		$ac = $r["user_id"];
		$T_ORDER_RECEIVING_TARGET += $ORDER_RECEIVING_TARGET = $r["ORDER_RECEIVING_TARGET"];
		$T_CFW_ORDER_RECIEIVING += $CFW_ORDER_RECIEIVING = $r["CFW_ORDER_RECIEIVING"];
		$T_PENDING_ORDER_TO_BE_RECEIVED += $PENDING_ORDER_TO_BE_RECEIVED = $r["PENDING_ORDER_TO_BE_RECEIVED"];
		$T_TOTAL_ORDER_RECEIVED_TILL_DATE += $TOTAL_ORDER_RECEIVED_TILL_DATE = $r["TOTAL_ORDER_RECEIVED_TILL_DATE"];

		$table .= '
			<tr>
				<td>' . strtoupper($ac) . '</td>
				<td style="text-align:right;" >' . number_format($ORDER_RECEIVING_TARGET) . '</td>
				<td style="text-align:right;">' . number_format($CFW_ORDER_RECIEIVING) . '</td>
				<td style="text-align:right;">' . number_format($PENDING_ORDER_TO_BE_RECEIVED) . '</td>
				<td style="text-align:right;">' . number_format($TOTAL_ORDER_RECEIVED_TILL_DATE) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>
			<tr>
				<th></th>
				<th style="text-align:right;">' . number_format($T_ORDER_RECEIVING_TARGET) . '</th>
				<th style="text-align:right;">' . number_format($T_CFW_ORDER_RECIEIVING) . '</th>
				<th style="text-align:right;">' . number_format($T_PENDING_ORDER_TO_BE_RECEIVED) . '</th>
				<th style="text-align:right;">' . number_format($T_TOTAL_ORDER_RECEIVED_TILL_DATE) . '</th>
			</tr>';

	$table .= "</tfoot></table>";

	return $table;

}

function order_cycle_release($ord_season = 'SS', $ord_season_year = 20) {

	$p = "";
	if ($ord_season == 'SS') {
		$p = "EAPEX";
	} else {
		$p = "IAPEX";
	}

	$PREFISSO = (2000 + $ord_season_year) . $p;

	include "admin/connection.php";

	odbc_exec($conn_db, "DELETE FROM [tbl_order_cycle_order_release] WHERE [operation]='opening' and CAST(entry_date AS date)= CAST(getdate() AS date) AND season='$ord_season' AND season_year=$ord_season_year ");

	$sql = "INSERT INTO [tbl_order_cycle_order_release]([user_id]
      ,[ORDER_RELEASE_TARGET]
      ,[CFW_ORDER_RELEASE]
      ,[PENDING_ORDER_TO_BE_RELEASED]
      ,[INCOMPLETE_BOM]
      ,[TOTAL_RELEASED_ORDERS_TILL_DATE]
      ,[entry_date]
      ,[operation], [season], [season_year])

	select user_id user_id,
		sum(ORDER_RELEASE_TARGET) ORDER_RELEASE_TARGET,
		sum(CFW_ORDER_RELEASE) CFW_ORDER_RELEASE,
		sum(PENDING_ORDER_TO_BE_RELEASED) PENDING_ORDER_TO_BE_RELEASED,
		sum(INCOMPLETE_BOM) INCOMPLETE_BOM,
		sum(TOTAL_RELEASED_ORDERS_TILL_DATE) TOTAL_RELEASED_ORDERS_TILL_DATE
		,GETDATE() entry_date, 'Opening' operation, '$ord_season' seeason, $ord_season_year season_yeaer
		from (";

	//ORDER_RELEASE_TARGET
	$sql .= "
		SELECT
		u.user_id,
		sum(o.totalqty) ORDER_RELEASE_TARGET,
		0 CFW_ORDER_RELEASE,
		0 PENDING_ORDER_TO_BE_RELEASED,
		0 INCOMPLETE_BOM,
		0 TOTAL_RELEASED_ORDERS_TILL_DATE
		FROM view_im_order_with_sample o
		left outer join tbl_customer_access c on o.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and o.spec_status=0 and o.release_status='Complete' and IM_STATUS ='PLANNED'
		GROUP BY u.user_id";

	//CFW_ORDER_RELEASE
	$sql .= "
		UNION ALL

		SELECT
		u.user_id,
		0 ORDER_RELEASE_TARGET,
		sum(o.totalqty)  CFW_ORDER_RELEASE,
		0 PENDING_ORDER_TO_BE_RELEASED,
		0 INCOMPLETE_BOM,
		0 TOTAL_RELEASED_ORDERS_TILL_DATE
		FROM view_im_order_with_sample o
		left outer join tbl_customer_access c on o.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and o.spec_status=0 and o.release_status='Complete' and IM_STATUS ='PLANNED'
		and  o.spec_status_update_date= getdate()
		GROUP BY u.user_id";

	//PENDING_ORDER_TO_BE_RELEASED
	$sql .= "
		UNION ALL
		SELECT
		u.user_id,
		0 ORDER_RELEASE_TARGET,
		0 CFW_ORDER_RELEASE,
		sum(o.totalqty) PENDING_ORDER_TO_BE_RELEASED,
		0 INCOMPLETE_BOM,
		0 TOTAL_RELEASED_ORDERS_TILL_DATE
		FROM view_im_order_with_sample o
		left outer join tbl_customer_access c on o.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and o.spec_status=0 and o.release_status='Complete' and IM_STATUS ='PLANNED'
		and  DATEDIFF(day,o.spec_status_update_date, getdate())>1
		GROUP BY u.user_id";

	//INCOMPLETE_BOM
	$sql .= "
		UNION ALL
		SELECT
		u.user_id,
		0 ORDER_RELEASE_TARGET,
		0 CFW_ORDER_RELEASE,
		0 PENDING_ORDER_TO_BE_RELEASED,
		sum(o.totalqty) INCOMPLETE_BOM,
		0 TOTAL_RELEASED_ORDERS_TILL_DATE
		FROM view_im_order_with_sample o
		left outer join tbl_customer_access c on o.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and  isnull(o.status_of_bom,'') in('','Patially Complete','Partially Complete') and IM_STATUS='PLANNED'
		and  isnull(o.release_status,'') =''
		GROUP BY u.user_id";
	//PENDING_ORDER_TO_BE_RELEASED
	$sql .= "
		UNION ALL
		SELECT
		u.user_id,
		0 ORDER_RELEASE_TARGET,
		0 CFW_ORDER_RELEASE,
		0 PENDING_ORDER_TO_BE_RELEASED,
		0 INCOMPLETE_BOM,
		sum(o.totalqty) TOTAL_RELEASED_ORDERS_TILL_DATE
		FROM view_im_order_with_sample o
		left outer join tbl_customer_access c on o.cust_code= c.cust_code
		inner join tbl_user u on c.user_id= u.user_id and u.active=1
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and  IM_STATUS in('RELEASED','RELEASED APPEND')
		GROUP BY u.user_id
		) x
		GROUP BY user_id";

	//echo $sql;

	odbc_exec($conn_db, $sql);

}

function order_release_table($season, $season_year,$user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND user_id='$user_id' ";
	}

	$q = "SELECT  [sl]
      ,[user_id]
      ,[ORDER_RELEASE_TARGET]
      ,[CFW_ORDER_RELEASE]
      ,[PENDING_ORDER_TO_BE_RELEASED]
      ,[INCOMPLETE_BOM]
      ,[TOTAL_RELEASED_ORDERS_TILL_DATE]
      ,[entry_date]
      ,[operation]
  FROM [tbl_order_cycle_order_release] WHERE [operation]='opening' and CAST(entry_date AS date) = CAST(getdate() AS date) and season='$season' AND season_year=$season_year" . $condition;

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> AO  </th>
			<th> ORDER RELEASE TARGET  </th>
			<th> CFW ORDER RELEASE  </th>
			<th> PENDING ORDER TO BE RELEASED  </th>
			<th> INCOMPLETE BOM  </th>
			<th> TOTAL RELEASED ORDERS TILL DATE  </th>
			</tr></thead> <tbody>';
	$T_ORDER_RELEASE_TARGET = 0;
	$T_CFW_ORDER_RELEASE = 0;
	$T_PENDING_ORDER_TO_BE_RELEASED = 0;
	$T_INCOMPLETE_BOM = 0;
	$T_TOTAL_RELEASED_ORDERS_TILL_DATE = 0;

	while ($r = odbc_fetch_array($rs)) {
		$ac = $r["user_id"];
		$T_ORDER_RELEASE_TARGET += $ORDER_RELEASE_TARGET = $r["ORDER_RELEASE_TARGET"];
		$T_CFW_ORDER_RELEASE += $CFW_ORDER_RELEASE = $r["CFW_ORDER_RELEASE"];
		$T_PENDING_ORDER_TO_BE_RELEASED += $PENDING_ORDER_TO_BE_RELEASED = $r["PENDING_ORDER_TO_BE_RELEASED"];
		$T_INCOMPLETE_BOM += $INCOMPLETE_BOM = $r["INCOMPLETE_BOM"];
		$T_TOTAL_RELEASED_ORDERS_TILL_DATE += $TOTAL_RELEASED_ORDERS_TILL_DATE = $r["TOTAL_RELEASED_ORDERS_TILL_DATE"];

		$table .= '
			<tr>
				<td>' . strtoupper($ac) . '</td>
				<td style="text-align:right;">' . number_format($ORDER_RELEASE_TARGET) . '</td>
				<td style="text-align:right;">' . number_format($CFW_ORDER_RELEASE) . '</td>
				<td style="text-align:right;">' . number_format($PENDING_ORDER_TO_BE_RELEASED) . '</td>
				<td style="text-align:right;">' . number_format($INCOMPLETE_BOM) . '</td>
				<td style="text-align:right;">' . number_format($TOTAL_RELEASED_ORDERS_TILL_DATE) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>
			<tr>
				<th></th>
				<th style="text-align:right;">' . number_format($T_ORDER_RELEASE_TARGET) . '</th>
				<th style="text-align:right;">' . number_format($T_CFW_ORDER_RELEASE) . '</th>
				<th style="text-align:right;">' . number_format($T_PENDING_ORDER_TO_BE_RELEASED) . '</th>
				<th style="text-align:right;">' . number_format($T_INCOMPLETE_BOM) . '</th>
				<th style="text-align:right;">' . number_format($T_TOTAL_RELEASED_ORDERS_TILL_DATE) . '</th>
			</tr>';

	$table .= "</tfoot></table>";

	return $table;
}

function techsheet_release($ord_season, $ord_season_year) {

	$p = "";
	if ($ord_season == 'SS') {
		$p = "EAPEX";
	} else {
		$p = "IAPEX";
	}

	$PREFISSO = (2000 + $ord_season_year) . $p;

	include "admin/connection.php";

	odbc_exec($conn_db, "DELETE FROM [tbl_order_cycle_spec_release] WHERE [operation]='SPEC RELEASE' and CAST(entry_date AS date)= CAST(getdate() AS date) AND season='$ord_season' AND season_year=$ord_season_year");

	$sql = " INSERT INTO [tbl_order_cycle_spec_release](
			user_id, SPEC_RELEASE_TARGET
			, CFW_SPEC_RELEASE
			, PENDING_SPEC_TO_BE_RELEASED
			, ORDERS_WITH_PENDING_APPROVAL
			, TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE, operation, entry_date
			, season, season_year)


			select user_id user_id
			, sum(SPEC_RELEASE_TARGET) SPEC_RELEASE_TARGET
			, sum(CFW_SPEC_RELEASE) CFW_SPEC_RELEASE
			, sum(PENDING_SPEC_TO_BE_RELEASED) PENDING_SPEC_TO_BE_RELEASED
			, sum(ORDERS_WITH_PENDING_APPROVAL) ORDERS_WITH_PENDING_APPROVAL
			, SUM(TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE) TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE
			,'SPEC RELEASE' OPERATION
			, GETDATE() ENTRY_DATE
			, '$ord_season' season, $ord_season_year season_year
			from
			(
			 ";

	$sql .= " SELECT
			u.user_id
			, sum(totalqty) SPEC_RELEASE_TARGET
			,0 CFW_SPEC_RELEASE
			,0 PENDING_SPEC_TO_BE_RELEASED
			,0 ORDERS_WITH_PENDING_APPROVAL
			,0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

			FROM view_im_order_with_sample o
			left outer join tbl_customer_access c on o.cust_code= c.cust_code
			inner join tbl_user u on c.user_id= u.user_id and u.active=1
			where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
			and o.spec_status=0 and o.release_status='Complete'
			and o.im_status in('RELEASED','RELEASED APPEND')
			and o.approval in('JUST FOR INFO','Yes')
			group by u.user_id

			union all ";

	$sql .= " SELECT
			u.user_id
			,0 SPEC_RELEASE_TARGET
			,sum(totalqty) CFW_SPEC_RELEASE
			,0 PENDING_SPEC_TO_BE_RELEASED
			,0 ORDERS_WITH_PENDING_APPROVAL
			,0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

			FROM view_im_order_with_sample o
			left outer join tbl_customer_access c on o.cust_code= c.cust_code
			inner join tbl_user u on c.user_id= u.user_id and u.active=1
			where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
			and o.spec_status=0 and o.release_status='Complete'
			and o.im_status in('RELEASED','RELEASED APPEND')
			and o.approval in('JUST FOR INFO','Yes')
			and  DATEDIFF(day,o.approved_date, getdate())<=5
			group by u.user_id

			UNION ALL ";

	$sql .= " SELECT
			u.user_id
			,0 SPEC_RELEASE_TARGET
			,0 CFW_SPEC_RELEASE
			,sum(totalqty) PENDING_SPEC_TO_BE_RELEASED
			,0 ORDERS_WITH_PENDING_APPROVAL
			,0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

			FROM view_im_order_with_sample o
			left outer join tbl_customer_access c on o.cust_code= c.cust_code
			inner join tbl_user u on c.user_id= u.user_id and u.active=1
			where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
			and o.spec_status=0 and o.release_status='Complete'
			and o.im_status in('RELEASED','RELEASED APPEND')
			and o.approval in('JUST FOR INFO','Yes')
			and  o.approved_date< getdate()
			and  DATEDIFF(day,o.approved_date, getdate())>5
			group by u.user_id

			UNION ALL ";

	$sql .= " SELECT
			u.user_id
			,0 SPEC_RELEASE_TARGET
			,0 CFW_SPEC_RELEASE
			,0 PENDING_SPEC_TO_BE_RELEASED
			,sum(totalqty) ORDERS_WITH_PENDING_APPROVAL
			,0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

			FROM view_im_order_with_sample o
			left outer join tbl_customer_access c on o.cust_code= c.cust_code
			inner join tbl_user u on c.user_id= u.user_id and u.active=1
			where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
			and o.spec_status=0 and o.release_status='Complete'
			and o.im_status in('RELEASED','RELEASED APPEND')
			and ISNULL(o.approval,'') in('','No')
			group by u.user_id

			UNION ALL ";

	$sql .= " SELECT
			u.user_id
			,0 SPEC_RELEASE_TARGET
			,0 CFW_SPEC_RELEASE
			,0 PENDING_SPEC_TO_BE_RELEASED
			,0 ORDERS_WITH_PENDING_APPROVAL
			,sum(totalqty) TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

			FROM view_im_order_with_sample o
			left outer join tbl_customer_access c on o.cust_code= c.cust_code
			inner join tbl_user u on c.user_id= u.user_id and u.active=1
			where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
			and o.spec_status in(1,2,3,5,6,8) and o.release_status='Complete'
			and o.im_status in('RELEASED','RELEASED APPEND')
			group by u.user_id

			) X
			GROUP BY user_id";

	odbc_exec($conn_db, $sql);

}

function spec_release_table($season, $season_year, $user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND user_id='$user_id' ";
	}

	$q = "SELECT
			user_id, SPEC_RELEASE_TARGET
			, CFW_SPEC_RELEASE
			, PENDING_SPEC_TO_BE_RELEASED
			, ORDERS_WITH_PENDING_APPROVAL
			, TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE, entry_date, operation
  	FROM [tbl_order_cycle_spec_release] WHERE [operation]='SPEC RELEASE' and CAST(entry_date AS date) = CAST(getdate() AS date)  AND season='$season' AND season_year=$season_year " . $condition;

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> AO  </th>
			<th> SPEC RELEASE TARGET  </th>
			<th> CFW SPEC RELEASE  </th>
			<th> PENDING SPEC TO BE RELEASED </th>
			<th> ORDERS WITH PENDING APPROVAL</th>
			<th> TOTAL SPECS RELEASED BY IB TILL DATE </th>
			</tr></thead> <tbody>';
	$T_SPEC_RELEASE_TARGET = 0;
	$T_CFW_SPEC_RELEASE = 0;
	$T_PENDING_SPEC_TO_BE_RELEASED = 0;
	$T_ORDERS_WITH_PENDING_APPROVAL = 0;
	$T_TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE = 0;

	while ($r = odbc_fetch_array($rs)) {
		$ac = strtoupper($r["user_id"]);
		$T_SPEC_RELEASE_TARGET += $SPEC_RELEASE_TARGET = $r["SPEC_RELEASE_TARGET"];
		$T_CFW_SPEC_RELEASE += $CFW_SPEC_RELEASE = $r["CFW_SPEC_RELEASE"];
		$T_PENDING_SPEC_TO_BE_RELEASED += $PENDING_SPEC_TO_BE_RELEASED = $r["PENDING_SPEC_TO_BE_RELEASED"];
		$T_ORDERS_WITH_PENDING_APPROVAL += $ORDERS_WITH_PENDING_APPROVAL = $r["ORDERS_WITH_PENDING_APPROVAL"];
		$T_TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE += $TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE = $r["TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE"];

		$table .= '
			<tr>
				<td>' . $ac . '</td>
				<td style="text-align:right;" >' . number_format($SPEC_RELEASE_TARGET) . '</td>
				<td style="text-align:right;">' . number_format($CFW_SPEC_RELEASE) . '</td>
				<td style="text-align:right;">' . number_format($PENDING_SPEC_TO_BE_RELEASED) . '</td>
				<td style="text-align:right;">' . number_format($ORDERS_WITH_PENDING_APPROVAL) . '</td>
				<td style="text-align:right;">' . number_format($TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE) . '</td>
			</tr>';

	}
	$table .= '</tbody><tfoot>
			<tr>
				<th></th>
				<th style="text-align:right;">' . number_format($T_SPEC_RELEASE_TARGET) . '</th>
				<th style="text-align:right;">' . number_format($T_CFW_SPEC_RELEASE) . '</th>
				<th style="text-align:right;">' . number_format($T_PENDING_SPEC_TO_BE_RELEASED) . '</th>
				<th style="text-align:right;">' . number_format($T_ORDERS_WITH_PENDING_APPROVAL) . '</th>
				<th style="text-align:right;">' . number_format($T_TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE) . '</th>
			</tr>';

	$table .= "</tfoot></table>";

	return $table;

}

//global_opening_body();




function global_opening_body() {

	include "include/function_common.php";

	$curr_season=ReturnFieldValue("tbl_serial_manage","","season");
	$curr_season_year=ReturnFieldValue("tbl_serial_manage","","season_year");

	$prev_season=ReturnFieldValue("tbl_season_list","sl=(SELECT (SL-1) SL FROM tbl_season_list WHERE season_code='".$curr_season."' and season_year=".$curr_season_year.")", "season_code");

	$prev_season_year=ReturnFieldValue("tbl_season_list","sl=(SELECT (SL-1) SL FROM tbl_season_list WHERE season_code='".$curr_season."' and season_year=".$curr_season_year.")", "season_year");



	$ord_season = 'SS';
	$ord_season_year = 23;

	order_receiving($curr_season,$curr_season_year);
	order_cycle_release($curr_season,$curr_season_year);
	techsheet_release($curr_season,$curr_season_year);

	$receive_table = order_receive_table($curr_season,$curr_season_year);
	$release_table = order_release_table($curr_season,$curr_season_year);
	$techsheet_release = spec_release_table($curr_season,$curr_season_year);



	order_receiving($prev_season,$prev_season_year);
	order_cycle_release($prev_season,$prev_season_year);
	techsheet_release($prev_season,$prev_season_year);

	$prev_receive_table = order_receive_table($prev_season,$prev_season_year);
	$prev_release_table = order_release_table($prev_season,$prev_season_year);
	$prev_techsheet_release = spec_release_table($prev_season,$prev_season_year);

	$html = generate_mail_body($curr_season.$curr_season_year, $receive_table, $release_table, $techsheet_release,
		$prev_season.$prev_season_year,  $prev_receive_table, $prev_release_table, $prev_techsheet_release
	);

	include "admin/connection.php";
	$query="SELECT email FROM tbl_order_cycle_mail_receipent WHERE mail_id='GLOBAL REPORT OPENING' ";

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

	 $receipent;




	//	echo $html;

	e_mail($receipent, "", "GLOBAL OPENING REPORT", $html);

account_owner_opening_body($curr_season, $curr_season_year, $prev_season, $prev_season_year);

}

function account_owner_opening_body($curr_season, $curr_season_year, $prev_season, $prev_season_year) {

	include "admin/connection.php";

	$sql = "SELECT user_id,email FROM tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT OPENING'";

	$r = odbc_exec($conn_db, $sql);

	while (odbc_fetch_row($r)) {
		$e_mail = odbc_result($r, "email");
		$user_id = odbc_result($r, "user_id");

		$receive_table = order_receive_table($curr_season, $curr_season_year,$user_id);
		$release_table = order_release_table($curr_season, $curr_season_year,$user_id);
		$techsheet_release = spec_release_table($curr_season, $curr_season_year,$user_id);

		$prev_receive_table = order_receive_table($prev_season, $prev_season_year,$user_id);
		$prev_release_table = order_release_table($prev_season, $prev_season_year,$user_id);
		$prev_techsheet_release = spec_release_table($prev_season, $prev_season_year, $user_id);

		$html = generate_mail_body($curr_season.$curr_season_year, $receive_table, $release_table, $techsheet_release, 
			$prev_season.$prev_season_year, $prev_receive_table, $prev_release_table, $prev_techsheet_release);


		$subject = "OPENING ORDER STATUS - ".strtoupper($user_id);

		//$e_mail="abid@apexfootwearltd.com";
			e_mail($e_mail, "", $subject, $html);

	}

}

function generate_mail_body($season, $receive_table, $release_table, $techsheet_release, $prev_season, $prev_receive_table, $prev_release_table, $prev_techsheet_release) {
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
		<h2> SEASON '. $season  .'</h2>
		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A4BD" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Receiving Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Receive Table -->

		' . $receive_table . '
		<br/>

		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A555" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Release Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Release Table -->
		' . $release_table . '
		<br/>



		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#F5B041" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Spec Release Status</h3>
			</tr>
			</td>
		</table>

		' . $techsheet_release . '
		<br/>



		<!-- Header -->
		<h2> SEASON '. $prev_season  .'</h2>
		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A4BD" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Receiving Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Receive Table -->

		' . $prev_receive_table . '
		<br/>

		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A555" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Release Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Release Table -->
		' . $prev_release_table . '
		<br/>



		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#F5B041" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Spec Release Status</h3>
			</tr>
			</td>
		</table>

		' . $prev_techsheet_release . '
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




/**
 * Closing Start
 **/

/**
 * RECEIVE CLOSING
 **/
function order_receive_closing($ord_season, $ord_season_year) {

	$p = "";
	if ($ord_season == 'SS') {
		$p = "EAPEX";
	} else {
		$p = "IAPEX";
	}

	$PREFISSO = (2000 + $ord_season_year) . $p;

	include "admin/connection.php";

	odbc_exec($conn_db, "DELETE FROM [tbl_order_cycle_order_receive_close] WHERE [operation]='order_receive_closing' and CAST(entry_date AS date)= CAST(getdate() AS date) AND season='$ord_season' AND season_year=$ord_season_year ");

	$sql = " INSERT INTO [tbl_order_cycle_order_receive_close](
			user_id, ORDER_RECEIVING_TARGET,  ORDER_RECEIVING_TARGET_ACHIEVED, PENDING_ORDER_TO_BE_RECEIVED, TOTAL_ORDER_IN_APEX_TILL_DATE, entry_date, operation, season, season_year)


			SELECT        x.user_id, r.ORDER_RECEIVING_TARGET, SUM(x.ORDER_RECEIVING_TARGET_ACHIEVED) AS ORDER_RECEIVING_TARGET_ACHIEVED
			, SUM(x.PENDING_ORDER_TO_BE_RECEIVED) AS PENDING_ORDER_TO_BE_RECEIVED,
			 SUM(x.TOTAL_ORDER_IN_APEX_TILL_DATE) AS TOTAL_ORDER_IN_APEX_TILL_DATE
			 , getdate() entry_date, 'order_receive_closing' OPERATION, '$ord_season' season, $ord_season_year season_year
			FROM            ( ";

	//ORDER_RECEIVING_TARGET_ACHIEVED

	$sql .= "	SELECT        u.user_id, SUM(totalqty) AS ORDER_RECEIVING_TARGET_ACHIEVED, 0 AS PENDING_ORDER_TO_BE_RECEIVED, 0 AS TOTAL_ORDER_IN_APEX_TILL_DATE
			  FROM            dbo.tbl_order AS o LEFT OUTER JOIN
			                            dbo.tbl_customer_access AS c ON o.cust_code = c.cust_code INNER JOIN
			                            dbo.tbl_user AS u ON c.user_id = u.user_id AND u.active = 1
			  WHERE o.ord_season='$ord_season' and o.ord_season_year=$ord_season_year AND (o.order_status = 1) 
			  AND (CONVERT(date, o.entry_date) = CONVERT(date, GETDATE()))
			  GROUP BY u.user_id
			  UNION ALL ";

	//PENDING_ORDER_TO_BE_RECEIVED

	$sql .= "	SELECT        c.user_id, 0 AS ORDER_RECEIVING_TARGET_ACHIEVED, SUM(o.QTORD) AS PENDING_ORDER_TO_BE_RECEIVED, 0 AS TOTAL_ORDER_IN_APEX_TILL_DATE
			  FROM            dbo.MDL_V_CUSTOMER_ORDER AS o INNER JOIN
			                           dbo.MDL_CUSTOMER_MAP AS m ON o.CLIFOR_CODCF = m.CODCF LEFT OUTER JOIN
			                           dbo.tbl_customer_access AS c ON m.cust_code = c.cust_code INNER JOIN
			                           dbo.tbl_user AS u ON c.user_id = u.user_id AND u.active = 1 AND u.user_area = 'IM' AND user_level = 'user' LEFT OUTER JOIN
			                           dbo.tbl_order AS ord ON o.PREFISSO = ord.PREFISSO AND o.NORDCLI = ord.NORDCLI AND o.NRIGOCL = ord.NRIGOCL
			  WHERE        (o.PREFISSO = '$PREFISSO') AND (DATEDIFF(day, o.DTCONSR, GETDATE()) > 2) AND (ord.NRIGOCL IS NULL) 
			  GROUP BY c.user_id
			  UNION ALL ";

	//TOTAL_ORDER_IN_APEX_TILL_DATE

	$sql .= "	SELECT        u.user_id, 0 AS ORDER_RECEIVING_TARGET_ACHIEVED, 0 AS PENDING_ORDER_TO_BE_RECEIVED, SUM(o.totalqty) AS TOTAL_ORDER_IN_APEX_TILL_DATE
			  FROM            dbo.tbl_order AS o LEFT OUTER JOIN
			                           dbo.tbl_customer_access AS c ON o.cust_code = c.cust_code INNER JOIN
			                           dbo.tbl_user AS u ON c.user_id = u.user_id AND u.active = 1 AND u.user_area = 'IM' AND user_level = 'user'
			  WHERE      o.order_status=1 AND  (o.ord_season = '$ord_season' and o.ord_season_year=$ord_season_year) AND (o.order_status = 1) 
			  GROUP BY u.user_id) AS x LEFT OUTER JOIN
			 dbo.tbl_order_cycle_order_receive AS r ON x.user_id = r.user_id AND CONVERT(date, r.entry_date) = CONVERT(date, GETDATE()) AND r.season='$ord_season' AND r.season_year = $ord_season_year
			GROUP BY x.user_id, r.ORDER_RECEIVING_TARGET";




	odbc_exec($conn_db, $sql);

}

function order_receive_closing_table($season, $season_year, $user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND user_id='$user_id' ";
	}

	$q = "SELECT  [sl], user_id, ORDER_RECEIVING_TARGET,  ORDER_RECEIVING_TARGET_ACHIEVED,  
	ACHIVE_PERCENT, PENDING_ORDER_TO_BE_RECEIVED, TOTAL_ORDER_IN_APEX_TILL_DATE, entry_date, operation
	 	FROM [tbl_order_cycle_order_receive_close] 
		 WHERE [operation]='order_receive_closing' and CAST(entry_date AS date) = CAST(getdate() AS date) AND season='$season' AND season_year='$season_year' " . $condition
		 . " ORDER BY user_id";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> AO  </th>
			<th> ORDER RECEIVING TARGET ACHIEVED </th>
			<th> ACHIEVED(%)  </th>
			<th> PENDING ORDER TO BE RECEIVED  </th>
			<th> TOTAL ORDER IN APEX TILL DATE  </th>
			</tr></thead> <tbody>';
	$T_ORDER_RECEIVING_TARGET = 0;
	$T_ORDER_RECEIVING_TARGET_ACHIEVED = 0;
	$T_ACHIVE_PERCENT = 0;
	$T_PENDING_ORDER_TO_BE_RECEIVED = 0;
	$T_TOTAL_ORDER_IN_APEX_TILL_DATE = 0;

	while ($r = odbc_fetch_array($rs)) {
		$ac = $r["user_id"];
		$T_ORDER_RECEIVING_TARGET += $ORDER_RECEIVING_TARGET = $r["ORDER_RECEIVING_TARGET"];
		$T_ORDER_RECEIVING_TARGET_ACHIEVED += $ORDER_RECEIVING_TARGET_ACHIEVED = $r["ORDER_RECEIVING_TARGET_ACHIEVED"];
		$ACHIVE_PERCENT = 0;
		if ($ORDER_RECEIVING_TARGET > 0) {
			$ACHIVE_PERCENT = ($ORDER_RECEIVING_TARGET_ACHIEVED / $ORDER_RECEIVING_TARGET) * 100;
		}

		$T_PENDING_ORDER_TO_BE_RECEIVED += $PENDING_ORDER_TO_BE_RECEIVED = $r["PENDING_ORDER_TO_BE_RECEIVED"];
		$T_TOTAL_ORDER_IN_APEX_TILL_DATE += $TOTAL_ORDER_IN_APEX_TILL_DATE = $r["TOTAL_ORDER_IN_APEX_TILL_DATE"];

		$table .= '
			<tr>
				<td>' . strtoupper($ac) . '</td>
				<td style="text-align:right;" >' . number_format($ORDER_RECEIVING_TARGET_ACHIEVED) . '</td>
				<td style="text-align:right;" >' . number_format($ACHIVE_PERCENT) . '%</td>
				<td style="text-align:right;">' . number_format($PENDING_ORDER_TO_BE_RECEIVED) . '</td>
				<td style="text-align:right;">' . number_format($TOTAL_ORDER_IN_APEX_TILL_DATE) . '</td>
			</tr>';

	}

	if ($T_ORDER_RECEIVING_TARGET > 0) {
		$T_ACHIVE_PERCENT = ($T_ORDER_RECEIVING_TARGET_ACHIEVED / $T_ORDER_RECEIVING_TARGET) * 100;
	}

	$table .= '</tbody><tfoot>
			<tr>
				<th></th>
				<th style="text-align:right;">' . number_format($T_ORDER_RECEIVING_TARGET_ACHIEVED) . '</th>
				<th style="text-align:right;">' . number_format($T_ACHIVE_PERCENT) . '%</th>
				<th style="text-align:right;">' . number_format($T_PENDING_ORDER_TO_BE_RECEIVED) . '</th>
				<th style="text-align:right;">' . number_format($T_TOTAL_ORDER_IN_APEX_TILL_DATE) . '</th>
			</tr>';

	$table .= "</tfoot></table>";

	return $table;

}

/**
 * ORDER RELEASE CLOSING
 *
 **/

function order_cycle_release_closing($ord_season = 'SS', $ord_season_year = 20) {

	$p = "";
	if ($ord_season == 'SS') {
		$p = "EAPEX";
	} else {
		$p = "IAPEX";
	}

	$PREFISSO = (2000 + $ord_season_year) . $p;

	include "admin/connection.php";

	odbc_exec($conn_db, "DELETE FROM [tbl_order_cycle_order_release_close] WHERE [operation]='order_release_close' and CAST(entry_date AS date)= CAST(getdate() AS date)  AND season='$ord_season' AND season_year='$ord_season_year' ");

	$sql = "INSERT INTO [tbl_order_cycle_order_release_close]
		([user_id]
		      ,[ORDER_RELEASE_TARGET]
		      ,[ORDER_RELEASE_TARGET_ACHIVED]
		      ,[PENDING_ORDER_TO_BE_RELEASED]
		      ,[INCOMPLETE_BOM]
		      ,[TOTAL_RELEASED_ORDERS_TILL_DATE]
		      ,[entry_date]
		      ,[operation]
		      ,[season]
		      ,[season_year])

		select
		x.user_id, r.ORDER_RELEASE_TARGET,
		sum(x.ORDER_RELEASE_TARGET_ACHIVED) ORDER_RELEASE_TARGET_ACHIVED,
		sum(x.PENDING_ORDER_TO_BE_RELEASED) PENDING_ORDER_TO_BE_RELEASED,
		sum(x.INCOMPLETE_BOM) INCOMPLETE_BOM,
		sum(x.TOTAL_RELEASED_ORDERS_TILL_DATE) TOTAL_RELEASED_ORDERS_TILL_DATE,
		getdate() entry_date,
		'order_release_close' operation
		, '$ord_season' , $ord_season_year
		FROM
		( ";

	$sql .= " SELECT
		u.user_id,
		sum(totalqty) ORDER_RELEASE_TARGET_ACHIVED,
		0 PENDING_ORDER_TO_BE_RELEASED,
		0 INCOMPLETE_BOM,
		0 TOTAL_RELEASED_ORDERS_TILL_DATE
		from
		
		tbl_user u 
		left outer join tbl_customer_access c on c.user_id= u.user_id and u.active=1
		left outer join tbl_order o on o.cust_code= c.cust_code
		left outer join tbl_order_status s on s.order_id= o.order_id
		
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and o.order_status=1
		and s.op_id=11
		and u.active=1
		and convert(date,s.entry_date)= convert(date,GETDATE())
		GROUP BY u.user_id
		UNION ALL";

	$sql .= " SELECT
		u.user_id,
		0 ORDER_RELEASE_TARGET_ACHIVED,
		sum(totalqty) PENDING_ORDER_TO_BE_RELEASED,
		0 INCOMPLETE_BOM,
		0 TOTAL_RELEASED_ORDERS_TILL_DATE
		FROM 
		tbl_user u
		left outer join tbl_customer_access c on c.user_id= u.user_id 
		left outer join view_im_order_with_sample o  on o.cust_code= c.cust_code
		
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and o.spec_status=0 and o.release_status='Complete' and IM_STATUS ='PLANNED'
		and u.active=1
		GROUP BY u.user_id
		UNION ALL";

	$sql .= " SELECT
		u.user_id,
		0 ORDER_RELEASE_TARGET_ACHIVED,
		0 PENDING_ORDER_TO_BE_RELEASED,
		sum(totalqty) INCOMPLETE_BOM,
		0 TOTAL_RELEASED_ORDERS_TILL_DATE
		FROM tbl_user u
		left outer join tbl_customer_access c on c.user_id= u.user_id 
		left outer join view_im_order_with_sample o  on o.cust_code= c.cust_code
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and  isnull(o.status_of_bom,'') in('','Patially Complete','Partially Complete') and IM_STATUS='PLANNED'
		and u.active=1
		GROUP BY u.user_id
		UNION ALL";

	$sql .= " SELECT
		u.user_id,
		0 ORDER_RELEASE_TARGET_ACHIVED,
		0 PENDING_ORDER_TO_BE_RELEASED,
		0 INCOMPLETE_BOM,
		sum(totalqty) TOTAL_RELEASED_ORDERS_TILL_DATE

		FROM  tbl_user u
		left outer join tbl_customer_access c on c.user_id= u.user_id and u.active=1
		left outer join view_im_order_with_sample o  on o.cust_code= c.cust_code
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		
		and o.im_status in('RELEASED','RELEASED APPEND')
		and u.active=1
		group by u.user_id
		) x
		 left outer join tbl_order_cycle_order_release r on x.user_id= r.user_id and convert(date,r.entry_date)=convert(date,getdate())  AND r.season='$ord_season' AND r.season_year = $ord_season_year
		GROUP BY x.user_id, r.ORDER_RELEASE_TARGET
		";

	//and o.spec_status in(1,2,3,5,6,8) and o.release_status='Complete'

	odbc_exec($conn_db, $sql);

}

function order_release_closing_table($season, $season_year,$user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND user_id='$user_id' ";
	}

	$q = "SELECT [sl]
      ,[user_id]
      ,[ORDER_RELEASE_TARGET]
      ,[ORDER_RELEASE_TARGET_ACHIVED]
      ,[PENDING_ORDER_TO_BE_RELEASED]
      ,[INCOMPLETE_BOM]
      ,[TOTAL_RELEASED_ORDERS_TILL_DATE]
      ,[entry_date]
      ,[operation]
  FROM [tbl_order_cycle_order_release_close] 
  WHERE  CAST(entry_date AS date) = CAST(getdate() AS date)  AND season='$season' AND season_year='$season_year' " . $condition
  . " ORDER BY USER_ID ";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> AO  </th>
			<th> ORDER RELEASE TARGET ACHIEVED </th>
			<th> ACHIEVED(%)  </th>
			<th> PENDING ORDER TO BE RELEASED  </th>
			<th> INCOMPLETE BOM  </th>
			<th> TOTAL RELEASED ORDERS TILL DATE  </th>
			</tr></thead> <tbody>';
	$T_ORDER_RELEASE_TARGET = 0;
	$T_ORDER_RELEASE_TARGET_ACHIVED = 0;
	$T_ACHIVE_PERCENT = 0;
	$T_PENDING_ORDER_TO_BE_RELEASED = 0;
	$T_INCOMPLETE_BOM = 0;
	$T_TOTAL_RELEASED_ORDERS_TILL_DATE = 0;

	while ($r = odbc_fetch_array($rs)) {
		$ac = $r["user_id"];
		$T_ORDER_RELEASE_TARGET += $ORDER_RELEASE_TARGET = $r["ORDER_RELEASE_TARGET"];
		$T_ORDER_RELEASE_TARGET_ACHIVED += $ORDER_RELEASE_TARGET_ACHIVED = $r["ORDER_RELEASE_TARGET_ACHIVED"];

		$ACHIVE_PERCENT = 0;

		if ($ORDER_RELEASE_TARGET_ACHIVED > 0) {
			$ACHIVE_PERCENT = ($ORDER_RELEASE_TARGET_ACHIVED / $ORDER_RELEASE_TARGET) * 100;
		}

		$T_PENDING_ORDER_TO_BE_RELEASED += $PENDING_ORDER_TO_BE_RELEASED = $r["PENDING_ORDER_TO_BE_RELEASED"];
		$T_INCOMPLETE_BOM += $INCOMPLETE_BOM = $r["INCOMPLETE_BOM"];
		$T_TOTAL_RELEASED_ORDERS_TILL_DATE += $TOTAL_RELEASED_ORDERS_TILL_DATE = $r["TOTAL_RELEASED_ORDERS_TILL_DATE"];

		$table .= '
			<tr>
				<td>' . strtoupper($ac) . '</td>
				<td style="text-align:right;">' . number_format($ORDER_RELEASE_TARGET_ACHIVED) . '</td>
				<td style="text-align:right;">' . number_format($ACHIVE_PERCENT) . '%</td>
				<td style="text-align:right;">' . number_format($PENDING_ORDER_TO_BE_RELEASED) . '</td>
				<td style="text-align:right;">' . number_format($INCOMPLETE_BOM) . '</td>
				<td style="text-align:right;">' . number_format($TOTAL_RELEASED_ORDERS_TILL_DATE) . '</td>
			</tr>';

	}
	if ($T_ORDER_RELEASE_TARGET_ACHIVED > 0) {
		$T_ACHIVE_PERCENT = ($T_ORDER_RELEASE_TARGET_ACHIVED / $T_ORDER_RELEASE_TARGET) * 100;
	}

	$table .= '</tbody><tfoot>
			<tr>
				<th></th>
				<th style="text-align:right;">' . number_format($T_ORDER_RELEASE_TARGET_ACHIVED) . '</th>
				<th style="text-align:right;">' . number_format($T_ACHIVE_PERCENT) . '%</th>
				<th style="text-align:right;">' . number_format($T_PENDING_ORDER_TO_BE_RELEASED) . '</th>
				<th style="text-align:right;">' . number_format($T_INCOMPLETE_BOM) . '</th>
				<th style="text-align:right;">' . number_format($T_TOTAL_RELEASED_ORDERS_TILL_DATE) . '</th>
			</tr>';

	$table .= "</tfoot></table>";

	return $table;
}

/**
 * SPEC RELEASE CLOSING
 **/

function spec_release_closing($ord_season, $ord_season_year) {

	$p = "";
	if ($ord_season == 'SS') {
		$p = "EAPEX";
	} else {
		$p = "IAPEX";
	}

	$PREFISSO = (2000 + $ord_season_year) . $p;

	include "admin/connection.php";

	odbc_exec($conn_db, "DELETE FROM [tbl_order_cycle_spec_release_close] WHERE  CAST(entry_date AS date)= CAST(getdate() AS date) AND season='$ord_season' AND season_year='$ord_season_year' ");

	$sql = " INSERT INTO [tbl_order_cycle_spec_release_close]
		([user_id]
		      ,[SPEC_RELEASE_TARGET]
		      ,[SPEC_RELEASE_TARGET_ACHIEVED]
		      ,[PENDING_SPEC_TO_BE_RELEASED]
		      ,[ADDITIONAL_SPEC_RELEASE]
		      ,[ORDERS_WITH_PENDING_APPROVAL]
		      ,[TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE]
		      ,[entry_date]
		      ,[operation]
		      ,[season]
		      ,[season_year])

		SELECT
		x.user_id, r.SPEC_RELEASE_TARGET,
		sum(x.SPEC_RELEASE_TARGET_ACHIEVED)  SPEC_RELEASE_TARGET_ACHIEVED,
		sum(x.PENDING_SPEC_TO_BE_RELEASED) PENDING_SPEC_TO_BE_RELEASED,
		sum(x.ADDITIONAL_SPEC_RELEASE) ADDITIONAL_SPEC_RELEASE,
		sum(x.ORDERS_WITH_PENDING_APPROVAL) ORDERS_WITH_PENDING_APPROVAL,
		sum(x.TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE) TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE,
		getdate() entry_date,
		'spec_release_close' operation
		, '$ord_season' , $ord_season_year

		FROM ( ";

	//SPEC_RELEASE_TARGET_ACHIEVED

	$sql .= " SELECT
		U.user_id,
		sum(o.totalqty) SPEC_RELEASE_TARGET_ACHIEVED,
		0 PENDING_SPEC_TO_BE_RELEASED,
		0 ADDITIONAL_SPEC_RELEASE,
		0 ORDERS_WITH_PENDING_APPROVAL,
		0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

		from
		tbl_user u 
		left outer join tbl_customer_access c on c.user_id= u.user_id and u.active=1
		left outer join tbl_order o on o.cust_code= c.cust_code
		left outer join tbl_order_status s on s.order_id= o.order_id
		where o.ord_season='$ord_season' and ord_season_year=$ord_season_year
		and o.order_status=1
		and s.op_id=1
		and convert(date,s.entry_date)= convert(date,GETDATE())
		and u.active=1
		GROUP BY u.user_id
		UNION ALL";

	//PENDING_SPEC_TO_BE_RELEASED

	$sql .= " SELECT
		U.user_id,
		0 SPEC_RELEASE_TARGET_ACHIEVED,
		sum(o.totalqty) PENDING_SPEC_TO_BE_RELEASED,
		0 ADDITIONAL_SPEC_RELEASE,
		0 ORDERS_WITH_PENDING_APPROVAL,
		0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

		FROM
		tbl_user u
		left outer join tbl_customer_access c on c.user_id= u.user_id 
		left outer join view_im_order_with_sample o  on o.cust_code= c.cust_code
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and o.spec_status=0 and o.release_status='Complete'
		and o.im_status in('RELEASED','RELEASED APPEND')
		and o.approval in('JUST FOR INFO','Yes')
		and u.active=1
		and o.approved_date< getdate()
		group by u.user_id

		union all";

	//ADDITIONAL_SPEC_RELEASE

	$sql .= " SELECT
		u.user_id,
		0 SPEC_RELEASE_TARGET_ACHIEVED,
		0 PENDING_SPEC_TO_BE_RELEASED,
		sum(o.totalqty) ADDITIONAL_SPEC_RELEASE,
		0 ORDERS_WITH_PENDING_APPROVAL,
		0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

		FROM
		tbl_user u 
		left outer join tbl_customer_access c on c.user_id= u.user_id and u.active=1
		left outer join view_im_order_with_sample o on o.cust_code= c.cust_code
		left outer join tbl_order_status s on s.order_id= o.order_id
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and s.op_id=1
		and u.active=1
		and convert(date,s.entry_date)= convert(date,GETDATE())
		and convert(date,o.approved_date)= convert(date,getdate())
		GROUP BY u.user_id

		union all";

	//ORDERS_WITH_PENDING_APPROVAL

	$sql .= "  SELECT
		u.user_id,
		0 SPEC_RELEASE_TARGET_ACHIEVED,
		0 PENDING_SPEC_TO_BE_RELEASED,
		0 ADDITIONAL_SPEC_RELEASE,
		sum(o.totalqty) ORDERS_WITH_PENDING_APPROVAL,
		0 TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE


		FROM  tbl_user u
		left outer join tbl_customer_access c on c.user_id= u.user_id 
		left outer join view_im_order_with_sample o  on o.cust_code= c.cust_code
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		and o.spec_status=0 
		and o.release_status='Complete'
		and o.im_status in('RELEASED','RELEASED APPEND')
		and ISNULL(o.approval,'') in('','No')
		and u.active=1
		group by u.user_id

		union all";

	//TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

	$sql .= " SELECT
		u.user_id,
		0 SPEC_RELEASE_TARGET_ACHIEVED,
		0 PENDING_SPEC_TO_BE_RELEASED,
		0 ADDITIONAL_SPEC_RELEASE,
		0 ORDERS_WITH_PENDING_APPROVAL,
		sum(o.totalqty) TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE

		FROM  tbl_user u
		left outer join tbl_customer_access c on c.user_id= u.user_id 
		left outer join view_im_order_with_sample o  on o.cust_code= c.cust_code
		where o.ord_season='$ord_season' AND o.ord_season_year='$ord_season_year'
		 and o.spec_status in(1,2,3,5,6,8)
		 and u.active=1
		group by u.user_id

		) x
		left outer join tbl_order_cycle_spec_release r on x.user_id= r.user_id and convert(date,r.entry_date)=convert(date,getdate())  AND r.season='$ord_season' AND r.season_year = $ord_season_year
		GROUP BY x.user_id, r.SPEC_RELEASE_TARGET";


	odbc_exec($conn_db, $sql);

}

function spec_release_closing_table($season, $season_year,$user_id = "") {

	include "admin/connection.php";

	$condition = "";
	if ($user_id != "") {
		$condition = " AND user_id='$user_id' ";
	}

	$q = "SELECT [sl]
      ,[user_id]
      ,[SPEC_RELEASE_TARGET]
      ,[SPEC_RELEASE_TARGET_ACHIEVED]
      ,[PENDING_SPEC_TO_BE_RELEASED]
      ,[ADDITIONAL_SPEC_RELEASE]
      ,[ORDERS_WITH_PENDING_APPROVAL]
      ,[TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE]
      ,[entry_date]
      ,[operation]
  FROM [tbl_order_cycle_spec_release_close] 
  WHERE  CAST(entry_date AS date) = CAST(getdate() AS date)  AND season='$season' AND season_year='$season_year' " . $condition ." ORDER BY user_id";

	$rs = odbc_exec($conn_db, $q);

	$table = '<table  role="presentation" border="1" width="100%" cellspacing="0">';

	$table .= '<thead>
			<tr>
			<th> AO  </th>
			<th> SPEC RELEASE TARGET ACHIEVED </th>
			<th> ACHIEVED(%)  </th>
			<th> PENDING SPEC TO BE RELEASED </th>
			<th> ADDITIONAL SPEC RELEASE </th>
			<th> ORDERS WITH PENDING APPROVAL</th>
			<th> TOTAL SPECS RELEASED BY IB TILL DATE </th>
			</tr></thead> <tbody>';
	$T_SPEC_RELEASE_TARGET = 0;
	$T_SPEC_RELEASE_TARGET_ACHIEVED = 0;
	$T_ACHIVE_PERCENT = 0;
	$T_PENDING_SPEC_TO_BE_RELEASED = 0;
	$T_ADDITIONAL_SPEC_RELEASE = 0;
	$T_ORDERS_WITH_PENDING_APPROVAL = 0;
	$T_TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE = 0;

	while ($r = odbc_fetch_array($rs)) {
		$ac = strtoupper($r["user_id"]);
		$T_SPEC_RELEASE_TARGET += $SPEC_RELEASE_TARGET = $r["SPEC_RELEASE_TARGET"];
		$T_SPEC_RELEASE_TARGET_ACHIEVED += $SPEC_RELEASE_TARGET_ACHIEVED = $r["SPEC_RELEASE_TARGET_ACHIEVED"];
		$ACHIVE_PERCENT = 0;
		if ($SPEC_RELEASE_TARGET_ACHIEVED > 0) {
			$ACHIVE_PERCENT = ($SPEC_RELEASE_TARGET_ACHIEVED / $SPEC_RELEASE_TARGET) * 100;
		}

		$T_ADDITIONAL_SPEC_RELEASE += $ADDITIONAL_SPEC_RELEASE = $r["ADDITIONAL_SPEC_RELEASE"];
		$T_PENDING_SPEC_TO_BE_RELEASED += $PENDING_SPEC_TO_BE_RELEASED = $r["PENDING_SPEC_TO_BE_RELEASED"];
		$T_ORDERS_WITH_PENDING_APPROVAL += $ORDERS_WITH_PENDING_APPROVAL = $r["ORDERS_WITH_PENDING_APPROVAL"];
		$T_TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE += $TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE = $r["TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE"];

		$table .= '
			<tr>
				<td>' . $ac . '</td>
				<td style="text-align:right;" >' . number_format($SPEC_RELEASE_TARGET_ACHIEVED) . '</td>
				<td style="text-align:right;">' . number_format($ACHIVE_PERCENT) . '%</td>
				<td style="text-align:right;">' . number_format($PENDING_SPEC_TO_BE_RELEASED) . '</td>
				<td style="text-align:right;">' . number_format($ADDITIONAL_SPEC_RELEASE) . '</td>
				<td style="text-align:right;">' . number_format($ORDERS_WITH_PENDING_APPROVAL) . '</td>
				<td style="text-align:right;">' . number_format($TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE) . '</td>
			</tr>';

	}
	if ($T_SPEC_RELEASE_TARGET_ACHIEVED > 0) {
		$T_ACHIVE_PERCENT = ($T_SPEC_RELEASE_TARGET_ACHIEVED / $T_SPEC_RELEASE_TARGET) * 100;
	}

	$table .= '</tbody><tfoot>
			<tr>
				<th></th>
				<th style="text-align:right;">' . number_format($T_SPEC_RELEASE_TARGET_ACHIEVED) . '</th>
				<th style="text-align:right;">' . number_format($T_ACHIVE_PERCENT) . '%</th>
				<th style="text-align:right;">' . number_format($T_PENDING_SPEC_TO_BE_RELEASED) . '</th>
				<th style="text-align:right;">' . number_format($T_ADDITIONAL_SPEC_RELEASE) . '</th>
				<th style="text-align:right;">' . number_format($T_ORDERS_WITH_PENDING_APPROVAL) . '</th>
				<th style="text-align:right;">' . number_format($T_TOTAL_SPECS_RELEASED_BY_IB_TILL_DATE) . '</th>
			</tr>';

	$table .= "</tfoot></table>";

	return $table;

}


function global_closing_body() {

	include "include/function_common.php";

	$curr_season=ReturnFieldValue("tbl_serial_manage","","season");
	$curr_season_year=ReturnFieldValue("tbl_serial_manage","","season_year");

	$prev_season=ReturnFieldValue("tbl_season_list","sl=(SELECT (SL-1) SL FROM tbl_season_list WHERE season_code='".$curr_season."' and season_year=".$curr_season_year.")", "season_code");

	$prev_season_year=ReturnFieldValue("tbl_season_list","sl=(SELECT (SL-1) SL FROM tbl_season_list WHERE season_code='".$curr_season."' and season_year=".$curr_season_year.")", "season_year");


	$ord_season = 'SS';
	$ord_season_year = 22;

	order_receive_closing($curr_season, $curr_season_year);
	order_cycle_release_closing($curr_season, $curr_season_year);
	spec_release_closing($curr_season, $curr_season_year);

	$receive_table = order_receive_closing_table($curr_season, $curr_season_year);
	$release_table = order_release_closing_table($curr_season, $curr_season_year);
	$techsheet_release = spec_release_closing_table($curr_season, $curr_season_year);


	order_receive_closing($prev_season, $prev_season_year);
	order_cycle_release_closing($prev_season, $prev_season_year);
	spec_release_closing($prev_season, $prev_season_year);

	$prev_receive_table = order_receive_closing_table($prev_season, $prev_season_year);
	$prev_release_table = order_release_closing_table($prev_season, $prev_season_year);
	$prev_techsheet_release = spec_release_closing_table($prev_season, $prev_season_year);

	$html = generate_closing_mail_body($curr_season.$curr_season_year, $receive_table, $release_table, $techsheet_release,
		$prev_season.$prev_season_year, $prev_receive_table, $prev_release_table, $prev_techsheet_release);

	include "admin/connection.php";
	$query = "SELECT email FROM tbl_order_cycle_mail_receipent WHERE mail_id='GLOBAL REPORT OPENING' ";

	$rs = odbc_exec($conn_db, $query);

	$receipent = "";
	while (odbc_fetch_row($rs)) {
		$receipent .= odbc_result($rs, "email") . ",";
	}

	$cc_to = array();
	while (odbc_fetch_row($rs)) {
		$r_email = odbc_result($rs, "email");
		$c = $r_email;
		$cc_to[] = $c;
	}

	$cc = implode(", ", $cc_to);

	$receipent = rtrim($receipent, ",");

	$receipent;

	 $html;

	//$receipent=" tahseen@apexfootwearltd.com, nabila.farooque@apexfootwearltd.com ";
	//echo $receipent="abid@apexfootwearltd.com, abid@apexfootwearltd.com";

	e_mail($receipent, "", "GLOBAL CLOSING REPORT", $html);

	account_owner_closing_body($curr_season, $curr_season_year, $prev_season, $prev_season_year);

}

function account_owner_closing_body($curr_season, $curr_season_year, $prev_season, $prev_season_year) {

	include "admin/connection.php";

	$sql = "SELECT user_id,email FROM tbl_order_cycle_mail_receipent WHERE mail_id='AO REPORT CLOSING'";

	$r = odbc_exec($conn_db, $sql);

	while (odbc_fetch_row($r)) {
		$e_mail = odbc_result($r, "email");
		$user_id = odbc_result($r, "user_id");

		$receive_table = order_receive_closing_table($curr_season, $curr_season_year,$user_id);
		$release_table = order_release_closing_table($curr_season, $curr_season_year,$user_id);
		$techsheet_release = spec_release_closing_table($curr_season, $curr_season_year,$user_id);

		$prev_receive_table = order_receive_closing_table($prev_season, $prev_season_year,$user_id);
		$prev_release_table = order_release_closing_table($prev_season, $prev_season_year,$user_id);
		$prev_techsheet_release = spec_release_closing_table($prev_season, $prev_season_year,$user_id);

		$html = generate_closing_mail_body($curr_season.$curr_season_year, $receive_table, $release_table, $techsheet_release,
		$prev_season.$prev_season_year, $prev_receive_table, $prev_release_table, $prev_techsheet_release);

		$subject = "CLOSING ORDER STATUS - " . strtoupper($user_id);

		//$e_mail="nabila.farooque@apexfootwearltd.com";
		e_mail($e_mail, "", $subject, $html);

	}

}

function generate_closing_mail_body($current_season,$receive_table, $release_table, $techsheet_release, $prev_season, $prev_receive_table, $prev_release_table, $prev_techsheet_release) {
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
			<h2>SEASON '.$current_season.'</h2>

			<h3><u><i>Closing</i></u></h3>

		<!-- Header -->
		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A4BD" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Receiving Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Receive Table -->

		' . $receive_table . '
		<br/>

		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A555" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Release Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Release Table -->
		' . $release_table . '
		<br/>



		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#F5B041" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Spec Release Status</h3>
			</tr>
			</td>
		</table>

		' . $techsheet_release . '
		<br/>


		<h2>SEASON '.$prev_season.'</h2>

			<h3><u><i>Closing</i></u></h3>

		<!-- Header -->
		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A4BD" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Receiving Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Receive Table -->

		' . $prev_receive_table . '
		<br/>

		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#00A555" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Order Release Status</h3>
			</tr>
			</td>
		</table>

		<!-- Order Release Table -->
		' . $prev_release_table . '
		<br/>



		<table role="presentation" border="1" width="100%" cellspacing="0">
		<tr>
			<td bgcolor="#F5B041" align="center" style="color: white;">
			<h3 style="font-size: 32px; margin:0 0 0px 0; font-family:Avenir;"> Spec Release Status</h3>
			</tr>
			</td>
		</table>

		' . $prev_techsheet_release . '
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

/**
 * Closing End
 **/


function e_mail($to, $cc, $subject, $body) {

	// ini_set('smtp_port', 465);
	// ini_set('SMTP', 'mail.apexfootwearltd.com');
	// ini_set('sendmail_from', 'ordermanage@apexfootwearltd.com');

	// $to="abid06@outlook.com";

	$email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
	$email_subject = $subject;
	$email_message = $body;
	$email_to = $to;
	$headers = "From: " . $email_from . "\r\n";
	$headers .= 'Cc: ' . $cc . "\r\n";
	$headers .= 'Bcc: sajeeb.kumar@apexfootwearltd.com' . "\r\n";
	$headers .= 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
	$ok = @mail($email_to, $email_subject, $email_message, $headers);

	if ($ok) {
		return true;
	} else {
		return false;
	}
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Order Cycle Notification</title>
	<style type="text/css">

@import url(https://fonts.googleapis.com/css?family=Titillium+Web:400,200,200italic,300,300italic,900,700italic,700,600italic,600,400italic);

body {
  font-family: 'Titillium Web', cursive;
  width: 800px;
  margin: 0 auto;
  text-align: center;
  color: white;
  background: #222;
  font-weight: 100;
}

div {
  display: inline-block;
  line-height: 1;
  padding: 20px;
  font-size: 40px;
}

span {
  display: block;
  font-size: 20px;
  color: white;
}

.days {
  font-size: 100px;
  color: #db4844;
}
.hours {
  font-size: 100px;
  color: #f07c22;
}
.minutes {
  font-size: 100px;
  color: #f6da74;
}
.seconds {
  font-size: 50px;
  color: #abcd58;
}
	</style>
	<script type="text/javascript" src="js/jquery.js"></script>
</head>
<body>

<h1>Multi Season</h1>

<h2>Next <strong style="font-size: xx-large;">Opening</strong> after </h2>
<h1 id="s_process"></h1>

<div id="stimer">
  <div id="sdays" class="days"></div>
  <div id="shours" class="hours"></div>
  <div id="sminutes" class="minutes"></div>
  <div id="sseconds" class="seconds"></div>
</div>

<br/>

<h2>Next <strong style="font-size: xx-large;">Closing</strong> After</h2>
<h1 id="e_process"></h1>

<div id="ctimer">
  <div id="cdays" class="days"></div>
  <div id="chours" class="hours"></div>
  <div id="cminutes" class="minutes"></div>
  <div id="cseconds" class="seconds"></div>
</div>

</body>
<script>


var interval_time=1000;

function global_opening(){
	$.ajax({
		url:"order_cycle_notification_multi_season.php",
		type:"GET",
		data:{"notification":"global_opening"},
		beforeSend:function(){
			$("#s_process").html("Processing");
			interval_time=0;
		},
		success:function(){
			$("#s_process").html("");
			interval_time=1000;
		}
	})
}


function global_closing(){
	$.ajax({
		url:"order_cycle_notification_multi_season.php",
		type:"GET",
		data:{"notification":"global_closing"},
		beforeSend:function(){
			$("#e_process").html("Processing");
			interval_time=0;
		},
		success:function(result){
			$("#e_process").html("");
			interval_time=1000;
		}
	})
}


function openingTimer() 
{

	//		var endTime = new Date("29 April 2118 10:50:50 GMT+06:00");
		var endTime = new Date("29 April 2118  8:00:07 GMT+06:00");
			endTime = (Date.parse(endTime) / 1000);

			var now = new Date();
			now = (Date.parse(now) / 1000);

			var timeLeft = endTime - now;

			var days = Math.floor(timeLeft / 86400);
			var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
			var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600 )) / 60);
			var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));

			if (hours < "10") { hours = "0" + hours; }
			if (minutes < "10") { minutes = "0" + minutes; }
			if (seconds < "10") { seconds = "0" + seconds; }

			//$("#sdays").html(days + "<span>Days</span>");
			$("#shours").html(hours + "<span>Hours</span>");
			$("#sminutes").html(minutes + "<span>Minutes</span>");
			$("#sseconds").html(seconds + "<span>Seconds</span>");


		if(hours=="00" && minutes=="00" && seconds=="00"){

			global_opening();

			freezing_error();
		}

}




function closingTimer() 
{

	//		var endTime = new Date("29 April 2018 9:56:00 GMT+01:00");
		var endTime = new Date("29 April 2118  18:00:09 GMT+06:00");
			endTime = (Date.parse(endTime) / 1000);

			var now = new Date();
			now = (Date.parse(now) / 1000);

			var timeLeft = endTime - now;

			var days = Math.floor(timeLeft / 86400);
			var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
			var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600 )) / 60);
			var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));

			if (hours < "10") { hours = "0" + hours; }
			if (minutes < "10") { minutes = "0" + minutes; }
			if (seconds < "10") { seconds = "0" + seconds; }

			//$("#cdays").html(days + "<span>Days</span>");
			$("#chours").html(hours + "<span>Hours</span>");
			$("#cminutes").html(minutes + "<span>Minutes</span>");
			$("#cseconds").html(seconds + "<span>Seconds</span>");

				if(hours=="00" && minutes=="00" && seconds=="00"){

					global_closing();

					
				}


}


function freezing_error(){
	$.ajax({
		url:"freezing_error.php",
		type:"GET",
		data:{"notification":"freezing_error"},
		beforeSend:function(){
			
		},
		success:function(result){
			
		}
	})
}

var x=setInterval(function() {
	openingTimer();
	closingTimer();
}, interval_time);

</script>
</html>
