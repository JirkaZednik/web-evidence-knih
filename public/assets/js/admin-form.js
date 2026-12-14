/**
 * "Add book" form: instant validation, annotation character counter and live cover preview.
 * Without JavaScript the form still works with browser and server validation.
 */
import { validateBook } from './lib/book-validation.js';

const VALIDATED_FIELDS = ['title', 'author', 'year', 'annotation'];

/**
 * Shows or clears the message under a field, using the same markup as the server.
 */
function setFieldError(input, message) {
  const errorId = `${input.name}-error`;
  let error = document.getElementById(errorId);

  if (!message) {
    error?.remove();
    input.removeAttribute('aria-invalid');
    input.removeAttribute('aria-describedby');
    return;
  }

  if (!error) {
    error = document.createElement('p');
    error.className = 'field__error';
    error.id = errorId;
    input.closest('.field').append(error);
  }

  error.textContent = message;
  input.setAttribute('aria-invalid', 'true');
  input.setAttribute('aria-describedby', errorId);
}

function initValidation(form) {
  const yearInput = form.elements.year;
  const limits = { minYear: Number(yearInput.min), maxYear: Number(yearInput.max) };
  // Fields are validated after the user leaves them, then on every change
  const touched = new Set();

  const validate = (names) => {
    const values = Object.fromEntries(VALIDATED_FIELDS.map((name) => [name, form.elements[name].value]));
    const errors = validateBook(values, limits);

    for (const name of names) {
      setFieldError(form.elements[name], errors[name]);
    }

    return errors;
  };

  form.noValidate = true;

  form.addEventListener('focusout', ({ target }) => {
    if (VALIDATED_FIELDS.includes(target.name)) {
      touched.add(target.name);
      validate([target.name]);
    }
  });

  form.addEventListener('input', ({ target }) => {
    if (touched.has(target.name)) {
      validate([target.name]);
    }
  });

  form.addEventListener('submit', (event) => {
    const errors = validate(VALIDATED_FIELDS);
    VALIDATED_FIELDS.forEach((name) => touched.add(name));

    const firstInvalid = VALIDATED_FIELDS.find((name) => errors[name]);

    if (firstInvalid) {
      event.preventDefault();
      form.elements[firstInvalid].focus();
    }
  });
}

function initCounter(textarea, counter) {
  const update = () => {
    counter.textContent = `${[...textarea.value].length} / ${textarea.maxLength} znaků`;
  };

  textarea.addEventListener('input', update);
  update();
}

function initPreview(form, preview) {
  const title = preview.querySelector('[data-preview-title]');
  const author = preview.querySelector('[data-preview-author]');

  const update = () => {
    title.textContent = form.elements.title.value.trim() || title.dataset.placeholder;
    author.textContent = form.elements.author.value.trim() || author.dataset.placeholder;
  };

  form.addEventListener('input', update);
  update();
}

const form = document.querySelector('[data-book-form]');

if (form) {
  initValidation(form);
  initCounter(form.elements.annotation, form.querySelector('[data-annotation-counter]'));

  const preview = document.querySelector('[data-book-preview]');

  if (preview) {
    initPreview(form, preview);
  }
}
