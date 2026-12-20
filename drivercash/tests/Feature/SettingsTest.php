<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['locale' => 'id']);
    }

    public function test_settings_hub_renders_all_categories(): void
    {
        $response = $this->actingAs($this->user)->get(route('settings.index'));

        $response->assertStatus(200);
        $response->assertSee('PREFERENSI');
        $response->assertSee('BANTUAN DAN DUKUNGAN');
        $response->assertSee('INFORMASI DAN LEGAL');
        $response->assertSee('LAINNYA');
        $response->assertSee('Tutorial Penggunaan');
        $response->assertSee('Pusat Bantuan');
        $response->assertSee('FAQ');
        $response->assertSee('Syarat dan Ketentuan');
        $response->assertSee('Kebijakan Privasi');
        $response->assertSee('Tentang DriverCash');
        $response->assertSee('Beri Rating DriverCash');
        $response->assertSee('Keluar dari Akun');
    }

    public function test_user_can_switch_language_across_supported_locales_and_persists_on_account(): void
    {
        $cases = [
            'en' => ['Settings', 'Financial Dashboard'],
            'es' => ['Configuración', 'Panel Financiero'],
            'pt' => ['Configurações', 'Painel Financeiro'],
            'fr' => ['Paramètres', 'Tableau de Bord Financier'],
            'de' => ['Einstellungen', 'Finanz-Dashboard'],
            'id' => ['Pengaturan', 'Dashboard Keuangan'],
        ];

        foreach ($cases as $locale => [$navText, $dashboardTitle]) {
            $postRes = $this->actingAs($this->user)->post(route('settings.locale'), [
                'locale' => $locale,
            ]);
            $postRes->assertRedirect(route('settings.index'));
            $postRes->assertSessionHas('drivercash_locale', $locale);
            $this->assertSame($locale, $this->user->fresh()->locale);

            // Verify without explicitly passing session — proves persistence via user account
            $dashRes = $this->actingAs($this->user->fresh())->get(route('dashboard'));
            $dashRes->assertStatus(200);
            $dashRes->assertSee($navText);
            $dashRes->assertSee($dashboardTitle);
        }
    }

    public function test_english_translation_covers_support_legal_and_crud_pages_without_indonesian_leftovers(): void
    {
        $this->user->update(['locale' => 'en']);

        $pages = [
            ['settings.tutorial', 'Record Daily Income', 'Catat Pendapatan Harian'],
            ['settings.help-center', 'App Balance Discrepancy', 'Selisih Saldo Aplikasi'],
            ['settings.faq', 'Is DriverCash only for a single ride-hailing platform?', 'Apakah DriverCash hanya untuk satu platform'],
            ['settings.terms', 'Scope of Service', 'Ruang Lingkup Layanan'],
            ['settings.privacy', 'Data Isolation', 'Isolasi'],
            ['settings.about', '6 Global Languages', '6 Bahasa Global'],
            ['settings.rating', 'Submit Rating', 'Kirim Penilaian'],
            ['incomes.index', 'Daily Income', 'Pendapatan Harian'],
            ['expenses.index', 'Operational Expenses', 'Pengeluaran Operasional'],
            ['maxim-wallet.index', 'Add Balance', 'Isi Saldo'],
            ['allocations.index', 'Money Allocation', 'Alokasi Uang'],
            ['reports.index', 'Financial Reports', 'Laporan Keuangan'],
            ['profile.edit', 'Profile Settings', 'Pengaturan Profil'],
        ];

        foreach ($pages as [$routeName, $expectedEnglish, $forbiddenIndonesian]) {
            $res = $this->actingAs($this->user->fresh())->get(route($routeName));
            $res->assertStatus(200);
            $res->assertSee($expectedEnglish);
            $res->assertDontSee($forbiddenIndonesian);
        }
    }

    public function test_all_settings_detail_pages_are_accessible(): void
    {
        $routes = [
            'settings.tutorial' => 'Tutorial Penggunaan',
            'settings.help-center' => 'Pusat Bantuan',
            'settings.faq' => 'FAQ',
            'settings.terms' => 'Syarat dan Ketentuan',
            'settings.privacy' => 'Kebijakan Privasi',
            'settings.about' => 'Tentang DriverCash',
            'settings.rating' => 'Beri Rating DriverCash',
        ];

        foreach ($routes as $routeName => $expectedHeading) {
            $response = $this->actingAs($this->user)->get(route($routeName));
            $response->assertStatus(200);
            $response->assertSee($expectedHeading);
        }
    }

    public function test_user_can_submit_rating(): void
    {
        $response = $this->actingAs($this->user)->post(route('settings.rating.store'), [
            'stars' => 5,
            'feedback' => 'Sangat membantu pencatatan harian!',
        ]);

        $response->assertRedirect(route('settings.rating'));
        $response->assertSessionHas('drivercash_last_rating');
        $response->assertSessionHas('success');
    }
}
