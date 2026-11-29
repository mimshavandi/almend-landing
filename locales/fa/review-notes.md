# Review notes (fa)

1. "Artifact(s)" kept in Latin letters everywhere (headings, prose, "Artifactها"). Doubt: the glossary says to translate "artifact"; no established Persian term exists. Reviewer: decide between Latin, «آرتیفکت», or a descriptive term.
2. The pills "On this device" and "Your provider" in home.html are left in English because they are labels from the app's interface ("Almend labels"). Reviewer: confirm this is wanted on a Persian page.
3. "keychain" rendered «کی‌چین (keychain)» in the first mention only in some places; no standard Persian term. Consistency check advised.
4. "sandbox" rendered «جعبه شنی (sandbox)»; some readers may prefer plain «سندباکس».
5. "Tools ask first" / "Tools a server marks as read-only" rendered with «فقط‌خواندنی» (with ZWNJ); check readability.
6. "Get it" rendered «دریافت» in nav; on the page title «دریافت Almend Desktop». Confirm it works as the nav call to action and in the download page text where the English says "the Get it page".
7. Legal: "controller" = «کنترل‌کننده داده», "processor" = «پردازشگر داده»; "Art. 6(1)(f) GDPR" written «ماده 6(1)(f) GDPR». Confirm the local convention for article references (ماده vs. بند).
8. Legal: "EU AI Act" rendered «قانون هوش مصنوعی اتحادیه اروپا (EU AI Act)»; "provider of the app under the EU AI Act" rendered «ارائه‌دهنده برنامه» (the AI Act term "provider" has a legal meaning; Persian has no fixed equivalent).
9. Legal: "Standard Contractual Clauses" rendered «بندهای قراردادی استاندارد»; confirm the term used in Persian GDPR texts.
10. Legal: "limitation period (§ 195 BGB)" rendered «مهلت مرور زمان استاندارد»; confirm the term.
11. Legal: "legal claims" rendered «ادعاهای حقوقی»; "compelling legitimate grounds" rendered «دلایل مشروع قانع‌کننده».
12. Legal: German references (§ 5 DDG, § 36 VSBG, § 38(1) BDSG, § 195 BGB, § 257 HGB, § 147 AO) kept unchanged; the Impressum says "consumer arbitration board" rendered «هیئت داوری مصرف‌کننده».
13. "Check for updates when Demios starts" and other app labels kept in English as bold labels; the sentence "(it's off unless you do)" rendered «(مگر روشن کنید، خاموش است)», which reads slightly awkward.
14. "AI-generated · Made by" kept in English inside Persian quotes «...» because it is a label shown in the app.
15. Dates: "28 November 2026" and "26 November 2026" written «28 نوامبر 2026» with Western digits and the Gregorian month name in Persian. The "last on {date}" in ui.json is filled by the build; confirm the build produces a Persian-readable date.
16. "Early preview · v0.1.0" pill: «پیش‌نمایش اولیه · v0.1.0»; the middle dot is kept; check bidi rendering.
17. The sentence "Not sure which Mac you have?" quotes the system's English text «Chip: Apple M…» and «Processor: … Intel» inside Persian quotes; bidi order of the ellipsis may look odd.
18. "Does not claim full conformance" / "voluntary and is not a legal declaration of conformity" in the accessibility statement: «اعلامیه حقوقی انطباق»; confirm the standard Persian term for "declaration of conformity" («اعلامیه انطباق»).
19. In ui.json the counter "one" and "other" are identical («{n} بارگیری»); the English plural "downloads" is not distinguished in Persian.
20. The "Email me the link" button: the English is an imperative to the site; rendered «پیوند را برایم ایمیل کن» (informal imperative as a button label, in the user's voice). Confirm tone against the polite «شما» register.
