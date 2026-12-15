/**
 * Pure helpers for filtering and sorting the catalog (no DOM access, tested with node --test).
 */

const collator = new Intl.Collator('cs', { sensitivity: 'base', numeric: true });

/**
 * Lowercase text without diacritics, so "capek" matches "Čapek".
 * @param {string} text
 * @returns {string}
 */
export function normalizeText(text) {
  return text
    .normalize('NFD')
    .replace(/\p{Diacritic}/gu, '')
    .toLowerCase()
    .trim();
}

/**
 * @param {string} query  User input
 * @param {{title: string, author: string}} book
 * @returns {boolean}
 */
export function matchesQuery(query, book) {
  const normalizedQuery = normalizeText(query);

  return normalizedQuery === '' || normalizeText(`${book.title} ${book.author}`).includes(normalizedQuery);
}

/**
 * Comparators for the sort select; ties are broken by title.
 * @type {Record<string, (a: Book, b: Book) => number>}
 * @typedef {{title: string, author: string, year: number, rating: number}} Book
 */
const comparators = {
  title: (a, b) => collator.compare(a.title, b.title),
  author: (a, b) => collator.compare(a.author, b.author) || collator.compare(a.title, b.title),
  'year-desc': (a, b) => b.year - a.year || collator.compare(a.title, b.title),
  'rating-desc': (a, b) => b.rating - a.rating || collator.compare(a.title, b.title),
};

/**
 * @param {string} sortKey  Value of the sort select
 * @returns {(a: Book, b: Book) => number}
 */
export function compareBooks(sortKey) {
  return comparators[sortKey] ?? comparators.title;
}

/**
 * Czech plural form: 1 titul, 2–4 tituly, 0 and 5+ titulů (same rule as czech_plural() in PHP).
 * @param {number} count
 * @param {[string, string, string]} forms
 * @returns {string}
 */
export function czechPlural(count, [one, few, many]) {
  if (count === 1) {
    return one;
  }

  return count >= 2 && count <= 4 ? few : many;
}
