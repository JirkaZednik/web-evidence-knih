-- Database schema, executed automatically by MariaDB on the first container start

CREATE TABLE books (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    title       VARCHAR(255)  NOT NULL,
    author      VARCHAR(255)  NOT NULL,
    year        SMALLINT      NOT NULL,
    annotation  TEXT          NULL,
    rating      DECIMAL(2,1)  NULL,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    -- Identifies duplicates when adding or importing books
    UNIQUE KEY books_title_author_year (title, author, year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;
