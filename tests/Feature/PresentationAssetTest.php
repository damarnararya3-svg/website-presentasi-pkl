<?php

namespace Tests\Feature;

use App\Support\PresentationAssets;
use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class PresentationAssetTest extends TestCase
{
    private const PNG_FIXTURE = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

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

    private function classQuery(DOMXPath $xpath, string $class, ?\DOMNode $context = null): \DOMNodeList
    {
        return $xpath->query(
            ($context ? '.' : '') . '//*[contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")]',
            $context,
        );
    }

    public function test_asset_registry_is_complete_and_paths_stay_inside_public_images(): void
    {
        $assets = config('presentation.assets');

        $this->assertIsArray($assets);
        $this->assertCount(12, $assets);

        foreach ($assets as $id => $entry) {
            $this->assertMatchesRegularExpression('/^A\d{2}$/', $id);
            $this->assertNotSame('', $entry['label'] ?? '', "Label {$id} kosong.");
            $this->assertNotSame('', $entry['dimensions'] ?? '', "Dimensi {$id} kosong.");
            $this->assertContains($entry['fit'] ?? 'cover', ['cover', 'contain']);

            $this->assertTrue(
                isset($entry['alt']) || isset($entry['alt_template']) || isset($entry['alts']),
                "Alt text {$id} belum didefinisikan.",
            );

            $paths = [];

            if (isset($entry['path'])) {
                $paths[] = $entry['path'];
            }

            if (isset($entry['paths'])) {
                $this->assertNotEmpty($entry['paths']);
                $paths = array_merge($paths, array_values($entry['paths']));
            }

            if (isset($entry['path_template'])) {
                $this->assertStringContainsString('{index}', $entry['path_template']);
                $paths[] = str_replace(
                    ['{index}', '{month}'],
                    ['01', 'juli'],
                    $entry['path_template'],
                );
            }

            $this->assertNotEmpty($paths, "Path {$id} belum didefinisikan.");

            foreach ($paths as $path) {
                $this->assertStringStartsWith('images/', $path);
                $this->assertStringNotContainsString('..', $path);
            }
        }
    }

    public function test_every_asset_reference_in_content_exists_in_the_registry(): void
    {
        $assets = config('presentation.assets');
        $references = [];

        $walk = function ($value) use (&$walk, &$references): void {
            if (is_array($value)) {
                foreach ($value as $item) {
                    $walk($item);
                }

                return;
            }

            if (is_string($value) && preg_match('/^A\d{2}$/', $value) === 1) {
                $references[$value] = true;
            }
        };

        $walk(config('presentation'));

        $this->assertNotEmpty($references);

        foreach (array_keys($references) as $id) {
            $this->assertArrayHasKey($id, $assets, "Aset {$id} dirujuk tetapi tidak ada di registri.");
        }
    }

    public function test_missing_asset_renders_placeholder_without_lightbox_trigger(): void
    {
        $original = config('presentation.assets.A09');
        config([
            'presentation.assets.A09.path' => 'images/_test/tidak-ada.png',
        ]);

        try {
            [$document, $xpath] = $this->documentFor('/?slide=8');

            $slide = $xpath->query('//section[@id="slide-8"]')->item(0);

            $this->assertNotNull($slide);
            $this->assertSame(
                1,
                $this->classQuery($xpath, 'asset-placeholder', $slide)->length,
            );
            $this->assertSame(
                0,
                $xpath->query('.//*[@data-lightbox-trigger]', $slide)->length,
            );
            $this->assertStringContainsString(
                'Gambar UI Figma belum tersedia',
                $slide->textContent,
            );
        } finally {
            config(['presentation.assets.A09' => $original]);
        }
    }

    public function test_images_never_lack_alt_and_every_trigger_has_a_lightbox(): void
    {
        foreach (['/', '/?slide=4', '/?slide=5', '/profil-perusahaan/produk', '/perjalanan-pkl/juli'] as $uri) {
            [$document, $xpath] = $this->documentFor($uri);

            foreach ($xpath->query('//img[not(@data-lightbox-image)]') as $image) {
                $this->assertNotSame('', trim($image->getAttribute('src')));
                $this->assertTrue($image->hasAttribute('alt'));
            }

            foreach ($this->classQuery($xpath, 'asset-placeholder') as $placeholder) {
                $this->assertNotSame('', trim($placeholder->getAttribute('aria-label') ?? ''));
            }

            if ($xpath->query('//*[@data-lightbox-trigger]')->length > 0) {
                $this->assertSame(1, $xpath->query('//*[@data-lightbox]')->length);
            }
        }
    }

    public function test_available_asset_renders_image_with_alt_ratio_and_lightbox(): void
    {
        $directory = public_path('images/_test');
        $file = $directory . '/figma-fixture.png';

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents($file, base64_decode(self::PNG_FIXTURE));

        $original = config('presentation.assets.A09');
        config([
            'presentation.assets.A09.path' => 'images/_test/figma-fixture.png',
        ]);

        try {
            $media = app(PresentationAssets::class)->resolve('A09');

            $this->assertSame('/images/_test/figma-fixture.png', $media['url']);
            $this->assertSame('Gambar rancangan UI pada Figma', $media['alt']);
            $this->assertSame('contain', $media['fit']);
            $this->assertTrue(app(PresentationAssets::class)->isAvailable('A09'));

            [$document, $xpath] = $this->documentFor('/?slide=8');
            $slide = $xpath->query('//section[@id="slide-8"]')->item(0);

            $this->assertNotNull($slide);
            $this->assertSame(
                1,
                $this->classQuery($xpath, 'asset-media__image', $slide)->length,
            );
            $this->assertSame(
                1,
                $xpath->query('.//*[@data-lightbox-trigger]', $slide)->length,
            );
            $this->assertSame(
                0,
                $this->classQuery($xpath, 'asset-placeholder', $slide)->length,
            );

            $image = $this->classQuery($xpath, 'asset-media__image', $slide)->item(0);

            $this->assertSame('/images/_test/figma-fixture.png', $image->getAttribute('src'));
            $this->assertSame('Gambar rancangan UI pada Figma', $image->getAttribute('alt'));
            $this->assertSame('eager', $image->getAttribute('loading'));
            $this->assertSame('high', $image->getAttribute('fetchpriority'));
            $this->assertSame('async', $image->getAttribute('decoding'));

            $source = $xpath->query('.//picture[@class="asset-media__picture"]/source', $slide)->item(0);
            $this->assertNotNull($source);
            $this->assertSame('image/webp', $source->getAttribute('type'));

            $wrapper = $xpath->query(
                'ancestor::*[contains(concat(" ", normalize-space(@class), " "), " asset-media--contain ")]',
                $image,
            )->item(0);
            $this->assertNotNull($wrapper);
            $this->assertStringContainsString('asset-media--contain', $wrapper->getAttribute('class'));
            $this->assertStringContainsString(
                'aspect-ratio: 3 / 4',
                $wrapper->getAttribute('style'),
            );

            $trigger = $xpath->query('.//*[@data-lightbox-trigger]', $slide)->item(0);

            $this->assertSame(
                'Perbesar gambar: Gambar rancangan UI pada Figma',
                $trigger->getAttribute('aria-label'),
            );
            $this->assertSame(
                '/images/_test/figma-fixture.png',
                $trigger->getAttribute('data-lightbox-src'),
            );
        } finally {
            config(['presentation.assets.A09' => $original]);
            @unlink($file);
            @rmdir($directory);
        }
    }

    public function test_logo_asset_can_render_without_lightbox_on_cover(): void
    {
        $directory = public_path('images/_test');
        $file = $directory . '/logo-fixture.png';

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents($file, base64_decode(self::PNG_FIXTURE));

        $original = config('presentation.assets.A01');
        config([
            'presentation.assets.A01.path' => 'images/_test/logo-fixture.png',
        ]);

        try {
            [$document, $xpath] = $this->documentFor('/?slide=1');
            $slide = $xpath->query('//section[@id="slide-1"]')->item(0);

            $this->assertNotNull($slide);
            $this->assertSame(2, $xpath->query('.//img', $slide)->length);
            $this->assertSame(
                0,
                $xpath->query('.//*[@data-lightbox-trigger]', $slide)->length,
            );
            $this->assertSame(
                0,
                $this->classQuery($xpath, 'asset-placeholder', $slide)->length,
            );

            $alts = [];

            foreach ($xpath->query('.//img', $slide) as $image) {
                $alts[] = $image->getAttribute('alt');
            }

            $this->assertSame(
                ['Logo SMK TI Bali Global Denpasar', 'Logo SMK TI Bali Global Denpasar'],
                $alts,
            );
        } finally {
            config(['presentation.assets.A01' => $original]);
            @unlink($file);
            @rmdir($directory);
        }
    }

    public function test_month_asset_template_resolves_lowercase_path_and_capitalised_alt(): void
    {
        $directory = public_path('images/activities/_test');
        $file = $directory . '/juli-01.webp';

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents($file, base64_decode(self::PNG_FIXTURE));

        $original = config('presentation.assets.A11');
        config([
            'presentation.assets.A11.path_template' => 'images/activities/_test/{month}-{index}.webp',
        ]);

        try {
            $media = app(PresentationAssets::class)->resolve('A11', 1, 'juli');

            $this->assertSame('/images/activities/_test/juli-01.webp', $media['url']);
            $this->assertSame('Dokumentasi kegiatan PKL bulan Juli 01', $media['alt']);
            $this->assertNull(app(PresentationAssets::class)->resolve('A11', 2, 'juli'));
        } finally {
            config(['presentation.assets.A11' => $original]);
            @unlink($file);
            @rmdir($directory);
        }
    }

    public function test_unsafe_or_unknown_asset_paths_are_rejected(): void
    {
        $service = app(PresentationAssets::class);
        $original = config('presentation.assets.A09');

        try {
            foreach (['../.env', '.env', 'storage/app/private.png', 'images/../../.env'] as $path) {
                config(['presentation.assets.A09.path' => $path]);

                $this->assertNull($service->resolve('A09'), "Path tidak aman lolos: {$path}");
                $this->assertFalse($service->isAvailable('A09'));
            }
        } finally {
            config(['presentation.assets.A09' => $original]);
        }

        $this->assertNull($service->resolve('A99'));
        $this->assertNull($service->entry('A99'));
    }

    public function test_standalone_detail_page_includes_the_lightbox_dialog(): void    {
        [$document, $xpath] = $this->documentFor('/profil-perusahaan/produk');

        $lightbox = $xpath->query('//*[@data-lightbox]');

        $this->assertSame(1, $lightbox->length);
        $this->assertSame('dialog', $lightbox->item(0)->getAttribute('role'));

        $page = $this->classQuery($xpath, 'detail-page');
        $this->assertSame(1, $page->length);
        $this->assertFalse($page->item(0)->hasAttribute('inert'));
    }
}
