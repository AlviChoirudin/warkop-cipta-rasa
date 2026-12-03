import { siapkanCatat } from './catat';

const token = () => document.querySelector('meta[name=csrf-token]').content;
const panel = document.querySelector('dialog.panel');
const isiPanel = panel?.querySelector('[data-isi-panel]');

export function kabar(pesan) {
    const el = document.querySelector('[data-toast]');
    // Saat panel terbuka, toast harus ada di dalamnya agar tidak tertutup.
    (panel?.open ? panel : document.body).append(el);
    el.textContent = pesan;
    el.hidden = false;
    clearTimeout(el.waktu);
    el.waktu = setTimeout(() => { el.hidden = true; }, 5000);
}

/* ---------- panel ---------- */
function tampilkan(html) {
    isiPanel.innerHTML = html;
    if (!panel.open) panel.showModal();
    panel.scrollTop = 0;
    siapkan(isiPanel);
    isiPanel.querySelector('[autofocus]')?.focus();
}

async function ambil(url, opsi = {}) {
    const r = await fetch(url, { cache: 'no-store', ...opsi, headers: { 'X-Panel': '1', Accept: 'application/json, text/html', 'X-Requested-With': 'XMLHttpRequest', ...opsi.headers } });
    if (r.status === 401 || r.status === 419) { location.reload(); return null; }
    return r;
}

async function bukaPanel(url) {
    try {
        const r = await ambil(url);
        if (!r) return;
        if (!r.ok) { kabar('Halaman tidak bisa dibuka. Muat ulang lalu coba lagi.'); return; }
        tampilkan(await r.text());
    } catch { kabar('Koneksi ke server terputus. Coba lagi.'); }
}

function bersihkanGalat(form) {
    form.querySelectorAll('[data-galat]').forEach((e) => { e.textContent = ''; });
    form.querySelectorAll('.salah').forEach((e) => { e.classList.remove('salah'); e.removeAttribute('aria-invalid'); });
}

/** Kunci galat "jumlah.3" milik kolom bernama "jumlah[3]". */
function tampilkanGalat(form, galat) {
    const umum = [];
    for (const [kunci, pesan] of Object.entries(galat)) {
        const tempat = form.querySelector(`[data-galat="${CSS.escape(kunci)}"]`);
        if (tempat) tempat.textContent = pesan[0]; else umum.push(pesan[0]);
        const nama = kunci.split('.').map((b, i) => (i ? `[${b}]` : b)).join('');
        const kolom = form.querySelector(`[name="${CSS.escape(nama)}"]`);
        kolom?.classList.add('salah');
        kolom?.setAttribute('aria-invalid', 'true');
    }
    if (umum.length) kabar(umum[0]);
    form.querySelector('.salah')?.focus();
}

async function kirim(form, tombol) {
    const ambilData = form.method === 'get';
    const data = new FormData(form);
    // Jendela WhatsApp harus dibuka langsung saat tombol diketuk agar tidak diblokir browser.
    const wa = form.hasAttribute('data-wa') ? window.open('', '_blank') : null;
    if (tombol) tombol.disabled = true;
    bersihkanGalat(form);
    try {
        const url = ambilData ? `${form.action}?${new URLSearchParams(data)}` : form.action;
        const r = await ambil(url, ambilData ? {} : { method: 'POST', body: data, headers: { 'X-CSRF-TOKEN': token() } });
        if (!r) { wa?.close(); return; }
        if (r.status === 422) { wa?.close(); tampilkanGalat(form, (await r.json()).errors); return; }
        if (!r.ok) { wa?.close(); kabar('Tidak tersimpan. Muat ulang halaman lalu coba lagi.'); return; }
        if ((r.headers.get('content-type') ?? '').includes('json')) {
            const j = await r.json();
            if (j.wa && wa) wa.location = j.wa;
            location.href = j.ke;
            return;
        }
        tampilkan(await r.text());
    } catch { wa?.close(); kabar('Koneksi ke server terputus. Coba lagi.'); } finally {
        if (tombol) tombol.disabled = false;
    }
}

document.addEventListener('click', (e) => {
    const tautan = e.target.closest('a[data-panel]');
    if (tautan && panel && !e.ctrlKey && !e.metaKey && !e.shiftKey && e.button === 0) {
        e.preventDefault();
        bukaPanel(tautan.href);
        return;
    }
    if (e.target.closest('[data-tutup]') || e.target === panel) { panel.close(); return; }
    const buka = e.target.closest('[data-tampilkan]');
    if (buka) { document.getElementById(buka.dataset.tampilkan).hidden = false; buka.hidden = true; return; }
    const salin = e.target.closest('[data-salin]');
    if (salin) {
        const kolom = document.getElementById(salin.dataset.salin);
        kolom.select();
        (navigator.clipboard?.writeText(kolom.value) ?? Promise.reject()).catch(() => document.execCommand('copy'));
        kabar('Pesan disalin.');
    }
});

document.addEventListener('submit', (e) => {
    const form = e.target;
    if (form.matches('[data-kirim]') && panel) {
        e.preventDefault();
        kirim(form, e.submitter);
    } else if (form.method === 'post') {
        // Cegah pengiriman ganda karena ketukan dua kali.
        setTimeout(() => form.querySelectorAll('[type=submit]').forEach((b) => { b.disabled = true; }));
    }
});
window.addEventListener('pageshow', (e) => { if (e.persisted) document.querySelectorAll('[type=submit]').forEach((b) => { b.disabled = false; }); });

/* ---------- daftar stok: cari & saring ---------- */
function siapkanSaring(akar) {
    const cari = akar.querySelector('[data-cari]');
    if (!cari) return;
    const baris = [...akar.querySelectorAll('[data-nama]')];
    const kosong = akar.querySelector('[data-kosong]');
    const terap = () => {
        const q = cari.value.trim().toLowerCase();
        let ada = 0;
        baris.forEach((b) => { b.hidden = !b.dataset.nama.includes(q); if (!b.hidden) ada += 1; });
        kosong.hidden = ada > 0;
    };
    cari.addEventListener('input', terap);
    terap();
}

/* ---------- formulir resep ---------- */
function siapkanResep(akar) {
    const daftar = akar.querySelector('[data-resep]');
    if (!daftar) return;
    let n = daftar.children.length;
    akar.querySelector('[data-tambah-resep]').addEventListener('click', () => {
        const isi = akar.querySelector('template[data-baris-resep]').innerHTML.replaceAll('__N__', n);
        n += 1;
        daftar.insertAdjacentHTML('beforeend', isi);
        daftar.lastElementChild.querySelector('select').focus();
    });
    const satuan = (s) => { s.closest('[data-baris]').querySelector('[data-teks-satuan]').textContent = s.selectedOptions[0]?.dataset.satuan ?? ''; };
    daftar.addEventListener('change', (e) => { if (e.target.matches('select')) satuan(e.target); });
    daftar.addEventListener('click', (e) => { e.target.closest('[data-hapus-baris]')?.closest('[data-baris]').remove(); });
    daftar.querySelectorAll('select').forEach(satuan);
}

/* ---------- pratinjau pesan: baris tanggal ikut berubah ---------- */
function siapkanPesan(akar) {
    const tgl = akar.querySelector('[data-tanggal-pesan]');
    tgl?.addEventListener('change', () => {
        if (!tgl.value) return;
        const teks = akar.querySelector('#teks-pesan');
        const label = new Date(`${tgl.value}T00:00`).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        teks.value = teks.value.replace(/^Dibutuhkan: .*$/m, () => `Dibutuhkan: ${label}.`);
    });
}

function siapkan(akar) {
    siapkanSaring(akar);
    siapkanResep(akar);
    siapkanPesan(akar);
    siapkanCatat(akar);
}

siapkan(document);
const awal = document.querySelector('[data-toast]');
if (awal?.textContent.trim()) kabar(awal.textContent.trim());
