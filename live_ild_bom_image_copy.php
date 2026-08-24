
<?php

set_time_limit(0);

$conn_db=odbc_connect("odbc_afldb", "sa", "admin@123");

$sql="SELECT  bi.file_name,bi.[bom_no]
      ,[file_path]
  FROM [AFLDB].[dbo].[tbl_bom_img_path] bi
  inner join tbl_bom_info_gds g on bi.bom_no=g.bom_no and g.srf_status='Transferred' and g.pno=bi.pno
  where (file_path<>'')
";

$r=odbc_exec($conn_db, $sql);

while(odbc_fetch_row($r)){

	$file_path=odbc_result($r, "file_path");
	$file_name=odbc_result($r, "file_name");

	if(!file_exists("bom_img/".$file_name)){
		$remote_file_url = 'http://192.168.8.100/pd/'.$file_path;
		
		$copy = copy( $remote_file_url, $file_path );

			if( !$copy ) {
			    echo "Doh! failed to copy $file_name ...\n";
			}
			else{
			    echo "WOOT! success to copy $file_name ...\n";
			}

	}

}

?>