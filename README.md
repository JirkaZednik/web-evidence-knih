# web-evidence-knih

Webová aplikace pro evidenci knih. Aplikace se skládá z veřejné a administrační části.

## Spuštění

Potřeba je pouze [Docker](https://www.docker.com/products/docker-desktop/) (Docker Desktop nebo Docker Engine s Compose).

```bash
docker compose up --build
```

Aplikace poběží na <http://localhost:8080>. Databáze se vytvoří automaticky při prvním startu.

## Administrace

Administrace je na <http://localhost:8080/admin>. Výchozí přihlášení:

| Uživatel | Heslo |
|---|---|
| `admin` | `admin123` |

Po prvním spuštění je katalog prázdný. Knihy nahrajete v administraci v sekci **Import books.json** tlačítkem *Importovat books.json* (připravený soubor `data/books.json`), nebo nahráním vlastního souboru ve stejném formátu:

```json
[
    { "title": "Krakatit", "author": "Karel Čapek", "year": 1924, "annotation": "…", "rating": 4.4 }
]
```

Povinné jsou `title`, `author` a `year`. Záznamy se kontrolují stejnými pravidly jako formulář, neplatné záznamy a knihy, které už v katalogu jsou, se přeskočí a vypíší.

Port, přístupy k databázi i přihlašovací údaje lze změnit v souboru `.env` (vzor a návod na vygenerování hashe hesla je v `.env.example`).

## Vývoj

```bash
composer install   # PHP závislosti včetně PHPUnit
npm install        # Sass
npm run watch      # průběžná kompilace SCSS
composer test      # PHPUnit testy
npm test           # testy JavaScriptu (Node 22+)
```

Databázové schéma je v `database/schema.sql`. Spouští se jen při prvním startu, tedy když je databázový volume prázdný. Po změně schématu je potřeba databázi vytvořit znovu:

```bash
docker compose down -v && docker compose up --build
```
