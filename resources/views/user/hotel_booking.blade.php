
@vite(['resources/css/user/home.css','resources/js/home.js','resources/css/header.css'])

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
* { box-sizing: border-box; }

.multistep-wrapper {
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    background: #e3d8c6;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 2.5rem 1rem;
}
.multistep-shell {
    display: flex;
    width: 100%;
    max-width: 780px;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(0,0,0,0.10);
    min-height: 520px;
}
.ms-sidebar {
    width: 210px;
    flex-shrink: 0;
    background: #225d65;
    padding: 2.5rem 1.5rem;
    display: flex;
    flex-direction: column;
}
.ms-brand { font-size: 21px; font-weight: 700; color: #d39932; margin-bottom: 2px; }
.ms-brand-sub { font-size: 11px; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 2.5rem; }
.step-list { display: flex; flex-direction: column; }
.step-item { display: flex; align-items: flex-start; gap: 12px; }
.step-left { display: flex; flex-direction: column; align-items: center; width: 32px; flex-shrink: 0; }
.step-circle { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 600; transition: all 0.3s; }
.step-circle.pending { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.4); border: 1.5px solid rgba(255,255,255,0.2); }
.step-circle.active { background: #d39932; color: #1a1a1a; box-shadow: 0 0 0 4px rgba(211,153,50,0.25); }
.step-circle.done { background: #2a9d8f; color: #fff; }
.step-connector { width: 2px; height: 36px; background: rgba(255,255,255,0.12); margin: 2px 0; transition: background 0.3s; }
.step-connector.done { background: #2a9d8f; }
.step-text { padding-top: 6px; }
.step-name { font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.4); line-height: 1.3; transition: color 0.3s; }
.step-name.active { color: #fff; }
.step-name.done { color: rgba(255,255,255,0.65); }
.step-desc { font-size: 11px; color: rgba(255,255,255,0.28); margin-top: 2px; }

.ms-main { flex: 1; padding: 2.5rem 2rem; display: flex; flex-direction: column; }
.ms-section { display: none; flex-direction: column; flex: 1; animation: fadeIn 0.3s ease; }
.ms-section.active { display: flex; }
@keyframes fadeIn { from { opacity: 0; transform: translateX(8px); } to { opacity: 1; transform: translateX(0); } }

.ms-heading { font-size: 21px; font-weight: 700; color: #225d65; margin-bottom: 4px; }
.ms-sub { font-size: 13px; color: #888; margin-bottom: 1.25rem; }

.hotel-banner { display: flex; align-items: center; gap: 12px; background: #f5f0e8; border: 1px solid #e8d9be; border-radius: 12px; padding: 10px 14px; margin-bottom: 1.25rem; }
.hotel-icon { width: 44px; height: 44px; border-radius: 8px; background: #225d65; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.hotel-icon img { width: 100%; height: 100%; object-fit: cover; }
.hotel-name { font-size: 14px; font-weight: 700; color: #225d65; }
.hotel-loc { font-size: 12px; color: #ae5238; font-weight: 600; margin-top: 2px; }

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
.form-grid.full { grid-template-columns: 1fr; }
.field { display: flex; flex-direction: column; gap: 5px; }
.field label { font-size: 12px; font-weight: 600; color: #555; letter-spacing: 0.03em; text-transform: uppercase; }
.field input, .field select, .field textarea { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; padding: 10px 12px; border-radius: 10px; border: 1.5px solid #e0e0e0; background: #fafafa; color: #1a1a1a; width: 100%; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
.field input:focus, .field select:focus, .field textarea:focus { border-color: #225d65; box-shadow: 0 0 0 3px rgba(34,93,101,0.1); background: #fff; }
.field textarea { resize: none; height: 72px; }

.nights-badge { display: inline-flex; align-items: center; gap: 6px; background: #e8f3f4; color: #225d65; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; margin-top: 6px; }

.error-msg { background: #fff0f0; border: 1px solid #f5c0c0; color: #c0392b; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 12px; display: none; align-items: center; gap: 8px; }

.btn-row { display: flex; gap: 10px; margin-top: auto; padding-top: 1.5rem; }
.btn-primary { flex: 1; background: #225d65; color: #fff; border: none; border-radius: 12px; padding: 12px 20px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s, transform 0.15s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; }
.btn-primary:hover { background: #1a474e; transform: translateY(-1px); }
.btn-secondary { flex: 1; background: transparent; color: #666; border: 1.5px solid #e0e0e0; border-radius: 12px; padding: 12px 20px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 500; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
.btn-secondary:hover { background: #f5f5f5; }
.btn-wa { flex: 2; background: #25D366; color: #fff; border: none; border-radius: 12px; padding: 12px 20px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.2s, transform 0.15s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; }
.btn-wa:hover { background: #1ebe5b; transform: translateY(-1px); }

.summary-card { background: #f8fbfb; border: 1.5px solid #e0eded; border-radius: 14px; padding: 1rem 1.25rem; margin-bottom: 1rem; }
.summary-title { font-size: 12px; font-weight: 700; color: #225d65; letter-spacing: 0.07em; text-transform: uppercase; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
.summary-title::after { content: ''; flex: 1; height: 1px; background: #e0eded; }
.sum-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; border-bottom: 1px dashed #eee; }
.sum-row:last-of-type { border-bottom: none; }
.sum-key { color: #888; }
.sum-val { color: #1a1a1a; font-weight: 500; }

.info-box { background: #fff8e8; border: 1px solid #f5d98a; border-radius: 10px; padding: 10px 14px; font-size: 13px; color: #7a5c00; display: flex; align-items: flex-start; gap: 8px; margin-bottom: 1rem; line-height: 1.5; }

@media (max-width: 640px) {
    .multistep-shell { flex-direction: column; }
    .ms-sidebar { width: 100%; flex-direction: row; padding: 1rem 1.25rem; overflow-x: auto; }
    .ms-brand, .ms-brand-sub { display: none; }
    .step-list { flex-direction: row; gap: 0; align-items: center; }
    .step-left { flex-direction: row; width: auto; align-items: center; }
    .step-connector { width: 28px; height: 2px; margin: 0 2px; }
    .step-text { display: none; }
    .form-grid { grid-template-columns: 1fr; }
}
</style>

<div class="multistep-wrapper">
<div class="multistep-shell">

    <div class="ms-sidebar">
        <div class="ms-brand">ArsyGo</div>
        <div class="ms-brand-sub">Penginapan</div>
        <div class="step-list">
            <div class="step-item">
                <div class="step-left">
                    <div class="step-circle active" id="sc1">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div class="step-connector" id="conn1"></div>
                </div>
                <div class="step-text">
                    <div class="step-name active" id="sl1">Detail Booking</div>
                    <div class="step-desc">Data & kamar</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-left">
                    <div class="step-circle pending" id="sc2">2</div>
                </div>
                <div class="step-text">
                    <div class="step-name" id="sl2">Konfirmasi</div>
                    <div class="step-desc">Via WhatsApp</div>
                </div>
            </div>
        </div>
    </div>

    <div class="ms-main">

        {{-- STEP 1 --}}
        <div class="ms-section active" id="step1">
            <div class="ms-heading">Detail Booking</div>
            <div class="ms-sub">Isi data diri dan detail penginapan kamu</div>

            <div class="hotel-banner">
                <div class="hotel-icon">
                    <img src="{{ asset('storage/' . $hotel->gambar) }}" alt="{{ $hotel->nama }}"
                        onerror="this.style.display='none'">
                </div>
                <div>
                    <div class="hotel-name">{{ $hotel->nama }}</div>
                    <div class="hotel-loc">{{ $hotel->lokasi }}</div>
                </div>
            </div>

            <div id="err1" class="error-msg">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                <span id="err1-text"></span>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label>Nama Pemesan</label>
                    <input type="text" id="f-nama" placeholder="Nama lengkap">
                </div>
                <div class="field">
                    <label>Nomor Telepon</label>
                    <input type="text" id="f-telp" placeholder="08xx-xxxx-xxxx">
                </div>
            </div>

            <div class="form-grid full">
                <div class="field">
                    <label>Email</label>
                    <input type="email" id="f-email" placeholder="email@contoh.com">
                </div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label>Check-in</label>
                    <input type="date" id="f-checkin">
                </div>
                <div class="field">
                    <label>Check-out</label>
                    <input type="date" id="f-checkout">
                </div>
            </div>

            <div id="nights-info" style="margin-top:-8px; margin-bottom:14px; display:none;">
                <span class="nights-badge">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <span id="nights-text">1 malam</span>
                </span>
            </div>

            <div class="form-grid full">
                <div class="field">
                    <label>Tipe Kamar</label>
                    <select id="f-kamar">
                        <option value="">-- Pilih Tipe Kamar --</option>
                        <option value="Twin Bed">Twin Bed</option>
                        <option value="Queen Bed">Queen Bed</option>
                    </select>
                </div>
            </div>

            <div class="form-grid full">
                <div class="field">
                    <label>Catatan <span style="font-weight:400;color:#aaa">(opsional)</span></label>
                    <textarea id="f-catatan" placeholder="Permintaan khusus, dll..."></textarea>
                </div>
            </div>

            <div class="btn-row">
                <button type="button" class="btn-secondary" onclick="history.back()">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Kembali
                </button>
                <button type="button" class="btn-primary" onclick="goToStep2()">
                    Lanjut
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        {{-- STEP 2 --}}
        <div class="ms-section" id="step2">
            <div class="ms-heading">Konfirmasi Booking</div>
            <div class="ms-sub">Cek kembali detail pesanan sebelum konfirmasi</div>

            <div class="info-box">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                Pembayaran dilakukan langsung via WhatsApp bersama tim ArsyGo.
            </div>

            <div class="summary-card">
                <div class="summary-title">Ringkasan Pesanan</div>
                <div class="sum-row"><span class="sum-key">Hotel</span><span class="sum-val">{{ $hotel->nama }}</span></div>
                <div class="sum-row"><span class="sum-key">Nama</span><span class="sum-val" id="s-nama">—</span></div>
                <div class="sum-row"><span class="sum-key">Telepon</span><span class="sum-val" id="s-telp">—</span></div>
                <div class="sum-row"><span class="sum-key">Email</span><span class="sum-val" id="s-email">—</span></div>
                <div class="sum-row"><span class="sum-key">Check-in</span><span class="sum-val" id="s-checkin">—</span></div>
                <div class="sum-row"><span class="sum-key">Check-out</span><span class="sum-val" id="s-checkout">—</span></div>
                <div class="sum-row"><span class="sum-key">Durasi</span><span class="sum-val" id="s-nights">—</span></div>
                <div class="sum-row"><span class="sum-key">Tipe Kamar</span><span class="sum-val" id="s-kamar">—</span></div>
                <div class="sum-row"><span class="sum-key">Catatan</span><span class="sum-val" id="s-catatan">—</span></div>
            </div>

            <p style="font-size:12px;color:#888;margin-bottom:1rem;line-height:1.6;text-align:center">
                WhatsApp akan terbuka dengan pesan konfirmasi yang sudah terisi otomatis.
            </p>

            <a id="wa-link" href="#" target="_blank" class="btn-wa">
                <svg width="19" height="19" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.557 4.126 1.527 5.857L.057 23.986l6.307-1.447A11.945 11.945 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                Konfirmasi via WhatsApp
            </a>

            <div class="btn-row" style="padding-top:1rem">
                <button type="button" class="btn-secondary" onclick="goToStep(1)">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Kembali
                </button>
                <a href="{{ route('home') }}" class="btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>

    </div>
</div>
</div>

<script>
const WA_NUMBER = '6281285448464';
const HOTEL_NAMA = '{{ $hotel->nama }}';

const checkIcon = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`;
const stepIcons = [
    `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
    `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`
];

function updateSidebar(active) {
    for (let i = 1; i <= 2; i++) {
        const sc = document.getElementById('sc' + i);
        const sl = document.getElementById('sl' + i);
        if (i < active) {
            sc.className = 'step-circle done'; sc.innerHTML = checkIcon;
            sl.className = 'step-name done';
        } else if (i === active) {
            sc.className = 'step-circle active'; sc.innerHTML = stepIcons[i-1];
            sl.className = 'step-name active';
        } else {
            sc.className = 'step-circle pending'; sc.textContent = i;
            sl.className = 'step-name';
        }
        if (i < 2) document.getElementById('conn' + i).className = 'step-connector' + (i < active ? ' done' : '');
    }
}

function goToStep(n) {
    document.querySelectorAll('.ms-section').forEach(s => s.classList.remove('active'));
    document.getElementById('step' + n).classList.add('active');
    updateSidebar(n);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function hitungMalam(ci, co) {
    return Math.round((new Date(co) - new Date(ci)) / (1000 * 60 * 60 * 24));
}

document.getElementById('f-checkin').addEventListener('change', updateNights);
document.getElementById('f-checkout').addEventListener('change', updateNights);

function updateNights() {
    const ci = document.getElementById('f-checkin').value;
    const co = document.getElementById('f-checkout').value;
    if (ci && co && new Date(co) > new Date(ci)) {
        const n = hitungMalam(ci, co);
        document.getElementById('nights-text').textContent = n + ' malam';
        document.getElementById('nights-info').style.display = 'block';
    }
}

function goToStep2() {
    const nama  = document.getElementById('f-nama').value.trim();
    const telp  = document.getElementById('f-telp').value.trim();
    const email = document.getElementById('f-email').value.trim();
    const ci    = document.getElementById('f-checkin').value;
    const co    = document.getElementById('f-checkout').value;
    const kamar = document.getElementById('f-kamar').value;
    const errEl = document.getElementById('err1');
    const errTx = document.getElementById('err1-text');

    if (!nama || !telp || !email || !ci || !co || !kamar) {
        errTx.textContent = 'Harap lengkapi semua field yang wajib diisi.';
        errEl.style.display = 'flex'; return;
    }
    if (new Date(co) <= new Date(ci)) {
        errTx.textContent = 'Tanggal check-out harus setelah check-in.';
        errEl.style.display = 'flex'; return;
    }
    errEl.style.display = 'none';

    const malam   = hitungMalam(ci, co);
    const catatan = document.getElementById('f-catatan').value.trim();

    document.getElementById('s-nama').textContent    = nama;
    document.getElementById('s-telp').textContent    = telp;
    document.getElementById('s-email').textContent   = email;
    document.getElementById('s-checkin').textContent = ci;
    document.getElementById('s-checkout').textContent= co;
    document.getElementById('s-nights').textContent  = malam + ' malam';
    document.getElementById('s-kamar').textContent   = kamar;
    document.getElementById('s-catatan').textContent = catatan || '-';

    const pesan = encodeURIComponent(
        `Halo ArsyGo! 👋\n\nSaya ingin konfirmasi booking penginapan:\n\n` +
        `🏨 Hotel    : ${HOTEL_NAMA}\n` +
        `📛 Nama     : ${nama}\n` +
        `📞 Telepon  : ${telp}\n` +
        `📧 Email    : ${email}\n` +
        `📅 Check-in : ${ci}\n` +
        `📅 Check-out: ${co}\n` +
        `🌙 Durasi   : ${malam} malam\n` +
        `🛏️ Kamar    : ${kamar}\n` +
        `📝 Catatan  : ${catatan || '-'}\n\n` +
        `Mohon konfirmasi ketersediaan kamar. Terima kasih! 🙏`
    );

    document.getElementById('wa-link').href = `https://wa.me/${WA_NUMBER}?text=${pesan}`;

    fetch("{{ route('hotel.booking.store', $hotel->id) }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            nama: nama,
            telepon: telp,
            email: email,
            check_in: ci,
            check_out: co,
            tipe_kamar: kamar,
            catatan: catatan
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            goToStep(2);
        } else {
            errTx.textContent = 'Booking gagal disimpan.';
            errEl.style.display = 'flex';
        }
    })
    .catch(err => {
        console.error(err);
        errTx.textContent = 'Terjadi error server.';
        errEl.style.display = 'flex';
    });
}
</script>
