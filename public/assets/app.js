const search = document.getElementById('live-search');
const rows   = Array.from(document.querySelectorAll('#project-table tbody tr'));

if (search) {
  search.addEventListener('input', () => {
    const q = search.value.trim().toLowerCase();
    rows.forEach(row => {
      const haystack = row.dataset.title + ' ' + row.dataset.student;
      row.classList.toggle('hidden', q !== '' && !haystack.includes(q));
    });
  });
}

document.querySelectorAll('.delete-form').forEach(form => {
  form.addEventListener('submit', event => {
    const title = form.dataset.title || 'this project';
    if (!confirm(`Delete "${title}"? This cannot be undone.`)) {
      event.preventDefault();
    }
  });
});