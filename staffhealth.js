/* staffhealth.js - Staff Details + Health & Hygiene admin modules.
   Loaded AFTER termend.js and classtopper.js (it wraps showView). */
(function () {
    "use strict";

    const $ = function (id) { return document.getElementById(id); };
    const E = function (v) {
        return String(v == null ? "" : v).replace(/[&<>"']/g, function (ch) {
            return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[ch];
        });
    };

    /* ---------- generic CRUD helper (list + form + select + preview) ---------- */
    function crud(c) {
        const p = c.p;
        let items = [];
        const body = $(p + "Body"), form = $(p + "Form"), msg = $(p + "Msg");
        const delBtn = $(p + "DeleteBtn"), all = $(p + "SelectAll");
        const pBtn = $(p + "PreviewBtn"), pBox = $(p + "PreviewBox"), pFrame = $(p + "PreviewFrame");

        function checks() { return Array.from(body.querySelectorAll("." + p + "-check")); }

        function updateSel() {
            const cs = checks(), on = cs.filter(function (x) { return x.checked; });
            cs.forEach(function (x) { x.closest("tr").classList.toggle("row-selected", x.checked); });
            delBtn.disabled = on.length === 0;
            delBtn.textContent = on.length ? "Delete Selected (" + on.length + ")" : "Delete Selected";
            all.checked = cs.length > 0 && on.length === cs.length;
        }

        function render() {
            if (!items.length) {
                body.innerHTML = '<tr><td colspan="' + c.cols + '" class="no-data">' + c.empty + '</td></tr>';
                updateSel();
                return;
            }
            body.innerHTML = items.map(function (it) {
                return '<tr><td class="col-select"><input type="checkbox" class="' + p + '-check" value="' + it.id + '"></td>' +
                    c.row(it) +
                    '<td class="col-actions">' +
                    '<button type="button" class="act-btn act-edit" data-id="' + it.id + '">Edit</button>' +
                    '<button type="button" class="act-btn act-delete" data-id="' + it.id + '">Delete</button>' +
                    '</td></tr>';
            }).join("");
            updateSel();
        }

        function refreshPreview() {
            if (pBox && pBox.style.display !== "none") { pFrame.src = c.page + "?_=" + Date.now(); }
        }

        async function load() {
            body.innerHTML = '<tr><td colspan="' + c.cols + '" class="no-data">Loading...</td></tr>';
            try {
                const res = await fetch(c.api + "?_=" + Date.now(), { cache: "no-store" });
                if (!res.ok) { throw new Error("HTTP " + res.status); }
                const data = await res.json();
                if (!data.success) { throw new Error(data.message || "Failed to load"); }
                items = data.items;
                render();
                refreshPreview();
            } catch (err) {
                body.innerHTML = '<tr><td colspan="' + c.cols + '" class="no-data">Unable to load. Open this page through ' +
                    'http://localhost/ and check ' + c.api + ' and sph_db.php.</td></tr>';
            }
        }

        function reset() {
            form.reset();
            $(p + "_id").value = "";
            $(p + "FormTitle").textContent = c.title;
            $(p + "SaveBtn").textContent = c.saveLabel;
            msg.textContent = "";
            if (c.onReset) { c.onReset(); }
        }

        function add() { reset(); showView(c.formView); }

        function edit(id) {
            const it = items.find(function (x) { return x.id === id; });
            if (!it) { return; }
            reset();
            $(p + "_id").value = it.id;
            c.fill(it);
            $(p + "FormTitle").textContent = "Edit " + c.title;
            $(p + "SaveBtn").textContent = "Update";
            showView(c.formView);
        }

        async function del(ids, message) {
            if (!confirm(message)) { return; }
            const fd = new FormData();
            fd.append("action", "delete");
            ids.forEach(function (id) { fd.append("ids[]", id); });
            try {
                const res = await fetch(c.api, { method: "POST", body: fd });
                const data = await res.json();
                if (!data.success) { throw new Error(data.message || "Delete failed"); }
                load();
            } catch (err) { alert("Could not delete: " + err.message); }
        }

        function delSelected() {
            const ids = checks().filter(function (x) { return x.checked; }).map(function (x) { return x.value; });
            if (ids.length) { del(ids, "Delete " + ids.length + " selected record(s)?"); }
        }

        form.addEventListener("submit", async function (e) {
            e.preventDefault();
            const fd = new FormData(form);
            fd.append("action", "save");
            try {
                const res = await fetch(c.api, { method: "POST", body: fd });
                const data = await res.json();
                msg.textContent = data.message;
                msg.style.color = data.success ? "#16a34a" : "#dc2626";
                if (data.success) { reset(); showView(c.tableView); }
            } catch (err) {
                msg.textContent = "Could not save. Please try again.";
                msg.style.color = "#dc2626";
            }
        });

        all.addEventListener("change", function () {
            const s = this.checked;
            checks().forEach(function (x) { x.checked = s; });
            updateSel();
        });
        body.addEventListener("change", function (e) {
            if (e.target.classList.contains(p + "-check")) { updateSel(); }
        });
        body.addEventListener("click", function (e) {
            const b = e.target.closest("button[data-id]");
            if (!b) { return; }
            const id = parseInt(b.getAttribute("data-id"), 10);
            if (b.classList.contains("act-edit")) { edit(id); }
            if (b.classList.contains("act-delete")) { del([id], "Delete this record?"); }
        });
        delBtn.addEventListener("click", delSelected);

        if (pBtn) {
            pBtn.addEventListener("click", function () {
                const open = pBox.style.display === "none";
                pBox.style.display = open ? "block" : "none";
                pBtn.textContent = open ? "Hide Preview" : "Preview Page";
                if (open) { pFrame.src = c.page + "?_=" + Date.now(); }
            });
        }

        return { load: load, add: add, reset: reset };
    }

    /* ---------- STAFF ---------- */
    const staff = crud({
        p: "stf", api: "staff_api.php", page: "staff.php", listKey: "items",
        cols: 9, title: "Staff Details", saveLabel: "Save Staff",
        formView: "stfform", tableView: "stftable",
        empty: "No staff added yet.",
        row: function (s) {
            const img = s.photo
                ? '<img src="' + E(s.photo) + '" alt="" style="width:48px;height:48px;border-radius:50%;object-fit:cover;">'
                : "&mdash;";
            return "<td>" + img + "</td><td>" + E(s.name) + "</td><td>" + E(s.designation) + "</td><td>" +
                E(s.qualification) + "</td><td>" + E(s.subject) + "</td><td>" + E(s.experience) + "</td><td>" + E(s.phone) + "</td>";
        },
        fill: function (s) {
            $("stf_name").value = s.name;
            $("stf_desig").value = s.designation;
            $("stf_qual").value = s.qualification;
            $("stf_subject").value = s.subject;
            $("stf_exp").value = s.experience;
            $("stf_phone").value = s.phone;
            $("stf_sort").value = s.sort_order;
            if (s.photo) { $("stf_preview").src = s.photo; $("stf_preview").style.display = "block"; }
        },
        onReset: function () { $("stf_preview").style.display = "none"; $("stf_preview").removeAttribute("src"); }
    });

    $("stf_photo").addEventListener("change", function () {
        const f = this.files && this.files[0];
        if (!f) { return; }
        if (f.size > 2 * 1024 * 1024) { alert("Photo must be under 2 MB."); this.value = ""; return; }
        $("stf_preview").src = URL.createObjectURL(f);
        $("stf_preview").style.display = "block";
    });

    /* ---------- HEALTH & HYGIENE ---------- */
    const health = crud({
        p: "hh", api: "health_api.php", page: "health-hygiene.php", listKey: "items",
        cols: 7, title: "Health & Hygiene Entry", saveLabel: "Submit",
        formView: "hhform", tableView: "hhtable",
        empty: "No facilities added yet.",
        row: function (h) {
            const yes = String(h.status).toUpperCase() === "YES";
            return '<td style="font-size:22px">' + E(h.icon) + "</td><td>" + E(h.facility) + "</td>" +
                '<td><strong style="color:' + (yes ? "#16a34a" : "#dc2626") + '">' + (yes ? "YES" : "NO") + "</strong></td>" +
                "<td>" + E(h.number) + '</td><td class="ann-text">' + E(h.description) + "</td>";
        },
        fill: function (h) {
            $("hh_icon").value = h.icon;
            $("hh_facility").value = h.facility;
            $("hh_status").value = String(h.status).toUpperCase() === "NO" ? "NO" : "YES";
            $("hh_number").value = h.number;
            $("hh_desc").value = h.description;
            $("hh_sort").value = h.sort_order;
        }
    });

    window.stfAdd = staff.add;   window.stfResetForm = staff.reset;
    window.hhAdd  = health.add;  window.hhResetForm  = health.reset;

    /* ---------- extend showView ---------- */
    const VIEWS = {
        stfform:  ["stfFormPanel",  "menuStfForm",  "stf"],
        stftable: ["stfTablePanel", "menuStfTable", "stf"],
        hhform:   ["hhFormPanel",   "menuHhForm",   "hh"],
        hhtable:  ["hhTablePanel",  "menuHhTable",  "hh"]
    };
    const baseShowView = window.showView;

    window.showView = function (view) {
        // always switch my panels off first; the original code handles its own
        Object.keys(VIEWS).forEach(function (k) {
            $(VIEWS[k][0]).classList.remove("active");
            $(VIEWS[k][1]).classList.remove("active");
        });
        if (!VIEWS[view]) { return baseShowView.apply(this, arguments); }

        document.querySelectorAll(".panel.active").forEach(function (el) { el.classList.remove("active"); });
        document.querySelectorAll(".side-submenu a.active").forEach(function (el) { el.classList.remove("active"); });

        const v = VIEWS[view];
        $(v[0]).classList.add("active");
        $(v[1]).classList.add("active");
        $(v[2] + "Submenu").classList.add("open");
        $(v[2] + "Sign").innerHTML = "&minus;";
        $(v[2] + "Toggle").setAttribute("aria-expanded", "true");

        if (view === "stftable") { staff.load(); }
        if (view === "hhtable")  { health.load(); }
    };
})();
