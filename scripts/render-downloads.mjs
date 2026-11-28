#!/usr/bin/env node
// Renders the Get it page's download counter at build time (Pages workflow, build job).
// Reads GitHub's public release statistics for mimshavandi/almend-desktop: all releases,
// pre-releases included, every page. Sums download_count per OS by file type, writes
// site/data/downloads.json, and fills the block between the downloads markers in
// site/download/index.html. Nothing is committed, and visitors' browsers make no request.
//
//   node scripts/render-downloads.mjs                     live (uses GH_TOKEN if set)
//   node scripts/render-downloads.mjs --fixture file.json  a saved /releases response, for tests
import { readFileSync, writeFileSync, mkdirSync, existsSync } from "node:fs";

const REPO = "mimshavandi/almend-desktop";
const PAGE = "site/download/index.html";
const OUT = "site/data/downloads.json";
const STRINGS = "site/data/counter-strings.json";

// Installers only. Checksums, signatures and updater files (SHA256SUMS.txt, *.sig,
// latest.json, *.tar.gz) don't count.
export function osOf(name) {
  if (/\.dmg$/i.test(name)) return "macos";
  if (/\.exe$/i.test(name)) return "windows";
  if (/\.(AppImage|deb|rpm)$/i.test(name)) return "linux";
  return null;
}

async function releases() {
  const fixture = process.argv.indexOf("--fixture");
  if (fixture > 0) return JSON.parse(readFileSync(process.argv[fixture + 1], "utf8"));
  const all = [];
  for (let page = 1; ; page++) {
    const res = await fetch(`https://api.github.com/repos/${REPO}/releases?per_page=100&page=${page}`, {
      headers: {
        Accept: "application/vnd.github+json",
        "X-GitHub-Api-Version": "2022-11-28",
        "User-Agent": "almend-landing-build",
        ...(process.env.GH_TOKEN ? { Authorization: `Bearer ${process.env.GH_TOKEN}` } : {}),
      },
    });
    if (!res.ok) throw new Error(`GitHub API ${res.status} on page ${page}`);
    const batch = await res.json();
    if (!Array.isArray(batch)) throw new Error("unexpected API response");
    all.push(...batch);
    if (batch.length < 100) return all;
  }
}

export function count(list) {
  const byOs = { macos: 0, windows: 0, linux: 0 };
  for (const r of list) {
    if (r.draft) continue;
    for (const a of r.assets ?? []) {
      const os = osOf(String(a.name ?? ""));
      const n = Number(a.download_count);
      if (os && Number.isSafeInteger(n) && n >= 0) byOs[os] += n;
    }
  }
  return { total: byOs.macos + byOs.windows + byOs.linux, by_os: byOs, releases: list.filter((r) => !r.draft).length };
}

// The counter's words come from site/data/counter-strings.json, written by build-locales.mjs from
// locales/<lang>/ui.json. English is built in, so the counter works without it.
const EN = {
  one: "{n} download",
  other: "{n} downloads",
  note: "All releases, from GitHub's public release statistics. Updated {cadence}; last on {date}.",
  cadenceHour: "every hour",
  cadence6: "every 6 hours",
  sep: ",",
};
const group = (n, sep) => String(n).replace(/\B(?=(\d{3})+(?!\d))/g, sep);

// lang "en" keeps the long English date; other languages use the ISO date (2026-11-28), which
// reads the same everywhere. `cadence` is "cadence6" (the Pages build) or "cadenceHour".
export function block(stats, updatedAt, lang = "en", S = EN, cadence = "cadence6") {
  const d = new Date(updatedAt);
  const day = lang === "en"
    ? d.toLocaleDateString("en-GB", { day: "numeric", month: "long", year: "numeric", timeZone: "UTC" })
    : d.toISOString().slice(0, 10);
  const o = stats.by_os;
  const num = (n) => `<span class="num">${group(n, S.sep)}</span>`;
  const total = (stats.total === 1 ? S.one : S.other).replace("{n}", num(stats.total));
  const note = S.note.replace("{cadence}", S[cadence]).replace("{date}", `<time datetime="${d.toISOString()}">${day}</time>`);
  return `<section class="downloads" aria-labelledby="downloads-title">
      <h2 id="downloads-title" class="downloads-total">${total}</h2>
      <ul class="downloads-split">
        <li>macOS ${num(o.macos)}</li>
        <li>Windows ${num(o.windows)}</li>
        <li>Linux ${num(o.linux)}</li>
      </ul>
      <p class="downloads-note">${note}</p>
    </section>`;
}

const updatedAt = new Date().toISOString();
const stats = count(await releases());
mkdirSync("site/data", { recursive: true });
writeFileSync(OUT, JSON.stringify({ updated_at: updatedAt, ...stats }, null, 2) + "\n");

const strings = existsSync(STRINGS) ? JSON.parse(readFileSync(STRINGS, "utf8")) : { en: EN };
const re = /(<!-- downloads:start -->)[\s\S]*?(<!-- downloads:end -->)/;
for (const lang of Object.keys(strings)) {
  const file = lang === "en" ? PAGE : `site/${lang}/download/index.html`;
  if (!existsSync(file)) continue;
  const html = readFileSync(file, "utf8");
  if (!re.test(html)) throw new Error(`${file} has no downloads markers`);
  writeFileSync(file, html.replace(re, `$1\n    ${block(stats, updatedAt, lang, { ...EN, ...strings[lang] })}\n    $2`));
}
console.log(`Downloads: ${stats.total} (macOS ${stats.by_os.macos}, Windows ${stats.by_os.windows}, Linux ${stats.by_os.linux}) across ${stats.releases} releases.`);
