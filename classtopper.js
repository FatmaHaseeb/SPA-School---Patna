/* Class Topper admin (uses class_topper.php).
   Must load AFTER the main script and termend.js: needs showView, esc, UT_CLASSES. */
(function () {
    const API = "class_topper.php";
    let toppers = [];

    /* ---------- extend showView ---------- */
    const baseShowView = window.showView;
    window.showView = function (view) {
        const ct = { ctform: ["ctFormPanel", "menuCtForm"], cttable: ["ctTablePanel", "menuCtTable"] };

        // always switch our panels off first
        Object.keys(ct).forEach(function (k) {
            document.getElementById(ct[k][0]).classList.remove("active");
            document.getElementById(ct[k][1]).classList.remove("active");
        });

        if (!ct[view]) { baseShowView(view); return; }

        // switch every other panel / menu link off, then ours on
        document.querySelectorAll(".panel").forEach(function (p) { p.classList.remove("active"); });
        document.querySelectorAll(".side-submenu a").forEach(function (a) { a.classList.remove("active"); });
        document.getElementById(ct[view][0]).classList.add("active");
        document.getElementById(ct[view][1]).classList.add("active");

        document.getElementById("ctSubmenu").classList.add("open");
        document.getElementById("ctSign").innerHTML = "&minus;";
        document.getElementById("ctToggle").setAttribute("aria-expanded", "true");

        if (view === "cttable") { loadTable(); }
    };

    /* ---------- form ---------- */
    document.getElementById("ct_class").innerHTML =
        '<option value="">Select class</option>' +
        UT_CLASSES.map(function (c) { return '<option value="' + c + '">' + c + '</option>'; }).join("");

    const preview = document.getElementById("ct_preview");

    function setPreview(src) {
        if (src) { preview.src = src; preview.style.display = "block"; }
        else     { preview.removeAttribute("src"); preview.style.display = "none"; }
    }

    document.getElementById("ct_photo").addEventListener("change", function () {
        const f = this.files[0];
        setPreview(f ? URL.createObjectURL(f) : "");
    });

    window.ctResetForm = function () {
        document.getElementById("ctForm").reset();
        document.getElementById("ct_id").value = "";
        document.getElementById("ctFormTitle").textContent = "Class Topper";
        document.getElementById("ctSaveBtn").textContent = "Save Topper";
        document.getElementById("ctMsg").textContent = "";
        setPreview("");
    };

    window.ctAdd = function () { ctResetForm(); showView("ctform"); };

    document.getElementById("ctForm").addEventListener("submit", async function (e) {
        e.preventDefault();
        const msg = document.getElementById("ctMsg");
        const fd = new FormData(this);
        fd.append("action", "save");

        try {
            const res  = await fetch(API, { method: "POST", body: fd });
            const data = await res.json();
            msg.textContent = data.message;
            msg.style.color = data.success ? "#16a34a" : "#dc2626";
            if (data.success) { ctResetForm(); showView("cttable"); }
        } catch (err) {
            msg.textContent = "Could not save. Please try again.";
            msg.style.color = "#dc2626";
        }
    });

    /* ---------- table ---------- */
    async function loadTable() {
        const body = document.getElementById("ctBody");
        body.innerHTML = '<tr><td colspan="8" class="no-data">Loading...</td></tr>';
        try {
            const res  = await fetch(API + "?_=" + Date.now(), { cache: "no-store" });
            const data = await res.json();
            if (!data.success) { throw new Error(data.message); }
            toppers = data.toppers;
            render();
        } catch (err) {
            body.innerHTML = '<tr><td colspan="8" class="no-data">Unable to load toppers. ' +
                             'Open this page through http://localhost/ and check class_topper.php.</td></tr>';
        }
    }

    function render() {
        const body = document.getElementById("ctBody");
        if (toppers.length === 0) {
            body.innerHTML = '<tr><td colspan="8" class="no-data">No toppers added yet.</td></tr>';
            updateSelection();
            return;
        }
        body.innerHTML = toppers.map(function (t) {
            return `
            <tr>
                <td class="col-select"><input type="checkbox" class="ct-check" value="${t.id}"></td>
                <td><img src="${esc(t.photo_url)}" alt="${esc(t.student_name)}"
                         style="width:56px;height:56px;object-fit:cover;border-radius:50%;border:2px solid #2563eb;"></td>
                <td>20${esc(t.session_from)}-20${esc(t.session_to)}</td>
                <td>${esc(t.class_name)}</td>
                <td>${esc(t.roll_no)}</td>
                <td>${esc(t.student_name)}</td>
                <td>${t.percentage === null ? "-" : esc(t.percentage)}</td>
                <td class="col-actions">
                    <button type="button" class="act-btn act-edit"   data-id="${t.id}">Edit</button>
                    <button type="button" class="act-btn act-delete" data-id="${t.id}">Delete</button>
                </td>
            </tr>`;
        }).join("");
        updateSelection();
    }

    function edit(id) {
        const t = toppers.find(function (x) { return x.id === id; });
        if (!t) { return; }
        document.getElementById("ct_id").value    = t.id;
        document.getElementById("ct_s1").value    = t.session_from;
        document.getElementById("ct_s2").value    = t.session_to;
        document.getElementById("ct_class").value = t.class_name;
        document.getElementById("ct_roll").value  = t.roll_no;
        document.getElementById("ct_name").value  = t.student_name;
        document.getElementById("ct_pct").value   = t.percentage === null ? "" : t.percentage;
        document.getElementById("ct_photo").value = "";
        setPreview(t.photo_url);
        document.getElementById("ctFormTitle").textContent = "Edit Class Topper";
        document.getElementById("ctSaveBtn").textContent   = "Update Topper";
        document.getElementById("ctMsg").textContent = "";
        showView("ctform");
    }

    async function del(ids, message) {
        if (!confirm(message)) { return; }
        const fd = new FormData();
        fd.append("action", "delete");
        ids.forEach(function (id) { fd.append("ids[]", id); });
        try {
            const res  = await fetch(API, { method: "POST", body: fd });
            const data = await res.json();
            if (!data.success) { throw new Error(data.message); }
            loadTable();
        } catch (err) { alert("Could not delete: " + err.message); }
    }

    window.ctDeleteSelected = function () {
        const ids = Array.from(document.querySelectorAll(".ct-check:checked"))
                         .map(function (cb) { return cb.value; });
        if (ids.length) { del(ids, "Delete " + ids.length + " selected topper(s)?"); }
    };

    function updateSelection() {
        const checks  = document.querySelectorAll(".ct-check");
        const checked = document.querySelectorAll(".ct-check:checked");
        const btn = document.getElementById("ctDeleteBtn");
        checks.forEach(function (cb) { cb.closest("tr").classList.toggle("row-selected", cb.checked); });
        btn.disabled = checked.length === 0;
        btn.textContent = checked.length ? "Delete Selected (" + checked.length + ")" : "Delete Selected";
        document.getElementById("ctSelectAll").checked = checks.length > 0 && checked.length === checks.length;
    }

    document.getElementById("ctSelectAll").addEventListener("change", function () {
        const s = this.checked;
        document.querySelectorAll(".ct-check").forEach(function (cb) { cb.checked = s; });
        updateSelection();
    });
    document.getElementById("ctBody").addEventListener("change", function (e) {
        if (e.target.classList.contains("ct-check")) { updateSelection(); }
    });
    document.getElementById("ctBody").addEventListener("click", function (e) {
        const btn = e.target.closest("button[data-id]");
        if (!btn) { return; }
        const id = parseInt(btn.getAttribute("data-id"), 10);
        if (btn.classList.contains("act-edit"))   { edit(id); }
        if (btn.classList.contains("act-delete")) { del([id], "Delete this topper?"); }
    });
})();