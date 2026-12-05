<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_not_found_page_is_custom(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Ke dashboard');
    }

    public function test_forbidden_page_is_custom_for_jamaah_opening_admin_area(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah']);

        $this->actingAs($jamaah)->get(route('admin.packages'))
            ->assertForbidden()
            ->assertSee('Akses ditolak');
    }

    public function test_server_error_page_hides_exception_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/uji-error', fn () => throw new \RuntimeException('rahasia-internal'));

        $this->get('/uji-error')
            ->assertStatus(500)
            ->assertSee('Terjadi kesalahan pada server')
            ->assertSee('Muat ulang halaman')
            ->assertDontSee('rahasia-internal');
    }

    public function test_page_expired_and_too_many_requests_pages_render(): void
    {
        Route::get('/uji-419', fn () => abort(419));
        Route::get('/uji-429', fn () => abort(429));

        $this->get('/uji-419')->assertStatus(419)->assertSee('Sesi telah berakhir');
        $this->get('/uji-429')->assertStatus(429)->assertSee('Terlalu banyak permintaan');
    }
}
