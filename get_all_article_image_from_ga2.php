<?php

include "admin/connection.php";


	$sql="SELECT  * FROM tbl_article_last";

	$r=odbc_exec($conn_db, $sql);

	$i=0;
	$j=0;

	while(odbc_fetch_row($r)){

		$article=odbc_result($r, "apex_sales_part");

		$file_name=$article.".jpg";
		$file_path="image_of_article/".$file_name;
		if(!file_exists($file_path)){

			$url="http://192.168.8.100/scheduler/article_test.php?token=get_image&apex_sales_part=".$article;
			$content = file_get_contents($url);


			if( strlen($content)>1){

				$i++;

				$fp = fopen($file_path, "w");
				fwrite($fp, $content);
				fclose($fp);

			//	echo "<br/>".$i." - ". $article;

			}
			$j++;
		}
	}
	
		echo "Total Pulled image : ".$i ."out of ".$j;