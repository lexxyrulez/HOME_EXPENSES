<?php

namespace Tests\Feature;

use Tests\TestCase;

class InstallAppTest extends TestCase
{
    public function test_login_page_offers_app_installation(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Install app')
            ->assertSee('Add to Home Screen')
            ->assertSee('Open your browser menu')
            ->assertSee('apple-touch-icon.png')
            ->assertSee('app.js?v='.filemtime(public_path('app.js')));
    }

    public function test_manifest_icons_exist_at_their_declared_sizes(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path($icon['src']));

            if ($icon['type'] === 'image/png') {
                [$width, $height] = getimagesize(public_path($icon['src']));
                $this->assertSame($icon['sizes'], "{$width}x{$height}");
            }
        }
    }
}
