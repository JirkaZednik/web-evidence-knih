/**
 * Client-side copy of the rules in App\Validation\BookValidator, for instant feedback.
 * The server always validates again; messages are identical on purpose.
 */

const MAX_TEXT_LENGTH = 255;
const MAX_ANNOTATION_LENGTH = 2000;

/** Length in characters (code points), matching PHP mb_strlen */
const length = (text) => [...text].length;

function requiredText(value, missingMessage, label) {
  if (value === '') {
    return missingMessage;
  }

  return length(value) > MAX_TEXT_LENGTH ? `${label} může mít nejvýše ${MAX_TEXT_LENGTH} znaků.` : null;
}

function yearError(year, { minYear, maxYear }) {
  if (year === '') {
    return 'Zadejte rok vydání.';
  }

  if (!/^\d+$/.test(year)) {
    return 'Rok vydání musí být celé číslo.';
  }

  return Number(year) < minYear || Number(year) > maxYear ? `Zadejte rok mezi ${minYear} a ${maxYear}.` : null;
}

/**
 * @param {{title: string, author: string, year: string, annotation: string}} values Raw form values
 * @param {{minYear: number, maxYear: number}} limits
 * @returns {Record<string, string>} Field name => error message (empty when valid)
 */
export function validateBook(values, limits) {
  const errors = {
    title: requiredText(values.title.trim(), 'Zadejte název knihy.', 'Název'),
    author: requiredText(values.author.trim(), 'Zadejte autora.', 'Jméno autora'),
    year: yearError(values.year.trim(), limits),
    annotation: length(values.annotation.trim()) > MAX_ANNOTATION_LENGTH
      ? `Anotace může mít nejvýše ${MAX_ANNOTATION_LENGTH} znaků.`
      : null,
  };

  return Object.fromEntries(Object.entries(errors).filter(([, message]) => message !== null));
}
