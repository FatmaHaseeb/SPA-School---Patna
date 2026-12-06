<?php require_once 'sph_db.php'; ?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Dashboard</title>
<link rel="stylesheet" href="css/style.css">
<script src="script.js" defer></script>
<style>
    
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

.staff-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;max-width:1200px;margin:20px auto;padding:0 15px;}
.staff-card{background:#fff;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.12);text-align:center;padding:20px 15px;}
.staff-card img,.staff-card .noimg{width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid #0342A3;margin:0 auto 12px;display:block;}
.staff-card .noimg{background:#e5e7eb;line-height:110px;font-size:36px;color:#0342A3;font-weight:bold;}
.staff-card h3{margin:0 0 4px;color:#1e3a8a;font-size:18px;}
.staff-card .desig{color:maroon;font-weight:700;margin-bottom:8px;}
.staff-card p{margin:3px 0;font-size:14px;color:#444;}


    
/* RIGHT SIDE TOPPERS */
.staff-section{
    flex:1.5;
}

.staff-title{
    background:linear-gradient(45deg,#007bff,#00bcd4);
    color:white;
    text-align:center;
    padding:12px;
    font-size:24px;
    font-weight:bold;
    border-radius:6px;
    margin-bottom:15px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#007bff;
    color:white;
    padding:12px;
    border:1px solid #ddd;
}

td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

tr:nth-child(even){
    background:#f8f9fa;
}

tr:hover{
    background:#e8f4ff;
}

.staff-photo{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #007bff;
}

/* Responsive */
@media(max-width:768px){

    .container-noticeboard{
        flex-direction:column;
    }

    .news-marquee{
        height:250px;
    }

    table{
        font-size:14px;
    }

    .topper-photo{
        width:45px;
        height:45px;
    }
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
                <li><a href="termend_routine_view.php">Term End Routine</a></li>
                <li><a href="termend_result_view.php">Academic Performance Grade Card</a></li>
                <li><a href="class-topper.php">Class Topper List</a></li>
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


<!-- RIGHT COLUMN -->
<div class="column staff-section">

    <div class="staff-title">
         Staff Details (Play to std-VIII)
    </div>

    <!--

    <table>

        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Subject</th>
                <th>Class</th>
                <th>Qualification</th>
                <th>Designation</th>
                
            </tr>
        </thead>

        <tbody>

           
            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Roshan</td>
                <td>Biology</td>
                <td>All Class</td>
                <td>MSc, D.EL.ED.</td>
                <td>Principal</td>

            </tr>

            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Neha</td>
                <td>All Subject</td>
                <td>II</td>
                <td>BA.B.ED</td>
                <td>Teacher</td>
            </tr>

            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Anamica</td>
                <td>English</td>
                <td>All Class</td>
                <td>BA,D.EL.ED.</td>
                <td>Teacher</td>

            </tr>

            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Rekha</td>
                <td>Hindi</td>
                <td>All Class</td>
                <td>B.Sc,D.EL.ED. </td>
                <td>Teacher </td>
            </tr>

            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Ananya</td>
                <td>All </td>
                <td>IV</td>
                <td>B.Com </td>
                <td>Teacher </td>

            </tr>

            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Aman</td>
                <td>Math</td>
                <td>All</td>
                <td>Under Graduate </td>
                <td>Teacher </td>
            </tr>

            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Neetu</td>
                <td>All</td>
                <td>I</td>
                <td>B.A </td>
                <td>Tacher </td>
            </tr>

            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Neha</td>
                <td>All</td>
                <td>II</td>
                <td>B.A,B.ED</td>
                <td>Teacher </td>
            </tr>
            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Pushpanjali</td>
                <td>All</td>
                <td>III</td>
                <td>B.A</td>
                <td>Teacher </td>
            </tr>
            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Sagar</td>
                <td>SST</td>
                <td>All</td>
                <td>Under Graduate</td>
                <td>Teacher </td>
            </tr>
            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Soumya</td>
                <td>All</td>
                <td>All</td>
                <td>M.Sc</td>
                <td>Teacher </td>
            </tr>
                       
            <tr>
                <td><img src="https://via.placeholder.com/60" class="staff-photo"></td>
                <td>Fatma Haseeb</td>
                <td>Librarian</td>
                <td>All Class</td>
                <td>MA,MCA,BLIS</td>
                <td>Librarian</td>

            </tr>


        </tbody>

</table>

-->

<div class="staff-grid">
<?php
$r = $conn->query("SELECT * FROM staff ORDER BY sort_order, id");
while ($s = $r->fetch_assoc()):
?>
    <div class="staff-card">
        <?php if ($s['photo']): ?>
            <img src="<?= htmlspecialchars($s['photo']) ?>" alt="<?= htmlspecialchars($s['name']) ?>">
        <?php else: ?>
            <div class="noimg"><?= htmlspecialchars(mb_substr($s['name'], 0, 1)) ?></div>
        <?php endif; ?>
        <h3><?= htmlspecialchars($s['name']) ?></h3>
        <div class="desig"><?= htmlspecialchars($s['designation']) ?></div>
        <?php if ($s['qualification']): ?><p><b>Qualification:</b> <?= htmlspecialchars($s['qualification']) ?></p><?php endif; ?>
        <?php if ($s['subject']):       ?><p><b>Subject:</b> <?= htmlspecialchars($s['subject']) ?></p><?php endif; ?>
        <?php if ($s['experience']):    ?><p><b>Experience:</b> <?= htmlspecialchars($s['experience']) ?></p><?php endif; ?>
    </div>
<?php endwhile; ?>
</div>


</div>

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
    Facebook
</a>
				
				
			</div>
		</div>
	</div>

<script>
    
/* Hamburger Menu */
const hamburger = document.getElementById("hamburger");
const navMenu = document.getElementById("navMenu");

hamburger.addEventListener("click", () => {
    navMenu.classList.toggle("active");
});

/* Mobile Dropdown Toggle */
const dropdownLinks = document.querySelectorAll(".dropdown > a");

dropdownLinks.forEach(link => {

    link.addEventListener("click", function(e){

        if(window.innerWidth <= 992){

            e.preventDefault();

            const parent = this.parentElement;

            document.querySelectorAll(".dropdown").forEach(item => {
                if(item !== parent){
                    item.classList.remove("active");
                }
            });

            parent.classList.toggle("active");
        }

    });

});
//end of hamburger menu
</script>

</body>
</html>
