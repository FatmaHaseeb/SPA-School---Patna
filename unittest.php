<?php
/* ============================================================
   unittest.php  -  JSON API used by admin.html
   GET  ?format=json                      -> list all routines
   POST action=save   (id optional)       -> insert / update
   POST action=delete ids[]=1&ids[]=2     -> delete one or many
   ============================================================ */

require_once 'unittest_db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function out(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

try {
    $pdo = db();

    /* ---------- LIST ---------- */
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $rows = $pdo->query("SELECT * FROM unit_test_routine " . ut_order_sql())->fetchAll();

        foreach ($rows as &$r) {
            $r['id']           = (int) $r['id'];
            $r['time_from']    = substr($r['time_from'], 0, 5);   // HH:MM for <input type="time">
            $r['time_to']      = substr($r['time_to'], 0, 5);
            $r['time_display'] = ut_time12($r['time_from']) . ' - ' . ut_time12($r['time_to']);
        }

        out(['success' => true, 'routines' => $rows]);
    }

    $action = $_POST['action'] ?? '';

    /* ---------- SAVE (insert or update) ---------- */
    if ($action === 'save') {
        $id      = (int) ($_POST['id'] ?? 0);
        $class   = trim($_POST['class_name'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $day     = trim($_POST['test_day'] ?? '');
        $from    = trim($_POST['time_from'] ?? '');
        $to      = trim($_POST['time_to'] ?? '');

        if (!in_array($class, UT_CLASSES, true))     out(['success' => false, 'message' => 'Please select a valid class.'], 422);
        if (!in_array($subject, UT_SUBJECTS, true))  out(['success' => false, 'message' => 'Please select a valid subject.'], 422);
        if (!in_array($day, UT_DAYS, true))          out(['success' => false, 'message' => 'Please select a valid day.'], 422);
        if (!preg_match('/^\d{2}:\d{2}$/', $from) || !preg_match('/^\d{2}:\d{2}$/', $to)) {
            out(['success' => false, 'message' => 'Please enter the start and end time.'], 422);
        }
        if ($to <= $from) out(['success' => false, 'message' => 'End time must be after start time.'], 422);

        // Same class + subject can only appear once
        $chk = $pdo->prepare("SELECT id FROM unit_test_routine WHERE class_name = ? AND subject = ? AND id <> ?");
        $chk->execute([$class, $subject, $id]);
        if ($chk->fetch()) {
            out(['success' => false, 'message' => "$subject is already scheduled for Class $class. Edit that row instead."], 409);
        }

        if ($id > 0) {
            $st = $pdo->prepare("UPDATE unit_test_routine
                                 SET class_name = ?, subject = ?, test_day = ?, time_from = ?, time_to = ?
                                 WHERE id = ?");
            $st->execute([$class, $subject, $day, $from, $to, $id]);
            out(['success' => true, 'message' => 'Routine updated.']);
        }

        $st = $pdo->prepare("INSERT INTO unit_test_routine (class_name, subject, test_day, time_from, time_to)
                             VALUES (?, ?, ?, ?, ?)");
        $st->execute([$class, $subject, $day, $from, $to]);
        out(['success' => true, 'message' => 'Routine saved.']);
    }

    /* ---------- DELETE ---------- */
    if ($action === 'delete') {
        $ids = array_filter(array_map('intval', (array) ($_POST['ids'] ?? [])));

        if (!$ids) out(['success' => false, 'message' => 'Nothing selected.'], 422);

        $marks = implode(',', array_fill(0, count($ids), '?'));
        $st    = $pdo->prepare("DELETE FROM unit_test_routine WHERE id IN ($marks)");
        $st->execute(array_values($ids));

        out(['success' => true, 'message' => 'Deleted.']);
    }

    out(['success' => false, 'message' => 'Unknown action.'], 400);

} catch (Throwable $e) {
    out(['success' => false, 'message' => 'Server error. Check the database settings in unittest_db.php.'], 500);
}
