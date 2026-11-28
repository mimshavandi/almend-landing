# Revisione delle pagine legali (it): privacy, accessibility, impressum

Checked sentence by sentence against `locales/en/`. Every number, period, duration and legal reference matches the English: 20 people, § 38(1) BDSG, art. 37(1), artt. 13/14, art. 6(1)(b)/(f), art. 28, artt. 15–21, art. 77, 24 hours, 3 seconds, 7 days, 10 seconds, 3 years, 6/10 years, § 195 BGB, § 257 HGB, § 147 AO, § 5 DDG, § 36 VSBG, 72 hours, 13 years, 200%, 320 px. The roles are correct: titolare = Mahdi Shavandi; Hostinger and the email host = responsabile del trattamento; providers, Hugging Face and tool servers = not processors. HTML, ids, hrefs and code tokens are unchanged.

## Fixed

1. **privacy.html, Minori**
   - Before: «L'app non è destinata ai minori di 13 anni (o all'età minima prevista nel tuo paese).»
   - After: «… (o dell'età minima prevista nel tuo paese).»
   - Why: "all'età minima" made the sentence say the app is not meant "for the minimum age". The English means children under the minimum age.

2. **privacy.html, retention, Email**
   - Before: «in caso di domande di seguito o di rivendicazioni»
   - After: «in caso di domande successive o di rivendicazioni»
   - Why: "di seguito" means "below/hereafter". It does not mean "follow-up".

3. **privacy.html, legal-basis table, the provider, Hugging Face and tool-server rows**
   - Before: «Il tuo computer li invia … Nessuna necessaria: non lo trattiamo.»
   - After: «… non li trattiamo.»
   - Why: the pronoun did not agree with "li" in the same row (the data are plural). Rows 1 ("Tutto ciò … Resta") and updates ("lo chiede") are left as they were.

4. **accessibility.html, last sentence**
   - Before: «non costituisce una dichiarazione di conformità giuridica»
   - After: «non costituisce una dichiarazione giuridica di conformità»
   - Why: the English says "legal declaration of conformity". The old word order read as "a declaration of legal conformity", which is a different claim.

## Flagged for a human

1. **privacy.html, Protezione dei dati: the added regulation number**
   - Italian: «… del Regolamento generale sulla protezione dei dati dell'UE (GDPR, Regolamento (UE) 2016/679).»
   - English: "…Articles 13 and 14 of the EU General Data Protection Regulation (GDPR)."
   - Verdict: the citation is correct and changes no meaning, so it is a faithful clarification. It is still an addition, though, which the glossary ("Do not add") forbids. It also appears only in Italian (no other locale has 2016/679).
   - Suggestion: remove it for a strict mirror, or add it to the English and all locales. Left unedited for the owner to decide.

2. **privacy.html, I tuoi diritti, art. 21**
   - Italian: «…o ne abbiamo bisogno per far valere diritti in sede giudiziaria.»
   - English: "…or need it for legal claims."
   - Concern: "far valere" covers only *exercising* a claim. "Legal claims" in Art. 21 also covers establishing and defending them, so the Italian narrows the exception.
   - Suggestion: «…o ne abbiamo bisogno per l'accertamento, l'esercizio o la difesa di un diritto in sede giudiziaria» (the wording of the Italian GDPR).

3. **privacy.html, Chi siamo**
   - Italian: «che è responsabile di questa informativa ed è il titolare del trattamento»
   - English: "who is responsible for this policy and is the controller"
   - Concern: "responsabile" is the Italian GDPR term for *processor*. Next to "titolare" it can be misread as a role. The translator raised the same doubt (note 7).
   - Suggestion: «che risponde di questa informativa ed è il titolare del trattamento».

4. **privacy.html, Provider di IA**
   - Italian: «con il tuo account presso di lui»
   - English: "under your account with them"
   - Concern: "di lui" refers to a person, but the provider is a company. The register is off; the meaning is fine.
   - Suggestion: «con il tuo account presso quel provider».

5. **impressum.html, Risoluzione delle controversie**
   - Italian: «organismo di conciliazione dei consumatori (§ 36 VSBG)»
   - English: "consumer arbitration board"
   - Concern: the usual Italian term for a Verbraucherschlichtungsstelle is "organismo ADR" / "organismo di risoluzione alternativa delle controversie". "Conciliazione" is close, but it is not the standard term (translator note 10).
   - Suggestion: «davanti a un organismo di risoluzione alternativa delle controversie dei consumatori (§ 36 VSBG)».

6. **accessibility.html, "scheda" used twice**
   - Italian: «una nuova scheda di approvazione prende il focus» / «passare da una scheda all'altra» (tabs)
   - English: "approval card" / "tabs"
   - Concern: the same word is used for two different UI elements in one section (translator note 26).
   - Suggestion: «riquadro di approvazione» for the card.

7. **privacy.html, "richiesta precontrattuale"** (table and Modulo di contatto)
   - Italian: «un contratto o una richiesta precontrattuale»
   - English: "a contract or a request before one"
   - Concern: acceptable. The exact Art. 6(1)(b) wording is "misure precontrattuali adottate su richiesta dell'interessato". A native legal reviewer may prefer that.

8. **privacy.html, BDSG/DDG/VSBG/BGB/HGB/AO**: these German law references are kept in German form with "par. 1". This is acceptable, but check it against the house convention (translator notes 8, 9, 11).

All pages are still machine translated and need native-speaker sign-off.
