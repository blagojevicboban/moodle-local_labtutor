# Analiza i plan unapređenja: `local_labtutor` (v0.4.3)

Datum: 2026-12-30, revidirano istog dana.
Osnova: izvorni kod `moodle-local_labtutor` (`v0.4.3`, build `2026123001`, `MATURITY_ALPHA`), testovi, CI, kod koji tutora
koristi (`filter_algorithm`, `filter_codelab`, `qtype_algorithm`) i jezgro Moodle-a. Nalazi su izvedeni čitanjem koda; pre
popravke svaki treba potvrditi testom koji pada.

---

## 1. Snage trenutne verzije

- **Kvalitet i CI**: `check-review.mjs` prolazi, GitHub Actions je zelen na Moodle 4.5–5.3 (MariaDB i PostgreSQL).
- **Bezbednost**: podrazumevano isključen, dozvola `local/labtutor:ask`, prihvatanje Moodle AI politike, ograđeni podaci učenika
  u promptu, limit po korisniku i po kursu, Privacy API veza na `core_ai`, serverska provera otvorenih kvizova (uz rupe iz 2.1).
- **Pedagogija i pristupačnost**: tri nivoa pomoći bez gotovog rešenja, `runfirst` za CodeLab, tamna tema, visoki kontrast,
  `prefers-reduced-motion`, 15 jezika, čitanje odgovora naglas.
- **Pravi AI**: radi na book-u od 2026-12-28 (`gemma4:e2b`, oko 6–12 s po nagoveštaju), provereno na `sr_lt`.

---

## 2. Nalazi

### 2.1. Kvizovi

1. **Nezavršen pokušaj trajno gasi AI u kursu** ([tutor.php:97](../classes/local/tutor.php#L97)).
   `open_quiz_without_hints()` gleda samo stanje pokušaja (`inprogress`, `overdue`), ne i vreme. Kviz bez roka koji učenik
   otvori i ne preda gasi mu AI u tom kursu dok se pokušaj ne zatvori, a učenik ne vidi razlog.
   *Popravka*: poruka „imaš otvoren kviz“ umesto tihog prelaska na pravila.
2. **Nasumična pitanja nemaju tutora** ([tutor.php:222](../classes/local/tutor.php#L222)). `allowed_in_quiz()` traži samo
   `question_references`, a nasumična pitanja su u `question_set_references`, pa `aihints = 1` tu ne deluje.
   *Popravka*: proveravati pitanje u učenikovom otvorenom pokušaju (`question_attempts`), ne u slotovima kviza.
3. **Rupe u zaštiti**:
   - proverava se samo kurs stranice, pa AI radi iz drugog kursa dok je kviz otvoren;
   - u mešovitom kvizu može se poslati ID dozvoljenog pitanja uz tekst zabranjenog. Tekst zadatka treba da uzme server na osnovu
     `questionid`; rad učenika se ne može potpuno proveriti, pa ograničenje treba navesti u dokumentaciji.
4. **Čvrsta veza na `qtype_algorithm_options`** ([tutor.php:114](../classes/local/tutor.php#L114),
   [tutor.php:228](../classes/local/tutor.php#L228)): svaki novi `qtype_*` tražio bi izmenu ovog plugina.

### 2.2. Frontend (`amd/src/avatar.js`)

5. **`celebrate` je nepouzdan** ([avatar.js:323](../amd/src/avatar.js#L323)):
   - `\b` radi samo za ASCII, pa ćirilične reči ne pale;
   - „Nije tačno“ i „not correct“ pokreću slavlje;
   - uslov `!problem` ga gasi baš kad je rad tačan: Algorithm posle testova šalje „Tests passed: 5 of 5“, a CodeLab status konzole.

   *Popravka*: izbaciti regex. Laboratorija javlja ishod posebnom opcijom u `mount()` (npr. `getOutcome()`: `ok`, `error`, prazno).
6. **Listeneri se gomilaju** ([avatar.js:290](../amd/src/avatar.js#L290)): svaka poruka dodaje `voiceschanged` listener koji se ne
   uklanja. Treba jedan po instanci.
7. **Nema provere glasa pri kliku na „Slušaj“** ([avatar.js:297](../amd/src/avatar.js#L297)): `currentVoice()` može vratiti `null`,
   pa `voice.lang` puca.
8. **Sirovi Markdown**: `` `kod` `` i `**naglašeno**` prikazuju se i čitaju doslovno.
9. **Zastarela poruka konzole**: posle izmene koda konzola i dalje drži poruku prethodnog pokretanja, pa tutor ne traži novo
   pokretanje, a AI dobija grešku starog koda.

### 2.3. Backend (`ask.php`, `tutor.php`)

10. **Trošenje kvote** ([ask.php:96](../classes/external/ask.php#L96), [tutor.php:258](../classes/local/tutor.php#L258)): kad je limit
    kursa dostignut, korisniku se ipak oduzima zahtev; isto i kad AI padne. `take_slot()` nema zaključavanje.
11. **Prazan AI odgovor** ([ask.php:135](../classes/external/ask.php#L135)) daje prazan oblačić. Treba `aifailed`, to jest pravila.
12. **`lang` i `kind`** ([ask.php:41](../classes/external/ask.php#L41), [tutor.php:326](../classes/local/tutor.php#L326)): `lang` ulazi u prompt
    izvan ograda, a nepoznat `kind` tiho postaje `codelab`.
13. **Sirova greška provajdera** ([ask.php:130](../classes/external/ask.php#L130)): na ekranu se ne vidi (tutor prelazi na pravila), ali
    je u AJAX odgovoru.

### 2.4. Tekstovi

14. `enabled_desc` u `en`, `sr_lt` i `sr_cr` kaže „nikada u kvizovima“. Ostalih 12 jezika je već tačno.
15. `README.md` najavljuje `filter_codelab`, a `description.html` ga ne navodi, iako je podrška već tu. `TODO.md` ima staro zaglavlje
    (0.1.0) i pogrešno navodi `#[CoversClass]` (testovi koriste `@covers`).
16. `disclosure` i `disclosure_rules` pominju Nikolu Teslu i kad administrator promeni ime tutora.

---

## 3. Plan

### Faza 1: ispravke (`v0.5.0`, ostaje `MATURITY_ALPHA`)

- [x] **Kvizovi**: poruka o otvorenom kvizu (1), nasumična pitanja (2), provera svih kurseva i zadatak sa servera (3).
- [x] **Ishod od laboratorije**: opcija u `mount()`, pa `celebrate` i čip „Objasni grešku“ zavise od nje (5). Čip se ne može sakriti
      na osnovu teksta `getProblem()`, jer on sadrži i uspešan ishod. Prateće izmene: `filter_algorithm`, `filter_codelab`, `qtype_algorithm`;
      bez nove opcije sve radi kao do sada, samo bez slavlja.
- [x] **Zastarela poruka** (9): ako je kod menjan posle pokretanja, tražiti novo pokretanje.
- [x] **Glas i Markdown** (6, 7, 8): jedan listener, provera glasa, pravilo bez Markdown-a u promptu i čišćenje oznaka pri prikazu i čitanju.
- [x] **Kvota** (10): proveriti oba limita, rezervisati zahtev uz zaključavanje i vratiti ga ako AI padne. Ne brojati tek posle uspeha, jer
      bi istovremeni zahtevi prošli limit.
- [x] **Servis** (11, 12, 13): prazan odgovor kao `aifailed`; `lang` u jednom redu do 40 znakova; nepoznat `kind` odbiti; detalj greške
      samo kroz `debugging()`.
- [x] **Tekstovi** (14, 15, 16): `enabled_desc` u 3 jezika, neutralan `disclosure` za drugo ime u svih 15, `README.md`, `description.html`, `TODO.md`.
- [x] PHPUnit ili Node test za svaku ispravku gde je moguće.

### Faza 2: proba u stvarnim uslovima (uslov za `MATURITY_BETA`)

- [ ] Učenički nalog na book-u, od AI politike do trećeg nivoa.
- [ ] Pravi model na `en` i `sr_cr`: najviše 4 rečenice, ispravni izrazi, bez rešenja, otpornost na prompt injection.
- [ ] **Ceo razred odjednom** (oko 30 zahteva): izmeriti čekanje. Ako server zahteve obrađuje redom, poslednji učenik čeka nekoliko minuta;
      tada treba vremensko ograničenje sa prelaskom na pravila ili jači provajder.
- [ ] Uključiti tutora na demo sajtu, dodati link u `description.html` i 2–3 nova snimka ekrana.
- [ ] Ako sve prođe, izdanje sa `MATURITY_BETA`.

### Faza 3: administratori i nastavnici (`v0.6.0`)

- [ ] **Status AI provajdera u podešavanjima**: da li tutor koristi AI ili samo pravila.
- [ ] **Event `hint_requested`**: `kind`, nivo, AI ili pravila, da li je bilo dodatno pitanje; bez koda i teksta odgovora. Moodle log ipak
      beleži ko je i kada tražio pomoć, i to treba reći u dokumentaciji.
- [ ] **Kontrola po kursu, samo dokumentovati**: AI se u Moodle-u 5.1+ gasi AI prekidačem kursa, koji plugin već poštuje, a ceo tutor
      dozvolom `local/labtutor:ask`. Novo podešavanje praviti samo ako ovo ne bude dovoljno.
- [ ] **Položaj dugmeta**: proveriti preklapanje u Boost, Boost Union i Moove; opciju levo/desno dodati samo ako treba.

### Faza 4: proširivost (`v0.7.0`)

- [ ] **Hook za kvizove** (4), npr. `\local_labtutor\hook\question_hints_allowed`. Ako se nijedan plugin ne javi, pomoć je zabranjena.
      Upit na `qtype_algorithm_options` ostaje dok se ne objavi `qtype_algorithm` sa hook-om.
- [ ] **DBLab** kao prva nova laboratorija: opis za prompt, šema i upit kao kontekst, `explain` bez AI.
- [ ] Ostale (ElectroLab, LogicLab, ShellLab, NetLab, CyberLab, WebLab) jedna po jedna, tek na reč korisnika.

`explain` za `filter_algorithm` već postoji (greška i prvi pali test), pa nije u planu.

### Faza 5: `v1.0.0` (`MATURITY_STABLE`)

- [ ] Posle stvarne upotrebe u nastavi, bez otvorenih grešaka iz odeljka 2.
- [ ] Prevodi na AMOS (`lang.moodle.org`) kad engleski stringovi budu dostupni.

### Odloženo

- Neutralni avatar: tek ako ga neka škola zatraži.

---

## 4. Redosled

| Korak | Zadatak | Obim | Uslov za sledeći korak |
| :--- | :--- | :--- | :--- |
| **1** | Faza 1 (`0.5.0`, alpha) | Srednji (dira i tri povezana plugina) | Testovi i CI zeleni |
| **2** | Faza 2 (proba, pa beta) | Mali | Razred dobija odgovore u prihvatljivom vremenu |
| **3** | Faza 3 (`0.6.0`) | Mali–srednji | – |
| **4** | Faza 4 (`0.7.0`): hook, pa DBLab | Srednji–veliki | – |
| **5** | Faza 5 (`1.0.0`) | Mali | Stvarna upotreba u nastavi |
