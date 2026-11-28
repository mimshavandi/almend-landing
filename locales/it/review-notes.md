# Note di revisione (it)

1. "On this device" (pill in home.html): kept in English as an app label per the glossary. Doubt: a visitor may prefer "Su questo dispositivo"; the app itself shows English.
2. "Get it" in nav: "Scaricalo". In the English page the download page is called "the Get it page" (download.html, privacy, accessibility, CTA band). Italian says "la pagina di download" / "pagina di download" instead, because "Scaricalo" does not work as a page name. Check consistency with the nav label.
3. "Artifacts" rendered as "artifact" (invariable) and "tool server" kept in English. Doubt: whether Italian readers expect "artefatti" and "server di strumenti".
4. "Early preview" as "Preview iniziale" and "source available" as "sorgente disponibile" ("Sorgente disponibile" is the h2). Not an established Italian term; "open source" avoided on purpose.
5. Privacy, "Almend Desktop ('the app') ... Mahdi Shavandi is also the provider of the app under the EU AI Act": "fornitore ... ai sensi del Regolamento UE sull'IA (EU AI Act)". Check the official term (Regolamento (UE) 2024/1689, "fornitore" is the standard term); no number was added.
6. "Regolamento generale sulla protezione dei dati dell'UE (GDPR, Regolamento (UE) 2016/679)": the regulation number was added as requested by the task; the English only says "EU General Data Protection Regulation (GDPR)". Reviewer may remove it if a strict mirror is wanted.
7. "who is responsible for this policy and is the controller": "responsabile di questa informativa ed è il titolare del trattamento". "Responsabile" here is not the GDPR "responsabile del trattamento" (processor); the two nearby uses could confuse. Consider "è l'autore di questa informativa" or similar.
8. "§ 38(1) BDSG", "§ 195 BGB", "§ 257 HGB, § 147 AO", "§ 36 VSBG", "§ 5 DDG": kept as German references, with "par. 1" in Italian for § 38(1) BDSG. German law terms not translated further. Check the Italian citation convention.
9. "§ 5 of the German Digital Services Act (Digitale-Dienste-Gesetz, DDG)": "legge tedesca sui servizi digitali". The official Italian name does not exist; descriptive translation.
10. "consumer arbitration board (§ 36 VSBG)": "organismo di conciliazione dei consumatori". VSBG calls it "Verbraucherschlichtungsstelle"; Italian equivalent is "organismo ADR". Check the term.
11. "the standard limitation period, § 195 BGB": "il termine di prescrizione ordinario". Check against the German notion of "regelmäßige Verjährungsfrist".
12. "business letters ... commercial or tax law" (Handelsbriefe): "lettere commerciali ... diritto commerciale o tributario". Correct in meaning but check.
13. "Landesbeauftragte für Datenschutz und Informationsfreiheit Nordrhein-Westfalen (LDI NRW)": not translated, "Sito web:" translated.
14. "Art. 6(1)(b)" in the English table: "art. 6, par. 1, lett. b)". In the table "Art. 6(1)(b)" and "(Art. 6(1)(f))" follow the same form. The English "(Art. 16)", "(Art. 17)" short forms kept as "art. 16".
15. "compelling legitimate grounds or need it for legal claims": "motivi legittimi cogenti o ne abbiamo bisogno per far valere diritti in sede giudiziaria". Art. 21(1) GDPR wording in Italian is "motivi legittimi cogenti ... oppure per l'accertamento, l'esercizio o la difesa di un diritto in sede giudiziaria"; the English is shortened, so the Italian follows the English.
16. "in particular in the EU country where you live or work, or where you think a breach happened": kept faithful to the English, which differs slightly from the exact Art. 77 text.
17. "Do we receive it?" table heading: "Li riceviamo?". Data columns are plural in Italian, singular rows ("Sì." / "No."): check agreement in each row.
18. "Sign in" / "Sign out" / "Remove" / "More actions" / "Delete project" / "Report a problem" / "Report this answer" / "Open in browser" / "Install and restart" / "Check for updates" etc.: kept in English as app labels. The quoted label "Allow in this chat" is in «...» quotes, as is "Demios Desktop" (client name).
19. "labelled 'AI-generated · Made by' the model that wrote it": "etichettata 'AI-generated · Made by' seguito dal modello che l'ha scritta". The app label is kept in English.
20. "Your provider" pill: translated as "Il tuo provider" although it could also be an app label. Check against the app.
21. "a sealed-off frame" (artifacts): "frame isolato". Check the term.
22. "Control-click (or right-click)": "clic con il tasto Control premuto (o clic destro)". macOS menu names (Apple menu, About This Mac, System Settings, Privacy & Security, Open Anyway, Open) kept in English, as the Italian macOS UI would show other names; the app labels rule was followed, but the real macOS labels depend on the user's system language (Italian: "Informazioni su questo Mac", "Impostazioni di Sistema"). A reviewer may want to add the Italian names in parentheses.
23. "'Chip: Apple M…' / 'Processor: … Intel'": left in English as the screen text; the Italian macOS shows "Chip" / "Processore". Same doubt as above.
24. "Windows protected your PC", "More info", "Run anyway": kept in English; the Italian Windows shows "Windows ha protetto il PC", "Ulteriori informazioni", "Esegui comunque".
25. "ToC" nav aria-label "On this page" → "In questa pagina".
26. "the Left and Right arrow keys move between tabs": "schede" used for both app tabs and approval cards ("scheda di approvazione" for "approval card"). Ambiguous. Consider "carta"/"riquadro" for card.
27. "Apple silicon (M1 and later)": "M1 e successivi".
28. "reduced motion" / "forced-colours modes": "riduzione del movimento" / "modalità a colori forzati". Check the standard accessibility terms.
29. "Delete all" (privacy: "Delete all doesn't remove skills ..."): kept as a short label in English as in the English text.
30. "Hugging Face's `HF_ENDPOINT` mirror ... the token goes to the mirror only if you opt in": "solo se lo consenti". Check that "opt in" is faithfully expressed.
31. Meta dates: "28 November 2026" → "28 novembre 2026"; the download page date "26 November 2026" → "26 novembre 2026" inside the downloads block. Note that the build may regenerate this block in English-style date; verify the render script handles locale.
32. Download page: <h2 id="downloads-title"> text "20 download": the block between the downloads markers is regenerated by the build, so its wording will be overwritten by the script's ui.json strings.
