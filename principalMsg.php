
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Principal Message - St. Patrick Academy</title>
  <link rel="stylesheet" href="css/style.css">
<style>


/* NAVBAR */
.navbar{
    background: maroon;
    position:relative;
    height:42px;            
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
    padding:10px 16px;        
    font-size:18px;           
    font-weight:600;
    line-height:1.2;
    transition:0.3s;
}

.nav-menu li a:hover{
    background:#0066cc;
}

/* Dropdown 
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
*/

/*dropdown content new*/
/* Dropdown */
.dropdown-content{
    display:none;
    position:absolute;
    top:100%;
    left:0;
    min-width:230px;
    background:#2e7d32;     /* Green background */
    list-style:none;
    padding:0;
    margin:0;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
    z-index:1000;
}

.dropdown-content li a{
    color:#fff;             /* White text */
    padding:10px 15px;
    font-size:16px;
    font-weight:500;
    border-bottom:1px solid rgba(255,255,255,0.15); /* Soft white border line */
}

/* Hover state for submenu items */
.dropdown-content li a:hover{
    background:#1b5e20;     /* Darker green when hovered */
    color:#fff;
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

/* PRINCIPAL MESSAGE SECTION STYLING (Same Box & Attractive) */
.principal-section {
    padding: 40px 20px;
    display: flex;
    justify-content: center;
}

.principal-card-box {
    background: #ffffff;
    width: 100%;
    max-width: 1100px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-wrap: wrap;
    overflow: hidden;
    border-top: 5px solid maroon;
}

.principal-card-box .image-container {
    flex: 1;
    min-width: 300px;
    background: #f1f3f5;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
}

.principal-card-box .image-container img {
    width: 100%;
    max-width: 320px;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    object-fit: cover;
}

.principal-card-box .content-container {
    flex: 1.5;
    min-width: 320px;
    padding: 40px;
}

.principal-card-box h2.section-title {
    color: maroon;
    font-size: 28px;
    margin-bottom: 20px;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
}

.principal-card-box .quote {
    font-style: italic;
    color: #004080;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 20px;
    line-height: 1.4;
}

.principal-card-box p {
    font-size: 16px;
    line-height: 1.7;
    color: #555;
    margin-bottom: 15px;
}

.principal-card-box .signature {
    margin-top: 25px;
    font-weight: bold;
    color: #333;
}

/* Footer main container */
#footer {
    background: #00055A;
    color: #fff;
    padding: 20px 0;
}

#footer > div {
    width: 90%;
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
}

#footer p {
    margin: 0;
    font-size: 14px;
}

#footer p a {
    color: #00bcd4;
    text-decoration: none;
}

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

#footer div div {
    width: 100%;
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

#footer span {
    font-size: 14px;
    color: #aaa;
}

#footer a#facebook {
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

/* Mobile Responsiveness */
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
    
    .principal-card-box {
        flex-direction: column;
    }
}
</style>
</head>
<body>

  <div class="school-header">
    <img src="images/original-logo.png" alt="School Logo">
    <h1>St. Patrick Academy School <br>Patna-1</h1>
  </div>

<!-- NAVIGATION -->
<nav class="navbar">
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <ul class="nav-menu" id="navMenu">
        <li><a href="index.html">Home</a></li>
        <li class="dropdown">
            <a href="#">About Us ▾</a>
            <ul class="dropdown-content">
              <li><a href="aboutus.html">About School</a></li>
              <li><a href="principalMsg.php">Principal Message</a></li>
              <li><a href="staff.php">Staff Details</a></li>
              <li><a href="health-hygiene.php">Health & Hygiene</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#">Academic ▾</a>
            <ul class="dropdown-content">
              <li><a href="academic.html">Academic System</a></li>
              <li><a href="curriculum.html">Curriculum</a></li>
            </ul>
          </li>
        <li><a href="admission.html">Admission</a></li>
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

<!-- Principal Message Section -->
<div class="principal-section">
    <div class="principal-card-box">
        <!-- Photo Side -->
        <div class="image-container">
            <img src="images/principal-msg.jpg" alt="Principal Image">
        </div>
        
        <!-- Text Content Side -->
        <div class="content-container">
            <h2 class="section-title">Principal's Message</h2>
            <div class="quote">"Every child can succeed when given the opportunity to learn, grow, and believe."</div>
            
            <p>Dear Students, Parents, and Well-Wishers,</p>
            <p>Welcome to our school, where education is a journey of learning, growth, and excellence. As a CBSE institution, we are committed to providing a nurturing environment that promotes academic achievement, creativity, and critical thinking.</p>
            <p>We believe that education extends beyond the classroom. Through a balanced blend of academics, co-curricular activities, and life skills, we encourage students to develop leadership, teamwork, and a lifelong love for learning. Our goal is to prepare them to face future challenges with confidence and integrity.</p>
            <p>I sincerely thank our parents, teachers, and staff for their continued support and partnership. Together, we strive to create a learning community where every child is valued and empowered to succeed.</p>
            <p class="signature"><strong>"Learning today, leading tomorrow."</strong></p>
        </div>
    </div>
</div>
<!-- End of Principal Message Section -->

<div id="footer">
    <div>
        <p>
            Copyright &copy; <?php echo date("Y"); ?> <a href="index.html">St. Patrick Academy School-Patna</a>
        </p>
        <ul>
            <li><a href="index.html">home</a></li>
            <li><a href="aboutus.html">about us</a></li>
            <li><a href="academic.html">academic</a></li>
            <li><a href="admission.html">admission</a></li>
            <li><a href="sports.html">activities</a></li>
            <li><a href="noticeboard.php">noticeboard</a></li>
            <li><a href="gallery.html">gallery</a></li>
            <li><a href="contact.html">contact</a></li>
        </ul>
        <div>
            <span>stay connected:</span>
            <a href="#" id="facebook">facebook</a>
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
</script>

</body>
</html>