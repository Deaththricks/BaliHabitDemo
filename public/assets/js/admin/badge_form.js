// Tambah/Edit Lencana form (D-39): description counter and red-text checks.
// The red text replaces the browser's own bubble; the server checks everything again.
(function () {
  const form = document.querySelector('[data-badge-form]');
  if (!form) return;

  // ---------- Counter "x/100" under the description ----------
  const description = form.querySelector('[name="description"]');
  const counter = document.getElementById('charCount');
  function updateCounter() {
    if (!description || !counter) return;
    const max = Number(counter.dataset.max) || 100;
    const length = description.value.length;
    counter.textContent = `${length}/${max}`;
    counter.classList.toggle('text-red-500', length >= max);
    counter.classList.toggle('text-slate-400', length < max);
  }
  if (description) description.addEventListener('input', updateCounter);
  updateCounter();

  // ---------- Red text: one <p id="<field>Error"> per field ----------
  function showError(name, message) {
    const slot = document.getElementById(name + 'Error');
    if (!slot) return;
    slot.textContent = message;
    slot.classList.remove('hidden');
  }

  function clearError(name) {
    const slot = document.getElementById(name + 'Error');
    if (!slot) return;
    slot.textContent = '';
    slot.classList.add('hidden');
  }

  // Called by openSaveModal(): true when the form is filled in correctly; otherwise
  // shows the red text and moves to the first wrong field.
  window.validateBadgeForm = function () {
    let first = null;
    const mark = (name, field, message) => {
      showError(name, message);
      first = first || field;
    };
    ['name', 'description', 'icon', 'minimum_stars'].forEach(clearError);

    const nameField = form.querySelector('[name="name"]');
    if (!nameField.value.trim()) mark('name', nameField, 'Nama lencana wajib diisi.');

    if (!description.value.trim()) mark('description', description, 'Deskripsi lencana wajib diisi.');

    if (!form.querySelector('input[name="icon"]:checked')) {
      mark('icon', form.querySelector('input[name="icon"]'), 'Pilih salah satu ikon lencana.');
    }

    const minimum = form.querySelector('[name="minimum_stars"]');
    const value = minimum.value.trim();
    if (value === '') {
      mark('minimum_stars', minimum, 'Bintang minimal wajib diisi.');
    } else if (!/^\d+$/.test(value)) {
      mark('minimum_stars', minimum, 'Bintang minimal harus berupa angka bulat.');
    } else if (Number(value) < 1) {
      mark('minimum_stars', minimum, 'Bintang minimal paling sedikit 1.');
    } else if (Number(value) > 100000) {
      mark('minimum_stars', minimum, 'Bintang minimal paling banyak 100.000.');
    }

    if (first) {
      const target = first.name === 'icon' ? document.getElementById('iconPicker') : first;
      (target || first).scrollIntoView({ block: 'center', behavior: 'smooth' });
      first.focus({ preventScroll: true });
      return false;
    }
    return true;
  };

  // The red text goes away as soon as the field is filled in.
  const clearIfFilled = (event) => {
    const field = event.target;
    if (!field.name) return;
    if (field.type === 'radio' ? field.checked : field.value.trim() !== '') {
      clearError(field.name);
    }
  };
  form.addEventListener('input', clearIfFilled);
  form.addEventListener('change', clearIfFilled);
})();
