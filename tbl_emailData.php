<?php   
include("admin/connection.php");

$sql = "Select top 50 * from tbl_email order by sl desc";
$res = odbc_exec($conn_db,$sql);

?>
<div>
    <table>
        <tr>
            <th>sl</th>
            <th>Body</th>
        </tr>
        <tbody>
            <?php 
            while(odbc_fetch_row($res)){
                $sl = odbc_result($res,"sl");
                $body = odbc_result($res,"e_body");
                ?>
                <tr>
                    <td><?php echo $sl ?></td>
                    <td col="6"><?php echo $body ?></td>
                </tr>
            <?php    
            }
            ?>
        </tbody>
    </table>
</div>