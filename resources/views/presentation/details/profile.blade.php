@php
    $profile = config('presentation.profile');
    $cta = collect($profile['ctas'])->firstWhere('id', $id);
    $centerStructure = $centerStructure ?? false;
@endphp

@switch($id)
    @case('visi-misi')
        <section class="detail-section" aria-labelledby="{{ $prefix }}-visi">
            <h2 id="{{ $prefix }}-visi" class="detail-section__title">Visi</h2>
            <x-presentation.quote-block source="Visi PT. Indo Apps Solusindo">
                {{ $profile['vision'] }}
            </x-presentation.quote-block>
        </section>

        <section class="detail-section" aria-labelledby="{{ $prefix }}-misi">
            <h2 id="{{ $prefix }}-misi" class="detail-section__title">Misi</h2>
            <ol class="detail-mission-list">
                @foreach ($profile['missions'] as $mission)
                    <li class="detail-mission">
                        <span class="detail-mission__index" aria-hidden="true">{{ $loop->iteration }}</span>
                        <span>{{ $mission }}</span>
                    </li>
                @endforeach
            </ol>
        </section>
        @break

    @case('logo-filosofi')
        <section class="detail-section" aria-labelledby="{{ $prefix }}-logo">
            <h2 id="{{ $prefix }}-logo" class="detail-section__title">Logo dan filosofi</h2>

            <div class="detail-logo">
                <div class="detail-logo__asset">
                    <x-presentation.asset
                        :asset="$profile['logo_asset']['id']"
                        :label="$profile['logo_asset']['label']"
                        :dimensions="$profile['logo_asset']['dimensions']"
                        ratio="1 / 1"
                    />
                </div>

                <div class="min-w-0">
                    <p class="text-body-sm text-muted-strong">
                        Logo ditampilkan apa adanya; bentuk dan warna tidak diubah.
                    </p>

                    <ul class="detail-meaning-list mt-5">
                        @foreach ($profile['logo_meanings'] as $meaning)
                            <li class="detail-meaning">
                                <span class="detail-meaning__marker" aria-hidden="true"></span>
                                <span>{{ $meaning }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
        @break

    @case('struktur-organisasi')
        <section class="detail-section" aria-labelledby="{{ $prefix }}-struktur">
            <h2
                id="{{ $prefix }}-struktur"
                class="detail-section__title{{ $centerStructure ? ' detail-section__title--centered' : '' }}"
            >Struktur organisasi</h2>

            <div class="detail-structure{{ $centerStructure ? ' detail-structure--centered' : '' }}">
                <x-presentation.asset
                    :asset="$profile['structure_asset']['id']"
                    :label="$profile['structure_asset']['label']"
                    :dimensions="$profile['structure_asset']['dimensions']"
                    ratio="16 / 9"
                />
            </div>

            <p class="mt-4 text-body-sm text-muted-strong">
            </p>

            <ul class="detail-role-grid mt-6">
                @foreach ($profile['roles'] as $role)
                    @php
                        $roleName = is_array($role) ? ($role['name'] ?? '') : $role;
                        $roleDescription = is_array($role) ? ($role['description'] ?? 'TBD') : 'TBD';
                        $roleTextId = $prefix . '-role-' . $loop->iteration;
                    @endphp
                    <li class="detail-role">
                        <span class="detail-role__name">{{ $roleName }}</span>
                        <span
                            class="detail-role__status detail-role__description"
                            id="{{ $roleTextId }}"
                            data-role-description
                        >Deskripsi tugas: {{ $roleDescription }}</span>

                        @if (trim($roleDescription) !== '')
                            <button
                                type="button"
                                class="detail-role__toggle"
                                data-role-toggle
                                aria-expanded="false"
                                aria-controls="{{ $roleTextId }}"
                                hidden
                            >
                                <span data-role-toggle-label>Baca selengkapnya</span>
                                <x-presentation.icon name="chevron-down" :size="16" class="detail-role__toggle-icon" />
                            </button>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
        @break

    @case('produk')
        <section class="detail-section" aria-labelledby="{{ $prefix }}-produk">
            <h2 id="{{ $prefix }}-produk" class="detail-section__title">Tiga produk perusahaan</h2>

            <ul class="detail-product-grid">
                @foreach ($profile['products'] as $product)
                    <li class="detail-product">
                        <div class="detail-product__media">
                            <x-presentation.asset
                                :asset="$product['asset']"
                                :label="$product['asset_label']"
                                :dimensions="$product['dimensions']"
                                ratio="5 / 7"
                                group="profil-produk"
                            />
                        </div>

                        <div class="detail-product__body">
                            <p class="text-overline font-semibold uppercase text-muted-strong">{{ $product['type'] }}</p>
                            <h3 class="detail-product__name">{{ $product['name'] }}</h3>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
        @break
@endswitch
