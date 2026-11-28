# Arabic legal pages: review against English (privacy, accessibility, impressum)

Scope: sentence-by-sentence faithfulness check of `locales/ar/privacy.html`, `accessibility.html`, `impressum.html` against `locales/en/`. HTML, ids, hrefs, code and numbers were checked and are unchanged. All article/section numbers, periods (10 seconds, 24 hours, 72 hours, 7 days, 3 / 6 / 10 years, 3 seconds, 20 people, age 13), roles (controller, processor), recipients and retention rules match the English.

## Fixed

1. **impressum.html** (intro)
   - Before: `ينطبق على موقع almend.ai`
   - After: `وتنطبق على موقع almend.ai`
   - Why: the implied subject is «معلومات» (non-human plural, so feminine singular agreement). The masculine verb has no clear subject.

2. **accessibility.html** (Automated checks)
   - Before: `بدورها واسمها المتاحين`
   - After: `بدورها واسمها الخاصين بإمكانية الوصول`
   - Why: «متاح» means "available", not "accessible". EN: "by their accessible role and name".

3. **accessibility.html** (Known gaps, screen readers)
   - Before: `لن ندّعي أن التطبيق متاح للجميع`
   - After: `لن ندّعي أن التطبيق يستوفي متطلبات إمكانية الوصول`
   - Why: "available to everyone" is not "accessible". Using the page's own term (إمكانية الوصول) keeps the caveat exact.

4. **accessibility.html** (Known gaps, generated content)
   - Before: `لا نستطيع ضمان أنها متاحة:`
   - After: `لا نستطيع ضمان أنها تستوفي متطلبات إمكانية الوصول:`
   - Why: as above. «متاحة» says "we can't guarantee they are available", which is a different claim.

5. **accessibility.html** (Artifacts on Windows)
   - Before: `من العنصر المُنشأ إلى التطبيق.`
   - After: `من العنصر المُنشأ عائدًا إلى التطبيق.`
   - Why: "back into the app" had lost "back".

6. **privacy.html** (Tool servers)
   - Before: `ولا يُوثَق بخادم بعيد في أن يحدّد`
   - After: `ولا يُوثَق أبدًا بخادم بعيد في أن يحدّد`
   - Why: EN says "is **never** trusted". "never" had been dropped.

7. **privacy.html** (Remove a tool server)
   - Before: `فورًا، وتُحتفَظ بها في الذاكرة`
   - After: `فورًا، ويُحتفَظ بها في الذاكرة`
   - Why: the impersonal passive of «احتفظ بـ» is masculine (يُحتفَظ بها). The same sentence pattern is already correct in the API-key item.

## Flagged for a human

1. **privacy.html, Your rights (Art. 21)**: `أو نحتاج إليها لإثبات مطالبات قانونية أو ممارستها أو الدفاع عنها`. EN: "or need it for legal claims." Concern: this is an expansion (the translator's note 5). It matches Art. 21(1) GDPR, so it does not change the meaning, but it adds wording the English does not have. Suggestion: if strict parity is wanted, use `أو نحتاج إليها لمطالبات قانونية`.

2. **privacy.html, Who we are / Controller (Art. 37(1))**: `رصدًا واسع النطاق`. EN: "large-scale monitoring". Concern: the official Arabic GDPR wording for Art. 37(1)(b) is closer to «مراقبة منتظمة ومنهجية على نطاق واسع». «رصد» is understandable but is not the standard term (note 6). Suggestion: `مراقبة واسعة النطاق`.

3. **All pages, citation convention**: `المادة 6(1)(و)` / `(ب)` and `المادة 38(1) من قانون BDSG`, `المادة 195 من القانون المدني الألماني BGB`. Concern: GDPR sub-letters are given in Arabic letter order ((f)=(و), (b)=(ب)). Some Arabic GDPR sources keep the Latin (f)/(b), and German "§" is often rendered «الفقرة» or «البند», not «المادة» (notes 2 and 3). The citations are not wrong, but a reader comparing them with an English or German source may be confused. Also confirm on a real RTL render that `6(1)(و)` displays in the right order. No change made.

4. **privacy.html, controller term**: `المسؤول عن المعالجة (المتحكم)` is used in the heading and in Who we are; elsewhere the text only says «المسؤول». This is consistent and acceptable. Confirm the preferred term (note 4).

5. **privacy.html, This website**: `إحصاءات الإصدارات العامة في GitHub`. EN: "GitHub's public release statistics". Concern: «العامة» may attach to «الإصدارات» ("statistics of the public releases") instead of to the statistics. The meaning is close either way. Suggestion: `الإحصاءات العامة لإصدارات GitHub`.

6. **privacy.html, Updates / Downloads**: `github.com، الذي يحوّله إلى release-assets.githubusercontent.com`. EN: "which sends it on to". Concern: «يحوّله» reads as "redirects it" or "converts it". Redirect is technically right, but check that it reads naturally. Suggestion: `الذي يُعيد توجيهه إلى`.

7. **accessibility.html vs privacy.html, Contact page name**: the accessibility page says `صفحة «اتصل بنا»`, while privacy says `صفحة الاتصال`. Concern: the same page has two names. Use whichever matches the Arabic navigation label in `ui.json`.

8. **accessibility.html, design rules**: `تُعلَن الإجابة المتدفقة مرة واحدة، بلطف`. EN: "announced once, politely". Concern: «بلطف» is literal. The technical sense is "without interrupting" (aria-live polite), as in note 19. Suggestion: `دون مقاطعة ما يُقرأ`, keeping the `aria-live="polite"` code token as is.

9. **accessibility.html, publisher line**: `الجهة الناشرة لـ Almend Desktop هي Mahdi Shavandi`. The meaning is correct. «الجهة» suggests an organisation rather than a person (note 1). Suggestion: `ينشر Almend Desktop السيد Mahdi Shavandi`, or `ناشر Almend Desktop هو Mahdi Shavandi`.

10. **privacy.html, contact script**: `وهو ما لا يفعله إلا الروبوتات`. The meaning is correct. A native reviewer may prefer `وهو ما لا تفعله إلا برامج الروبوت`. This is style and agreement only.
