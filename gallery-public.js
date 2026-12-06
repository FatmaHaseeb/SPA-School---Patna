/* =====================================================================
   gallery-public.js  –  loads admin-uploaded photos / videos
   Used by gallery.html (#galleryGrid) and video.html (#videoGallery)
   ===================================================================== */
(function () {
    "use strict";

    var API = "gallery_api.php";

    function getItems(type) {
        return fetch(API + "?type=" + type + "&format=json&_=" + Date.now(), { cache: "no-store" })
            .then(function (r) { if (!r.ok) { throw new Error("HTTP " + r.status); } return r.json(); })
            .then(function (d) { if (!d.success) { throw new Error(d.message); } return d.items; });
    }

    function note(box, text) {
        var p = document.createElement("p");
        p.textContent = text;
        p.style.cssText = "grid-column:1/-1;text-align:center;color:#6b7280;padding:30px;width:100%";
        box.innerHTML = "";
        box.appendChild(p);
    }

    /* ---------------- PHOTOS ---------------- */
    function initPhotos(grid) {
        var list = [], index = 0;
        var popup = document.getElementById("popup");
        var big = document.getElementById("popup-img");

        function show(i) {
            index = (i + list.length) % list.length;
            big.src = list[index].url;
            big.alt = list[index].title || "Photo";
        }
        // Replace the old static-gallery functions from script.js
        window.openPopup  = function (i) { if (!list.length) { return; } show(i); popup.style.display = "flex"; };
        window.closePopup = function ()  { popup.style.display = "none"; big.src = ""; };
        window.nextImage  = function ()  { show(index + 1); };
        window.prevImage  = function ()  { show(index - 1); };

        document.addEventListener("keydown", function (e) {
            if (popup.style.display !== "flex") { return; }
            if (e.key === "Escape")     { window.closePopup(); }
            if (e.key === "ArrowRight") { window.nextImage(); }
            if (e.key === "ArrowLeft")  { window.prevImage(); }
        });

        note(grid, "Loading photos...");
        getItems("photos").then(function (items) {
            list = items;
            if (!list.length) { note(grid, "No photos have been added yet."); return; }
            grid.innerHTML = "";
            list.forEach(function (it, i) {
                var img = document.createElement("img");
                img.src = it.url;
                img.alt = it.title || ("Photo " + (i + 1));
                img.loading = "lazy";
                img.addEventListener("click", function () { window.openPopup(i); });
                grid.appendChild(img);
            });
        }).catch(function () { note(grid, "Photos could not be loaded right now. Please try again later."); });
    }

    /* ---------------- VIDEOS ---------------- */
    function initVideos(box) {
        note(box, "Loading videos...");
        getItems("videos").then(function (items) {
            if (!items.length) { note(box, "No videos have been added yet."); return; }
            box.innerHTML = "";
            items.forEach(function (it) {
                var wrap = document.createElement("div");
                wrap.className = "video-box " + (it.category || "other");

                var v = document.createElement("video");
                v.controls = true;
                v.preload = "metadata";
                var s = document.createElement("source");
                s.src = it.url;
                s.type = /\.webm$/i.test(it.file_name) ? "video/webm" : "video/mp4";
                v.appendChild(s);

                var p = document.createElement("p");
                p.textContent = it.title;

                wrap.appendChild(v);
                wrap.appendChild(p);
                box.appendChild(wrap);
            });
        }).catch(function () { note(box, "Videos could not be loaded right now. Please try again later."); });
    }

    document.addEventListener("DOMContentLoaded", function () {
        var grid = document.getElementById("galleryGrid");
        var vids = document.getElementById("videoGallery");
        if (grid) { initPhotos(grid); }
        if (vids) { initVideos(vids); }
    });
})();
