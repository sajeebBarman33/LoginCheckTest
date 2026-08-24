<?php  
include("admin/connection.php");
$user_id='Sajeeb';
$revision_remarks ="No remarks";
$bom_no = 34263;
$sql2 = "SELECT DISTINCT(a.ELEMENT) ELEMENT FROM 
                    (SELECT ELEMENT from [tbl_BOM]  where bom_no='$bom_no'
                    UNION ALL
                    SELECT ELEMENT from [tbl_BOM_check_point]  where bom_no='$bom_no') a";
            $r = odbc_exec($conn_db, $sql2);
            $r1 = odbc_exec($conn_db, $sql2);
            while (odbc_fetch_row($r)) {
                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_M"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_M"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_F"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_F"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_P"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_P"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_S"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_S"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_Q"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_Q"] = '';

				$all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_BQ"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_BQ"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_U"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_U"] = '';
				
				 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_OP"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_OP"] = '';

                 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_G"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_G"] = '';
            }

            $b = "SELECT * from [tbl_BOM]  where bom_no=$bom_no";
            $new = odbc_exec($conn_db, $b);

            while (odbc_fetch_row($new)) {
                $all_element[odbc_result($new, "ELEMENT")]["NEW_M"] = trim(odbc_result($new, "MATERIAL"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_P"] = trim(odbc_result($new, "position"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_F"] = trim(odbc_result($new, "finish_type"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_S"] = trim(odbc_result($new, "stampa_code"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_Q"] = round(odbc_result($new, "QUANTITY"),5);
				$all_element[odbc_result($new, "ELEMENT")]["NEW_BQ"] = round(odbc_result($new, "basequantity"),5);
				//$all_element[odbc_result($new, "ELEMENT")]["NEW_Q"] = odbc_result($new, "QUANTITY");
                $all_element[odbc_result($new, "ELEMENT")]["NEW_U"] = trim(odbc_result($new, "UOM"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_OP"] = trim(odbc_result($new, "op_no"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_G"] = trim(odbc_result($new, "GRADE"));
            }

            $c = "SELECT * from [tbl_BOM_check_point]  where bom_no=$bom_no";
            $old = odbc_exec($conn_db, $c);

            while (odbc_fetch_row($old)) {
                $all_element[odbc_result($old, "ELEMENT")]["OLD_M"] = trim(odbc_result($old, "MATERIAL"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_P"] = trim(odbc_result($old, "position"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_F"] = trim(odbc_result($old, "finish_type"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_S"] = trim(odbc_result($old, "stampa_code"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_Q"] = round(odbc_result($old, "QUANTITY"),5);			  
				//$all_element[odbc_result($old, "ELEMENT")]["OLD_Q"] = odbc_result($old, "QUANTITY");
                $all_element[odbc_result($old, "ELEMENT")]["OLD_U"] = trim(odbc_result($old, "UOM"));
				$all_element[odbc_result($old, "ELEMENT")]["OLD_OP"] = trim(odbc_result($old, "op_no"));
				$all_element[odbc_result($old, "ELEMENT")]["OLD_G"] = trim(odbc_result($old, "GRADE"));
				$all_element[odbc_result($old, "ELEMENT")]["OLD_BQ"] = round(odbc_result($old, "basequantity"),5);
            }

            $table = '
                    <table style="text-align: center; padding:3px; border:1px; width:100%">
<thead>                    
<tr>
                            <th rowspan="2">Element</th>
                            <th colspan="2">Material</th>
                            <th colspan="2">Position</th>
                            <th colspan="2">Finish Type</th>
                            <th colspan="2">Stampa Code</th>
                            <th colspan="2">Qty</th>							
                            <th colspan="2">UOM</th>
							<th colspan="2">OP NO</th>
							<th colspan="2">GRADE</th>
							<th colspan="2">Base Qty</th>
							
                    </tr>
                    <tr>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
							<th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
							<th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                    </tr>
</thead>
<tbody>
';


            $aa = 0;
             $total_inv_val="";
             $change_date=date("Y-m-d H:i:s");
            foreach ($all_element as $key => $val) {
                $aa++;
                $chk = 0;
                $row = "";
                $INS_VAL="";
                // Material Check
                if ($val["NEW_M"] != $val["OLD_M"]) {
                    $row.= '<tr><th>' . $key . '</td>			<td style="color:green">' . $val["NEW_M"] . '</td>			<td style="color:red">' . $val["OLD_M"] . '</td>';
					$INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                    $chk = 1;
                } else if ($val["NEW_M"] == $val["OLD_M"]) {
                    $row.= '<tr>	<td>' . $key . '</td>	<td colspan=2>' . $val["NEW_M"] . '</td>';
					$INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                }

                // position
                if ($val["NEW_P"] != $val["OLD_P"]) {
                    $chk = 1;
                    $row.='	<td style="color:green">' . $val["NEW_P"] . '</td>			<td style="color:red">' . $val["OLD_P"] . '</td>';
					$INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;
                } else if ($val["NEW_P"] == $val["OLD_P"]) {
                    $row.= '			<td colspan=2>' . $val["NEW_P"] . '</td>';
					$INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;
                }


                // Finish Type
                if ($val["NEW_F"] != $val["OLD_F"]) {
                    $chk = 1;
                    $row.='	<td style="color:green">' . $val["NEW_F"] . '</td>			<td style="color:red">' . $val["OLD_F"] . '</td>';

					$INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;

                } else if ($val["NEW_F"] == $val["OLD_F"]) {
                    $row.='	<td colspan=2>' . $val["NEW_F"] . '</td>';

					$INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;

                }

                // Stampa code
                if ($val["NEW_S"] != $val["OLD_S"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_S"] . '</td>	<td style="color:red">' . $val["OLD_S"] . '</td>';

					$INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;
            
                } else if ($val["NEW_S"] == $val["OLD_S"]) {
                    $row.= '<td colspan=2>' . $val["NEW_S"] . '</td>';

					$INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;
            
                }

                // Qty
                if ($val["NEW_Q"] != $val["OLD_Q"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_Q"] . '</td>	<td style="color:red">' . $val["OLD_Q"] . '</td>';

					$INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;

                } else if ($val["NEW_Q"] == $val["OLD_Q"]) {
                    $row.= '<td colspan=2>' . $val["NEW_Q"] . '</td>';

					$INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;

                }


                // UOM
                if ($val["NEW_U"] != $val["OLD_U"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_U"] . '</td>	<td style="color:red">' . $val["OLD_U"] . '</td>';

					$INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;

                } else if ($val["NEW_U"] == $val["OLD_U"]) {
                    $row.= '			<td colspan=2>' . $val["NEW_U"] . '</td>';

					$INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;

                }


                // OP
                if ($val["NEW_OP"] != $val["OLD_OP"]) {
                    $chk = 1;
                    $row.= '<td style="color:green">' . $val["NEW_OP"] . '</td>	<td style="color:red">' . $val["OLD_OP"] . '</td>';

					$INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;

                } else if ($val["NEW_OP"] == $val["OLD_OP"]) {
                    $row.= '<td colspan=2>' . $val["NEW_OP"] . '</td>';

					$INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;
                }



                // // GRADE
                // if ($val["NEW_G"] != $val["OLD_G"]) {
                //     $chk = 1;
                //     $row.= '
		        //     <td style="color:green">' . $val["NEW_G"] . '</td>
		        //     <td style="color:red">' . $val["OLD_G"] . '</td>';

		        //     $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."'," ;


                // } else if ($val["NEW_G"] == $val["OLD_G"]) {
                //     $row.= '
		        //     <td colspan=2>' . $val["NEW_G"] . '</td>';

		        //     $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."')," ;

                // }
				 // GRADE
				 if ($val["NEW_G"] != $val["OLD_G"]) {
                    $chk = 1;
                    $row.= '
            <td style="color:green">' . $val["NEW_G"] . '</td>
            <td style="color:red">' . $val["OLD_G"] . '</td>';

           // $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."')," ;
            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."'," ;


                } else if ($val["NEW_G"] == $val["OLD_G"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_G"] . '</td>';

            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."'," ;

                }

                 // Base Qty
                 if ($val["NEW_BQ"] != $val["OLD_BQ"]) {
                    $chk = 1;
                    $row.= '
                    <td style="color:green">' . $val["NEW_BQ"] . '</td>
                    <td style="color:red">' . $val["OLD_BQ"] . '</td>';

                   // $INS_VAL.="'".$val["OLD_BQ"]."','".$val["NEW_BQ"]."'," ;
                    $INS_VAL.="'".$val["OLD_BQ"]."','".$val["NEW_BQ"]."','" . $revision_remarks . "')," ;

                        } else if ($val["NEW_BQ"] == $val["OLD_BQ"]) {
                            $row.= '
                    <td colspan=2>' . $val["NEW_BQ"] . '</td>';

                    $INS_VAL.="'".$val["OLD_BQ"]."','".$val["NEW_BQ"]."','" . $revision_remarks . "')," ;
                        }


                $row.='</tr>';

                if ($chk == 1) {
                    $table.=$row;

                    $total_inv_val.=$INS_VAL;
                }

                $chk = 0;
            }

            $table.='</tbody></table>';

            print_r($all_element);

?>