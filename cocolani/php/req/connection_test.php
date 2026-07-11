<?php
include 'settings.php';

echo "Testing MySQLi Connection...\n";
$mysqli = new mysqli($db_server, $db_user, $db_password, $db_name);
if ($mysqli->connect_error) {
    echo "MySQLi Connection Failed: " . $mysqli->connect_error . "\n";
} else {
    echo "MySQLi Connection OK.\n";
    $mysqli->close();
}

echo "\nTesting MySQL Connection (Deprecated)...\n";
if (!function_exists('mysql_connect')) {
    echo "mysql_connect function does not exist.\n";
} else {
    $link = @mysql_connect($db_server, $db_user, $db_password);
    if (!$link) {
        echo "MySQL Connection Failed: " . mysql_error() . "\n";
    } else {
        echo "MySQL Connection OK.\n";
        mysql_close($link);
    }
}
?>
