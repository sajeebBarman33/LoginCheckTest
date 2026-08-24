

<?php

include("admin/connection.php");
include("include/function_common.php");

$qry="select * from tbl_article_last";

$r=odbc_exec($conn_db, $qry);

echo '<table>';

while ($row=odbc_fetch_array($r)) {

	$article=$row['apex_sales_part'];

	if(file_exists("article_image/".$article.".jpg")){
		echo '<tr>
				<tr>'.$article.'</td>
				<tr><image src="article_image/'.$article.'.jpg" style="height:100px; width:auto;"></td>
				
			</tr>';
	}
}

echo '</table>';

