
<?php
require('admin/connection.php');
require('include/function_common.php');

$sql="select * from tbl_user";
$rs=odbc_exec($conn_db,$sql);

$userDdata=fetch2DArray($rs);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Live Edit With HTML5, PHP, Mysql, jQuery and Ajax</title>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="plugins/datatables/jquery.dataTables.js"></script>
<script type="text/javascript" src="plugins/datatables/dataTables.bootstrap.js"></script>
<style>
table{
    width: 60%;
    margin: 0px auto;
    margin-top: 10%;
    font-family: "Helvetica Neue", Arial, sans-serif;
    border: solid 1px #cccccc;
    font-size: 14px;
    border-bottom: none;
}
table thead{
    color: #686868;
    background-color: #DFDFDF;				
}
table th{
    padding: 10px;
    text-align: center;
}
table td{
    background-color: #DE212F;
    padding: 10px;
    text-align: center;
    border-bottom: solid 1px #cDDDcc;
}
</style>
<script>
$(function () {
    var message_status = $("#status");
    $("td[contenteditable=true]").blur(function () {
        var userid = $(this).attr("id");
        var text = $(this).text();
        $.post('ajax-update.php', userid + "=" + text, function (data) {
            if (data != '') {
                message_status.fadeIn();
                message_status.text(data);
                setTimeout(function () {
                    message_status.fadeOut(100);
					
                }, 3000);
            }
        });
    });
	
	$("#datatable").DataTable();
	
});
</script>
</head>
<body>
<div id="warning"><i>This table for real time update. You can not undo from here..</i> <span id="status"></span></div>
<table class="table">
<thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email 
</th>
    </tr>
</thead>


<?php if (!empty($userDdata)) { ?>
    <?php foreach ($userDdata as $data) { ?>
        <tbody>
            <tr class="odd">
                <td><?php echo $data['sl']; ?></td>
                <td id="name:<?php echo $data['sl']; ?>" ><?php echo $data['user_name']; ?></td>
                <td id="email:<?php echo $data['sl']; ?>" contenteditable="true"><?php echo $data['user_email']; ?></td>
            </tr>
        </tbody>
    <?php } ?>
<?php } ?>
</table>
</body>
</html>