<?php
// =============================================
// announcements.php  (data endpoint for updateinfo.html)
//   GET  ?format=json            -> list of announcements (JSON)
//   POST action=delete&ids[]=1   -> delete one or more announcements (JSON)
//   Anything else                -> redirect to the admin page
// =============================================
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

function jsonOut(array $data, int $code = 200): void
{
    http_response_code($code);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$isJson = (($_GET['format'] ?? '') === 'json');

// Opened directly in the browser -> show it inside the admin page
if (!$isPost && !$isJson) {
    header("Location: updateinfo.html?view=announcements");
    exit;
}

try {

    // ---------- DATABASE CONNECTION ----------
    $host     = "localhost";
    $username = "root";
    $password = "";
    $database = "school_db";

    $conn = new mysqli($host, $username, $password, $database);

    if ($conn->connect_error) {
        jsonOut(["success" => false, "message" => "Database connection failed."], 500);
    }

    $conn->set_charset("utf8mb4");

    // ---------- DELETE (one or many) ----------
    if ($isPost) {

        if (($_POST['action'] ?? '') !== 'delete') {
            jsonOut(["success" => false, "message" => "Invalid request."], 400);
        }

        $ids = array_values(array_filter(
            array_map('intval', (array)($_POST['ids'] ?? [])),
            function ($id) { return $id > 0; }
        ));

        if (count($ids) === 0) {
            jsonOut(["success" => false, "message" => "No announcement selected."], 400);
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $conn->prepare("DELETE FROM announcements WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
        $stmt->execute();

        jsonOut(["success" => true, "deleted" => $stmt->affected_rows]);
    }

    // ---------- LIST ----------
    $result = $conn->query(
        "SELECT id, title, announcement, created_at
         FROM announcements
         ORDER BY id DESC"
    );

    $list = [];

    while ($row = $result->fetch_assoc()) {
        $list[] = [
            "id"           => (int)$row['id'],
            "title"        => $row['title'],
            "announcement" => $row['announcement'],
            "date"         => !empty($row['created_at'])
                                ? date('d M Y, h:i A', strtotime($row['created_at']))
                                : ""
        ];
    }

    jsonOut(["success" => true, "announcements" => $list]);

} catch (Throwable $e) {
    jsonOut(["success" => false, "message" => "Server error."], 500);
}