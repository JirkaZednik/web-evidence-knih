/**
 * Import upload: drag & drop onto the drop zone, selected file name and size/type check
 * before uploading (the server checks the same again).
 */

const formatSize = (bytes) => (bytes < 1024
  ? `${bytes} B`
  : `${(bytes / 1024).toLocaleString('cs', { maximumFractionDigits: 0 })} kB`);

function fileError(files, maxBytes) {
  const file = files[0];

  if (!file) {
    return 'Vyberte soubor, který chcete nahrát.';
  }

  // Dropping can put several files into the input; the server would take a different one
  if (files.length > 1) {
    return 'Nahrajte jen jeden soubor.';
  }

  if (!file.name.toLowerCase().endsWith('.json')) {
    return 'Nahrajte soubor ve formátu JSON (přípona .json).';
  }

  return file.size > maxBytes ? 'Soubor je větší než 2 MB.' : null;
}

function initDropzone(form) {
  const dropzone = form.querySelector('.dropzone');
  const input = form.querySelector('.dropzone__input');
  const fileLabel = form.querySelector('[data-dropzone-file]');
  const error = form.querySelector('[data-dropzone-error]');
  const maxBytes = Number(input.dataset.maxBytes);

  // Our messages replace the browser's built-in ones
  form.noValidate = true;

  // Shows the chosen file and its problem; returns false when it cannot be uploaded
  const showFile = () => {
    const file = input.files[0];
    const message = fileError(input.files, maxBytes);

    fileLabel.hidden = !file;
    fileLabel.textContent = file ? `${file.name} · ${formatSize(file.size)}` : '';
    error.hidden = !message;
    error.textContent = message ?? '';
    dropzone.classList.toggle('dropzone--invalid', Boolean(message));

    return message === null;
  };

  for (const type of ['dragenter', 'dragover']) {
    dropzone.addEventListener(type, (event) => {
      event.preventDefault();
      dropzone.classList.add('dropzone--active');
    });
  }

  for (const type of ['dragleave', 'drop']) {
    dropzone.addEventListener(type, () => dropzone.classList.remove('dropzone--active'));
  }

  dropzone.addEventListener('drop', (event) => {
    event.preventDefault();
    input.files = event.dataTransfer.files;
    showFile();
  });

  input.addEventListener('change', showFile);

  form.addEventListener('submit', (event) => {
    if (!showFile()) {
      event.preventDefault();
    }
  });
}

const form = document.querySelector('[data-import-form]');

if (form) {
  initDropzone(form);
}
