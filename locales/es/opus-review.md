# Spanish legal pages: faithfulness review (privacy, accessibility, impressum)

Checked sentence by sentence against `locales/en/`. HTML structure, ids, hrefs, code tokens, numbers, periods (10 s, 24 h, 3 s, 7 days, 3/6/10 years, 72 h, 13 years, 200 %, 320 px) and article references (arts. 13/14, 6.1.b)/f), 15–18, 20, 21, 28, 37.1, 77 RGPD; § 195 BGB, § 257 HGB, § 147 AO, § 5 DDG, § 36 VSBG) match. Controller and processor roles (Hostinger and the email host as encargado, chosen services not encargados, Apple as the mailbox provider) are rendered correctly. accessibility.html and impressum.html needed no fixes.

## Fixed

1. **privacy.html, Who we are**
   - Before: «es el responsable del tratamiento de los datos descritos en Protección de datos (RGPD)»
   - After: «es el responsable de los tratamientos descritos en Protección de datos (RGPD)»
   - Why: the English says "controller for the processing described". The old wording made the data the thing described, not the processing.

2. **privacy.html, Data protection contact and Controller (2 places)**
   - Before: «(§ 38, apartado 1, BDSG)»
   - After: «(§ 38(1) BDSG)»
   - Why: the Spanish glossary (`locales/es/glossary.md`) says German statutes stay unchanged and gives "§ 38(1) BDSG" itself. This also matches the English token and the other German citations on the page.

3. **privacy.html, Changes to this policy**
   - Before: «Cualquier cosa así será opcional, salvo que esta política diga otra cosa.»
   - After: «Cualquier cosa así solo se activará si tú lo eliges, salvo que esta política diga otra cosa.»
   - Why: the English says "opt-in" (off until the user turns it on). «Opcional» is weaker: an opt-out feature is also optional. In a privacy promise that difference matters.

## Flagged for a human

1. **privacy.html, Your rights (art. 20)**: «a recibirlos en un formato estructurado, de uso común y lectura mecánica»
   - EN: "to receive it in a common machine-readable format (Art. 20)"
   - Concern: «estructurado» is not in the English. It is the official art. 20 RGPD wording, so it is harmless, but it is an addition (the translator raised this in note 14).
   - Suggestion: keep it if the owner accepts the official formula. For a literal version: «en un formato de uso común y lectura mecánica».

2. **privacy.html, website access logs (table row and This website)**: «el estado, el tamaño y la hora de la respuesta»
   - EN: "the response's status, size and time"
   - Concern: "time" can mean the time of day (hora) or how long the response took (tiempo de respuesta). Check which one Hostinger logs.
   - Suggestion: if it means duration, use «el tiempo de respuesta». If it is a timestamp, keep «la hora».

3. **impressum.html, Consumer dispute resolution**: «ante una junta arbitral de consumo (§ 36 VSBG)»
   - EN: "before a consumer arbitration board (§ 36 VSBG)"
   - Concern: «Junta Arbitral de Consumo» is a specific Spanish institution. The German body (Verbraucherschlichtungsstelle) is a conciliation body, not an arbitral one.
   - Suggestion: «ante una entidad de conciliación de consumo» or «ante una entidad de resolución alternativa de litigios en materia de consumo».

4. **privacy.html, Art. 6(1)(b), 3 places**: «una solicitud previa a uno»
   - EN: "a contract or a request before one"
   - Concern: this is faithful to the English, but it reads oddly. Art. 6.1.b) RGPD speaks of «medidas precontractuales» taken at the data subject's request.
   - Suggestion: «a un contrato o a medidas precontractuales solicitadas por ti».

5. **All legal pages, register**: tú is used throughout («Tienes derecho», «Consulta», «escríbenos»).
   - Concern: Spanish legal texts normally use «usted». This is a house-style decision, not a meaning error (the translator raised it in note 7).

6. **accessibility.html, Design rules**: «se anuncia una sola vez, de forma educada»
   - EN: "is announced once, politely"
   - Concern: "politely" refers to `aria-live="polite"`, meaning the announcement does not interrupt. Read literally, «educada» means courteous.
   - Suggestion: «sin interrumpir» or «de forma no intrusiva».

7. **privacy.html, This website**: «estadísticas públicas de publicaciones de GitHub»
   - EN: "GitHub's public release statistics"
   - Concern: «publicaciones» is vague. "Release" here means a software release.
   - Suggestion: «estadísticas públicas de las versiones (releases) de GitHub».

8. **impressum.html and privacy.html, addresses**: "Germany" is left in English in the postal addresses.
   - Concern: this is acceptable for a postal address, but the running text uses «Alemania». Decide whether to use «Alemania» for consistency.
