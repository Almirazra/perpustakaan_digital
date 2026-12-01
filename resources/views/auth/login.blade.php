@extends('layouts.app')

@section('title', 'Login')

@push('style')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-box">
    <section class="card" id="login">
        <div class="brand">
            <div class="logo">
                <svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5"/><path d="M9 8h7"/></svg>
            </div>
            <h1>Perpustakaan Digital</h1>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        <form class="body" method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field @error('email') bad @enderror">
                <label for="email">{{ __('NIS / Email') }}</label>
                <div class="ctl">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                    <input id="email" type="text" name="email" value="{{ old('email') }}"
                        placeholder="Masukkan NIS (siswa) atau email (admin)"
                        required autocomplete="email" autofocus>
                </div>
                <p class="hint">
                    @error('email') {{ $message }} @enderror
                </p>
            </div>

            <div class="field @error('password') bad @enderror">
                <label for="password">{{ __('Password') }}</label>
                <div class="ctl has-eye">
                    <svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                    <input id="password" type="password" name="password"
                        placeholder="Masukkan password" required autocomplete="current-password">
                    <button type="button" class="eye" id="togglePassword" aria-label="Lihat password">
                        <svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <p class="hint">
                    @error('password') {{ $message }} @enderror
                </p>
            </div>

            <div class="meta">
                <label class="check">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>{{ __('Ingat saya') }}</span>
                </label>
            </div>

            <button class="btn" type="submit">
                <span>{{ __('LOGIN') }}</span>
                <svg class="arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>

            <div class="or">atau</div>

            <a class="btn ghost" href="{{ route('register') }}">Buat kartu anggota baru</a>
        </form>
    </section>
</div>
@endsection

@push('script')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("togglePassword");
    const input = document.getElementById("password");
    if (btn && input) {
        btn.addEventListener("click", function () {
            const isPass = input.type === "password";
            input.type = isPass ? "text" : "password";
            btn.style.color = isPass ? "var(--focus)" : "";
        });
    }
});
</script>
@endpush
