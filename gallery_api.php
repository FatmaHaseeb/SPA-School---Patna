<?php
/* =====================================================================
   gallery_api.php  –  Photos + Videos for gallery.html / video.html
   GET  ?type=photos|videos&format=json            -> list
   POST action=save    type=photos|videos          -> add / edit (multipart)
   POST action=delete  type=photos|videos ids[]    -> delete (rows + files)
   Tables are created automatically on first run.
   ===================================================================== */
error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

/* ---- 1. DATABASE SETTINGS: make these the same as in unittest_db.php ---- */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'school_db');          // <-- change to your database name

/* ---- 2. Upload folders and limits ---- */
define('IMG_DIR', __DIR__ . '/images/gallery/');
define('IMG_URL', 'images/gallery/');
define('VID_DIR', __DIR__ . '/videos/gallery/');
define('VID_URL', 'videos/gallery/');
define('IMG_MAX', 5 * 1024 * 1024);     // 5 MB per photo
define('VID_MAX', 150 * 1024 * 1024);   // 150 MB per video
// NOTE: for big videos also raise upload_max_filesize and post_max_size in php.ini

$CATEGORIES = ['sports', 'annual', 'independence', 'other'];

function out($arr, $code = 200) {
    http_response_code($code);
    echo json_encode($arr, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery_photos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL DEFAULT '',
        file_name VARCHAR(255) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery_videos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        category VARCHAR(30) NOT NULL DEFAULT 'other',
        file_name VARCHAR(255) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

} catch (Throwable $e) {
    out(['success' => false, 'message' => 'Database connection failed. Check DB_NAME / user / password at the top of gallery_api.php.'], 500);
}

/* ---------------- helpers ---------------- */
function table_for($type) { return $type === 'videos' ? 'gallery_videos' : 'gallery_photos'; }
function dir_for($type)   { return $type === 'videos' ? VID_DIR : IMG_DIR; }
function url_for($type)   { return $type === 'videos' ? VID_URL : IMG_URL; }

function files_list($key) {
    if (empty($_FILES[$key])) { return []; }
    $f = $_FILES[$key];
    $list = [];
    if (is_array($f['name'])) {
        foreach ($f['name'] as $i => $n) {
            if ($f['error'][$i] === UPLOAD_ERR_NO_FILE) { continue; }
            $list[] = ['name' => $n, 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
        }
    } elseif ($f['error'] !== UPLOAD_ERR_NO_FILE) {
        $list[] = $f;
    }
    return $list;
}

function store_file(array $f, $type) {
    $isVideo = ($type === 'videos');
    $allowed = $isVideo
        ? ['mp4' => ['video/mp4', 'video/x-m4v'], 'webm' => ['video/webm']]
        : ['jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'webp' => ['image/webp']];
    $max = $isVideo ? VID_MAX : IMG_MAX;

    if ($f['error'] !== UPLOAD_ERR_OK) {
        if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException($f['name'] . ': larger than the server upload limit (check upload_max_filesize / post_max_size in php.ini).');
        }
        throw new RuntimeException($f['name'] . ': upload failed (code ' . $f['error'] . ').');
    }
    if ($f['size'] > $max) {
        throw new RuntimeException($f['name'] . ': too large (max ' . round($max / 1048576) . ' MB).');
    }
    $ext  = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($allowed[$ext]) || !in_array($mime, $allowed[$ext], true)) {
        throw new RuntimeException($f['name'] . ': unsupported file type.');
    }
    $dir = dir_for($type);
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new RuntimeException('Cannot create upload folder.');
    }
    $name = ($isVideo ? 'vid_' : 'img_') . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . $name)) {
        throw new RuntimeException($f['name'] . ': could not save file.');
    }
    return $name;
}

function remove_file($type, $name) {
    $p = dir_for($type) . basename((string)$name);
    if ($name !== '' && is_file($p)) { @unlink($p); }
}

/* ---------------- LIST (public + admin) ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $type = ($_GET['type'] ?? '') === 'videos' ? 'videos' : 'photos';
    $rows = $pdo->query('SELECT * FROM ' . table_for($type) . ' ORDER BY id DESC')->fetchAll();
    $items = array_map(function ($r) use ($type) {
        return [
            'id'       => (int)$r['id'],
            'title'    => $r['title'],
            'category' => $r['category'] ?? '',
            'file_name'=> $r['file_name'],
            'url'      => url_for($type) . rawurlencode($r['file_name']),
            'date'     => date('d M Y', strtotime($r['created_at'])),
        ];
    }, $rows);
    out(['success' => true, 'items' => $items]);
}

/* ---------------- WRITE (admin) ----------------
   TODO: when you enable the admin login, add a session check here. */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { out(['success' => false, 'message' => 'Invalid request.'], 405); }

if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    out(['success' => false, 'message' => 'Upload is bigger than post_max_size in php.ini. Upload fewer/smaller files or raise the limit.']);
}

$type   = ($_POST['type'] ?? '') === 'videos' ? 'videos' : 'photos';
$action = $_POST['action'] ?? '';
$table  = table_for($type);

try {
    /* ---- DELETE ---- */
    if ($action === 'delete') {
        $ids = array_values(array_filter(array_map('intval', $_POST['ids'] ?? [])));
        if (!$ids) { out(['success' => false, 'message' => 'Nothing selected.']); }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $st = $pdo->prepare("SELECT file_name FROM $table WHERE id IN ($in)");
        $st->execute($ids);
        foreach ($st->fetchAll() as $r) { remove_file($type, $r['file_name']); }
        $pdo->prepare("DELETE FROM $table WHERE id IN ($in)")->execute($ids);
        out(['success' => true, 'message' => 'Deleted.']);
    }

    /* ---- SAVE ---- */
    if ($action === 'save') {
        $id    = (int)($_POST['id'] ?? 0);
        $title = trim(mb_substr($_POST['title'] ?? '', 0, 150));

        if ($type === 'videos') {
            if ($title === '') { out(['success' => false, 'message' => 'Please enter a video title.']); }
            $cat = in_array($_POST['category'] ?? '', $CATEGORIES, true) ? $_POST['category'] : 'other';
            $files = files_list('video');

            if ($id) {
                $st = $pdo->prepare('SELECT file_name FROM gallery_videos WHERE id=?');
                $st->execute([$id]);
                $old = $st->fetchColumn();
                if ($old === false) { out(['success' => false, 'message' => 'Video not found.']); }
                $file = $old;
                if ($files) { $file = store_file($files[0], 'videos'); remove_file('videos', $old); }
                $pdo->prepare('UPDATE gallery_videos SET title=?, category=?, file_name=? WHERE id=?')->execute([$title, $cat, $file, $id]);
                out(['success' => true, 'message' => 'Video updated.']);
            }
            if (!$files) { out(['success' => false, 'message' => 'Please choose a video file.']); }
            $file = store_file($files[0], 'videos');
            $pdo->prepare('INSERT INTO gallery_videos (title, category, file_name) VALUES (?,?,?)')->execute([$title, $cat, $file]);
            out(['success' => true, 'message' => 'Video uploaded.']);
        }

        /* photos */
        $files = files_list('photos');
        if ($id) {
            $st = $pdo->prepare('SELECT file_name FROM gallery_photos WHERE id=?');
            $st->execute([$id]);
            $old = $st->fetchColumn();
            if ($old === false) { out(['success' => false, 'message' => 'Photo not found.']); }
            $file = $old;
            if ($files) { $file = store_file($files[0], 'photos'); remove_file('photos', $old); }
            $pdo->prepare('UPDATE gallery_photos SET title=?, file_name=? WHERE id=?')->execute([$title, $file, $id]);
            out(['success' => true, 'message' => 'Photo updated.']);
        }
        if (!$files) { out(['success' => false, 'message' => 'Please choose at least one photo.']); }

        $saved = 0; $errors = [];
        $ins = $pdo->prepare('INSERT INTO gallery_photos (title, file_name) VALUES (?,?)');
        foreach ($files as $f) {
            try { $ins->execute([$title, store_file($f, 'photos')]); $saved++; }
            catch (RuntimeException $e) { $errors[] = $e->getMessage(); }
        }
        $msg = $saved . ' photo(s) uploaded.' . ($errors ? ' Failed: ' . implode(' ', $errors) : '');
        out(['success' => $saved > 0, 'message' => $msg]);
    }

    out(['success' => false, 'message' => 'Unknown action.']);

} catch (RuntimeException $e) {
    out(['success' => false, 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    out(['success' => false, 'message' => 'Server error. Please try again.'], 500);
}