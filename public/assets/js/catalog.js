/**
 * Catalog enhancements: instant search, sorting, grid/table switch and the print button.
 * The page works without JavaScript; the toolbar is revealed only when this script runs.
 */
import { compareBooks, czechPlural, matchesQuery } from './lib/catalog-utils.js';

const VIEW_STORAGE_KEY = 'evidence-knih:view';

/**
 * Remembers the chosen view; storage may be unavailable (private mode), so failures are ignored.
 */
const viewStorage = {
  read() {
    try {
      return localStorage.getItem(VIEW_STORAGE_KEY);
    } catch {
      return null;
    }
  },
  save(view) {
    try {
      localStorage.setItem(VIEW_STORAGE_KEY, view);
    } catch {
      // Not remembering the view is acceptable
    }
  },
};

/**
 * Reads book data from the data-* attributes rendered by the server.
 * @param {HTMLElement} element
 */
function bookFromElement(element) {
  return {
    title: element.dataset.title,
    author: element.dataset.author,
    year: Number(element.dataset.year),
    rating: Number(element.dataset.rating),
  };
}

function initCatalog(catalog, toolbar) {
  const searchInput = toolbar.querySelector('[data-catalog-search]');
  const sortSelect = toolbar.querySelector('[data-catalog-sort]');
  const viewButtons = toolbar.querySelectorAll('[data-catalog-view]');
  const emptyMessage = catalog.querySelector('[data-catalog-empty]');
  const printCount = catalog.querySelector('[data-print-count]');
  const resultCount = catalog.querySelector('[data-catalog-count]');
  const featured = catalog.querySelector('[data-catalog-featured]');

  // The grid and the table body hold the same books and are filtered/sorted together
  const lists = [...catalog.querySelectorAll('.book-grid, .book-table tbody')];

  function applyFilter() {
    let visibleCount = 0;

    for (const item of catalog.querySelectorAll('.book-grid [data-book]')) {
      const visible = matchesQuery(searchInput.value, bookFromElement(item));
      item.hidden = !visible;
      visibleCount += visible ? 1 : 0;
    }

    for (const row of catalog.querySelectorAll('.book-table [data-book]')) {
      row.hidden = !matchesQuery(searchInput.value, bookFromElement(row));
    }

    emptyMessage.hidden = visibleCount > 0;
    // "Top rated" would show books that do not match the search
    if (featured) {
      featured.hidden = searchInput.value.trim() !== '';
    }
    // The count and the printout cover only the books matching the search
    resultCount.textContent = `${visibleCount} ${czechPlural(visibleCount, ['titul', 'tituly', 'titulů'])}`;
    printCount.textContent = String(visibleCount);
  }

  function applySort() {
    const compare = compareBooks(sortSelect.value);

    for (const list of lists) {
      const items = [...list.querySelectorAll(':scope > [data-book]')];
      items.sort((a, b) => compare(bookFromElement(a), bookFromElement(b)));
      list.append(...items);
    }
  }

  function setView(view) {
    catalog.dataset.view = view;

    for (const button of viewButtons) {
      button.setAttribute('aria-pressed', String(button.dataset.catalogView === view));
    }
  }

  searchInput.addEventListener('input', applyFilter);
  sortSelect.addEventListener('change', applySort);

  for (const button of viewButtons) {
    button.addEventListener('click', () => {
      setView(button.dataset.catalogView);
      viewStorage.save(button.dataset.catalogView);
    });
  }

  setView(viewStorage.read() === 'table' ? 'table' : 'grid');
  toolbar.hidden = false;
}

function initPrintButtons() {
  for (const button of document.querySelectorAll('[data-print]')) {
    button.addEventListener('click', () => window.print());
    button.hidden = false;
  }
}

const catalog = document.querySelector('[data-catalog]');
const toolbar = document.querySelector('[data-catalog-toolbar]');

if (catalog && toolbar) {
  initCatalog(catalog, toolbar);
}

initPrintButtons();
