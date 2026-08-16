<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'fljgwpmc_casi');
define('DB_PASSWORD', 'fljgwpmc_casi');
define('DB_NAME', 'fljgwpmc_casi');

function getDBConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>
