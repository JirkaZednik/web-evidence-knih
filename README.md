# Evidence knih

Webová aplikace pro evidenci knih s veřejným katalogem a administrací.

**Technologie:** PHP 8.3 (bez frameworku), MariaDB 11.4, Apache, Docker, SCSS, JavaScript (bez závislostí).

## Spuštění

Potřeba je pouze [Docker Desktop](https://www.docker.com/products/docker-desktop/) (nebo Docker Engine s Compose).

```bash
docker compose up --build
```

- Katalog: <http://localhost:8080>
- Administrace: <http://localhost:8080/admin> (uživatel `admin`, heslo `admin123`)

Výchozí heslo je určené jen pro lokální spuštění. Přihlášení nemá omezení počtu pokusů, takže při nasazení mimo lokální počítač nastavte vlastní heslo v `.env`.

Databáze se vytvoří automaticky. Katalog je na začátku prázdný: v administraci zvolte **Import books.json** a klikněte na *Importovat books.json*.

Port, přístup k databázi a přihlašovací údaje lze změnit v souboru `.env` (vzor a návod jsou v `.env.example`).

## Funkce

**Veřejná část**
- výpis knih (název, autor, rok vydání) jako karty nebo tabulka; tabulka a tisk obsahují přesně údaje ze zadání, karty navíc ukazují náhled anotace a hodnocení (celá anotace je v detailu)
- vyhledávání podle názvu a autora, řazení
- detail knihy s anotací a hodnocením
- tisk seznamu (tiskne aktuálně vyhledané knihy)

**Administrace**
- přihlášení
- formulář pro přidání knihy s validací v prohlížeči i na serveru
- import z připraveného `data/books.json` nebo nahraného souboru

## Formát books.json

```json
[
    { "title": "Krakatit", "author": "Karel Čapek", "year": 1924, "annotation": "…", "rating": 4.4 }
]
```

Povinné jsou `title`, `author` a `year` (1450 – aktuální rok). `rating` je 0–5, `annotation` max. 2000 znaků. Neplatné záznamy a knihy, které už v katalogu jsou, se přeskočí a vypíší s důvodem.

## Struktura projektu

```
public/          front controller (index.php), JavaScript, fonty, zkompilované CSS
src/             PHP kód (Controller, Model, Repository, Validation, Import, Security, Http, View)
templates/       PHP šablony
assets/scss/     styly (variables, mixins, base, layout, components, pages)
database/        schéma databáze
data/books.json  připravená data k importu
tests/           PHPUnit a JavaScript testy
docker/          konfigurace Apache a PHP
docs/            návrh řešení
```

## Vývoj a testy

Pro vývoj a testy mimo Docker je potřeba lokálně PHP 8.3, Composer a Node 22.

```bash
composer install   # PHP závislosti (PHPUnit)
npm install        # Sass
npm run watch      # průběžná kompilace SCSS
composer test      # testy PHP
npm test           # testy JavaScriptu
```

## Řešení problémů

**Katalog hlásí chybu 500 po aktualizaci projektu.** Databázové schéma se vytváří jen při prvním startu. Pokud databáze vznikla ze starší verze projektu, vytvořte ji znovu (smaže data):

```bash
docker compose down -v && docker compose up --build
```
