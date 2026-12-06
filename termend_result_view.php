<?php
// Public "Show Screen" page for the Academic Performance Grade Card.
// A parent must enter Class + Roll No. so that all students' results are not shown to everyone.
require_once 'termend_db.php';
header('Content-Type: text/html; charset=utf-8');

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function n($v) { return ($v === "" || $v === null) ? "-" : h($v); }

// Academic Performance scale (same as the school's grade chart)
$GRADE_SCALE = [
    ["A+", "Outstanding", "90% - 100%"],
    ["A",  "Excellent",   "75% - 89%"],
    ["B",  "Very Good",   "56% - 74%"],
    ["C",  "Good",        "35% - 55%"],
    ["D",  "Average",     "Below 35%"],
];

// Returns [grade, remark] for a percentage
function gradeOf($pct) {
    $p = (float)$pct;
    if ($p >= 90) { return ["A+", "Outstanding"]; }
    if ($p >= 75) { return ["A",  "Excellent"]; }
    if ($p >= 56) { return ["B",  "Very Good"]; }
    if ($p >= 35) { return ["C",  "Good"]; }
    return ["D", "Average"];
}

$classes  = ["Play","Nursery","LKG","UKG","I","II","III","IV","V","VI","VII","VIII"];
$subjects = ["English","Hindi","Mathematics","Science","S.St.","Computer","G.K."];

$fClass = trim($_GET['class_name'] ?? '');
$fRoll  = trim($_GET['roll_no'] ?? '');
$searched = ($fClass !== '' && $fRoll !== '');
$cards = [];

if ($searched) {
    $st = $conn->prepare("SELECT * FROM termend_result WHERE class_name = ? AND roll_no = ?
                          ORDER BY session_from DESC");
    $st->bind_param("ss", $fClass, $fRoll);
    $st->execute();
    $res = $st->get_result();
    while ($r = $res->fetch_assoc()) {
        $r['marks']        = json_decode($r['marks'], true) ?: [];
        $r['cocurricular'] = json_decode($r['cocurricular'], true) ?: [];
        $r['personality']  = json_decode($r['personality'], true) ?: [];
        $cards[] = $r;
    }
}

// ---- CSV download: ?class_name=IV&roll_no=12&download=csv ----
if (($_GET['download'] ?? '') === 'csv' && $cards) {
    $safe = function ($v) { $v = (string)$v; return preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v; };
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="grade_card_' . preg_replace('/[^A-Za-z0-9_-]/', '', $fClass . '_' . $fRoll) . '.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");   // so Excel reads UTF-8
    foreach ($cards as $r) {
        fputcsv($o, ["Session", "20{$r['session_from']}-20{$r['session_to']}"]);
        fputcsv($o, ["Name", $safe($r['student_name'])]);
        fputcsv($o, ["Class", $safe($r['class_name'])]);
        fputcsv($o, ["Roll No.", $safe($r['roll_no'])]);
        fputcsv($o, ["Father's Name", $safe($r['father_name'])]);
        fputcsv($o, []);
        fputcsv($o, ["Subject", "1st UT (20)", "1st Term (80)", "Term-I Total", "2nd UT (20)", "2nd Term (80)", "Term-II Total"]);
        foreach ($subjects as $s) {
            $m = $r['marks'][$s] ?? [];
            $a = $m['ut1'] ?? ""; $b = $m['t1'] ?? ""; $c = $m['ut2'] ?? ""; $d = $m['t2'] ?? "";
            fputcsv($o, [$s, $a, $b, ($a === "" && $b === "") ? "" : (float)$a + (float)$b,
                            $c, $d, ($c === "" && $d === "") ? "" : (float)$c + (float)$d]);
        }
        $g1 = gradeOf($r['pct_t1']); $g2 = gradeOf($r['pct_t2']);
        fputcsv($o, []);
        fputcsv($o, ["Term-I Total", $r['total_t1'] + 0, "Percent", $r['pct_t1'] + 0, "Grade", $g1[0]]);
        fputcsv($o, ["Term-II Total", $r['total_t2'] + 0, "Percent", $r['pct_t2'] + 0, "Grade", $g2[0]]);
        fputcsv($o, ["Attendance", "{$r['total_attendance']} / {$r['working_days']}"]);
        fputcsv($o, ["Promoted to Class", $safe($r['promoted_class'])]);
        fputcsv($o, []);
    }
    fclose($o);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Academic Performance Grade Card | St. Patrick Academy School Patna-1</title>
<link rel="stylesheet" href="css/style.css">
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
    .school-header { background: #0342A3; color: #fff; padding: 12px 20px; }
    .school-header h1 { margin: 0; font-size: 24px; }

    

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


    .wrap { max-width: 950px; margin: 25px auto; padding: 0 15px; }
    h2 { text-align: center; color: #003366; }
    .filters { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 20px; }
    .filters select, .filters input, .filters button, .filters a { padding: 10px 14px; border-radius: 6px; border: 1px solid #ccc; font-size: 15px; }
    .filters button { background: #2563eb; color: #fff; border: none; cursor: pointer; }
    .filters a { background: #6b7280; color: #fff; text-decoration: none; border: none; }
    .card { background: #fff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,.12); padding: 25px; margin-bottom: 25px; }
    .card h3 { color: #1e3a8a; margin: 22px 0 10px; }
    .info { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 20px; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #2563eb; color: #fff; padding: 10px; text-align: center; font-size: 14px; }
    td { padding: 9px; border-bottom: 1px solid #ddd; text-align: center; }
    td:first-child { text-align: left; }
    .summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; margin-top: 12px; }
    .summary div { background: #f1f5f9; padding: 10px; border-radius: 6px; font-weight: 700; }
    .summary small { display: block; font-weight: 400; color: #555; }
    .summary .grade-box { background: #e0eaff; color: #1e3a8a; font-size: 18px; }
    .summary .grade-box span { font-size: 13px; font-weight: 400; }
    .scale-table th { background: #1e3a8a; }
    .scale-table tr.scale-hit td { background: #dcfce7; font-weight: 700; }
    .remarks { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .remarks div { background: #f8fafc; padding: 12px; border-radius: 6px; min-height: 60px; }
    .promo { margin-top: 20px; font-weight: 700; color: #16a34a; text-align: center; font-size: 18px; }
    .empty { background: #fff; padding: 30px; text-align: center; border-radius: 12px; color: #6b7280; }
    .table-wrap { overflow-x: auto; }
    .print-btn { display: block; margin: 15px auto 0; padding: 10px 20px; background: #16a34a; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
    .actions { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-top: 18px; }
    .actions .print-btn { display: inline-block; margin: 0; font-size: 14px; text-decoration: none; }
    .actions .btn-csv { background: #2563eb; }
    .actions .btn-pdf { background: #dc2626; }
    @media (max-width: 600px) { .info, .remarks { grid-template-columns: 1fr; } }
    @media print { .school-header, .filters, .print-btn, .actions { display: none; } body { background: #fff; } .card { box-shadow: none; } }
</style>
</head>
<body>

<!--<div class="school-header"><h1>St. Patrick Academy School, Patna-1</h1></div>-->


  <div class="school-header">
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
                <li><a href="termend_routine_view.php">Exam Routine</a></li>
                <li><a href="termend_result_view.php">Exam Grade Card</a></li>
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
    <h2>Academic Performance Grade Card</h2>

    <form method="get" class="filters">
        <select name="class_name" required>
            <option value="">Select Class</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= h($c) ?>" <?= $c === $fClass ? 'selected' : '' ?>><?= h($c) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="roll_no" placeholder="Roll No." value="<?= h($fRoll) ?>" required>
        <button type="submit">Show Result</button>
        <a href="termend_result_view.php">Reset</a>
    </form>

    <?php if (!$searched): ?>
        <div class="empty">Select the class and enter the roll number to see the grade card.</div>
    <?php elseif (!$cards): ?>
        <div class="empty">No result found for Class <?= h($fClass) ?>, Roll No. <?= h($fRoll) ?>.</div>
    <?php endif; ?>

    <?php foreach ($cards as $r): ?>
    <div class="card">
        <div class="info">
            <div><strong>Session:</strong> 20<?= h($r['session_from']) ?>-20<?= h($r['session_to']) ?></div>
            <div><strong>Class:</strong> <?= h($r['class_name']) ?></div>
            <div><strong>Name:</strong> <?= h($r['student_name']) ?></div>
            <div><strong>Roll No.:</strong> <?= h($r['roll_no']) ?></div>
            <div><strong>Father's Name:</strong> <?= h($r['father_name']) ?></div>
        </div>

        <h3>1. Scholastic Areas</h3>
        <div class="table-wrap">
        <table>
            <thead>
                <tr><th rowspan="2" style="text-align:left">Subject</th><th colspan="3">Term-I</th><th colspan="3">Term-II</th></tr>
                <tr><th>UT (20)</th><th>Term (80)</th><th>Total (100)</th><th>UT (20)</th><th>Term (80)</th><th>Total (100)</th></tr>
            </thead>
            <tbody>
            <?php foreach ($subjects as $s):
                $m = $r['marks'][$s] ?? [];
                $a = $m['ut1'] ?? ""; $b = $m['t1'] ?? ""; $c = $m['ut2'] ?? ""; $d = $m['t2'] ?? "";
                $tot1 = ($a === "" && $b === "") ? "" : (float)$a + (float)$b;
                $tot2 = ($c === "" && $d === "") ? "" : (float)$c + (float)$d; ?>
                <tr>
                    <td><strong><?= h($s) ?></strong></td>
                    <td><?= n($a) ?></td><td><?= n($b) ?></td><td><?= n($tot1) ?></td>
                    <td><?= n($c) ?></td><td><?= n($d) ?></td><td><?= n($tot2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <?php $g1 = gradeOf($r['pct_t1']); $g2 = gradeOf($r['pct_t2']); ?>
        <div class="summary">
            <div><small>Total Term-I</small><?= h($r['total_t1'] + 0) ?></div>
            <div><small>Term-I Percent</small><?= h($r['pct_t1'] + 0) ?> %</div>
            <div class="grade-box"><small>Term-I Grade</small><?= h($g1[0]) ?> <span>(<?= h($g1[1]) ?>)</span></div>
            <div><small>Total Term-II</small><?= h($r['total_t2'] + 0) ?></div>
            <div><small>Term-II Percent</small><?= h($r['pct_t2'] + 0) ?> %</div>
            <div class="grade-box"><small>Term-II Grade</small><?= h($g2[0]) ?> <span>(<?= h($g2[1]) ?>)</span></div>
        </div>

        <h3>Academic Performance</h3>
        <div class="table-wrap">
        <table class="scale-table">
            <thead><tr><th>Grade</th><th>Remark</th><th>Percentage</th></tr></thead>
            <tbody>
            <?php foreach ($GRADE_SCALE as $row):
                $mine = ($row[0] === $g1[0] || $row[0] === $g2[0]); ?>
                <tr class="<?= $mine ? 'scale-hit' : '' ?>">
                    <td><strong><?= h($row[0]) ?></strong></td>
                    <td><?= h($row[1]) ?></td>
                    <td><?= h($row[2]) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <h3>2. Co-Curricular Activities</h3>
        <div class="table-wrap">
        <table>
            <thead><tr><th style="text-align:left">Activity</th><th>Term-I</th><th>Term-II</th></tr></thead>
            <tbody>
            <?php foreach ($r['cocurricular'] as $name => $g): ?>
                <tr><td><?= h($name) ?></td><td><?= n($g['t1'] ?? "") ?></td><td><?= n($g['t2'] ?? "") ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <h3>3. Attendance</h3>
        <p><?= h($r['total_attendance']) ?> / <?= h($r['working_days']) ?> days</p>

        <h3>4. Personality Development</h3>
        <div class="table-wrap">
        <table>
            <thead><tr><th>SL.</th><th style="text-align:left">Personality and Social Traits</th><th>Term-I</th><th>Term-II</th></tr></thead>
            <tbody>
            <?php $i = 1; foreach ($r['personality'] as $name => $g): ?>
                <tr><td><?= $i++ ?></td><td style="text-align:left"><?= h($name) ?></td><td><?= n($g['t1'] ?? "") ?></td><td><?= n($g['t2'] ?? "") ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <h3>5. Remarks</h3>
        <div class="remarks">
            <div><strong>Term-I</strong><br><?= nl2br(h($r['remark_t1'])) ?></div>
            <div><strong>Term-II</strong><br><?= nl2br(h($r['remark_t2'])) ?></div>
        </div>

        <?php if ($r['promoted_class'] !== ''): ?>
            <div class="promo">Congratulations! You are in Class <?= h($r['promoted_class']) ?></div>
        <?php endif; ?>

        <div class="actions">
            <a class="print-btn btn-csv" href="?class_name=<?= urlencode($r['class_name']) ?>&amp;roll_no=<?= urlencode($r['roll_no']) ?>&amp;download=csv">Download CSV</a>
            <button type="button" class="print-btn btn-pdf" onclick="downloadPdf(this)">Download PDF</button>
            <button type="button" class="print-btn" onclick="window.print()">Print Grade Card</button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
// Download the clicked grade card as PDF (falls back to the print dialog if the library could not load)
function downloadPdf(btn) {
    var card = btn.closest(".card");
    if (typeof html2pdf === "undefined") { window.print(); return; }
    var bar = card.querySelector(".actions");
    bar.style.display = "none";
    var name = "grade_card_<?= preg_replace('/[^A-Za-z0-9_-]/', '', $fClass . '_' . $fRoll) ?>.pdf";
    html2pdf().set({
        margin: 8, filename: name,
        image: { type: "jpeg", quality: 0.95 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: "mm", format: "a4", orientation: "portrait" }
    }).from(card).save().then(function () { bar.style.display = ""; })
      .catch(function () { bar.style.display = ""; window.print(); });
}
</script>
</body>
</html>
