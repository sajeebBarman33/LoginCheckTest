


<?php 	
/*
print_r($_SESSION["MENU"]);

if(in_array("990", $_SESSION["MENU"])){
	echo "Menu 99 er permission ache...";
}else{
	echo "Permission nai";
}*/

function receive_from_others(){
	$pno=$_POST["pno"];
	$bom_no=$_POST["BOM_ID"];
	$sample_order_no=$_POST['sample_order_no'];
	$entry_date=date('Y-m-d');

	$user_from_id=$_POST["user_from_id"];

	if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;

    $_SESSION['prevFormID'] = $_POST['user_from_id'];

$bom_no_new=process_bom($pno,$bom_no,$status="copy_bom_in_oms");

if($bom_no_new!=0){

	if(process_srf($sample_order_no, $bom_no_new, $entry_date,$user_from_id)==1){

    echo "sample_order_no : ".$sample_order_no;
    echo "BOM NO : ".$bom_no_new;
		?>

		<script type="text/javascript">alert("Operation Successfully completed ;");	</script>
			<a href="./dashboard/srf_receive">Go back to list</a>

		<?php
   // header("location: dashboard/srf_receive");
        
	}

}

}


// Copy the BOM as OMS BOM

function process_bom($pno,$bom_no,$status){


if($pno!="" && $bom_no!="" && $status=="copy_bom_in_oms"){

include("admin/connection.php");

odbc_autocommit($conn_db,false);

 $new_bom_no = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
        $new_bom_no++;

       odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID='$new_bom_no'");

		$queryM="SELECT * FROM tbl_BOM_Master WHERE pno='$pno' AND bom_no='$bom_no' ";

		$rm=odbc_exec($conn_db,$queryM);

		$sl='';
			$apex_sales_part='';
			$last='';
			$revision='';
			$alternativeno='';
			$bom_group='';
			$note='';
			$sock_knife_no='';
			$ref_no='';
			$user_id='';
			$entry_date='';
			$update_date='';
			$update_by='';
			$revision_remarks='';
			$pd='';
			$gds_spec_receive_date='';
			$status_of_bom='';
			$status_comment='';
			$construction='';
			$outsole='';
			$color='';
			$width='';
      $mould_number='';
			$SOCKS_BRANDING='';

			$user_id=$_SESSION["SESS_MEMBER_ID"];
			$entry_date=date("Y-m-d");
			$status_of_bom="Complete";


			$sl=odbc_result($rm,'sl');
			$bom_no=odbc_result($rm,'bom_no');
			$apex_sales_part=odbc_result($rm,'apex_sales_part');
			$last=odbc_result($rm,'last');
			$revision=odbc_result($rm,'revision');
			$alternativeno=odbc_result($rm,'alternativeno');
			$bom_group=odbc_result($rm,'bom_group');
			$note=odbc_result($rm,'note');
			$sock_knife_no=odbc_result($rm,'sock_knife_no');
			$ref_no=odbc_result($rm,'ref_no');
			$revision_remarks=odbc_result($rm,'revision_remarks');
			$pd=odbc_result($rm,'pd');
			$gds_spec_receive_date=odbc_result($rm,'gds_spec_receive_date');
			

			$construction=odbc_result($rm,'construction');
			$outsole=odbc_result($rm,'outsole');
			$color=odbc_result($rm,'color');
			$width=odbc_result($rm,'width');
			$SOCKS_BRANDING=odbc_result($rm,'SOCKS_BRANDING');
      $mould_number=odbc_result($rm, 'mould_number');


		$query=	"INSERT INTO tbl_BOM_Master (
			bom_no,
			apex_sales_part,
			last,
			revision,
			alternativeno,
			bom_group,
			note,
			sock_knife_no,
			ref_no,
			user_id,
			entry_date,
			revision_remarks,
			pd,
			gds_spec_receive_date,
			status_of_bom,
			status_comment,
			construction,
			outsole,
			color,
			width,
			SOCKS_BRANDING,
      mould_number
			)
			values (
			'$new_bom_no',
			'$apex_sales_part',
			'$last',
			'$revision',
			'$alternativeno',
			'$bom_group',
			'$note',
			'$sock_knife_no',
			'$bom_no',
			'$user_id',
			'$entry_date',
			'$revision_remarks',
			'$pd',
			'$gds_spec_receive_date',
			'$status_of_bom',
			'$status_comment',
			'$construction',
			'$outsole',
			'$color',
			'$width',
			'$SOCKS_BRANDING',
      '$mould_number'
			)";

 odbc_exec($conn_db,$query);

//BOM Details Entry

$apex_sales_part='';
$last='';
$revision='';
$alternativeno='';
$element_id='';
$element_section='';
$element_code='';
$element='';
$material='';
$materialdesc='';
$uom='';
$quantity='';
$createdate='';
$user_id='';
$rate='';
$ref_no='';
$part_no_ifs='';
$description_ifs='';
$unit_meas_ifs='';
$part_update_by='';
$position='';
$finish_type='';
$stampa_code='';
$bom_group='';
$op_no='';
$grade='';
$supp_code='';
$note='';



 $queryD="SELECT * FROM tbl_BOM WHERE pno='$pno' AND bom_no='$bom_no' ";

$rd=odbc_exec($conn_db,$queryD);

$values="";
while(odbc_fetch_row($rd)){


$sl=odbc_result($rd,'sl');
$bom_no=odbc_result($rd,'bom_no');
$apex_sales_part=odbc_result($rd,'apex_sales_part');
$last=odbc_result($rd,'last');
$revision=odbc_result($rd,'revision');
$alternativeno=odbc_result($rd,'alternativeno');
$element_id=odbc_result($rd,'element_id');
$element_section=odbc_result($rd,'element_section');
$element_code=odbc_result($rd,'element_code');
$element=odbc_result($rd,'element');
$material=odbc_result($rd,'material');
$materialdesc=odbc_result($rd,'materialdesc');
$uom=odbc_result($rd,'uom');
$quantity=odbc_result($rd,'quantity');
$createdate=odbc_result($rd,'createdate');
$user_id=odbc_result($rd,'user_id');
$rate=odbc_result($rd,'rate');
$ref_no=odbc_result($rd,'ref_no');
$part_no_ifs=odbc_result($rd,'part_no_ifs');
$description_ifs=odbc_result($rd,'description_ifs');
$unit_meas_ifs=odbc_result($rd,'unit_meas_ifs');
$part_update_by=odbc_result($rd,'part_update_by');
$position=odbc_result($rd,'position');
$finish_type=odbc_result($rd,'finish_type');
$stampa_code=odbc_result($rd,'stampa_code');
$bom_group=odbc_result($rd,'bom_group');
$op_no=odbc_result($rd,'op_no');
$grade=odbc_result($rd,'grade');
$supp_code=odbc_result($rd,'supp_code');
$note=odbc_result($rd,'note');


$values.="('$new_bom_no',	'$apex_sales_part',	'$last',	'$element_id',	'$element_section',	'$element_code','$element',	'$material',	'$materialdesc',	'$uom',	'$quantity',	'$createdate',	'$user_id',	'$rate',	'$ref_no',	'$part_no_ifs',	'$description_ifs',	'$unit_meas_ifs',	'$part_update_by',	'$position',	'$finish_type',	'$stampa_code',	'$bom_group',	'$op_no',	'$grade',	'$supp_code',	'$note'),";

}

 $values=rtrim($values,",");

if($values!=""){
	$qry="INSERT INTO tbl_BOM 
		(BOM_NO,	APEX_SALES_PART,	LAST,	ELEMENT_ID,	ELEMENT_SECTION,	ELEMENT_CODE,	ELEMENT,	MATERIAL,	MATERIALDESC,	UOM,	QUANTITY,	CREATEDATE,	user_id,	RATE,	ref_no,	PART_NO_IFS,	DESCRIPTION_IFS,	UNIT_MEAS_IFS,	PART_UPDATE_BY,	position,	finish_type,	stampa_code,	bom_group,	OP_NO,	grade,	supp_code,	note)
		VALUES ".$values;

	odbc_exec($conn_db, $qry);
}

//MDL CODE to IFS CODE CONVERT

$sql="UPDATE a 
	SET a.MATERIAL=m.ifs_part
	, a.MATERIALDESC=m.ifs_part_desc
	, a.UOM=m.ifs_uom
	FROM tbl_BOM a,
	tbl_mdl_new_material m
	where a.MATERIAL=m.PART_NO
	and m.ifs_part<>''
	AND a.BOM_NO= '$new_bom_no'";

odbc_exec($conn_db, $sql);


$op_update="UPDATE b
SET  b.OP_NO= r.OP_NUMBER 
from tbl_bom b
left outer join 
[dbo].[tbl_BOM_OP_Rule] r on b.ELEMENT_SECTION=r.section and b.ELEMENT_CODE=r.code
and (r.MATERIAL_PARTCODE_START=SUBSTRING(b.MATERIAL,1,3) or r.MATERIAL_PARTCODE_START is null)
where
b.BOM_NO='$new_bom_no'";

odbc_exec($conn_db, $op_update);

//// IMAGE COPY WITH DATA

$val_image = '';

    $path = "bom_img/";
    /* shoe_img */

        $SQL = "SELECT [sl]
				  ,[bom_no]
				  ,[field_name]
				  ,[file_name]
				  ,[file_path]
				  ,[entry_date]
				  ,[user_id]
			  FROM [tbl_bom_img_path]
			  WHERE bom_no='$bom_no'";

        $rs_i = odbc_exec($conn_db, $SQL);
        $value = '';
        WHILE (odbc_fetch_row($rs_i)) {
            $file_name = odbc_result($rs_i, 'file_name');
            $field_name = odbc_result($rs_i, 'field_name');

            if ($file_name != '') {
                $ext = explode('.', $file_name);
                $file_new_name = uniqid($new_bom_no ."_".$field_name. "_") . "." . $ext[count($ext) - 1];
                $target_path = $path . $file_new_name;
                $file_path = odbc_result($rs_i, 'file_path');

               $file_path= "../pd/".$file_path;
                //$file_path= url()."/pd/".$file_path;


                copy($file_path, $target_path); // Copy File From Reference BOM

                $value.="('$new_bom_no','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
            } else {
                $value.="('$new_bom_no','$field_name','','','$entry_date','$user_id') ,";
            }
        } // End WHILE
        $value = rtrim($value, ",");
        if($value!=""){
        	
      
        $sql = " INSERT INTO [tbl_bom_img_path]
					   ([bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id])
					VALUES " . $value;
        odbc_exec($conn_db, $sql);
   }

//// END IMAGE COPY

  $strqry=" SELECT [sl]
      ,[bom_no]
      ,[element]
      ,[color]
      ,[color_finishing]
      ,[user_id]
      ,[entry_date]
      ,[pno]
  FROM [tbl_BOM_material_color_finishing]
  WhERE bom_no='$bom_no'
	and pno=2";

	$f=odbc_exec($conn_db, $strqry);
	$finishing_note="";
	while(odbc_fetch_row($f)){
	$elem=odbc_result($f,"element");
	$color_finishing=odbc_result($f,"color_finishing");
	$finishing_note.= " [".$elem."] ".$color_finishing;
	
	}

	if($finishing_note!=""){
	$uqry="UPDATE tbl_bom_master 
	SET note= note+'$finishing_note'
	where bom_no='$new_bom_no'";
	odbc_exec($conn_db, $uqry);
	}
	

if(!odbc_error()){
	odbc_commit($conn_db);
	return $new_bom_no;
}else{
	odbc_rollback($conn_db);
	return 0;
}

}



}


function url(){
    if(isset($_SERVER['HTTPS'])){
        $protocol = ($_SERVER['HTTPS'] && $_SERVER['HTTPS'] != "off") ? "https" : "http";
    }
    else{
        $protocol = 'http';
    }
    return $protocol . "://" . $_SERVER['HTTP_HOST'];
}

function process_srf($sample_order_no, $BOM_No, $entry_date,$user_from_id) {

        require 'admin/connection.php';
        $Return = odbc_autocommit($conn_db, FALSE);


        
         $sample_order_id=ReturnFieldValue("view_sample_all","sample_order_no='$sample_order_no'","sample_order_id");
        if(SeekRecord("tbl_sample_order", "sample_order_no='$sample_order_no'")==true){

          $apex_sales_part=ReturnFieldValue("tbl_sample_order","sample_order_no='$sample_order_no'","apex_sales_part");

          $season=substr($sample_order_no,0,2);
          $season_year=substr($sample_order_no,2,2);
          $group_no=get_season_wise_article_group($apex_sales_part,$season,$season_year);

          $pd="";

          $pd=ReturnFieldValue("view_sample_order_pd","sample_order_no='$sample_order_no'", "FACTORY" );

          $delivery_date=ReturnFieldValue("view_mdl_sample_with_srf_no","sample_order_no='$sample_order_no'","DT_CONS");

          $request_date=ReturnFieldValue("view_mdl_sample_with_srf_no","sample_order_no='$sample_order_no'","DTORD");



   $sql = " INSERT INTO tbl_sample_info(
		[sample_order_id]
                ,[sample_order_no]
                ,[cust_code]
                ,[cust_name]
                ,[apex_sales_part]
                ,[old_apex_aritcle]
                ,[last]
                ,[pair]
                ,[size]
                ,[sock_label]
                ,[sock_design]
                ,[request_date]
                ,[delivery_date]
                ,[pd]
                ,[dispatch_date]
                ,[sample_status]
                ,[approval]
                ,[agent_responsable]
                ,[remarks]
                ,[picture]
                ,[valid]
                ,[user_name]
                ,[entry_date]
                ,[update_date]
                ,[sample_type]
                ,[awb_no]
                ,[approved_date]
                ,[remarks2]
                ,[remarks3]
                ,[awb_no2]
                ,[sample_cat]
                ,[sample_cat_status]
                ,[sample_cat_status_date]
                ,[pd_sl_no]
                , [release_status]
                ,[season]
                ,[season_year]
                , [article_order_type]
                ,[BOM_No]
                ,bom_status
                ,[bom_connect_date]
				,[group_no]
				,[pre_group_no]
				,[gds_spec_receive_date]
				,[gds_rev_spec_receive_date]
        ,s_order, s_seq
				)

          SELECT [sample_order_id]
                ,[sample_order_no]
                ,[cust_code]
                ,[cust_name]
                ,[apex_sales_part]
                ,[old_apex_aritcle]
                ,[last]
                ,[pair]
                ,[size]
                ,[sock_label]
                ,[sock_design]
                ,'$request_date' [request_date]
                ,'$delivery_date' [delivery_date]
                ,'$pd' [pd]
                ,[dispatch_date]
                ,[sample_status]
                ,[approval]
                ,[agent_responsable]
                ,[remarks]
                ,[picture]
                ,[valid]
                ,[user_name]
                ,[entry_date]
                ,[update_date]
                ,[sample_type]
                ,[awb_no]
                ,[approved_date]
                ,[remarks2]
                ,[remarks3]
                ,[awb_no2]
                ,[sample_cat]
                ,case when [sample_cat_status]='' then 'Not Available' else sample_cat_status end sample_cat_status
                ,[sample_cat_status_date]
                ,[pd_sl_no]
                ,'PLANNED' as [release_status]
                , left([sample_order_no],2)[season]
                ,cast( ( SUBSTRING([sample_order_no],3,2)) as int)[season_year]
                ,'old' [article_order_type]
                ,'$BOM_No' [BOM_No]
                ,''    bom_status
                ,'$entry_date'
				,'$group_no' [group_no]
				,[pre_group_no]
				,[gds_spec_receive_date]
				,[gds_rev_spec_receive_date]
        ,s_order, s_seq
            FROM tbl_sample_order
            where sample_order_id=$sample_order_id";

        odbc_exec($conn_db, $sql);

        $sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id=$sample_order_id";
        odbc_exec($conn_db, $sql_history);

        $sql = " delete FROM tbl_sample_order  where sample_order_id=$sample_order_id";

        odbc_exec($conn_db, $sql);
		

        }

		
		
        //Sample Release

          $sql = "UPDATE tbl_sample_info 
                    SET release_status='COMPLETE'
                    ,bom_complete_date='$entry_date'
                    , bom_no='$BOM_No' 
                    WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $sql);

            $query = "DELETE FROM [tbl_released_sample_info]
                      WHERE sample_order_id=$sample_order_id";
            odbc_exec($conn_db, $query);

            $query = "INSERT INTO [tbl_released_sample_info]([sl],[sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[pair]
      ,[size]
      ,[sock_label]
      ,[sock_design]
      ,[request_date]
      ,[delivery_date]
      ,[pd]
      ,[dispatch_date]
      ,[sample_status]
      ,[approval]
      ,[agent_responsable]
      ,[remarks]
      ,[picture]
      ,[valid]
      ,[user_name]
      ,[entry_date]
      ,[update_date]
      ,[sample_type]
      ,[awb_no]
      ,[approved_date]
      ,[remarks2]
      ,[remarks3]
      ,[awb_no2]
      ,[sample_cat]
      ,[sample_cat_status]
      ,[sample_cat_status_date]
      ,[pd_sl_no]
      ,[BOM_no]
      ,[bom_status]
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL])
    SELECT [sl],[sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[pair]
      ,[size]
      ,[sock_label]
      ,[sock_design]
      ,[request_date]
      ,[delivery_date]
      ,[pd]
      ,[dispatch_date]
      ,[sample_status]
      ,[approval]
      ,[agent_responsable]
      ,[remarks]
      ,[picture]
      ,[valid]
      ,[user_name]
      ,[entry_date]
      ,[update_date]
      ,[sample_type]
      ,[awb_no]
      ,[approved_date]
      ,[remarks2]
      ,[remarks3]
      ,[awb_no2]
      ,[sample_cat]
      ,[sample_cat_status]
      ,[sample_cat_status_date]
      ,[pd_sl_no]
      ,[BOM_no]
      ,[bom_status]
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL] FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $query);
        //Sample Release end


            //Update receiving status in bom info with srf
            $user_id=$_SESSION["SESS_MEMBER_ID"];
            
            $query_string="UPDATE tbl_bom_info_gds 
            	SET [receive_status]='Received'
			       ,[received_by]='$user_id'
					       ,[received_date]=GETDATE()
					WHERE sample_order_no='$sample_order_no'
			      ";

			      odbc_exec($conn_db, $query_string);
			           


        if (!odbc_error()) {
            odbc_commit($conn_db);
             sample_release_email($sample_order_id);
			 return 1;
		} else {
            odbc_rollback($conn_db);
            
            return 0;
        }
        odbc_close($conn_db);
    }



function get_season_wise_article_group($apex_sales_part,$season,$season_year ){

  $s=$season.$season_year;
  $past=substr($apex_sales_part,0,6);
  if($apex_sales_part==""){
    return 'Please Entry Valid "Sales Part"';
    
  }
  
  
  
  if((SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==false)){
      return "GROUP 1";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True ){
      return "GROUP 3";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True || SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND (season+CONVERT(nvarchar, season_year)<>'$s')")==True){
      return "GROUP 2";
    }else{
      return "";
    }
  
}

 ?>
