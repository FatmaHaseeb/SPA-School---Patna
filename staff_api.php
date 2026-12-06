<?php
require_once 'sph_db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function out($ok, $msg, $extra = []) {
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $extra));
    exit;
}
function removePhoto($path) {
    if ($path && strpos($path, 'uploads/staff/') === 0 && is_file(__DIR__ . '/' . $path)) { @unlink(__DIR__ . '/' . $path); }
}

/* ---- LIST ---- */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = [];
    $r = $conn->query("SELECT * FROM staff ORDER BY sort_order, id");
    while ($row = $r->fetch_assoc()) { $row['id'] = (int)$row['id']; $row['sort_order'] = (int)$row['sort_order']; $rows[] = $row; }
    out(true, 'OK', ['items' => $rows]);
}

$action = $_POST['action'] ?? '';

/* ---- DELETE ---- */
if ($action === 'delete') {
    $ids = array_values(array_filter(array_map('intval', (array)($_POST['ids'] ?? []))));
    if (!$ids) out(false, 'Nothing selected.');
    $in = implode(',', $ids);
    $r = $conn->query("SELECT photo FROM staff WHERE id IN ($in)");
    while ($row = $r->fetch_assoc()) { removePhoto($row['photo']); }
    $conn->query("DELETE FROM staff WHERE id IN ($in)");
    out(true, 'Deleted.');
}

/* ---- SAVE (insert / update) ---- */
if ($action === 'save') {
    $id    = (int)($_POST['id'] ?? 0);
    $name  = trim($_POST['name'] ?? '');
    $desig = trim($_POST['designation'] ?? '');
    $qual  = trim($_POST['qualification'] ?? '');
    $subj  = trim($_POST['subject'] ?? '');
    $exp   = trim($_POST['experience'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $sortRaw = trim($_POST['sort_order'] ?? '');

    if ($name === '' || $desig === '') out(false, 'Name and designation are required.');
    $sort = ($sortRaw === '')
        ? (int)$conn->query("SELECT COALESCE(MAX(sort_order),0)+1 FROM staff")->fetch_row()[0]
        : (int)$sortRaw;

    $photo = '';
    if ($id > 0) {
        $st = $conn->prepare("SELECT photo FROM staff WHERE id=?");
        $st->bind_param('i', $id); $st->execute();
        $row = $st->get_result()->fetch_assoc();
        $photo = $row ? $row['photo'] : '';
    }

    if (!empty($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) out(false, 'Photo upload failed.');
        if ($_FILES['photo']['size'] > 2 * 1024 * 1024)   out(false, 'Photo must be under 2 MB.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['photo']['tmp_name']);
        $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext) out(false, 'Only JPG, PNG or WEBP photos are allowed.');
        $dir = __DIR__ . '/uploads/staff';
        if (!is_dir($dir)) { mkdir($dir, 0755, true); }
        $file = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dir . '/' . $file)) out(false, 'Could not save photo.');
        removePhoto($photo);
        $photo = 'uploads/staff/' . $file;
    }

    if ($id > 0) {
        $st = $conn->prepare("UPDATE staff SET name=?,designation=?,qualification=?,subject=?,experience=?,phone=?,photo=?,sort_order=? WHERE id=?");
        $st->bind_param('sssssssii', $name, $desig, $qual, $subj, $exp, $phone, $photo, $sort, $id);
        $st->execute();
        out(true, 'Staff updated successfully.');
    }
    $st = $conn->prepare("INSERT INTO staff (name,designation,qualification,subject,experience,phone,photo,sort_order) VALUES (?,?,?,?,?,?,?,?)");
    $st->bind_param('sssssssi', $name, $desig, $qual, $subj, $exp, $phone, $photo, $sort);
    $st->execute();
    out(true, 'Staff saved successfully.');
}

out(false, 'Invalid request.');
