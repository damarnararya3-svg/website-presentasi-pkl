<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class PresentationContentTest extends TestCase
{
    /**
     * @return array{0: DOMDocument, 1: DOMXPath}
     */
    private function documentFor(int $slide): array
    {
        $html = $this->get('/?slide=' . $slide)
            ->assertOk()
            ->getContent();

        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();

        return [$document, new DOMXPath($document)];
    }

    public function test_every_slide_has_valid_structure_without_chapter_labels(): void
    {
        foreach (range(1, 12) as $slide) {
            [$document, $xpath] = $this->documentFor($slide);

            $this->assertSame(
                1,
                $xpath->query('//section[@data-slide-panel and not(@hidden)]//h1')->length,
                "Slide {$slide} harus memiliki tepat satu H1.",
            );

            $ids = [];

            foreach ($xpath->query('//*[@id]') as $node) {
                $ids[] = $node->getAttribute('id');
            }

            $this->assertSame(
                $ids,
                array_values(array_unique($ids)),
                "Slide {$slide} tidak boleh memiliki ID duplikat.",
            );

            foreach ($xpath->query('//*[@aria-labelledby or @aria-describedby]') as $node) {
                $references = preg_split(
                    '/\s+/',
                    trim($node->getAttribute('aria-labelledby') . ' ' . $node->getAttribute('aria-describedby')),
                );

                foreach (array_filter($references) as $reference) {
                    $this->assertNotNull(
                        $document->getElementById($reference),
                        "Slide {$slide}: target ARIA '{$reference}' tidak ditemukan.",
                    );
                }
            }

            foreach ($xpath->query('//main//a | //main//button') as $node) {
                $name = trim($node->getAttribute('aria-label') . ' ' . $node->textContent);

                $this->assertNotSame(
                    '',
                    $name,
                    "Slide {$slide}: kontrol tanpa nama aksesibel.",
                );
            }

            foreach ($xpath->query('//main//*[@role="img"] | //main//img') as $node) {
                $name = trim($node->getAttribute('aria-label') . ' ' . $node->getAttribute('alt'));

                $this->assertNotSame(
                    '',
                    $name,
                    "Slide {$slide}: gambar tanpa nama aksesibel.",
                );
            }

            $text = $xpath->query('//main')->item(0)->textContent;

            $this->assertDoesNotMatchRegularExpression(
                '/\bBAB\s+[IVX0-9]/i',
                $text,
                "Slide {$slide} tidak boleh memakai label BAB.",
            );
        }
    }

    public function test_required_content_and_component_counts_are_present(): void
    {
        [$document, $xpath] = $this->documentFor(1);
        $text = $xpath->query('//main')->item(0)->textContent;

        foreach ([
            'Website Presentasi Laporan PKL',
            'I Gusti Ngurah Damar Datta Nararya',
            '7493',
            'SMK TI Bali Global Denpasar',
            'PT. Indo Apps Solusindo',
            'Juli–Desember',
            'Mulai Presentasi',
        ] as $snippet) {
            $this->assertStringContainsString($snippet, $text);
        }

        [$document, $xpath] = $this->documentFor(2);
        $text = $xpath->query('//main')->item(0)->textContent;

        foreach (['Teknologi dan kehidupan manusia', 'Kebutuhan tenaga ahli', 'Kurikulum dan PKL', 'Pengalaman dunia kerja'] as $snippet) {
            $this->assertStringContainsString($snippet, $text);
        }

        [$document, $xpath] = $this->documentFor(3);
        $text = $xpath->query('//main')->item(0)->textContent;

        $this->assertSame(6, $this->countClass($xpath, 'history-step'));
        $this->assertStringContainsString('leading industry', $text);

        foreach (['2017 — Berdiri', 'Awal Perjalanan', 'Kepercayaan Mitra', 'Produk Digital', 'Riset dan Pengembangan', 'Saat Ini'] as $snippet) {
            $this->assertStringContainsString($snippet, $text);
        }

        [$document, $xpath] = $this->documentFor(4);
        $text = $xpath->query('//main')->item(0)->textContent;

        $this->assertSame(4, $this->countClass($xpath, 'cta-card'));

        foreach (['Visi dan Misi', 'Logo dan Filosofi', 'Struktur Organisasi', 'Produk Perusahaan', 'Visi + 6 misi', '6 poin makna', '10 peran', '3 produk'] as $snippet) {
            $this->assertStringContainsString($snippet, $text);
        }

        [$document, $xpath] = $this->documentFor(5);
        $text = $xpath->query('//main')->item(0)->textContent;

        $this->assertSame(6, $this->countClass($xpath, 'timeline-node'));

        foreach (['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', '5 kegiatan'] as $snippet) {
            $this->assertStringContainsString($snippet, $text);
        }

        [$document, $xpath] = $this->documentFor(6);
        $this->assertSame(6, $this->countClass($xpath, 'process-card'));
        $this->assertSame(6, $this->countClass($xpath, 'asset-media__image'));
        $this->assertSame(0, $this->countClass($xpath, 'asset-placeholder'));

        [$document, $xpath] = $this->documentFor(7);
        $this->assertSame(6, $this->countClass($xpath, 'process-card'));
        $this->assertSame(6, $this->countClass($xpath, 'asset-media__image'));

        [$document, $xpath] = $this->documentFor(8);
        $this->assertSame(0, $xpath->query('//section[@data-slide-panel and not(@hidden)]//*[@role="img"]')->length);
        $this->assertSame(1, $this->countClass($xpath, 'asset-media__image'));
        $this->assertSame(0, $this->countClass($xpath, 'asset-placeholder'));

        [$document, $xpath] = $this->documentFor(9);
        $this->assertSame(4, $this->countClass($xpath, 'screenshot-frame'));
        $this->assertSame(4, $this->countClass($xpath, 'asset-media__image'));

        [$document, $xpath] = $this->documentFor(10);
        $this->assertSame(11, $xpath->query('//section[@data-slide-panel and not(@hidden)]//*[contains(@class, "learning-card")]//li')->length);

        [$document, $xpath] = $this->documentFor(11);
        $this->assertSame(3, $this->countClass($xpath, 'conclusion-item'));
        $this->assertSame(5, $xpath->query('//section[starts-with(@aria-labelledby, "saran-")]//li')->length);

        [$document, $xpath] = $this->documentFor(12);
        $text = $xpath->query('//main')->item(0)->textContent;

        foreach ([
            'Terima Kasih',
            'Terima kasih atas perhatian dan kesempatan yang telah diberikan.',
            'Apakah ada pertanyaan atau hal yang ingin didiskusikan?',
            'Saya dengan senang hati siap menerima pertanyaan, masukan, dan saran.',
        ] as $snippet) {
            $this->assertStringContainsString($snippet, $text);
        }
    }

    private function countClass(DOMXPath $xpath, string $class): int
    {
        return $xpath->query(
            '//section[@data-slide-panel and not(@hidden)]//*[contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")]',
        )->length;
    }
}
