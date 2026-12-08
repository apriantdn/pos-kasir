// Sidebar mobile
document.getElementById('menuToggle')?.addEventListener('click', () => document.getElementById('sidebar').classList.toggle('show'));

// Dark mode
document.getElementById('themeToggle')?.addEventListener('click', () => {
  const next = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
  document.documentElement.dataset.bsTheme = next;
  localStorage.setItem('theme', next);
  document.getElementById('themeIcon').className = next === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
});
if (document.documentElement.dataset.bsTheme === 'dark') document.getElementById('themeIcon')?.setAttribute('class', 'bi bi-sun');

// Toast helper
const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2800, timerProgressBar: true });
window.toast = (icon, title) => Toast.fire({ icon, title });

// Konfirmasi hapus: <form data-confirm="Pesan">
document.addEventListener('submit', e => {
  const f = e.target;
  if (!f.dataset.confirm) return;
  e.preventDefault();
  Swal.fire({ title: 'Yakin?', text: f.dataset.confirm, icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Ya, lanjutkan', cancelButtonText: 'Batal' })
    .then(r => { if (r.isConfirmed) { f.removeAttribute('data-confirm'); f.submit(); } });
});

// Modal CRUD generik: tombol data-bs-target ke .crud-modal + data-action, data-title, data-json (opsional untuk edit)
document.querySelectorAll('.crud-modal').forEach(m => {
  m.addEventListener('show.bs.modal', e => {
    const b = e.relatedTarget; if (!b) return;
    const f = m.querySelector('form');
    f.reset();
    const data = b.dataset.json ? JSON.parse(b.dataset.json) : null;
    f.action = b.dataset.action;
    f.querySelector('[name=_method]').value = data ? 'PUT' : 'POST';
    m.querySelector('.modal-title-text').textContent = b.dataset.title;
    f.querySelectorAll('[data-create-only]').forEach(el => el.classList.toggle('d-none', !!data));
    if (data) Object.entries(data).forEach(([k, v]) => {
      const el = f.querySelector(`[name="${k}"]`); if (!el) return;
      el.type === 'checkbox' ? el.checked = !!v : el.value = v ?? '';
    });
  });
});
