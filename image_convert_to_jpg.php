<?php
ini_set('max_file_uploads', 2000);
 if (isset($_POST["convert"]) && $_POST["convert"]=="convert"){



 	include "include/function_common.php";

	foreach($_FILES["files"]["tmp_name"] as $key=>$tmp_name) {
	    $file_name=$_FILES["files"]["name"][$key];
	    $file_tmp=$_FILES["files"]["tmp_name"][$key];
	    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

	    $filename=basename($file_name,$ext);
	    $newFileName=trim($filename)."JPG";
	       
	        	$path="article_image/".$newFileName;
	            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],$path);

	            image_format_convert($path); 
	       
	}

}

?>


<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>


<form action="image_convert_to_jpg.php" method="post" enctype="multipart/form-data">
	<input type="hidden" name="convert" value="convert"/>
    <table width="100%">
        <tr>
            <td>Select Photo (one or multiple):</td>
            <td><input type="file" name="files[]" multiple/></td>
        </tr>
        <tr>
            <td colspan="2" align="center">Note: Supported image format: .jpeg, .jpg, .png, .gif</td>
        </tr>
        <tr>
            <td colspan="2" align="center"><input type="submit" value="Create Gallery" id="selectedButton"/></td>
        </tr>
    </table>
</form>


</body>
</html>

