# Evidence knih – návrh řešení

Webová aplikace pro evidenci knih: veřejný katalog a administrace. Vzniká jako zadání
k přijímacímu pohovoru, takže hlavní měřítka jsou: přehledné a příjemné UI, splnění zadání,
čistý a srozumitelný kód a spuštění jedním příkazem.

UI návrh: [Evidence knih – UI návrh](https://claude.ai/artifact/AqCDcW9Tf8Ujz7s7Q4s81z)

## Cíle

- **Veřejná část:** výpis knih (název, autor, rok vydání), detail knihy (anotace, hodnocení)
  a tisk seznamu.
- **Administrace:** přihlášení, formulář pro přidání knihy s validací a import z `books.json`.
- **Spuštění:** `docker compose up --build` a aplikace běží na `http://localhost:8080`,
  bez ruční práce s databází.
- **Historie:** commity po jednotlivých krocích, každý krok ve vlastní větvi s pull requestem.

## Co do zadání nepatří (záměrně)

- Úprava a mazání knih, správa více uživatelů, registrace.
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
- **Frontend:** HTML šablony v PHP, SCSS (Dart Sass), vanilla JavaScript.
- **Docker:** vícefázový `Dockerfile`:
  1. Node zkompiluje SCSS,
  2. Composer nainstaluje závislosti,
  3. výsledný PHP/Apache image.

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
public/            index.php (front controller), .htaccess, assets/js, assets/css (build)
src/
  Http/            Router, Request, Response helpery
  Controller/      CatalogController, AuthController, BookController, ImportController
  Repository/      BookRepository (PDO, prepared statements)
  Service/         BookValidator, BookImporter, Auth, Csrf
  View/            View (render šablon, escapování), Cover (barvy obálky z názvu)
  Database.php     připojení PDO
templates/         layout, catalog, detail, admin/*, errors
assets/scss/       variables (globální proměnné), base, components, layout, pages, print
data/books.json    připravená data k importu
database/schema.sql
tests/             PHPUnit: BookValidator, BookImporter
docker/            apache vhost, php.ini
```

## Stránky a chování

| URL | Obsah |
|---|---|
| `GET /` | katalog: mřížka obálek / tabulka, vyhledávání, řazení, tisk |
| `GET /kniha/{id}` | detail knihy; neexistující id → 404 |
| `GET/POST /admin/prihlaseni` | přihlášení |
| `POST /admin/odhlaseni` | odhlášení |
| `GET/POST /admin/kniha/nova` | formulář pro přidání knihy (výchozí stránka administrace) |
| `GET/POST /admin/import` | import: připravený `data/books.json` jedním tlačítkem, nebo nahraný soubor |

- **Katalog:** výchozí řazení je podle názvu (v SQL, české řazení). Hledání, změna řazení a
  přepnutí mřížka/tabulka probíhají okamžitě v prohlížeči. Stránka funguje i bez JavaScriptu.
  Zvolené zobrazení se pamatuje v `localStorage`.
- **Tisk:** tlačítko volá `window.print()`. Tiskový styl (`@media print`) skryje navigaci a
  ovládání a vytiskne čistou tabulku: pořadí, název, autor, rok, datum tisku.
- **Formulář:** validace probíhá dvakrát:
  - v prohlížeči průběžně, s chybou u pole a souhrnem nahoře,
  - na serveru vždy, jediným `BookValidator`, který používá i import.

  Při chybě se formulář vrátí s vyplněnými hodnotami. Po úspěchu následuje přesměrování
  (Post/Redirect/Get) se zprávou. Hodnocení se zadává hvězdičkami 1–5 a vedle anotace je
  počítadlo znaků. Náhled obálky se mění podle vyplněných údajů.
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

## Vzhled

Podle UI návrhu:
- tmavě modrý pruh `#0F2257` a světlé chladné pozadí `#F3F6FF`,
- korálový akcent `#C8412B` na hlavních tlačítkách,
- nadpisy Fraunces (tučně), text Inter.

Obálky jsou typografické: barevná dvojice se vybere z palety podle hashe názvu.
Responzivní od 360 px; ovládací prvky mají min. 44 px a kontrast textu splňuje WCAG AA.

## Postup (větve a pull requesty)

Každý krok je vlastní větev s pull requestem do `main`. Navazující větev vychází z předchozí,
takže PR je vhodné mergovat v pořadí.

1. `docs/navrh-reseni`: tento dokument
2. `feat/docker-zaklad`: Docker, Apache, Composer, kostra projektu, front controller
3. `feat/databaze`: schéma, připojení, `BookRepository`, `data/books.json`
4. `feat/verejna-cast-backend`: router, katalog, detail, 404
5. `feat/prihlaseni`: Auth, CSRF, přihlášení/odhlášení
6. `feat/pridani-knihy`: formulář, `BookValidator` + testy
7. `feat/import`: `BookImporter` + testy, upload i připravený soubor
8. `feat/frontend-design`: SCSS design system, šablony veřejné části
9. `feat/frontend-admin`: vzhled administrace, validace v prohlížeči, JS katalogu
10. `feat/tisk`: tiskové styly
11. `docs/readme`: README (spuštění, přihlášení, struktura, rozhodnutí)

## Ponecháno na implementaci

Pojmenování tříd a metod, přesné dělení SCSS partialů a texty chybových hlášek, pokud odpovídají
tomuto návrhu.
