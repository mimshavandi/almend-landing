#!/usr/bin/env node
// Gives every asset URL in the pages a content hash, so a browser that cached an old stylesheet,
// script or screenshot (Hostinger sends max-age=7 days for /assets) asks for the new one as soon
// as the page points at it:
//
//   <link rel="stylesheet" href="/assets/site.css?v=4f2a9c1b3d">
//
// The hash is the first 10 hex digits of the SHA-256 of the file's bytes, so it changes exactly when
// the file does. It covers every href, src and srcset that points at /assets/… or the favicons, on
// every page (English, the six languages, the 404).
//
//   node scripts/version-assets.mjs            update the pages in site/
//   node scripts/version-assets.mjs --check    fail if any asset URL has no hash or a stale one
//
// scripts/build-locales.mjs applies the same function to every page it writes, so a normal build
// already versions everything; check-site.mjs verifies the result on every page.
import { readFileSync, writeFileSync, readdirSync, statSync, existsSync } from "node:fs";
import { createHash } from "node:crypto";
import { join, relative } from "node:path";

const ROOT = "site";

export function assetHash(file) {
  return createHash("sha256").update(readFileSync(file)).digest("hex").slice(0, 10);
}

// href="/assets/site.css", src="/assets/screens/x.webp", srcset="/assets/…", href="/favicon.svg",
// with or without an existing ?v=… (replaced). External URLs and anchors never match.
export const ASSET_URL = /(\s(?:href|src|srcset)=")(\/(?:assets\/[^"?#\s]+|favicon\.(?:svg|png)))(?:\?v=[0-9a-f]*)?(")/g;

// Returns the page's HTML with a current hash on every asset URL whose file exists.
export function versionHtml(html, root = ROOT) {
  return html.replace(ASSET_URL, (m, before, path, after) => {
    const file = join(root, path);
    return existsSync(file) ? `${before}${path}?v=${assetHash(file)}${after}` : m;
  });
}

function walk(dir) {
  return readdirSync(dir).flatMap((n) => {
    const p = join(dir, n);
    return statSync(p).isDirectory() ? walk(p) : [p];
  });
}

if (import.meta.url === `file://${process.argv[1]}` || process.argv[1]?.endsWith("version-assets.mjs")) {
  const check = process.argv.includes("--check");
  let changed = 0;
  for (const file of walk(ROOT).filter((f) => f.endsWith(".html"))) {
    const html = readFileSync(file, "utf8");
    const next = versionHtml(html);
    if (next === html) continue;
    changed++;
    if (check) console.error(`asset versions out of date: ${relative(".", file)}`);
    else writeFileSync(file, next);
  }
  if (check && changed) { console.error("Run: node scripts/version-assets.mjs"); process.exit(1); }
  console.log(check ? "Asset versions are up to date." : `Versioned assets on ${changed} page(s).`);
}
