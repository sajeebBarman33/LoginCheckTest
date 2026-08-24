

<?php
/* 
if (isset($_POST['submit']) && $_POST['submit']=="submit"){
	
	 $image_path=$_FILES['image']['name'];
	 $old_image_path=$_POST['rdo_img'];
	 
	 if(isset($old_image_path) && $old_image_path=='Upload'){
	 
		if(strlen($image_path)>0){
					list($txt, $ext) = explode(".", $image_path);	
					
					$target_path = "catalog_image/";
					$target_path = $target_path .uniqid("test")."_".$txt. "." . $ext;  
					
					move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
		}
		
	 }else{
			list($txt, $ext) = explode(".", $old_image_path);	
					
					$target_path = "catalog_image/";
					$target_path = $target_path .uniqid("test")."." . $ext;
					
				copy($old_image_path,$target_path);
	 }

}  */


?>

<html>

<form method="post" enctype="multipart/form-data">
<br /><input type="radio" name="rdo_img" value="Upload" checked> Upload 
<input type="FILE" name="image" />

<br />
<br /><input type="radio" name="rdo_img" value="images/gear.gif"  > Abid 

<br /><input type="radio" name="rdo_img" value="images/add.png" >Habib

<input type="submit" name="submit" value="submit">
</form>


<?php

if (isset($_FILES['image']['name']))
 { 
	$saveto = "bom_img/abid_1.jpg"; 
	move_uploaded_file($_FILES['image']['tmp_name'], $saveto);
	image_format_convert($saveto);
 }
 function image_format_convert($img_path){
 
//$img_src=getBaseUrl().$saveto;
$img_src=$img_path;
  $x = getimagesize($img_src);

   $typeok = TRUE;
  switch($x['mime'])
  {
  case "image/gif": $src = imagecreatefromgif($img_src); break;
  case "image/jpeg": // Both regular and progressive jpegs
  case "image/pjpeg": $src = imagecreatefromjpeg($img_src); break;
  case "image/png": $src = imagecreatefrompng($img_src); break;
  default: $typeok = FALSE; break;
  }
  if ($typeok){
  list($w, $h) = getimagesize($img_src);
  $max = 500; 
  // you can change this to desired product for height and width.
  $tw = $w;
  $th = $h;
  if ($w > $h && $max < $w)
  {      
  $th = $max / $w * $h;
  $tw = $max;
  }
  elseif ($h > $w && $max < $h)      
  {
  $tw = $max / $h * $w;
  $th = $max;
  }
  elseif ($max < $w)
  {
  $tw = $th = $max;
  }
  $tmp = imagecreatetruecolor($tw, $th);      
  imagecopyresampled($tmp, $src, 0, 0, 0, 0, $tw, $th, $w, $h);
  imageconvolution($tmp, array( // Sharpen image
  array(-1, -1, -1),
  array(-1, 16, -1),
  array(-1, -1, -1)
  ), 8, 0);
  imagejpeg($tmp, $img_path);
  imagedestroy($tmp);
  imagedestroy($src);

  }
  }

  
  function getBaseUrl() 
{
	// output: /myproject/index.php
	$currentPath = $_SERVER['PHP_SELF']; 
	
	// output: Array ( [dirname] => /myproject [basename] => index.php [extension] => php [filename] => index ) 
	$pathInfo = pathinfo($currentPath); 
	
	// output: localhost
	$hostName = $_SERVER['HTTP_HOST']; 
	
	// output: http://
	$protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https://'?'https://':'http://';
	
	// return: http://localhost/myproject/
	return $protocol.$hostName.$pathInfo['dirname']."/";
}
  
  ?>