<?php
require_once 'sph_db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function out($ok, $msg, $extra = []) {
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $extra));
    exit;
}

/* ---- LIST ---- */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = [];
    $r = $conn->query("SELECT * FROM health_hygiene ORDER BY sort_order, id");
    while ($row = $r->fetch_assoc()) { $row['id'] = (int)$row['id']; $row['sort_order'] = (int)$row['sort_order']; $rows[] = $row; }
    out(true, 'OK', ['items' => $rows]);
}

$action = $_POST['action'] ?? '';

/* ---- DELETE ---- */
if ($action === 'delete') {
    $ids = array_values(array_filter(array_map('intval', (array)($_POST['ids'] ?? []))));
    if (!$ids) out(false, 'Nothing selected.');
    $conn->query("DELETE FROM health_hygiene WHERE id IN (" . implode(',', $ids) . ")");
    out(true, 'Deleted.');
}

/* ---- SAVE (insert / update) ---- */
if ($action === 'save') {
    $id       = (int)($_POST['id'] ?? 0);
    $icon     = trim($_POST['icon'] ?? '');
    $facility = trim($_POST['facility'] ?? '');
    $status   = strtoupper(trim($_POST['status'] ?? 'YES')) === 'NO' ? 'NO' : 'YES';
    $number   = trim($_POST['number'] ?? '');
    $desc     = trim($_POST['description'] ?? '');
    $sortRaw  = trim($_POST['sort_order'] ?? '');

    if ($facility === '') out(false, 'Facility name is required.');
    $sort = ($sortRaw === '')
        ? (int)$conn->query("SELECT COALESCE(MAX(sort_order),0)+1 FROM health_hygiene")->fetch_row()[0]
        : (int)$sortRaw;

    if ($id > 0) {
        $st = $conn->prepare("UPDATE health_hygiene SET icon=?,facility=?,status=?,number=?,description=?,sort_order=? WHERE id=?");
        $st->bind_param('sssssii', $icon, $facility, $status, $number, $desc, $sort, $id);
        $st->execute();
        out(true, 'Facility updated successfully.');
    }
    $st = $conn->prepare("INSERT INTO health_hygiene (icon,facility,status,number,description,sort_order) VALUES (?,?,?,?,?,?)");
    $st->bind_param('sssssi', $icon, $facility, $status, $number, $desc, $sort);
    $st->execute();
    out(true, 'Facility saved successfully.');
}

out(false, 'Invalid request.');
