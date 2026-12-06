/* =====================================================================
   Academic Performance: Term End Routine + Term End Result
   Load AFTER the main inline <script> of updateinfo.html:
       <script src="termend.js"></script>
   Uses from the main script: showView, esc, UT_CLASSES, UT_SUBJECTS
   This file is attached or Linked with updateinfo.html for Academic Performance SubMenu 
   in Login Page.
===================================================================== */
(function () {
    "use strict";

    var TER_API  = "termend_routine_api.php";
    var TRES_API = "termend_result_api.php";

    var TE_TERMS = ["Term I", "Term II"];
    var TE_CO    = ["Games", "Art / Craft", "Music / Dance", "English Reading", "Hindi Reading"];
    var TE_PT    = ["Confidence", "Home Work", "Class Work", "Care of Belonging", "Neatness",
                    "Regularity and Punctuality", "Self Control", "Respect for Other Property",
                    "Parents Co-operation"];
    var DAYS     = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];

    function $(id) { return document.getElementById(id); }

    /* ================= VIEW SWITCHING (extends showView) ================= */
    var TE_VIEWS = {
        terform:   ["terFormPanel",   "menuTerForm"],
        tertable:  ["terTablePanel",  "menuTerTable"],
        tresform:  ["tresFormPanel",  "menuTresForm"],
        trestable: ["tresTablePanel", "menuTresTable"]
    };

    var baseShowView = window.showView;

    window.showView = function (view) {
        baseShowView(view);   // handles all the old panels (turns them off for te views)

        Object.keys(TE_VIEWS).forEach(function (key) {
            var on = (key === view);
            $(TE_VIEWS[key][0]).classList.toggle("active", on);
            $(TE_VIEWS[key][1]).classList.toggle("active", on);
        });

        if (TE_VIEWS[view]) {
            $("teSubmenu").classList.add("open");
            $("teSign").innerHTML = "&minus;";
            $("teToggle").setAttribute("aria-expanded", "true");
        }

        if (view === "tertable")  { loadTerTable(); }
        if (view === "trestable") { loadTresTable(); }
    };

    /* ================= SMALL HELPERS ================= */
    function fillSelect(id, list, placeholder) {
        $(id).innerHTML = '<option value="">' + placeholder + '</option>' +
            list.map(function (v) { return '<option value="' + v + '">' + v + '</option>'; }).join("");
    }

    // Select-all / delete-selected button logic for a table
    function makeSelection(allId, bodyId, cls, btnId) {
        var body = $(bodyId), all = $(allId), btn = $(btnId);

        function update() {
            var checks  = body.querySelectorAll("." + cls);
            var checked = body.querySelectorAll("." + cls + ":checked");
            checks.forEach(function (cb) { cb.closest("tr").classList.toggle("row-selected", cb.checked); });
            btn.disabled = (checked.length === 0);
            btn.textContent = checked.length > 0 ? "Delete Selected (" + checked.length + ")" : "Delete Selected";
            all.checked = (checks.length > 0 && checked.length === checks.length);
        }

        all.addEventListener("change", function () {
            var s = this.checked;
            body.querySelectorAll("." + cls).forEach(function (cb) { cb.checked = s; });
            update();
        });
        body.addEventListener("change", function (e) {
            if (e.target.classList.contains(cls)) { update(); }
        });
        return update;
    }

    async function postForm(api, fd) {
        var res = await fetch(api, { method: "POST", body: fd });
        return res.json();
    }

    async function getJson(api) {
        var res = await fetch(api + "?format=json&_=" + Date.now(), { cache: "no-store" });
        if (!res.ok) { throw new Error("HTTP " + res.status); }
        var data = await res.json();
        if (!data.success) { throw new Error(data.message || "Failed to load"); }
        return data;
    }

    async function deleteIds(api, ids, message, reload) {
        if (!confirm(message)) { return; }
        var fd = new FormData();
        fd.append("action", "delete");
        ids.forEach(function (id) { fd.append("ids[]", id); });
        try {
            var data = await postForm(api, fd);
            if (!data.success) { throw new Error(data.message || "Delete failed"); }
            reload();
        } catch (err) {
            alert("Could not delete: " + err.message);
        }
    }

    function checkedIds(bodyId, cls) {
        return Array.prototype.map.call($(bodyId).querySelectorAll("." + cls + ":checked"),
            function (cb) { return cb.value; });
    }

    function showMsg(el, text, ok) {
        el.textContent = text;
        el.style.color = ok ? "#16a34a" : "#dc2626";
    }

    /* =====================================================================
       TERM END ROUTINE
    ===================================================================== */
    var terRoutines = [];

    fillSelect("ter_term",    TE_TERMS,    "Select term");
    fillSelect("ter_class",   UT_CLASSES,  "Select class");
    fillSelect("ter_subject", UT_SUBJECTS, "Select subject");

    $("ter_date").addEventListener("change", function () {
        $("ter_day").value = this.value ? DAYS[new Date(this.value + "T00:00:00").getDay()] : "";
    });

    window.terResetForm = function () {
        $("terForm").reset();
        $("ter_id").value = "";
        $("ter_day").value = "";
        $("terFormTitle").textContent = "Term End Routine";
        $("terSaveBtn").textContent = "Save Routine";
        $("terMsg").textContent = "";
    };

    window.terAdd = function () { window.terResetForm(); window.showView("terform"); };

    var terUpdateSel = makeSelection("terSelectAll", "terBody", "ter-check", "terDeleteBtn");

    async function loadTerTable() {
        var body = $("terBody");
        body.innerHTML = '<tr><td colspan="9" class="no-data">Loading...</td></tr>';
        try {
            var data = await getJson(TER_API);
            terRoutines = data.routines;
            renderTerTable();
        } catch (err) {
            body.innerHTML = '<tr><td colspan="9" class="no-data">Unable to load routine. ' +
                'Open this page through http://localhost/ and check termend_db.php.</td></tr>';
        }
    }

    function renderTerTable() {
        var body = $("terBody");
        if (terRoutines.length === 0) {
            body.innerHTML = '<tr><td colspan="9" class="no-data">No routine added yet.</td></tr>';
            terUpdateSel();
            return;
        }
        body.innerHTML = terRoutines.map(function (r) {
            return '<tr>' +
                '<td class="col-select"><input type="checkbox" class="ter-check" value="' + r.id + '"></td>' +
                '<td>20' + esc(r.session_from) + '-20' + esc(r.session_to) + '</td>' +
                '<td>' + esc(r.term) + '</td>' +
                '<td>' + esc(r.class_name) + '</td>' +
                '<td>' + esc(r.subject) + '</td>' +
                '<td>' + esc(r.date_display) + '</td>' +
                '<td>' + esc(r.test_day) + '</td>' +
                '<td>' + esc(r.time_display) + '</td>' +
                '<td class="col-actions">' +
                    '<button type="button" class="act-btn act-edit" data-id="' + r.id + '">Edit</button>' +
                    '<button type="button" class="act-btn act-delete" data-id="' + r.id + '">Delete</button>' +
                '</td></tr>';
        }).join("");
        terUpdateSel();
    }

    $("terForm").addEventListener("submit", async function (e) {
        e.preventDefault();
        var msg = $("terMsg");
        var fd = new FormData(this);
        fd.append("action", "save");
        try {
            var data = await postForm(TER_API, fd);
            showMsg(msg, data.message, data.success);
            if (data.success) { window.terResetForm(); window.showView("tertable"); }
        } catch (err) {
            showMsg(msg, "Could not save. Please try again.", false);
        }
    });

    function terEdit(id) {
        var r = terRoutines.find(function (x) { return x.id === id; });
        if (!r) { return; }
        $("ter_id").value      = r.id;
        $("ter_s1").value      = r.session_from;
        $("ter_s2").value      = r.session_to;
        $("ter_term").value    = r.term;
        $("ter_class").value   = r.class_name;
        $("ter_subject").value = r.subject;
        $("ter_date").value    = r.exam_date;
        $("ter_day").value     = r.test_day;
        $("ter_from").value    = r.time_from;
        $("ter_to").value      = r.time_to;
        $("terFormTitle").textContent = "Edit Term End Routine";
        $("terSaveBtn").textContent   = "Update Routine";
        $("terMsg").textContent = "";
        window.showView("terform");
    }

    window.terDeleteSelected = function () {
        var ids = checkedIds("terBody", "ter-check");
        if (ids.length === 0) { return; }
        deleteIds(TER_API, ids, "Delete " + ids.length + " selected routine(s)?", loadTerTable);
    };

    $("terBody").addEventListener("click", function (e) {
        var btn = e.target.closest("button[data-id]");
        if (!btn) { return; }
        var id = parseInt(btn.getAttribute("data-id"), 10);
        if (btn.classList.contains("act-edit")) { terEdit(id); }
        if (btn.classList.contains("act-delete")) {
            deleteIds(TER_API, [id], "Delete this routine?", loadTerTable);
        }
    });

    /* =====================================================================
       TERM END RESULT  (Academic Performance Grade Card)
    ===================================================================== */
    var tresResults = [];

    $("tresClassList").innerHTML =
        UT_CLASSES.map(function (c) { return '<option value="' + c + '">'; }).join("");

    // 1. Scholastic rows: UT1(20) | Term1(80) | Total(100) | UT2(20) | Term2(80) | Total(100)
    $("tresMarksBody").innerHTML = UT_SUBJECTS.map(function (s, i) {
        return '<tr><td><strong>' + s + '</strong></td>' +
            '<td><input type="number" class="mark" id="te_ut1_' + i + '" data-max="20" min="0" max="20" step="0.5"></td>' +
            '<td><input type="number" class="mark" id="te_t1_'  + i + '" data-max="80" min="0" max="80" step="0.5"></td>' +
            '<td><input type="text" class="mark" id="te_tot1_'  + i + '" readonly tabindex="-1"></td>' +
            '<td><input type="number" class="mark" id="te_ut2_' + i + '" data-max="20" min="0" max="20" step="0.5"></td>' +
            '<td><input type="number" class="mark" id="te_t2_'  + i + '" data-max="80" min="0" max="80" step="0.5"></td>' +
            '<td><input type="text" class="mark" id="te_tot2_'  + i + '" readonly tabindex="-1"></td></tr>';
    }).join("");

    // 2. Co-curricular rows
    $("tresCoBody").innerHTML = TE_CO.map(function (c, i) {
        return '<tr><td><strong>' + c + '</strong></td>' +
            '<td><input type="text" class="grade" id="te_co1_' + i + '" maxlength="10"></td>' +
            '<td><input type="text" class="grade" id="te_co2_' + i + '" maxlength="10"></td></tr>';
    }).join("");

    // 4. Personality rows
    $("tresPtBody").innerHTML = TE_PT.map(function (p, i) {
        return '<tr><td style="text-align:center">' + (i + 1) + '</td><td>' + p + '</td>' +
            '<td><input type="text" class="grade" id="te_pt1_' + i + '" maxlength="10"></td>' +
            '<td><input type="text" class="grade" id="te_pt2_' + i + '" maxlength="10"></td></tr>';
    }).join("");

    function num(id) {
        var v = $(id).value;
        return v === "" ? null : parseFloat(v);
    }

    // Auto-calculate totals and percentages
    function tresCalc() {
        var sum1 = 0, sum2 = 0;

        UT_SUBJECTS.forEach(function (s, i) {
            var a = num("te_ut1_" + i), b = num("te_t1_" + i);
            var c = num("te_ut2_" + i), d = num("te_t2_" + i);
            var t1 = (a === null && b === null) ? null : (a || 0) + (b || 0);
            var t2 = (c === null && d === null) ? null : (c || 0) + (d || 0);
            $("te_tot1_" + i).value = (t1 === null) ? "" : t1;
            $("te_tot2_" + i).value = (t2 === null) ? "" : t2;
            sum1 += t1 || 0;
            sum2 += t2 || 0;
        });

        var full = UT_SUBJECTS.length * 100;
        $("tres_tot1").value = sum1;
        $("tres_tot2").value = sum2;
        $("tres_pct1").value = (sum1 * 100 / full).toFixed(2) + " %";
        $("tres_pct2").value = (sum2 * 100 / full).toFixed(2) + " %";
    }

    $("tresMarksBody").addEventListener("input", function (e) {
        var t = e.target;
        if (t.dataset.max && t.value !== "" && parseFloat(t.value) > parseFloat(t.dataset.max)) {
            t.value = t.dataset.max;   // never allow more than the maximum
        }
        tresCalc();
    });

    window.tresResetForm = function () {
        $("tresForm").reset();
        $("tres_id").value = "";
        $("tresFormTitle").textContent = "Term End Result";
        $("tresSaveBtn").textContent = "Submit";
        $("tresMsg").textContent = "";
        tresCalc();
    };

    window.tresAdd = function () { window.tresResetForm(); window.showView("tresform"); };

    var tresUpdateSel = makeSelection("tresSelectAll", "tresBody", "tres-check", "tresDeleteBtn");

    async function loadTresTable() {
        var body = $("tresBody");
        body.innerHTML = '<tr><td colspan="11" class="no-data">Loading...</td></tr>';
        try {
            var data = await getJson(TRES_API);
            tresResults = data.results;
            renderTresTable();
        } catch (err) {
            body.innerHTML = '<tr><td colspan="11" class="no-data">Unable to load results. ' +
                'Open this page through http://localhost/ and check termend_db.php.</td></tr>';
        }
    }

    function renderTresTable() {
        var body = $("tresBody");
        if (tresResults.length === 0) {
            body.innerHTML = '<tr><td colspan="11" class="no-data">No results added yet.</td></tr>';
            tresUpdateSel();
            return;
        }
        body.innerHTML = tresResults.map(function (r) {
            return '<tr>' +
                '<td class="col-select"><input type="checkbox" class="tres-check" value="' + r.id + '"></td>' +
                '<td>20' + esc(r.session_from) + '-20' + esc(r.session_to) + '</td>' +
                '<td>' + esc(r.student_name) + '</td>' +
                '<td>' + esc(r.class_name) + '</td>' +
                '<td>' + esc(r.roll_no) + '</td>' +
                '<td>' + esc(r.father_name) + '</td>' +
                '<td>' + esc(r.total_t1) + ' / ' + esc(r.pct_t1) + '%</td>' +
                '<td>' + esc(r.total_t2) + ' / ' + esc(r.pct_t2) + '%</td>' +
                '<td>' + esc(r.total_attendance) + ' / ' + esc(r.working_days) + '</td>' +
                '<td>' + esc(r.promoted_class) + '</td>' +
                '<td class="col-actions">' +
                    '<button type="button" class="act-btn act-edit" data-id="' + r.id + '">Edit</button>' +
                    '<button type="button" class="act-btn act-delete" data-id="' + r.id + '">Delete</button>' +
                '</td></tr>';
        }).join("");
        tresUpdateSel();
    }

    $("tresForm").addEventListener("submit", async function (e) {
        e.preventDefault();
        var msg = $("tresMsg");
        var fd = new FormData(this);
        fd.append("action", "save");

        var marks = {}, co = {}, pt = {};
        UT_SUBJECTS.forEach(function (s, i) {
            marks[s] = {
                ut1: $("te_ut1_" + i).value, t1: $("te_t1_" + i).value,
                ut2: $("te_ut2_" + i).value, t2: $("te_t2_" + i).value
            };
        });
        TE_CO.forEach(function (c, i) {
            co[c] = { t1: $("te_co1_" + i).value, t2: $("te_co2_" + i).value };
        });
        TE_PT.forEach(function (p, i) {
            pt[p] = { t1: $("te_pt1_" + i).value, t2: $("te_pt2_" + i).value };
        });
        fd.append("marks", JSON.stringify(marks));
        fd.append("cocurricular", JSON.stringify(co));
        fd.append("personality", JSON.stringify(pt));

        try {
            var data = await postForm(TRES_API, fd);
            showMsg(msg, data.message, data.success);
            if (data.success) { window.tresResetForm(); window.showView("trestable"); }
        } catch (err) {
            showMsg(msg, "Could not save. Please try again.", false);
        }
    });

    function tresEdit(id) {
        var r = tresResults.find(function (x) { return x.id === id; });
        if (!r) { return; }

        $("tres_id").value     = r.id;
        $("tres_s1").value     = r.session_from;
        $("tres_s2").value     = r.session_to;
        $("tres_name").value   = r.student_name;
        $("tres_father").value = r.father_name;
        $("tres_class").value  = r.class_name;
        $("tres_roll").value   = r.roll_no;
        $("tres_att").value    = r.total_attendance;
        $("tres_work").value   = r.working_days;
        $("tres_rem1").value   = r.remark_t1 || "";
        $("tres_rem2").value   = r.remark_t2 || "";
        $("tres_promo").value  = r.promoted_class || "";

        function val(x) { return (x === undefined || x === null) ? "" : x; }

        UT_SUBJECTS.forEach(function (s, i) {
            var m = (r.marks && r.marks[s]) || {};
            $("te_ut1_" + i).value = val(m.ut1);
            $("te_t1_"  + i).value = val(m.t1);
            $("te_ut2_" + i).value = val(m.ut2);
            $("te_t2_"  + i).value = val(m.t2);
        });
        TE_CO.forEach(function (c, i) {
            var g = (r.cocurricular && r.cocurricular[c]) || {};
            $("te_co1_" + i).value = val(g.t1);
            $("te_co2_" + i).value = val(g.t2);
        });
        TE_PT.forEach(function (p, i) {
            var g = (r.personality && r.personality[p]) || {};
            $("te_pt1_" + i).value = val(g.t1);
            $("te_pt2_" + i).value = val(g.t2);
        });

        tresCalc();
        $("tresFormTitle").textContent = "Edit Term End Result";
        $("tresSaveBtn").textContent   = "Update";
        $("tresMsg").textContent = "";
        window.showView("tresform");
    }

    window.tresDeleteSelected = function () {
        var ids = checkedIds("tresBody", "tres-check");
        if (ids.length === 0) { return; }
        deleteIds(TRES_API, ids, "Delete " + ids.length + " selected result(s)?", loadTresTable);
    };

    $("tresBody").addEventListener("click", function (e) {
        var btn = e.target.closest("button[data-id]");
        if (!btn) { return; }
        var id = parseInt(btn.getAttribute("data-id"), 10);
        if (btn.classList.contains("act-edit")) { tresEdit(id); }
        if (btn.classList.contains("act-delete")) {
            deleteIds(TRES_API, [id], "Delete this result?", loadTresTable);
        }
    });

    tresCalc();
})();
