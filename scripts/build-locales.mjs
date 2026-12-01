#!/usr/bin/env node
// Builds the language versions of the site and keeps every page's shared parts in step.
//
//   node scripts/build-locales.mjs            write site/ (English chrome + site/<lang>/ pages)
//   node scripts/build-locales.mjs --check    fail if site/ is not what this script would write
//   node scripts/build-locales.mjs --extract  write locales/en/<page>.html from the English pages
//   node scripts/build-locales.mjs --bless    record the current English text as the source of every
//                                             translation (run right after translating or reviewing)
//
// Inputs
//   site/**/index.html            the English pages (hand-written): head, <main> and the rest
//   locales/<lang>/ui.json        header, footer, language menu, counter and download-script strings
//   locales/<lang>/pages.json     per page: title, description, source (hash of the English text)
//   locales/<lang>/<page>.html    the translated <main> content, with the English paths (/privacy/)
//
// Outputs
//   - on every English page: the skip link, header, footer and hreflang links, from one template
//   - site/<lang>/<path>/index.html for every translated page
//   - site/data/counter-strings.json (the download counter's words, read by render-downloads)
//
// A translation whose English source changed is reported as stale (a warning, not a failure).
// Pages a language doesn't have yet link to the English page.
import { readFileSync, writeFileSync, mkdirSync, existsSync } from "node:fs";
import { createHash } from "node:crypto";
import { dirname } from "node:path";
import { versionHtml } from "./version-assets.mjs";

const LOCALES = [
  { code: "en", name: "English", dir: "ltr", og: "en_GB" },
  { code: "fr", name: "Français", dir: "ltr", og: "fr_FR" },
  { code: "de", name: "Deutsch", dir: "ltr", og: "de_DE" },
  { code: "it", name: "Italiano", dir: "ltr", og: "it_IT" },
  { code: "es", name: "Español", dir: "ltr", og: "es_ES" },
  { code: "ar", name: "العربية", dir: "rtl", og: "ar_AR" },
  { code: "fa", name: "فارسی", dir: "rtl", og: "fa_IR" },
];
// key: file name in locales/<lang>/; path: URL path; nav: which nav item is current.
const PAGES = [
  { key: "home", path: "/", src: "site/index.html" },
  { key: "download", path: "/download/", src: "site/download/index.html", nav: "get" },
  { key: "privacy", path: "/privacy/", src: "site/privacy/index.html", nav: "privacy", note: "legalNote" },
  { key: "accessibility", path: "/accessibility/", src: "site/accessibility/index.html", note: "legalNote" },
  { key: "impressum", path: "/impressum/", src: "site/impressum/index.html", note: "impressumNote" },
  { key: "pricing", path: "/pricing/", src: "site/pricing/index.html", nav: "pricing" },
  { key: "contact", path: "/contact/", src: "site/contact/index.html", nav: "contact" },
  { key: "contact-sent", path: "/contact/sent/", src: "site/contact/sent/index.html", nav: "contact" },
  { key: "contact-invalid", path: "/contact/invalid/", src: "site/contact/invalid/index.html", nav: "contact" },
  { key: "contact-limit", path: "/contact/limit/", src: "site/contact/limit/index.html", nav: "contact" },
  { key: "contact-error", path: "/contact/error/", src: "site/contact/error/index.html", nav: "contact" },
];
const ORIGIN = "https://almend.ai";
const GITHUB = "https://github.com/mimshavandi/almend-desktop";
const args = new Set(process.argv.slice(2));
const read = (f) => readFileSync(f, "utf8");
const readJson = (f) => JSON.parse(read(f));
const esc = (s) => s.replace(/&/g, "&amp;").replace(/"/g, "&quot;").replace(/</g, "&lt;");
// The hash of an English page ignores the download counter block, which changes at every deploy.
const hash = (s) => createHash("sha256").update(s.replace(/<!-- downloads:start -->[\s\S]*?<!-- downloads:end -->/, "").replace(/\s+/g, " ").trim()).digest("hex").slice(0, 12);

const writes = []; // [file, content]
function out(file, content) { writes.push([file, content]); }

// Asset URLs carry a content hash (?v=…, see version-assets.mjs). It's a build detail, not part of the
// text, so the structure check, the staleness hash and locales/en/ all ignore it.
const unversioned = (html) => html.replace(/(\/(?:assets\/[^"?#\s]+|favicon\.(?:svg|png)))\?v=[0-9a-f]+/g, "$1");
const mainOf = (html) => {
  const m = html.match(/<main id="main" tabindex="-1">\n?([\s\S]*?)\n?<\/main>/);
  if (!m) throw new Error("no <main id=\"main\"> in page");
  return unversioned(m[1]);
};

// What exists: which languages have which pages.
const en = readJson("locales/en/ui.json");
const has = {}; // code -> Set(key)
const pagesJson = {};
const ui = {};
for (const l of LOCALES) {
  has[l.code] = new Set();
  if (l.code === "en") { for (const p of PAGES) has.en.add(p.key); ui.en = en; continue; }
  ui[l.code] = existsSync(`locales/${l.code}/ui.json`) ? { ...en, ...readJson(`locales/${l.code}/ui.json`) } : null;
  pagesJson[l.code] = existsSync(`locales/${l.code}/pages.json`) ? readJson(`locales/${l.code}/pages.json`) : {};
  for (const p of PAGES) if (ui[l.code] && existsSync(`locales/${l.code}/${p.key}.html`) && pagesJson[l.code][p.key]) has[l.code].add(p.key);
}
const pageByPath = Object.fromEntries(PAGES.map((p) => [p.path, p]));

const prefix = (code) => (code === "en" ? "" : `/${code}`);
const urlOf = (code, p) => `${prefix(code)}${p.path}`;

// Root-relative link in a translated page: to the language's own page when it exists.
function localizeLinks(html, code) {
  return html.replace(/href="(\/[^"#]*)(#[^"]*)?"/g, (m, path, hashPart = "") => {
    if (/^\/(assets|api|data)\//.test(path) || /^\/favicon/.test(path) || path.startsWith("//")) return m;
    const page = pageByPath[path];
    if (page && has[code].has(page.key)) return `href="${urlOf(code, page)}${hashPart}"`;
    return m;
  });
}

// Right-to-left text (ar, fa): Latin-script text inside Arabic or Persian sentences gets reordered by
// the bidi algorithm (a file type's dot, "19.9 MB", versions, product names joined by "،", quotes, a
// postal code). The build isolates each unit as its own left-to-right run, so the translated text
// stays plain:
//   - legal citations ("6(1)(f)", "§ 38(1) BDSG"), and
//   - every run of Latin words ("Demios Desktop", "Settings → General → About", ".deb",
//     "0.1.0-preview.8cd482c", "40547 Düsseldorf"), plus versions and dates.
// A run without spaces is also kept on one line (class nw). Code, file names, sizes and file types
// are already isolated by the stylesheet, so they are skipped.
const CITATION = /§\s*\d+(?:\(\d+\))?(?:\s+[A-Z]{2,5})?|\d+(?:\(\d+\))+(?:\([A-Za-z\u0600-\u06FF]\))?/gu;
const L = "\\p{Script=Latin}";
const TOK = `[${L}\\d][${L}\\d._+\\-/'’:…@]*`;
const LATIN_RUN = new RegExp(`\\.?${TOK}(?:[ \\u00a0]*(?:[→↔]|&amp;)[ \\u00a0]*${TOK}|[ \\u00a0]+${TOK})*|\\d+(?:[.\\-]\\d+)+`, "gu");
const SKIP_OPEN = /^<(code|kbd|pre|bdi)\b|^<a class="file-name"|^<span class="file-type"|^<dd class="file-size"/i;
function isolateText(html) {
  const stack = [];
  return html.split(/(<[^>]+>)/).map((part) => {
    if (part.startsWith("<")) {
      const open = part.match(SKIP_OPEN);
      if (open) stack.push((part.match(/^<([a-z0-9]+)/i) || [])[1].toLowerCase());
      else if (stack.length && /^<\//.test(part) && part.slice(2, -1).toLowerCase() === stack[stack.length - 1]) stack.pop();
      return part;
    }
    if (stack.length) return part;
    // Entities other than &amp; (a connector inside a run) are set aside, so they are never split.
    const held = [];
    part = part.replace(/&(?!amp;)[a-zA-Z#0-9]+;/g, (e) => `\ue000${held.push(e) - 1}\ue001`);
    let out = part.replace(CITATION, (m) => `<bdi dir="ltr">${m}</bdi>`);
    // Skip text already inside the citation isolates just made.
    out = out.split(/(<bdi dir="ltr">.*?<\/bdi>)/).map((seg) => {
      if (seg.startsWith("<bdi")) return seg;
      return seg.replace(LATIN_RUN, (m) => {
        const tail = (m.match(/[:;,.]+$/) || [""])[0];
        const run = tail ? m.slice(0, -tail.length) : m;
        if (!run) return m;
        const nw = !/[ \u00a0]/.test(run) && run.length <= 24 ? ' class="nw"' : "";
        return `<bdi dir="ltr"${nw}>${run}</bdi>${tail}`;
      });
    }).join("");
    return out.replace(/\ue000(\d+)\ue001/g, (m, i) => held[Number(i)]);
  }).join("");
}

function chrome(code, page, uiStrings, hasPage) {
  const L = LOCALES.find((l) => l.code === code);
  const u = uiStrings;
  const link = (path) => {
    const p = pageByPath[path];
    return p && hasPage.has(p.key) ? urlOf(code, p) : path;
  };
  const home = code === "en" ? "/" : `/${code}/`;
  const cur = (k) => (page?.nav === k ? ' aria-current="page"' : "");
  const pageCur = (key) => (page?.key === key ? ' aria-current="page"' : "");
  // The language menu links to the same page in each language, or that language's home page.
  const langItems = LOCALES.map((l) => {
    const target = page && has[l.code].has(page.key) ? urlOf(l.code, page) : l.code === "en" ? "/" : `/${l.code}/`;
    return `<li><a href="${target}" lang="${l.code}" hreflang="${l.code}"${l.code === code ? ' aria-current="true"' : ""}>${l.name}</a></li>`;
  });
  const head = `<a class="skip-link" href="#main">${u.skip}</a>
<header class="site-header theme-dark">
  <div class="wrap">
    <a class="brand" href="${home}"><img class="brand-logo brand-logo-ink" src="/assets/almend-lockup-ink.svg" alt="Almend" width="106" height="24"><img class="brand-logo brand-logo-white" src="/assets/almend-lockup-white.svg" alt="Almend" width="106" height="24"></a>
    <nav class="site-nav" aria-label="${esc(u.navLabel)}">
      <ul>
        <li class="nav-opt"><a href="${home}#features">${u.nav.features}</a></li>
        <li class="nav-opt"><a href="${link("/pricing/")}"${cur("pricing")}>${u.nav.pricing}</a></li>
        <li class="nav-opt"><a href="${link("/privacy/")}"${cur("privacy")}>${u.nav.privacy}</a></li>
        <li class="nav-plain"><a href="${link("/contact/")}"${cur("contact")}>${u.nav.contact}</a></li>
        <li class="nav-opt"><a href="${GITHUB}">${u.nav.source}</a></li>
        <li class="nav-cta-item"><a class="nav-cta" href="${link("/download/")}"${cur("get")}>${u.nav.get}</a></li>
        <li class="nav-lang"><details class="lang-menu"><summary><span class="sr-only">${u.langLabel}: </span>${code.toUpperCase()}</summary><ul>${langItems.join("")}</ul></details></li>
      </ul>
    </nav>
  </div>
</header>`;
  const foot = `<footer class="site-footer theme-dark">
  <div class="wrap">
    <ul>
      <li><a href="${link("/pricing/")}"${pageCur("pricing")}>${u.nav.pricing}</a></li>
      <li><a href="${link("/privacy/")}"${pageCur("privacy")}>${u.footer.privacy}</a></li>
      <li><a href="${link("/accessibility/")}"${pageCur("accessibility")}>${u.footer.accessibility}</a></li>
      <li><a href="${link("/impressum/")}"${pageCur("impressum")}>${u.footer.legal}</a></li>
      <li><a href="${link("/contact/")}"${cur("contact")}>${u.footer.contact}</a></li>
      <li><a href="${GITHUB}">${u.footer.source}</a></li>
      <li><a href="mailto:hello@almend.ai">hello@almend.ai</a></li>
    </ul>
    <ul class="footer-langs" aria-label="${esc(u.footerLangLabel)}">
      ${langItems.join("\n      ")}
    </ul>
  </div>
</footer>`;
  return { head, foot, L };
}

function hreflangs(page) {
  const alts = LOCALES.filter((l) => has[l.code].has(page.key)).map((l) => `<link rel="alternate" hreflang="${l.code}" href="${ORIGIN}${urlOf(l.code, page)}">`);
  alts.push(`<link rel="alternate" hreflang="x-default" href="${ORIGIN}${urlOf("en", page)}">`);
  return alts.join("\n");
}

function withHreflang(headHtml, page) {
  headHtml = headHtml.replace(/<link rel="alternate" hreflang="[^"]*" href="[^"]*">\n?/g, "");
  return headHtml.replace(/(<link rel="canonical"[^>]*>\n)/, `$1${hreflangs(page)}\n`);
}

// A translation may change the words, nothing else: the same tags, ids, classes, links and
// attributes in the same order, and the same code, commands, file names, sizes and hashes.
const TEXT_ATTRS = new Set(["alt", "aria-label", "title", "content", "placeholder", "data-strings"]);
function shape(html) {
  html = html.replace(/<!--(?!\s*downloads:)[\s\S]*?-->/g, "");
  const tags = (html.match(/<!--\s*downloads:[a-z]+\s*-->|<\/?[a-zA-Z][^>]*>/g) || []).map((t) => {
    if (t.startsWith("<!--")) return t.replace(/\s+/g, " ");
    const m = t.match(/^<(\/?)([a-zA-Z0-9]+)([\s\S]*?)\/?>$/);
    const attrs = [...m[3].matchAll(/\s([a-zA-Z0-9:-]+)(?:=(?:"([^"]*)"|'([^']*)'))?/g)]
      .map((a) => (TEXT_ATTRS.has(a[1]) ? a[1] : `${a[1]}=${a[2] ?? a[3] ?? ""}`))
      .sort();
    return `<${m[1]}${m[2].toLowerCase()} ${attrs.join(" ")}>`;
  });
  const keep = (re) => [...html.matchAll(re)].map((x) => x[1].replace(/<[^>]+>/g, "").replace(/\s+/g, " ").trim());
  return {
    tags,
    literal: [
      ...keep(/<(?:code|kbd|pre)\b[^>]*>([\s\S]*?)<\/(?:code|kbd|pre)>/g),
      ...keep(/<a class="file-name"[^>]*>([\s\S]*?)<\/a>/g),
      ...keep(/<dd class="file-size">([\s\S]*?)<\/dd>/g),
    ],
  };
}
function parityErrors(enMain, trMain, where) {
  const a = shape(enMain), b = shape(trMain), errs = [];
  if (a.tags.length !== b.tags.length) errs.push(`${where}: ${b.tags.length} tags, the English has ${a.tags.length}`);
  for (let i = 0; i < Math.min(a.tags.length, b.tags.length); i++) {
    if (a.tags[i] !== b.tags[i]) { errs.push(`${where}: tag ${i + 1} differs: ${b.tags[i]} (English: ${a.tags[i]})`); break; }
  }
  // The same code and file text, in any order (a language may order a sentence differently).
  const A = [...a.literal].sort(), B = [...b.literal].sort();
  if (JSON.stringify(A) !== JSON.stringify(B)) {
    const i = A.findIndex((x, k) => x !== B[k]);
    errs.push(`${where}: code or file text differs: "${B[i] ?? "(missing)"}" (English: "${A[i] ?? "(missing)"}")`);
  }
  return errs;
}
const parity = [];

const stale = [];
const enMeta = {};
const counterStrings = {};
for (const l of LOCALES) if (ui[l.code]) counterStrings[l.code] = ui[l.code].counter;

for (const page of PAGES) {
  const enHtml = read(page.src);
  const enMain = mainOf(enHtml);
  const enHash = hash(enMain);
  if (args.has("--extract")) out(`locales/en/${page.key}.html`, enMain + "\n");
  if (args.has("--extract")) {
    const t = enHtml.match(/<title>([\s\S]*?)<\/title>/)[1];
    const d = enHtml.match(/<meta name="description" content="([^"]*)">/)[1];
    enMeta[page.key] = { title: t, description: d };
  }

  // English: the shared parts, regenerated.
  {
    const c = chrome("en", page, en, has.en);
    let html = enHtml;
    html = html.replace(/<body>\n[\s\S]*?<\/header>/, `<body>\n${c.head}`);
    html = html.replace(/<footer class="site-footer[^"]*">[\s\S]*?<\/footer>/, c.foot);
    const i = html.indexOf("</head>");
    html = withHreflang(html.slice(0, i), page) + html.slice(i);
    out(page.src, html);
  }

  // Other languages.
  for (const l of LOCALES.filter((x) => x.code !== "en")) {
    if (!has[l.code].has(page.key)) continue;
    const u = ui[l.code];
    const meta = pagesJson[l.code][page.key];
    if (meta.source && meta.source !== enHash) stale.push(`${l.code}/${page.key}`);
    let main = read(`locales/${l.code}/${page.key}.html`).trim();
    parity.push(...parityErrors(enMain, main, `${l.code}/${page.key}`));
    main = localizeLinks(main, l.code);
    if (l.dir === "rtl") main = isolateText(main);
    if (page.note && u[page.note]) {
      main = main.replace(/(<\/h1>\n?)/, `$1    <div class="callout" role="note"><p>${u[page.note]}</p></div>\n`);
    }
    if (page.key === "download") {
      const strings = JSON.stringify(u.download);
      main = main.replace('<div id="for-you" class="for-you" hidden>', `<div id="for-you" class="for-you" hidden data-strings='${strings.replace(/'/g, "&#39;")}'>`);
    }
    const c = chrome(l.code, page, u, has[l.code]);
    // Head: the English head, with this language's words.
    let headHtml = enHtml.slice(0, enHtml.indexOf("</head>"));
    headHtml = headHtml.replace('<html lang="en">', `<html lang="${l.code}"${l.dir === "rtl" ? ' dir="rtl"' : ""}>`);
    headHtml = headHtml.replace(/<title>[\s\S]*?<\/title>/, `<title>${meta.title}</title>`);
    headHtml = headHtml.replace(/(<meta name="description" content=")[^"]*(">)/, `$1${esc(meta.description)}$2`);
    headHtml = headHtml.replace(/(<meta property="og:title" content=")[^"]*(">)/, `$1${esc(meta.title)}$2`);
    headHtml = headHtml.replace(/(<meta property="og:description" content=")[^"]*(">)/, `$1${esc(meta.description)}$2`);
    headHtml = headHtml.replace(/(<meta property="og:site_name"[^>]*>\n)/, `$1<meta property="og:locale" content="${l.og}">\n`);
    headHtml = headHtml.replace(/(<meta property="og:url" content=")[^"]*(">)/, `$1${ORIGIN}${urlOf(l.code, page)}$2`);
    headHtml = headHtml.replace(/(<link rel="canonical" href=")[^"]*(">)/, `$1${ORIGIN}${urlOf(l.code, page)}$2`);
    headHtml = withHreflang(headHtml, page);
    const html = `${headHtml}</head>\n<body>\n${c.head}\n\n<main id="main" tabindex="-1">\n${main}\n</main>\n\n${c.foot}\n</body>\n</html>\n`;
    out(`site/${l.code}${page.path}index.html`, html);
  }
}

// The 404 page is English only (the server serves one file), with the same header and footer.
{
  const c = chrome("en", null, en, has.en);
  let html = read("site/404.html");
  html = html.replace(/<body>\n[\s\S]*?<\/header>/, `<body>\n${c.head}`);
  html = html.replace(/<footer class="site-footer[^"]*">[\s\S]*?<\/footer>/, c.foot);
  out("site/404.html", html);
}

if (args.has("--extract")) out("locales/en/pages.json", JSON.stringify(enMeta, null, 2) + "\n");
out("site/data/counter-strings.json", JSON.stringify(counterStrings, null, 2) + "\n");

if (args.has("--bless")) {
  for (const l of LOCALES.filter((x) => x.code !== "en")) {
    const f = `locales/${l.code}/pages.json`;
    if (!existsSync(f)) continue;
    const j = readJson(f);
    for (const p of PAGES) if (j[p.key]) j[p.key].source = hash(mainOf(read(p.src)));
    writes.push([f, JSON.stringify(j, null, 2) + "\n"]);
  }
}

if (parity.length && !args.has("--extract")) { console.error(parity.join("\n")); console.error("A translation must keep the English structure, code and file text."); process.exit(1); }
// --extract only refreshes locales/en/; it never writes the site (the structure check is skipped there).
if (args.has("--extract")) writes.splice(0, writes.length, ...writes.filter(([f]) => f.startsWith("locales/en/")));
let changed = 0;
for (const [file, raw] of writes) {
  // Every page gets a content hash on its asset URLs (see version-assets.mjs).
  const content = file.startsWith("site/") && file.endsWith(".html") ? versionHtml(raw) : raw;
  const old = existsSync(file) ? read(file) : null;
  if (old === content) continue;
  changed++;
  if (args.has("--check")) { console.error(`out of date: ${file}`); continue; }
  mkdirSync(dirname(file), { recursive: true });
  writeFileSync(file, content);
}
if (args.has("--check") && changed) { console.error("Run: node scripts/build-locales.mjs"); process.exit(1); }
if (stale.length) console.warn(`Stale translations (the English changed since they were written): ${stale.join(", ")}`);
console.log(args.has("--check") ? "Locales are up to date." : `Wrote ${changed} file(s).`);
