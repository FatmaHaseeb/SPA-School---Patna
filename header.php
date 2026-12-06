<?php
/*
 * header.php  (shared by every page)
 * Optional variables a page can set BEFORE including this file:
 *   $pageTitle = "Admission";                       // <title>
 *   $extraHead = '<style>.x{color:red}</style>';    // page-specific CSS/JS in <head>
 */
if (!isset($pageTitle)) { $pageTitle = "St. Patrick Academy School"; }
if (!isset($extraHead)) { $extraHead = ""; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="stylesheet" href="css/style.css">

  <style>
    /* === GLOBAL RESET (needed by header/nav) === */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: "Poppins", sans-serif; background-color: #f4f4f4; }

    /* === SCHOOL HEADER === */
    .school-header {
      background-color: #0342A3;
      color: white;
      display: flex;
      align-items: center;
      padding: 10px 20px;
    }
    .school-header img { height: 90px; width: 100px; margin-right: 20px; }
    .school-header h1 { font-size: 28px; align-items: center; }

    /* === NAVBAR === */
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
    .nav-menu li{ position:relative; }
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
    .nav-menu li a:hover{ background:#0066cc; }

    /* Dropdown */
    .dropdown-content{
        display:none;
        position:absolute;
        top:100%;
        left:0;
        min-width:230px;
        background:#2e7d32;
        list-style:none;
        padding:0;
        margin:0;
        box-shadow:0 5px 15px rgba(0,0,0,0.15);
        z-index:1000;
    }
    .dropdown-content li a{
        color:#fff;
        padding:10px 15px;
        font-size:16px;
        font-weight:500;
        border-bottom:1px solid rgba(255,255,255,0.15);
    }
    .dropdown-content li a:hover{ background:#1b5e20; color:#fff; }
    .dropdown:hover .dropdown-content{ display:block; }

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
        .navbar{ height:50px; justify-content:flex-end; padding:0 15px; }
        .hamburger{ display:flex; }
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
        .nav-menu.active{ display:flex; }
        .nav-menu li{ width:100%; }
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
        .dropdown-content li a{ color:#fff; padding-left:40px; border:none; }
        .dropdown.active .dropdown-content{ display:block; }
    }
  </style>

  <?php echo $extraHead; ?>
</head>

<body>

<!-- SCHOOL HEADER -->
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

        <li><a href="index.php">Home</a></li>

        <!-- About Us -->
        <li class="dropdown">
            <a href="#">About Us ▾</a>
            <ul class="dropdown-content">
                <li><a href="aboutus.php">About School</a></li>
                <li><a href="principalMsg.php">Principal Message</a></li>
                <li><a href="staff.php">Staff Details</a></li>
                <li><a href="health-hygiene.php">Health &amp; Hygiene</a></li>
            </ul>
        </li>

        <!-- Academic -->
        <li class="dropdown">
            <a href="#">Academic ▾</a>
            <ul class="dropdown-content">
                <li><a href="academic.php">Academic System</a></li>
                <li><a href="curriculum.php">Curriculum</a></li>
            </ul>
        </li>

        <!-- Admission -->
        <li><a href="admission.php">Admission</a></li>

        <!-- Activities -->
        <li class="dropdown">
            <a href="#">Activities ▾</a>
            <ul class="dropdown-content">
                <li><a href="art-craft.php">Art &amp; Craft</a></li>
                <li><a href="computerlab.php">Computer</a></li>
                <li><a href="danceclass.php">Dance &amp; Music</a></li>
                <li><a href="spslibrary.php">Library</a></li>
                <li><a href="sports.php">Sports</a></li>
            </ul>
        </li>

        <!-- Notice Board -->
        <li class="dropdown">
            <a href="#">Notice Board ▾</a>
            <ul class="dropdown-content">
                <li><a href="noticeboard.php">Latest News</a></li>
                <li><a href="UnitTestRoutine.php">Unit Test Routine</a></li>
                <li><a href="unittest_result.php">Unit Test Result</a></li>
                <li><a href="termend_routine_view.php">Exam Routine</a></li>
                <li><a href="termend_result_view.php">Exam Grade Card</a></li>
                <li><a href="class-topper.php">Class Topper List</a></li>
            </ul>
        </li>

        <!-- Gallery -->
        <li class="dropdown">
            <a href="#">Gallery ▾</a>
            <ul class="dropdown-content">
                <li><a href="gallery.php">Photos</a></li>
                <li><a href="video.php">Videos</a></li>
            </ul>
        </li>

        <li><a href="contact.php">Contact</a></li>
        <li><a href="admin.php">Admin</a></li>

    </ul>
</nav>
<!-- End of navigation -->
