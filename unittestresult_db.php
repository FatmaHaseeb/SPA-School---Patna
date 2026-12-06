<?php
// unittestresult_db.php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = "localhost";
$DB_USER = "root";      // XAMPP default
$DB_PASS = "";          // XAMPP default is empty
$DB_NAME = "school_db";

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (Throwable $e) {
    // If a JSON request, answer in JSON; otherwise show plain text
    if (isset($_GET["format"]) || ($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(["success" => false, "message" => "Database connection failed."]);
    } else {
        echo "Database connection failed.";
    }
    exit;
}