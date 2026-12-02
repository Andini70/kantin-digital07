// Keranjang belanja interaktif + kalkulasi diskon & kembalian otomatis
const cart = {}, rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
const subtotal = () => Object.values(cart).reduce((s, i) => s + i.harga * i.qty, 0);
const calc = () => { const sub = subtotal(), d = Math.min(100, Math.max(0, +$('#disc').value || 0)), pot = Math.floor(sub * d / 100); return { sub, pot, tot: sub - pot }; };
function render() {
  const box = $('#items'), ids = Object.keys(cart);
  box.innerHTML = ids.length ? ids.map(id => { const i = cart[id]; return `<div class="ci"><span class="grow">${i.nama}<br><small class="muted">${rp(i.harga)}</small></span>
    <span class="q"><button data-a="-" data-id="${id}">−</button><b>${i.qty}</b><button data-a="+" data-id="${id}">+</button></span><b>${rp(i.harga * i.qty)}</b></div>`; }).join('') : '<p class="muted">Belum ada item</p>';
  const { sub, pot, tot } = calc(), bayar = +$('#bayar').value || 0;
  $('#sub').textContent = rp(sub); $('#pot').textContent = '- ' + rp(pot); $('#tot').textContent = rp(tot);
  $('#kem').textContent = rp(Math.max(0, bayar - tot));

  // Notifikasi otomatis saat ada item di keranjang dan uang bayar kurang dari TOTAL
  const kurangEl = $('#kurang-info');
  if (kurangEl) {
    if (tot > 0 && bayar < tot) {
      kurangEl.style.display = '';
      kurangEl.textContent = 'Uang tidak cukup! Kurang ' + rp(tot - bayar);
    } else {
      kurangEl.style.display = 'none';
      kurangEl.textContent = '';
    }
  }
}
$$('.pcard').forEach(c => c.addEventListener('click', () => {
  const id = c.dataset.id, stok = +c.dataset.stok, it = cart[id] ||= { nama: c.dataset.nama, harga: +c.dataset.harga, qty: 0, stok };
  if (it.qty >= stok) return notif('Stok ' + it.nama + ' hanya ' + stok, 1);
  it.qty++; render();
}));
$('#items').addEventListener('click', e => {
  const b = e.target.closest('button'); if (!b) return; const i = cart[b.dataset.id];
  if (b.dataset.a === '+') { if (i.qty < i.stok) i.qty++; else notif('Stok tidak cukup', 1); } else if (--i.qty <= 0) delete cart[b.dataset.id];
  render();
});
const notif = (m, err) => { $('#msg').innerHTML = `<div class="alert ${err ? 'err' : 'ok'}" style="margin-top:8px">${m}</div>`; };
function filter() { const q = $('#cari').value.toLowerCase(), k = $('#fkat').value;
  $$('.pcard').forEach(c => c.style.display = c.dataset.nama.toLowerCase().includes(q) && (!k || c.dataset.kat === k) ? '' : 'none'); }
$('#cari').addEventListener('input', filter); $('#fkat').addEventListener('change', filter);
$('#disc').addEventListener('input', render); $('#bayar').addEventListener('input', render);
$('#pas').onclick = () => { $('#bayar').value = calc().tot; render(); };
$$('.qk').forEach(b => b.onclick = () => { $('#bayar').value = b.dataset.v; render(); });
$('#clr').onclick = () => { for (const k in cart) delete cart[k]; $('#bayar').value = ''; $('#disc').value = 0; render(); };
$('#pay').onclick = async () => {
  const { tot } = calc(), bayar = +$('#bayar').value || 0;
  if (!Object.keys(cart).length) return notif('Keranjang masih kosong!', 1);
  if (bayar < tot) return notif('Uang bayar kurang!', 1);
  const res = await fetch(APP.base + 'actions/checkout.php', { method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ csrf: APP.csrf, diskon: +$('#disc').value || 0, bayar, items: Object.entries(cart).map(([id, i]) => ({ id, qty: i.qty })) }) }).then(r => r.json());
  if (res.ok) location.href = 'struk.php?id=' + res.id; else notif(res.msg, 1);
};
render();
