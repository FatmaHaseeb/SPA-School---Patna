<?php
// =============================================
// STOP BROWSER CACHING (so deleted rows disappear)
// Must be before any HTML output
// =============================================
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// =============================================
// DATABASE CONNECTION
// =============================================
$host     = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

// =============================================
// FETCH ALL ANNOUNCEMENTS (newest first)
// =============================================
$result = $conn->query(
    "SELECT id, title, announcement, created_at
     FROM announcements
     ORDER BY id DESC"
);

if (!$result) {
    die("Unable to load announcements.");
}

// Load rows into an array so the list can be printed twice (seamless loop)
$news = [];
while ($row = $result->fetch_assoc()) {
    $news[] = $row;
}

// Scroll speed: about 8 seconds per announcement, minimum 15 seconds
$scrollDuration = max(15, count($news) * 8);

// Helper: safe output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Helper: print the list of news items
function renderNews(array $news, $hidden = false) {
    echo '<div class="news-list"' . ($hidden ? ' aria-hidden="true"' : '') . '>';
    foreach ($news as $row) {
        $date = !empty($row['created_at'])
            ? date('d M Y, h:i A', strtotime($row['created_at']))
            : '';
        ?>
        <div class="news-item">
            <h3><?= e($row['title']) ?></h3>
            <p><?= e($row['announcement']) ?></p>
            <?php if ($date !== ''): ?>
                <span class="news-date">Published: <?= e($date) ?></span>
            <?php endif; ?>
        </div>
        <?php
    }
    echo '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SPA School Notice Board</title>


<style>
/* GENERAL */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

:root {
    --news-height: 500px;
}

body {
    background: #f4f6f9;
    padding: 20px;
}
/*School header old*/
    
    /* === HEADER ===*/ 

    .school-header {

      background-color: #0342A3;

      color: white;

      display: flex;

      align-items: center;

      padding: 10px 20px;

    }

    .school-header img {

      height: 90px;

      width: 100px;
      /*border-radius: 67%;
      object-fit: cover;*/
      
      margin-right: 20px;

    }

    .school-header h1 {

      font-size: 28px;

      align-items: center;

    }
      
  
/*same header color logo1.jpg*/

/* NAVBAR */
.navbar {
    background: maroon;
    position: relative;
    min-height: 42px;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.nav-menu {
    list-style: none;
    display: flex;
    justify-content: center;
    align-items: center;
}

.nav-menu li {
    position: relative;
}

.nav-menu li a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px 16px;
    font-size: 16px;
    font-weight: 600;
}

.nav-menu li a:hover {
    background: #0066cc;
}

.dropdown-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 230px;
    background: white;
    list-style: none;
    box-shadow: 0 5px 15px rgba(0,0,0,.15);
    z-index: 1000;
}

.dropdown-content li a {
    color: #333;
    padding: 10px 15px;
    font-size: 15px;
    font-weight: 500;
    border-bottom: 1px solid #eee;
}

.dropdown:hover .dropdown-content {
    display: block;
}

.hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    position: absolute;
    right: 20px;
    padding: 5px;
}

.hamburger span {
    width: 28px;
    height: 3px;
    background: white;
    margin: 3px;
}

/* NOTICEBOARD LAYOUT */
.container-noticeboard {
    display: flex;
    gap: 20px;
    max-width: 1300px;
    margin: 25px auto;
    align-items: flex-start;
}

.column {
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,.1);
    padding: 15px;
}

/* LEFT: LATEST NEWS */
.news-section {
    flex: 1;
    min-width: 0;
    background: #fff9e6;
    border: 2px solid #ffd966;
}

.news-header {
    background: #ffd966;
    color: #333;
    text-align: center;
    padding: 12px;
    font-size: 24px;
    font-weight: bold;
    border-radius: 6px;
    margin-bottom: 10px;
}

/* Fixed-height viewport; the track inside scrolls upward */
.news-marquee {
    height: var(--news-height);
    overflow: hidden;
    background: #fffdf5;
    border: 1px solid #ffe599;
    border-radius: 6px;
    padding: 10px;
}

.news-track {
    animation: newsScroll <?= (int)$scrollDuration ?>s linear infinite;
}

/* Pause when mouse is over the news box */
.news-marquee:hover .news-track {
    animation-play-state: paused;
}

/* Each list is at least as tall as the viewport so short lists still loop cleanly */
.news-list {
    min-height: calc(var(--news-height) - 20px);
}

@keyframes newsScroll {
    0%   { transform: translateY(0); }
    100% { transform: translateY(-50%); }
}

.news-item {
    background: #eaf7ff;
    border-left: 5px solid #3498db;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 5px;
    font-size: 15px;
    color: #333;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.news-item h3 {
    color: #1d4ed8;
    margin-bottom: 8px;
    font-size: 18px;
}

.news-item p {
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.news-date {
    display: block;
    margin-top: 10px;
    color: #555;
    font-size: 12px;
}

.no-news {
    text-align: center;
    padding: 25px 10px;
    color: #666;
    background: #fff;
    border-radius: 5px;
}

/* RIGHT: CLASS TOPPERS 
.staff-section {
    flex: 1.5;
    min-width: 0;
}

.staff-title {
    background: linear-gradient(45deg, #007bff, #00bcd4);
    color: white;
    text-align: center;
    padding: 12px;
    font-size: 24px;
    font-weight: bold;
    border-radius: 6px;
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #007bff;
    color: white;
    padding: 12px;
    border: 1px solid #ddd;
}

td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

tr:nth-child(even) {
    background: #f8f9fa;
}

tr:hover {
    background: #e8f4ff;
}

.topper-photo {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #007bff;
}
*/

/* FOOTER */
#footer {
    background: #00055A;
    color: white;
    padding: 20px 0;
}

.footer-inner {
    width: 90%;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

#footer p {
    font-size: 14px;
}

#footer p a {
    color: #00bcd4;
    text-decoration: none;
}

#footer ul {
    list-style: none;
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

#footer ul li a {
    color: #ccc;
    text-decoration: none;
    font-size: 14px;
}

#footer ul li a:hover {
    color: white;
}

.social {
    display: flex;
    align-items: center;
    gap: 10px;
}

.social a {
    color: white;
    text-decoration: none;
    font-size: 13px;
    padding: 5px 10px;
    background: #444;
    border-radius: 3px;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .navbar {
        min-height: 50px;
        justify-content: flex-end;
        padding: 0 15px;
    }

    .hamburger {
        display: flex;
    }

    .nav-menu {
        display: none;
        flex-direction: column;
        width: 100%;
        position: absolute;
        top: 50px;
        left: 0;
        background: #004080;
        z-index: 999;
    }

    .nav-menu.active {
        display: flex;
    }

    .nav-menu li {
        width: 100%;
    }

    .nav-menu li a {
        padding: 12px 20px;
        border-top: 1px solid rgba(255,255,255,.1);
    }

    .dropdown-content {
        position: static;
        display: none;
        width: 100%;
        background: #0055aa;
        box-shadow: none;
    }

    .dropdown-content li a {
        color: white;
        padding-left: 40px;
    }

    .dropdown.active .dropdown-content {
        display: block;
    }
}

@media (max-width: 768px) {
    :root {
        --news-height: 300px;
    }

    body {
        padding: 10px;
    }

    .container-noticeboard {
        flex-direction: column;
    }

    .news-section,
    .staff-section {
        width: 100%;
    }

    .staff-section {
        overflow-x: auto;
    }

    table {
        min-width: 420px;
        font-size: 14px;
    }

    .topper-photo {
        width: 45px;
        height: 45px;
    }

    .school-header img {
        width: 60px;
        height: 60px;
    }

    .school-header h1 {
        font-size: 20px;
    }

    .news-header,
    .staff-title {
        font-size: 20px;
    }

    .footer-inner {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Respect users who prefer reduced motion: allow manual scrolling instead */
@media (prefers-reduced-motion: reduce) {
    .news-track { animation: none; }
    .news-marquee { overflow-y: auto; }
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

    <div class="hamburger" id="hamburger"
         aria-label="Toggle navigation"
         aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <ul class="nav-menu" id="navMenu">

        <li><a href="index.html">Home</a></li>

        <li class="dropdown">
            <a href="#">About Us ▾</a>
            <ul class="dropdown-content">
                <li><a href="aboutus.html">About Us </a></li>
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
                <li><a href="ut-result.php">Unit Test Result</a></li>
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

<!-- NOTICEBOARD -->
<div class="container-noticeboard">

    <!-- LEFT COLUMN: DYNAMIC LATEST NEWS -->
            <!--earlier Right column was for topper-list,
            but now i made different page for this-->
    <div class="column news-section">

        <div class="news-header">
            📢 Latest News
        </div>

        <div class="news-marquee">

            <?php if (count($news) > 0): ?>

                <div class="news-track">
                    <?php
                    renderNews($news);        // first copy
                    renderNews($news, true);  // duplicate for seamless loop
                    ?>
                </div>

            <?php else: ?>

                <div class="no-news">
                    No latest news available.
                </div>

            <?php endif; ?>

        </div>
    </div>

    <!-- RIGHT COLUMN: CLASS TOPPERS -->
     <!--
    <div class="column staff-section">

        <div class="staff-title">
            🏆 Class Toppers (Play to std-VIII)
        </div>

        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Roll No.</th>
                    <th>Name</th>
                    <th>Class</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Aditya Kumar"></td>
                    <td>05</td>
                    <td>Aditya Kumar</td>
                    <td>I</td>
                </tr>

                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Priyanshi Gupta"></td>
                    <td>06</td>
                    <td>Priyanshi Gupta</td>
                    <td>II</td>
                </tr>

                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Rohan Patel"></td>
                    <td>07</td>
                    <td>Rohan Patel</td>
                    <td>III</td>
                </tr>

                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Muskan Kumari"></td>
                    <td>08</td>
                    <td>Muskan Kumari</td>
                    <td>IV</td>
                </tr>

                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Ayush Raj"></td>
                    <td>09</td>
                    <td>Ayush Raj</td>
                    <td>V</td>
                </tr>

                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Sneha Sinha"></td>
                    <td>10</td>
                    <td>Sneha Sinha</td>
                    <td>VI</td>
                </tr>

                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Arnav Mishra"></td>
                    <td>11</td>
                    <td>Arnav Mishra</td>
                    <td>VII</td>
                </tr>

                <tr>
                    <td><img src="https://via.placeholder.com/60" class="topper-photo" alt="Khushi Kumari"></td>
                    <td>12</td>
                    <td>Khushi Kumari</td>
                    <td>VIII</td>
                </tr>
            </tbody>
        </table>

    </div>
            -->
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
            <a href="https://www.facebook.com/yourpage"
               id="facebook"
               target="_blank"
               rel="noopener noreferrer">
                Facebook
            </a>
        </div>

    </div>
</footer>

<script>
// HAMBURGER MENU
const hamburger = document.getElementById("hamburger");
const navMenu = document.getElementById("navMenu");

hamburger.addEventListener("click", function () {
    navMenu.classList.toggle("active");

    hamburger.setAttribute(
        "aria-expanded",
        navMenu.classList.contains("active") ? "true" : "false"
    );
});

// MOBILE DROPDOWN MENU
document.querySelectorAll(".dropdown > a").forEach(function (link) {
    link.addEventListener("click", function (event) {
        if (window.innerWidth <= 992) {
            event.preventDefault();

            const parent = this.parentElement;

            document.querySelectorAll(".dropdown").forEach(function (item) {
                if (item !== parent) {
                    item.classList.remove("active");
                }
            });

            parent.classList.toggle("active");
        }
    });
});

// RELOAD if the browser restores an old cached copy (back/forward button)
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});

// AUTO-REFRESH every 5 minutes so new announcements appear on the screen
setTimeout(function () {
    window.location.reload();
}, 5 * 60 * 1000);
</script>

</body>
</html>
<?php
$result->free();
$conn->close();
?>