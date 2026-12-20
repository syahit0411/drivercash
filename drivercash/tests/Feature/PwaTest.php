<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaTest extends TestCase
{
    public function test_manifest_json_is_valid_and_accessible(): void
    {
        $manifestPath = public_path('manifest.json');
        $this->assertFileExists($manifestPath);

        $json = json_decode(file_get_contents($manifestPath), true);
        $this->assertIsArray($json);
        $this->assertSame('DriverCash', $json['name']);
        $this->assertSame('DriverCash', $json['short_name']);
        $this->assertSame('standalone', $json['display']);
        $this->assertSame('#111827', $json['theme_color']);
        $this->assertSame('#111827', $json['background_color']);
        $this->assertSame('/', $json['start_url']);
        $this->assertNotEmpty($json['icons']);

        $sizes = array_column($json['icons'], 'sizes');
        $this->assertContains('192x192', $sizes);
        $this->assertContains('512x512', $sizes);
    }

    public function test_service_worker_file_exists_and_implements_security(): void
    {
        $swPath = public_path('sw.js');
        $this->assertFileExists($swPath);

        $content = file_get_contents($swPath);
        $this->assertStringContainsString('drivercash-static-v1', $content);
        $this->assertStringContainsString('/offline', $content);
        $this->assertStringContainsString('navigate', $content);
    }

    public function test_offline_page_returns_ok(): void
    {
        $response = $this->get(route('offline'));
        $response->assertStatus(200);
        $response->assertSee('DriverCash');
        $response->assertSee('Koneksi Sedang Terputus');
    }

    public function test_pwa_icons_exist_on_disk(): void
    {
        $this->assertFileExists(public_path('icons/icon-192x192.png'));
        $this->assertFileExists(public_path('icons/icon-512x512.png'));
        $this->assertFileExists(public_path('icons/apple-touch-icon.png'));
        $this->assertFileExists(public_path('apple-touch-icon.png'));
    }

    public function test_guest_pages_contain_manifest_link_and_meta(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('/manifest.json');
        $response->assertSee('#111827');
        $response->assertSee('/sw.js');
    }
}

