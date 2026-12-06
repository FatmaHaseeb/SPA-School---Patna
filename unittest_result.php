<?php
require_once "unittestresult_db.php";   // provides $conn (mysqli)

$SUBJECTS = ["English","Hindi","Mathematics","Science","S.St.","Computer","G.K."];
$CLASSES  = ["Play","Nursery","LKG","UKG","I","II","III","IV","V","VI","VII","VIII"];

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

function json_out($arr) {
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($arr);
    exit;
}

/* =====================================================================
   API PART (used by updateinfo.html)
   ===================================================================== */

// ---------- 1. LIST: unittest_result.php?format=json ----------
if (($_GET["format"] ?? "") === "json") {
    try {
        $rows = [];
        $q = $conn->query("SELECT * FROM unit_test_results ORDER BY id DESC");
        while ($r = $q->fetch_assoc()) {
            $r["id"]               = (int)$r["id"];
            $r["session_from"]     = (int)$r["session_from"];
            $r["session_to"]       = (int)$r["session_to"];
            $r["total_attendance"] = (int)$r["total_attendance"];
            $r["working_days"]     = (int)$r["working_days"];
            $r["marks"]            = json_decode($r["marks"], true) ?: new stdClass();
            $rows[] = $r;
        }
        json_out(["success" => true, "results" => $rows]);
    } catch (Throwable $e) {
        json_out(["success" => false, "message" => "Could not load results."]);
    }
}

// ---------- 2. SAVE / DELETE (POST) ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    // ----- SAVE (insert or update) -----
    if ($action === "save") {
        $id           = (int)($_POST["id"] ?? 0);
        $session_from = (int)($_POST["session_from"] ?? -1);
        $session_to   = (int)($_POST["session_to"] ?? -1);
        $student_name = trim($_POST["student_name"] ?? "");
        $class_name   = trim($_POST["class_name"] ?? "");
        $roll_no      = trim($_POST["roll_no"] ?? "");
        $father_name  = trim($_POST["father_name"] ?? "");
        $attendance   = (int)($_POST["total_attendance"] ?? 0);
        $working_days = (int)($_POST["working_days"] ?? 0);

        if ($student_name === "" || $class_name === "" || $roll_no === "" || $father_name === "") {
            json_out(["success" => false, "message" => "Please fill all required fields."]);
        }
        if ($session_from < 0 || $session_from > 99 || $session_to < 0 || $session_to > 99) {
            json_out(["success" => false, "message" => "Invalid session."]);
        }
        if ($attendance > $working_days) {
            json_out(["success" => false, "message" => "Attendance cannot be more than working days."]);
        }

        // Clean marks: each value must be empty or a number 0-20
        $raw   = json_decode($_POST["marks"] ?? "{}", true);
        $marks = [];
        foreach ($SUBJECTS as $s) {
            $t1 = $raw[$s]["t1"] ?? "";
            $t2 = $raw[$s]["t2"] ?? "";
            foreach (["t1" => &$t1, "t2" => &$t2] as &$v) {
                if ($v === "" || $v === null) { $v = ""; continue; }
                if (!is_numeric($v) || $v < 0 || $v > 20) {
                    json_out(["success" => false, "message" => "Marks for $s must be between 0 and 20."]);
                }
                $v = (float)$v;
            }
            unset($v);
            $marks[$s] = ["t1" => $t1, "t2" => $t2];
        }
        $marksJson = json_encode($marks);

        try {
            if ($id > 0) {
                $st = $conn->prepare("UPDATE unit_test_results SET
                        session_from=?, session_to=?, student_name=?, class_name=?,
                        roll_no=?, father_name=?, marks=?, total_attendance=?, working_days=?
                        WHERE id=?");
                $st->bind_param("iisssssiii", $session_from, $session_to, $student_name,
                    $class_name, $roll_no, $father_name, $marksJson, $attendance, $working_days, $id);
                $st->execute();
                json_out(["success" => true, "message" => "Result updated successfully."]);
            } else {
                $st = $conn->prepare("INSERT INTO unit_test_results
                        (session_from, session_to, student_name, class_name, roll_no,
                         father_name, marks, total_attendance, working_days)
                        VALUES (?,?,?,?,?,?,?,?,?)");
                $st->bind_param("iisssssii", $session_from, $session_to, $student_name,
                    $class_name, $roll_no, $father_name, $marksJson, $attendance, $working_days);
                $st->execute();
                json_out(["success" => true, "message" => "Result saved successfully."]);
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                json_out(["success" => false, "message" => "A result for this Class, Roll No. and Session already exists."]);
            }
            json_out(["success" => false, "message" => "Database error. Please try again."]);
        }
    }

    // ----- DELETE (one or many) -----
    if ($action === "delete") {
        $ids = array_values(array_filter(array_map("intval", $_POST["ids"] ?? [])));
        if (!$ids) {
            json_out(["success" => false, "message" => "Nothing selected."]);
        }
        try {
            $ph = implode(",", array_fill(0, count($ids), "?"));
            $st = $conn->prepare("DELETE FROM unit_test_results WHERE id IN ($ph)");
            $st->bind_param(str_repeat("i", count($ids)), ...$ids);
            $st->execute();
            json_out(["success" => true, "message" => "Deleted."]);
        } catch (Throwable $e) {
            json_out(["success" => false, "message" => "Could not delete."]);
        }
    }

    json_out(["success" => false, "message" => "Invalid request."]);
}

/* =====================================================================
   PUBLIC PART: student searches by Class + Roll No and prints report
   ===================================================================== */
$class    = trim($_GET["class_name"] ?? "");
$roll     = trim($_GET["roll_no"] ?? "");
$searched = ($class !== "" && $roll !== "");
$results  = [];

if ($searched) {
    $st = $conn->prepare("SELECT * FROM unit_test_results
                          WHERE class_name = ? AND roll_no = ?
                          ORDER BY session_from DESC");
    $st->bind_param("ss", $class, $roll);
    $st->execute();
    $q = $st->get_result();
    while ($r = $q->fetch_assoc()) {
        $r["marks"] = json_decode($r["marks"], true) ?: [];
        $results[] = $r;
    }
}

/* =====================================================================
   CSV DOWNLOAD: unittest_result.php?class_name=..&roll_no=..&download=csv
   (must run before any HTML is sent)
   ===================================================================== */
if ($searched && $results && ($_GET["download"] ?? "") === "csv") {
    $safe = preg_replace('/[^A-Za-z0-9_-]/', '', $class . "_roll" . $roll);

    header("Content-Type: text/csv; charset=utf-8");
    header('Content-Disposition: attachment; filename="unit_test_result_class_' . $safe . '.csv"');

    $out = fopen("php://output", "w");
    fwrite($out, "\xEF\xBB\xBF");   // UTF-8 BOM so Excel reads it correctly

    $head = ["Session", "Name", "Class", "Roll No", "Father's Name"];
    foreach ($SUBJECTS as $s) { $head[] = "$s T1"; $head[] = "$s T2"; }
    array_push($head, "Grand Total", "Max Marks", "Percentage", "Attendance", "Working Days");
    fputcsv($out, $head, ",", '"', "");

    foreach ($results as $r) {
        $row = ["20{$r['session_from']}-20{$r['session_to']}",
                $r["student_name"], $r["class_name"], $r["roll_no"], $r["father_name"]];
        $sum = 0; $max = 0;
        foreach ($SUBJECTS as $s) {
            $m  = $r["marks"][$s] ?? [];
            $t1 = (isset($m["t1"]) && $m["t1"] !== "") ? (float)$m["t1"] : null;
            $t2 = (isset($m["t2"]) && $m["t2"] !== "") ? (float)$m["t2"] : null;
            if ($t1 !== null) { $sum += $t1; $max += 20; }
            if ($t2 !== null) { $sum += $t2; $max += 20; }
            $row[] = $t1 ?? "";
            $row[] = $t2 ?? "";
        }
        $row[] = $sum;
        $row[] = $max;
        $row[] = $max > 0 ? number_format($sum / $max * 100, 1) . "%" : "";
        $row[] = $r["total_attendance"];
        $row[] = $r["working_days"];
        fputcsv($out, $row, ",", '"', "");
    }
    fclose($out);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Unit Test Result | St. Patrick Academy School Patna-1</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; color: #222; }
.school-header { background: #0342A3; color: #fff; display: flex; align-items: center; padding: 10px 20px; }
.school-header img { height: 70px; margin-right: 20px; }
.school-header h1 { font-size: 26px; margin: 0; }


/* NAVBAR */
.navbar{
    background: maroon;
    position:relative;
    height:42px;              /* Fixed compact height */
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Main Menu */
.nav-menu{
    list-style:none;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0;
    padding:0;
}

.nav-menu li{
    position:relative;
}

.nav-menu li a{
    display:block;
    color:#fff;
    text-decoration:none;
    padding:10px 16px;        /* Reduced vertical padding */
    font-size:18px;           /* Larger text */
    font-weight:600;
    line-height:1.2;
    transition:0.3s;
}

.nav-menu li a:hover{
    background:#0066cc;
}

/* Dropdown */
.dropdown-content{
    display:none;
    position:absolute;
    top:100%;
    left:0;
    min-width:230px;
    background:#fff;
    list-style:none;
    padding:0;
    margin:0;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
    z-index:1000;
}

.dropdown-content li a{
    color:#333;
    padding:10px 15px;
    font-size:16px;
    font-weight:500;
    border-bottom:1px solid #eee;
}

.dropdown:hover .dropdown-content{
    display:block;
}

/* Hamburger */
.hamburger{
    display:none;
    flex-direction:column;
    cursor:pointer;
    position:absolute;
    right:20px;
}

.hamburger span{
    width:28px;
    height:3px;
    background:#fff;
    margin:3px;
}

/* Mobile */
@media(max-width:992px){

    .navbar{
        height:50px;
        justify-content:flex-end;
        padding:0 15px;
    }

    .hamburger{
        display:flex;
    }

    .nav-menu{
        display:none;
        flex-direction:column;
        width:100%;
        position:absolute;
        top:50px;
        left:0;
        background:#004080;
        z-index:999;
    }

    .nav-menu.active{
        display:flex;
    }

    .nav-menu li{
        width:100%;
    }

    .nav-menu li a{
        padding:12px 20px;
        font-size:17px;
        border-top:1px solid rgba(255,255,255,.1);
    }

    .dropdown-content{
        position:static;
        display:none;
        width:100%;
        background:#0055aa;
        box-shadow:none;
    }

    .dropdown-content li a{
        color:#fff;
        padding-left:40px;
        border:none;
    }

    .dropdown.active .dropdown-content{
        display:block;
    }
}
/*end of hamburger menu */


.wrap { max-width: 900px; margin: 25px auto; padding: 0 15px; }
.search-box, .card { background: #fff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,.12); padding: 25px; margin-bottom: 25px; }
.search-box h2 { text-align: center; color: #1e3a8a; margin-top: 0; }
.search-row { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
.search-row div { flex: 1; min-width: 160px; }
label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
select, input[type=text] { width: 100%; padding: 11px 12px; border: 1px solid #ccc; border-radius: 7px; font-size: 15px; }
.btn { border: 0; border-radius: 6px; color: #fff; padding: 11px 22px; font-size: 15px; cursor: pointer; text-decoration: none; display: inline-block; }
.btn:hover { opacity: .88; }
.btn-search { background: #2563eb; }
.btn-print  { background: #16a34a; }
.btn-pdf    { background: #dc2626; }
.btn-csv    { background: #7c3aed; }
.msg { text-align: center; color: #b91c1c; font-weight: 600; }
.card-head { text-align: center; border-bottom: 3px double #1e3a8a; padding-bottom: 12px; margin-bottom: 18px; }
.card-head h3 { margin: 0; color: #1e3a8a; font-size: 22px; }
.card-head p { margin: 4px 0 0; font-weight: 600; }
.info { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 25px; margin-bottom: 20px; }
.info span { color: #555; }
table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
th { background: #1e3a8a; color: #fff; padding: 10px; }
td { padding: 9px 10px; border: 1px solid #ccc; text-align: center; }
td:first-child, th:first-child { text-align: left; }
tfoot td { font-weight: 700; background: #eef3ff; }
.section { color: #1e3a8a; margin: 18px 0 8px; }
.sign { display: flex; justify-content: space-between; margin-top: 50px; font-size: 14px; }
.sign div { border-top: 1px solid #333; padding-top: 5px; min-width: 150px; text-align: center; }
.actions { text-align: center; margin-bottom: 25px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.card { page-break-inside: avoid; }
.card + .card { page-break-before: always; }
@media (max-width: 600px) { .info { grid-template-columns: 1fr; } .school-header h1 { font-size: 18px; } }
@media print {
    body { background: #fff; }
    .no-print { display: none !important; }
    .wrap { margin: 0; max-width: 100%; padding: 0; }
    .card { box-shadow: none; border: 1px solid #999; border-radius: 0; margin-bottom: 0; }
    th { background: #1e3a8a !important; color: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    tfoot td { background: #eef3ff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>
</head>
<body>

<div class="school-header no-print">
    <img src="images/original-logo.png" alt="School Logo">
    <h1>St. Patrick Academy School<br>Patna-1</h1>
</div>


<!-- NAVIGATION -->
<nav class="navbar">

    <!-- Hamburger -->
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <ul class="nav-menu" id="navMenu">

        <li><a href="index.html">Home</a></li>

        <!-- About Us -->
        <li class="dropdown">
            <a href="#">About Us ▾</a>
            <ul class="dropdown-content">
              <li><a href="aboutus.html">About School</a></li>
              <!--<li><a href="directorMsg.html">Director's Desk</a></li>-->
                <li><a href="principalMsg.html">Principal Message</a></li>
                <li><a href="staff.html">Staff Details</a></li>
                <li><a href="health-hygiene.html">Health & Hygiene</a></li>
            </ul>
        </li>
        <!--Academic-->
        <li class="dropdown">
            <a href="#">Academic ▾</a>
            <ul class="dropdown-content">
              <li><a href="academic.html">Academic System</a></li>
              <li><a href="curriculum.html">Curriculum</a></li>
            </ul>
          </li>

        <!--admission-->
        <li><a href="admission.html">Admission</a></li>

        <!-- Facilities -->
        <li class="dropdown">
            <a href="#">Activities ▾</a>
            <ul class="dropdown-content">
                <li><a href="art-craft.html">Art & Craft</a></li>
                <li><a href="computerlab.html">Computer</a></li>
                <li><a href="danceclass.html">Dance & Music</a></li>
                <li><a href="spslibrary.html">Library</a></li>
                <li><a href="sports.html">Sports</a></li>
                
            </ul>
        </li>

        <li class="dropdown">
            <a href="#">Notice Board ▾</a>
            <ul class="dropdown-content">
                <li><a href="noticeboard.php">Latest News</a></li>
                <li><a href="UnitTestRoutine.php">Unit Test Routine</a></li>
                <li><a href="unittest_result.php">Unit Test Result</a></li>
                <li><a href="termend_routine_view.php">Term End Exam Routine </a></li>
                <li><a href="termend_result_view.php">Term End Grade Card</a></li>
                <li><a href="class-topper.php">class Topper List</a></li>

            </ul>
        </li>


        <!-- Gallery -->
        <li class="dropdown">
            <a href="#">Gallery ▾</a>
            <ul class="dropdown-content">
                <li><a href="gallery.html">Photos</a></li>
                <li><a href="video.html">Videos</a></li>
            </ul>
        </li>

        <li><a href="contact.html">Contact</a></li>
        <li><a href="admin.html">Admin</a></li>

    </ul>

</nav>
<!--End of navigation-->

<div class="wrap">

    <div class="search-box no-print">
        <h2>Unit Test Result</h2>
        <form method="GET">
            <div class="search-row">
                <div>
                    <label for="class_name">Class</label>
                    <select name="class_name" id="class_name" required>
                        <option value="">Select class</option>
                        <?php foreach ($CLASSES as $c): ?>
                            <option value="<?= h($c) ?>" <?= $c === $class ? "selected" : "" ?>><?= h($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="roll_no">Roll No.</label>
                    <input type="text" name="roll_no" id="roll_no" value="<?= h($roll) ?>" required>
                </div>
                <button type="submit" class="btn btn-search">Search</button>
            </div>
        </form>
        <?php if ($searched && !$results): ?>
            <p class="msg">No result found for Class <?= h($class) ?>, Roll No. <?= h($roll) ?>.</p>
        <?php endif; ?>
    </div>

    <?php if ($results): ?>
        <div class="actions no-print">
            <button type="button" class="btn btn-print" onclick="window.print()">Print Report Card</button>
            <button type="button" class="btn btn-pdf" onclick="downloadPDF()">Download PDF</button>
            <a class="btn btn-csv"
               href="?class_name=<?= urlencode($class) ?>&amp;roll_no=<?= urlencode($roll) ?>&amp;download=csv">Download CSV</a>
        </div>

        <div id="reportArea">
        <?php foreach ($results as $r):
            $sumAll = 0; $maxAll = 0;
        ?>
        <div class="card">
            <div class="card-head">
                <h3>St. Patrick Academy School, Patna-1</h3>
                <p>Unit Test Report Card &bull; Session 20<?= h($r["session_from"]) ?> - 20<?= h($r["session_to"]) ?></p>
            </div>

            <div class="info">
                <div><span>Name of Student:</span> <b><?= h($r["student_name"]) ?></b></div>
                <div><span>Class:</span> <b><?= h($r["class_name"]) ?></b></div>
                <div><span>Father's Name:</span> <b><?= h($r["father_name"]) ?></b></div>
                <div><span>Roll No.:</span> <b><?= h($r["roll_no"]) ?></b></div>
            </div>

            <h4 class="section">1. SCHOLASTIC AREAS</h4>
            <table>
                <thead>
                    <tr><th>Subject</th><th>Term 1<br>1st Unit Test (20)</th><th>Term 2<br>2nd Unit Test (20)</th><th>Total (40)</th></tr>
                </thead>
                <tbody>
                <?php foreach ($SUBJECTS as $s):
                    $m  = $r["marks"][$s] ?? [];
                    $t1 = (isset($m["t1"]) && $m["t1"] !== "") ? (float)$m["t1"] : null;
                    $t2 = (isset($m["t2"]) && $m["t2"] !== "") ? (float)$m["t2"] : null;
                    $sub = ($t1 ?? 0) + ($t2 ?? 0);
                    if ($t1 !== null) { $maxAll += 20; }
                    if ($t2 !== null) { $maxAll += 20; }
                    $sumAll += $sub;
                ?>
                    <tr>
                        <td><?= h($s) ?></td>
                        <td><?= $t1 === null ? "-" : h($t1) ?></td>
                        <td><?= $t2 === null ? "-" : h($t2) ?></td>
                        <td><?= ($t1 === null && $t2 === null) ? "-" : h($sub) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Grand Total</td>
                        <td><?= h($sumAll) ?> / <?= h($maxAll) ?></td>
                    </tr>
                    <tr>
                        <td colspan="3">Percentage</td>
                        <td><?= $maxAll > 0 ? h(number_format($sumAll / $maxAll * 100, 1)) . "%" : "-" ?></td>
                    </tr>
                </tfoot>
            </table>

            <h4 class="section">2. ATTENDANCE</h4>
            <table>
                <thead><tr><th>Total Attendance</th><th>Total Working Days</th><th>Attendance %</th></tr></thead>
                <tbody>
                    <tr>
                        <td style="text-align:center"><?= h($r["total_attendance"]) ?></td>
                        <td><?= h($r["working_days"]) ?></td>
                        <td><?= $r["working_days"] > 0 ? h(number_format($r["total_attendance"] / $r["working_days"] * 100, 1)) . "%" : "-" ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="sign"><div>Class Teacher</div><div>Parent / Guardian</div><div>Principal</div></div>
        </div>
        <?php endforeach; ?>
        </div><!-- /reportArea -->
    <?php endif; ?>

</div>

<?php if ($results): ?>
<!-- For offline use, download this file and change the src to "html2pdf.bundle.min.js" -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF() {
    var el   = document.getElementById("reportArea");
    var name = "Unit_Test_Result_Class_<?= h(preg_replace('/[^A-Za-z0-9_-]/', '', $class)) ?>_Roll_<?= h(preg_replace('/[^A-Za-z0-9_-]/', '', $roll)) ?>.pdf";

    html2pdf().set({
        margin:      10,
        filename:    name,
        image:       { type: "jpeg", quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF:       { unit: "mm", format: "a4", orientation: "portrait" },
        pagebreak:   { mode: ["css"] }
    }).from(el).save();
}
</script>
<?php endif; ?>

</body>
</html>
