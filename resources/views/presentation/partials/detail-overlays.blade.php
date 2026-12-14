@php
    $profile = config('presentation.profile');
    $months = config('presentation.months');
@endphp

{{-- Overlay detail profil perusahaan --}}
@foreach ($profile['ctas'] as $cta)
    @php
        $prefix = 'detail-profil-' . $cta['id'];
    @endphp

    <div
        class="detail-overlay"
        id="detail-profil-{{ $cta['id'] }}"
        data-detail-overlay
        data-detail-type="profile"
        data-detail-id="{{ $cta['id'] }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $prefix }}-title"
        aria-describedby="{{ $prefix }}-lead"
        hidden
    >
        <div class="detail-overlay__panel">
            <header class="detail-overlay__header">
                <div class="detail-overlay__heading">
                    <p class="detail-overlay__eyebrow">Profil Perusahaan</p>
                    <h2 class="detail-overlay__title" id="{{ $prefix }}-title">{{ $cta['label'] }}</h2>
                </div>

                <button
                    type="button"
                    class="btn btn-secondary btn-icon shrink-0"
                    data-detail-close
                    aria-label="Tutup detail {{ $cta['label'] }}"
                >
                    <x-presentation.icon name="x" :size="20" />
                </button>
            </header>

            <div class="detail-overlay__body">
                <p
                    class="detail-overlay__lead{{ $cta['id'] === 'struktur-organisasi' ? ' detail-overlay__lead--centered' : '' }}"
                    id="{{ $prefix }}-lead"
                >{{ $cta['summary'] }}</p>

                @include('presentation.details.profile', [
                    'id' => $cta['id'],
                    'prefix' => $prefix,
                    'centerStructure' => $cta['id'] === 'struktur-organisasi',
                ])
            </div>

            <footer class="detail-overlay__footer">
                <button type="button" class="btn btn-secondary" data-detail-close>
                    Kembali ke Profil Perusahaan
                </button>
            </footer>
        </div>
    </div>
@endforeach

{{-- Overlay detail bulan --}}
@foreach ($months as $month)
    @php
        $prefix = 'detail-bulan-' . $month['id'];
        $activityCount = count($month['activities'] ?? []);
        $position = array_search($month['id'], array_column($months, 'id'), true);
        $previous = $position > 0 ? $months[$position - 1] : null;
        $next = $position < count($months) - 1 ? $months[$position + 1] : null;
    @endphp

    <div
        class="detail-overlay"
        id="detail-bulan-{{ $month['id'] }}"
        data-detail-overlay
        data-detail-type="month"
        data-detail-id="{{ $month['id'] }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $prefix }}-title"
        aria-describedby="{{ $prefix }}-lead"
        hidden
    >
        <div class="detail-overlay__panel">
            <header class="detail-overlay__header">
                <div class="detail-overlay__heading">
                    <p class="detail-overlay__eyebrow">Perjalanan Kegiatan PKL</p>
                    <h2 class="detail-overlay__title" id="{{ $prefix }}-title">Bulan {{ $month['label'] }}</h2>
                </div>

                <button
                    type="button"
                    class="btn btn-secondary btn-icon shrink-0"
                    data-detail-close
                    aria-label="Tutup detail bulan {{ $month['label'] }}"
                >
                    <x-presentation.icon name="x" :size="20" />
                </button>
            </header>

            <div class="detail-overlay__body" tabindex="0">
                <p class="detail-overlay__lead" id="{{ $prefix }}-lead">
                    @if ($activityCount > 0)
                        {{ $activityCount }} kegiatan PKL terdokumentasi untuk bulan {{ $month['label'] }}.
                    @else
                        Ruang dokumentasi kegiatan PKL bulan {{ $month['label'] }} beserta slot yang dapat diisi setelah data tersedia.
                    @endif
                </p>

                @include('presentation.details.month', ['monthId' => $month['id'], 'prefix' => $prefix])
            </div>

            <footer class="detail-overlay__footer detail-overlay__footer--split">
                <div class="detail-overlay__footer-group">
                    @if ($previous)
                        <a
                            class="btn btn-secondary"
                            href="{{ route('presentation.detail.month', ['month' => $previous['id']]) }}"
                            data-detail-open
                            data-detail-type="month"
                            data-detail-id="{{ $previous['id'] }}"
                            aria-label="Buka detail bulan {{ $previous['label'] }}"
                        >
                            <x-presentation.icon name="chevron-left" :size="18" />
                            {{ $previous['label'] }}
                        </a>
                    @else
                        <span class="btn btn-secondary" aria-disabled="true">
                            <x-presentation.icon name="chevron-left" :size="18" />
                            Sebelumnya
                        </span>
                    @endif

                    @if ($next)
                        <a
                            class="btn btn-secondary"
                            href="{{ route('presentation.detail.month', ['month' => $next['id']]) }}"
                            data-detail-open
                            data-detail-type="month"
                            data-detail-id="{{ $next['id'] }}"
                            aria-label="Buka detail bulan {{ $next['label'] }}"
                        >
                            {{ $next['label'] }}
                            <x-presentation.icon name="chevron-right" :size="18" />
                        </a>
                    @else
                        <span class="btn btn-secondary" aria-disabled="true">
                            Berikutnya
                            <x-presentation.icon name="chevron-right" :size="18" />
                        </span>
                    @endif
                </div>

                <button type="button" class="btn btn-primary" data-detail-close>
                    Kembali ke timeline
                </button>
            </footer>
        </div>
    </div>
@endforeach
