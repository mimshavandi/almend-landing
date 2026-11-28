# Relecture juridique fr (privacy, accessibility, impressum)

Checked sentence by sentence against `locales/en/`. Tags, ids, hrefs, `<code>`, `<kbd>` and every number match the English. Article and section references (Art. 6(1)(b)/(f), 13/14, 15–18, 20, 21, 28, 37(1), 77; § 38(1) BDSG, § 5 DDG, § 36 VSBG, § 195 BGB, § 257 HGB, § 147 AO), periods (24 hours, 7 days, 3 / 6 / 10 years, 10 seconds, 3 seconds, 72 hours, once an hour) and processor/controller roles are all carried over correctly.

## Fixed

1. **accessibility.html**, goal paragraph. The emphasis had moved, so it covered only "WCAG 2.2" and not the level.
   - Before: `Notre cible est le niveau AA des <strong>WCAG 2.2</strong>, appliqué…`
   - After: `Notre cible est le <strong>niveau AA des WCAG 2.2</strong>, appliqué…`
   - Why: the English puts **WCAG 2.2 level AA** in bold. The level is the commitment, so it belongs inside the bold.
2. **accessibility.html**, goal paragraph.
   - Before: `ce que nous savons manquer.`
   - After: `ce qui, à notre connaissance, manque.`
   - Why: "savoir manquer" is bad French and reads as "know how to miss". The English says "what we know is missing".
3. **privacy.html**, Changes to this policy.
   - Before: `Toute modification de ce type sera soumise à consentement préalable (opt-in)`
   - After: `Tout envoi de ce type sera soumis à consentement préalable (opt-in)`
   - Why: "Anything like that" means the app sending data, such as crash reports. The old French made the policy change itself opt-in, which changed what was promised.

## Flagged for a human

1. **impressum.html**, heading `Éditeur` (EN "Provider", meaning the service provider under § 5 DDG). "Éditeur" is the French LCEN term, and together with "Mentions légales" it can suggest that French law applies (review-notes 2). Suggestion: `Prestataire` or `Fournisseur du service`, or keep "Éditeur" on purpose.
2. **impressum.html**, `devant un organisme de conciliation des consommateurs (§ 36 VSBG)` (EN "before a consumer arbitration board"). This is not the official term. EU ADR texts in French use "entité de règlement extrajudiciaire des litiges" and France uses "médiateur de la consommation". Suggestion: `devant une entité de règlement extrajudiciaire des litiges de consommation (§ 36 VSBG)`.
3. **privacy.html**, Your rights, Art. 21: `ou si nous en avons besoin pour des revendications en justice` (EN "or need it for legal claims"). The meaning is right, but this is not the wording of the GDPR. Suggestion, from the French text of art. 21(1): `ou si le traitement est nécessaire à la constatation, à l'exercice ou à la défense de droits en justice`.
4. **privacy.html**, retention: `Les e-mails qui sont des courriers commerciaux` (EN "business letters", which are Handels- und Geschäftsbriefe under § 257 HGB). Suggestion: `qui constituent de la correspondance commerciale` or `des lettres commerciales`. Needs a lawyer's choice.
5. **privacy.html**, `accord de traitement des données` (EN "data processing agreement", used 3 times). This is understandable. The usual French GDPR term is `contrat de sous-traitance (art. 28 du RGPD)`, or the name Hostinger gives its document in French. Not changed, because it names Hostinger's own document.
6. **privacy.html**, Recipients, last bullet: `Notre fournisseur d'hébergement de messagerie … en tant que notre sous-traitant (art. 28 du RGPD)`. The French is faithful, but the **English source** may be inconsistent. The Apple bullet just above names Apple as the mailbox provider and does not call Apple a processor. Check whether this bullet means Apple (iCloud Mail, which for consumers is usually not an Art. 28 processor) or another provider, and fix the English first.
7. **privacy.html**, `le jeton n'est envoyé au miroir que si vous y consentez expressément` (EN "only if you opt in"). "expressément" adds a little emphasis. It is acceptable for opt-in, but if exact wording matters, use `que si vous l'activez (opt-in)`.
8. **privacy.html**, DPO paragraphs (twice): `suivi à grande échelle`. This is faithful to the English. The English itself shortens art. 37(1)(b), which says "suivi régulier et systématique à grande échelle". If it is fixed, fix it in the English and the French together.
