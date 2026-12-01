@extends('layouts.app')

@section('title', 'Register Siswa Baru')

@push('style')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-box">
    <section class="card" id="daftar">
        <div class="head">
            <div class="logo">
                <svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5"/><path d="M9 8h7"/></svg>
            </div>
            <div class="txt">
                <h1>{{ __('Register Siswa Baru') }}</h1>
                <p>Lengkapi data untuk membuat kartu anggota.</p>
            </div>
            <div class="prog">
                <div class="prog-top"><span>Data terisi</span><span id="progText">0 / 7</span></div>
                <div class="bar"><i id="progBar"></i></div>
            </div>
        </div>

        <form class="body" id="registerForm" method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <!-- Alert Pesan Error dari Backend -->
            @if (session('error'))
                <div class="alert alert-danger mb-3">
                    <strong>Gagal:</strong> {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    Pendaftaran gagal! Silakan cek tulisan warna merah di bawah kolom isian.
                </div>
            @endif

            <div class="grid">
                <!-- NIS -->
                <div class="field @error('nis') bad @enderror">
                    <label for="nis">{{ __('NIS (Nomor Induk Siswa)') }}</label>
                    <div class="ctl">
                        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M14 10h4M14 14h4M6.5 16c.6-1.3 1.5-2 2.5-2s1.9.7 2.5 2"/></svg>
                        <input id="nis" type="text" inputmode="numeric" name="nis"
                            value="{{ old('nis') }}" placeholder="Contoh: 19007"
                            required autocomplete="nis" autofocus>
                    </div>
                    <p class="hint" data-default="*Hanya angka, tanpa tanda kurung atau garis miring.">
                        @error('nis') {{ $message }} @else *Hanya angka, tanpa tanda kurung atau garis miring. @enderror
                    </p>
                </div>

                <!-- Nama Lengkap -->
                <div class="field @error('nama_lengkap') bad @enderror">
                    <label for="nama_lengkap">{{ __('Nama Lengkap') }}</label>
                    <div class="ctl">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                        <input id="nama_lengkap" type="text" name="nama_lengkap"
                            value="{{ old('nama_lengkap') }}" placeholder="Masukan Nama Lengkap"
                            required autocomplete="name">
                    </div>
                    <p class="hint">
                        @error('nama_lengkap') {{ $message }} @enderror
                    </p>
                </div>

                <!-- Kelas -->
                <div class="field @error('kelas') bad @enderror">
                    <span class="lbl">{{ __('Kelas') }}</span>
                    <div class="seg">
                        @foreach (['X', 'XI', 'XII'] as $kls)
                            <label>
                                <input type="radio" name="kelas" value="{{ $kls }}"
                                    {{ old('kelas', 'X') === $kls ? 'checked' : '' }}>
                                <span>{{ $kls }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="hint">
                        @error('kelas') {{ $message }} @enderror
                    </p>
                </div>

                <!-- Jurusan -->
                <div class="field @error('jurusan') bad @enderror">
                    <label for="jurusan">{{ __('Jurusan') }}</label>
                    <div class="ctl">
                        <svg viewBox="0 0 24 24"><path d="M3 9l9-5 9 5-9 5z"/><path d="M7 11.5V16c0 1 2.2 2.5 5 2.5s5-1.5 5-2.5v-4.5"/></svg>
                        <input id="jurusan" type="text" name="jurusan"
                            value="{{ old('jurusan') }}" placeholder="Contoh: RPL, TKJ"
                            required autocomplete="off">
                    </div>
                    <p class="hint">
                        @error('jurusan') {{ $message }} @enderror
                    </p>
                </div>

                <!-- No Telepon / WA -->
                <div class="field full @error('no_telp') bad @enderror">
                    <label for="no_telp">{{ __('No Telepon/WA') }}</label>
                    <div class="ctl">
                        <svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                        <input id="no_telp" type="tel" inputmode="tel" name="no_telp"
                            value="{{ old('no_telp') }}" placeholder="Contoh: 081234567890"
                            required autocomplete="tel">
                    </div>
                    <p class="hint">
                        @error('no_telp') {{ $message }} @enderror
                    </p>
                </div>

                <!-- Password -->
                <div class="field @error('password') bad @enderror">
                    <label for="password">{{ __('Password') }}</label>
                    <div class="ctl has-eye">
                        <svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                        <input id="password" type="password" name="password"
                            placeholder="Masukan Password" required autocomplete="new-password">
                        <button type="button" class="eye" data-eye="password" aria-label="Lihat password">
                            <svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="meter" id="meter" data-s="0"><i></i><i></i><i></i></div>
                    <p class="hint" id="pw-hint">
                        @error('password') {{ $message }} @else Minimal 6 karakter. @enderror
                    </p>
                </div>

                <!-- Konfirmasi Password -->
                <div class="field">
                    <label for="password-confirm">{{ __('Konfirmasi Password') }}</label>
                    <div class="ctl has-eye">
                        <svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                        <input id="password-confirm" type="password" name="password_confirmation"
                            placeholder="Masukan Ulang Password" required autocomplete="new-password">
                        <button type="button" class="eye" data-eye="password-confirm" aria-label="Lihat password">
                            <svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <p class="hint"></p>
                </div>
            </div>

            <button class="btn" type="submit" style="margin-top:.6rem">
                <span>{{ __('Daftar Sekarang') }}</span>
                <svg class="arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>

            <p class="foot">Sudah punya akun? <a class="link" href="{{ route('login') }}">Login</a></p>
        </form>
    </section>
</div>
@endsection

@push('script')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const $ = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => [...r.querySelectorAll(s)];

    // Toggle lihat/sembunyikan password
    $$("[data-eye]").forEach(btn => {
        btn.addEventListener("click", () => {
            const input = document.getElementById(btn.dataset.eye);
            if (!input) return;
            const show = input.type === "password";
            input.type = show ? "text" : "password";
            btn.style.color = show ? "var(--focus)" : "";
        });
    });

    function mark(input, state, text) {
        const f = input.closest(".field");
        if (!f) return;
        f.classList.toggle("ok", state === "ok");
        f.classList.toggle("bad", state === "bad");
        const h = $(".hint", f);
        if (h && text !== undefined) h.textContent = text;
    }

    // NIS hanya angka
    const nis = $("#nis");
    if (nis) {
        nis.addEventListener("input", () => {
            const before = nis.value;
            nis.value = before.replace(/\D/g, "");
            const h = $(".hint", nis.closest(".field"));
            if (before !== nis.value) mark(nis, "bad", "Hanya angka yang boleh diisi.");
            else if (nis.value.length >= 4) mark(nis, "ok", "NIS terisi.");
            else mark(nis, "", h?.dataset.default || "");
        });
    }

    // No Telepon / WA
    const tel = $("#no_telp");
    if (tel) {
        tel.addEventListener("input", () => {
            tel.value = tel.value.replace(/[^\d+]/g, "");
            if (!tel.value) mark(tel, "", "");
            else if (/^(\+62|0)8\d{7,11}$/.test(tel.value)) mark(tel, "ok", "Nomor valid.");
            else mark(tel, "bad", "Contoh: 081234567890");
        });
    }

    // Kekuatan & konfirmasi password
    const pw = $("#password");
    const pw2 = $("#password-confirm");
    const meter = $("#meter");
    const strength = v => !v ? 0 : v.length < 6 ? 1 : (v.length >= 10 && /\d/.test(v) && /[A-Za-z]/.test(v)) ? 3 : 2;

    function checkMatch() {
        if (!pw || !pw2 || !pw2.value) {
            if (pw2) mark(pw2, "", "");
            return;
        }
        pw.value === pw2.value
            ? mark(pw2, "ok", "Password cocok.")
            : mark(pw2, "bad", "Password belum sama.");
    }

    if (pw && meter) {
        pw.addEventListener("input", () => {
            const s = strength(pw.value);
            meter.dataset.s = s;
            const pwHint = $("#pw-hint");
            if (pwHint) pwHint.textContent = ["Minimal 6 karakter.", "Terlalu pendek.", "Cukup baik.", "Kuat."][s];
            checkMatch();
        });
    }
    if (pw2) pw2.addEventListener("input", checkMatch);

    // Progress bar pengisian form
    function progress() {
        const nama = $("#nama_lengkap")?.value.trim() || "";
        const jur = $("#jurusan")?.value.trim() || "";
        const telVal = tel?.value || "";
        const pwVal = pw?.value || "";
        const pw2Val = pw2?.value || "";
        const nisVal = nis?.value || "";

        const done = [
            nisVal.length >= 4,
            nama.length > 1,
            Boolean($('input[name="kelas"]:checked')),
            jur.length > 0,
            /^(\+62|0)8\d{7,11}$/.test(telVal),
            pwVal.length >= 6,
            Boolean(pw2Val && pw2Val === pwVal)
        ].filter(Boolean).length;

        const progText = $("#progText");
        const progBar = $("#progBar");
        if (progText) progText.textContent = `${done} / 7`;
        if (progBar) progBar.style.width = `${(done / 7) * 100}%`;
    }

    $$("#registerForm input").forEach(i => i.addEventListener("input", progress));
    $$('#registerForm input[name="kelas"]').forEach(r => r.addEventListener("change", progress));
    progress();
});
</script>
@endpush
