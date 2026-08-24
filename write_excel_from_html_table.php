<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title></title>
</head>

<body>

<?php
	require_once('admin/auth.php');
$filename = "DownloadReport.xlsx";

echo $table=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'HTML_TABLE'];


/* //$table    = $_GET['table'];
 //require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
require_once 'Classes/PHPExcel.php';

	error_reporting(E_ALL);
	ini_set('display_errors', TRUE);
	ini_set('display_startup_errors', TRUE);
	date_default_timezone_set('Asia/Dhaka');

	if (PHP_SAPI == 'cli')
		die('This example should only be run from a Web Browser');

$tmpfile = tempnam(sys_get_temp_dir(), 'html');
file_put_contents($tmpfile, $table);

$objPHPExcel     = new PHPExcel();
$excelHTMLReader = PHPExcel_IOFactory::createReader('HTML');
$excelHTMLReader->loadIntoExisting($tmpfile, $objPHPExcel);
$objPHPExcel->getActiveSheet()->setTitle('any name you want'); // Change sheet's title if you want
exit;
unlink($tmpfile); 

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); // header for .xlxs file
header('Content-Disposition: attachment;filename='.$filename); // specify the download file name
header('Cache-Control: max-age=0');

$writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$writer->save('php://output');
exit; */

?>

	<link rel="stylesheet" type="text/css"  href="plugins/datatable_custom/css/jquery.dataTables.css"/>
<link rel="stylesheet" type="text/css"  href="plugins/datatable_custom/css/buttons.dataTables.css"/>


<script type="text/javascript" language="javascript" src="plugins/datatable_custom/js/jquery.js"></script>
	<script type="text/javascript" language="javascript" class="init">
		


$(document).ready(function(){
	
	function table(){

		$('#inv_with_ship_table').DataTable( {
			dom: 'Bfrtip',
			buttons: [
				'excelHtml5'
			]
		} ) ;

		$('#tracker_table').DataTable( {
			dom: 'Bfrtip',
			buttons: [
				'excelHtml5'
			],
			"ordering": false
		} ) ;

		

	} 


LoadScripts2(table);

function LoadScripts2(callback){
	function LoadDatatables2(){
		
		$.getScript('plugins/datatable_custom/js/jquery.dataTables.js', function(){
			$.getScript('plugins/datatable_custom/js/dataTables.buttons.js', function(){
			$.getScript('plugins/datatable_custom/js/dataTables.bootstrap.js', function(){
				$.getScript('plugins/datatable_custom/js/jszip.js', function(){
					$.getScript('plugins/datatable_custom/js/buttons.html5.js',callback);	
				});
			});
			});
		});

	}
	if (!$.fn.dataTables){
		LoadDatatables2();
	}
	else {
		if (callback && typeof(callback) === "function") {
			callback();
		}
	}
}
});


</script>


</body>

</html>