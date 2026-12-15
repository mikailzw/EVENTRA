<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EventraFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'admin@eventra.id',
        ]);
    }

    public function test_guest_is_redirected_to_login_and_user_can_login_and_logout(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'admin@eventra.id',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->user);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('EVENTRA')
            ->assertDontSee('SIMIK')
            ->assertDontSee('Kominfo');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_dashboard_displays_schedule_statistics_and_lists(): void
    {
        $category = Category::query()->create([
            'name' => 'Rapat',
            'description' => 'Rapat koordinasi',
        ]);

        Activity::query()->create([
            'category_id' => $category->id,
            'code' => 'EVT-001',
            'name' => 'Rapat Hari Ini',
            'activity_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location' => 'Ruang Rapat 1',
            'person_in_charge' => 'Budi',
            'status' => Activity::STATUS_BERLANGSUNG,
        ]);

        Activity::query()->create([
            'category_id' => $category->id,
            'code' => 'EVT-002',
            'name' => 'Workshop Mendatang',
            'activity_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'location' => 'Aula Utama',
            'person_in_charge' => 'Siti',
            'status' => Activity::STATUS_AKAN_DATANG,
        ]);

        Activity::query()->create([
            'category_id' => $category->id,
            'code' => 'EVT-003',
            'name' => 'Seminar Selesai',
            'activity_date' => now()->subDays(2)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'location' => 'Auditorium',
            'person_in_charge' => 'Andi',
            'status' => Activity::STATUS_SELESAI,
        ]);

        $this->actingAs($this->user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Total Kegiatan')
            ->assertSee('Kegiatan Hari Ini')
            ->assertSee('Kegiatan Mendatang')
            ->assertSee('Kegiatan Selesai')
            ->assertSee('Rapat Hari Ini')
            ->assertSee('Workshop Mendatang');
    }

    public function test_category_crud_and_delete_protection(): void
    {
        $this->actingAs($this->user);

        // Create
        $this->post('/categories', [
            'name' => 'Pelatihan',
            'description' => 'Pelatihan teknis',
        ])->assertRedirect('/categories');

        $category = Category::query()->where('name', 'Pelatihan')->firstOrFail();

        // Search
        $this->get('/categories?search=Pelatihan')
            ->assertOk()
            ->assertSee('Pelatihan');

        // Update
        $this->put("/categories/{$category->id}", [
            'name' => 'Pelatihan Teknis',
            'description' => 'Pelatihan peningkatan kapasitas',
        ])->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['name' => 'Pelatihan Teknis']);

        // Create activity using this category
        $activity = Activity::query()->create([
            'category_id' => $category->id,
            'code' => 'EVT-CAT-01',
            'name' => 'Pelatihan Laravel',
            'activity_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lab 1',
            'person_in_charge' => 'Rizky',
            'status' => Activity::STATUS_AKAN_DATANG,
        ]);

        // Prevent delete while used by activity
        $this->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Delete after activity removed
        $activity->delete();
        $this->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_can_be_deleted_when_referenced_by_legacy_items_table(): void
    {
        $this->actingAs($this->user);

        $category = Category::query()->create([
            'name' => 'Elektronik',
            'description' => 'Kategori lama',
        ]);

        $roomId = DB::table('rooms')->insertGetId([
            'name' => 'Gudang',
            'location' => 'Lantai 1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $itemId = DB::table('items')->insertGetId([
            'code' => 'ITM-001',
            'name' => 'Proyektor',
            'category_id' => $category->id,
            'room_id' => $roomId,
            'quantity' => 1,
            'condition' => 'Baik',
            'recorded_at' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->delete("/categories/{$category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('items', [
            'id' => $itemId,
            'category_id' => null,
        ]);
    }

    public function test_activity_crud_validation_search_and_filters(): void
    {
        $this->actingAs($this->user);

        $rapat = Category::query()->create(['name' => 'Rapat']);
        $seminar = Category::query()->create(['name' => 'Seminar']);

        // Validation error: end_time before start_time
        $this->post('/activities', [
            'code' => 'EVT-VAL-01',
            'name' => 'Kegiatan Invalid',
            'category_id' => $rapat->id,
            'activity_date' => '2026-12-20',
            'start_time' => '14:00',
            'end_time' => '12:00',
            'location' => 'Ruang A',
            'person_in_charge' => 'Dewi',
            'status' => Activity::STATUS_AKAN_DATANG,
        ])->assertSessionHasErrors('end_time');

        // Store valid activity
        $this->post('/activities', [
            'code' => 'EVT-ACT-01',
            'name' => 'Rapat Evaluasi Akhir Tahun',
            'category_id' => $rapat->id,
            'activity_date' => '2026-12-20',
            'start_time' => '09:00',
            'end_time' => '11:30',
            'location' => 'Ruang Rapat Utama',
            'person_in_charge' => 'Budi Santoso',
            'status' => Activity::STATUS_AKAN_DATANG,
            'description' => 'Evaluasi kinerja tahunan.',
        ])->assertRedirect('/activities');

        $activity = Activity::query()->where('code', 'EVT-ACT-01')->firstOrFail();

        // Store second activity for filter testing
        Activity::query()->create([
            'category_id' => $seminar->id,
            'code' => 'EVT-ACT-02',
            'name' => 'Seminar Keamanan Informasi',
            'activity_date' => '2026-12-25',
            'start_time' => '13:00',
            'end_time' => '16:00',
            'location' => 'Auditorium',
            'person_in_charge' => 'Siti',
            'status' => Activity::STATUS_SELESAI,
        ]);

        // Show detail
        $this->get("/activities/{$activity->id}")
            ->assertOk()
            ->assertSee('Rapat Evaluasi Akhir Tahun')
            ->assertSee('Budi Santoso');

        // Search & Filter by date, category, status
        $this->get('/activities?search=Evaluasi')
            ->assertOk()
            ->assertSee('Rapat Evaluasi Akhir Tahun')
            ->assertDontSee('Seminar Keamanan Informasi');

        $this->get("/activities?date=2026-12-25&category_id={$seminar->id}&status=Selesai")
            ->assertOk()
            ->assertSee('Seminar Keamanan Informasi')
            ->assertDontSee('Rapat Evaluasi Akhir Tahun');

        // Update
        $this->put("/activities/{$activity->id}", [
            'code' => 'EVT-ACT-01',
            'name' => 'Rapat Evaluasi Akhir Tahun (Revisi)',
            'category_id' => $rapat->id,
            'activity_date' => '2026-12-21',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'location' => 'Ruang Rapat Pimpinan',
            'person_in_charge' => 'Budi Santoso',
            'status' => Activity::STATUS_BERLANGSUNG,
            'description' => 'Diperbarui.',
        ])->assertRedirect('/activities');

        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'name' => 'Rapat Evaluasi Akhir Tahun (Revisi)',
            'status' => Activity::STATUS_BERLANGSUNG,
        ]);

        // Delete
        $this->delete("/activities/{$activity->id}")
            ->assertRedirect('/activities')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
    }

    public function test_calendar_and_reports_pages_work_with_filters(): void
    {
        $this->actingAs($this->user);

        $category = Category::query()->create(['name' => 'Workshop']);

        Activity::query()->create([
            'category_id' => $category->id,
            'code' => 'EVT-CAL-01',
            'name' => 'Workshop Desain Sistem',
            'activity_date' => '2026-12-15',
            'start_time' => '09:00',
            'end_time' => '15:00',
            'location' => 'Ruang Kreatif',
            'person_in_charge' => 'Nadia',
            'status' => Activity::STATUS_AKAN_DATANG,
        ]);

        Activity::query()->create([
            'category_id' => $category->id,
            'code' => 'EVT-CAL-02',
            'name' => 'Workshop Lama',
            'activity_date' => '2026-11-10',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Ruang Kreatif',
            'person_in_charge' => 'Nadia',
            'status' => Activity::STATUS_SELESAI,
        ]);

        // Calendar for December 2026
        $this->get('/calendar?month=12&year=2026')
            ->assertOk()
            ->assertSee('Workshop Desain Sistem')
            ->assertDontSee('Workshop Lama');

        // Reports with date range, category, and status filters
        $this->get("/reports?start_date=2026-12-01&end_date=2026-12-31&category_id={$category->id}&status=Akan+Datang")
            ->assertOk()
            ->assertSee('Workshop Desain Sistem')
            ->assertDontSee('Workshop Lama');
    }
}
