<?php

include('admin/connection.php');

if ($vat_db) {
    echo "Connection established successfully!";
} else {
    echo "Connection failed!";
    
}
?>