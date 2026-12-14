@php($logo = app(\App\Support\PresentationAssets::class)->resolve('A01'))

<div class="slide-body flex flex-1 flex-col">
    <div class="cover-layout">
        <div class="cover-copy">
            <div class="mb-6 flex items-center gap-4 lg:hidden">
                @if ($logo)
                    <span class="cover-logo-chip cover-logo-chip--filled">
                        <img
                            src="{{ $logo['url'] }}"
                            alt="{{ $logo['alt'] }}"
                            @if ($logo['width']) width="{{ $logo['width'] }}" @endif
                            @if ($logo['height']) height="{{ $logo['height'] }}" @endif
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                        >
                    </span>
                @else
                    <span class="cover-logo-chip" role="img" aria-label="Logo sekolah belum tersedia">
                        <x-presentation.icon name="image" :size="22" />
                    </span>
                @endif

                <p class="max-w-[24ch] text-caption text-muted-strong">
                    @if ($logo)
                        Logo resmi sekolah.
                    @else
                        Area logo sekolah menunggu aset resmi.
                    @endif
                </p>
            </div>

            <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>

            <h1 id="slide-1-title" class="mt-4 font-serif text-display">
                {{ $slide['title'] }}
            </h1>

            <p class="mt-6 max-w-[52ch] text-body-lg text-body">
                Laporan Praktik Kerja Lapangan di {{ $identity['company'] }}, {{ $identity['school'] }}.
            </p>

            <div class="identity-block">
                <p class="text-overline font-semibold uppercase text-muted-strong">Disusun oleh</p>
                <p class="mt-2 font-serif text-h2">{{ $identity['presenter'] }}</p>

                <dl class="mt-5 grid gap-x-8 gap-y-3 border-t border-border pt-5 sm:grid-cols-3">
                    <div>
                        <dt class="text-caption text-muted-strong">NIS</dt>
                        <dd class="mt-1 text-body-sm font-semibold text-heading">{{ $identity['nis'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-caption text-muted-strong">Sekolah</dt>
                        <dd class="mt-1 text-body-sm font-semibold text-heading">{{ $identity['school'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-caption text-muted-strong">Perusahaan</dt>
                        <dd class="mt-1 text-body-sm font-semibold text-heading">{{ $identity['company'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a
                    href="{{ route('presentation.show', ['slide' => 2]) }}"
                    class="btn btn-primary"
                    data-slide-target="2"
                >
                    Mulai Presentasi
                    <x-presentation.icon name="arrow-right" :size="18" />
                </a>

                <p class="max-w-[38ch] text-caption text-muted-strong">
                </p>
            </div>
        </div>

        <aside class="cover-aside" aria-label="Identitas pendukung presentasi">
            <div class="cover-logo-frame hidden lg:block">
                <x-presentation.asset
                    class="cover-logo"
                    asset="A01"
                    label="Logo sekolah belum tersedia"
                    dimensions="1:1 · min. 512×512 px"
                    ratio="1 / 1"
                    :lightbox="false"
                    :priority="true"
                />
            </div>

            <div class="cover-period">
                <x-presentation.overline>Periode PKL</x-presentation.overline>
                <p class="mt-2 font-serif text-h3 text-heading">{{ $identity['period'] }}</p>
                <p class="mt-2 text-body-sm text-muted-strong">Enam bulan pelaksanaan Praktik Kerja Lapangan.</p>
            </div>
        </aside>
    </div>
</div>
