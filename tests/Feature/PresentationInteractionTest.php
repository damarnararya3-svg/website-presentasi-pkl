<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class PresentationInteractionTest extends TestCase
{
    /**
     * @return array{0: DOMDocument, 1: DOMXPath}
     */
    private function documentFor(string $uri): array
    {
        $html = $this->get($uri)
            ->assertOk()
            ->getContent();

        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();

        return [$document, new DOMXPath($document)];
    }

    public function test_company_profile_ctas_are_full_card_links_with_dialog_targets(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=4');

        $cards = $xpath->query('//section[@id="slide-4"]//a[contains(@class, "cta-card")]');

        $this->assertSame(4, $cards->length);

        foreach ($cards as $card) {
            $this->assertSame('dialog', $card->getAttribute('aria-haspopup'));
            $this->assertSame('profile', $card->getAttribute('data-detail-type'));
            $this->assertNotSame('', $card->getAttribute('href'));
            $this->assertStringContainsString('Lihat detail', $card->textContent);

            $controls = $card->getAttribute('aria-controls');
            $this->assertNotNull($document->getElementById($controls));
        }
    }

    public function test_structure_organization_alignment_is_scoped_to_its_description_title_and_image(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=4');

        $structureOverlay = '//*[@data-detail-type="profile" and @data-detail-id="struktur-organisasi"]';

        foreach ([
            'detail-overlay__lead--centered',
            'detail-section__title--centered',
            'detail-structure--centered',
        ] as $class) {
            $this->assertSame(
                1,
                $xpath->query(
                    $structureOverlay . '//*[contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")]',
                )->length,
                "Expected {$class} only in the Struktur Organisasi overlay.",
            );
        }

        $otherCenteredLeads = $xpath->query(
            '//*[@data-detail-type="profile" and @data-detail-id != "struktur-organisasi"]'
            . '//*[contains(concat(" ", normalize-space(@class), " "), " detail-overlay__lead--centered ")]',
        );

        $this->assertSame(0, $otherCenteredLeads->length);
        $this->assertStringContainsString('Sepuluh peran yang membentuk struktur organisasi perusahaan.', $document->textContent);

        $standalone = $this->get('/profil-perusahaan/struktur-organisasi')
            ->assertOk()
            ->getContent();

        foreach ([
            'detail-overlay__lead--centered',
            'detail-section__title--centered',
            'detail-structure--centered',
        ] as $class) {
            $this->assertStringNotContainsString($class, $standalone);
        }
    }

    public function test_timeline_months_are_links_with_dialog_targets(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=5');

        $nodes = $xpath->query('//section[@id="slide-5"]//a[@data-timeline-node]');

        $this->assertSame(6, $nodes->length);

        foreach ($nodes as $node) {
            $this->assertSame('dialog', $node->getAttribute('aria-haspopup'));
            $this->assertSame('month', $node->getAttribute('data-detail-type'));
            $this->assertStringContainsString('Buka detail kegiatan bulan', $node->getAttribute('aria-label'));

            $controls = $node->getAttribute('aria-controls');
            $this->assertNotNull($document->getElementById($controls));
        }
    }

    public function test_all_profile_and_month_overlays_are_accessible_and_complete(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=4');

        $overlays = $xpath->query('//*[@data-detail-overlay]');

        $this->assertSame(10, $overlays->length);

        foreach ($overlays as $overlay) {
            $this->assertSame('dialog', $overlay->getAttribute('role'));
            $this->assertSame('true', $overlay->getAttribute('aria-modal'));
            $this->assertTrue($overlay->hasAttribute('hidden'));
            $this->assertNotNull(
                $document->getElementById($overlay->getAttribute('aria-labelledby')),
            );
        }

        $this->assertSame(10, $this->countClass($xpath, 'detail-overlay__panel'));
        $this->assertSame(6, $this->countClass($xpath, 'detail-mission'));
        $this->assertSame(6, $this->countClass($xpath, 'detail-meaning'));
        $this->assertSame(10, $this->countClass($xpath, 'detail-role'));
        $this->assertSame(3, $this->countClass($xpath, 'detail-product'));

        $text = '';

        foreach ($overlays as $overlay) {
            $text .= ' ' . $overlay->textContent;
        }

        $this->assertStringContainsString('Mendekatkan dunia aplikasi dan literasi digital', $text);
        $this->assertStringContainsString('Logo ditampilkan apa adanya', $text);
        $this->assertStringContainsString('Deskripsi tugas: Founder bertanggung jawab', $text);
        $this->assertStringNotContainsString('Deskripsi produk: TBD', $text);
    }

    public function test_role_cards_expose_independent_expand_controls(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=4');

        $roles = $xpath->query(
            '//*[@data-detail-overlay and @data-detail-id="struktur-organisasi"]'
            . '//li[contains(concat(" ", normalize-space(@class), " "), " detail-role ")]',
        );

        $this->assertSame(10, $roles->length);

        foreach ($roles as $role) {
            $descriptions = $xpath->query('.//*[@data-role-description]', $role);
            $toggles = $xpath->query('.//*[@data-role-toggle]', $role);

            $this->assertSame(1, $descriptions->length);
            $this->assertSame(1, $toggles->length);

            $description = $descriptions->item(0);
            $toggle = $toggles->item(0);

            $this->assertNotSame('', trim($description->textContent));
            $this->assertStringStartsWith(
                'Deskripsi tugas:',
                trim($description->textContent),
            );
            $this->assertSame(
                $description->getAttribute('id'),
                $toggle->getAttribute('aria-controls'),
            );
            $this->assertSame('false', $toggle->getAttribute('aria-expanded'));
            $this->assertTrue($toggle->hasAttribute('hidden'));
            $this->assertSame('Baca selengkapnya', trim($toggle->textContent));
        }
    }

    public function test_month_overlays_render_all_recorded_activities(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=5');

        $this->assertSame(30, $this->countClass($xpath, 'detail-activity'));
        $this->assertSame(30, $this->countClass($xpath, 'detail-activity--filled'));
        $this->assertSame(0, $this->countClass($xpath, 'detail-activity--empty'));
        $this->assertSame(6, $xpath->query('//*[@data-detail-type="month" and @data-detail-overlay]')->length);

        $text = $document->textContent;

        $this->assertStringContainsString('5 kegiatan tercatat', $text);
        $this->assertStringNotContainsString('Kegiatan bulan ini belum tersedia', $text);
    }

    public function test_month_overlays_render_the_submitted_july_through_september_activities(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=5');
        $text = $document->textContent;

        foreach ([
            [
                'Pengenalan Lingkungan Kerja',
                'Mengenal lingkungan kerja, struktur kegiatan, serta sistem kerja selama pelaksanaan PKL.',
            ],
            [
                'Pembelajaran Laravel dan XAMPP',
                'Mempelajari dasar penggunaan Laravel dan XAMPP sebagai persiapan pengembangan website.',
            ],
            [
                'Koordinasi Kegiatan Promosi',
                'Mengikuti pembagian jadwal dan koordinasi untuk pembuatan materi promosi perusahaan.',
            ],
            [
                'Perancangan Flyer Promosi',
                'Menyusun konsep, layout, dan materi yang diperlukan untuk pembuatan flyer promosi.',
            ],
            [
                'Pembuatan Konten Promosi',
                'Membuat desain flyer dan video sebagai media promosi perusahaan.',
            ],
            [
                'Penyusunan Materi Promosi',
                'Menyiapkan materi dan konten untuk kebutuhan flyer promosi perusahaan.',
            ],
            [
                'Pembuatan Video Promosi',
                'Membuat dan mengembangkan video promosi sesuai kebutuhan perusahaan.',
            ],
            [
                'Riset Referensi Website',
                'Mencari referensi desain dan mengumpulkan ide untuk proyek website mandiri.',
            ],
            [
                'Perancangan UI Website',
                'Membuat rancangan antarmuka website menggunakan Figma berdasarkan hasil riset.',
            ],
            [
                'Penyempurnaan Desain UI',
                'Memperbaiki dan menambahkan elemen visual pada beberapa bagian desain website.',
            ],
            [
                'Pengembangan Section Home',
                'Mengimplementasikan tampilan halaman Home menggunakan Laravel berdasarkan desain Figma.',
            ],
            [
                'Pengembangan Section About',
                'Melanjutkan implementasi frontend pada bagian Tentang Kami.',
            ],
            [
                'Penyusunan Proposal Bisnis',
                'Menyusun dan melakukan evaluasi terhadap dokumen proposal bisnis perusahaan.',
            ],
            [
                'Pengumpulan Database Hotel',
                'Mengumpulkan dan menyusun informasi hotel untuk mendukung program promosi perusahaan.',
            ],
            [
                'Koordinasi dan Monitoring Tim',
                'Mengikuti rapat koordinasi, pembagian tugas, serta pemantauan perkembangan pekerjaan tim.',
            ],
        ] as $activityContent) {
            $this->assertStringContainsString($activityContent[0], $text);
            $this->assertStringContainsString($activityContent[1], $text);
        }

        $timelineStatuses = $xpath->query(
            '//*[@data-timeline-node]//*[contains(concat(" ", normalize-space(@class), " "), " timeline-status ")]',
        );

        $this->assertSame(6, $timelineStatuses->length);

        foreach ([0, 1, 2] as $index) {
            $this->assertSame('5 kegiatan', trim($timelineStatuses->item($index)->textContent));
        }

        $this->assertSame('5 kegiatan', trim($timelineStatuses->item(3)->textContent));
        $this->assertSame('5 kegiatan', trim($timelineStatuses->item(4)->textContent));
        $this->assertSame('5 kegiatan', trim($timelineStatuses->item(5)->textContent));
    }

    public function test_month_overlay_renders_the_submitted_october_activities(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=5');
        $text = $document->textContent;

        foreach ([
            [
                'Membuat Surat Bisnis',
                'Menyusun surat bisnis sesuai kebutuhan perusahaan dengan memperhatikan format dan bahasa formal.',
            ],
            [
                'Mengirim Surat Bisnis melalui Email',
                'Mengirim surat bisnis kepada pihak terkait melalui email sebagai bentuk komunikasi resmi perusahaan.',
            ],
            [
                'Memeriksa Balasan Surat Bisnis',
                'Memeriksa email masuk untuk mengetahui apakah surat bisnis yang telah dikirim mendapatkan tanggapan dari penerima.',
            ],
            [
                'Membuat Flyer untuk Setiap Divisi',
                'Merancang flyer sebagai media informasi dan promosi yang disesuaikan dengan kebutuhan masing-masing divisi.',
            ],
            [
                'Membuat Surat Undangan Lomba',
                'Menyusun surat undangan resmi untuk kegiatan lomba dengan mencantumkan informasi dan ketentuan yang diperlukan.',
            ],
        ] as $activityContent) {
            $this->assertStringContainsString($activityContent[0], $text);
            $this->assertStringContainsString($activityContent[1], $text);
        }

        $timelineStatuses = $xpath->query(
            '//*[@data-timeline-node]//*[contains(concat(" ", normalize-space(@class), " "), " timeline-status ")]',
        );

        $this->assertSame('5 kegiatan', trim($timelineStatuses->item(3)->textContent));
    }

    public function test_month_overlays_render_the_submitted_november_and_december_activities(): void
    {
        [$document, $xpath] = $this->documentFor('/?slide=5');
        $text = $document->textContent;

        foreach ([
            [
                'Memperbaiki Surat Undangan Lomba',
                'Melakukan revisi pada surat undangan lomba untuk memperbaiki isi, format, dan kelengkapan informasi.',
            ],
            [
                'Membuat Database Berbasis Excel',
                'Menyusun database menggunakan Microsoft Excel untuk mengelola dan menyimpan informasi secara terstruktur.',
            ],
            [
                'Membuat Video Promosi Setiap Divisi',
                'Membuat video promosi yang memperkenalkan layanan dan kegiatan dari masing-masing divisi perusahaan.',
            ],
            [
                'Mencari Data Sekolah IT di Indonesia',
                'Melakukan pencarian dan pengumpulan informasi sekolah berbasis IT di berbagai wilayah Indonesia.',
            ],
            [
                'Menginput Data ke Website Perusahaan',
                'Memasukkan data sekolah yang telah dikumpulkan ke dalam website perusahaan agar informasi dapat ditampilkan dan diakses.',
            ],
            [
                'Membuat Website ICSoLT',
                'Mengembangkan website ICSoLT untuk mendukung penyampaian informasi dan kebutuhan kegiatan perusahaan.',
            ],
            [
                'Melakukan Revisi Website ICSoLT',
                'Memperbaiki tampilan, struktur, dan beberapa bagian website ICSoLT agar sesuai dengan kebutuhan yang telah ditentukan.',
            ],
            [
                'Membuat Flyer Promosi ICSoLT',
                'Merancang flyer sebagai media promosi untuk memperkenalkan kegiatan ICSoLT kepada calon peserta dan masyarakat.',
            ],
            [
                'Membuat Kop Surat ICSoLT',
                'Mendesain kop surat resmi yang digunakan untuk memenuhi kebutuhan administrasi dan korespondensi ICSoLT.',
            ],
            [
                'Membuat Sertifikat ICSoLT',
                'Merancang sertifikat sebagai dokumen penghargaan atau bukti partisipasi bagi pihak yang terlibat dalam kegiatan ICSoLT.',
            ],
        ] as $activityContent) {
            $this->assertStringContainsString($activityContent[0], $text);
            $this->assertStringContainsString($activityContent[1], $text);
        }

        $timelineStatuses = $xpath->query(
            '//*[@data-timeline-node]//*[contains(concat(" ", normalize-space(@class), " "), " timeline-status ")]',
        );

        $this->assertSame('5 kegiatan', trim($timelineStatuses->item(3)->textContent));
        $this->assertSame('5 kegiatan', trim($timelineStatuses->item(4)->textContent));
        $this->assertSame('5 kegiatan', trim($timelineStatuses->item(5)->textContent));
    }

    public function test_standalone_detail_pages_render_and_offer_a_way_back(): void
    {
        foreach (['visi-misi', 'logo-filosofi', 'struktur-organisasi', 'produk'] as $cta) {
            $response = $this->get('/profil-perusahaan/' . $cta);

            $response->assertOk();
            $response->assertSee('Kembali ke presentasi');
            $response->assertSee('Kembali ke slide 04');
            $response->assertSee('id="main-content"', false);
        }

        $vision = $this->get('/profil-perusahaan/visi-misi');
        $vision->assertSee('enam misi');
        $vision->assertSee('Mendekatkan dunia aplikasi dan literasi digital', false);

        $logo = $this->get('/profil-perusahaan/logo-filosofi');
        $logo->assertSee('Logo PT. Indo Apps Solusindo');
        $logo->assertSee('Logo dan filosofi', false);
        $logo->assertSee('Bentuk simbol geometris', false);

        $structure = $this->get('/profil-perusahaan/struktur-organisasi');
        $structure->assertSee('Founder');
        $structure->assertSee('Peserta Magang atau Praktik Kerja Lapangan');

        $products = $this->get('/profil-perusahaan/produk');
        $products->assertSee('BUMDES Desa Paksebali Klungkung');
        $products->assertSee('Cafe Fratello');
        $products->assertSee('SMK Jaya Berdikari');

        foreach (['juli', 'agustus', 'september', 'oktober', 'november', 'desember'] as $month) {
            $response = $this->get('/perjalanan-pkl/' . $month);

            $response->assertOk();
            $response->assertSee('Bulan ' . ucfirst($month));
            $response->assertSee('Kembali ke slide 05');

            if (in_array($month, ['juli', 'agustus', 'september', 'oktober', 'november', 'desember'], true)) {
                $response->assertSee('kegiatan tercatat');
                $response->assertDontSee('Kegiatan bulan ini belum tersedia');
            } else {
                $response->assertSee('Kegiatan bulan ini belum tersedia');
            }
        }
    }

    public function test_optional_content_descriptions_render_when_filled(): void
    {
        config([
            'presentation.installation.steps' => [
                ['index' => 1, 'asset' => 'A08', 'title' => 'Menyiapkan XAMPP', 'description' => 'Menjalankan Apache dan MySQL.'],
            ],
            'presentation.profile.roles' => [
                ['name' => 'Founder', 'description' => 'Menetapkan arah perusahaan.'],
            ],
            'presentation.profile.products' => [
                [
                    'name' => 'BUMDES Desa Paksebali Klungkung',
                    'type' => 'Apps Development Desa',
                    'asset' => 'A04',
                    'asset_label' => 'Foto produk BUMDES belum tersedia',
                    'dimensions' => '16:10 · min. 1200 px lebar',
                    'description' => 'Sistem informasi desa.',
                ],
            ],
        ]);

        $installation = $this->get('/?slide=7');
        $installation->assertOk();
        $installation->assertSee('Menyiapkan XAMPP');
        $installation->assertSee('Menjalankan Apache dan MySQL.');

        $profile = $this->get('/?slide=4');
        $profile->assertOk();
        $profile->assertSee('Deskripsi tugas: Menetapkan arah perusahaan.');
        $profile->assertDontSee('Deskripsi produk:');
        $profile->assertDontSee('Sistem informasi desa.');
    }

    public function test_laravel_installation_cards_render_the_six_updated_steps_in_order(): void
    {
        [, $xpath] = $this->documentFor('/?slide=7');
        $cards = $xpath->query(
            '//*[@id="slide-7"]//*[contains(concat(" ", normalize-space(@class), " "), " process-card ")]',
        );

        $expectedSteps = [
            [
                'Tahap 01',
                'Menjalankan XAMPP',
                'Membuka XAMPP Control Panel, kemudian mengaktifkan layanan Apache dan MySQL sebagai server lokal.',
            ],
            [
                'Tahap 02',
                'Membuka Visual Studio Code',
                'Membuka Visual Studio Code dan memilih menu Terminal → New Terminal untuk menjalankan perintah.',
            ],
            [
                'Tahap 03',
                'Memeriksa Composer',
                'Menjalankan perintah composer -V pada terminal untuk memastikan Composer telah terinstal dan dapat digunakan.',
            ],
            [
                'Tahap 04',
                'Membuat Proyek Laravel',
                'Menentukan direktori proyek, kemudian menjalankan perintah composer create-project laravel/laravel nama-proyek.',
            ],
            [
                'Tahap 05',
                'Membuka Proyek Laravel',
                'Membuka folder proyek Laravel yang telah dibuat melalui menu File → Open Folder di Visual Studio Code.',
            ],
            [
                'Tahap 06',
                'Menjalankan Laravel',
                'Menjalankan php artisan serve, kemudian membuka alamat http://127.0.0.1:8000 melalui browser.',
            ],
        ];

        $this->assertSame(count($expectedSteps), $cards->length);

        foreach ($expectedSteps as $index => $expectedStep) {
            $cardText = preg_replace('/\s+/', ' ', $cards->item($index)->textContent);

            foreach ($expectedStep as $content) {
                $this->assertStringContainsString($content, $cardText);
            }
        }
    }

    public function test_detail_deep_links_open_the_matching_slide_and_invalid_values_redirect(): void
    {
        $profile = $this->get('/?slide=4&detail=visi-misi');

        $profile->assertOk();
        $profile->assertSee('data-current-slide="4"', false);

        $month = $this->get('/?slide=5&bulan=juli');

        $month->assertOk();
        $month->assertSee('data-current-slide="5"', false);

        $this->get('/?detail=tidak-ada')->assertRedirect('/?slide=4');
        $this->get('/?bulan=tidak-ada')->assertRedirect('/?slide=5');
        $this->get('/profil-perusahaan/tidak-ada')->assertRedirect('/?slide=4');
        $this->get('/perjalanan-pkl/tidak-ada')->assertRedirect('/?slide=5');
    }

    public function test_lightbox_is_available_for_image_assets(): void
    {
        [$document, $xpath] = $this->documentFor('/');

        $lightbox = $xpath->query('//*[@data-lightbox]');

        $this->assertSame(1, $lightbox->length);
        $this->assertSame('dialog', $lightbox->item(0)->getAttribute('role'));
        $this->assertSame('true', $lightbox->item(0)->getAttribute('aria-modal'));
        $this->assertTrue($lightbox->item(0)->hasAttribute('hidden'));

        $triggers = $xpath->query('//*[@data-lightbox-trigger]');

        $this->assertGreaterThan(0, $triggers->length);

        foreach ($triggers as $trigger) {
            $this->assertStringStartsWith('/images/', $trigger->getAttribute('data-lightbox-src'));
            $this->assertNotSame('', trim($trigger->getAttribute('data-lightbox-alt')));
            $this->assertNotSame('', trim($trigger->getAttribute('aria-label')));
        }
    }

    public function test_shell_has_no_duplicate_ids_after_overlays_are_added(): void
    {
        foreach ([4, 5] as $slide) {
            [$document, $xpath] = $this->documentFor('/?slide=' . $slide);
            $ids = [];

            foreach ($xpath->query('//*[@id]') as $node) {
                $ids[] = $node->getAttribute('id');
            }

            $this->assertSame(
                $ids,
                array_values(array_unique($ids)),
                "Slide {$slide} tidak boleh memiliki ID duplikat.",
            );
        }
    }

    private function countClass(DOMXPath $xpath, string $class): int
    {
        return $xpath->query(
            '//*[contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")]',
        )->length;
    }
}
