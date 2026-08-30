<?php
// Automatically detect if we're on localhost or live server
$isLocalhost = ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_NAME'] == '127.0.0.1');

if ($isLocalhost) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');

    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "unideals";
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');

    $host = "sql303.infinityfree.com";
    $user = "if0_42762333";
    $password = "YOUR_PASSWORD_HERE";
    $database = "if0_42762333_unideals";
}

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    if ($isLocalhost) {
        die("Connection failed: " . mysqli_connect_error());
    } else {
        die("We're experiencing technical difficulties. Please try again later.");
    }
}

if (!$isLocalhost) {
    mysqli_report(MYSQLI_REPORT_OFF);
}
?>
 