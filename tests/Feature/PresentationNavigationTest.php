<?php

namespace Tests\Feature;

use Tests\TestCase;

class PresentationNavigationTest extends TestCase
{
    public function test_shell_renders_twelve_slides_with_first_slide_active(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="presentation-shell"', false);
        $response->assertSee('id="main-content"', false);
        $response->assertSee('role="toolbar"', false);
        $response->assertSee('data-live-region', false);
        $response->assertSee('data-current-slide="1"', false);
        $response->assertSee('01 / 12');
        $response->assertSee('aria-current="page"', false);

        $html = $response->getContent();

        $this->assertSame(12, substr_count($html, 'data-slide-panel'));
        $this->assertSame(12, substr_count($html, 'class="thumbnail-item"'));
        $this->assertSame(12, substr_count($html, '<h1 '));

        $this->assertMatchesRegularExpression(
            '/id="slide-1"[^>]*aria-labelledby="slide-1-title"[^>]*>/',
            $html,
        );
    }

    public function test_deep_link_opens_the_requested_slide(): void
    {
        $response = $this->get('/?slide=4');

        $response->assertOk();
        $response->assertSee('data-current-slide="4"', false);
        $response->assertSee('04 / 12');
        $response->assertSee('id="slide-4-title"', false);

        $html = $response->getContent();

        preg_match('/<section[^>]*id="slide-1"[^>]*>/', $html, $first);
        preg_match('/<section[^>]*id="slide-4"[^>]*>/', $html, $fourth);

        $this->assertStringContainsString('hidden', $first[0]);
        $this->assertStringNotContainsString('hidden', $fourth[0]);

        $this->assertMatchesRegularExpression(
            '/data-slide-target="4"[^>]*aria-current="page"/',
            $html,
        );
    }

    public function test_invalid_slide_is_redirected_to_the_first_slide(): void
    {
        $this->get('/?slide=99')->assertRedirect('/?slide=1');
        $this->get('/?slide=abc')->assertRedirect('/?slide=1');
        $this->get('/?slide=0')->assertRedirect('/?slide=1');
    }

    public function test_every_slide_can_be_opened_directly(): void
    {
        foreach (range(1, 12) as $number) {
            $response = $this->get('/?slide=' . $number);

            $response->assertOk();
            $response->assertSee('data-current-slide="' . $number . '"', false);
            $response->assertSee(
                str_pad((string) $number, 2, '0', STR_PAD_LEFT) . ' / 12',
            );

            $html = $response->getContent();

            $this->assertSame(
                1,
                substr_count($html, 'aria-current="page"'),
                "Slide {$number} harus memiliki tepat satu thumbnail aktif.",
            );
        }
    }

    public function test_available_content_is_rendered_without_chapter_labels(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('I Gusti Ngurah Damar Datta Nararya');
        $response->assertSee('7493');
        $response->assertSee('SMK TI Bali Global Denpasar');
        $response->assertSee('PT. Indo Apps Solusindo');
        $response->assertSee('Visi + 6 misi');
        $response->assertSee('Pembelajaran teknis');
        $response->assertSee('Terima Kasih');
        $response->assertDontSee('BAB I', false);
        $response->assertDontSee('BAB II', false);

        $text = strip_tags($response->getContent());

        $this->assertStringNotContainsString('1.1', $text);
        $this->assertStringNotContainsString('2.3', $text);
        $this->assertDoesNotMatchRegularExpression('/\bBAB\s+[IVX]+\b/', $text);
    }

    public function test_visual_system_specimen_remains_available(): void
    {
        $this->get('/sistem-visual')
            ->assertOk()
            ->assertSee('Sistem Visual — Fase 2');
    }
}
