# almend-landing

The website for [almend.ai](https://almend.ai): a small static site about Almend Desktop. It's deployed to Hostinger as a static upload of `site/`, and the download counts are refreshed there every hour by `scripts/hostinger/render-downloads.php`.

Content follows the same rule as the app's store listing: describe only what the released app does today. No trackers or analytics.

## Working on the site

- `node scripts/check-site.mjs` checks the HTML, links, anchors, languages, asset versions and the style rules.
- After changing English text, an asset, or a language file, run `node scripts/build-locales.mjs` (see `locales/README.md`) and commit what it rewrites. It also puts a content hash on every asset URL, so returning visitors never see an old stylesheet.
