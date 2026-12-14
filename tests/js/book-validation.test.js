import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import { validateBook } from '../../public/assets/js/lib/book-validation.js';

const limits = { minYear: 1450, maxYear: 2026 };
const valid = { title: 'Krakatit', author: 'Karel Čapek', year: '1924', annotation: '' };

describe('validateBook (mirrors App\\Validation\\BookValidator)', () => {
  it('accepts valid input', () => {
    assert.deepEqual(validateBook(valid, limits), {});
  });

  it('requires title, author and year', () => {
    assert.deepEqual(validateBook({ title: ' ', author: '', year: '', annotation: '' }, limits), {
      title: 'Zadejte název knihy.',
      author: 'Zadejte autora.',
      year: 'Zadejte rok vydání.',
    });
  });

  it('limits text length in characters, not bytes', () => {
    assert.deepEqual(validateBook({ ...valid, title: 'á'.repeat(255) }, limits), {});
    assert.deepEqual(validateBook({ ...valid, author: 'á'.repeat(256) }, limits), {
      author: 'Jméno autora může mít nejvýše 255 znaků.',
    });
  });

  it('checks the year format and range', () => {
    assert.equal(validateBook({ ...valid, year: '19x4' }, limits).year, 'Rok vydání musí být celé číslo.');
    assert.equal(validateBook({ ...valid, year: '1449' }, limits).year, 'Zadejte rok mezi 1450 a 2026.');
    assert.equal(validateBook({ ...valid, year: '2027' }, limits).year, 'Zadejte rok mezi 1450 a 2026.');
    assert.deepEqual(validateBook({ ...valid, year: '2026' }, limits), {});
  });

  it('limits the annotation to 2000 characters', () => {
    assert.deepEqual(validateBook({ ...valid, annotation: 'ž'.repeat(2000) }, limits), {});
    assert.equal(
      validateBook({ ...valid, annotation: 'ž'.repeat(2001) }, limits).annotation,
      'Anotace může mít nejvýše 2000 znaků.',
    );
  });
});
