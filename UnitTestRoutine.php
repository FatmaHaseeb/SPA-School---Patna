<?php
require_once 'unittest_db.php';

$selected = $_GET['class'] ?? '';
if (!in_array($selected, UT_CLASSES, true)) {
    $selected = '';
}

$error = '';
$rows  = [];

try {
    $sql = "SELECT * FROM unit_test_routine";
    $par = [];

    if ($selected !== '') {
        $sql .= " WHERE class_name = ?";
        $par[] = $selected;
    }

    $st = db()->prepare($sql . ' ' . ut_order_sql());
    $st->execute($par);
    $rows = $st->fetchAll();
} catch (Throwable $e) {
    $error = 'The routine could not be loaded right now. Please try again later.';
}

// group by class
$grouped = [];
foreach ($rows as $r) {
    $grouped[$r['class_name']][] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Unit Test Routine | St. Patrick Academy School Patna-1</title>
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
    .school-header { background: #0342A3; color: #fff; display: flex; align-items: center; padding: 10px 20px; }
    .school-header img { height: 90px; width: 100px; margin-right: 20px; }
    .school-header h1 { font-size: 28px; margin: 0; }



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

    .bar { background: maroon; padding: 10px 20px; }
    .bar a { color: #fff; text-decoration: none; font-weight: 600; margin-right: 18px; }
    .wrap { max-width: 900px; margin: 25px auto; padding: 0 15px; }
    h2.page-title { text-align: center; color: #003366; margin: 0 0 18px; }
    .filter { text-align: center; margin-bottom: 20px; }
    .filter select { padding: 10px 14px; font-size: 15px; border: 1px solid #ccc; border-radius: 6px; }
    .card { background: #fff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,.12); margin-bottom: 22px; overflow: hidden; }
    .card h3 { background: #1e3a8a; color: #fff; margin: 0; padding: 12px 18px; font-size: 18px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #2563eb; color: #fff; text-align: left; padding: 12px 18px; }
    td { padding: 12px 18px; border-bottom: 1px solid #e5e7eb; }
    tr:last-child td { border-bottom: none; }
    .empty { text-align: center; color: #6b7280; padding: 30px; background: #fff; border-radius: 12px; }
    @media (max-width: 600px) {
        .school-header h1 { font-size: 20px; }
        .school-header img { height: 60px; width: 70px; }
        th, td { padding: 10px; font-size: 14px; }
    
    
    }

    
/* Footer main container */
#footer {
    background: #00055A;
    color: #fff;
    padding: 20px 0;
    font-family: Arial, sans-serif;
}

/* Inner wrapper */
#footer > div {
    width: 90%;
    margin: 0 auto;
}

/* Top row (copyright + menu) */
#footer > div {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
}

/* Copyright text */
#footer p {
    margin: 0;
    font-size: 14px;
}

#footer p a {
    color: #00bcd4;
    text-decoration: none;
}

#footer p a:hover {
    text-decoration: underline;
}

/* Footer Navigation menu */
#footer ul {
    list-style: none;
    padding: 0;
    margin: 10px 0;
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
    color: #fff;
}

/* Social section */
#footer div div {
    width: 100%;
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* "stay connected" text */
#footer span {
    font-size: 14px;
    color: #aaa;
}

/* Social links */
#footer a#facebook,
#footer a#twitter,
#footer a#googleplus {
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    padding: 5px 10px;
    background: #444;
    border-radius: 3px;
}

#footer a#facebook:hover {
    background: #3b5998;
}

#footer a#twitter:hover {
    background: #1da1f2;
    
}

#footer a#googleplus:hover {
    background: #db4437;
}
/*footer*/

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
                <li><a href="exam-routine.php">Exam Routine</a></li>
                <li><a href="exam-result.php">Exam Grade Card</a></li>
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
    <h2 class="page-title">Unit Test Routine</h2>

    <form class="filter" method="get">
        <label for="class">Class: </label>
        <select name="class" id="class" onchange="this.form.submit()">
            <option value="">All classes</option>
            <?php foreach (UT_CLASSES as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $c === $selected ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Show</button></noscript>
    </form>

    <?php if ($error): ?>
        <div class="empty"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!$grouped): ?>
        <div class="empty">No unit test routine has been published yet.</div>
    <?php else: ?>
        <?php foreach ($grouped as $class => $items): ?>
            <div class="card">
                <h3>Class <?= htmlspecialchars($class) ?></h3>
                <table>
                    <thead>
                        <tr><th>Subject</th><th>Day</th><th>Time</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['subject']) ?></td>
                            <td><?= htmlspecialchars($r['test_day']) ?></td>
                            <td><?= htmlspecialchars(ut_time12($r['time_from']) . ' - ' . ut_time12($r['time_to'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

	<div id="footer">
		<div>
			<p>
				Copyright &copy; <a href="index.html">St. Patrick Academy School-Patna</a>
			</p>
			<ul>
				<li>
					<a href="index.html">home</a>
				</li>
				<li>
					<a href="about.html">about us</a>
				</li>
				<li>
					<a href="academic.html">academic</a>
				</li>
                <li>
					<a href="admission.html">admission</a>
				</li>
				<li>
					<a href="sports.html">activities</a>
				</li>
                <li>
					<a href="noticeboard.html">noticeboard</a>
				</li>
				<li>
					<a href="gallery.html">gallery</a>
				</li>
				<li>
					<a href="contact.html">contact</a>
				</li>
				
			</ul>
			<div>
				<span>stay connected:</span>
				<a href="https://www.facebook.com/yourpage" id="facebook" target="_blank">
    Facebook</a>
			
			</div>
		</div>
	</div>


</body>
</html>
