<?php
/* sph_db.php - shared connection for Staff + Health & Hygiene.
   Use the SAME host/user/password/database as your unittest_db.php */
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'school_db';      // <-- change to your database name

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}
$conn->set_charset('utf8mb4');

/* ---- Staff table ---- */
$conn->query("CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    qualification VARCHAR(150) DEFAULT '',
    subject VARCHAR(100) DEFAULT '',
    experience VARCHAR(30) DEFAULT '',
    phone VARCHAR(20) DEFAULT '',
    photo VARCHAR(255) DEFAULT '',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4");

/* ---- Health & Hygiene table (seeded once with your current 6 rows) ---- */

$existed = $conn->query("SHOW TABLES LIKE 'health_hygiene'")->num_rows > 0;
$conn->query("CREATE TABLE IF NOT EXISTS health_hygiene (
    id INT AUTO_INCREMENT PRIMARY KEY,
    icon VARCHAR(20) DEFAULT '',
    facility VARCHAR(100) NOT NULL,
    status VARCHAR(3) NOT NULL DEFAULT 'YES',
    number VARCHAR(60) DEFAULT '',
    description VARCHAR(255) DEFAULT '',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4");

if (!$existed) {
    $seed = [
        ['🚰', 'Drinking Water',  'YES', '6 Water Points', 'Clean RO purified drinking water available for students.'],
        ['🚻', 'Clean Restrooms', 'YES', '8 Restrooms',    'Separate clean toilets available for boys and girls.'],
        ['🏥', 'Medical Room',    'YES', '1 Room',         'First aid and basic medical facilities available.'],
        ['🧼', 'Hand Wash Area',  'YES', '7 Points',       'Hand washing facility available near classrooms.'],
        ['🧹', 'Clean Campus',    'YES', 'Daily',          'Regular cleaning and hygiene maintenance.'],
        ['🩺', 'Health Checkup',  'YES', 'Yearly',         'Regular student health check-up programme.'],
    ];
    $st = $conn->prepare("INSERT INTO health_hygiene (icon,facility,status,number,description,sort_order) VALUES (?,?,?,?,?,?)");
    foreach ($seed as $i => $s) {
        $n = $i + 1;
        $st->bind_param('sssssi', $s[0], $s[1], $s[2], $s[3], $s[4], $n);
        $st->execute();
    }
}
