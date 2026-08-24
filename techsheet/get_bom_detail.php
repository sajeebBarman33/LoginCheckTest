

<?php
function get_bom_info_for_op_no(){
	?>
	
            <div class="sidebar">
                <ul>				
                    <li>
                        <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                    </li>
                    <li>
                        <a ><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i> </a> </span>
                    </li>
                    <li>
                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                    </li>

                    <span id="load"></span>
                </ul>
            </div>

            <div class="main-area">
                <div class="table-content">
				<div class="row-fluid">
					<div class="col-md-2">
					<div class="widget">
						<div class="widget-title">
						</div>
						<div class="padded">
							 <form method="POST" action="techsheet.php" class="form-horizontal"  >
								<input type="hidden" name="sql" value="get_bom_info_for_op_no_result">
								BOM NO
								<input type="text" name="bom_no" class="form-control"/>
								<button type="submit" class="btn btn-success" >Submit</button>
							</form>				
						</div>
					</div>
						
					</div>
					
				
	<?php
	
	
}

require_once('admin/auth.php');



function get_bom_info_for_op_no_result(){
include("admin/connection.php");
$bom_no=$_POST['bom_no'];

$sql="SELECT [APEX_SALES_PART] as PART_NO
      ,'UNIT1' as [CONTRACT]
      ,'' as ENG_CHG_LEVEL
	  ,'Manufacturing' as BOM_TYPE
	  ,'' as ALTERNATIVE_NO
	  ,'' as LINE_ITEM_NO
	  ,ltrim(rtrim([MATERIAL])) as COMPONENT_PART
	  ,'' as [INVENTORY_PART_API.G]
	  ,'' as 	[INVENTORY_PART_API.G]
	  ,'' as 	[INVENTORY_PART_STATU]
	  ,'' as 	[:INVENTORY_PART_API.]
	  ,round([QUANTITY],3) as  [:QTY_PER_ASSEMBLY]
	  ,'' as [:OPERATION_NO]
	  ,0 as [:COMPONENT_SCRAP]
	  ,0 as [:SHRINKAGE_FACTOR]
	, 'Consumed' as [:CONSUMPTION_ITEM]
	, 0 as [:LEADTIME_OFFSET]
	,'Promised' as [:PROMISE_PLANNED]
	,'Not Phantom Consume' as [:PHANTOM_CONSUME]
	,'Item not charged' as [:CHARGED_ITEM]
	  ,'' as 	[:ISSUE_TO_LOC]
	  ,'' as 	[:DRAW_POS_NO]
	  ,'' as 	[:SOURCE]
	  ,'' as 	[:CREATE_DATE]
	  ,'' as 	[:LAST_ACTIVITY_DATE]
	  ,'' as 	[:NOTE_TEXT]
	  ,'' as 	[:PRINT_UNIT]
	  ,'' as 	[:NOTE_ID]
	  ,'' as 	[:EFF_PHASE_IN_DATE]
	  ,'' as 	[:EFF_PHASE_OUT_DATE]
	  ,'N' as 	[:MANUF_STRUCT_WORK_G]
	  ,'' as 	[:VALUE_ANALYSIS_FUNC]
	  ,'' as 	[:VALUE_ANALYSIS_FUNC]
	  ,'M' as 	[:BOM_TYPE_DB]
	  ,'' as 	[:VIM_STRUCTURE_SOURC]
	  ,'FALSE' as 	[:PURCHASE_COMP_BACKF]
	  ,1 as 	[:STD_PLANNED_ITEM]
	  ,0 as 	[:OPER_COST_DISTRIBUT]
	  ,0 as 	[:GEN_OH_COST_DISTRIB]
	  ,'' as 	[:PROCEDURE_STEP]
	  ,'FALSE' as 	[:EXCLUDE_FROM_AS_BUI]
	  ,[element_ifs_code] as 	[:INFO1] --element code
	  ,'' as 	[:C_MANUF_INFO1_API.G]
	  ,bom.op_no as 	[:INFO2]
	  ,'' as 	[:C_MANUF_INFO2_API.G]
	  ,'' as 	[:INFO3]
	  ,'' as 	[:C_MANUF_INFO3_API.G]
	  ,bom.op_no as 	[:OP_NO]
	 
  FROM [tbl_BOM] bom
  JOIN tbl_part_material ele on bom.ELEMENT=ele.element and bom.ELEMENT_SECTION=ele.section
   where BOM_NO in(
   $bom_no
) and bom.QUANTITY>0
order by cast(bom.op_no as int), bom.element_code, bom.QUANTITY";

$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="BOM_detail_".$bom_no;
$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

$rs=odbc_exec($conn_db,$sql);

?>
	
            <div class="sidebar">
                <ul>				
                    <li>
                        <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                    </li>
                    <li>
                        <a ><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i> </a> </span>
                    </li>
                    <li>
                        <a href="#" onclick="document.forms['bom_edit_form'].submit();
                                    return false;"><i class="fa fa-save fa-2x text-center"></i></a>
                    </li>
                    <li>
                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                    </li>

                    <span id="load"></span>
                </ul>
            </div>

            <div class="main-area">
                <div class="table-content">
				<div class="row-fluid">
					<div class="col-md-2">
					<div class="widget">
						<div class="widget-title">
						</div>
						<div class="padded">
							 <form method="POST" action="techsheet.php" class="form-horizontal" style="padding:3px;"  >
								<input type="hidden" name="sql" value="get_bom_info_for_op_no_result">
								BOM NO
								<input type="text" name="bom_no" class="form-control"/>
								<button type="submit" class="btn btn-success" >Submit</button>
							</form>				
						</div>
					</div>
						
					</div>
					<div class="col-md-10">
					<div class="widget">
						<div class="widget-title">
						DWONLOAD BOM :<?php echo $bom_no; ?> <a href="write_excel_bom_for_push.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>			
						</div>
						<div class="padded table-responsive">
							<?php
							$sTable='class="table table-condensed table-bordered"';
							$sRow="";
							echo ODBCToHTMLTable2($rs, $sTable, $sRow)
							?>
						</div>
					</div>
				</div>
			</div>
			</div>
		</div>			
<?php		
}

function ODBCToHTMLTable2($res, $sTable, $sRow)
{$cFields = odbc_num_fields($res);
$strTable = "<table $sTable ><thead><tr>";  
for ($n=1; $n<=$cFields; $n++)
   {$strTable .= "<th $sRow><b>". str_replace("_", " ", odbc_field_name($res, $n)) . "</b></th>";}
   $strTable .= "</tr></thead><tbody>";
   while(odbc_fetch_row($res))
   { $strTable .= "<tr>";
      for ($n=1; $n<=$cFields; $n++)
             {$cell = odbc_result($res, $n);
    if ($cell=='') {$strTable .= "<td $sRow>&nbsp;</td>";}
             else if($cell==''){
				 
			 } else{$strTable .= "<td $sRow>". $cell . "</td>";}}
     $strTable .= "</tr>";}
$strTable .= "</tbody></table>";
Return $strTable;} 
?>