<?php
include "config.php";

/* DELETE LOGS OLDER THAN 7 DAYS */
$conn->query("
    DELETE FROM activity_logs 
    WHERE created_at < NOW() - INTERVAL 7 DAY
");

echo "Old logs cleaned successfully";
?>