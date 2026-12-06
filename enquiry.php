<?php
// enquiry.php - save (public form) + list / status / delete (dashboard)
header('Content-Type: application/json; charset=utf-8');

/* ---- DB settings (XAMPP/WAMP defaults) ---- */
$DB = ['host' => 'localhost', 'name' => 'school_db', 'user' => 'root', 'pass' => ''];

function out($ok, $msg = '', $extra = []) {
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $extra));
    exit;
}

try {
    $pdo = new PDO("mysql:host={$DB['host']};dbname={$DB['name']};charset=utf8mb4",
                   $DB['user'], $DB['pass'],
                   [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Exception $e) {
    out(false, 'Database connection failed. Check settings in enquiry.php.');
}

$action = $_POST['action'] ?? '';

/* ---------- LIST (dashboard) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows  = $pdo->query("SELECT * FROM enquiries ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    $stats = $pdo->query("SELECT COUNT(*) total,
                SUM(status='New') new_count, SUM(status='Contacted') contacted,
                SUM(status='Closed') closed, SUM(DATE(created_at)=CURDATE()) today
                FROM enquiries")->fetch(PDO::FETCH_ASSOC);
    out(true, '', ['enquiries' => $rows, 'stats' => $stats]);
}

/* ---------- SAVE (contact.html form) ---------- */
if ($action === 'save') {
    $name  = trim($_POST['name'] ?? '');
    $day   = (int)($_POST['day'] ?? 0);
    $month = (int)($_POST['month'] ?? 0);
    $year  = (int)($_POST['year'] ?? 0);
    $class = trim($_POST['student_class'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $addr  = trim($_POST['address'] ?? '');
    $msg   = trim($_POST['message'] ?? '');

    if (strlen($name) < 3)                  out(false, 'Please enter the student ID/Roll No. and name.');
    if (!checkdate($month, $day, $year))    out(false, 'Please select a valid date of birth.');
    if ($class === '')                      out(false, 'Please select the class.');
    if (!preg_match('/^[0-9]{10}$/', $phone)) out(false, 'Phone number must be 10 digits.');
    if (strlen($addr) < 10 || strlen($msg) < 10) out(false, 'Address and message need at least 10 characters.');

    $dob = sprintf('%04d-%02d-%02d', $year, $month, $day);
    $st  = $pdo->prepare("INSERT INTO enquiries (student_name, dob, student_class, phone, address, message)
                          VALUES (?,?,?,?,?,?)");
    $st->execute([$name, $dob, $class, $phone, $addr, $msg]);
    out(true, 'Thank you! Your enquiry has been received. We will call you soon.');
}

/* ---------- STATUS (dashboard) ---------- */
if ($action === 'status') {
    $status = $_POST['status'] ?? '';
    if (!in_array($status, ['New', 'Contacted', 'Closed'], true)) out(false, 'Invalid status.');
    $st = $pdo->prepare("UPDATE enquiries SET status=? WHERE id=?");
    $st->execute([$status, (int)($_POST['id'] ?? 0)]);
    out(true, 'Status updated.');
}

/* ---------- DELETE (dashboard) ---------- */
if ($action === 'delete') {
    $ids = array_filter(array_map('intval', $_POST['ids'] ?? []));
    if (!$ids) out(false, 'Nothing selected.');
    $in = implode(',', array_fill(0, count($ids), '?'));
    $pdo->prepare("DELETE FROM enquiries WHERE id IN ($in)")->execute(array_values($ids));
    out(true, 'Deleted.');
}

out(false, 'Unknown request.');
