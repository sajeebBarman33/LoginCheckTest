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

    function __construct() {
        $this->db_ifs = odbc_connect('odbc_IFS','ifsapp','ifsapex');
        $this->db_oms = odbc_connect('odbc_afldb','web','admin@123');
    }

    function revision($article) {
        $this->qry = "select max(ps.ENG_CHG_LEVEL) ENG_CHG_LEVEL  from ifsapp.PROD_STRUCTURE_HEAD ps where ps.PART_NO='$article';";
        $rs = odbc_exec($this->db_ifs, $this->qry);
        return odbc_result($rs, 1);
    }

    function alternation($article, $alter_desc) {

        $revision_no = $this->revision($article);
        $this->qry = " select count(*) alternet from ifsapp.PROD_STRUCTURE  where PART_NO='$article' AND ENG_CHG_LEVEL='$revision_no';";
        $rs = odbc_exec($this->db_ifs, $this->qry);

        if (odbc_result($rs, 1) > 0) {

            $qry2 = "select ALTERNATIVE_NO from ifsapp.PROD_STRUCT_ALTERNATE  where PART_NO='$article'  AND ENG_CHG_LEVEL='$revision_no' ;";
            $rs2 = odbc_exec($this->db_ifs, $qry2);
            while (odbc_fetch_row($rs2)) {
                $ALTERNATIVE_NO = odbc_result($rs2, "ALTERNATIVE_NO");

                $qry3 = " select count(*) data from ifsapp.PROD_STRUCTURE  where PART_NO='$article' AND ENG_CHG_LEVEL='$revision_no' AND ALTERNATIVE_NO='$ALTERNATIVE_NO' ;";
                $rs3 = odbc_exec($this->db_ifs, $qry3);
                if (odbc_result($rs3, 1) == 0) {
                    return $ALTERNATIVE_NO;
                }
            }
            $this->qry = "select NVL(max(to_number(ALTERNATIVE_NO)),0)+1 alternet from ifsapp.PROD_STRUCT_ALTERNATE  where PART_NO='$article'  AND ENG_CHG_LEVEL='$revision_no' AND ALTERNATIVE_NO <>'*';";
            $rs5 = odbc_exec($this->db_ifs, $this->qry);
            $alternate_no = odbc_result($rs5, 1);
            return $this->create_alternete($article, $revision_no, $alternate_no, $alter_desc);
        } else {
            return "*";
        }
    }

    function create_alternete($article, $revision_no, $alternate_no, $alter_desc) {

        $this->qry = "DECLARE "
                . "   a_ VARCHAR2(32000) := NULL; "
                . "   b_ VARCHAR2(32000) := NULL; "
                . "   c_ VARCHAR2(32000) := NULL; "
                . "   d_ VARCHAR2(32000) ; "
                . "   e_ VARCHAR2(32000) := 'DO'; "
                . "BEGIN "
                . " CLIENT_SYS.CLEAR_ATTR(d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('CONTRACT' ,'UNIT1',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('PART_NO' ,'$article',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('ENG_CHG_LEVEL' ,'$revision_no',d_);  "
                . " CLIENT_SYS.ADD_TO_ATTR('BOM_TYPE' ,'Manufacturing',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('ALTERNATIVE_NO' ,'$alternate_no',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('USE_COST_DISTRIBUTION_DB' ,'STANDARD',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('ALTERNATIVE_DESCRIPTION' ,'$alter_desc',d_);"
                . " ifsapp.PROD_STRUCT_ALTERNATE_API.NEW__( a_ , b_ , c_ , d_ , e_ ); "
                . " EXCEPTION "
                . " WHEN OTHERS THEN "
                . " rollback; "
                . " raise;"
                . "  Dbms_Output.Put_Line('a_=' || a_); "
                . "   Dbms_Output.Put_Line('b_=' || b_); "
                . "   Dbms_Output.Put_Line('c_=' || c_); "
                . "   Dbms_Output.Put_Line('d_=' || d_); "
                . "   Dbms_Output.Put_Line('e_=' || e_); "
                . " END;";

        odbc_exec($this->db_ifs, $this->qry);

        return $alternate_no;
    }

    function create_structure($bom_no) {



        $qry = "select * from tbl_bom_master where bom_no='$bom_no'";
        $r = odbc_exec($this->db_oms, $qry);

        $article = odbc_result($r, "APEX_SALES_PART");

        if ($article != '') {

            $revision_no = $this->revision($article);
            $altern_no = $this->alternation($article, $bom_no);
            odbc_autocommit($this->db_ifs, FALSE);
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

                $sql = " DECLARE "
                        . "    a_ VARCHAR2(32000) := NULL;  "
                        . "    b_ VARCHAR2(32000) := NULL;  "
                        . "    c_ VARCHAR2(32000) := NULL;  "
                        . "    d_ VARCHAR2(32000) ;  "
                        . "    e_ VARCHAR2(32000) := 'DO';   "
                        . " BEGIN   "
                        . " CLIENT_SYS.CLEAR_ATTR(d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('PART_NO' ,'$PART_NO',d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('CONTRACT' ,'UNIT1',d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('ENG_CHG_LEVEL' ,'$revision_no',d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('BOM_TYPE' ,'Manufacturing',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('ALTERNATIVE_NO' ,'$altern_no',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('LINE_ITEM_NO' ,'1',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('COMPONENT_PART' ,'$COMPONENT_PART',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('QTY_PER_ASSEMBLY' ,'$QTY_PER_ASSEMBLY',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('COMPONENT_SCRAP' ,'0',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('SHRINKAGE_FACTOR' ,'0',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('CONSUMPTION_ITEM' ,'Consumed',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('LEADTIME_OFFSET' ,'0',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('PROMISE_PLANNED' ,'Promised',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('PHANTOM_CONSUME' ,'Not Phantom Consume',d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('CHARGED_ITEM' ,'Item not charged',d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('CREATE_DATE' ,sysdate,d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('LAST_ACTIVITY_DATE' ,sysdate,d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('PURCHASE_COMP_BACKFLUSH_DB' ,'FALSE',d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('STD_PLANNED_ITEM' ,'1',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('OPER_COST_DISTRIBUTION' ,'0',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('GEN_OH_COST_DISTRIBUTION' ,'0',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('EXCLUDE_FROM_AS_BUILT_DB' ,'FALSE',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('INFO1' ,'$INFO1',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('INFO2' ,'',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('INFO3' ,'',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('OP_NO' ,'$OP_NO',d_);   "
                        . " CLIENT_SYS.ADD_TO_ATTR('NOTE_TEXT' ,'$NOTE_TEXT',d_); "
                        . "   "
                        . " ifsapp.PROD_STRUCTURE_API.NEW__( a_ , b_ , c_ , d_ , e_ );  "
                        . "   "
                        . " EXCEPTION   "
                        . " WHEN OTHERS THEN   "
                        . " rollback;  "
                        . " raise;  "
                        . "    Dbms_Output.Put_Line('a_=' || a_);  "
                        . "    Dbms_Output.Put_Line('b_=' || b_);  "
                        . "    Dbms_Output.Put_Line('c_=' || c_);  "
                        . "    Dbms_Output.Put_Line('d_=' || d_);  "
                        . "    Dbms_Output.Put_Line('e_=' || e_);  "
                        . " END;";
                
                @odbc_exec($this->db_ifs, $sql);
            }

            /**
             * 
             */
            if($revision_no=="1" && $altern_no=="*" ){
                          $updateQty="UPDATE ifsapp.MANUF_STRUCT_ALTERNATE_TAB ms 
                            SET  ms.ALTERNATIVE_DESCRIPTION ='$bom_no' 
                                  WHERE ms.PART_NO='$PART_NO' and ms.ENG_CHG_LEVEL='1' and ms.ALTERNATIVE_NO='*'"; 
                          @odbc_exec($this->db_ifs, $updateQty);
            }
            
            $SQL="UPDATE tbl_bom SET REVISION='$revision_no', ALTERNATIVENO='$altern_no' where BOM_No='$bom_no'";
             @odbc_exec($this->db_oms, $SQL);
          
               $SQL="UPDATE tbl_bom_master SET REVISION='$revision_no', ALTERNATIVENO='$altern_no' where BOM_No='$bom_no'";
             @odbc_exec($this->db_oms, $SQL);
          
        }

        if (!odbc_error()) {
            odbc_commit($this->db_ifs);
            return "BOM " .$bom_no ." Upload Successfully Completed. <br/> <table border=1><tr><td>PART NO </td><td>Revision</td><td>ALTERNATIVENO </td></tr><tr><td>". $PART_NO ."  </td><td>".$revision_no.  "</td><td>". $altern_no." </td></tr></table>";
        } else {
            odbc_rollback($this->db_ifs);
           echo $massege = odbc_errormsg($this->db_ifs);
        }
        odbc_close($this->db_ifs);
    }
}



if(isset($_POST["bom_no"])){
   
 $upload_struc = new structureUpload();

$bom =trim($_POST["bom_no"]);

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

