<?php require_once 'sph_db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Health & Hygiene Facilities</title>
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
    <h1>St. Patrick Academy</h1>
  </div>

 <!--Navigation-->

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
              <li><a href="aboutus.html">Academic System</a></li>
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

    </ul>

</nav>
<!--End of navigation-->
 
<div class="container-health">
<div class="staff-title">

🏥 Health & Hygiene Facilities

</div>


<table>


<thead>

<tr>

<th>Facility</th>

<th>Available</th>

<th>Status</th>

<th>Number</th>

<th>Description</th>


</tr>


</thead>

<tbody>
<?php
$r = $conn->query("SELECT * FROM health_hygiene ORDER BY sort_order, id");
while ($row = $r->fetch_assoc()):
    $yes = strtoupper($row['status']) === 'YES';
?>
<tr>
    <td class="icon"><?= htmlspecialchars($row['icon']) ?></td>
    <td><?= htmlspecialchars($row['facility']) ?></td>
    <td class="<?= $yes ? 'yes' : 'no' ?>"><?= $yes ? 'YES' : 'NO' ?></td>
    <td><?= htmlspecialchars($row['number']) ?></td>
    <td><?= htmlspecialchars($row['description']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>



<!--
<tbody>


<tr>

<td class="icon">🚰</td>

<td>Drinking Water</td>

<td class="yes">YES</td>

<td>6 Water Points</td>

<td>
Clean RO purified drinking water available for students.
</td>


</tr>



<tr>


<td class="icon">🚻</td>

<td>Clean Restrooms</td>

<td class="yes">YES</td>

<td>
8 Restrooms
</td>

<td>
Separate clean toilets available for boys and girls.
</td>


</tr>
<tr>


<td class="icon">🏥</td>

<td>Medical Room</td>

<td class="yes">YES</td>

<td>
1 Room
</td>

<td>
First aid and basic medical facilities available.
</td>


</tr>




<tr>


<td class="icon">🧼</td>

<td>Hand Wash Area</td>

<td class="yes">YES</td>

<td>
7 Points
</td>

<td>
Hand washing facility available near classrooms.
</td>


</tr>




<tr>


<td class="icon">🧹</td>

<td>Clean Campus</td>

<td class="yes">YES</td>

<td>
Daily
</td>

<td>
Regular cleaning and hygiene maintenance.
</td>


</tr>

<tr>


<td class="icon">🩺</td>

<td>Health Checkup</td>

<td class="yes">YES</td>

<td>
Yearly
</td>

<td>
Regular student health check-up programme.
</td>


</tr>



</tbody>
-->

</table>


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