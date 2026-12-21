<?php
// Local XAMPP defaults. Change locally if your MySQL setup is different.
$dbHost = '127.0.0.1';
$dbPort = '3306';
$dbName = 'oracle_of_olympus';
$dbUser = 'root';
$dbPassword = '';

// Build the PDO data source name for the MySQL database.
$dsn = "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4";

try {
    // Create the connection and return rows as associative arrays.
    $dbconPDO = new PDO($dsn, $dbUser, $dbPassword);
    $dbconPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbconPDO->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    // Log technical details privately instead of displaying them to visitors.
    error_log($error->getMessage());
    http_response_code(500);
    exit('Unable to connect to the Oracle database. Please check the setup.');
}
