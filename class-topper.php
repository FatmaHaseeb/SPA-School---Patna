<?php
require "class_topper_db.php";
header("Cache-Control: no-store");

$toppers = [];
$res = $conn->query("SELECT * FROM class_toppers ORDER BY session_from DESC,
    FIELD(class_name,'Play','Nursery','LKG','UKG','I','II','III','IV','V','VI','VII','VIII')");
if ($res) {
    $toppers = $res->fetch_all(MYSQLI_ASSOC);
}

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
<script src="script.js" defer></script>
<title>SPA School - Class Toppers</title>

<style>
/* GENERAL */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }

body { background: #f4f6f9; padding: 20px; }

/* HEADER */
.school-header { background-color: #0342A3; color: white; display: flex; align-items: center; padding: 10px 20px; }
.school-header img { height: 90px; width: 100px; margin-right: 20px; }
.school-header h1 { font-size: 28px; }

/* NAVBAR */
.navbar { background: maroon; position: relative; min-height: 42px; display: flex; justify-content: center; align-items: center; z-index: 1000; }
.nav-menu { list-style: none; display: flex; justify-content: center; align-items: center; }
.nav-menu li { position: relative; }
.nav-menu li a { display: block; color: white; text-decoration: none; padding: 10px 16px; font-size: 16px; font-weight: 600; }
.nav-menu li a:hover { background: #0066cc; }
.dropdown-content { display: none; position: absolute; top: 100%; left: 0; min-width: 230px; background: white; list-style: none; box-shadow: 0 5px 15px rgba(0,0,0,.15); z-index: 1000; }
.dropdown-content li a { color: #333; padding: 10px 15px; font-size: 15px; font-weight: 500; border-bottom: 1px solid #eee; }
.dropdown:hover .dropdown-content { display: block; }
.hamburger { display: none; flex-direction: column; cursor: pointer; position: absolute; right: 20px; padding: 5px; }
.hamburger span { width: 28px; height: 3px; background: white; margin: 3px; }

/* CLASS TOPPERS */
.staff-section { max-width: 1000px; margin: 20px auto; }
.staff-title { background: linear-gradient(45deg, #007bff, #00bcd4); color: white; text-align: center; padding: 12px; font-size: 24px; font-weight: bold; border-radius: 6px; margin-bottom: 15px; }
table { width: 100%; border-collapse: collapse; background: #fff; }
th { background: #007bff; color: white; padding: 12px; border: 1px solid #ddd; }
td { padding: 10px; border: 1px solid #ddd; text-align: center; }
tr:nth-child(even) { background: #f8f9fa; }
tr:hover { background: #e8f4ff; }
.topper-photo { width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 3px solid #007bff; }

/* FOOTER */
#footer { background: #00055A; color: white; padding: 20px 0; }
.footer-inner { width: 90%; margin: auto; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 15px; }
#footer p { font-size: 14px; }
#footer p a { color: #00bcd4; text-decoration: none; }
#footer ul { list-style: none; display: flex; flex-wrap: wrap; gap: 15px; }
#footer ul li a { color: #ccc; text-decoration: none; font-size: 14px; }
#footer ul li a:hover { color: white; }
.social { display: flex; align-items: center; gap: 10px; }
.social a { color: white; text-decoration: none; font-size: 13px; padding: 5px 10px; background: #444; border-radius: 3px; }

/* RESPONSIVE */
@media (max-width: 992px) {
    .navbar { min-height: 50px; justify-content: flex-end; padding: 0 15px; }
    .hamburger { display: flex; }
    .nav-menu { display: none; flex-direction: column; width: 100%; position: absolute; top: 50px; left: 0; background: #004080; z-index: 999; }
    .nav-menu.active { display: flex; }
    .nav-menu li { width: 100%; }
    .nav-menu li a { padding: 12px 20px; border-top: 1px solid rgba(255,255,255,.1); }
    .dropdown-content { position: static; display: none; width: 100%; background: #0055aa; box-shadow: none; }
    .dropdown-content li a { color: white; padding-left: 40px; }
    .dropdown.active .dropdown-content { display: block; }
}

@media (max-width: 768px) {
    body { padding: 10px; }
    .staff-section { overflow-x: auto; }
    table { min-width: 480px; font-size: 14px; }
    .topper-photo { width: 45px; height: 45px; }
    .school-header img { width: 60px; height: 60px; }
    .school-header h1 { font-size: 20px; }
    .staff-title { font-size: 20px; }
    .footer-inner { flex-direction: column; align-items: flex-start; }
}
</style>
</head>

<body>

<!-- SCHOOL HEADER -->
<div class="school-header">
    <img src="images/original-logo.png" alt="School Logo">
    <h1>St. Patrick Academy School<br>Patna-1</h1>
</div>

<!-- NAVIGATION -->
<nav class="navbar">

    <div class="hamburger" id="hamburger" aria-label="Toggle navigation" aria-expanded="false">
        <span></span><span></span><span></span>
    </div>

    <ul class="nav-menu" id="navMenu">

        <li><a href="index.html">Home</a></li>

        <li class="dropdown">
            <a href="#">About Us ▾</a>
            <ul class="dropdown-content">
                <li><a href="principalMsg.html">Principal Message</a></li>
                <li><a href="staff.html">Staff Details</a></li>
                <li><a href="health-hygiene.html">Health &amp; Hygiene</a></li>
            </ul>
        </li>

        <li class="dropdown">
            <a href="#">Academic ▾</a>
            <ul class="dropdown-content">
                <li><a href="index.html">Academic System</a></li>
                <li><a href="curriculum.html">Curriculum</a></li>
            </ul>
        </li>

        <li><a href="admission.html">Admission</a></li>

        <li class="dropdown">
            <a href="#">Activities ▾</a>
            <ul class="dropdown-content">
                <li><a href="art-craft.html">Art &amp; Craft</a></li>
                <li><a href="computerlab.html">Computer</a></li>
                <li><a href="danceclass.html">Dance &amp; Music</a></li>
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
                <li><a href="termend_result_view.php">Term End Grade Card</a></li>
                <li><a href="class-topper.php">Class Topper List</a></li>
            </ul>
        </li>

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

<!-- CLASS TOPPERS (loaded from database) -->
<div class="column staff-section">
    <div class="staff-title">🏆 Class Toppers (Play to std-VIII)</div>

    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Roll No.</th>
                <th>Name</th>
                <th>Class</th>
                <th>Session</th>
                <th>%</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$toppers): ?>
            <tr><td colspan="6">No toppers have been announced yet.</td></tr>
        <?php else: foreach ($toppers as $t): ?>
            <tr>
                <td><img src="uploads/toppers/<?= h($t['photo']) ?>"
                         class="topper-photo" alt="<?= h($t['student_name']) ?>"></td>
                <td><?= h($t['roll_no']) ?></td>
                <td><?= h($t['student_name']) ?></td>
                <td><?= h($t['class_name']) ?></td>
                <td>20<?= h($t['session_from']) ?>-20<?= h($t['session_to']) ?></td>
                <td><?= $t['percentage'] === null ? '-' : h($t['percentage']) . '%' ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- FOOTER -->
<footer id="footer">
    <div class="footer-inner">

        <p>
            Copyright &copy;
            <a href="index.html">St. Patrick Academy School-Patna</a>
        </p>

        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="principalMsg.html">About</a></li>
            <li><a href="curriculum.html">Academic</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="noticeboard.php">Noticeboard</a></li>
        </ul>

        <div class="social">
            <span>Stay connected:</span>
            <a href="https://www.facebook.com/yourpage" id="facebook" target="_blank" rel="noopener noreferrer">Facebook</a>
        </div>

    </div>
</footer>

<script>
// HAMBURGER MENU
const hamburger = document.getElementById("hamburger");
const navMenu = document.getElementById("navMenu");

hamburger.addEventListener("click", function () {
    navMenu.classList.toggle("active");
    hamburger.setAttribute("aria-expanded", navMenu.classList.contains("active") ? "true" : "false");
});

// MOBILE DROPDOWN MENU
document.querySelectorAll(".dropdown > a").forEach(function (link) {
    link.addEventListener("click", function (event) {
        if (window.innerWidth <= 992) {
            event.preventDefault();
            const parent = this.parentElement;
            document.querySelectorAll(".dropdown").forEach(function (item) {
                if (item !== parent) { item.classList.remove("active"); }
            });
            parent.classList.toggle("active");
        }
    });
});

// RELOAD if the browser restores an old cached copy (back/forward button)
window.addEventListener("pageshow", function (event) {
    if (event.persisted) { window.location.reload(); }
});

// AUTO-REFRESH every 5 minutes so new toppers appear on the screen
setTimeout(function () { window.location.reload(); }, 5 * 60 * 1000);
</script>

</body>
</html>