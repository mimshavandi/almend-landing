# Languages

almend.ai comes in English (the pages in `site/`, the source of truth) and six translations: **fr, de, it, es, ar, fa**. Arabic and Persian are right-to-left. Every translation is **machine translated, review pending** until a native speaker has reviewed it.

## How it fits together

- `site/**/index.html` are the English pages, written by hand.
- `locales/<lang>/` holds a language's words:
  - `ui.json`: header, footer, language menu, the download counter's words, and the messages `download.js` shows;
  - `pages.json`: each page's title and description, and `source`, a hash of the English text it was translated from;
  - `<page>.html`: the translated `<main>` of each page, written with the English link paths (`/privacy/`);
  - `glossary.md` and `review-notes.md`: the term choices, and what a reviewer should look at.
- `locales/glossary.md` has the rules for every language: what is never translated (Almend, product names, code, app labels), the shared terms, and the style.
- `node scripts/build-locales.mjs` writes the shared header, footer, language menu and hreflang links on every English page, builds `site/<lang>/…`, and writes `site/data/counter-strings.json`. The generated files are committed, so the site stays static and Hostinger needs no build step. CI runs `node scripts/build-locales.mjs --check`, which fails when they are out of date, or when a translation changes the English structure, a link, a code snippet, a file name or a size.

## Changing the English

1. Edit the English page in `site/`.
2. `node scripts/build-locales.mjs --extract` refreshes `locales/en/`.
3. The build warns "Stale translations" for every language page whose English changed. Update those fragments, then run `node scripts/build-locales.mjs --bless` to record the new English text as their source.

## Rules that matter

- **Legal pages** (privacy, accessibility, Impressum): the English version is binding. Each translation says so at the top (`legalNote`, and `impressumNote`: the English and German versions are binding). A translation never adds or removes a claim.
- **"Almend" is never translated.** Keep the file names, the app's English labels and the shipped names (Demios Desktop) as they are.
- **No automatic redirect** on the browser's language, and no tracking. The language menu is a plain `<details>`; the footer lists every language.
- Right-to-left: the stylesheet uses logical properties only, isolates code, hashes and file names as left-to-right, and uses system fonts that cover Arabic script. No font files, nothing from another origin.
- A page that doesn't exist in a language yet (today: the contact form and its result pages) links to the English page.

## Asset versions

Every asset URL in every page ends in `?v=<hash of the file>` (stylesheets, scripts, images, icons), so a browser that cached an old file asks for the new one when a page changes. `node scripts/build-locales.mjs` writes the hashes on all pages (English, the six languages and the 404); `node scripts/version-assets.mjs` does the same without rebuilding the languages. After you change anything in `site/assets/` or the favicons, run the build and commit the pages it rewrites. check-site fails on a missing or stale hash, on a broken `srcset` image, and on any asset that doesn't resolve.
