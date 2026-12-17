# Evidence knih – návrh řešení

Webová aplikace pro evidenci knih: veřejný katalog a administrace. Vzniká jako zadání
k přijímacímu pohovoru, takže hlavní měřítka jsou: přehledné a příjemné UI, splnění zadání,
čistý a srozumitelný kód a spuštění jedním příkazem.

Dokument vznikl před vývojem jako návrh a je aktualizovaný podle hotové aplikace.

## Cíle

- **Veřejná část:** výpis knih (název, autor, rok vydání), detail knihy (anotace, hodnocení)
  a tisk seznamu.
- **Administrace:** přihlášení, formulář pro přidání knihy s validací a import z `books.json`.
  Navíc (doplněno po zpětné vazbě) správa knih: seznam s úpravou a mazáním.
- **Spuštění:** `docker compose up --build` a aplikace běží na `http://localhost:8080`,
  bez ruční práce s databází.
- **Historie:** commity po jednotlivých krocích, každý krok ve vlastní větvi s pull requestem.

## Co do zadání nepatří (záměrně)

- Správa více uživatelů, registrace.
- Stránkování a serverové vyhledávání (katalog má desítky položek, filtruje se v prohlížeči).
- Nahrávání obrázků obálek; obálky se generují typograficky.
- PHP framework; pro tento rozsah by byl zbytečně velký.

**Za neúspěch bychom považovali:** aplikaci, kterou nejde spustit bez návodu na několik
kroků, a kód s logikou rozházenou po šablonách.

## Zvolený přístup

Zvažované varianty:

| Varianta | Výhody | Nevýhody |
|---|---|---|
| **Čisté PHP 8.3 + malá vlastní struktura (zvoleno)** | Celý kód je vidět a dá se přečíst za pár minut, žádná „magie“, minimum závislostí | Router, šablony a ochranu proti CSRF je potřeba napsat ručně (pár desítek řádků) |
| Slim / Symfony / Laravel | Hotové routování, formuláře, validace | Většina kódu by byla framework; hůř se ukazuje vlastní práce, delší spuštění |
| SQLite místo MariaDB | Nulová konfigurace databáze | Zadání míří na Docker a MySQL/MariaDB; slabší ukázka |

## Technologie

- **PHP 8.3 + Apache** (`php:8.3-apache`, `mod_rewrite`, `pdo_mysql`), Composer pro PSR-4 autoload
  a PHPUnit.
- **MariaDB 11.4 LTS**, kódování `utf8mb4`, řazení `utf8mb4_czech_ci` (správné české řazení „Č“, „Ch“, „Š“).
- **Frontend:** HTML šablony v PHP, SCSS (Dart Sass), vanilla JavaScript bez závislostí,
  vlastní hostované variabilní fonty (bez požadavků na Google Fonts).
- **Docker:** vícefázový `Dockerfile`:
  1. Node zkompiluje SCSS,
  2. Composer nainstaluje závislosti a připraví optimalizovaný autoloader,
  3. výsledný PHP/Apache image s OPcache.

  Zkompilované CSS se necommituje.

## Spuštění a nastavení

- Potřeba je jen **Docker Desktop** (nebo Docker Engine + Compose).
- `docker compose up --build`: databáze se vytvoří sama. MariaDB při prvním startu spustí
  `database/schema.sql` z `docker-entrypoint-initdb.d`.
- Přihlašovací údaje admina jsou v `.env`. `docker-compose.yml` má rozumné výchozí hodnoty,
  takže `.env` je volitelný a `.env.example` ho dokumentuje. Heslo se ukládá jako hash (`ADMIN_PASSWORD_HASH`).
  README uvádí výchozí přihlášení a jeden příkaz, kterým si hash vygenerujete.
- Po spuštění je katalog prázdný a ukazuje výzvu k importu. První krok hodnotitele je tak zároveň
  ukázkou importu.

## Datový model

Tabulka `books`:

| Sloupec | Typ | Pravidla |
|---|---|---|
| `id` | INT UNSIGNED, PK, AUTO_INCREMENT | |
| `title` | VARCHAR(255) NOT NULL | povinné, max. 255 znaků |
| `author` | VARCHAR(255) NOT NULL | povinné, max. 255 znaků |
| `year` | SMALLINT NOT NULL | celé číslo 1450 – aktuální rok |
| `annotation` | TEXT NULL | volitelné, max. 2000 znaků |
| `rating` | DECIMAL(2,1) NULL | volitelné, 0–5 |
| `created_at` | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | |

Unikátní klíč `(title, author, year)`: podle něj se při importu poznají duplicity.

## Struktura projektu

```
public/            index.php (front controller), .htaccess, assets/js, assets/fonts, assets/css (build)
src/
  Controller/      CatalogController, AuthController, BookController, ImportController
  Http/            Router, Session, Response, NotFoundException
  Import/          BookImporter, ImportResult, ImportIssue, ImportException
  Model/           Book
  Repository/      BookRepository (PDO, prepared statements), rozhraní BookStore
  Security/        Auth, Csrf
  Validation/      BookValidator, ValidationResult
  View/            View (vykreslení šablon), Cover (barvy obálky z názvu)
  Database.php     připojení PDO
  Env.php          čtení proměnných prostředí
  helpers.php      e() (escapování), format_rating(), czech_plural(), asset()
templates/         layout, catalog (výpis, detail), admin/*, partials, errors
assets/scss/       variables, mixins, base, layout, components, pages (včetně tisku)
data/books.json    připravená data k importu
database/schema.sql
tests/             PHPUnit (validace, import, router, zabezpečení, šablony) a JS testy (hledání, řazení, validace)
docker/            Apache vhost, php.ini
```

## Stránky a chování

| URL | Obsah |
|---|---|
| `GET /` | katalog: mřížka obálek / tabulka, vyhledávání, řazení, tisk |
| `GET /kniha/{id}` | detail knihy; neexistující id → 404 |
| `GET/POST /admin/prihlaseni` | přihlášení |
| `POST /admin/odhlaseni` | odhlášení |
| `GET /admin/knihy` | správa knih: seznam s akcemi Upravit a Smazat (výchozí stránka administrace) |
| `GET/POST /admin/kniha/nova` | formulář pro přidání knihy |
| `GET/POST /admin/kniha/{id}/upravit` | stejný formulář pro úpravu knihy |
| `POST /admin/kniha/{id}/smazat` | smazání knihy (s potvrzením v prohlížeči) |
| `GET /admin/import` | stránka importu s výsledkem posledního importu |
| `POST /admin/import/pripraveny` | import připraveného `data/books.json` |
| `POST /admin/import/soubor` | import nahraného souboru |

- **Katalog:** výchozí řazení je podle názvu (v SQL, české řazení). Hledání, změna řazení a
  přepnutí karty/tabulka probíhají okamžitě v prohlížeči. Stránka funguje i bez JavaScriptu.
  Zvolené zobrazení se pamatuje v `localStorage`.
  - Karty, tabulka i tisk obsahují přesně údaje ze zadání: název, autor, rok vydání.
  - Výběr „Nejlépe hodnocené“ navíc ukazuje úryvek anotace a hodnocení; vše je v detailu.
  - Sekce „Nejlépe hodnocené“ (3 knihy) se vybírá z už načteného seznamu; při hledání,
    v tabulce a v tisku je skrytá, u malého katalogu (do 6 knih) se nezobrazuje.
- **Detail:** obálka, název, autor, hodnocení, údaje a celá anotace. Na mobilu je malá obálka
  vedle nadpisu, aby se detail vešel na jednu obrazovku.
- **Tisk:** tlačítko volá `window.print()`. Tiskový styl (`@media print`) skryje navigaci a
  ovládání a vytiskne čistou tabulku: pořadí, název, autor, rok, datum tisku.
- **Formulář:** validace probíhá dvakrát:
  - v prohlížeči průběžně, s chybou u pole (souhrn chyb nahoře zobrazí server),
  - na serveru vždy, jediným `BookValidator`, který používá i import.

  Při chybě se formulář vrátí s vyplněnými hodnotami. Po úspěchu následuje přesměrování
  (Post/Redirect/Get) se zprávou. Hodnocení se zadává hvězdičkami 1–5 a vedle anotace je
  počítadlo znaků. Náhled obálky se mění podle vyplněných údajů.
- **Správa knih:** tabulka všech knih (stejné styly jako veřejná tabulka) s akcemi Upravit
  a Smazat. Úprava používá stejný formulář i validátor jako přidání; když by úprava vytvořila
  duplicitu, formulář ukáže chybu. Desetinné hodnocení z importu (např. 4,6) zůstane zachované
  jako volba „Ponechat 4,6“. Mazání je POST s CSRF tokenem a potvrzením.
- **Import:** celý běží v jedné transakci. Každý záznam projde validátorem a duplicity se
  přeskočí. Výsledek ukazuje počty (přidáno / přeskočeno / neplatné) a tabulku problémových
  záznamů s důvodem. Nahraný soubor se kontroluje: přípona `.json`, max. 2 MB a platný JSON
  se seznamem objektů.

## Bezpečnost

- Prepared statements (PDO, `ATTR_EMULATE_PREPARES = false`).
- Veškerý výstup se escapuje přes `htmlspecialchars`.
- CSRF token na všech POST formulářích.
- `password_verify` proti hashi z prostředí.
- Session cookie `HttpOnly` + `SameSite=Lax`, `session_regenerate_id` po přihlášení.
- Administrace je dostupná jen přihlášeným, ostatní se přesměrují na přihlášení.
- HTTP hlavičky `X-Content-Type-Options`, `X-Frame-Options` a `Referrer-Policy`.
- Administrace má `noindex`, veřejné stránky mají `meta description` (detail z anotace).

## Vzhled

Podle UI návrhu:
- tmavě modrý pruh `#0F2257` a světlé chladné pozadí `#F3F6FF`,
- korálový akcent `#C8412B` na hlavních tlačítkách,
- nadpisy Fraunces (tučně), text Inter, obojí hostované v aplikaci.

Obálky jsou typografické: barevná dvojice se vybere z palety podle hashe názvu.
Responzivní od 360 px; ovládací prvky mají min. 44 px, kontrast textu i okrajů polí splňuje
WCAG AA a animace respektují nastavení „omezit pohyb“.

## Postup (větve a pull requesty)

Každý krok je vlastní větev s pull requestem do `main`:

1. `docs/navrh-reseni` (#1): tento dokument
2. `feat/docker-zaklad` (#2): Docker, Apache, Composer, kostra projektu, front controller
3. `feat/database` (#3): schéma, připojení, `BookRepository`, `data/books.json`
4. `feat/public-catalog` (#4): router, katalog, detail, chybové stránky
5. `feat/admin-login` (#5): přihlášení, CSRF
6. `feat/book-form` (#6): formulář, `BookValidator` + testy
7. `feat/book-import` (#7): `BookImporter` + testy, upload i připravený soubor
8. `feat/frontend-public` (#8): SCSS, vzhled veřejné části, JS katalogu
9. `feat/frontend-admin` (#9): vzhled administrace, validace v prohlížeči
10. `feat/print` (#10): tiskové styly
11. `docs/readme` (#11): README
12. `feat/ui-tweaks` (#12): karty a „Nejlépe hodnocené“, mobilní seznam, kompaktní detail
13. `fix/review` (#13): opravy po review (přístupnost, SEO, výkon, validace, dokumentace)
14. `feat/mobile-controls` (#14): řazení a přepínač zobrazení na mobilu v jednom řádku
15. `feat/minimal-cards` (#15): karty výpisu jen s názvem, autorem a rokem
16. `feat/book-management` (#16): správa knih – úprava a mazání
