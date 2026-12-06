<?php
// Term End Routine API (used by the admin page updateinfo.html through termend.js)
//   GET  ?format=json                 -> list all routines
//   POST action=save   (id optional)  -> insert / update
//   POST action=delete ids[]=1&ids[]=2
require_once 'termend_db.php';
header('Content-Type: application/json; charset=utf-8');

const TERMS = ["Term I", "Term II"];

function out($ok, $msg = "", $extra = []) {
    echo json_encode(array_merge(["success" => $ok, "message" => $msg], $extra));
    exit;
}

/* ---------- LIST ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $conn->query("SELECT * FROM termend_routine
        ORDER BY session_from DESC, term,
        FIELD(class_name,'Play','Nursery','LKG','UKG','I','II','III','IV','V','VI','VII','VIII'),
        exam_date, time_from");
    if (!$res) { out(false, "Query failed."); }

    $rows = [];
    while ($r = $res->fetch_assoc()) {
        $ts = strtotime($r['exam_date']);
        $r['id']           = (int)$r['id'];
        $r['time_from']    = substr($r['time_from'], 0, 5);
        $r['time_to']      = substr($r['time_to'], 0, 5);
        $r['date_display'] = date('d-m-Y', $ts);
        $r['test_day']     = date('l', $ts);
        $r['time_display'] = date('h:i A', strtotime($r['time_from'])) . ' - ' . date('h:i A', strtotime($r['time_to']));
        $rows[] = $r;
    }
    out(true, "OK", ["routines" => $rows]);
}

$action = $_POST['action'] ?? '';

/* ---------- SAVE ---------- */
if ($action === 'save') {
    $id   = (int)($_POST['id'] ?? 0);
    $s1   = (int)($_POST['session_from'] ?? -1);
    $s2   = (int)($_POST['session_to'] ?? -1);
    $term = trim($_POST['term'] ?? '');
    $cls  = trim($_POST['class_name'] ?? '');
    $sub  = trim($_POST['subject'] ?? '');
    $date = trim($_POST['exam_date'] ?? '');
    $tf   = trim($_POST['time_from'] ?? '');
    $tt   = trim($_POST['time_to'] ?? '');

    if ($s1 < 0 || $s1 > 99 || $s2 < 0 || $s2 > 99 || $cls === '' || $sub === '' || $tf === '' || $tt === '') {
        out(false, "Please fill all the required fields.");
    }
    if (!in_array($term, TERMS, true)) { out(false, "Please select a valid term."); }

    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) { out(false, "Please select a valid exam date."); }
    if (strtotime($tt) <= strtotime($tf)) { out(false, "'Time To' must be later than 'Time From'."); }

    if ($id > 0) {
        $st = $conn->prepare("UPDATE termend_routine SET session_from=?, session_to=?, term=?, class_name=?,
            subject=?, exam_date=?, time_from=?, time_to=? WHERE id=?");
        $st->bind_param("iissssssi", $s1, $s2, $term, $cls, $sub, $date, $tf, $tt, $id);
        $msg = "Routine updated successfully.";
    } else {
        $st = $conn->prepare("INSERT INTO termend_routine
            (session_from, session_to, term, class_name, subject, exam_date, time_from, time_to)
            VALUES (?,?,?,?,?,?,?,?)");
        $st->bind_param("iissssss", $s1, $s2, $term, $cls, $sub, $date, $tf, $tt);
        $msg = "Routine saved successfully.";
    }

    if (!$st->execute()) {
        if ($conn->errno === 1062) { out(false, "This subject is already added for this class, term and session."); }
        out(false, "Could not save the routine.");
    }
    out(true, $msg);
}

/* ---------- DELETE ---------- */
if ($action === 'delete') {
    $ids = array_values(array_filter(array_map('intval', $_POST['ids'] ?? [])));
    if (!$ids) { out(false, "Nothing selected."); }

    $ph = implode(',', array_fill(0, count($ids), '?'));
    $st = $conn->prepare("DELETE FROM termend_routine WHERE id IN ($ph)");
    $st->bind_param(str_repeat('i', count($ids)), ...$ids);
    if (!$st->execute()) { out(false, "Delete failed."); }
    out(true, "Deleted.");
}

out(false, "Invalid request.");
