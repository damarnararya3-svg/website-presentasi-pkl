@extends('layouts.app')

@section('title', 'Sistem Visual — ' . config('app.name'))
@section('description', 'Spesimen sistem visual Burgundy–Rose: tipografi, warna, spasial, komponen, shell, dan gerak.')

@php
    $palette = [
        ['name' => 'Deep Burgundy', 'token' => 'burgundy', 'hex' => '#7F1D1D', 'class' => 'bg-burgundy'],
        ['name' => 'Crimson Red', 'token' => 'crimson', 'hex' => '#DC2626', 'class' => 'bg-crimson'],
        ['name' => 'Coral Red', 'token' => 'coral', 'hex' => '#F87171', 'class' => 'bg-coral'],
        ['name' => 'Soft Rose', 'token' => 'soft-rose', 'hex' => '#FCA5A5', 'class' => 'bg-soft-rose'],
        ['name' => 'Blush Pink', 'token' => 'blush', 'hex' => '#FEE2E2', 'class' => 'bg-blush'],
        ['name' => 'Rose White', 'token' => 'rose-white', 'hex' => '#FFF5F5', 'class' => 'bg-rose-white'],
    ];

    $semantic = [
        ['name' => 'Primary', 'token' => 'primary', 'value' => '#7F1D1D', 'use' => 'Aksi utama, judul, indikator aktif'],
        ['name' => 'Accent', 'token' => 'accent', 'value' => '#DC2626', 'use' => 'Penekanan terbatas, error'],
        ['name' => 'Surface', 'token' => 'surface', 'value' => '#FEE2E2', 'use' => 'Tile ikon, track, latar kartu'],
        ['name' => 'Body', 'token' => 'body', 'value' => '#292524', 'use' => 'Teks utama 16px'],
        ['name' => 'Muted Strong', 'token' => 'muted-strong', 'value' => '#57534E', 'use' => 'Teks kecil dan metadata'],
        ['name' => 'Border', 'token' => 'border', 'value' => '#FEE2E2', 'use' => 'Garis kartu dan pemisah'],
    ];

    $typeScale = [
        ['label' => 'Display · Lora 500 · 44–64px', 'class' => 'font-serif text-display', 'sample' => 'Laporan yang dibaca seperti majalah.'],
        ['label' => 'H1 · Lora 500 · 36–48px', 'class' => 'font-serif text-h1', 'sample' => 'Perjalanan Praktik Kerja Lapangan'],
        ['label' => 'H2 · Lora 500 · 28–36px', 'class' => 'font-serif text-h2', 'sample' => 'Profil perusahaan'],
        ['label' => 'H3 · DM Sans 600 · 22–28px', 'class' => 'text-h3', 'sample' => 'Visi dan misi'],
        ['label' => 'Body large · DM Sans 400 · 18px', 'class' => 'text-body-lg', 'sample' => 'Lead paragraph membuka konteks slide tanpa mengambil alih pesan utama.'],
        ['label' => 'Body · DM Sans 400 · 16px', 'class' => 'text-body', 'sample' => 'Teknologi berkembang dan manusia menggunakannya untuk mencari informasi serta membantu pekerjaan.'],
        ['label' => 'Caption · DM Sans 500 · 12px', 'class' => 'text-caption', 'sample' => 'Keterangan gambar dan metadata pendukung.'],
    ];

    $spacing = [
        ['token' => 'space-1', 'value' => 4],
        ['token' => 'space-2', 'value' => 8],
        ['token' => 'space-3', 'value' => 12],
        ['token' => 'space-4', 'value' => 16],
        ['token' => 'space-6', 'value' => 24],
        ['token' => 'space-8', 'value' => 32],
        ['token' => 'space-12', 'value' => 48],
        ['token' => 'space-16', 'value' => 64],
    ];

    $months = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

@section('content')
    <div class="pb-24">
        <header class="sticky top-0 z-10 border-b border-border bg-background/95 backdrop-blur-sm">
            <div class="mx-auto flex w-full max-w-[var(--content-max-width)] items-center justify-between gap-4 px-6 py-4 sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-md bg-surface text-primary" aria-hidden="true">
                        <x-presentation.icon name="presentation" :size="20" />
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-body-sm font-semibold text-heading">Presentasi Laporan PKL</p>
                        <p class="text-caption text-muted-strong">Spesimen sistem visual — Fase 2</p>
                    </div>
                </div>
                <x-presentation.badge variant="outline">Pratinjau</x-presentation.badge>
            </div>
        </header>

        <main id="main-content" tabindex="-1" class="mx-auto w-full max-w-[var(--content-max-width)] px-6 sm:px-8">
            <section class="pt-16 lg:pt-24" aria-labelledby="intro-heading">
                <div class="max-w-[70ch]" data-reveal>
                    <x-presentation.overline>Sistem Visual — Fase 2</x-presentation.overline>
                    <h1 id="intro-heading" class="mt-4 font-serif text-display">
                        Burgundy–Rose, dibaca seperti majalah.
                    </h1>
                    <p class="mt-6 text-body-lg text-body">
                        Tipografi editorial, warna hangat yang disiplin, dan ritme spasial 4/8px diterapkan
                        sebagai sistem—bukan kumpulan halaman. Halaman ini adalah spesimen kerja, bukan
                        presentasi final.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-2">
                        <x-presentation.badge variant="neutral">Tailwind CSS v4</x-presentation.badge>
                        <x-presentation.badge variant="outline">DM Sans + Lora</x-presentation.badge>
                        <x-presentation.badge variant="outline">WCAG 2.2 AA</x-presentation.badge>
                        <x-presentation.badge variant="outline">Target sentuh 44px</x-presentation.badge>
                    </div>
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-border pt-6" data-reveal>
                    <span class="text-caption font-medium text-muted-strong">Isi halaman</span>
                    <a class="text-body-sm font-semibold text-primary underline-offset-4 hover:underline" href="#warna">Warna</a>
                    <a class="text-body-sm font-semibold text-primary underline-offset-4 hover:underline" href="#tipografi">Tipografi</a>
                    <a class="text-body-sm font-semibold text-primary underline-offset-4 hover:underline" href="#spasial">Spasial</a>
                    <a class="text-body-sm font-semibold text-primary underline-offset-4 hover:underline" href="#komponen">Komponen</a>
                    <a class="text-body-sm font-semibold text-primary underline-offset-4 hover:underline" href="#shell">Shell</a>
                    <a class="text-body-sm font-semibold text-primary underline-offset-4 hover:underline" href="#gerak">Gerak</a>
                </div>
            </section>

            <section id="warna" class="mt-20 scroll-mt-24" aria-labelledby="warna-heading" data-reveal>
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-presentation.overline>01 — Warna</x-presentation.overline>
                        <h2 id="warna-heading" class="mt-2 text-h2">Palet dan peran warna</h2>
                    </div>
                    <hr class="editorial-rule">
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($palette as $color)
                        <article class="overflow-hidden rounded-lg border border-border bg-surface-raised shadow-sm">
                            <div class="h-20 {{ $color['class'] }}"></div>
                            <div class="p-4">
                                <h3 class="text-h4">{{ $color['name'] }}</h3>
                                <p class="mt-1 text-caption text-muted-strong">{{ $color['hex'] }} · --color-{{ $color['token'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6 overflow-hidden rounded-lg border border-border bg-surface-raised">
                    <div class="border-b border-border bg-surface-soft px-5 py-3">
                        <h3 class="text-body-sm font-semibold text-heading">Token semantik</h3>
                    </div>
                    <dl class="divide-y divide-border">
                        @foreach ($semantic as $token)
                            <div class="grid gap-2 px-5 py-3 sm:grid-cols-[10rem_7rem_1fr] sm:items-center">
                                <dt class="flex items-center gap-2 text-body-sm font-medium">
                                    <span class="size-3 shrink-0 rounded-full border border-border" style="background-color: {{ $token['value'] }}"></span>
                                    {{ $token['name'] }}
                                </dt>
                                <dd class="text-caption text-muted-strong">{{ $token['value'] }}</dd>
                                <dd class="text-body-sm text-muted-strong">{{ $token['use'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </section>

            <section id="tipografi" class="mt-20 scroll-mt-24" aria-labelledby="tipografi-heading" data-reveal>
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-presentation.overline>02 — Tipografi</x-presentation.overline>
                        <h2 id="tipografi-heading" class="mt-2 text-h2">Lora membawa suara, DM Sans menjaga jelas</h2>
                    </div>
                    <hr class="editorial-rule">
                </div>

                <div class="mt-8 overflow-hidden rounded-lg border border-border bg-surface-raised">
                    @foreach ($typeScale as $type)
                        <div class="grid gap-3 border-b border-border px-5 py-6 last:border-b-0 sm:grid-cols-[11rem_1fr] sm:items-baseline lg:px-6">
                            <span class="text-caption font-semibold uppercase tracking-[0.12em] text-muted-strong">{{ $type['label'] }}</span>
                            <p class="{{ $type['class'] }} max-w-[70ch]">{{ $type['sample'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg border border-border bg-surface-soft p-5">
                        <h3 class="text-h4">Aturan editorial</h3>
                        <ul class="mt-3 space-y-2 text-body-sm text-muted-strong">
                            <li>Rata kiri sebagai default; center hanya untuk cover, closing, dan empty state.</li>
                            <li>Body minimum 16px; caption 12px hanya untuk metadata.</li>
                            <li>Maksimal dua berat dalam satu blok teks.</li>
                            <li>Overline uppercase dengan tracking 0.12em, digunakan selektif.</li>
                        </ul>
                    </div>
                    <div class="rounded-lg border border-border bg-surface-soft p-5">
                        <h3 class="text-h4">Kontras teks</h3>
                        <ul class="mt-3 space-y-2 text-body-sm text-muted-strong">
                            <li><span class="font-semibold text-body">Muted</span> hanya untuk teks besar; teks kecil memakai Muted Strong.</li>
                            <li>Coral dan Soft Rose dekoratif—bukan teks fungsional.</li>
                            <li>Status tidak boleh disampaikan lewat warna saja.</li>
                            <li>Fokus selalu terlihat dengan ring Burgundy 2px offset 2px.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="spasial" class="mt-20 scroll-mt-24" aria-labelledby="spasial-heading" data-reveal>
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-presentation.overline>03 — Spasial</x-presentation.overline>
                        <h2 id="spasial-heading" class="mt-2 text-h2">Ritme 4/8px dan grid editorial</h2>
                    </div>
                    <hr class="editorial-rule">
                </div>

                <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_1fr]">
                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Skala spacing</h3>
                        <div class="mt-4 space-y-2">
                            @foreach ($spacing as $space)
                                <div class="grid grid-cols-[5.5rem_1fr_2.5rem] items-center gap-3">
                                    <span class="text-caption text-muted-strong">{{ $space['token'] }}</span>
                                    <span class="h-2 rounded-full bg-soft-rose" style="width: {{ $space['value'] }}px"></span>
                                    <span class="text-right text-caption tabular-nums text-muted-strong">{{ $space['value'] }}px</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Split asimetris 7/5</h3>
                        <p class="mt-2 text-body-sm text-muted-strong">Grid 12 kolom pada desktop, 8 pada tablet, 4 pada mobile.</p>
                        <div class="editorial-grid mt-5" aria-hidden="true">
                            <div class="col-span-4 h-16 rounded-md bg-surface lg:col-span-7"></div>
                            <div class="col-span-4 h-16 rounded-md bg-blush lg:col-span-5"></div>
                        </div>
                        <div class="editorial-grid mt-3" aria-hidden="true">
                            @for ($i = 1; $i <= 12; $i++)
                                <div class="h-2 rounded-full bg-soft-rose/60"></div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-2">
                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Radius</h3>
                        <div class="mt-4 flex flex-wrap items-end gap-4">
                            <div class="text-center">
                                <div class="size-16 rounded-xs border border-border-strong bg-surface"></div>
                                <p class="mt-2 text-caption text-muted-strong">xs · 4px</p>
                            </div>
                            <div class="text-center">
                                <div class="size-16 rounded-md border border-border-strong bg-surface"></div>
                                <p class="mt-2 text-caption text-muted-strong">md · 10px</p>
                            </div>
                            <div class="text-center">
                                <div class="size-16 rounded-lg border border-border-strong bg-surface"></div>
                                <p class="mt-2 text-caption text-muted-strong">lg · 16px</p>
                            </div>
                            <div class="text-center">
                                <div class="size-16 rounded-xl border border-border-strong bg-surface"></div>
                                <p class="mt-2 text-caption text-muted-strong">xl · 24px</p>
                            </div>
                            <div class="text-center">
                                <div class="size-16 rounded-full border border-border-strong bg-surface"></div>
                                <p class="mt-2 text-caption text-muted-strong">full</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Elevasi</h3>
                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <div class="rounded-md border border-border bg-rose-white p-3 shadow-sm">
                                <p class="text-caption text-muted-strong">shadow-sm</p>
                            </div>
                            <div class="rounded-md border border-border bg-rose-white p-3 shadow-md">
                                <p class="text-caption text-muted-strong">shadow-md</p>
                            </div>
                            <div class="rounded-md border border-border bg-rose-white p-3 shadow-lg">
                                <p class="text-caption text-muted-strong">shadow-lg</p>
                            </div>
                            <div class="rounded-md border border-border bg-rose-white p-3 shadow-ambient">
                                <p class="text-caption text-muted-strong">shadow-ambient</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 rounded-lg border border-border bg-surface-raised p-5">
                    <h3 class="text-h4">Breakpoint dan perilaku shell</h3>
                    <dl class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-md border border-border bg-surface-soft p-4">
                            <dt class="text-body-sm font-semibold text-heading">Mobile <span class="text-caption font-normal text-muted-strong">&lt; 640px</span></dt>
                            <dd class="mt-1 text-caption text-muted-strong">4 kolom · drawer · padding slide 24px</dd>
                        </div>
                        <div class="rounded-md border border-border bg-surface-soft p-4">
                            <dt class="text-body-sm font-semibold text-heading">Tablet <span class="text-caption font-normal text-muted-strong">768–1023px</span></dt>
                            <dd class="mt-1 text-caption text-muted-strong">8 kolom · drawer · padding slide 40px</dd>
                        </div>
                        <div class="rounded-md border border-border bg-surface-soft p-4">
                            <dt class="text-body-sm font-semibold text-heading">Laptop <span class="text-caption font-normal text-muted-strong">1024–1279px</span></dt>
                            <dd class="mt-1 text-caption text-muted-strong">12 kolom · sidebar 248px · padding 48px</dd>
                        </div>
                        <div class="rounded-md border border-border bg-surface-soft p-4">
                            <dt class="text-body-sm font-semibold text-heading">Desktop <span class="text-caption font-normal text-muted-strong">&ge; 1280px</span></dt>
                            <dd class="mt-1 text-caption text-muted-strong">12 kolom · sidebar 272px · padding 64px</dd>
                        </div>
                    </dl>
                </div>
            </section>
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-presentation.overline>04 — Komponen</x-presentation.overline>
                        <h2 id="komponen-heading" class="mt-2 text-h2">Fondasi interaksi dan konten</h2>
                    </div>
                    <hr class="editorial-rule">
                </div>

                <p class="mt-4 max-w-[70ch] text-body-sm text-muted-strong">
                    Kontrol di bawah adalah demonstrasi visual. Aksi presentasi yang sebenarnya dibangun
                    pada Fase 3.
                </p>

                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Tombol</h3>
                        <p class="mt-2 text-body-sm text-muted-strong">Tinggi 44px, radius 10px, focus ring ganda.</p>
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <button type="button" class="btn btn-primary">
                                Aksi utama
                                <x-presentation.icon name="arrow-right" :size="16" />
                            </button>
                            <button type="button" class="btn btn-secondary">Aksi sekunder</button>
                            <button type="button" class="btn btn-ghost btn-icon" aria-label="Aksi ikon contoh">
                                <x-presentation.icon name="chevron-left" :size="20" />
                            </button>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <button type="button" class="btn btn-primary" disabled>Aksi nonaktif</button>
                            <button type="button" class="btn btn-secondary" disabled>Aksi nonaktif</button>
                        </div>
                    </div>

                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Label dan status</h3>
                        <p class="mt-2 text-body-sm text-muted-strong">Status selalu disertai teks, bukan warna saja.</p>
                        <div class="mt-5 flex flex-wrap gap-2">
                            <x-presentation.badge>Netral</x-presentation.badge>
                            <x-presentation.badge variant="accent">Error</x-presentation.badge>
                            <x-presentation.badge variant="success">Berhasil</x-presentation.badge>
                            <x-presentation.badge variant="warning">Perhatian</x-presentation.badge>
                            <x-presentation.badge variant="info">Informasi</x-presentation.badge>
                            <x-presentation.badge variant="outline">Outline</x-presentation.badge>
                        </div>
                        <div class="mt-5 rounded-md border border-border bg-surface-soft p-4">
                            <x-presentation.overline>Label editorial</x-presentation.overline>
                            <p class="mt-2 text-body-sm text-muted-strong">Overline memakai Burgundy, uppercase, dan tracking 0.12em.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="text-h4">CTA profil perusahaan</h3>
                    <p class="mt-2 max-w-[70ch] text-body-sm text-muted-strong">
                        Empat pintu masuk detail. Pada Fase 3 kartu menjadi tombol dengan <span class="font-semibold text-body">aria-expanded</span>
                        dan fokus yang kembali ke pemicu.
                    </p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @php
                            $ctas = [
                                ['icon' => 'target', 'title' => 'Visi dan Misi', 'summary' => 'Visi, misi, dan arah perusahaan.'],
                                ['icon' => 'palette', 'title' => 'Logo dan Filosofi', 'summary' => 'Makna bentuk dan warna logo.'],
                                ['icon' => 'users', 'title' => 'Struktur Organisasi', 'summary' => 'Sepuluh peran dalam organisasi.'],
                                ['icon' => 'layout-grid', 'title' => 'Produk', 'summary' => 'Produk dan jenis layanan.'],
                            ];
                        @endphp

                        @foreach ($ctas as $cta)
                            <article class="cta-card">
                                <span class="cta-card__icon" aria-hidden="true">
                                    <x-presentation.icon :name="$cta['icon']" :size="20" />
                                </span>
                                <h4 class="cta-card__title">{{ $cta['title'] }}</h4>
                                <p class="cta-card__summary">{{ $cta['summary'] }}</p>
                                <span class="cta-card__footer">
                                    Lihat detail
                                    <x-presentation.icon name="arrow-right" :size="16" />
                                </span>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Kutipan editorial</h3>
                        <div class="mt-5">
                            <x-presentation.quote-block source="Visi PT. Indo Apps Solusindo">
                                Mendekatkan dunia aplikasi dan literasi digital ke berbagai perusahaan dan
                                lembaga pemerintahan.
                            </x-presentation.quote-block>
                        </div>
                    </div>

                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Header slide</h3>
                        <div class="mt-5 rounded-md border border-border bg-surface-soft p-5">
                            <x-presentation.slide-header
                                overline="Contoh region"
                                title="Judul slide memakai Lora"
                                lead="Lead satu sampai dua baris menjelaskan pesan utama slide."
                                :level="2"
                            />
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-lg border border-border bg-surface-raised p-5">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <h3 class="text-h4">Timeline enam bulan</h3>
                            <p class="mt-2 text-body-sm text-muted-strong">Vertikal di bawah 768px; setiap bulan tanpa data menampilkan empty state.</p>
                        </div>
                        <x-presentation.badge variant="outline">Status data belum tersedia</x-presentation.badge>
                    </div>

                    <ol class="timeline-rail mt-6" aria-label="Timeline kegiatan PKL">
                        @foreach ($months as $index => $month)
                            <li class="min-w-0">
                                <div class="timeline-node" @if ($index === 0) aria-current="true" @endif>
                                    <span class="timeline-dot" aria-hidden="true"></span>
                                    <span class="timeline-copy">
                                        <span class="timeline-month">{{ $month }}</span>
                                        <span class="timeline-status">Belum tersedia</span>
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-3 text-caption text-muted-strong">
                        State aktif pada Juli hanya demonstrasi visual, bukan klaim ketersediaan kegiatan.
                    </p>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Placeholder aset</h3>
                        <p class="mt-2 text-body-sm text-muted-strong">Rasio mengikuti aset final; tidak memakai foto stok.</p>
                        <x-presentation.asset-placeholder
                            class="mt-4"
                            asset="A01"
                            dimensions="1600 × 900 px"
                            ratio="16 / 10"
                        />
                    </div>

                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Empty state</h3>
                        <p class="mt-2 text-body-sm text-muted-strong">Menyatakan data belum tersedia tanpa mengarang isi.</p>
                        <x-presentation.empty-state class="mt-2" title="Belum ada kegiatan">
                            Data kegiatan bulan ini belum tersedia.
                        </x-presentation.empty-state>
                    </div>

                    <div class="rounded-lg border border-border bg-surface-raised p-5 md:col-span-2 xl:col-span-1">
                        <h3 class="text-h4">Progress</h3>
                        <p class="mt-2 text-body-sm text-muted-strong">Tanpa bounce; nilai selalu terbaca sebagai teks.</p>
                        <x-presentation.progress class="mt-5" :value="4" :max="12" label="Progres presentasi" />
                        <x-presentation.progress class="mt-5" :value="12" :max="12" label="Semua slide" />
                    </div>
                </div>

                <div class="mt-6 rounded-lg border border-border bg-surface-raised p-5">
                    <h3 class="text-h4">Ikon garis</h3>
                    <p class="mt-2 text-body-sm text-muted-strong">Satu keluarga, stroke 1.75px, warna mengikuti <span class="font-semibold text-body">currentColor</span>.</p>
                    <div class="mt-5 grid grid-cols-3 gap-3 sm:grid-cols-6 lg:grid-cols-8">
                        @php
                            $icons = [
                                ['name' => 'presentation', 'label' => 'Presentasi'],
                                ['name' => 'layout-grid', 'label' => 'Profil'],
                                ['name' => 'calendar', 'label' => 'Timeline'],
                                ['name' => 'monitor', 'label' => 'Website'],
                                ['name' => 'code', 'label' => 'Laravel'],
                                ['name' => 'wrench', 'label' => 'Tools'],
                                ['name' => 'lightbulb', 'label' => 'Pembelajaran'],
                                ['name' => 'message-circle', 'label' => 'Diskusi'],
                            ];
                        @endphp

                        @foreach ($icons as $icon)
                            <div class="flex flex-col items-center gap-2 rounded-md border border-border bg-surface-soft px-2 py-3 text-center">
                                <span class="text-primary">
                                    <x-presentation.icon :name="$icon['name']" :size="20" />
                                </span>
                                <span class="text-caption text-muted-strong">{{ $icon['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="shell" class="mt-20 scroll-mt-24" aria-labelledby="shell-heading" data-reveal>
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-presentation.overline>05 — Shell</x-presentation.overline>
                        <h2 id="shell-heading" class="mt-2 text-h2">Kerangka presentasi</h2>
                    </div>
                    <hr class="editorial-rule">
                </div>

                <p class="mt-4 max-w-[70ch] text-body-sm text-muted-strong">
                    Pratinjau statis: sidebar thumbnail, canvas 16:10, folio, dan toolbar melayang. Struktur
                    interaktif serta drawer mobile dibangun pada Fase 3.
                </p>

                <div class="mt-6">
                    <div class="shell-preview" aria-hidden="true">
                        <div class="shell-preview__sidebar">
                            <div class="flex items-center justify-between gap-2">
                                <span class="shell-line w-20"></span>
                                <span class="shell-dot size-7"></span>
                            </div>

                            <div class="shell-thumb shell-thumb--active">
                                <span class="shell-thumb__preview">
                                    <span class="shell-line shell-line--dark w-3/4"></span>
                                    <span class="shell-line w-1/2"></span>
                                    <span class="shell-line mt-2 h-8 w-full"></span>
                                </span>
                                <span class="flex items-center gap-2">
                                    <span class="shell-line w-4"></span>
                                    <span class="shell-line w-16"></span>
                                </span>
                            </div>

                            <div class="shell-thumb">
                                <span class="shell-thumb__preview">
                                    <span class="shell-line shell-line--dark w-2/3"></span>
                                    <span class="shell-line w-1/3"></span>
                                    <span class="shell-line mt-1 h-10 w-full"></span>
                                </span>
                                <span class="flex items-center gap-2">
                                    <span class="shell-line w-4"></span>
                                    <span class="shell-line w-20"></span>
                                </span>
                            </div>

                            <div class="shell-thumb">
                                <span class="shell-thumb__preview">
                                    <span class="shell-line shell-line--dark w-1/2"></span>
                                    <span class="shell-line w-3/4"></span>
                                    <span class="shell-line mt-2 h-7 w-full"></span>
                                </span>
                                <span class="flex items-center gap-2">
                                    <span class="shell-line w-4"></span>
                                    <span class="shell-line w-14"></span>
                                </span>
                            </div>
                        </div>

                        <div class="shell-preview__canvas">
                            <span class="shell-line shell-line--dark w-24"></span>
                            <span class="shell-line shell-line--dark h-8 w-3/4 rounded-md"></span>
                            <span class="shell-line w-2/3"></span>
                            <span class="shell-line w-1/2"></span>

                            <div class="mt-2 grid flex-1 grid-cols-2 gap-3">
                                <span class="shell-block"></span>
                                <span class="shell-block"></span>
                                <span class="shell-block"></span>
                                <span class="shell-block"></span>
                            </div>

                            <div class="flex justify-end">
                                <span class="shell-line w-16"></span>
                            </div>

                            <div class="shell-preview__toolbar">
                                <span class="shell-dot shell-dot--icon">
                                    <x-presentation.icon name="chevron-left" :size="14" />
                                </span>
                                <span class="shell-dot shell-dot--icon">
                                    <x-presentation.icon name="chevron-right" :size="14" />
                                </span>
                                <span class="shell-line mx-1 w-10"></span>
                                <span class="shell-dot shell-dot--icon">
                                    <x-presentation.icon name="menu" :size="14" />
                                </span>
                                <span class="shell-dot shell-dot--icon">
                                    <x-presentation.icon name="maximize" :size="14" />
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-3 text-caption text-muted-strong">
                        <span class="inline-flex items-center gap-1">
                            <x-presentation.icon name="check" :size="14" class="text-success-strong" />
                            Sidebar 272px desktop, 248px laptop
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <x-presentation.icon name="check" :size="14" class="text-success-strong" />
                            Toolbar 64px desktop, 56px mobile
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <x-presentation.icon name="check" :size="14" class="text-success-strong" />
                            Canvas maksimal 1440px
                        </span>
                    </div>
                </div>
            </section>

            <section id="gerak" class="mt-20 scroll-mt-24" aria-labelledby="gerak-heading" data-reveal>
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-presentation.overline>06 — Gerak</x-presentation.overline>
                        <h2 id="gerak-heading" class="mt-2 text-h2">Gerak yang membantu orientasi</h2>
                    </div>
                    <hr class="editorial-rule">
                </div>

                <div class="mt-8 grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
                    <div class="rounded-lg border border-border bg-surface-raised p-5">
                        <h3 class="text-h4">Token durasi</h3>
                        <dl class="mt-4 space-y-3 text-body-sm">
                            <div class="flex items-baseline justify-between gap-4 border-b border-border pb-2">
                                <dt class="font-medium">Fast</dt>
                                <dd class="text-caption text-muted-strong">120ms · fokus, press, tooltip</dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-4 border-b border-border pb-2">
                                <dt class="font-medium">Normal</dt>
                                <dd class="text-caption text-muted-strong">200ms · hover, warna, backdrop</dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-4 border-b border-border pb-2">
                                <dt class="font-medium">Slow</dt>
                                <dd class="text-caption text-muted-strong">320ms · slide, panel, drawer</dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-4">
                                <dt class="font-medium">Editorial</dt>
                                <dd class="text-caption text-muted-strong">480ms · reveal cover, stagger</dd>
                            </div>
                        </dl>

                        <button type="button" class="btn btn-secondary mt-5" data-reveal-replay="#motion-demo">
                            <x-presentation.icon name="chevron-right" :size="16" />
                            Putar ulang reveal
                        </button>
                        <p class="mt-2 text-caption text-muted-strong">Reduced motion menampilkan semua item secara instan.</p>
                    </div>

                    <div id="motion-demo" class="grid gap-4 sm:grid-cols-3">
                        @foreach ([1, 2, 3] as $item)
                            <div class="flex flex-col gap-2 rounded-lg border border-border bg-surface-raised p-5 shadow-sm" data-reveal>
                                <span class="inline-flex size-9 items-center justify-center rounded-md bg-surface text-primary" aria-hidden="true">
                                    <x-presentation.icon name="check" :size="18" />
                                </span>
                                <p class="text-body-sm font-semibold text-heading">Item {{ $item }}</p>
                                <p class="text-caption text-muted-strong">Opacity + translasi 12px, stagger 40ms.</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 rounded-lg border border-border bg-surface-soft p-5">
                    <h3 class="text-h4">Batasan</h3>
                    <ul class="mt-3 grid gap-2 text-body-sm text-muted-strong sm:grid-cols-2">
                        <li>Hanya menganimasikan <span class="font-semibold text-body">transform</span> dan <span class="font-semibold text-body">opacity</span>.</li>
                        <li>Tidak ada 3D flip, zoom besar, parallax, atau auto-advance.</li>
                        <li>Stagger maksimal enam item, total di bawah 480ms.</li>
                        <li>Fokus, overlay, dan perubahan state tetap terjadi saat reduced motion.</li>
                    </ul>
                </div>

                <div class="mt-8 rounded-lg border border-border bg-surface-raised p-5">
                    <h3 class="text-h4">Catatan implementasi</h3>
                    <p class="mt-2 max-w-[70ch] text-body-sm text-muted-strong">
                        Fase 2 menyelesaikan token, tipografi, komponen dasar, efek, shell visual, dan sistem
                        reveal. Seluruh kontrol presentasi masih berupa demonstrasi; 12 slide, sidebar
                        fungsional, toolbar, dan overlay dibangun pada Fase 3 dengan konten yang tersedia.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <x-presentation.badge variant="success">Fondasi visual siap</x-presentation.badge>
                        <x-presentation.badge variant="warning">Aset A01–A12 pending</x-presentation.badge>
                        <x-presentation.badge variant="warning">Konten C01–C27 pending</x-presentation.badge>
                    </div>
                </div>

                <p class="mt-8 border-t border-border pt-6 text-caption text-muted-strong">
                    Spesimen sistem visual. <span class="font-medium text-body">PLAN.md</span> dan
                    <span class="font-medium text-body">DESIGN_SYSTEM.md</span> tidak diubah.
                </p>
            </section>
        </main>
    </div>
@endsection
