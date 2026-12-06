/* preview.js - "Page Preview" menu for ALL public pages
   Load in updateinfo.html AFTER enquiry.js:  <script src="preview.js"></script> */
(function () {
    var PAGES = [
        { label: "Home",                   url: "index.html" },
        { label: "Latest News",            url: "noticeboard.php" },
        { label: "Unit Test Routine",      url: "UnitTestRoutine.php" },
        { label: "Unit Test Result",       url: "unittest_result.php" },
        { label: "Term End Routine",       url: "termend_routine_view.php" },
        { label: "Academic Grade Card",    url: "termend_result_view.php" },
        { label: "Class Topper List",      url: "class-topper.php" },
        { label: "Staff Details",          url: "staff.php" },
        { label: "Health & Hygiene",       url: "health-hygiene.php" },
        { label: "Contact (Enquiry Form)", url: "contact.html" }
    ];
    var current = PAGES[0];

    function $(id) { return document.getElementById(id); }
    function esc(t) { var d = document.createElement("div"); d.textContent = t; return d.innerHTML; }

    var css = document.createElement("style");
    css.textContent =
    ".pv-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}" +
    ".pv-tab{padding:9px 14px;border:1.5px solid #2563eb;background:#fff;color:#1e3a8a;border-radius:20px;font-size:14px;font-weight:600;cursor:pointer;transition:.2s}" +
    ".pv-tab:hover{background:#eef3ff}.pv-tab.on{background:#2563eb;color:#fff}" +
    ".pv-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px}" +
    ".pv-url{flex:1;min-width:180px;padding:9px 12px;border:1px solid #ccc;border-radius:6px;background:#f1f5f9;font-size:14px}" +
    "#pvWrap{margin:0 auto;width:100%;transition:width .3s}" +
    "#pvFrame{width:100%;height:760px;border:2px solid #2563eb;border-radius:10px;background:#fff}";
    document.head.appendChild(css);

    /* sidebar */
    var li = document.createElement("li");
    li.innerHTML =
        '<button type="button" class="side-toggle" id="pvToggle" aria-expanded="false" onclick="toggleSubmenu(\'pv\')">' +
        '<span>Page Preview</span><span class="sign" id="pvSign">+</span></button>' +
        '<ul class="side-submenu" id="pvSubmenu"><li><a href="#" id="menuPv" onclick="showView(\'allpreview\'); return false;">Preview All Pages</a></li></ul>';
    document.querySelector(".side-menu").appendChild(li);

    /* panel */
    var panel = document.createElement("div");
    panel.className = "panel"; panel.id = "pvPanel";
    panel.innerHTML =
        '<div class="list-box"><h2>Page Preview &ndash; All Pages</h2>' +
        '<div class="pv-tabs" id="pvTabs"></div>' +
        '<div class="pv-bar">' +
          '<input class="pv-url" id="pvUrl" readonly aria-label="Current page">' +
          '<button type="button" class="tool-btn tool-add" id="pvReload">&#8635; Reload</button>' +
          '<button type="button" class="tool-btn tool-screen" data-w="100%">Desktop</button>' +
          '<button type="button" class="tool-btn tool-screen" data-w="768px">Tablet</button>' +
          '<button type="button" class="tool-btn tool-screen" data-w="400px">Mobile</button>' +
          '<a class="tool-btn" id="pvOpen" style="background:#6b7280" target="_blank">Open in new tab</a>' +
        '</div>' +
        '<div id="pvWrap"><iframe id="pvFrame" title="Page preview"></iframe></div></div>';
    document.querySelector(".content-area").appendChild(panel);

    $("pvTabs").innerHTML = PAGES.map(function (p, i) {
        return '<button type="button" class="pv-tab" data-i="' + i + '">' + esc(p.label) + '</button>';
    }).join("");

    function load() {
        $("pvUrl").value = current.url;
        $("pvOpen").href = current.url;
        $("pvFrame").src = current.url + (current.url.indexOf("?") > -1 ? "&" : "?") + "_=" + Date.now();
        document.querySelectorAll(".pv-tab").forEach(function (b) {
            b.classList.toggle("on", PAGES[b.dataset.i] === current);
        });
    }

    $("pvTabs").addEventListener("click", function (e) {
        var b = e.target.closest(".pv-tab");
        if (b) { current = PAGES[b.dataset.i]; load(); }
    });
    $("pvReload").addEventListener("click", load);
    panel.querySelectorAll("[data-w]").forEach(function (b) {
        b.addEventListener("click", function () { $("pvWrap").style.width = b.dataset.w; });
    });

    /* extend showView */
    var prev = window.showView;
    window.showView = function (view) {
        panel.classList.remove("active");
        $("menuPv").classList.remove("active");
        if (view !== "allpreview") { prev(view); return; }

        document.querySelectorAll(".content-area > .panel").forEach(function (p) { p.classList.remove("active"); });
        document.querySelectorAll(".side-submenu a.active").forEach(function (a) { a.classList.remove("active"); });
        $("pvSubmenu").classList.add("open");
        $("pvSign").innerHTML = "&minus;";
        $("pvToggle").setAttribute("aria-expanded", "true");
        panel.classList.add("active");
        $("menuPv").classList.add("active");
        load();
    };

    /* optional deep link: updateinfo.html?view=allpreview&page=staff.php */
    window.openPagePreview = function (url) {
        var p = PAGES.filter(function (x) { return x.url === url; })[0];
        if (p) { current = p; }
        window.showView("allpreview");
    };
})();
