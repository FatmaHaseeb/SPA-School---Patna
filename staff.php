<?php
require_once 'sph_db.php';          // DB connection ($conn)

$pageTitle = "Staff Details - St. Patrick Academy School";

// Page-specific CSS (only what the staff page needs)
$extraHead = '
<style>
.staff-section{max-width:1200px;margin:20px auto;padding:0 15px;}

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

.staff-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;max-width:1200px;margin:20px auto;padding:0 15px;}
.staff-card{background:#fff;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.12);text-align:center;padding:20px 15px;}
.staff-card img,.staff-card .noimg{width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid #0342A3;margin:0 auto 12px;display:block;}
.staff-card .noimg{background:#e5e7eb;line-height:110px;font-size:36px;color:#0342A3;font-weight:bold;}
.staff-card h3{margin:0 0 4px;color:#1e3a8a;font-size:18px;}
.staff-card .desig{color:maroon;font-weight:700;margin-bottom:8px;}
.staff-card p{margin:3px 0;font-size:14px;color:#444;}
</style>
';

include 'header.php';
?>

<!-- ======= PAGE CONTENT ======= -->
<div class="staff-section">

    <div class="staff-title">
        Staff Details (Play to std-VIII)
    </div>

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
<!-- ======= END PAGE CONTENT ======= -->

<?php include 'footer.php'; ?>