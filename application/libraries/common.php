<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class common  {


    function message($msg) {

        $p=' <script>'
                . ' alert("' . $msg . '")'
                . '</script>';
        echo $p;
    }
function file_upload($file, $f_name, $path) {
        unset($config);
        $config['file_name'] = $f_name;
        $config["allowed_types"] = "*";
        $config['encrypt_name'] = false;    
        $config['upload_path'] = $path;
        $this->upload->initialize($config);
        
        if ($this->upload->do_upload($file)) {
            $fdata = $this->upload->data();
            return $file_path = $path . "/" . $fdata['file_name'];
        
        } else {
            unset($config);
            return $error = array('error' => $this->upload->display_errors());
        }
}
    function clean($str) {
        $str = @trim($str);
        if (get_magic_quotes_gpc()) {
            $str = stripslashes($str);
        }
        return mysql_real_escape_string($str);
    }

    function fetch2DArray($res) {
        $i = 0;
        $j = 0;

        $toReturn = "";

        while (odbc_fetch_row($res)) {

            for ($j = 1; $j <= odbc_num_fields($res); $j++) {
                $field_name = odbc_field_name($res, $j);
                $ar[$field_name] = odbc_result($res, $field_name);
            }

            $toReturn[$i] = $ar;
            $i++;
        }
        return $toReturn;
    }

    function filter_by_value($array, $index, $value) {
        $newarray = array();
        if (is_array($array) && count($array) > 0) {
            foreach (array_keys($array) as $key) {
                $temp[$key] = $array[$key][$index];

                if ($temp[$key] == $value) {
                    $newarray[$key] = $array[$key];
                }
            }
        }
        return $newarray;
    }

    /**
     * 
     * @param type $img_path
     */
    function image_format_convert($img_path) {

//$img_src=getBaseUrl().$saveto;
        $img_src = $img_path;
        $x = getimagesize($img_src);

        $typeok = TRUE;
        switch ($x['mime']) {
            case "image/gif": $src = imagecreatefromgif($img_src);
                break;
            case "image/jpeg": // Both regular and progressive jpegs
            case "image/pjpeg": $src = imagecreatefromjpeg($img_src);
                break;
            case "image/png": $src = imagecreatefrompng($img_src);
                break;
            default: $typeok = FALSE;
                break;
        }
        if ($typeok) {
            list($w, $h) = getimagesize($img_src);
            $max = 500;
            // you can change this to desired product for height and width.
            $tw = $w;
            $th = $h;
            if ($w > $h && $max < $w) {
                $th = $max / $w * $h;
                $tw = $max;
            } elseif ($h > $w && $max < $h) {
                $tw = $max / $h * $w;
                $th = $max;
            } elseif ($max < $w) {
                $tw = $th = $max;
            }
            $tmp = imagecreatetruecolor($tw, $th);
            imagecopyresampled($tmp, $src, 0, 0, 0, 0, $tw, $th, $w, $h);
            imageconvolution($tmp, array(// Sharpen image
                array(-1, -1, -1),
                array(-1, 16, -1),
                array(-1, -1, -1)
                    ), 8, 0);
            imagejpeg($tmp, $img_path);
            imagedestroy($tmp);
            imagedestroy($src);
        }
    }

    /**
     * 
     * @return type
     */
    function getBaseUrl() {
        // output: /myproject/index.php
        $currentPath = $_SERVER['PHP_SELF'];

        // output: Array ( [dirname] => /myproject [basename] => index.php [extension] => php [filename] => index ) 
        $pathInfo = pathinfo($currentPath);

        // output: localhost
        $hostName = $_SERVER['HTTP_HOST'];

        // output: http://
        $protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"], 0, 5)) == 'https://' ? 'https://' : 'http://';

        // return: http://localhost/myproject/
        return $protocol . $hostName . $pathInfo['dirname'] . "/";
    }

    /**
     * 
     * @param type $res
     * @param type $sTable
     * @param type $sRow
     * @return string
     */
    function ODBCToHTMLTable($res, $sTable, $sRow) {
        $cFields = odbc_num_fields($res);
        $strTable = "<table $sTable ><thead><tr>";
        for ($n = 1; $n <= $cFields; $n++) {
            $strTable .= "<th $sRow><b>" . strtoupper(str_replace("_", " ", odbc_field_name($res, $n))) . "</b></th>";
        }
        $strTable .= "</tr></thead><tbody>";
        while (odbc_fetch_row($res)) {
            $strTable .= "<tr>";
            for ($n = 1; $n <= $cFields; $n++) {
                $cell = odbc_result($res, $n);
                if ($cell == '') {
                    $strTable .= "<td $sRow>&nbsp;</td>";
                } else {
                    $strTable .= "<td $sRow>" . $cell . "</td>";
                }
            }
            $strTable .= "</tr>";
        }
        $strTable .= "</tbody></table>";
        Return $strTable;
    }

    /**
     * 
     * @param type $ad_startdate
     * @param type $ad_duration
     * @return type
     */
    function getAdvertEndDate($ad_startdate, $ad_duration) {
        return date("Y-m-d", strtotime($ad_startdate) + ($ad_duration * 86400));
    }

    //put your code here
    

}
