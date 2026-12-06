/* =====================================================================
   gallery.js  –  Admin "Gallery" menu for updateinfo.html
   Adds: Photo Form, Photo Information Table, Videos Form, Videos Information Table
   Must load AFTER the main inline script (uses showView / toggleSubmenu).
   ===================================================================== */
(function () {
    "use strict";

    var API = "gallery_api.php";
    var IMG_MAX = 5 * 1024 * 1024;
    var VID_MAX = 150 * 1024 * 1024;
    var CATS = { sports: "Sports", annual: "Annual Day", independence: "Independence Day", other: "Other" };

    var cfg = {
        photos: { p: "gph", form: "gphform", table: "gphtable", screen: "gallery.html" },
        videos: { p: "gvd", form: "gvdform", table: "gvdtable", screen: "video.html" }
    };
    var items = { photos: [], videos: [] };

    function $(id) { return document.getElementById(id); }
    function h(t) {
        var d = document.createElement("div");
        d.textContent = (t === null || t === undefined) ? "" : t;
        return d.innerHTML;
    }

    /* ---------- sidebar menu ---------- */
    var li = document.createElement("li");
    li.innerHTML =
        '<button type="button" class="side-toggle" id="galToggle" aria-expanded="false" onclick="toggleSubmenu(\'gal\')">' +
        '<span>Gallery</span><span class="sign" id="galSign">+</span></button>' +
        '<ul class="side-submenu" id="galSubmenu">' +
        '<li><a href="#" id="menuGphForm"  onclick="showView(\'gphform\'); return false;">Photo Form</a></li>' +
        '<li><a href="#" id="menuGphTable" onclick="showView(\'gphtable\'); return false;">Photo Information Table</a></li>' +
        '<li><a href="#" id="menuGvdForm"  onclick="showView(\'gvdform\'); return false;">Videos Form</a></li>' +
        '<li><a href="#" id="menuGvdTable" onclick="showView(\'gvdtable\'); return false;">Videos Information Table</a></li>' +
        '</ul>';
    document.querySelector(".side-menu").appendChild(li);

    /* ---------- panels ---------- */
    function formPanel(type) {
        var p = cfg[type].p, isP = (type === "photos");
        var cat = isP ? "" :
            '<div class="form-group"><label for="gvd_cat">Category</label><select id="gvd_cat">' +
            Object.keys(CATS).map(function (k) { return '<option value="' + k + '">' + CATS[k] + '</option>'; }).join("") +
            '</select></div>';
        return '<div class="panel" id="' + p + 'FormPanel"><div class="contact-box">' +
            '<h2 id="' + p + 'FormTitle"></h2>' +
            '<form id="' + p + 'Form" class="ut-form">' +
            '<input type="hidden" id="' + p + '_id">' +
            '<div class="form-group"><label for="' + p + '_title">' +
                (isP ? 'Photo Title / Caption (optional)' : 'Video Title') + '</label>' +
                '<input type="text" id="' + p + '_title" maxlength="150"' + (isP ? '' : ' required') + '></div>' +
            cat +
            '<div class="form-group"><label for="' + p + '_file" id="' + p + '_fileLabel"></label>' +
                '<input type="file" id="' + p + '_file" ' +
                (isP ? 'accept="image/jpeg,image/png,image/webp" multiple' : 'accept="video/mp4,video/webm"') + '></div>' +
            '<div id="' + p + '_preview" style="display:flex;flex-wrap:wrap;gap:8px"></div>' +
            '<progress id="' + p + '_prog" max="100" value="0" style="display:none;width:100%;margin-top:12px"></progress>' +
            '<div class="button-group">' +
                '<button type="submit" class="btn btn-submit" id="' + p + 'SaveBtn">Submit</button>' +
                '<button type="button" class="btn btn-show" onclick="showView(\'' + cfg[type].table + '\')">Show</button>' +
                '<button type="button" class="btn btn-reset" id="' + p + 'ResetBtn">Reset</button>' +
            '</div>' +
            '<p id="' + p + 'Msg" style="margin-top:15px;font-weight:600;"></p>' +
            '</form></div></div>';
    }

    function tablePanel(type, title, addLabel, heads) {
        var p = cfg[type].p, c = cfg[type];
        return '<div class="panel" id="' + p + 'TablePanel"><div class="list-box">' +
            '<h2>' + title + '</h2>' +
            '<div class="list-toolbar">' +
                '<button type="button" class="tool-btn tool-add" id="' + p + 'AddBtn">+ ' + addLabel + '</button>' +
                '<a href="' + c.screen + '" class="tool-btn tool-screen" target="_blank">Show Screen</a>' +
                '<button type="button" class="tool-btn tool-delsel" id="' + p + 'DeleteBtn" disabled>Delete Selected</button>' +
            '</div>' +
            '<div class="table-wrap"><table class="ann-table"><thead><tr>' +
                '<th class="col-select"><input type="checkbox" id="' + p + 'SelectAll" title="Select all"></th>' +
                heads.map(function (x) { return '<th>' + x + '</th>'; }).join("") +
                '</tr></thead><tbody id="' + p + 'Body"><tr><td colspan="' + (heads.length + 1) +
                '" class="no-data">Loading...</td></tr></tbody></table></div>' +
            '</div></div>';
    }

    var holder = document.createElement("div");
    holder.innerHTML =
        formPanel("photos") +
        tablePanel("photos", "Photo Information", "Add Photos", ["Preview", "Title", "Date", "Actions"]) +
        formPanel("videos") +
        tablePanel("videos", "Videos Information", "Add Video", ["Preview", "Title", "Category", "Date", "Actions"]);
    var area = document.querySelector(".content-area");
    while (holder.firstChild) { area.appendChild(holder.firstChild); }

    /* ---------- form helpers ---------- */
    function setMsg(type, text, ok) {
        var m = $(cfg[type].p + "Msg");
        m.textContent = text || "";
        m.style.color = ok ? "#16a34a" : "#dc2626";
    }

    function setLabels(type, editing) {
        var p = cfg[type].p;
        if (type === "photos") {
            $(p + "FormTitle").textContent = editing ? "Edit Photo" : "Add Photos";
            $(p + "_fileLabel").textContent = editing
                ? "Replace photo (optional – JPG / PNG / WEBP, max 5 MB)"
                : "Photos (JPG / PNG / WEBP, max 5 MB each – you can select many at once)";
            $(p + "_file").multiple = !editing;
        } else {
            $(p + "FormTitle").textContent = editing ? "Edit Video" : "Add Video";
            $(p + "_fileLabel").textContent = editing
                ? "Replace video (optional – MP4 / WEBM, max 150 MB)"
                : "Video file (MP4 / WEBM, max 150 MB)";
        }
        $(p + "SaveBtn").textContent = editing ? "Update" : "Submit";
    }

    function showMedia(type, src, isFile) {
        var box = $(cfg[type].p + "_preview"), el;
        if (type === "photos") {
            el = document.createElement("img");
            el.style.cssText = "width:90px;height:70px;object-fit:cover;border-radius:6px;border:2px solid #2563eb";
        } else {
            el = document.createElement("video");
            el.controls = true; el.preload = "metadata";
            el.style.cssText = "width:100%;max-width:360px;border-radius:8px";
        }
        el.src = src;
        box.appendChild(el);
    }

    function resetForm(type) {
        var p = cfg[type].p;
        $(p + "Form").reset();
        $(p + "_id").value = "";
        $(p + "_preview").innerHTML = "";
        $(p + "_prog").style.display = "none";
        $(p + "_prog").value = 0;
        setLabels(type, false);
        setMsg(type, "");
    }

    function post(fd, prog) {
        return new Promise(function (resolve, reject) {
            var x = new XMLHttpRequest();
            x.open("POST", API);
            x.upload.onprogress = function (e) {
                if (e.lengthComputable) { prog.style.display = "block"; prog.value = Math.round(e.loaded / e.total * 100); }
            };
            x.onload = function () {
                try { resolve(JSON.parse(x.responseText)); }
                catch (err) { reject(new Error("Server sent an invalid response. Check gallery_api.php.")); }
            };
            x.onerror = function () { reject(new Error("Network error.")); };
            x.send(fd);
        });
    }

    function save(type) {
        var p = cfg[type].p, id = $(p + "_id").value;
        var files = $(p + "_file").files, max = (type === "photos") ? IMG_MAX : VID_MAX;

        if (!id && files.length === 0) { setMsg(type, "Please choose a file.", false); return; }
        for (var i = 0; i < files.length; i++) {
            if (files[i].size > max) { setMsg(type, files[i].name + " is too large.", false); return; }
        }

        var fd = new FormData();
        fd.append("action", "save");
        fd.append("type", type);
        fd.append("id", id);
        fd.append("title", $(p + "_title").value.trim());
        if (type === "videos") {
            fd.append("category", $("gvd_cat").value);
            if (files[0]) { fd.append("video", files[0]); }
        } else {
            for (var j = 0; j < files.length; j++) { fd.append("photos[]", files[j]); }
        }

        var btn = $(p + "SaveBtn");
        btn.disabled = true;
        setMsg(type, "Uploading...", true);

        post(fd, $(p + "_prog")).then(function (d) {
            setMsg(type, d.message, d.success);
            if (d.success) { resetForm(type); showView(cfg[type].table); }
        }).catch(function (err) {
            setMsg(type, err.message, false);
        }).then(function () {
            btn.disabled = false;
            $(p + "_prog").style.display = "none";
        });
    }

    function startEdit(type, id) {
        var item = items[type].find(function (x) { return x.id === id; });
        if (!item) { return; }
        var p = cfg[type].p;
        resetForm(type);
        setLabels(type, true);
        $(p + "_id").value = item.id;
        $(p + "_title").value = item.title;
        if (type === "videos") { $("gvd_cat").value = item.category || "other"; }
        showMedia(type, item.url);
        showView(cfg[type].form);
    }

    /* ---------- tables ---------- */
    function load(type) {
        var p = cfg[type].p, body = $(p + "Body"), cols = (type === "photos") ? 5 : 6;
        body.innerHTML = '<tr><td colspan="' + cols + '" class="no-data">Loading...</td></tr>';
        fetch(API + "?type=" + type + "&format=json&_=" + Date.now(), { cache: "no-store" })
            .then(function (r) { if (!r.ok) { throw new Error("HTTP " + r.status); } return r.json(); })
            .then(function (d) {
                if (!d.success) { throw new Error(d.message || "Failed"); }
                items[type] = d.items;
                render(type);
            })
            .catch(function (err) {
                body.innerHTML = '<tr><td colspan="' + cols + '" class="no-data">Unable to load. Open this page through ' +
                    'http://localhost/ and check DB settings in gallery_api.php.</td></tr>';
            });
    }

    function render(type) {
        var p = cfg[type].p, body = $(p + "Body"), cols = (type === "photos") ? 5 : 6;
        if (!items[type].length) {
            body.innerHTML = '<tr><td colspan="' + cols + '" class="no-data">Nothing added yet.</td></tr>';
            updateSel(type);
            return;
        }
        body.innerHTML = items[type].map(function (r) {
            var preview = (type === "photos")
                ? '<img src="' + h(r.url) + '" alt="" style="width:80px;height:60px;object-fit:cover;border-radius:6px">'
                : '<video src="' + h(r.url) + '" preload="metadata" muted style="width:110px;height:64px;object-fit:cover;border-radius:6px;background:#000"></video>';
            return '<tr>' +
                '<td class="col-select"><input type="checkbox" class="' + p + '-check" value="' + r.id + '"></td>' +
                '<td>' + preview + '</td>' +
                '<td>' + (h(r.title) || '<span style="color:#9ca3af">–</span>') + '</td>' +
                (type === "videos" ? '<td>' + h(CATS[r.category] || r.category) + '</td>' : '') +
                '<td>' + h(r.date) + '</td>' +
                '<td class="col-actions">' +
                    '<button type="button" class="act-btn act-edit" data-id="' + r.id + '">Edit</button>' +
                    '<button type="button" class="act-btn act-delete" data-id="' + r.id + '">Delete</button>' +
                '</td></tr>';
        }).join("");
        updateSel(type);
    }

    function updateSel(type) {
        var p = cfg[type].p;
        var checks = document.querySelectorAll("." + p + "-check");
        var checked = document.querySelectorAll("." + p + "-check:checked");
        var btn = $(p + "DeleteBtn");
        checks.forEach(function (cb) { cb.closest("tr").classList.toggle("row-selected", cb.checked); });
        btn.disabled = (checked.length === 0);
        btn.textContent = checked.length ? "Delete Selected (" + checked.length + ")" : "Delete Selected";
        $(p + "SelectAll").checked = (checks.length > 0 && checked.length === checks.length);
    }

    function del(type, ids, message) {
        if (!confirm(message)) { return; }
        var fd = new FormData();
        fd.append("action", "delete");
        fd.append("type", type);
        ids.forEach(function (i) { fd.append("ids[]", i); });
        fetch(API, { method: "POST", body: fd })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (!d.success) { throw new Error(d.message || "Delete failed"); } load(type); })
            .catch(function (err) { alert("Could not delete: " + err.message); });
    }

    /* ---------- wire up each module ---------- */
    Object.keys(cfg).forEach(function (type) {
        var p = cfg[type].p;

        $(p + "Form").addEventListener("submit", function (e) { e.preventDefault(); save(type); });
        $(p + "ResetBtn").addEventListener("click", function () { resetForm(type); });
        $(p + "AddBtn").addEventListener("click", function () { resetForm(type); showView(cfg[type].form); });

        $(p + "_file").addEventListener("change", function () {
            var box = $(p + "_preview");
            box.innerHTML = "";
            Array.prototype.forEach.call(this.files, function (f) { showMedia(type, URL.createObjectURL(f)); });
        });

        $(p + "SelectAll").addEventListener("change", function () {
            var s = this.checked;
            document.querySelectorAll("." + p + "-check").forEach(function (cb) { cb.checked = s; });
            updateSel(type);
        });
        $(p + "Body").addEventListener("change", function (e) {
            if (e.target.classList.contains(p + "-check")) { updateSel(type); }
        });
        $(p + "Body").addEventListener("click", function (e) {
            var b = e.target.closest("button[data-id]");
            if (!b) { return; }
            var id = parseInt(b.getAttribute("data-id"), 10);
            if (b.classList.contains("act-edit")) { startEdit(type, id); }
            if (b.classList.contains("act-delete")) { del(type, [id], "Delete this item permanently?"); }
        });
        $(p + "DeleteBtn").addEventListener("click", function () {
            var ids = Array.prototype.map.call(document.querySelectorAll("." + p + "-check:checked"), function (cb) { return cb.value; });
            if (ids.length) { del(type, ids, "Delete " + ids.length + " selected item(s) permanently?"); }
        });

        setLabels(type, false);
    });

    /* ---------- extend showView ---------- */
    var panels = {
        gphform:  ["gphFormPanel",  "menuGphForm"],
        gphtable: ["gphTablePanel", "menuGphTable"],
        gvdform:  ["gvdFormPanel",  "menuGvdForm"],
        gvdtable: ["gvdTablePanel", "menuGvdTable"]
    };
    var prev = window.showView;

    window.showView = function (view) {
        if (!panels[view]) {
            Object.keys(panels).forEach(function (k) {
                $(panels[k][0]).classList.remove("active");
                $(panels[k][1]).classList.remove("active");
            });
            prev(view);
            return;
        }
        document.querySelectorAll(".content-area > .panel").forEach(function (x) { x.classList.remove("active"); });
        document.querySelectorAll(".side-submenu a.active").forEach(function (a) { a.classList.remove("active"); });

        $("galSubmenu").classList.add("open");
        $("galSign").innerHTML = "&minus;";
        $("galToggle").setAttribute("aria-expanded", "true");

        $(panels[view][0]).classList.add("active");
        $(panels[view][1]).classList.add("active");

        if (view === "gphtable") { load("photos"); }
        if (view === "gvdtable") { load("videos"); }
    };

    /* open directly: updateinfo.html?view=gphform | gphtable | gvdform | gvdtable */
    var v = new URLSearchParams(window.location.search).get("view");
    if (panels[v]) { window.showView(v); }
})();
