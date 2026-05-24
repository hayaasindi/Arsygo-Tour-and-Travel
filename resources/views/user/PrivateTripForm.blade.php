@section('content')
@vite(['resources/css/user/home.css','resources/js/home.js','resources/css/header.css'])
 
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
 
    * { box-sizing: border-box; }
 
    .multistep-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        min-height: 100vh;
        background: #f0f4f4;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 2.5rem 1rem;
    }
 
    .multistep-shell {
        display: flex;
        width: 100%;
        max-width: 820px;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(0,0,0,0.10);
        min-height: 600px;
    }
 
    /* ─── SIDEBAR ─── */
    .ms-sidebar {
        width: 220px;
        flex-shrink: 0;
        background: #1a4a52;
        padding: 2.5rem 1.5rem;
        display: flex;
        flex-direction: column;
    }
 
    .ms-brand {
        font-size: 22px;
        font-weight: 700;
        color: #d4a843;
        letter-spacing: -0.5px;
        margin-bottom: 0.25rem;
    }
 
    .ms-brand-sub {
        font-size: 11px;
        color: rgba(255,255,255,0.45);
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 2.5rem;
    }
 
    .step-list { display: flex; flex-direction: column; gap: 0; }
 
    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        position: relative;
    }
 
    .step-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 32px;
        flex-shrink: 0;
    }
 
    .step-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        flex-shrink: 0;
        transition: all 0.35s ease;
        position: relative;
        z-index: 1;
    }
 
    .step-circle.pending {
        background: rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.4);
        border: 1.5px solid rgba(255,255,255,0.2);
    }
 
    .step-circle.active {
        background: #d4a843;
        color: #1a1a1a;
        box-shadow: 0 0 0 4px rgba(212,168,67,0.2);
    }
 
    .step-circle.done {
        background: #2a9d8f;
        color: #fff;
    }
 
    .step-connector {
        width: 2px;
        height: 36px;
        background: rgba(255,255,255,0.12);
        margin: 2px 0;
        transition: background 0.35s ease;
    }
 
    .step-connector.done { background: #2a9d8f; }
 
    .step-text { padding-top: 6px; }
 
    .step-name {
        font-size: 13px;
        font-weight: 500;
        color: rgba(255,255,255,0.45);
        transition: color 0.35s ease;
        line-height: 1.3;
    }
 
    .step-name.active { color: #fff; }
    .step-name.done { color: rgba(255,255,255,0.7); }
 
    .step-desc {
        font-size: 11px;
        color: rgba(255,255,255,0.3);
        margin-top: 2px;
    }
 
    /* ─── MAIN ─── */
    .ms-main {
        flex: 1;
        padding: 2.5rem 2rem;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
 
    .ms-section { display: none; animation: fadeIn 0.3s ease; }
    .ms-section.active { display: flex; flex-direction: column; flex: 1; }
 
    @keyframes fadeIn {
        from { opacity: 0; transform: translateX(10px); }
        to   { opacity: 1; transform: translateX(0); }
    }
 
    .ms-heading {
        font-size: 22px;
        font-weight: 700;
        color: #1a4a52;
        margin-bottom: 4px;
    }
 
    .ms-sub {
        font-size: 13px;
        color: #888;
        margin-bottom: 1.5rem;
    }
 
    /* ─── FORM FIELDS ─── */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
    .form-grid.full { grid-template-columns: 1fr; }
 
    .field { display: flex; flex-direction: column; gap: 5px; }
 
    .field label {
        font-size: 12px;
        font-weight: 600;
        color: #555;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
 
    .field input,
    .field select,
    .field textarea {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1.5px solid #e0e0e0;
        background: #fafafa;
        color: #1a1a1a;
        width: 100%;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
 
    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        border-color: #2a9d8f;
        box-shadow: 0 0 0 3px rgba(42,157,143,0.12);
        background: #fff;
    }
 
    .field textarea { resize: none; height: 72px; }
 
    /* ─── SLIDER ─── */
    .slider-wrap { margin-bottom: 14px; }
 
    .slider-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
 
    .slider-header label {
        font-size: 12px;
        font-weight: 600;
        color: #555;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
 
    .slider-badge {
        background: #1a4a52;
        color: #d4a843;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
    }
 
    input[type=range] {
        -webkit-appearance: none;
        width: 100%;
        height: 5px;
        border-radius: 5px;
        background: #e0e0e0;
        outline: none;
        cursor: pointer;
    }
 
    input[type=range]::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #d4a843;
        border: 3px solid #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        cursor: pointer;
        transition: transform 0.15s;
    }
 
    input[type=range]::-webkit-slider-thumb:hover { transform: scale(1.15); }
 
    .harga-info {
        margin-top: 8px;
        font-size: 13px;
        color: #888;
    }
 
    .harga-info span {
        color: #2a9d8f;
        font-weight: 600;
    }
 
    /* ─── BUTTONS ─── */
    .btn-row {
        display: flex;
        gap: 10px;
        margin-top: auto;
        padding-top: 1.5rem;
    }
 
    .btn-primary {
        flex: 1;
        background: #1a4a52;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
 
    .btn-primary:hover { background: #225d65; transform: translateY(-1px); }
    .btn-primary:active { transform: translateY(0); }
 
    .btn-secondary {
        flex: 1;
        background: transparent;
        color: #666;
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
 
    .btn-secondary:hover { background: #f5f5f5; border-color: #ccc; }
 
    .btn-green {
        flex: 1;
        background: #25D366;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
 
    .btn-green:hover { background: #1ebe5b; transform: translateY(-1px); }
 
    /* ─── INVOICE ─── */
    .alert-info {
        background: #fff8e8;
        border: 1px solid #f5d98a;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        color: #7a5c00;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }
 
    .invoice-card {
        background: #f8fbfb;
        border: 1.5px solid #e0eded;
        border-radius: 14px;
        padding: 1rem 1.25rem;
        margin-bottom: 14px;
    }
 
    .invoice-title {
        font-size: 12px;
        font-weight: 700;
        color: #1a4a52;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
 
    .invoice-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e0eded;
    }
 
    .inv-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 13px;
        border-bottom: 1px dashed #eee;
    }
 
    .inv-row:last-of-type { border-bottom: none; }
    .inv-row .inv-key { color: #888; }
    .inv-row .inv-val { color: #1a1a1a; font-weight: 500; }
 
    .inv-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0 0;
        border-top: 2px dashed #e0eded;
        margin-top: 6px;
    }
 
    .inv-total-label { font-size: 13px; font-weight: 600; color: #1a4a52; }
    .inv-total-amount { font-size: 20px; font-weight: 700; color: #d4a843; }
 
    .dl-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        background: #fff;
        border: 1.5px solid #e0e0e0;
        border-radius: 10px;
        padding: 10px 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #444;
        cursor: pointer;
        text-decoration: none;
        transition: border-color 0.2s, background 0.2s;
        margin-bottom: 14px;
    }
 
    .dl-btn:hover { border-color: #2a9d8f; background: #f0faf9; color: #2a9d8f; }
    .dl-btn svg { flex-shrink: 0; }
 
    /* ─── QRIS ─── */
    .qris-row {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        margin-bottom: 14px;
    }
 
    .qris-box {
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 10px;
        text-align: center;
        flex-shrink: 0;
    }
 
    .qris-box img {
        width: 110px;
        height: 110px;
        object-fit: contain;
        border-radius: 6px;
        display: block;
    }
 
    .qris-label {
        font-size: 11px;
        color: #888;
        margin-top: 6px;
    }
 
    .upload-box {
        flex: 1;
        border: 1.5px dashed #cdd8d8;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
        background: #f8fbfb;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
    }
 
    .upload-box:hover { border-color: #2a9d8f; background: #f0faf9; }
 
    .upload-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #e0f0ee;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
    }
 
    .upload-icon svg { color: #2a9d8f; }
 
    .upload-text { font-size: 12px; color: #888; line-height: 1.5; }
    .upload-text strong { color: #2a9d8f; display: block; font-size: 13px; }
 
    #bukti-name {
        font-size: 11px;
        color: #2a9d8f;
        margin-top: 6px;
        display: block;
        word-break: break-all;
    }
 
    /* ─── STEP 3 ─── */
    .success-ring {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #e6f7f5;
        border: 3px solid #2a9d8f;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        animation: pop 0.4s ease;
    }
 
    @keyframes pop {
        0% { transform: scale(0.6); opacity: 0; }
        80% { transform: scale(1.08); }
        100% { transform: scale(1); opacity: 1; }
    }
 
    .success-ring svg { color: #2a9d8f; }
 
    .confirm-card {
        background: #f8fbfb;
        border: 1.5px solid #e0eded;
        border-radius: 14px;
        padding: 1rem 1.25rem;
        margin-bottom: 1rem;
        font-size: 13px;
    }
 
    .wa-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        background: #25D366;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 13px 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s, transform 0.15s;
    }
 
    .wa-btn:hover { background: #1ebe5b; transform: translateY(-1px); }
 
    .error-msg {
        background: #fff0f0;
        border: 1px solid #f5c0c0;
        color: #c0392b;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        margin-bottom: 12px;
        display: none;
    }
 
    @media (max-width: 640px) {
        .multistep-shell { flex-direction: column; }
        .ms-sidebar { width: 100%; flex-direction: row; padding: 1rem 1.25rem; gap: 0; overflow-x: auto; }
        .ms-brand, .ms-brand-sub { display: none; }
        .step-list { flex-direction: row; gap: 0; align-items: center; }
        .step-left { flex-direction: row; width: auto; align-items: center; }
        .step-connector { width: 28px; height: 2px; margin: 0 2px; }
        .step-text { display: none; }
        .form-grid { grid-template-columns: 1fr; }
        .qris-row { flex-direction: column; }
    }
</style>
 
<div class="multistep-wrapper">
    <div class="multistep-shell">
 
        {{-- ─── SIDEBAR ─── --}}
        <div class="ms-sidebar">
            <div class="ms-brand">ArsyGo</div>
            <div class="ms-brand-sub">Private Trip</div>
 
            <div class="step-list">
                {{-- Step 1 --}}
                <div class="step-item">
                    <div class="step-left">
                        <div class="step-circle active" id="sc1">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div class="step-connector" id="conn1"></div>
                    </div>
                    <div class="step-text">
                        <div class="step-name active" id="sl1">Pendaftaran</div>
                        <div class="step-desc">Data diri & trip</div>
                    </div>
                </div>
 
                {{-- Step 2 --}}
                <div class="step-item">
                    <div class="step-left">
                        <div class="step-circle pending" id="sc2">2</div>
                        <div class="step-connector" id="conn2"></div>
                    </div>
                    <div class="step-text">
                        <div class="step-name" id="sl2">Pembayaran</div>
                        <div class="step-desc">Invoice & transfer</div>
                    </div>
                </div>
 
                {{-- Step 3 --}}
                <div class="step-item">
                    <div class="step-left">
                        <div class="step-circle pending" id="sc3">3</div>
                    </div>
                    <div class="step-text">
                        <div class="step-name" id="sl3">Konfirmasi</div>
                        <div class="step-desc">Via WhatsApp</div>
                    </div>
                </div>
            </div>
        </div>
 
        {{-- ─── MAIN ─── --}}
        <div class="ms-main">
 
            {{-- ═══ STEP 1: PENDAFTARAN ═══ --}}
            <div class="ms-section active" id="step1">
                <div class="ms-heading">Pendaftaran</div>
                <div class="ms-sub">Isi data diri dan detail perjalanan Anda</div>
 
                <div id="err1" class="error-msg"></div>
 
                <div class="form-grid">
                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input type="text" id="f-nama" placeholder="Nama Anda" autocomplete="name">
                    </div>
                    <div class="field">
                        <label>Nomor Telepon</label>
                        <input type="text" id="f-telp" placeholder="08xx-xxxx-xxxx" autocomplete="tel">
                    </div>
                </div>
 
                <div class="form-grid full">
                    <div class="field">
                        <label>Email <span style="font-weight:400;color:#aaa">(opsional)</span></label>
                        <input type="email" id="f-email" placeholder="email@contoh.com" autocomplete="email">
                    </div>
                </div>
 
                <div class="form-grid full">
                    <div class="field">
                        <label>Pilih Private Trip</label>
                        <select id="f-trip">
                            <option value="">-- Pilih destinasi --</option>
                            <option value="bandung">Bandung</option>
                            <option value="ciwidey">Ciwidey</option>
                            <option value="lembang">Lembang</option>
                            <option value="pangalengan">Pangalengan</option>
                            <option value="offroad">Offroad Lembang</option>
                        </select>
                    </div>
                </div>
 
                <div class="slider-wrap">
                    <div class="slider-header">
                        <label>Jumlah Peserta</label>
                        <span class="slider-badge" id="f-peserta-badge">2 orang</span>
                    </div>
                    <input type="range" id="f-slider" min="2" max="50" value="2" step="1">
                    <div class="harga-info">
                        Harga per orang: <span id="f-harga">Pilih trip dahulu</span>
                    </div>
                </div>
 
                <div class="form-grid">
                    <div class="field">
                        <label>Tanggal Keberangkatan</label>
                        <input type="date" id="f-tanggal">
                    </div>
                    <div class="field">
                        <label>Catatan <span style="font-weight:400;color:#aaa">(opsional)</span></label>
                        <textarea id="f-catatan" placeholder="Tuliskan catatan jika ada..."></textarea>
                    </div>
                </div>
 
                <div class="btn-row">
                    <button type="button" class="btn-secondary" onclick="history.back()">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        Kembali
                    </button>
                    <button type="button" class="btn-primary" onclick="goToStep2()">
                        Lanjut ke Pembayaran
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
 
            {{-- ═══ STEP 2: PEMBAYARAN ═══ --}}
            <div class="ms-section" id="step2">
                <div class="ms-heading">Pembayaran</div>
                <div class="ms-sub">Selesaikan pembayaran lalu unggah buktinya</div>
 
                <div class="alert-info">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                    Harap lakukan pembayaran sebelum mengunggah bukti!
                </div>
 
                {{-- Invoice --}}
                <div class="invoice-card">
                    <div class="invoice-title">Invoice Tagihan</div>
                    <div class="inv-row"><span class="inv-key">Nama</span><span class="inv-val" id="inv-nama">—</span></div>
                    <div class="inv-row"><span class="inv-key">Telepon</span><span class="inv-val" id="inv-telp">—</span></div>
                    <div class="inv-row"><span class="inv-key">Email</span><span class="inv-val" id="inv-email">—</span></div>
                    <div class="inv-row"><span class="inv-key">Trip</span><span class="inv-val" id="inv-trip">—</span></div>
                    <div class="inv-row"><span class="inv-key">Tanggal</span><span class="inv-val" id="inv-tanggal">—</span></div>
                    <div class="inv-row"><span class="inv-key">Peserta</span><span class="inv-val" id="inv-peserta">—</span></div>
                    <div class="inv-row"><span class="inv-key">Harga/orang</span><span class="inv-val" id="inv-harga">—</span></div>
                    <div class="inv-total">
                        <span class="inv-total-label">Total Tagihan</span>
                        <span class="inv-total-amount" id="inv-total">—</span>
                    </div>
                </div>
 
                {{-- Download Invoice PDF --}}
                <a href="{{ route('payment.invoice') }}" class="dl-btn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                    Download Invoice PDF
                    <span style="margin-left:auto;font-size:11px;color:#aaa">PDF</span>
                </a>
 
                {{-- QRIS + Upload --}}
                <div class="qris-row">
                    <div class="qris-box flex flex-col items-center justify-center text-center">

                        <img 
                            src="/img/qris.jpg"
                            alt="QRIS ArsyGo"
                            onclick="openQrisModal()"
                            class="mx-auto cursor-pointer hover:scale-105 transition duration-300"
                            onerror="this.style.background='#f0f0f0';this.style.padding='20px'">

                        <div class="qris-label mt-2">
                            Klik QRIS untuk memperbesar
                        </div>

                    </div>
 
                    <div class="upload-box" onclick="document.getElementById('f-bukti').click()">
                        <div class="upload-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
                        </div>
                        <div class="upload-text">
                            <strong>Unggah Bukti Pembayaran</strong>
                            Klik untuk memilih file<br>JPG, PNG, PDF maks 5MB
                        </div>
                        <input type="file" id="f-bukti" style="display:none" accept="image/*,.pdf">
                        <span id="bukti-name"></span>
                    </div>
                </div>
 
                <div class="btn-row">
                    <button type="button" class="btn-secondary" onclick="goToStep(1)">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        Kembali
                    </button>
                    <button type="button" class="btn-green" onclick="goToStep3()">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.557 4.126 1.527 5.857L.057 23.986l6.307-1.447A11.945 11.945 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                        Upload & Konfirmasi
                    </button>
                </div>
            </div>
 
            {{-- ═══ STEP 3: KONFIRMASI ═══ --}}
            <div class="ms-section" id="step3">
                <div style="text-align:center; padding: 0.5rem 0 1.5rem;">
                    <div class="success-ring">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="ms-heading">Siap Konfirmasi!</div>
                    <div class="ms-sub" style="margin-bottom:0">Klik tombol di bawah untuk mengirim konfirmasi via WhatsApp</div>
                </div>
 
                <div class="confirm-card">
                    <div class="inv-row"><span class="inv-key">Nama</span><span class="inv-val" id="conf-nama">—</span></div>
                    <div class="inv-row"><span class="inv-key">Trip</span><span class="inv-val" id="conf-trip">—</span></div>
                    <div class="inv-row"><span class="inv-key">Tanggal</span><span class="inv-val" id="conf-tanggal">—</span></div>
                    <div class="inv-row"><span class="inv-key">Peserta</span><span class="inv-val" id="conf-peserta">—</span></div>
                    <div class="inv-row"><span class="inv-key">Total</span><span class="inv-val" id="conf-total" style="color:#d4a843; font-size:15px; font-weight:700">—</span></div>
                </div>
 
                <p style="font-size:12px; color:#888; margin-bottom:1rem; line-height:1.6; text-align:center">
                    WhatsApp akan terbuka dengan pesan konfirmasi yang sudah terisi otomatis.<br>
                    Lampirkan juga bukti pembayaran Anda.
                </p>
 
                <a id="wa-link" href="#" target="_blank" class="wa-btn">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.557 4.126 1.527 5.857L.057 23.986l6.307-1.447A11.945 11.945 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                    Buka WhatsApp & Konfirmasi
                </a>
 
                <div class="btn-row" style="padding-top:1rem">
                    <button type="button" class="btn-secondary" onclick="goToStep(2)">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        Kembali ke Pembayaran
                    </button>
                    <a href="{{ route('home') }}" class="btn-primary" style="text-decoration:none; flex:1; display:flex; align-items:center; justify-content:center; gap:8px">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
 
        </div>{{-- end ms-main --}}
    </div>{{-- end multistep-shell --}}

    {{-- MODAL QRIS --}}
    <div id="qrisModal"
        class="fixed inset-0 hidden items-center justify-center bg-black/70 z-[9999] p-4">

        <div class="relative">

            {{-- tombol close --}}
            <button
                onclick="closeQrisModal()"
                class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-white text-black font-bold shadow-lg">
                ✕
            </button>

            {{-- gambar besar --}}
            <img
                src="/img/qris.jpg"
                alt="QRIS Besar"
                class="max-w-full md:max-w-[450px] rounded-2xl shadow-2xl">

        </div>
    </div>
</div>
 
<script>
// ─── NOMOR WHATSAPP (ganti sesuai nomor bisnis) ───
const WHATSAPP_NUMBER = '6282214250203';
let savedWaUrl = null;
 
// ─── DATABASE HARGA ───
const hargaTrip = {
    bandung: p => p>=50?185000:p>=30?200000:p>=20?225000:p>=15?210000:p>=13?225000:p>=11?245000:p>=9?250000:p>=8?265000:p>=6?245000:p>=5?250000:p>=4?270000:p>=3?320000:425000,
    ciwidey: p => p>=45?335000:p>=26?380000:p>=20?405000:p>=15?345000:p>=13?335000:p>=11?360000:p>=7?400000:p>=5?365000:p>=3?465000:565000,
    lembang: p => p>=45?320000:p>=26?365000:p>=20?395000:p>=15?330000:p>=13?320000:p>=11?345000:p>=7?385000:p>=5?350000:p>=3?450000:560000,
    pangalengan: p => p>=45?330000:p>=26?375000:p>=20?400000:p>=15?340000:p>=13?330000:p>=11?300000:p>=7?395000:p>=5?360000:p>=3?460000:560000,
    offroad: p => p>=20?325000:p>=7?249000:500000
};
 
const tripNames = {
    bandung: 'Bandung',
    ciwidey: 'Ciwidey',
    lembang: 'Lembang',
    pangalengan: 'Pangalengan',
    offroad: 'Offroad Lembang'
};
 
function fmt(n) {
    return 'Rp ' + Math.round(n).toLocaleString('id-ID');
}
 
// ─── SLIDER ───
const slider = document.getElementById('f-slider');
const tripSel = document.getElementById('f-trip');
 
function updateSlider() {
    const p = parseInt(slider.value);
    const t = tripSel.value;
    document.getElementById('f-peserta-badge').textContent = p + ' orang';
    if (!t) {
        document.getElementById('f-harga').textContent = 'Pilih trip dahulu';
        return;
    }
    document.getElementById('f-harga').textContent = fmt(hargaTrip[t](p));
}
 
slider.addEventListener('input', updateSlider);
tripSel.addEventListener('change', updateSlider);
 
// ─── UPLOAD LABEL ───
document.getElementById('f-bukti').addEventListener('change', function() {
    const nm = this.files[0] ? this.files[0].name : '';
    document.getElementById('bukti-name').textContent = nm;
});
 
// ─── SIDEBAR ───
function updateSidebar(active) {
    const icons = [
        // step 1
        `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
        // step 2
        `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>`,
        // step 3
        `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`
    ];
    const checkIcon = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`;
 
    for (let i = 1; i <= 3; i++) {
        const sc = document.getElementById('sc' + i);
        const sl = document.getElementById('sl' + i);
        if (i < active) {
            sc.className = 'step-circle done';
            sc.innerHTML = checkIcon;
            sl.className = 'step-name done';
        } else if (i === active) {
            sc.className = 'step-circle active';
            sc.innerHTML = icons[i - 1];
            sl.className = 'step-name active';
        } else {
            sc.className = 'step-circle pending';
            sc.textContent = i;
            sl.className = 'step-name';
        }
        if (i < 3) {
            document.getElementById('conn' + i).className = 'step-connector' + (i < active ? ' done' : '');
        }
    }
}
 
function goToStep(n) {
    document.querySelectorAll('.ms-section').forEach(s => s.classList.remove('active'));
    document.getElementById('step' + n).classList.add('active');
    updateSidebar(n);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
 
// ─── STEP 1 → STEP 2 ───
function goToStep2() {
    const nama    = document.getElementById('f-nama').value.trim();
    const telp    = document.getElementById('f-telp').value.trim();
    const trip    = document.getElementById('f-trip').value;
    const tanggal = document.getElementById('f-tanggal').value;
    const errEl   = document.getElementById('err1');
 
    if (!nama || !telp || !trip || !tanggal) {
        errEl.textContent = 'Harap lengkapi semua field yang wajib diisi (nama, telepon, trip, dan tanggal).';
        errEl.style.display = 'flex';
        return;
    }
    errEl.style.display = 'none';
 
    const p     = parseInt(document.getElementById('f-slider').value);
    const email = document.getElementById('f-email').value.trim();
    const harga = hargaTrip[trip](p);
    const total = harga * p;
 
    document.getElementById('inv-nama').textContent    = nama;
    document.getElementById('inv-telp').textContent    = telp;
    document.getElementById('inv-email').textContent   = email || '-';
    document.getElementById('inv-trip').textContent    = tripNames[trip];
    document.getElementById('inv-tanggal').textContent = tanggal;
    document.getElementById('inv-peserta').textContent = p + ' orang';
    document.getElementById('inv-harga').textContent   = fmt(harga);
    document.getElementById('inv-total').textContent   = fmt(total);
 
    goToStep(2);
}
 
// ─── STEP 2 → STEP 3 ───
function goToStep3() {

    const nama      = document.getElementById('f-nama').value.trim();
    const telepon   = document.getElementById('f-telp').value.trim();
    const email     = document.getElementById('f-email').value.trim();
    const trip      = document.getElementById('f-trip').value;
    const tanggal   = document.getElementById('f-tanggal').value;
    const catatan   = document.getElementById('f-catatan').value.trim();
    const peserta   = parseInt(document.getElementById('f-slider').value);
    const bukti     = document.getElementById('f-bukti').files[0];

    if (!bukti) {
        alert('Upload bukti pembayaran terlebih dahulu!');
        return;
    }

    const harga = hargaTrip[trip](peserta);
    const total = harga * peserta;

    const formData = new FormData();

    formData.append('nama', nama);
    formData.append('telepon', telepon);
    formData.append('email', email);
    formData.append('kategori_trip', trip);
    formData.append('jumlah_peserta', peserta);
    formData.append('tanggal', tanggal);
    formData.append('catatan', catatan);
    formData.append('harga_per_orang', harga);
    formData.append('total_bayar', total);
    formData.append('bukti_pembayaran', bukti);

    fetch("{{ route('privateTripForm.store') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}",
            'Accept': 'application/json'
        }
    })
    .then(async (res) => {
        const data = await res.json().catch(async () => {
            const text = await res.text();
            console.log('RAW RESPONSE:', text);
            return null;
        });

        console.log('RESPONSE:', data);

        if (!res.ok || !data || !data.success) {
            alert(data?.message || 'Gagal menyimpan booking private trip');
            return;
        }

        savedWaUrl = data.wa_url;

        document.getElementById('conf-nama').textContent = nama;
        document.getElementById('conf-trip').textContent = tripNames[trip];
        document.getElementById('conf-tanggal').textContent = tanggal;
        document.getElementById('conf-peserta').textContent = peserta + ' orang';
        document.getElementById('conf-total').textContent = fmt(total);

        const waLink = document.getElementById('wa-link');
        waLink.href = savedWaUrl || '#';

        goToStep(3);
    })
    .catch(err => {
        console.error(err);
        alert('Server error / Laravel error');
    });
}

    
    function openQrisModal() {
        const modal = document.getElementById('qrisModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.style.overflow = 'hidden';
    }

    function closeQrisModal() {
        const modal = document.getElementById('qrisModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.body.style.overflow = '';
    }

    // klik background hitam untuk close
    document.getElementById('qrisModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeQrisModal();
        }
    });

</script>