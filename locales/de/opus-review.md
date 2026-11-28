# Review of the German legal pages (privacy, accessibility, impressum)

Checked sentence by sentence against `locales/en/*.html`. No omissions, added claims, wrong numbers, periods or article references found. The HTML, ids, hrefs and code tokens match the English. The Impressum is accurate and idiomatic.

## Fixed

1. **de/privacy.html**, Changes to this policy (missing comma before a subordinate clause)
   - Before: `aktualisieren wir diese Erklärung <strong>bevor</strong> diese Version veröffentlicht wird`
   - After: `aktualisieren wir diese Erklärung, <strong>bevor</strong> diese Version veröffentlicht wird`
2. **de/privacy.html**, Recipients, GitHub (wrong article: "das Statement" is neuter)
   - Before: `nach der <a …>GitHub General Privacy Statement</a>`
   - After: `nach dem <a …>GitHub General Privacy Statement</a>`
3. **de/privacy.html**, Your rights, Art. 21 (use the term from the German GDPR text)
   - Before: `es sei denn, wir haben zwingende berechtigte Gründe`
   - After: `es sei denn, wir haben zwingende schutzwürdige Gründe`
   - Why: Art. 21(1) uses "compelling legitimate grounds" in English and "zwingende schutzwürdige Gründe" in German.
4. **de/accessibility.html**, Known gaps, macOS (wrong article: "der WebDriver")
   - Before: `WKWebView hat kein WebDriver`
   - After: `WKWebView hat keinen WebDriver`

## Flagged for a human

1. **de/privacy.html** (Who we are, and Controller): § 38(1) BDSG
   - DE: „Es beschäftigen sich in der Regel weniger als 20 Personen mit der Verarbeitung personenbezogener Daten für uns (§ 38 Abs. 1 BDSG)“
   - EN: "fewer than 20 people regularly process personal data for us (§ 38(1) BDSG)"
   - The German renders the English faithfully. Both differ from the statute, which says „in der Regel mindestens 20 Personen ständig mit der automatisierten Verarbeitung personenbezogener Daten beschäftigen“. § 38(1) sentence 2 also requires a DPO, whatever the headcount, when a data protection impact assessment (Art. 35) is needed or when data is processed commercially for transfer or market research. The English statement leaves both of these out. If the owner agrees, align both languages with the statute, for example: „weil in der Regel weniger als 20 Personen ständig mit der automatisierten Verarbeitung personenbezogener Daten beschäftigt sind (§ 38 Abs. 1 BDSG)“.
2. **de/privacy.html** (the same two places): Art. 37(1) DSGVO
   - DE: „unsere Kerntätigkeit besteht nicht in einer umfangreichen Überwachung oder der Verarbeitung besonderer Datenkategorien“
   - EN: "our core activities don't involve large-scale monitoring or special categories of data"
   - The German is close to the statute and a little narrower than "involve". The statute says „umfangreiche regelmäßige und systematische Überwachung“ and „besonderer Kategorien von Daten gemäß Art. 9“. Neither language mentions lit. a (public bodies), which does not apply here anyway. Acceptable. For statutory wording use „besonderer Kategorien von Daten“.
3. **de/privacy.html** (Who we are): role under the EU AI Act
   - DE: „Mahdi Shavandi ist außerdem Anbieter der App im Sinne der EU-KI-Verordnung (EU AI Act).“
   - EN: "Mahdi Shavandi is also the provider of the app under the EU AI Act."
   - „Anbieter“ is the correct counterpart of "provider" (Art. 3 Nr. 3 KI-VO), so the translation is faithful. Whether the role is right is a substantive question for a lawyer: the app may not be an "AI system" placed on the market by him, since it uses third-party models and local models the user downloads. Do not change it to „Betreiber“, which means deployer, the user's role.
4. **de/privacy.html** (Tool servers): "read-only" rendered as „schreibgeschützt“
   - DE: „Werkzeuge, die ein Server als schreibgeschützt kennzeichnet“ / „seine eigenen Werkzeuge als schreibgeschützt zu kennzeichnen“
   - EN: "Tools a server marks as read-only" / "mark its own tools read-only"
   - „schreibgeschützt“ means write-protected, a property of a file. Here the meaning is a tool that only reads. Suggestion: „als nur lesend“.
5. **de/privacy.html** (Tool servers): „Es gilt jeweils die eigene Richtlinie des Servers.“
   - EN: "Each server's own policy applies."
   - „Richtlinie“ is vague. From the context, the English means the privacy policy. Suggestion: „Es gilt jeweils die eigene Datenschutzerklärung des Servers.“ Only if the owner confirms that meaning.
6. **de/privacy.html** (GDPR section): „treffen keine automatisierten Entscheidungen über Sie, auch kein Profiling“
   - EN: "make automated decisions about you, including profiling"
   - The German is slightly broader (no profiling at all) and the collocation is awkward („Profiling treffen“). Suggestion: „treffen keine automatisierten Entscheidungen über Sie, einschließlich Profiling“. The broader reading is also true, so this is low risk.
7. **de/privacy.html** (Changes): „Alles dieser Art ist ein Opt-in“
   - EN: "Anything like that will be opt-in"
   - A future promise rendered in the present tense. It is acceptable German, but „wird … freiwillig (Opt-in) sein“ keeps the promise explicit.
8. **de/privacy.html** (Hugging Face): „wenn Sie dem ausdrücklich zustimmen“
   - EN: "only if you opt in"
   - „ausdrücklich“ is slightly more than the English. It is accurate for an opt-in, so it can stay.
9. **Source issue (EN and DE), de/privacy.html** (Recipients)
   - The list names Apple as the mailbox provider, with no role given, and then "Our email hosting provider … processor (Art. 28 GDPR)" as a separate, unnamed item. Hostinger's mail service, which relays contact-form messages, is not listed as a recipient. The translation is faithful. The owner should check whether these two items mean the same provider and state Apple's role.
10. **de/accessibility.html** (Design rules): „einmal, höflich (ohne Unterbrechung), angesagt“
    - EN: "announced once, politely"
    - The parenthesis is an addition (the translator's note 12). It explains "polite" correctly. Keep or remove it, at the owner's choice.
11. **de/accessibility.html** (Our goal): „was uns nach unserer Kenntnis fehlt“
    - EN: "what we know is missing"
    - „uns fehlt“ can read as "what we lack". Suggestion: „was nach unserer Kenntnis noch fehlt“.
12. **de/impressum.html**: no errors. As an option, „Angaben gemäß § 5 DDG“ is the more usual opening formula. The current wording is correct.
