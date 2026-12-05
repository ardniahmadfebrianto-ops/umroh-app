<?php

namespace Tests\Feature;

use App\Models\NotificationCampaign;
use App\Models\NotificationResponse;
use App\Models\Package;
use App\Models\PackageOrder;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppBroadcastTest extends TestCase
{
    use RefreshDatabase;

    public function test_phone_numbers_are_normalized(): void
    {
        $this->assertSame('628123456789', WhatsAppService::normalize('0812-3456-789'));
        $this->assertSame('628123456789', WhatsAppService::normalize('+62 812 3456 789'));
        $this->assertNull(WhatsAppService::normalize('12345'));
        $this->assertNull(WhatsAppService::normalize(null));
    }

    public function test_admin_broadcast_reaches_every_jamaah_with_a_phone_and_fills_their_data(): void
    {
        config(['services.fonnte.token' => 'test-token']);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true])]);

        $admin = User::factory()->create(['role' => 'admin']);
        $siti = User::factory()->create(['role' => 'jamaah', 'name' => 'Siti', 'phone' => '081234567890']);
        $budi = User::factory()->create(['role' => 'jamaah', 'name' => 'Budi', 'phone' => '081298765432']);
        User::factory()->create(['role' => 'jamaah', 'name' => 'Tanpa Kontak', 'phone' => null]);

        $this->actingAs($admin)->post(route('admin.notifications.send'), [
            'title' => 'Info manasik',
            'body' => 'Halo {nama}, manasik segera dimulai.',
            'audience' => 'all',
        ])->assertRedirect();

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $r) => $r['target'] === '6281234567890' && str_contains($r['message'], 'Halo Siti'));
        Http::assertSent(fn (Request $r) => $r['target'] === '6281298765432' && str_contains($r['message'], 'Halo Budi'));
        $this->assertSame(2, NotificationResponse::query()->where('whatsapp_status', 'sent')->count());
        $this->assertSame(['sent'], NotificationResponse::query()->where('user_id', $siti->id)->pluck('whatsapp_status')->all());
    }

    public function test_admin_can_send_only_to_selected_jamaah(): void
    {
        config(['services.fonnte.token' => 'test-token']);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true])]);

        $admin = User::factory()->create(['role' => 'admin']);
        $siti = User::factory()->create(['role' => 'jamaah', 'name' => 'Siti', 'phone' => '081234567890']);
        User::factory()->create(['role' => 'jamaah', 'name' => 'Budi', 'phone' => '081298765432']);
        $tanpaKontak = User::factory()->create(['role' => 'jamaah', 'name' => 'Tanpa Kontak', 'phone' => null]);

        $this->actingAs($admin)->post(route('admin.notifications.send'), [
            'title' => 'Info',
            'body' => 'Halo {nama}',
            'audience' => 'selected',
            'user_ids' => [$siti->id, $tanpaKontak->id],
        ])->assertRedirect()->assertSessionHas('status', fn ($m) => str_contains($m, '1 jamaah terpilih') && str_contains($m, '1 lainnya belum bisa dijangkau'));

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $r) => $r['target'] === '6281234567890' && str_contains($r['message'], 'Halo Siti'));
    }

    public function test_selected_audience_requires_at_least_one_jamaah(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.notifications.send'), [
            'title' => 'Info',
            'body' => 'Halo',
            'audience' => 'selected',
        ])->assertSessionHasErrors('user_ids');
    }

    public function test_compose_modal_lists_jamaah_and_templates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'jamaah', 'name' => 'Siti Aminah', 'phone' => '081234567890']);

        $this->actingAs($admin)->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Pilih jamaah')
            ->assertSee('Pengingat manasik')
            ->assertSee('name="user_ids[]"', false);
    }

    public function test_broadcast_to_all_can_be_limited_to_jamaah_with_approved_orders(): void
    {
        config(['services.fonnte.token' => 'test-token']);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true])]);

        $admin = User::factory()->create(['role' => 'admin']);
        $siti = User::factory()->create(['role' => 'jamaah', 'name' => 'Siti', 'phone' => '081234567890']);
        User::factory()->create(['role' => 'jamaah', 'name' => 'Budi', 'phone' => '081298765432']);
        $package = Package::query()->create(['name' => 'Umroh Reguler', 'price' => 1, 'description' => 'x', 'duration_days' => 9]);
        $departure = $package->departures()->create(['departure_date' => now()->addMonth()->toDateString(), 'quota' => 5]);
        PackageOrder::query()->create(['user_id' => $siti->id, 'package_id' => $package->id, 'package_departure_id' => $departure->id, 'traveler_count' => 1, 'total_price' => 1, 'status' => 'approved']);

        $this->actingAs($admin)->post(route('admin.notifications.send'), [
            'title' => 'Info {paket}',
            'body' => 'Halo {nama}, paket {paket} berangkat {tanggal_berangkat}.',
            'audience' => 'all',
            'only_approved' => '1',
        ])->assertSessionHas('status', fn ($m) => str_contains($m, '1 jamaah yang pendaftarannya sudah disetujui'));

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $r) => $r['target'] === '6281234567890'
            && str_contains($r['message'], 'Halo Siti, paket Umroh Reguler berangkat '.$departure->departure_date->format('d-m-Y')));
    }

    public function test_confirmation_page_fills_in_the_jamaah_name_and_package(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $siti = User::factory()->create(['role' => 'jamaah', 'name' => 'Siti Aminah', 'phone' => null]);
        $package = Package::query()->create(['name' => 'Umroh Reguler', 'price' => 1, 'description' => 'x', 'duration_days' => 9]);
        $departure = $package->departures()->create(['departure_date' => now()->addMonth()->toDateString(), 'quota' => 5]);
        PackageOrder::query()->create(['user_id' => $siti->id, 'package_id' => $package->id, 'package_departure_id' => $departure->id, 'traveler_count' => 1, 'total_price' => 1, 'status' => 'approved']);

        $campaign = NotificationCampaign::query()->create([
            'created_by' => $admin->id, 'event_type' => 'departure', 'is_automatic' => false,
            'title' => 'Pengingat {paket}', 'body' => 'Halo {nama}, berangkat {tanggal_berangkat}.', 'url' => '/dashboard',
        ]);
        $response = $campaign->responses()->create(['user_id' => $siti->id, 'response_token' => str_repeat('a', 64)]);

        $this->get(route('notifications.confirm-token', $response->response_token))
            ->assertOk()
            ->assertSee('Pengingat Umroh Reguler')
            ->assertSee('Halo Siti Aminah, berangkat '.$departure->departure_date->format('d-m-Y'))
            ->assertDontSee('{nama}', false);
    }
}
