const format = (n) => n.toLocaleString('id-ID', { maximumFractionDigits: 2 });
const bulat = (n) => Math.round(n * 100) / 100;

function bacaAngka(s) {
    s = s.trim();
    if (/^\d{1,3}(\.\d{3})+(,\d+)?$/.test(s)) s = s.replaceAll('.', '').replace(',', '.');
    else s = s.replace(',', '.');
    return /^\d*\.?\d+$/.test(s) ? Number(s) : NaN;
}

const status = (stok, min) => (stok <= 0 ? 'Habis' : stok <= min ? 'Menipis' : 'Cukup');

function lencana(teks) {
    const el = document.createElement('span');
    el.className = `lencana l-${teks === 'Tidak cukup' ? 'habis' : teks.toLowerCase()}`;
    el.textContent = teks;
    return el;
}

/** Menu terjual: hitung bahan yang akan berkurang. Pemeriksaan yang menentukan tetap di server. */
function menuTerjual(form) {
    const { menu, bahan } = JSON.parse(form.querySelector('[data-sumber]').textContent);
    const daftar = form.querySelector('[data-berkurang]');
    const ringkas = form.querySelector('[data-ringkas]');
    const simpan = form.querySelector('[data-simpan]');
    const peringatan = form.querySelector('[data-peringatan]');

    const hitung = () => {
        const butuh = new Map();
        let porsi = 0;
        form.querySelectorAll('[data-porsi]').forEach((el) => {
            const n = Math.max(0, parseInt(el.value, 10) || 0);
            el.closest('[data-menu]').classList.toggle('bg-susu', n > 0);
            porsi += n;
            if (n) menu[el.dataset.porsi].forEach(([id, per]) => butuh.set(id, bulat((butuh.get(id) ?? 0) + per * n)));
        });
        daftar.replaceChildren();
        let kurang = false;
        butuh.forEach((n, id) => {
            const b = bahan[id];
            const sisa = bulat(b.stok - n);
            kurang ||= sisa < 0;
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between gap-3 py-2';
            const teks = document.createElement('span');
            const nama = document.createElement('b');
            nama.className = 'block text-sm';
            nama.textContent = b.nama;
            const rinci = document.createElement('span');
            rinci.className = 'text-sm text-redup';
            rinci.textContent = `${format(b.stok)} → ${sisa < 0 ? `butuh ${format(n)}` : format(sisa)} ${b.satuan}`;
            teks.append(nama, rinci);
            li.append(teks, lencana(sisa < 0 ? 'Tidak cukup' : status(sisa, b.min)));
            daftar.append(li);
        });
        form.querySelector('[data-belum]').hidden = porsi > 0;
        ringkas.textContent = `${porsi} porsi · ${butuh.size} bahan berkurang`;
        peringatan.hidden = !kurang;
        simpan.disabled = kurang || porsi === 0;
    };

    form.addEventListener('click', (e) => {
        const t = e.target.closest('[data-ubah]');
        if (!t) return;
        const el = t.parentElement.querySelector('input');
        el.value = Math.min(999, Math.max(0, (parseInt(el.value, 10) || 0) + Number(t.dataset.ubah)));
        hitung();
    });
    form.addEventListener('input', hitung);
    hitung();
}

/** Masuk, pemakaian, penyesuaian: pratinjau stok sesudah disimpan. */
function pratinjauStok(form) {
    const kotak = form.querySelector('[data-pratinjau]');
    const hitung = () => {
        const o = form.id_bahan.selectedOptions[0];
        form.querySelector('[data-satuan-jumlah]').textContent = o?.dataset.satuan ?? '';
        const n = bacaAngka(form.jumlah.value);
        kotak.hidden = !o?.value || Number.isNaN(n) || n <= 0;
        if (kotak.hidden) return;
        const tanda = form.dataset.arah === 'pilih' ? (form.arah.value === 'kurang' ? -1 : 1) : Number(form.dataset.arah);
        const stok = Number(o.dataset.stok);
        const akhir = bulat(stok + tanda * n);
        kotak.querySelector('[data-sebelum]').textContent = `${format(stok)} ${o.dataset.satuan}`;
        kotak.querySelector('[data-sesudah]').textContent = akhir < 0 ? 'melebihi stok' : `${format(akhir)} ${o.dataset.satuan}`;
        kotak.querySelector('[data-status]').replaceChildren(lencana(akhir < 0 ? 'Tidak cukup' : status(akhir, Number(o.dataset.min))));
    };
    form.addEventListener('input', hitung);
    form.addEventListener('change', hitung);
    hitung();
}

export function siapkanCatat(akar) {
    const jual = akar.querySelector('form[data-menu-terjual]');
    if (jual) menuTerjual(jual);
    akar.querySelectorAll('form[data-arah]').forEach(pratinjauStok);
}
