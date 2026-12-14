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

Port, přístupy k databázi i přihlašovací údaje lze změnit v souboru `.env` (vzor a návod na vygenerování hashe hesla je v `.env.example`).

## Vývoj

```bash
composer install   # PHP závislosti včetně PHPUnit
npm install        # Sass
npm run watch      # průběžná kompilace SCSS
composer test      # PHPUnit testy
```

Databázové schéma je v `database/schema.sql`. Spouští se jen při prvním startu, tedy když je databázový volume prázdný. Po změně schématu je potřeba databázi vytvořit znovu:

```bash
docker compose down -v && docker compose up --build
```
