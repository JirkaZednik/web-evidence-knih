import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import { compareBooks, czechPlural, matchesQuery, normalizeText } from '../../public/assets/js/lib/catalog-utils.js';

const books = [
  { title: 'Žert', author: 'Milan Kundera', year: 1967, rating: 4.1 },
  { title: 'Babička', author: 'Božena Němcová', year: 1855, rating: 4.0 },
  { title: 'Proces', author: 'Franz Kafka', year: 1925, rating: 4.1 },
  { title: 'Příliš hlučná samota', author: 'Bohumil Hrabal', year: 1976, rating: 4.4 },
  { title: 'Chrám', author: 'Autor', year: 2000, rating: 0 },
  { title: 'Hobit', author: 'J. R. R. Tolkien', year: 1937, rating: 4.7 },
];

const titles = (list) => list.map((book) => book.title);

describe('normalizeText', () => {
  it('removes diacritics and lowercases', () => {
    assert.equal(normalizeText('  Karel ČAPEK – Válka s mloky '), 'karel capek – valka s mloky');
  });
});

describe('matchesQuery', () => {
  const book = { title: 'Válka s mloky', author: 'Karel Čapek' };

  it('ignores case and diacritics', () => {
    assert.ok(matchesQuery('capek', book));
    assert.ok(matchesQuery('VALKA', book));
  });

  it('searches title and author together', () => {
    assert.ok(matchesQuery('mloky karel', { title: 'mloky', author: 'karel' }));
  });

  it('matches everything for an empty query', () => {
    assert.ok(matchesQuery('   ', book));
  });

  it('rejects unrelated text', () => {
    assert.equal(matchesQuery('hrabal', book), false);
  });
});

describe('compareBooks', () => {
  it('sorts titles by Czech rules (Ch after H, Ř after R, Ž last)', () => {
    assert.deepEqual(
      titles([...books].sort(compareBooks('title'))),
      ['Babička', 'Hobit', 'Chrám', 'Proces', 'Příliš hlučná samota', 'Žert'],
    );
  });

  it('sorts newest first', () => {
    assert.deepEqual(titles([...books].sort(compareBooks('year-desc'))).slice(0, 2), ['Chrám', 'Příliš hlučná samota']);
  });

  it('sorts by rating and breaks ties by title', () => {
    assert.deepEqual(
      titles([...books].sort(compareBooks('rating-desc'))),
      ['Hobit', 'Příliš hlučná samota', 'Proces', 'Žert', 'Babička', 'Chrám'],
    );
  });

  it('falls back to title for an unknown key', () => {
    assert.equal(compareBooks('nonsense'), compareBooks('title'));
  });
});

describe('czechPlural', () => {
  const forms = ['titul', 'tituly', 'titulů'];

  it('picks the Czech plural form', () => {
    assert.deepEqual([0, 1, 2, 4, 5, 22].map((count) => czechPlural(count, forms)), [
      'titulů', 'titul', 'tituly', 'tituly', 'titulů', 'titulů',
    ]);
  });
});
