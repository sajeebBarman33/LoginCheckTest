

<?php

require('admin/connection.php');
$sql="select * from tbl_article_last";
$rs=odbc_exec($conn_db,$sql);

while (odbc_fetch_row($rs)){
	
	$article=odbc_result($rs,'apex_sales_part');
	$a = glob('./article_image/*{'.$article.'}*',GLOB_BRACE);

	if (count($a)>0){	
		echo '<br /><hr /><img height=200px src="'.$a[0].'">';
		}
	
}


function recursiveGlob($dir, $ext) {
	
	print_r($dir, $ext);
	
    $globFiles = glob("$dir/*{".$ext."}*",GLOB_BRACE);
    $globDirs  = glob("$dir/*", GLOB_ONLYDIR);
print_r ($globDirs);
    foreach ($globDirs as $dir) {
        recursiveGlob($dir, $ext);
    }

    foreach ($globFiles as $file) {
        print "$file\n"; // Replace '\n' with '<br />' if outputting to browser
    }
}


?>