<?php
/* ============================================================
   unittest_db.php  -  shared by unittest.php and UnitTestRoutine.php
   Change the 4 DB values below to match your announcements.php
   ============================================================ */

define('DB_HOST', 'localhost');
define('DB_NAME', 'school_db');   // your real database name
define('DB_USER', 'root');        // your real user
define('DB_PASS', '');            // your real password

// Unit Test Subjects for Routine
const UT_SUBJECTS = ['English', 'Hindi', 'Mathematics', 'Science', 'S.St.', 'Computer', 'G.K.'];

// Classes: Play to VIII
const UT_CLASSES  = ['Play', 'Nursery', 'LKG', 'UKG', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];

const UT_DAYS     = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    return $pdo;
}

// "09:30:00" -> "09:30 AM"
function ut_time12(string $t): string
{
    return date('h:i A', strtotime($t));
}

// Order classes and days properly (Play first ... VIII last, Monday first)
function ut_order_sql(): string
{
    $c = "'" . implode("','", UT_CLASSES) . "'";
    $d = "'" . implode("','", UT_DAYS) . "'";

    return "ORDER BY FIELD(class_name, $c), FIELD(test_day, $d), time_from";
}
