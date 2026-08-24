
<?php
//$db = new PDO("mysql:host=localhost;dbname=techie_test", "root", "");
if (!empty($_POST)) {
foreach ($_POST as $field_name => $val) {
$field_userid = strip_tags(trim($field_name));
$val = strip_tags(trim(mysql_real_escape_string($val)));

$split_data = explode(':', $field_userid);
$user_id = $split_data[1];
$field_name = $split_data[0];
if (!empty($user_id) && !empty($field_name) && !empty($val)) {
   // $sql = $db->query("UPDATE users SET $field_name = '$val' WHERE id = $user_id");
   // $execute = $sql->execute();
    echo "Updated User id:".$user_id."  Field :".$field_name." Value :".$val;
} else {
    echo "Invalid Requests";
}
}
} else {
echo "Invalid Requests";
}
?>