# Persian legal pages: review against English (privacy, accessibility, impressum)

Checked sentence by sentence. All numbers, periods and references match the English: 72 hours, 10 seconds, 3 seconds, 24 hours, 7 days, 3 / 6 / 10 years, age 13, 20 people, 200%, 320 px, Art. 6(1)(b)/(f), 13/14, 15–18, 20, 21, 28, 37(1), 77 GDPR, § 38(1) BDSG, § 5 DDG, § 36 VSBG, § 195 BGB, § 257 HGB, § 147 AO. Controller, processor, recipient and retention statements are faithful. Nothing was found added or left out. The impressum has no errors.

## Fixed (6 entries, 8 text edits)

1. **privacy.html, Your rights (Art. 16, 17, 18).**
   Before: «آن را اصلاح کنید» / «آن را حذف کنید» / «پردازش آن را محدود کنید»
   After: «اصلاح آن را بخواهید» / «حذف آن را بخواهید» / «محدود شدن پردازش آن را بخواهید»
   Why: the English "to have it corrected/deleted/restricted" is a right to make the controller act. The old text said the reader does it, which also clashes with the next paragraph ("we can't ... delete it for you").
2. **privacy.html, Tool servers, local servers.**
   Before: «در یک گفت‌وگوی سیستمی» After: «در یک پنجره گفت‌وگوی سیستمی»
   Why: «گفت‌وگو» is the page's word for "chat", so "a system chat" was a possible reading. The accessibility page already uses «پنجره گفت‌وگو» for "dialog".
3. **privacy.html, Links in answers.** The same change: «یک گفت‌وگوی سیستمی» became «یک پنجره گفت‌وگوی سیستمی».
4. **privacy.html, Updates.**
   Before: «(مگر روشن کنید، خاموش است)» After: «(مگر اینکه روشنش کنید، خاموش است)»
   Why: the old wording was ungrammatical (review note 13), and the meaning is unchanged.
5. **privacy.html, Retention, GitHub issues.**
   Before: «در مخزن عمومی می‌مانند» After: «در مخزن به‌صورت عمومی می‌مانند»
   Why: the English "stay public in the repository" is about the issues being public. The old text read as "stay in the public repository".
6. **accessibility.html, This website.**
   Before: «فقط HTML و CSS ساده است.» After: «از HTML و CSS ساده ساخته شده است.»
   Why: «فقط» (only) was added, and it contradicts the next sentences, which describe two scripts.

## Flagged for a human

1. **privacy.html (and the ar pages): article references in right-to-left text.** Examples: «(ماده 6(1)(f) GDPR)», «(§ 38(1) BDSG)», «ماده 37(1) GDPR», «ماده 6(1)(b)».
   Concern: only `code`/`kbd` get `direction: ltr; unicode-bidi: isolate` (site.css:190). Bare runs like `6(1)(f)` or `38(1)` inside a Persian paragraph will probably be reordered or have their brackets mirrored (for example "(f)(1)6"). This needs a check in a browser.
   Suggestion: wrap each reference in `<bdi>` or `<span dir="ltr">`, which is a structural change for the owner to decide. Inserting U+200E (LRM) would be the alternative.
2. **privacy.html: «افسر حفاظت از داده‌ها»** ("data protection officer").
   Concern: a calque. Persian GDPR texts more often use «مسئول حفاظت از داده‌ها».
   Suggestion: «مسئول حفاظت از داده‌ها (DPO)», changed in the glossary and in both mentions.
3. **privacy.html, Art. 21: «دلایل مشروع قانع‌کننده»** ("compelling legitimate grounds").
   Concern: «قانع‌کننده» means "convincing", which is weaker than the legal "compelling".
   Suggestion: «دلایل مشروع الزام‌آور».
4. **privacy.html: «برنامه» is used both for "the app" and for "program".** Examples: «برنامه‌هایی روی رایانه شما هستند که برنامه برای شما شروع‌شان می‌کند»; «برنامه‌های ابزار محلی که برنامه آن‌ها را شروع می‌کند».
   English: "Local servers are programs on your computer that the app starts for you" / "Local tool programs the app starts".
   Concern: it is unclear who starts what and who asks.
   Suggestion: «نرم‌افزار» or «برنامه ابزار» for "program", keeping «برنامه» for the app.
5. **accessibility.html: «Tab از یک artifact به برنامه بازمی‌گرداند.»**
   English: "Tab moves from an artifact back into the app."
   Concern: «بازمی‌گرداند» has no object, so it reads as "Tab returns [something]".
   Suggestion: «کلید Tab تمرکز را از یک artifact به برنامه بازمی‌گرداند.» This adds «تمرکز» (focus), which is implied but not written in the English.
6. **privacy.html, accessibility.html: capitalisation of Artifact.** The glossary says «Artifact / Artifactها». The text mixes «Artifactها» in headings and labels with «artifact / artifactها» in prose (the English does the same). Pick one form (review note 1).
7. **Article-reference convention (review note 7).** «ماده 6(1)(f)» is understandable. Iranian legal style would be «بند (f) از بند 1 ماده 6» or «ماده 6، بند 1، جزء f». Owner's choice, and it is linked to flag 1.
8. **privacy.html: «تا 10 ثانیه می‌توانید آن را لغو کنید»** ("You can undo this for 10 seconds").
   Concern: «لغو» means "cancel". «واگرد» or «بازگرداندن» is closer to "undo". Acceptable as is, so not changed. The same applies to "so you can undo" → «تا بتوانید لغو کنید».
9. **accessibility.html: «اعلامیه حقوقی انطباق»** ("legal declaration of conformity").
   Concern (review note 18): the usual term is «اعلامیه انطباق». A better order would be «اعلامیه انطباقِ حقوقی» or «اعلامیه رسمی انطباق».
