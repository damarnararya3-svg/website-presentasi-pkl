@php($data = config('presentation.implementation'))

<div class="slide-body">
    <header class="max-w-[72ch]">
        <x-presentation.overline>{{ $slide['overline'] }}</x-presentation.overline>
        <h1 id="slide-9-title" class="mt-3 font-serif text-h1">{{ $slide['title'] }}</h1>
        <p class="mt-4 max-w-[64ch] text-body-lg text-body">{{ $data['lead'] }}</p>
    </header>

    <div class="mt-10 grid min-w-0 gap-6 lg:mt-12 lg:grid-cols-[minmax(0,1.55fr)_minmax(220px,0.75fr)]">
        <div class="min-w-0 space-y-4">
            <figure class="screenshot-frame">
                <x-presentation.asset
                    :asset="$data['featured']['asset']"
                    :index="1"
                    :label="$data['featured']['label']"
                    :dimensions="$data['featured']['dimensions']"
                    ratio="16 / 10"
                    group="implementasi-utama"
                    :priority="$activeSlide === 9"
                />
                <figcaption class="px-2 pb-1 pt-0 text-caption text-muted-strong">
                    Screenshot utama hasil implementasi website.
                </figcaption>
            </figure>

            <div class="content-card">
                <div class="flex flex-wrap items-center gap-2">
                    <x-presentation.badge variant="outline">Website Riset Dan Inovasi</x-presentation.badge>
                    <x-presentation.badge variant="warning">Deskripsi proyek: TBD</x-presentation.badge>
                </div>
                <h2 class="text-h4">{{ $data['featured']['name'] }}</h2>
                <p class="text-body-sm text-muted-strong">
                    Website Research & Innovation Center merupakan platform digital yang dikembangkan untuk mendukung penyebaran informasi, pengelolaan pengetahuan, serta pengembangan riset dan inovasi. Website ini dirancang untuk memperkenalkan profil lembaga, menampilkan berbagai bidang penelitian, menyediakan informasi program riset, serta memfasilitasi eksplorasi publikasi ilmiah yang meliputi jurnal, laporan penelitian, dan policy brief.
Selain itu, website ini memiliki fitur Innovation Knowledge Hub dan Innovation Commercialization Hub yang berfokus pada penyajian informasi pengetahuan serta pengembangan potensi komersialisasi hasil inovasi. Tersedia pula fitur pengajuan kolaborasi yang memungkinkan pengguna menyampaikan kebutuhan kerja sama melalui formulir digital. Secara keseluruhan, pengembangan website ini bertujuan menyediakan sarana informasi yang terintegrasi untuk mendukung kegiatan riset, inovasi, pengembangan pengetahuan, dan kolaborasi antara berbagai pemangku kepentingan.
                </p>
            </div>
        </div>

        <div class="min-w-0">
            <p class="text-overline font-semibold uppercase text-muted-strong">Rail dokumentasi</p>

            <div class="mt-3 grid gap-3 sm:grid-cols-2 xl:grid-cols-1">
                @foreach ($data['screenshots'] as $shot)
                    <figure class="screenshot-frame">
                        <x-presentation.asset
                            :asset="$shot['asset']"
                            :index="$shot['index'] + 1"
                            label="Screenshot pendukung belum tersedia"
                            dimensions="16:10"
                            ratio="16 / 10"
                            group="implementasi-pendukung"
                        />
                        <figcaption class="px-1 pt-0 pb-1 text-caption text-muted-strong">
                            Screenshot {{ str_pad((string) $shot['index'], 2, '0', STR_PAD_LEFT) }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </div>
</div>
