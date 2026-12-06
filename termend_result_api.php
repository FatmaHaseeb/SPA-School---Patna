<?php
// Term End Result (Academic Performance Grade Card) API
//   GET  ?format=json                 -> list all results
//   POST action=save   (id optional)  -> insert / update
//   POST action=delete ids[]=1&ids[]=2
require_once 'termend_db.php';
header('Content-Type: application/json; charset=utf-8');

const SUBJECTS = ["English", "Hindi", "Mathematics", "Science", "S.St.", "Computer", "G.K."];

function out($ok, $msg = "", $extra = []) {
    echo json_encode(array_merge(["success" => $ok, "message" => $msg], $extra));
    exit;
}

/* ---------- LIST ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $conn->query("SELECT * FROM termend_result ORDER BY session_from DESC, class_name, CAST(roll_no AS UNSIGNED)");
    if (!$res) { out(false, "Query failed."); }

    $rows = [];
    while ($r = $res->fetch_assoc()) {
        $r['id']           = (int)$r['id'];
        $r['marks']        = json_decode($r['marks'], true) ?: new stdClass();
        $r['cocurricular'] = json_decode($r['cocurricular'], true) ?: new stdClass();
        $r['personality']  = json_decode($r['personality'], true) ?: new stdClass();
        $rows[] = $r;
    }
    out(true, "OK", ["results" => $rows]);
}

/* ---------- SAVE ---------- */
$action = $_POST['action'] ?? '';

if ($action === 'save') {
    $id      = (int)($_POST['id'] ?? 0);
    $s1      = (int)($_POST['session_from'] ?? -1);
    $s2      = (int)($_POST['session_to'] ?? -1);
    $name    = trim($_POST['student_name'] ?? '');
    $cls     = trim($_POST['class_name'] ?? '');
    $roll    = trim($_POST['roll_no'] ?? '');
    $father  = trim($_POST['father_name'] ?? '');
    $att     = (int)($_POST['total_attendance'] ?? 0);
    $work    = (int)($_POST['working_days'] ?? 0);
    $rem1    = trim($_POST['remark_t1'] ?? '');
    $rem2    = trim($_POST['remark_t2'] ?? '');
    $promo   = trim($_POST['promoted_class'] ?? '');

    if ($s1 < 0 || $s1 > 99 || $s2 < 0 || $s2 > 99 || $name === '' || $cls === '' || $roll === '' || $father === '') {
        out(false, "Please fill all the required fields.");
    }
    if ($att > $work) { out(false, "Attendance cannot be more than total working days."); }

    $marksIn = json_decode($_POST['marks'] ?? '{}', true) ?: [];
    $coIn    = json_decode($_POST['cocurricular'] ?? '{}', true) ?: [];
    $ptIn    = json_decode($_POST['personality'] ?? '{}', true) ?: [];

    // Validate marks and calculate totals on the server
    $limits = ["ut1" => 20, "t1" => 80, "ut2" => 20, "t2" => 80];
    $marks  = [];
    $tot1 = 0; $tot2 = 0;

    foreach (SUBJECTS as $s) {
        $row = [];
        foreach ($limits as $k => $max) {
            $v = $marksIn[$s][$k] ?? "";
            if ($v === "" || $v === null) { $row[$k] = ""; continue; }
            if (!is_numeric($v) || $v < 0 || $v > $max) { out(false, "$s: marks must be between 0 and $max."); }
            $row[$k] = (float)$v;
        }
        $tot1 += (float)($row['ut1'] === "" ? 0 : $row['ut1']) + (float)($row['t1'] === "" ? 0 : $row['t1']);
        $tot2 += (float)($row['ut2'] === "" ? 0 : $row['ut2']) + (float)($row['t2'] === "" ? 0 : $row['t2']);
        $marks[$s] = $row;
    }
    $full = count(SUBJECTS) * 100;
    $pct1 = round($tot1 * 100 / $full, 2);
    $pct2 = round($tot2 * 100 / $full, 2);

    // Clean free-text grade grids
    $clean = function ($in) {
        $o = [];
        foreach ($in as $k => $v) {
            $o[mb_substr((string)$k, 0, 60)] = [
                "t1" => mb_substr(trim($v['t1'] ?? ''), 0, 10),
                "t2" => mb_substr(trim($v['t2'] ?? ''), 0, 10),
            ];
        }
        return $o;
    };
    $marksJson = json_encode($marks);
    $coJson    = json_encode($clean($coIn), JSON_UNESCAPED_UNICODE);
    $ptJson    = json_encode($clean($ptIn), JSON_UNESCAPED_UNICODE);

    if ($id > 0) {
        $st = $conn->prepare("UPDATE termend_result SET session_from=?, session_to=?, student_name=?, class_name=?,
            roll_no=?, father_name=?, marks=?, total_t1=?, total_t2=?, pct_t1=?, pct_t2=?, cocurricular=?,
            personality=?, remark_t1=?, remark_t2=?, total_attendance=?, working_days=?, promoted_class=? WHERE id=?");
        $st->bind_param("iisssssddddssssiisi", $s1, $s2, $name, $cls, $roll, $father, $marksJson,
            $tot1, $tot2, $pct1, $pct2, $coJson, $ptJson, $rem1, $rem2, $att, $work, $promo, $id);
        $msg = "Result updated successfully.";
    } else {
        $st = $conn->prepare("INSERT INTO termend_result
            (session_from, session_to, student_name, class_name, roll_no, father_name, marks, total_t1, total_t2,
             pct_t1, pct_t2, cocurricular, personality, remark_t1, remark_t2, total_attendance, working_days, promoted_class)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $st->bind_param("iisssssddddssssiis", $s1, $s2, $name, $cls, $roll, $father, $marksJson,
            $tot1, $tot2, $pct1, $pct2, $coJson, $ptJson, $rem1, $rem2, $att, $work, $promo);
        $msg = "Result saved successfully.";
    }

    if (!$st->execute()) {
        if ($conn->errno === 1062) { out(false, "A result for this class and roll number already exists in this session."); }
        out(false, "Could not save the result.");
    }
    out(true, $msg);
}

/* ---------- DELETE ---------- */
if ($action === 'delete') {
    $ids = array_values(array_filter(array_map('intval', $_POST['ids'] ?? [])));
    if (!$ids) { out(false, "Nothing selected."); }

    $ph = implode(',', array_fill(0, count($ids), '?'));
    $st = $conn->prepare("DELETE FROM termend_result WHERE id IN ($ph)");
    $st->bind_param(str_repeat('i', count($ids)), ...$ids);
    if (!$st->execute()) { out(false, "Delete failed."); }
    out(true, "Deleted.");
}

out(false, "Invalid request.");
