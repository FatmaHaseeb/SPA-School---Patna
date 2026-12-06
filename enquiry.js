/* enquiry.js - School Dashboard (Enquiry Form data + page preview)
   Load in updateinfo.html AFTER staffhealth.js:  <script src="enquiry.js"></script>
   It adds its own sidebar menu and panels, so no other HTML edits are needed. */
(function () {
    var API = "enquiry.php";
    var rows = [];

    function esc(t) {
        var d = document.createElement("div");
        d.textContent = (t === null || t === undefined) ? "" : t;
        return d.innerHTML;
    }
    function $(id) { return document.getElementById(id); }

    /* ---------- styles ---------- */
    var css = document.createElement("style");
    css.textContent =
    ".enq-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:20px}" +
    ".enq-stat{padding:14px 16px;border-radius:10px;background:#f8fafc;border-left:5px solid #2563eb}" +
    ".enq-stat b{display:block;font-size:26px;color:#1e3a8a}.enq-stat span{font-size:13px;color:#555}" +
    ".enq-stat.s-new{border-color:#f59e0b}.enq-stat.s-con{border-color:#7c3aed}.enq-stat.s-clo{border-color:#16a34a}.enq-stat.s-today{border-color:#dc2626}" +
    ".enq-filter{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}" +
    ".enq-filter input,.enq-filter select{padding:10px 12px;border:1px solid #ccc;border-radius:6px;font-size:14px}" +
    ".enq-filter input{flex:1;min-width:200px}" +
    ".st-sel{padding:6px 8px;border-radius:6px;border:1px solid #ccc;font-weight:600;font-size:13px}" +
    ".st-New{background:#fff4dc}.st-Contacted{background:#efe6ff}.st-Closed{background:#e2f6e9}" +
    ".enq-prev-bar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}" +
    ".enq-frame-wrap{margin:0 auto;transition:width .3s;width:100%;max-width:100%}" +
    "#enqFrame{width:100%;height:720px;border:2px solid #2563eb;border-radius:10px;background:#fff}";
    document.head.appendChild(css);

    /* ---------- sidebar menu ---------- */
    var li = document.createElement("li");
    li.innerHTML =
        '<button type="button" class="side-toggle" id="enqToggle" aria-expanded="false" onclick="toggleSubmenu(\'enq\')">' +
        '<span>School Dashboard</span><span class="sign" id="enqSign">+</span></button>' +
        '<ul class="side-submenu" id="enqSubmenu">' +
        '<li><a href="#" id="menuEnqBoard" onclick="showView(\'enqboard\'); return false;">Enquiry Dashboard</a></li>' +
        '<li><a href="#" id="menuEnqPrev" onclick="showView(\'enqpreview\'); return false;">Contact Page Preview</a></li>' +
        '</ul>';
    document.querySelector(".side-menu").appendChild(li);

    /* ---------- panels ---------- */
    var main = document.querySelector(".content-area");

    var board = document.createElement("div");
    board.className = "panel"; board.id = "enqBoardPanel";
    board.innerHTML =
        '<div class="list-box"><h2>School Dashboard &ndash; Enquiry Form</h2>' +
        '<div class="enq-stats" id="enqStats"></div>' +
        '<div class="list-toolbar">' +
          '<button type="button" class="tool-btn tool-add" id="enqRefreshBtn">&#8635; Refresh</button>' +
          '<a href="contact.html" class="tool-btn tool-screen" target="_blank">Show Screen</a>' +
          '<button type="button" class="tool-btn" style="background:#7c3aed" onclick="showView(\'enqpreview\')">Preview Page</button>' +
          '<button type="button" class="tool-btn tool-delsel" id="enqDeleteBtn" disabled>Delete Selected</button>' +
        '</div>' +
        '<div class="enq-filter">' +
          '<input type="search" id="enqSearch" placeholder="Search name, phone, class, message...">' +
          '<select id="enqStatusFilter"><option value="">All status</option><option>New</option><option>Contacted</option><option>Closed</option></select>' +
        '</div>' +
        '<div class="table-wrap"><table class="ann-table" style="min-width:1100px"><thead><tr>' +
          '<th class="col-select"><input type="checkbox" id="enqSelectAll" title="Select all"></th>' +
          '<th>#</th><th>ID / Name</th><th>DOB</th><th>Class</th><th>Phone</th><th>Address</th><th>Message</th><th>Received</th><th>Status</th><th>Actions</th>' +
        '</tr></thead><tbody id="enqBody"><tr><td colspan="11" class="no-data">Loading...</td></tr></tbody></table></div></div>';
    main.appendChild(board);

    var prev = document.createElement("div");
    prev.className = "panel"; prev.id = "enqPreviewPanel";
    prev.innerHTML =
        '<div class="list-box"><h2>Page Preview (contact.html)</h2>' +
        '<div class="enq-prev-bar">' +
          '<button type="button" class="tool-btn tool-add" id="enqPrevReload">&#8635; Reload preview</button>' +
          '<button type="button" class="tool-btn tool-screen" data-w="100%">Desktop</button>' +
          '<button type="button" class="tool-btn tool-screen" data-w="400px">Mobile</button>' +
          '<a href="contact.html" class="tool-btn" style="background:#6b7280" target="_blank">Open in new tab</a>' +
        '</div>' +
        '<div class="enq-frame-wrap" id="enqFrameWrap"><iframe id="enqFrame" title="Contact page preview"></iframe></div></div>';
    main.appendChild(prev);

    /* ---------- extend showView ---------- */
    var prevShowView = window.showView;
    window.showView = function (view) {
        var mine = (view === "enqboard" || view === "enqpreview");
        board.classList.remove("active"); prev.classList.remove("active");
        $("menuEnqBoard").classList.remove("active"); $("menuEnqPrev").classList.remove("active");

        if (!mine) { prevShowView(view); return; }

        document.querySelectorAll(".content-area > .panel").forEach(function (p) { p.classList.remove("active"); });
        document.querySelectorAll(".side-submenu a.active").forEach(function (a) { a.classList.remove("active"); });

        $("enqSubmenu").classList.add("open");
        $("enqSign").innerHTML = "&minus;";
        $("enqToggle").setAttribute("aria-expanded", "true");

        if (view === "enqboard") {
            board.classList.add("active"); $("menuEnqBoard").classList.add("active"); load();
        } else {
            prev.classList.add("active"); $("menuEnqPrev").classList.add("active"); reloadPreview();
        }
    };

    /* ---------- data ---------- */
    async function load() {
        $("enqBody").innerHTML = '<tr><td colspan="11" class="no-data">Loading...</td></tr>';
        try {
            var res = await fetch(API + "?_=" + Date.now(), { cache: "no-store" });
            var data = await res.json();
            if (!data.success) { throw new Error(data.message); }
            rows = data.enquiries;
            renderStats(data.stats);
            render();
        } catch (err) {
            $("enqBody").innerHTML = '<tr><td colspan="11" class="no-data">Unable to load enquiries. ' +
                'Open this page through http://localhost/ and check that enquiry.sql is imported.</td></tr>';
        }
    }

    function renderStats(s) {
        function n(v) { return Number(v || 0); }
        $("enqStats").innerHTML =
            '<div class="enq-stat"><b>' + n(s.total) + '</b><span>Total enquiries</span></div>' +
            '<div class="enq-stat s-today"><b>' + n(s.today) + '</b><span>Received today</span></div>' +
            '<div class="enq-stat s-new"><b>' + n(s.new_count) + '</b><span>New</span></div>' +
            '<div class="enq-stat s-con"><b>' + n(s.contacted) + '</b><span>Contacted</span></div>' +
            '<div class="enq-stat s-clo"><b>' + n(s.closed) + '</b><span>Closed</span></div>';
    }

    function render() {
        var q = $("enqSearch").value.trim().toLowerCase();
        var st = $("enqStatusFilter").value;
        var list = rows.filter(function (r) {
            if (st && r.status !== st) { return false; }
            return !q || [r.student_name, r.phone, r.student_class, r.address, r.message]
                .join(" ").toLowerCase().indexOf(q) > -1;
        });

        if (!list.length) {
            $("enqBody").innerHTML = '<tr><td colspan="11" class="no-data">No enquiries found.</td></tr>';
            updateSel(); return;
        }

        $("enqBody").innerHTML = list.map(function (r, i) {
            var opts = ["New", "Contacted", "Closed"].map(function (s) {
                return '<option' + (s === r.status ? " selected" : "") + '>' + s + '</option>';
            }).join("");
            return '<tr>' +
                '<td class="col-select"><input type="checkbox" class="enq-check" value="' + r.id + '"></td>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + esc(r.student_name) + '</td>' +
                '<td>' + esc(r.dob) + '</td>' +
                '<td>' + esc(r.student_class) + '</td>' +
                '<td>' + esc(r.phone) + '</td>' +
                '<td class="ann-text">' + esc(r.address) + '</td>' +
                '<td class="ann-text">' + esc(r.message) + '</td>' +
                '<td>' + esc(r.created_at) + '</td>' +
                '<td><select class="st-sel st-' + r.status + '" data-id="' + r.id + '">' + opts + '</select></td>' +
                '<td class="col-actions"><button type="button" class="act-btn act-delete" data-id="' + r.id + '">Delete</button></td>' +
                '</tr>';
        }).join("");
        updateSel();
    }

    function updateSel() {
        var checks = document.querySelectorAll(".enq-check");
        var on = document.querySelectorAll(".enq-check:checked");
        checks.forEach(function (c) { c.closest("tr").classList.toggle("row-selected", c.checked); });
        $("enqDeleteBtn").disabled = on.length === 0;
        $("enqDeleteBtn").textContent = on.length ? "Delete Selected (" + on.length + ")" : "Delete Selected";
        $("enqSelectAll").checked = checks.length > 0 && on.length === checks.length;
    }

    async function post(fd) {
        var res = await fetch(API, { method: "POST", body: fd });
        return res.json();
    }

    async function del(ids, msg) {
        if (!confirm(msg)) { return; }
        var fd = new FormData(); fd.append("action", "delete");
        ids.forEach(function (i) { fd.append("ids[]", i); });
        try {
            var d = await post(fd);
            if (!d.success) { throw new Error(d.message); }
            load();
        } catch (e) { alert("Could not delete: " + e.message); }
    }

    /* ---------- events ---------- */
    $("enqRefreshBtn").addEventListener("click", load);
    $("enqSearch").addEventListener("input", render);
    $("enqStatusFilter").addEventListener("change", render);

    $("enqSelectAll").addEventListener("change", function () {
        var s = this.checked;
        document.querySelectorAll(".enq-check").forEach(function (c) { c.checked = s; });
        updateSel();
    });

    $("enqDeleteBtn").addEventListener("click", function () {
        var ids = Array.from(document.querySelectorAll(".enq-check:checked")).map(function (c) { return c.value; });
        if (ids.length) { del(ids, "Delete " + ids.length + " selected enquiry(ies)?"); }
    });

    $("enqBody").addEventListener("change", async function (e) {
        if (e.target.classList.contains("enq-check")) { updateSel(); return; }
        if (e.target.classList.contains("st-sel")) {
            var fd = new FormData();
            fd.append("action", "status"); fd.append("id", e.target.dataset.id); fd.append("status", e.target.value);
            try { var d = await post(fd); if (!d.success) { throw new Error(d.message); } load(); }
            catch (err) { alert("Could not update: " + err.message); }
        }
    });

    $("enqBody").addEventListener("click", function (e) {
        var b = e.target.closest(".act-delete");
        if (b) { del([b.dataset.id], "Delete this enquiry?"); }
    });

    /* preview */
    function reloadPreview() { $("enqFrame").src = "contact.html?_=" + Date.now(); }
    $("enqPrevReload").addEventListener("click", reloadPreview);
    prev.querySelectorAll("[data-w]").forEach(function (b) {
        b.addEventListener("click", function () { $("enqFrameWrap").style.width = b.dataset.w; });
    });
})();
