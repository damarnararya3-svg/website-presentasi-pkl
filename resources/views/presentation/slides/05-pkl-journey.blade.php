@php
    $months = config('presentation.months');
    $monthsWithActivities = collect($months)
        ->filter(fn ($month) => ! empty($month['activities']))
        ->values();
    $recordedActivityCount = $monthsWithActivities->sum(fn ($month) => count($month['activities']));
@endphp

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-5-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[62ch] text-body-lg text-body">
            Kegiatan PKL berlangsung selama enam bulan dan dapat ditelusuri per bulan.
        </p>
    </header>

    <div class="mt-10 border-y border-border py-6 lg:mt-12">
        <ul class="timeline-rail" aria-label="Enam bulan pelaksanaan PKL" data-timeline>
            @foreach ($months as $month)
                @php($activityCount = count($month['activities'] ?? []))
                <li>
                    <a
                        class="timeline-node"
                        href="{{ route('presentation.detail.month', ['month' => $month['id']]) }}"
                        data-detail-open
                        data-detail-type="month"
                        data-detail-id="{{ $month['id'] }}"
                        data-timeline-node
                        aria-haspopup="dialog"
                        aria-controls="detail-bulan-{{ $month['id'] }}"
                        aria-label="Buka detail kegiatan bulan {{ $month['label'] }}{{ $activityCount > 0 ? ', ' . $activityCount . ' kegiatan' : ', belum ada data' }}"
                    >
                        <span class="timeline-dot" aria-hidden="true"></span>
                        <span class="timeline-copy">
                            <span class="timeline-month">{{ $month['label'] }}</span>
                            <span class="timeline-status">{{ $activityCount > 0 ? $activityCount . ' kegiatan' : 'Belum ada data' }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[0.8fr_1.2fr] xl:items-start">
        @if ($recordedActivityCount > 0)
            <div>
                <x-presentation.badge variant="success">{{ $recordedActivityCount }} kegiatan tercatat</x-presentation.badge>
                <x-presentation.empty-state
                    title="Pilih bulan untuk melihat kegiatan"
                    icon="calendar"
                    :level="2"
                    class="mt-4 items-start px-0 text-left"
                >
                    Buka bulan pada timeline atau pilih salah satu ringkasan di samping untuk melihat detail kegiatannya.
                </x-presentation.empty-state>
            </div>

            <div class="grid gap-3 sm:grid-cols-3" aria-label="Bulan dengan kegiatan terdokumentasi">
                @foreach ($monthsWithActivities as $month)
                    @php($activityCount = count($month['activities']))
                    <a
                        class="content-card min-h-[168px] justify-between"
                        href="{{ route('presentation.detail.month', ['month' => $month['id']]) }}"
                        data-detail-open
                        data-detail-type="month"
                        data-detail-id="{{ $month['id'] }}"
                        aria-haspopup="dialog"
                        aria-controls="detail-bulan-{{ $month['id'] }}"
                        aria-label="Lihat {{ $activityCount }} kegiatan bulan {{ $month['label'] }}"
                    >
                        <span class="text-overline font-semibold uppercase text-muted-strong">Kegiatan PKL</span>
                        <div>
                            <p class="text-body-sm font-semibold text-heading">{{ $month['label'] }}</p>
                            <p class="mt-1 text-caption text-muted-strong">{{ $activityCount }} kegiatan terdokumentasi</p>
                        </div>
                        <x-presentation.icon name="arrow-right" :size="18" class="text-muted-strong" />
                    </a>
                @endforeach
            </div>
        @else
            <div>
                <x-presentation.badge variant="warning">Belum tersedia</x-presentation.badge>
                <x-presentation.empty-state
                    title="Kegiatan bulan ini belum tersedia"
                    icon="calendar"
                    :level="2"
                    class="mt-4 items-start px-0 text-left"
                >
                    Setiap bulan menyediakan ruang untuk 3–5 kegiatan. Data akan diisi setelah dokumentasi diterima.
                </x-presentation.empty-state>
            </div>

            <div class="grid gap-3 sm:grid-cols-3" aria-label="Slot kegiatan yang belum terisi">
                @for ($slot = 1; $slot <= 3; $slot++)
                    <article class="content-card min-h-[168px] justify-between">
                        <span class="text-overline font-semibold uppercase text-muted-strong">Slot kegiatan {{ str_pad((string) $slot, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <p class="text-body-sm font-semibold text-heading">Belum tersedia</p>
                            <p class="mt-1 text-caption text-muted-strong">Judul, deskripsi, tanggal, dan foto kegiatan belum diisi.</p>
                        </div>
                        <x-presentation.icon name="calendar" :size="18" class="text-muted-strong" />
                    </article>
                @endfor
            </div>
        @endif
    </div>
</div>
