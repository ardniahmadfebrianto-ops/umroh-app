<?php

namespace Tests\Feature;

use App\Models\NotificationCampaign;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\InAppNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_counts_unread_and_open_marks_read_for_owner_only(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $other = User::factory()->create(['role' => 'jamaah']);
        $notifier = app(InAppNotifier::class);
        $mine = $notifier->notify($jamaah, 'Manasik', 'Besok pukul 08.00', '/dashboard');
        $notifier->notify($other, 'Rahasia', 'Bukan milik Anda');

        $this->actingAs($jamaah)->getJson(route('inbox.feed'))
            ->assertOk()
            ->assertJsonPath('unread', 1)
            ->assertJsonCount(1, 'items');

        $this->actingAs($other)->get(route('inbox.open', $mine))->assertNotFound();
        $this->actingAs($jamaah)->get(route('inbox.open', $mine))->assertRedirect('/dashboard');

        $this->assertNotNull($mine->fresh()->read_at);
        $this->actingAs($jamaah)->getJson(route('inbox.feed'))->assertJsonPath('unread', 0);
    }

    public function test_inbox_page_renders_for_admin_and_jamaah(): void
    {
        foreach (['admin', 'jamaah'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            app(InAppNotifier::class)->notify($user, 'Judul uji', 'Isi uji', '/dashboard');

            $this->actingAs($user)->get(route('inbox.index'))
                ->assertOk()
                ->assertSee('Kotak Masuk')
                ->assertSee('Judul uji');
        }
    }

    public function test_open_never_redirects_to_external_hosts(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $n = app(InAppNotifier::class)->notify($jamaah, 'x', 'y', 'https://evil.example/phish');

        $this->actingAs($jamaah)->get(route('inbox.open', $n))->assertRedirect(route('dashboard'));
    }

    public function test_admin_is_notified_when_jamaah_confirms_attendance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $jamaah = User::factory()->create(['role' => 'jamaah', 'name' => 'Siti']);
        $campaign = NotificationCampaign::query()->create([
            'created_by' => $admin->id, 'event_type' => 'manasik', 'is_automatic' => false,
            'title' => 'Manasik', 'body' => 'Hadir?', 'url' => '/dashboard',
        ]);
        $campaign->responses()->create(['user_id' => $jamaah->id, 'response_token' => 'tok123']);

        $this->post(route('notifications.respond-token', 'tok123'), ['jawaban' => 'attending'])->assertOk();

        $notice = UserNotification::query()->where('user_id', $admin->id)->where('type', 'response')->first();
        $this->assertNotNull($notice);
        $this->assertStringContainsString('Siti bisa hadir', $notice->body);
    }
}
