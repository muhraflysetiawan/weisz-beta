@extends('layouts.app')

@section('title', __('Weisz | Teman Refleksi & Pemahaman Emosi'))

@section('full_content')
<div class="w-full flex flex-col overflow-x-hidden clay-mesh-bg relative">

    <!-- 1. HERO SECTION + INTERACTIVE PREVIEW -->
    <section class="w-full py-10 sm:py-20 lg:py-24 border-b border-[var(--border)] relative overflow-hidden">
        <!-- Ambient Blur Orbs -->
        <div class="absolute -top-28 -left-24 w-[420px] h-[420px] rounded-full bg-sky-300/25 dark:bg-sky-500/10 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="absolute -bottom-32 -right-24 w-[460px] h-[460px] rounded-full bg-blue-300/25 dark:bg-indigo-500/10 blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6 text-left relative">
                    <!-- Floating Clay Stickers -->
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="clay-sticker-blob text-xs animate-clay-bob">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ __('Pendamping Refleksi 24/7') }}
                        </span>
                        <span class="clay-sticker-starburst w-8 h-8 animate-clay-float" style="animation-delay: 0.4s;" aria-hidden="true">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.4 6.6L21 11l-6.6 2.4L12 20l-2.4-6.6L3 11l6.6-2.4L12 2z"/></svg>
                        </span>
                    </div>

                    <h1 class="font-serif-display text-[30px] sm:text-5xl lg:text-[50px] font-medium tracking-tight text-[var(--text-primary)] leading-[1.16]">
                        {{ __('Ruang Nyaman Mengurai') }} {{ __('Rasa dan') }}
                        <em class="italic text-[var(--text-accent)]">{{ __('Pikiran') }}</em> {{ __('Bersama Weisz') }}
                    </h1>

                    <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed max-w-xl">
                        {{ __('Temukan ketenangan saat kepala terasa penuh. Menggabungkan sistem pakar psikologis terstruktur dengan teman ngobrol AI penuh empati, siap mendengarkan tanpa menghakimi 24/7.') }}
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                        <a href="{{ Auth::check() ? route('chat.quick') : route('register') }}" class="clay-btn-primary min-h-[46px] px-6 py-3 text-sm sm:text-base">
                            {{ __('Mulai Refleksi Sekarang') }}
                        </a>

                        <a href="{{ route('explore.categories') }}" class="clay-btn-secondary min-h-[46px] px-6 py-3 text-sm sm:text-base">
                            {{ __('Lihat Topik Refleksi') }}
                        </a>
                    </div>

                    <!-- Mini Showcase Highlight Cards -->
                    <div class="grid grid-cols-3 gap-2 sm:gap-3 pt-2">
                        <div class="clay-card group p-2.5 sm:p-3.5 text-center space-y-1.5" style="border-radius: 20px;">
                            <div class="flex justify-center">
                                <x-clay-3d.feature-icon icon="shield" class="w-8 h-8 sm:w-10 sm:h-10" />
                            </div>
                            <p class="text-[10.5px] sm:text-xs font-semibold text-[var(--text-primary)] leading-tight">{{ __('Privasi Penuh') }}</p>
                        </div>
                        <div class="clay-card group p-2.5 sm:p-3.5 text-center space-y-1.5" style="border-radius: 20px;">
                            <div class="flex justify-center">
                                <x-clay-3d.feature-icon icon="brain" class="w-8 h-8 sm:w-10 sm:h-10" />
                            </div>
                            <p class="text-[10.5px] sm:text-xs font-semibold text-[var(--text-primary)] leading-tight">{{ __('Sistem Pakar') }}</p>
                        </div>
                        <div class="clay-card group p-2.5 sm:p-3.5 text-center space-y-1.5" style="border-radius: 20px;">
                            <div class="flex justify-center">
                                <x-clay-3d.feature-icon icon="clock" class="w-8 h-8 sm:w-10 sm:h-10" />
                            </div>
                            <p class="text-[10.5px] sm:text-xs font-semibold text-[var(--text-primary)] leading-tight">{{ __('Aktif 24/7') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: 3D Hero Mascot + Interactive Live Preview Window -->
                <div class="lg:col-span-6 w-full space-y-5 relative">
                    <!-- 3D Hero Clay Mascot Showcase -->
                    <div class="clay-blue p-4 sm:p-5 relative overflow-visible">
                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <div class="w-full sm:w-1/2 flex justify-center">
                                <x-clay-3d.hero-companion class="w-full max-w-[230px]" />
                            </div>
                            <div class="w-full sm:w-1/2 space-y-2.5 text-center sm:text-left">
                                <span class="clay-pill-blue text-[11px]">{{ __('Teman Refleksi 3D') }}</span>
                                <h2 class="font-serif-display text-lg sm:text-xl font-medium text-[var(--text-primary)] leading-snug">
                                    {{ __('Ceritakan Bebanmu, Urai Pelan-Pelan') }}
                                </h2>
                                <p class="text-xs text-[var(--text-secondary)] leading-relaxed">
                                    {{ __('Ruang dialog hangat berbasis AI & aturan pakar psikologis untuk menjaga ketenangan pikiranmu.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Interactive Preview Window with Perched Mini 3D Bot -->
                    <div class="clay-card p-5 sm:p-6 space-y-4 relative">
                        <div class="absolute -top-7 right-5 z-20 hidden sm:block">
                            <x-clay-3d.chat-bot-mini class="w-13 h-13" />
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[var(--border-clay)] pr-0 sm:pr-14">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
                                <p class="text-xs font-semibold text-[var(--text-muted)]">{{ __('Pratinjau Ruang Refleksi') }}</p>
                            </div>
                            <p id="demoCategoryBadge" class="clay-pill-blue text-[11px] transition-all duration-300">
                                {{ __('Tekanan Akademik') }}
                            </p>
                        </div>

                        <!-- Chat stream container with stable height -->
                        <div id="demoChatMessages" class="min-h-[190px] sm:min-h-[220px] flex flex-col justify-end space-y-3.5 transition-opacity duration-300">
                            <div class="flex justify-end w-full">
                                <div class="max-w-[86%] rounded-2xl rounded-tr-sm bg-[var(--sky-100)] dark:bg-[var(--surface-gentle)] border border-[var(--sky-200)] dark:border-[var(--border-gentle)] text-[var(--sky-800)] dark:text-[var(--text-primary)] px-4 py-3 text-xs sm:text-[13.5px] leading-relaxed shadow-xs">
                                    &ldquo;{{ __('Jujur aku kewalahan banget sama skripsi dan ekspektasi keluarga belakangan ini. Pengin istirahat tapi rasa bersalah terus muncul...') }}&rdquo;
                                </div>
                            </div>

                            <div class="space-y-3 pl-1">
                                <p class="text-xs sm:text-[14px] leading-relaxed text-[var(--text-primary)]">
                                    {{ __('Wajar sekali merasa lelah saat menanggung dua beban besar sekaligus. Tarik napas sebentar ya. Pikiranmu yang butuh jeda bukanlah sebuah kegagalan.') }}
                                </p>
                                <div class="weisz-card-gentle p-3.5 space-y-1">
                                    <p class="text-sm font-semibold text-[var(--text-accent)]">
                                        {{ __('Cek pelan-pelan:') }}
                                    </p>
                                    <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">
                                        {{ __('Apakah rasa sesak ini lebih terasa di pundak atau dadamu saat ini?') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Simulated Interactive Input Bar -->
                        <div class="flex items-center gap-2 pt-2 border-t border-[var(--border-clay)] select-none">
                            <div class="flex-1 rounded-xl bg-[var(--surface-well)] border border-[var(--border-clay)] px-3.5 py-2.5 text-xs text-[var(--text-primary)] flex items-center min-h-[42px] overflow-hidden">
                                <p id="demoInputPlaceholder" class="text-[var(--text-muted)] truncate">{{ __('Ceritakan apa yang dirasa...') }}</p>
                                <p id="demoInputText" class="truncate text-[var(--text-primary)] font-normal hidden"></p>
                                <div id="demoInputCursor" class="w-1.5 h-3.5 bg-[var(--sky-600)] dark:bg-[var(--sky-400)] ml-0.5 animate-pulse hidden"></div>
                            </div>
                            <div id="demoSendBtn" class="w-9 h-9 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-300)] text-white dark:text-[#14181d] flex items-center justify-center shrink-0 transition-all duration-200 shadow-[var(--clay-btn-primary)]">
                                <svg class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. HOW IT WORKS / PROCESS SECTION (4 STEP CLAY FIGURES) -->
    <section class="w-full py-12 sm:py-22 border-b border-[var(--border)] bg-[var(--bg-subtle)]/70 relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-xl space-y-2">
                    <span class="clay-pill-blue text-xs">{{ __('Cara Kerja Sistem') }}</span>
                    <h2 class="font-serif-display text-2xl sm:text-3xl font-medium text-[var(--text-primary)]">{{ __('Alur Terstruktur Weisz') }}</h2>
                    <p class="text-xs sm:text-sm text-[var(--text-secondary)] leading-relaxed">{{ __('Bukan sekadar chat biasa. Setiap sesi terkunci pada konteks spesifikmu agar refleksi tetap fokus.') }}</p>
                </div>
            </div>

            <div id="alurSection" class="relative pt-2 pb-2">
                <div class="hidden md:block absolute top-10 left-[12.5%] right-[12.5%] h-1.5 z-0" aria-hidden="true">
                    <div class="w-full h-full bg-[var(--border)] rounded-full overflow-hidden">
                        <div id="alurProgressBar" class="h-full bg-[var(--sky-600)] dark:bg-[var(--sky-300)] rounded-full transition-all duration-300" style="width: 33.33%;"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
                    <div class="alur-step-item clay-card p-6 flex flex-col items-start lg:items-center lg:text-center group cursor-pointer space-y-3" data-step="1">
                        <div id="alurCircle-1" class="alur-step-circle w-8 h-8 rounded-full bg-[var(--surface-gentle)] text-[var(--text-gentle)] border border-[var(--border-gentle)] flex items-center justify-center text-xs font-bold shrink-0">1</div>
                        <x-clay-3d.process-figure step="1" class="w-16 h-16" />
                        <h3 class="font-semibold text-base text-[var(--text-primary)]">{{ __('Pilih Masalah') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">
                            {{ __('Pilih kategori utama emosi atau relasi, lalu kerucutkan ke subkategori & topik spesifik.') }}
                        </p>
                    </div>

                    <div class="alur-step-item clay-card p-6 flex flex-col items-start lg:items-center lg:text-center group cursor-pointer space-y-3" data-step="2">
                        <div id="alurCircle-2" class="alur-step-circle w-8 h-8 rounded-full bg-[var(--surface-gentle)] text-[var(--text-gentle)] border border-[var(--border-gentle)] flex items-center justify-center text-xs font-bold shrink-0">2</div>
                        <x-clay-3d.process-figure step="2" class="w-16 h-16" />
                        <h3 class="font-semibold text-base text-[var(--text-primary)]">{{ __('Kunci Konteks') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">
                            {{ __('Konfirmasi suasana hati dan topikmu agar obrolan AI tetap fokus dan tidak melebar.') }}
                        </p>
                    </div>

                    <div class="alur-step-item clay-card p-6 flex flex-col items-start lg:items-center lg:text-center group cursor-pointer space-y-3" data-step="3">
                        <div id="alurCircle-3" class="alur-step-circle w-8 h-8 rounded-full bg-[var(--surface-gentle)] text-[var(--text-gentle)] border border-[var(--border-gentle)] flex items-center justify-center text-xs font-bold shrink-0">3</div>
                        <x-clay-3d.process-figure step="3" class="w-16 h-16" />
                        <h3 class="font-semibold text-base text-[var(--text-primary)]">{{ __('AI + Expert System') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">
                            {{ __('AI mendengarkan ceritamu, sementara aturan pakar mengevaluasi faktor pemicu secara objektif.') }}
                        </p>
                    </div>

                    <div class="alur-step-item clay-card p-6 flex flex-col items-start lg:items-center lg:text-center group cursor-pointer space-y-3" data-step="4">
                        <div id="alurCircle-4" class="alur-step-circle w-8 h-8 rounded-full bg-[var(--surface-gentle)] text-[var(--text-gentle)] border border-[var(--border-gentle)] flex items-center justify-center text-xs font-bold shrink-0">4</div>
                        <x-clay-3d.process-figure step="4" class="w-16 h-16" />
                        <h3 class="font-semibold text-base text-[var(--text-primary)]">{{ __('Rangkuman & Rujukan') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">
                            {{ __('Dapatkan rangkuman poin refleksi dan rekomendasi psikolog berlisensi jika diperlukan.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. CATEGORIES SHOWCASE (3D CLAY BOOKS) -->
    @if($categories->isNotEmpty())
    <section class="w-full py-12 sm:py-22 border-b border-[var(--border)] relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5 max-w-2xl">
                    <span class="clay-pill-blue text-xs">{{ __('Eksplorasi Topik') }}</span>
                    <h2 class="font-serif-display text-2xl sm:text-3xl font-medium text-[var(--text-primary)]">{{ __('Kategori Masalah yang Sering Dihadapi') }}</h2>
                    <p class="text-xs sm:text-sm text-[var(--text-secondary)]">{{ __('Arahkan kursor pada kartu untuk melihat topik subkategori secara ringkas.') }}</p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('explore.categories') }}" class="clay-btn-secondary inline-flex items-center gap-2 px-5 py-2.5 text-xs sm:text-sm font-semibold">
                        <p>{{ __('Lihat Selengkapnya') }}</p>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-7">
                @foreach($categories as $category)
                <a href="{{ route('explore.subcategories', $category->slug) }}" class="book clay-book p-5 flex flex-col justify-between group cursor-pointer">
                    <!-- Inside Content: Terbuka saat cover berotasi -85deg pada hover -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2 border-b border-[var(--border-clay)] pb-2.5">
                            <p class="clay-pill-blue text-[11px] font-semibold tracking-wide">
                                {{ __('Subkategori') }}
                            </p>
                            <p class="text-[11px] text-[var(--text-muted)] font-medium">
                                {{ $category->subcategories_count }} {{ __('Topik') }}
                            </p>
                        </div>

                        <ul class="space-y-2 pt-1">
                            @forelse($category->subcategories->take(3) as $sub)
                            <li class="flex items-center gap-2 text-xs text-[var(--text-primary)] font-medium">
                                <div class="w-1.5 h-1.5 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-400)] shrink-0"></div>
                                <p class="truncate">{{ $sub->name }}</p>
                            </li>
                            @empty
                            <li class="text-xs text-[var(--text-muted)] italic">
                                {{ __('Daftar topik segera hadir.') }}
                            </li>
                            @endforelse

                            @if($category->subcategories_count > 3)
                            <li class="text-[11px] text-[var(--text-accent)] font-medium pl-3.5 pt-0.5">
                                + {{ $category->subcategories_count - 3 }} {{ __('subkategori lainnya') }}
                            </li>
                            @endif
                        </ul>
                    </div>

                    <div class="pt-3 border-t border-[var(--border-clay)] flex items-center justify-between text-xs font-semibold text-[var(--sky-700)] dark:text-[var(--sky-400)]">
                        <p>{{ __('Mulai Eksplorasi') }}</p>
                        <svg class="w-4 h-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </div>

                    <!-- 3D Book Cover: Membuka ke kiri saat hover -->
                    <div class="cover clay-book-cover">
                        <!-- Cover Front: Tampak Depan Buku -->
                        <div class="cover-front clay-book-cover-front">
                            <div class="space-y-3.5">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="clay-icon-pill w-10 h-10 rounded-[14px] bg-[var(--surface-clay-blue)] border border-[var(--border-clay)] flex items-center justify-center text-[var(--text-accent)]">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                        </svg>
                                    </div>
                                    <p class="clay-pill-well text-[11px]">
                                        {{ $category->subcategories_count }} {{ __('Subkategori') }}
                                    </p>
                                </div>

                                <div class="space-y-1.5">
                                    <h3 class="font-semibold text-base text-[var(--text-primary)] transition line-clamp-1">
                                        {{ $category->name }}
                                    </h3>
                                    <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed line-clamp-3">
                                        {{ $category->description }}
                                    </p>
                                </div>
                            </div>

                            <div class="pt-3.5 mt-3 border-t border-[var(--border-clay)] flex items-center justify-between text-xs font-semibold text-[var(--text-accent)]">
                                <p class="clay-arrow-cue text-[11px] text-[var(--text-secondary)]">{{ __('Arahkan kursor untuk membuka') }}</p>
                                <svg class="w-4 h-4 text-[var(--text-accent)]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                        </div>

                        <!-- Cover Back: Bagian Dalam Cover Polos Seperti Buku Asli -->
                        <div class="cover-back clay-book-cover-back" aria-hidden="true"></div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="flex justify-center pt-2">
                <a href="{{ route('explore.categories') }}" class="clay-btn-secondary inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold">
                    <p>{{ __('Lihat Selengkapnya (:count Kategori)', ['count' => $totalCategoriesCount ?? $categories->count()]) }}</p>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- 4. FEATURES / SERVICES SECTION (3D GRADIENT ICONS + PULSE STATUS) -->
    <section class="w-full py-16 sm:py-22 border-b border-[var(--border)] bg-[var(--bg-subtle)]/70 relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 relative z-10">
            <div class="max-w-2xl space-y-2">
                <span class="clay-pill-blue text-xs">{{ __('Layanan & Keunggulan') }}</span>
                <h2 class="font-serif-display text-2xl sm:text-3xl font-medium text-[var(--text-primary)]">{{ __('Dirancang untuk Ketenangan & Keamanan Emosional') }}</h2>
                <p class="text-xs sm:text-sm text-[var(--text-secondary)] leading-relaxed">{{ __('Setiap fitur memadukan empati percakapan dengan keamanan psikologis yang terukur.') }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="clay-card group p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <x-clay-3d.feature-icon icon="shield" />
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-[var(--text-primary)]">{{ __('Privasi Penuh') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">{{ __('Bebas bercerita tanpa syarat identitas KTP atau nomor HP.') }}</p>
                    </div>
                </div>

                <div class="clay-card group p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <x-clay-3d.feature-icon icon="brain" />
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-500 animate-pulse" style="animation-delay: 0.3s;"></span>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-[var(--text-primary)]">{{ __('Sistem Pakar') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">{{ __('Evaluasi konteks terstruktur berlandaskan metode psikologis.') }}</p>
                    </div>
                </div>

                <div class="clay-card group p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <x-clay-3d.feature-icon icon="clock" />
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse" style="animation-delay: 0.6s;"></span>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-[var(--text-primary)]">{{ __('Pendengar 24/7') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">{{ __('Selalu tersedia kapan pun kepalamu butuh ruang untuk jeda.') }}</p>
                    </div>
                </div>

                <div class="clay-card group p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <x-clay-3d.feature-icon icon="heart" />
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse" style="animation-delay: 0.9s;"></span>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-[var(--text-primary)]">{{ __('Deteksi Risiko Aman') }}</h3>
                        <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">{{ __('Menghubungkan ke rujukan psikolog atau psikiater berlisensi saat diperlukan.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. WHY US / PROFESSIONALS TEAM SECTION (CLAY GROUP AVATARS) -->
    <section class="w-full py-12 sm:py-22 border-b border-[var(--border-clay)] relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5 w-full">
                    <div class="clay-blue p-6 sm:p-8 flex flex-col items-center justify-center space-y-4">
                        <x-clay-3d.group-avatars class="w-full max-w-[300px]" />
                        <div class="clay-pill text-[11px]">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ __('Terhubung dengan Tenaga Ahli Terverifikasi') }}
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-5 text-left">
                    <div class="space-y-2">
                        <p class="clay-pill-blue text-xs">{{ __('Direktori Terpercaya') }}</p>
                        <h2 class="font-serif-display text-2xl sm:text-3xl font-medium text-[var(--text-primary)] tracking-tight">{{ __('Tersedia :count Data Profesional Berlisensi', ['count' => $professionalsCount]) }}</h2>
                    </div>
                    <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed max-w-xl">
                        {{ __('Weisz tidak menjual konsultasi atau memungut biaya. Kami menyediakan informasi kontak psikolog & psikiater terverifikasi yang dapat kamu hubungi secara mandiri jika sistem pakar mendeteksi kebutuhan dukungan profesional.') }}
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('professionals') }}" class="clay-btn-primary min-h-[44px] px-6 py-2.5 text-sm">
                            {{ __('Rekomendasi Pakar') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. ABOUT SECTION (TWO-CHARACTER 3D EMPATHY DIALOGUE SCENE) -->
    <section class="w-full py-12 sm:py-22 border-b border-[var(--border)] bg-[var(--bg-subtle)]/70 relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                <div class="lg:col-span-7 space-y-6 text-left">
                    <div class="space-y-2">
                        <p class="clay-pill-blue text-xs">{{ __('Tentang Weisz') }}</p>
                        <h2 class="font-serif-display text-2xl sm:text-3xl lg:text-4xl font-medium text-[var(--text-primary)] tracking-tight leading-[1.22]">
                            {{ __('Ruang Aman Tanpa Prasangka, Menemani Setiap Emosi dan Langkahmu') }}
                        </h2>
                    </div>

                    <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed">
                        {{ __('Weisz hadir sebagai sahabat refleksi diri yang menggabungkan kehangatan dialog empati berbasis kecerdasan buatan dengan ketegasan sistem pakar psikologis. Kami percaya bahwa setiap beban pikiran berhak didengar, diurai dengan tenang, dan dipahami tanpa rasa takut akan penghakiman.') }}
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-1">
                        <div class="clay-blue p-4 space-y-1.5" style="border-radius: 22px;">
                            <h3 class="text-sm font-semibold text-[var(--text-accent)]">{{ __('Empati Hangat') }}</h3>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ __('Nada bicara adaptif sesuai suasana hatimu saat ini.') }}</p>
                        </div>
                        <div class="clay-blue p-4 space-y-1.5" style="border-radius: 22px;">
                            <h3 class="text-sm font-semibold text-[var(--text-accent)]">{{ __('Berbasis Aturan') }}</h3>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ __('Menjaga percakapan tetap aman dan terarah.') }}</p>
                        </div>
                        <div class="clay-blue p-4 space-y-1.5" style="border-radius: 22px;">
                            <h3 class="text-sm font-semibold text-[var(--text-accent)]">{{ __('Rangkuman Jelas') }}</h3>
                            <p class="text-xs text-[var(--text-secondary)] leading-relaxed">{{ __('Langkah kecil terukur setelah setiap sesi berakhir.') }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 w-full">
                    <div class="clay-blue p-6 sm:p-8 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-36 h-36 rounded-full bg-white/30 dark:bg-sky-400/10 blur-2xl pointer-events-none" aria-hidden="true"></div>
                        <x-clay-3d.about-dialogue class="w-full max-w-[320px]" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FAQ / HELP SECTION (3D THINKER CHARACTER + CLAY ACCORDION) -->
    <section class="w-full py-12 sm:py-22 border-b border-[var(--border)] relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5 w-full">
                    <div class="clay-blue p-6 sm:p-8 flex flex-col items-center text-center space-y-4">
                        <x-clay-3d.faq-thinker class="w-full max-w-[250px]" />
                        <div class="space-y-1">
                            <span class="clay-pill text-[11px]">{{ __('Pusat Bantuan') }}</span>
                            <h2 class="font-serif-display text-xl sm:text-2xl font-medium text-[var(--text-primary)]">{{ __('Pertanyaan Umum') }}</h2>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-3.5">
                    @php
                        $faqs = [
                            [
                                'q' => __('Apakah percakapan di Weisz bersifat rahasia?'),
                                'a' => __('Ya. Kamu dapat bercerita tanpa menyertakan identitas sensitif seperti KTP atau nomor HP, dan hanya kamu yang dapat mengakses riwayat sesimu.'),
                            ],
                            [
                                'q' => __('Apakah Weisz menggantikan psikolog atau psikiater?'),
                                'a' => __('Tidak. Weisz adalah pendamping refleksi emosi dan sistem pakar terpandu, bukan alat diagnosis medis. Jika terdeteksi beban emosional berat, Weisz menyediakan rujukan profesional berlisensi.'),
                            ],
                            [
                                'q' => __('Mengapa harus memilih kategori dan topik sebelum chat?'),
                                'a' => __('Penguncian konteks membantu AI dan sistem pakar memahami akar masalahmu secara fokus sehingga respon lebih relevan dan tidak melebar.'),
                            ],
                            [
                                'q' => __('Apakah layanan Weisz berbayar?'),
                                'a' => __('Tidak. Ruang refleksi dan direktori rujukan profesional di Weisz dapat digunakan secara gratis tanpa komisi.'),
                            ],
                        ];
                    @endphp

                    @foreach($faqs as $idx => $faq)
                    <div class="clay-card overflow-hidden" style="border-radius: 24px;">
                        <button type="button" onclick="toggleLandingFaq({{ $idx }})" class="w-full text-left px-4 sm:px-5 py-3.5 sm:py-4 flex items-center justify-between gap-3 sm:gap-4 cursor-pointer focus:outline-none">
                            <span class="text-sm sm:text-base font-semibold text-[var(--text-primary)]">{{ $faq['q'] }}</span>
                            <span id="faqChevron_{{ $idx }}" class="w-8 h-8 rounded-full bg-[var(--surface-well)] border border-[var(--border-clay)] flex items-center justify-center text-[var(--text-accent)] shrink-0 transition-transform duration-200 {{ $idx === 0 ? 'rotate-180' : '' }}">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                            </span>
                        </button>
                        <div id="faqBody_{{ $idx }}" class="{{ $idx === 0 ? '' : 'hidden' }} px-4 sm:px-5 pb-4 text-xs sm:text-sm text-[var(--text-secondary)] leading-relaxed border-t border-[var(--border-clay)]/70 pt-3">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 8. FINAL CTA BANNER (OPEN-ARMS 3D CHARACTER + CONFETTI CELEBRATION) -->
    <section class="w-full py-12 sm:py-22 relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="clay-blue p-6 sm:p-10 lg:p-12 relative overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-4 flex justify-center">
                        <x-clay-3d.cta-greeter class="w-full max-w-[210px]" />
                    </div>
                    <div class="lg:col-span-8 space-y-5 text-center lg:text-left">
                        <span class="clay-pill text-xs">{{ __('Mulai Sekarang') }}</span>
                        <h2 class="font-serif-display text-2xl sm:text-3xl lg:text-4xl font-medium text-[var(--text-primary)] leading-tight">
                            {{ __('Siap Mengurai Beban Pikiran dengan Lebih Tenang?') }}
                        </h2>
                        <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            {{ __('Ambil jeda sejenak hari ini. Pilih topik yang sedang mengganjal hatimu dan mulai refleksi terarah bersama Weisz.') }}
                        </p>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3 pt-1">
                            <a href="{{ Auth::check() ? route('chat.quick') : route('register') }}" onclick="launchClayConfetti(event, this.href)" class="clay-btn-primary w-full sm:w-auto px-7 py-3.5 text-sm sm:text-base">
                                {{ __('Mulai Refleksi Sekarang') }}
                            </a>
                            <a href="{{ route('explore.categories') }}" class="clay-btn-secondary w-full sm:w-auto px-6 py-3.5 text-sm sm:text-base">
                                {{ __('Jelajahi Kategori') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const alurBar = document.getElementById('alurProgressBar');
        const alurSteps = document.querySelectorAll('.alur-step-item');
        const alurCircles = document.querySelectorAll('.alur-step-circle');

        if (alurBar && alurSteps.length > 0) {
            const stepPercentages = { '1': '0%', '2': '33.33%', '3': '66.66%', '4': '100%' };
            const setAlurStep = (step) => {
                if (stepPercentages[step] !== undefined) {
                    alurBar.style.width = stepPercentages[step];
                }
                const stepInt = parseInt(step, 10);
                alurCircles.forEach((circle, idx) => {
                    const active = (idx + 1) <= stepInt;
                    circle.classList.toggle('bg-[var(--sky-600)]', active);
                    circle.classList.toggle('text-white', active);
                    circle.classList.toggle('dark:bg-[var(--sky-300)]', active);
                    circle.classList.toggle('dark:text-[#14181d]', active);
                    circle.classList.toggle('bg-[var(--surface-gentle)]', !active);
                    circle.classList.toggle('text-[var(--text-gentle)]', !active);
                });
            };

            alurSteps.forEach(item => {
                item.addEventListener('mouseenter', () => setAlurStep(item.getAttribute('data-step')));
                item.addEventListener('click', () => setAlurStep(item.getAttribute('data-step')));
            });
            setAlurStep('2');
        }

        // Interactive Live Chatbot Demonstration Simulation
        const demoMessagesContainer = document.getElementById('demoChatMessages');
        const demoCategoryBadge = document.getElementById('demoCategoryBadge');
        const demoInputPlaceholder = document.getElementById('demoInputPlaceholder');
        const demoInputText = document.getElementById('demoInputText');
        const demoInputCursor = document.getElementById('demoInputCursor');
        const demoSendBtn = document.getElementById('demoSendBtn');

        if (demoMessagesContainer && demoCategoryBadge) {
            const scenarios = [
                {
                    category: @json(__('Tekanan Akademik')),
                    userMessage: @json(__('Jujur aku kewalahan banget sama skripsi dan ekspektasi keluarga belakangan ini. Pengin istirahat tapi rasa bersalah terus muncul...')),
                    aiResponse: @json(__('Wajar sekali merasa lelah saat menanggung dua beban besar sekaligus. Tarik napas sebentar ya. Pikiranmu yang butuh jeda bukanlah sebuah kegagalan.')),
                    promptTitle: @json(__('Cek pelan-pelan:')),
                    promptBody: @json(__('Apakah rasa sesak ini lebih terasa di pundak atau dadamu saat ini?'))
                },
                {
                    category: @json(__('Kesehatan Mental & Emosional')),
                    userMessage: @json(__('Akhir-akhir ini rasanya gampang banget cemas dan overthinking hal-hal kecil yang belum tentu terjadi...')),
                    aiResponse: @json(__('Kecemasan sering kali bekerja seperti alarm yang terlalu sensitif. Terima kasih sudah menyadari pola ini dan tidak memendamnya sendirian.')),
                    promptTitle: @json(__('Latihan menepi sejenak:')),
                    promptBody: @json(__('Jika pikiran yang berputar itu ditaruh di luar kepalamu sebentar, hal apa yang paling ingin kamu istirahatkan?'))
                },
                {
                    category: @json(__('Relasi & Batasan Diri')),
                    userMessage: @json(__('Aku selalu takut nolak permintaan orang lain karena takut dijauhi, padahal energiku sendiri sudah habis...')),
                    aiResponse: @json(__('Menjaga perasaan orang lain memang mulia, tapi bukan dengan mengorbankan dirimu. Batasan yang sehat justru menjaga hubungan tetap awet.')),
                    promptTitle: @json(__('Refleksi diri:')),
                    promptBody: @json(__('Kapan terakhir kali kamu memilih dirimu sendiri tanpa merasa bersalah?'))
                }
            ];

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (prefersReducedMotion) {
                // Static rendering for accessibility
                const s = scenarios[0];
                demoCategoryBadge.textContent = s.category;
                demoMessagesContainer.innerHTML = `
                    <div class="flex justify-end w-full">
                        <div class="max-w-[86%] rounded-2xl rounded-tr-sm bg-[var(--sky-100)] dark:bg-[var(--surface-gentle)] border border-[var(--sky-200)] dark:border-[var(--border-gentle)] text-[var(--sky-800)] dark:text-[var(--text-primary)] px-4 py-3 text-xs sm:text-[13.5px] leading-relaxed shadow-xs">
                            &ldquo;${s.userMessage}&rdquo;
                        </div>
                    </div>
                    <div class="space-y-3 pl-1">
                        <p class="text-xs sm:text-[14px] leading-relaxed text-[var(--text-primary)]">
                            ${s.aiResponse}
                        </p>
                        <div class="weisz-card-gentle p-3.5 space-y-1">
                            <p class="text-sm font-semibold text-[var(--text-accent)]">
                                ${s.promptTitle}
                            </p>
                            <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">
                                ${s.promptBody}
                            </p>
                        </div>
                    </div>
                `;
                return;
            }

            let scenarioIndex = 0;

            const wait = (ms) => new Promise(resolve => setTimeout(resolve, ms));

            async function typeUserText(text) {
                if (demoInputPlaceholder) demoInputPlaceholder.classList.add('hidden');
                if (demoInputText) {
                    demoInputText.classList.remove('hidden');
                    demoInputText.textContent = '';
                }
                if (demoInputCursor) demoInputCursor.classList.remove('hidden');

                const charDelay = Math.max(14, Math.min(32, Math.floor(1800 / text.length)));

                for (let i = 0; i <= text.length; i++) {
                    if (demoInputText) {
                        demoInputText.textContent = text.slice(0, i);
                    }
                    await wait(charDelay);
                }
            }

            async function runChatLoop() {
                while (true) {
                    const s = scenarios[scenarioIndex];

                    // 1. Setup scenario
                    demoCategoryBadge.textContent = s.category;
                    demoMessagesContainer.innerHTML = '';
                    if (demoInputPlaceholder) demoInputPlaceholder.classList.remove('hidden');
                    if (demoInputText) {
                        demoInputText.classList.add('hidden');
                        demoInputText.textContent = '';
                    }
                    if (demoInputCursor) demoInputCursor.classList.add('hidden');

                    await wait(600);

                    // 2. User starts typing: Show user typing bubble in chat + typing in input bar
                    demoMessagesContainer.innerHTML = `
                        <div id="demoUserTypingBubble" class="flex justify-end w-full animate-demo-message">
                            <div class="rounded-2xl rounded-tr-sm bg-[var(--sky-100)]/70 dark:bg-[var(--surface-gentle)] border border-[var(--sky-200)]/70 dark:border-[var(--border-gentle)] px-3.5 py-2.5 flex items-center gap-2 shadow-xs">
                                <p class="text-[11px] text-[var(--sky-800)] dark:text-[var(--text-secondary)] font-medium">{{ __('Kamu sedang mengetik') }}</p>
                                <div class="flex items-center gap-1">
                                    <div class="w-1.5 h-1.5 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-400)] animate-bounce [animation-delay:-0.3s]"></div>
                                    <div class="w-1.5 h-1.5 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-400)] animate-bounce [animation-delay:-0.15s]"></div>
                                    <div class="w-1.5 h-1.5 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-400)] animate-bounce"></div>
                                </div>
                            </div>
                        </div>
                    `;

                    await typeUserText(s.userMessage);

                    await wait(350);

                    // 3. User sends: Send button animation
                    if (demoSendBtn) {
                        demoSendBtn.classList.add('scale-110', 'ring-2', 'ring-[var(--sky-400)]');
                    }
                    await wait(180);
                    if (demoSendBtn) {
                        demoSendBtn.classList.remove('scale-110', 'ring-2', 'ring-[var(--sky-400)]');
                    }

                    // Reset input bar
                    if (demoInputText) {
                        demoInputText.textContent = '';
                        demoInputText.classList.add('hidden');
                    }
                    if (demoInputCursor) demoInputCursor.classList.add('hidden');
                    if (demoInputPlaceholder) demoInputPlaceholder.classList.remove('hidden');

                    // Replace user typing bubble with user message
                    demoMessagesContainer.innerHTML = `
                        <div class="flex justify-end w-full animate-demo-message">
                            <div class="max-w-[86%] rounded-2xl rounded-tr-sm bg-[var(--sky-100)] dark:bg-[var(--surface-gentle)] border border-[var(--sky-200)] dark:border-[var(--border-gentle)] text-[var(--sky-800)] dark:text-[var(--text-primary)] px-4 py-3 text-xs sm:text-[13.5px] leading-relaxed shadow-xs">
                                &ldquo;${s.userMessage}&rdquo;
                            </div>
                        </div>
                    `;

                    await wait(550);

                    // 4. AI typing indicator
                    const aiTypingHtml = `
                        <div id="demoAiTypingBubble" class="flex items-center gap-2 pl-1 animate-demo-message">
                            <div class="w-7 h-7 rounded-xl bg-[var(--sky-600)] dark:bg-[var(--sky-400)] text-white dark:text-[#121821] flex items-center justify-center font-bold text-xs shadow-xs">W</div>
                            <div class="rounded-2xl rounded-tl-sm bg-[var(--surface-well)] border border-[var(--border-clay)] px-3.5 py-2.5 flex items-center gap-2 shadow-xs">
                                <p class="text-[11px] text-[var(--text-secondary)] font-medium">{{ __('Weisz sedang merespon') }}</p>
                                <div class="flex items-center gap-1">
                                    <div class="w-1.5 h-1.5 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-400)] animate-bounce [animation-delay:-0.3s]"></div>
                                    <div class="w-1.5 h-1.5 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-400)] animate-bounce [animation-delay:-0.15s]"></div>
                                    <div class="w-1.5 h-1.5 rounded-full bg-[var(--sky-600)] dark:bg-[var(--sky-400)] animate-bounce"></div>
                                </div>
                            </div>
                        </div>
                    `;
                    demoMessagesContainer.insertAdjacentHTML('beforeend', aiTypingHtml);

                    await wait(1300);

                    // 5. Replace AI typing with AI response
                    const aiBubble = document.getElementById('demoAiTypingBubble');
                    if (aiBubble) aiBubble.remove();

                    const aiResponseHtml = `
                        <div class="space-y-3 pl-1 animate-demo-message">
                            <p class="text-xs sm:text-[14px] leading-relaxed text-[var(--text-primary)]">
                                ${s.aiResponse}
                            </p>
                            <div class="weisz-card-gentle p-3.5 space-y-1">
                                <p class="text-sm font-semibold text-[var(--text-accent)]">
                                    ${s.promptTitle}
                                </p>
                                <p class="text-xs sm:text-[13px] text-[var(--text-secondary)] leading-relaxed">
                                    ${s.promptBody}
                                </p>
                            </div>
                        </div>
                    `;
                    demoMessagesContainer.insertAdjacentHTML('beforeend', aiResponseHtml);

                    // 6. Pause for visitor to read (5.5s)
                    await wait(5500);

                    // 7. Fade out before next scenario
                    demoMessagesContainer.classList.add('opacity-0');
                    await wait(350);
                    demoMessagesContainer.classList.remove('opacity-0');

                    scenarioIndex = (scenarioIndex + 1) % scenarios.length;
                }
            }

            runChatLoop();
        }
    });

    function toggleLandingFaq(idx) {
        const body = document.getElementById('faqBody_' + idx);
        const chevron = document.getElementById('faqChevron_' + idx);
        if (!body) return;

        const isHidden = body.classList.contains('hidden');
        document.querySelectorAll('[id^="faqBody_"]').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('[id^="faqChevron_"]').forEach(el => el.classList.remove('rotate-180'));

        if (isHidden) {
            body.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
        }
    }

    function launchClayConfetti(event, targetUrl) {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        if (event) event.preventDefault();

        const canvas = document.createElement('canvas');
        canvas.style.cssText = 'position:fixed;inset:0;width:100vw;height:100vh;pointer-events:none;z-index:9999;';
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        document.body.appendChild(canvas);

        const ctx = canvas.getContext('2d');
        const colors = ['#2b74ae', '#8dc5f2', '#fb7185', '#facc15', '#34d399', '#ffffff'];
        const particles = Array.from({ length: 48 }, () => {
            const angle = Math.random() * Math.PI * 2;
            const speed = 4 + Math.random() * 8;
            return {
                x: canvas.width / 2,
                y: canvas.height * 0.65,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 4,
                size: 5 + Math.random() * 6,
                color: colors[Math.floor(Math.random() * colors.length)],
                alpha: 1,
                rotation: Math.random() * Math.PI
            };
        });

        let frame = 0;
        function tick() {
            frame++;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.25;
                p.alpha = Math.max(0, 1 - frame / 32);
                p.rotation += 0.12;
                ctx.save();
                ctx.globalAlpha = p.alpha;
                ctx.translate(p.x, p.y);
                ctx.rotate(p.rotation);
                ctx.fillStyle = p.color;
                ctx.beginPath();
                ctx.roundRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.65, 2);
                ctx.fill();
                ctx.restore();
            });
            if (frame < 32) {
                requestAnimationFrame(tick);
            } else {
                canvas.remove();
            }
        }
        requestAnimationFrame(tick);

        if (targetUrl) {
            setTimeout(() => { window.location.href = targetUrl; }, 380);
        }
    }
</script>
@endpush
