<?php

namespace Tests\Feature;

use App\Models\Spot;
use Database\Seeders\SpotSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpotTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_overview_page_renders_seeded_spots_and_metrics(): void
    {
        $this->seed(SpotSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Kondisi Spot Nugas Hari Ini');
        $response->assertSee('Perpustakaan Baca Aksara');
    }

    public function test_directory_filters_by_category_noise_and_outlets(): void
    {
        $this->seed(SpotSeeder::class);

        $response = $this->get('/spots?category=library&noise=quiet&outlets=every_seat');

        $response->assertOk();
        $response->assertSee('Perpustakaan Baca Aksara');
        $response->assertDontSee('Kedai Rimbun Braga');
    }

    public function test_creating_a_spot_with_initial_checkin_persists_and_calculates_focus_score(): void
    {
        $response = $this->post('/spots', [
            'name' => 'Kopi Senyap Tubagus',
            'category' => 'cafe',
            'district' => 'Dago',
            'address' => 'Jl. Tubagus Ismail No. 22',
            'open_time' => '08:00',
            'close_time' => '22:00',
            'power_outlets' => 'every_seat',
            'seating_capacity' => 32,
            'ac_temp' => 'cool',
            'coffee_price_min' => 24000,
            'description' => 'Meja tenang dengan colokan di setiap kursi.',
            'include_checkin' => '1',
            'reporter_name' => 'Nauval H.',
            'vibe_tag' => 'deep_work',
            'noise_level' => 1,
            'estimated_db' => 40,
            'wifi_mbps' => 80,
            'wifi_stability' => 5,
            'outlet_availability' => 3,
            'crowd_level' => 1,
            'note' => 'Sangat hening buat coding.',
        ]);

        $spot = Spot::where('slug', 'kopi-senyap-tubagus')->firstOrFail();

        $response->assertRedirect(route('spots.show', $spot));
        $this->assertSame(1, $spot->checkins_count);
        $this->assertEquals(40.0, $spot->avg_noise_db);
        $this->assertGreaterThan(90.0, $spot->focus_score);
    }

    public function test_submitting_checkin_recalculates_spot_aggregates(): void
    {
        $this->seed(SpotSeeder::class);
        $spot = Spot::where('slug', 'gazebo-timur-taman-lansia')->firstOrFail();
        $initialCount = $spot->checkins_count;

        $response = $this->post(route('spots.checkins.store', $spot), [
            'reporter_name' => 'Tari W.',
            'vibe_tag' => 'deep_work',
            'noise_level' => 2,
            'estimated_db' => 46,
            'wifi_mbps' => 30,
            'wifi_stability' => 4,
            'outlet_availability' => 1,
            'crowd_level' => 1,
            'note' => 'Pagi masih lengang dan sejuk.',
        ]);

        $response->assertRedirect(route('spots.show', $spot));
        $spot->refresh();

        $this->assertSame($initialCount + 1, $spot->checkins_count);
        $this->assertDatabaseHas('spot_checkins', [
            'spot_id' => $spot->id,
            'reporter_name' => 'Tari W.',
            'estimated_db' => 46,
        ]);
    }

    public function test_live_checkins_feed_page_renders_and_stores_report(): void
    {
        $this->seed(SpotSeeder::class);

        $this->get('/checkins')->assertOk()->assertSee('Laporan Live Pengunjung');

        $spot = Spot::firstOrFail();
        $response = $this->post('/checkins', [
            'spot_slug' => $spot->slug,
            'reporter_name' => 'Gilang M.',
            'vibe_tag' => 'casual_laptop',
            'noise_level' => 2,
            'wifi_stability' => 4,
            'outlet_availability' => 2,
            'crowd_level' => 2,
        ]);

        $response->assertRedirect(route('spots.show', $spot));
    }
}
