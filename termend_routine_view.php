<?php
// Public "Show Screen" page for the Term End Routine
require_once 'termend_db.php';
header('Content-Type: text/html; charset=utf-8');

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$classes = ["Play","Nursery","LKG","UKG","I","II","III","IV","V","VI","VII","VIII"];
$terms   = ["Term I", "Term II"];

$fClass = trim($_GET['class_name'] ?? '');
$fTerm  = trim($_GET['term'] ?? '');

$sql = "SELECT * FROM termend_routine WHERE 1=1";
$types = ""; $args = [];
if ($fClass !== '') { $sql .= " AND class_name = ?"; $types .= "s"; $args[] = $fClass; }
if ($fTerm  !== '') { $sql .= " AND term = ?";       $types .= "s"; $args[] = $fTerm; }
$sql .= " ORDER BY session_from DESC, term,
          FIELD(class_name,'Play','Nursery','LKG','UKG','I','II','III','IV','V','VI','VII','VIII'),
          exam_date, time_from";

$st = $conn->prepare($sql);
if ($types !== '') { $st->bind_param($types, ...$args); }
$st->execute();
$res = $st->get_result();

// Group: session / term / class
$groups = [];
while ($r = $res->fetch_assoc()) {
    $key = "Session 20{$r['session_from']}-20{$r['session_to']}  |  {$r['term']}  |  Class {$r['class_name']}";
    $groups[$key][] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Term End Routine | St. Patrick Academy School Patna-1</title>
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


    .wrap { max-width: 1000px; margin: 25px auto; padding: 0 15px; }
    h2 { text-align: center; color: #003366; }
    .filters { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 20px; }
    .filters select, .filters button, .filters a { padding: 10px 14px; border-radius: 6px; border: 1px solid #ccc; font-size: 15px; }
    .filters button { background: #2563eb; color: #fff; border: none; cursor: pointer; }
    .filters a { background: #6b7280; color: #fff; text-decoration: none; border: none; }
    .card { background: #fff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,.12); margin-bottom: 25px; overflow: hidden; }
    .card h3 { margin: 0; padding: 14px 18px; background: maroon; color: #fff; font-size: 17px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #2563eb; color: #fff; text-align: left; padding: 12px; }
    td { padding: 12px; border-bottom: 1px solid #ddd; }
    .empty { background: #fff; padding: 30px; text-align: center; border-radius: 12px; color: #6b7280; }
    .table-wrap { overflow-x: auto; }
</style>
</head>
<body>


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
    <h2>Term End Examination Routine</h2>

    <form method="get" class="filters">
        <select name="term">
            <option value="">All Terms</option>
            <?php foreach ($terms as $t): ?>
                <option value="<?= h($t) ?>" <?= $t === $fTerm ? 'selected' : '' ?>><?= h($t) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="class_name">
            <option value="">All Classes</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= h($c) ?>" <?= $c === $fClass ? 'selected' : '' ?>><?= h($c) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Show</button>
        <a href="termend_routine_view.php">Reset</a>
    </form>

    <?php if (!$groups): ?>
        <div class="empty">No routine available.</div>
    <?php endif; ?>

    <?php foreach ($groups as $title => $rows): ?>
        <div class="card">
            <h3><?= h($title) ?></h3>
            <div class="table-wrap">
            <table>
                <thead><tr><th>Subject</th><th>Date</th><th>Day</th><th>Time</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r):
                    $ts = strtotime($r['exam_date']); ?>
                    <tr>
                        <td><?= h($r['subject']) ?></td>
                        <td><?= date('d-m-Y', $ts) ?></td>
                        <td><?= date('l', $ts) ?></td>
                        <td><?= date('h:i A', strtotime($r['time_from'])) ?> - <?= date('h:i A', strtotime($r['time_to'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
