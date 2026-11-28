# Accessibility of the website

This repository is the source of the website [almend.ai](https://almend.ai). It's meant to be usable by everyone, including people who use a keyboard only, screen readers, magnification or high-contrast settings. The site's own statement is at [almend.ai/accessibility](https://almend.ai/accessibility). The app has its own: [Almend Desktop's ACCESSIBILITY.md](https://github.com/mimshavandi/almend-desktop/blob/main/.github/ACCESSIBILITY.md).

## Our priorities

Our **target** is [WCAG 2.2](https://www.w3.org/TR/WCAG22/) level AA. It is a target, not a claim: the site does not claim full conformance.

What the site does today: it is plain HTML and CSS; each page has a skip link, landmarks and headings in order, a visible focus outline and text alternatives for images; it follows your system's light or dark setting, turns off animation when you ask for reduced motion, and works at 200% zoom and on screens 320 pixels wide without scrolling sideways. Before a change goes live, an automated check validates the HTML and every link between pages.

## Report a barrier

If something on the site is hard or impossible to use, tell us in whichever way suits you:

- **Email:** hello@almend.ai.
- **A GitHub issue:** [open an accessibility issue](https://github.com/mimshavandi/almend-landing/issues/new?template=accessibility.yml). It gets the `accessibility` label.

It helps if you tell us what you were trying to do, your operating system and any assistive technology you use, but **you don't have to**. We never ask you to say whether you have a disability, and we don't need screenshots or recordings. A plain description is enough.

## What happens next

We read every report, acknowledge it and decide how to deal with it. We aim to reply within 72 hours.

## Supported environments

The site is plain HTML and CSS. We have not yet formally tested it with specific browsers, operating systems or screen readers.

## Known limitations

Not checked yet on the website: a full screen-reader pass.

## Who maintains this

The project's owner maintains this page and the site's accessibility statement. To give feedback on either, write to hello@almend.ai or open an accessibility issue.
