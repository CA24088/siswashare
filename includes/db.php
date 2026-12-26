<?php
require_once __DIR__ . "/config.php";

// Turn off automatic error pages. Each page checks for errors with if...else.
mysqli_report(MYSQLI_REPORT_OFF);

// Connect to the database server. The @ hides the technical warning from visitors.
$conn = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn)
{
    die("Sorry, the website cannot reach the database right now.");
}
mysqli_set_charset($conn, "utf8mb4");
