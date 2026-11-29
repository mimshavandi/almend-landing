# Translation glossary and rules

For every language (fr, de, it, es, ar, fa). Each language also keeps its own `locales/<lang>/glossary.md` with the term choices made, so pages stay consistent. Everything marked machine translated needs review by a native speaker before the owner publishes it.

## Never translate

- **Almend**, **Almend Desktop**: the brand. Never translated, transliterated or declined.
- **Demios Desktop**: the preview's current name (installer file names, the installed app, the "still named" notice). Keep it as written.
- Product and technical names: Hugging Face, llama.cpp, GGUF, GitHub, macOS, Windows, Linux, Apple silicon, Intel, MCP, API, HTTPS, SHA-256, SHA256SUMS.txt, AppImage, `dn`, `demios://`, PolyForm Shield License 1.0.0, Apache-2.0, SECURITY.md, CHANGELOG.
- Code, commands, file names, hashes, versions (0.1.0), numbers, URLs, e-mail addresses (hello@almend.ai), keyboard shortcuts (⌘, Ctrl, Enter).
- **App labels**: the app's interface is in English, so labels written in bold as they appear in the app stay exactly as written, for example **Settings → General → About**, **Allow once**, **Delete all local data**, **Check for updates**. Explain around them in your language; do not translate the label itself.

## Translate, consistently

| English | Notes |
|---|---|
| preview, early preview | a pre-release for trying out; not "beta" unless the language has no better word |
| installer | the file you run to install the app |
| unsigned | not digitally signed by the publisher (so the system warns) |
| checksum / SHA-256 | keep "SHA-256"; "checksum" may be translated |
| on this device / On this device | the model runs on the user's own computer; this phrase is a label in the app, so keep it recognisable |
| model | an AI language model |
| provider | a company whose AI model you reach with your own API key (Anthropic, OpenAI, Google Gemini) |
| API key | keep "API"; translate "key" |
| keychain | the operating system's secret store |
| tool server | a program that gives the AI model tools (MCP) |
| artifact | a document, code or small app the AI model makes, shown in a side pane |
| source available | the code can be read, built and changed under a licence with a limit; **not** "open source" |
| controller, processor | GDPR roles: use the standard term of the language's GDPR text |
| legitimate interest | Art. 6(1)(f) GDPR |
| Get it | the call to action that leads to the download page: a short, natural verb phrase |
| Legal notice | the page title for the Impressum; in German keep "Impressum" |

## Style

- Plain, calm and precise, the same register as the English. No marketing language, no exclamation marks.
- Do not add, remove or soften claims. Every sentence says what the English says. Limits and caveats ("not yet", "unsigned", "doesn't update itself yet") stay.
- Legal pages: faithful, with the standard legal vocabulary of the language. Do not improve or shorten. Article references follow the local convention (for example "Art. 6 Abs. 1 lit. f DSGVO").
- Keep the HTML exactly: tags, classes, ids, `href` paths (write links with the English paths such as `/privacy/`; the build rewrites them for your language), anchors and attributes. Translate only the text people read, plus `alt`, `aria-label` and `title` values.
- Right-to-left (ar, fa): write naturally in the language; leave Latin names, code and numbers as they are (the browser orders them); do not insert direction marks unless a sentence would otherwise read wrong.
