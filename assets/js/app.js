// Interaksi umum: menu mobile, modal, live search, validasi form client-side
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
$('#burger')?.addEventListener('click', () => $('#side').classList.toggle('open'));
$$('[data-open]').forEach(b => b.addEventListener('click', () => $('#' + b.dataset.open).classList.add('show')));
$$('[data-close]').forEach(b => b.addEventListener('click', () => b.closest('.modal').classList.remove('show')));
$$('.modal').forEach(m => m.addEventListener('mousedown', e => { if (e.target === m) m.classList.remove('show'); }));
$$('[data-filter]').forEach(inp => inp.addEventListener('input', () => {
  const q = inp.value.toLowerCase();
  $$(inp.dataset.filter).forEach(r => r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none');
}));
$$('form[data-validate]').forEach(f => f.addEventListener('submit', e => {
  if (e.submitter && e.submitter.hasAttribute('formnovalidate')) return;
  for (const el of $$('[required]', f)) {
    el.classList.remove('bad');
    if (!el.value.trim()) { e.preventDefault(); el.classList.add('bad'); el.focus(); alert('Kolom "' + (el.placeholder || el.name) + '" wajib diisi!'); return; }
  }
  const p = $('[name=password]', f), p2 = $('[name=password2]', f);
  if (p2 && p.value !== p2.value) { e.preventDefault(); p2.classList.add('bad'); p2.focus(); alert('Konfirmasi password tidak sama!'); }
}));
