<?php

	if(isset($_POST['get_xls']) && $_POST['get_xls']=='get_xls' ){
	
	$i=0;
	$array=array();
		foreach($_POST['sample_order_id'] as $key=>$value){
			if($value!=''){
				$sample_order_no= $_POST['sample_order_no'][$key];
				$sample_cat= $_POST['SAMPLE_CATEGORY'][$key];
				$pd_sl_no= $_POST['PD_SERIAL'][$key];
				
			$Query= "UPDATE tbl_sample_order
					SET
						sample_cat	='$sample_cat'
						,pd_sl_no	='$pd_sl_no'
					WHERE
						sample_order_id=$value
						AND sample_order_no='$sample_order_no'";
				
			$array[]=$Query;
			}
		}
		$array = array_keys(array_flip($array));
		echo "<pre>";
		print_r($array);
		echo "</pre>";
	
	}
?>

<div class="panel panel-primary">
	<div class="panel-heading">
	<i class="fa fa-file"></i>
	</div>
	<div class="panel-body">
	<form enctype="multipart/form-data" method="post" role="form" action="excel_file_read.php">
		<input type="hidden" name="sql" value="excel_upload">
		<div class="form-group">
			<h2>File Upload</h2>
			<input type="file" name="file" id="file">
			
		</div>
		<button type="submit" class="btn btn-default" name="Import" value="Import">Upload</button>
	</form>
	</div>
</div>

<?php

if(isset($_POST['Import'])){

$filename=$_FILES["file"]["tmp_name"];

require_once 'Classes/PHPExcel.php';

	$cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3;  /* here i added */
	$cacheEnabled = PHPExcel_Settings::setCacheStorageMethod($cacheMethod);
	if (!$cacheEnabled)
	{
		echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
	}
	$objPHPExcel = new PHPExcel();
	$inputFileType = PHPExcel_IOFactory::identify($filename);
	$objReader = PHPExcel_IOFactory::createReader($inputFileType);  
	$objReader->setReadDataOnly(true);

	/**  Load $inputFileName to a PHPExcel Object  **/  
	$objPHPExcel = $objReader->load($filename);
	$total_sheets=$objPHPExcel->getSheetCount(); 
	$allSheetName=$objPHPExcel->getSheetNames(); 
	$objWorksheet = $objPHPExcel->setActiveSheetIndex(0); 
	$highestRow = $objWorksheet->getHighestRow(); 
	$highestColumn = $objWorksheet->getHighestColumn();  
	$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);  
	for ($row = 1; $row <= $highestRow;++$row) 
	{  
		for ($col = 0; $col <$highestColumnIndex;++$col)
		{  
			$value=$objWorksheet->getCellByColumnAndRow($col, $row)->getValue();  

				  $arraydata[$row-1][$col]=$value; 
		}  
	}

		echo '<pre>';

		echo '<form method="post" action="excel_file_read.php">';
		echo '<input type="hidden" name="get_xls" value="get_xls" />';
		echo '<table border=0>
				
		';
			
			foreach($arraydata as $key=>$value){
				echo '<tr>';
				if($key==0){
					foreach($value as $k=>$v){
						echo '<td><strong>'.strtoupper(str_replace('_', ' ', $v)).'</strong></td>';
					}
					
				}else{
				$i=0;
					foreach($value as $k=>$v){
						echo '<td><input type="text" name="'.$arraydata[0][$i].'[]" value="'.$v.'"></td>';
					$i++;
					}
				}
				echo '</tr>';
			}
		echo '</table>
			<input type="submit" value="Submit" name="xls_submit" />
		</form>
				
		';
		
}


/*

$url = 'https://graph.facebook.com/abid06';
$contents = file_get_contents( $url );
if( $contents )
{
    $data = json_decode( $contents, true );
    echo '<pre>';
    print_r( $data );
    echo '</pre>';
	$uid=$data['id'];
	echo "<img src='https://graph.facebook.com/".$uid."/picture'/>"; 
	
	$json = file_get_contents("https://graph.facebook.com/abid06?fields=cover");
	$obj = json_decode($json);
	$x=$obj->cover ->source;
		echo "<img src='".$x."'/>"; 
}





function facebook_data( $username, $cache = true, $return = array() )
{
    $url = 'https://graph.facebook.com/'.trim( $username );
    
    //Default the return to only likes and talking
    //about if not otherwise specified
    if( empty( $return ) )
    {
        $return = array( 'likes', 'talking_about_count', 'cover', 'id', 'link', 'website' );
    }
    
    //Create the output array
    $output = array();
    
    if( $cache )
    {
        //It's appropriate to cache this data hourly (still need the date though)
        $logged = date('Y-m-d h');
        
        //Start a session to store the data if one isn't already
        if( !session_id() )
        {
            session_start();
        }
        
        //The session for the hour has already been stored, so we'll use that data
        if( !empty( $_SESSION['fp_fb_sts'][$logged]['fp_fb_stored'] ) )
        {
            $output = json_decode( $_SESSION['fp_fb_sts'][$logged]['fp_fb_dt'], true );
            $output['Facebook Data Cached'] = $logged .':00:00';
            return $output;
        }
        else
        {
            //Start over, the hour has expired
            unset( $_SESSION['fp_fb_sts'] );
            
            $contents = file_get_contents( $url );
            $data = json_decode( $contents, true );
            foreach( $data as $type => $value )
            {
                if( in_array( $type, $return ) )
                {
                    $output[$type] = $value;
                }
            }
            
            //Assign the session variables
            $_SESSION['fp_fb_sts'][$logged]['fp_fb_stored'] = true;
            //Only the called variables are stored
            $_SESSION['fp_fb_sts'][$logged]['fp_fb_dt'] = json_encode( $output );
            return $output;
        }

    }
    else
    {
        //No cache for some reason
        $contents = file_get_contents( $url );
        if( $contents )
        {
            $data = json_decode( $contents, true );
            foreach( $data as $type => $value )
            {
                if( in_array( $type, $return ) )
                {
                    $output[$type] = $value;
                }
            }
            return $output;
        }  
    }
}

//Boom.  Get the data based on the company page name
$data = facebook_data( 'abid06' );
print_r($data);
//Now make it mean something
echo '<p>This page has '. $data['likes'] .' likes!</p>';
echo '<p>Cover image: '.$data['cover']['source'] .'</p>';

*/
?>

<html>

  <script>
      window.fbAsyncInit = function() {
        FB.init({
          appId      : 'abid06',
          xfbml      : true,
          version    : 'v2.1'
        });
      };

      (function(d, s, id){
         var js, fjs = d.getElementsByTagName(s)[0];
         if (d.getElementById(id)) {return;}
         js = d.createElement(s); js.id = id;
         js.src = "//connect.facebook.net/en_US/sdk.js";
         fjs.parentNode.insertBefore(js, fjs);
       }(document, 'script', 'facebook-jssdk'));
    </script>
	

	<div class="fb-login-button" data-max-rows="1" data-size="medium" data-show-faces="false" data-auto-logout-link="false"></div>
		<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&appId=204828816577&version=v2.0";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>
	
</html>