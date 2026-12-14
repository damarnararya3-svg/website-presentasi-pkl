@php
    $month = collect(config('presentation.months'))->firstWhere('id', $monthId);
    $activities = $month['activities'] ?? [];
    $hasActivities = count($activities) > 0;
    $slotCount = max(3, min(5, (int) ($month['capacity'] ?? 5)));
@endphp

<div class="detail-month">
    <div class="detail-month__status">
        @if ($hasActivities)
            <x-presentation.badge variant="success">{{ count($activities) }} kegiatan tercatat</x-presentation.badge>
            <p class="text-body-sm text-muted-strong">
                Berikut kegiatan PKL yang terdokumentasi untuk bulan {{ $month['label'] }}.
            </p>
        @else
            <x-presentation.badge variant="warning">Data belum tersedia</x-presentation.badge>
            <p class="text-body-sm text-muted-strong">
                Belum ada kegiatan yang terdokumentasi untuk bulan {{ $month['label'] }}. Data tidak diisi dengan asumsi.
            </p>
        @endif
    </div>

    @unless ($hasActivities)
        <x-presentation.empty-state
            title="Kegiatan bulan ini belum tersedia"
            icon="calendar"
            :level="2"
            class="mt-6 items-start px-0 text-left"
        >
            Setiap bulan menyediakan ruang untuk 3–5 kegiatan. Slot di bawah dapat diisi setelah dokumentasi diterima.
        </x-presentation.empty-state>
    @endunless

    <ul class="detail-activity-grid mt-6" aria-label="Kegiatan bulan {{ $month['label'] }}">
        @if ($hasActivities)
            @foreach ($activities as $activity)
                <li class="detail-activity detail-activity--filled">
                    <span class="text-overline font-semibold uppercase text-muted-strong">
                        Kegiatan {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    @if (! empty($activity['date']))
                        <p class="mt-2 text-caption text-muted-strong">{{ $activity['date'] }}</p>
                    @endif

                    <h3 class="mt-3 text-body-sm font-semibold text-heading">{{ $activity['title'] }}</h3>
                    <p class="mt-1 text-caption text-muted-strong">{{ $activity['description'] }}</p>

                    @if (! empty($activity['asset']))
                        <div class="mt-4">
                            <x-presentation.asset
                                :asset="$activity['asset']"
                                :index="$loop->iteration"
                                :month="$month['id']"
                                :alt="$activity['title']"
                                :caption="$activity['title'] . ' — ' . $month['label']"
                                ratio="4 / 3"
                                group="kegiatan-{{ $month['id'] }}"
                            />
                        </div>
                    @endif
                </li>
            @endforeach
        @else
            @for ($slot = 1; $slot <= $slotCount; $slot++)
                <li class="detail-activity detail-activity--empty">
                    <span class="text-overline font-semibold uppercase text-muted-strong">
                        Slot kegiatan {{ str_pad((string) $slot, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <p class="mt-3 text-body-sm font-semibold text-heading">Belum tersedia</p>
                    <p class="mt-1 text-caption text-muted-strong">
                        Judul, deskripsi, tanggal, dan foto kegiatan belum diisi.
                    </p>
                </li>
            @endfor
        @endif
    </ul>
</div>
