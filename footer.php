<style>
    /* === FOOTER === */
    #footer { background:#00055A; color:#fff; padding:20px 0; font-family:Arial, sans-serif; }
    #footer > div {
        width:90%;
        margin:0 auto;
        display:flex;
        flex-wrap:wrap;
        justify-content:space-between;
        align-items:center;
    }
    #footer p { margin:0; font-size:14px; }
    #footer p a { color:#00bcd4; text-decoration:none; }
    #footer p a:hover { text-decoration:underline; }
    #footer ul { list-style:none; padding:0; margin:10px 0; display:flex; flex-wrap:wrap; gap:15px; }
    #footer ul li a { color:#ccc; text-decoration:none; font-size:14px; }
    #footer ul li a:hover { color:#fff; }
    #footer div div { width:100%; margin-top:10px; display:flex; align-items:center; gap:10px; }
    #footer span { font-size:14px; color:#aaa; }
    #footer a#facebook { color:#fff; text-decoration:none; font-size:13px; padding:5px 10px; background:#444; border-radius:3px; }
    #footer a#facebook:hover { background:#3b5998; }
</style>

<!-- FOOTER -->
<div id="footer">
    <div>
        <p>
            Copyright &copy; <?php echo date('Y'); ?>
            <a href="index.php">St. Patrick Academy School-Patna</a>
        </p>
        <ul>
            <li><a href="index.php">home</a></li>
            <li><a href="aboutus.php">about us</a></li>
            <li><a href="academic.php">academic</a></li>
            <li><a href="admission.php">admission</a></li>
            <li><a href="sports.php">activities</a></li>
            <li><a href="noticeboard.php">noticeboard</a></li>
            <li><a href="gallery.php">gallery</a></li>
            <li><a href="contact.php">contact</a></li>
        </ul>
        <div>
            <span>stay connected:</span>
            <a href="https://www.facebook.com/yourpage" id="facebook" target="_blank" rel="noopener">Facebook</a>
        </div>
    </div>
</div>

<!-- Hamburger menu + mobile dropdown script -->
<script>
const hamburger = document.getElementById("hamburger");
const navMenu = document.getElementById("navMenu");

hamburger.addEventListener("click", () => {
    navMenu.classList.toggle("active");
});

/* Mobile Dropdown Toggle */
document.querySelectorAll(".dropdown > a").forEach(link => {
    link.addEventListener("click", function (e) {
        if (window.innerWidth <= 992) {
            e.preventDefault();
            const parent = this.parentElement;
            document.querySelectorAll(".dropdown").forEach(item => {
                if (item !== parent) item.classList.remove("active");
            });
            parent.classList.toggle("active");
        }
    });
});
</script>

</body>
</html>
