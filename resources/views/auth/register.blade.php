@extends('layouts.app')

@section('title', __('Buat Akun Weisz'))

@section('content')
<div class="max-w-lg mx-auto py-8 sm:py-12 relative">
    <div class="clay-card p-5 sm:p-8 space-y-6 relative overflow-hidden">
        <div class="text-center space-y-2.5">
            <x-clay-3d.auth-companion class="w-20 h-20 mx-auto" />
            <h1 class="font-serif-display text-2xl sm:text-3xl font-medium tracking-tight text-[var(--text-primary)]">{{ __('Buat Akun Weisz') }}</h1>
            <p class="text-xs sm:text-sm text-[var(--text-secondary)]">{{ __('Mulai perjalanan memahami emosi dan mengurai stres harianmu.') }}</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="name" class="text-xs font-semibold text-[var(--txt-secondary)]">
                    {{ __('Nama Panggilan') }} <span class="text-[var(--color-error)]">*</span>
                </label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    placeholder="{{ __('Contoh: Alex') }}" class="weisz-input w-full @error('name') weisz-input-error @enderror"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                <p id="name-error" class="weisz-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-semibold text-[var(--txt-secondary)]">
                        {{ __('Alamat Email') }} <span class="text-[var(--color-error)]">*</span>
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        placeholder="nama@email.com" class="weisz-input w-full @error('email') weisz-input-error @enderror"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                    <p id="email-error" class="weisz-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="phone" class="text-xs font-semibold text-[var(--txt-secondary)]">
                        {{ __('Nomor HP') }} <span class="text-[var(--color-error)]">*</span>
                    </label>
                    <input id="phone" type="tel" inputmode="tel" name="phone" value="{{ old('phone') }}" required
                        placeholder="081234567890" class="weisz-input w-full @error('phone') weisz-input-error @enderror"
                        @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                    @error('phone')
                    <p id="phone-error" class="weisz-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="p-4 rounded-[20px] bg-[var(--surface-well)]/70 border border-[var(--border-clay)] space-y-3.5">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-[var(--text-primary)]">
                        {{ __('Alamat Lengkap') }} <span class="text-[var(--color-error)]">*</span>
                    </p>
                    <span id="regionStatusText" class="text-[11px] text-[var(--text-muted)]"></span>
                </div>

                <div class="space-y-1.5">
                    <label for="province_code" class="text-xs font-semibold text-[var(--txt-secondary)]">
                        {{ __('Provinsi') }} <span class="text-[var(--color-error)]">*</span>
                    </label>
                    <select id="province_code" name="province_code" required
                        class="weisz-input w-full cursor-pointer @error('province_code') weisz-input-error @enderror"
                        @error('province_code') aria-invalid="true" aria-describedby="province_code-error" @enderror>
                        <option value="">{{ __('-- Pilih Provinsi --') }}</option>
                        @foreach($provinces as $prov)
                        <option value="{{ $prov['code'] }}" {{ old('province_code') === $prov['code'] ? 'selected' : '' }}>
                            {{ $prov['name'] }}
                        </option>
                        @endforeach
                    </select>
                    @error('province_code')
                    <p id="province_code-error" class="weisz-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1.5">
                        <label for="regency_code" class="text-xs font-semibold text-[var(--txt-secondary)]">
                            {{ __('Kota / Kabupaten') }} <span class="text-[var(--color-error)]">*</span>
                        </label>
                        <select id="regency_code" name="regency_code" required disabled
                            class="weisz-input w-full cursor-pointer disabled:opacity-55 disabled:cursor-not-allowed @error('regency_code') weisz-input-error @enderror"
                            @error('regency_code') aria-invalid="true" aria-describedby="regency_code-error" @enderror>
                            <option value="">{{ __('-- Pilih Kota / Kabupaten --') }}</option>
                        </select>
                        @error('regency_code')
                        <p id="regency_code-error" class="weisz-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="village_code" class="text-xs font-semibold text-[var(--txt-secondary)]">
                            {{ __('Desa / Kelurahan') }} <span class="text-[var(--color-error)]">*</span>
                        </label>
                        <select id="village_code" name="village_code" required disabled
                            class="weisz-input w-full cursor-pointer disabled:opacity-55 disabled:cursor-not-allowed @error('village_code') weisz-input-error @enderror"
                            @error('village_code') aria-invalid="true" aria-describedby="village_code-error" @enderror>
                            <option value="">{{ __('-- Pilih Desa / Kelurahan --') }}</option>
                        </select>
                        @error('village_code')
                        <p id="village_code-error" class="weisz-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-semibold text-[var(--txt-secondary)]">
                        {{ __('Kata Sandi') }} <span class="text-[var(--color-error)]">*</span>
                    </label>
                    <input id="password" type="password" name="password" required
                        placeholder="{{ __('Minimal 8 karakter') }}" class="weisz-input w-full @error('password') weisz-input-error @enderror"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password')
                    <p id="password-error" class="weisz-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-semibold text-[var(--txt-secondary)]">
                        {{ __('Konfirmasi Kata Sandi') }} <span class="text-[var(--color-error)]">*</span>
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        placeholder="{{ __('Ulangi kata sandi') }}" class="weisz-input w-full @error('password_confirmation') weisz-input-error @enderror"
                        @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror>
                    @error('password_confirmation')
                    <p id="password_confirmation-error" class="weisz-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="weisz-btn-primary w-full py-2.5">
                {{ __('Daftar') }}
            </button>
        </form>

        <div class="pt-4 border-t border-[var(--border-color)] text-center text-xs text-[var(--txt-secondary)]">
            {{ __('Sudah punya akun?') }}
            <a href="{{ route('login') }}" class="font-semibold text-[var(--brand-main)] hover:underline ml-1">{{ __('Masuk di sini') }}</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const provinceSelect = document.getElementById('province_code');
        const regencySelect = document.getElementById('regency_code');
        const villageSelect = document.getElementById('village_code');
        const statusText = document.getElementById('regionStatusText');

        if (!provinceSelect || !regencySelect || !villageSelect) {
            return;
        }

        const placeholders = {
            regency: @json(__('-- Pilih Kota / Kabupaten --')),
            village: @json(__('-- Pilih Desa / Kelurahan --')),
            loadingRegency: @json(__('Memuat kota/kabupaten...')),
            loadingVillage: @json(__('Memuat daftar desa...')),
            loadError: @json(__('Gagal memuat wilayah')),
        };

        const oldRegency = @json(old('regency_code', ''));
        const oldVillage = @json(old('village_code', ''));

        const resetSelect = (el, placeholder, disable = true) => {
            el.innerHTML = '';
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = placeholder;
            el.appendChild(opt);
            el.disabled = disable;
        };

        const loadRegencies = async (provinceCode, preselectRegency = '', preselectVillage = '') => {
            resetSelect(regencySelect, placeholders.regency, true);
            resetSelect(villageSelect, placeholders.village, true);

            if (!provinceCode) {
                if (statusText) statusText.textContent = '';
                return;
            }

            if (statusText) statusText.textContent = placeholders.loadingRegency;

            try {
                const res = await fetch(`{{ url('/regions/regencies') }}/${encodeURIComponent(provinceCode)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const payload = await res.json();
                const items = Array.isArray(payload.data) ? payload.data : [];

                resetSelect(regencySelect, placeholders.regency, items.length === 0);
                items.forEach((item) => {
                    const opt = document.createElement('option');
                    opt.value = item.code;
                    opt.textContent = item.name;
                    if (preselectRegency && preselectRegency === item.code) {
                        opt.selected = true;
                    }
                    regencySelect.appendChild(opt);
                });

                if (statusText) statusText.textContent = '';

                if (preselectRegency && regencySelect.value === preselectRegency) {
                    await loadVillages(preselectRegency, preselectVillage);
                }
            } catch (e) {
                if (statusText) statusText.textContent = placeholders.loadError;
            }
        };

        const loadVillages = async (regencyCode, preselectVillage = '') => {
            resetSelect(villageSelect, placeholders.village, true);

            if (!regencyCode) {
                if (statusText) statusText.textContent = '';
                return;
            }

            if (statusText) statusText.textContent = placeholders.loadingVillage;

            try {
                const res = await fetch(`{{ url('/regions/villages') }}/${encodeURIComponent(regencyCode)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const payload = await res.json();
                const items = Array.isArray(payload.data) ? payload.data : [];

                resetSelect(villageSelect, placeholders.village, items.length === 0);
                items.forEach((item) => {
                    const opt = document.createElement('option');
                    opt.value = item.code;
                    opt.textContent = item.label || item.name;
                    if (preselectVillage && preselectVillage === item.code) {
                        opt.selected = true;
                    }
                    villageSelect.appendChild(opt);
                });

                if (statusText) statusText.textContent = '';
            } catch (e) {
                if (statusText) statusText.textContent = placeholders.loadError;
            }
        };

        provinceSelect.addEventListener('change', (e) => {
            loadRegencies(e.target.value);
        });

        regencySelect.addEventListener('change', (e) => {
            loadVillages(e.target.value);
        });

        if (provinceSelect.value) {
            loadRegencies(provinceSelect.value, oldRegency, oldVillage);
        }
    });
</script>
@endpush
