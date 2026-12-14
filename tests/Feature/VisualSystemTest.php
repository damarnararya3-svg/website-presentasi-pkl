<?php

namespace Tests\Feature;

use Tests\TestCase;

class VisualSystemTest extends TestCase
{
    public function test_visual_system_specimen_renders_with_shell_and_primitives(): void
    {
        $response = $this->get('/sistem-visual');

        $response->assertOk();
        $response->assertSee('Lewati ke konten utama');
        $response->assertSee('Burgundy–Rose, dibaca seperti majalah.', false);
        $response->assertSee('id="main-content"', false);
        $response->assertSee('shell-preview', false);
        $response->assertSee('timeline-rail', false);
        $response->assertSee('Belum tersedia');
        $response->assertSee('--color-burgundy', false);
    }
}
