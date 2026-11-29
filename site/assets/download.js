// almend.ai download page: points the visitor to the installer for their computer.
// Progressive enhancement only: every installer is listed in the page without this script.
// It runs in the browser, reads only navigator, and sends nothing anywhere.
// While the preview isn't out, files have no link yet; the box then says so instead of
// offering a download.
// Messages. English is built in; other languages supply their own as JSON in the data-strings
// attribute of #for-you (written by scripts/build-locales.mjs). {name}, {os}, {title} and {size}
// are filled in here.
var STR = {
  started: "Download started: {name}. When it finishes, check its SHA-256 (listed on this page) and follow the steps for your system.",
  copied: "Link copied.",
  copyFailed: "Couldn't copy. Type almend.ai/download on your computer.",
  looks: "This looks like a {os} computer.",
  coming: "The {os} installers are coming shortly.",
  pickMac: "Pick the file for your Mac's chip.",
  howOpen: "How to open it on {os}",
  downloadFor: "Download for {title}{size}"
};
(function () {
  var el = document.getElementById("for-you");
  var raw = el && el.getAttribute("data-strings");
  if (!raw) return;
  try {
    var o = JSON.parse(raw);
    for (var k in o) if (Object.prototype.hasOwnProperty.call(STR, k) && typeof o[k] === "string") STR[k] = o[k];
  } catch (e) { /* keep English */ }
})();
// A size such as "19.9 MB" stays in one piece inside right-to-left text.
function isolate(t) {
  return document.documentElement.dir === "rtl" ? "\u2066" + t + "\u2069" : t;
}
function fill(t, v) {
  return t.replace(/\{(\w+)\}/g, function (m, k) { return Object.prototype.hasOwnProperty.call(v, k) ? v[k] : m; });
}

// Everyone: tell the visitor a download has started, and let a phone visitor copy the link.
(function () {
  "use strict";
  var status = document.getElementById("dl-status");
  document.addEventListener("click", function (e) {
    var a = e.target.closest ? e.target.closest("a[href*='/releases/download/']") : null;
    if (!a || !status) return;
    var name = decodeURIComponent(a.getAttribute("href").split("/").pop());
    if (/SHA256SUMS\.txt$/.test(name)) return;
    status.textContent = fill(STR.started, { name: name });
    status.hidden = false;
  });
  var copy = document.querySelector("[data-copy]");
  var note = document.querySelector("[data-copy-status]");
  if (copy && navigator.clipboard && navigator.clipboard.writeText) {
    copy.hidden = false;
    copy.addEventListener("click", function () {
      navigator.clipboard.writeText(copy.getAttribute("data-copy")).then(function () {
        if (note) note.textContent = STR.copied;
      }, function () {
        if (note) note.textContent = STR.copyFailed;
      });
    });
  }
})();

(function () {
  "use strict";
  var nav = window.navigator;
  var ua = nav.userAgent || "";
  var platform = (nav.userAgentData && nav.userAgentData.platform) || nav.platform || "";

  // Phones and tablets get no suggestion (iPadOS reports itself as a Mac).
  if (/iPhone|iPad|iPod|Android/i.test(ua) || (/Mac/i.test(platform) && nav.maxTouchPoints > 1)) return;

  var os = /Mac/i.test(platform) ? "macos"
    : /Win/i.test(platform) ? "windows"
    : /Linux|X11/i.test(platform) ? "linux"
    : null;
  if (!os) return;

  var names = { macos: "macOS", windows: "Windows", linux: "Linux" };

  // The detected system comes first in the jump bar.
  var jump = document.querySelector(".jump ul");
  var mine = jump && jump.querySelector('a[href="#' + os + '"]');
  if (mine) {
    mine.parentNode.className += " jump-first";
    jump.insertBefore(mine.parentNode, jump.firstChild);
  }

  function show(arch) {
    var files = Array.prototype.slice.call(document.querySelectorAll('.file[data-os="' + os + '"]'));
    var pick = files.filter(function (f) {
      return os === "macos" ? (!arch || f.getAttribute("data-arch") === arch) : f.hasAttribute("data-primary");
    });
    if (pick.length) files = pick;
    if (!files.length) return;

    var list = document.getElementById("for-you-files");
    var linked = 0;
    files.forEach(function (f) {
      f.classList.add("file-suggested");
      var link = f.querySelector("a.file-name");
      if (!link) return;
      linked++;
      var a = document.createElement("a");
      a.className = "button button-primary";
      a.href = link.href;
      var size = f.querySelector(".file-size");
      a.textContent = fill(STR.downloadFor, {
        title: f.querySelector(".file-title").firstChild.textContent.split(":")[0].trim(),
        size: size ? " (" + isolate(size.textContent) + ")" : ""
      });
      var li = document.createElement("li");
      li.appendChild(a);
      list.appendChild(li);
    });
    if (!linked) list.hidden = true;

    var p = document.getElementById("for-you-text");
    var text = fill(STR.looks, { os: names[os] }) + " ";
    if (!linked) text += fill(STR.coming, { os: names[os] }) + " ";
    else if (os === "macos" && !arch) text += STR.pickMac + " ";
    p.textContent = text;
    var more = document.createElement("a");
    more.href = "#" + os + "-open";
    more.textContent = fill(STR.howOpen, { os: names[os] });
    p.appendChild(more);

    document.getElementById("for-you").hidden = false;
  }

  // Chromium browsers can tell Apple silicon from Intel; Safari and Firefox can't, so both Mac files show.
  if (os === "macos" && nav.userAgentData && nav.userAgentData.getHighEntropyValues) {
    nav.userAgentData.getHighEntropyValues(["architecture"]).then(function (v) {
      show(v.architecture === "arm" ? "arm" : v.architecture === "x86" ? "x86" : null);
    }, function () { show(null); });
  } else {
    show(null);
  }
})();
