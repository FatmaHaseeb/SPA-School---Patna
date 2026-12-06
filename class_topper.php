<?php
require "class_topper_db.php";
header("Content-Type: application/json; charset=utf-8");

const UPLOAD_DIR = __DIR__ . "/uploads/toppers/";
const UPLOAD_URL = "uploads/toppers/";
const MAX_SIZE   = 2 * 1024 * 1024; // 2 MB

function out($ok, $msg = "", $extra = []) {
    echo json_encode(array_merge(["success" => $ok, "message" => $msg], $extra));
    exit;
}

/* ---------- LIST ---------- */
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $rows = [];
    $res = $conn->query("SELECT * FROM class_toppers ORDER BY session_from DESC,
        FIELD(class_name,'Play','Nursery','LKG','UKG','I','II','III','IV','V','VI','VII','VIII')");
    while ($r = $res->fetch_assoc()) {
        $r["id"] = (int)$r["id"];
        $r["photo_url"] = UPLOAD_URL . $r["photo"];
        $rows[] = $r;
    }
    out(true, "", ["toppers" => $rows]);
}

$action = $_POST["action"] ?? "";

/* ---------- SAVE (insert / update) ---------- */
if ($action === "save") {
    $id   = (int)($_POST["id"] ?? 0);
    $s1   = trim($_POST["session_from"] ?? "");
    $s2   = trim($_POST["session_to"] ?? "");
    $cls  = trim($_POST["class_name"] ?? "");
    $roll = trim($_POST["roll_no"] ?? "");
    $name = trim($_POST["student_name"] ?? "");
    $pct  = ($_POST["percentage"] ?? "") === "" ? null : (float)$_POST["percentage"];

    if ($s1 === "" || $s2 === "" || $cls === "" || $roll === "" || $name === "") {
        out(false, "Please fill all required fields.");
    }

    // ----- photo -----
    $newPhoto = null;
    if (!empty($_FILES["photo"]["name"])) {
        $f = $_FILES["photo"];
        if ($f["error"] !== UPLOAD_ERR_OK)  out(false, "Photo upload failed.");
        if ($f["size"] > MAX_SIZE)          out(false, "Photo must be under 2 MB.");

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]);
        $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
        if (!isset($allowed[$mime])) out(false, "Only JPG, PNG or WEBP images are allowed.");

        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        $newPhoto = bin2hex(random_bytes(12)) . "." . $allowed[$mime];
        if (!move_uploaded_file($f["tmp_name"], UPLOAD_DIR . $newPhoto)) {
            out(false, "Could not save the photo.");
        }
    }

    try {
        if ($id > 0) {
            $old = $conn->prepare("SELECT photo FROM class_toppers WHERE id=?");
            $old->bind_param("i", $id);
            $old->execute();
            $oldRow = $old->get_result()->fetch_assoc();
            if (!$oldRow) out(false, "Record not found.");

            $photo = $newPhoto ?? $oldRow["photo"];
            $st = $conn->prepare("UPDATE class_toppers SET session_from=?, session_to=?, class_name=?,
                roll_no=?, student_name=?, percentage=?, photo=? WHERE id=?");
            $st->bind_param("sssssdsi", $s1, $s2, $cls, $roll, $name, $pct, $photo, $id);
            $st->execute();

            if ($newPhoto) @unlink(UPLOAD_DIR . $oldRow["photo"]);
            out(true, "Topper updated successfully.");
        }

        if (!$newPhoto) out(false, "Please choose a photo.");

        $st = $conn->prepare("INSERT INTO class_toppers
            (session_from, session_to, class_name, roll_no, student_name, percentage, photo)
            VALUES (?,?,?,?,?,?,?)");
        $st->bind_param("sssssds", $s1, $s2, $cls, $roll, $name, $pct, $newPhoto);
        $st->execute();
        out(true, "Topper added successfully.");

    } catch (mysqli_sql_exception $e) {
        if ($newPhoto) @unlink(UPLOAD_DIR . $newPhoto);
        out(false, $e->getCode() == 1062
            ? "A topper for this class and session already exists."
            : "Database error.");
    }
}

/* ---------- DELETE ---------- */
if ($action === "delete") {
    $ids = array_filter(array_map("intval", $_POST["ids"] ?? []));
    if (!$ids) out(false, "Nothing selected.");

    $in = implode(",", array_fill(0, count($ids), "?"));
    $types = str_repeat("i", count($ids));

    $st = $conn->prepare("SELECT photo FROM class_toppers WHERE id IN ($in)");
    $st->bind_param($types, ...$ids);
    $st->execute();
    $photos = array_column($st->get_result()->fetch_all(MYSQLI_ASSOC), "photo");

    $st = $conn->prepare("DELETE FROM class_toppers WHERE id IN ($in)");
    $st->bind_param($types, ...$ids);
    $st->execute();

    foreach ($photos as $p) @unlink(UPLOAD_DIR . $p);
    out(true, "Deleted.");
}

out(false, "Invalid request.");