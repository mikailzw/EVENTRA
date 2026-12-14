<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@eventra.id'],
            [
                'name' => 'Administrator EVENTRA',
                'password' => Hash::make('password'),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'simik@gmail.com'],
            [
                'name' => 'Admin SIMIK',
                'password' => Hash::make('simik123'),
            ]
        );

        $categoriesData = [
            [
                'name' => 'Rapat',
                'description' => 'Rapat koordinasi internal, evaluasi, dan pembahasan program kerja.',
            ],
            [
                'name' => 'Pelatihan',
                'description' => 'Pelatihan teknis, peningkatan kapasitas, dan bimbingan keterampilan.',
            ],
            [
                'name' => 'Seminar',
                'description' => 'Seminar tematik, diskusi panel, dan pemaparan materi oleh narasumber.',
            ],
            [
                'name' => 'Workshop',
                'description' => 'Lokakarya praktik langsung dan penyusunan dokumen atau produk kerja.',
            ],
            [
                'name' => 'Sosialisasi',
                'description' => 'Sosialisasi kebijakan, sistem baru, dan penyampaian informasi publik.',
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Kegiatan operasional dan agenda lainnya di luar kategori utama.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $categoryData) {
            $categories[$categoryData['name']] = Category::query()->firstOrCreate(
                ['name' => $categoryData['name']],
                $categoryData
            );
        }

        $today = now();

        $activitiesData = [
            [
                'code' => 'EVT-2026-001',
                'name' => 'Rapat Koordinasi Mingguan Tim Operasional',
                'category_id' => $categories['Rapat']->id,
                'activity_date' => $today->copy()->toDateString(),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'location' => 'Ruang Rapat Utama Lantai 2',
                'person_in_charge' => 'Budi Santoso',
                'status' => Activity::STATUS_BERLANGSUNG,
                'description' => 'Pembahasan progres mingguan dan pembagian tugas operasional.',
            ],
            [
                'code' => 'EVT-2026-002',
                'name' => 'Pelatihan Manajemen Proyek Digital',
                'category_id' => $categories['Pelatihan']->id,
                'activity_date' => $today->copy()->addDays(2)->toDateString(),
                'start_time' => '08:30',
                'end_time' => '15:30',
                'location' => 'Aula Pelatihan Gedung B',
                'person_in_charge' => 'Siti Rahmawati',
                'status' => Activity::STATUS_AKAN_DATANG,
                'description' => 'Pelatihan penggunaan alat kolaborasi dan pelacakan jadwal proyek.',
            ],
            [
                'code' => 'EVT-2026-003',
                'name' => 'Seminar Transformasi Layanan Publik Modern',
                'category_id' => $categories['Seminar']->id,
                'activity_date' => $today->copy()->addDays(5)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '13:00',
                'location' => 'Auditorium Nusantara',
                'person_in_charge' => 'Andi Wijaya',
                'status' => Activity::STATUS_AKAN_DATANG,
                'description' => 'Seminar nasional bersama praktisi layanan publik dan tata kelola.',
            ],
            [
                'code' => 'EVT-2026-004',
                'name' => 'Workshop Penyusunan SOP & Dokumentasi Kerja',
                'category_id' => $categories['Workshop']->id,
                'activity_date' => $today->copy()->addDays(8)->toDateString(),
                'start_time' => '10:00',
                'end_time' => '16:00',
                'location' => 'Ruang Workshop Lantai 3',
                'person_in_charge' => 'Dewi Lestari',
                'status' => Activity::STATUS_AKAN_DATANG,
                'description' => 'Penyusunan standar operasional prosedur untuk seluruh divisi.',
            ],
            [
                'code' => 'EVT-2026-005',
                'name' => 'Sosialisasi Sistem Informasi Jadwal EVENTRA',
                'category_id' => $categories['Sosialisasi']->id,
                'activity_date' => $today->copy()->subDays(3)->toDateString(),
                'start_time' => '13:00',
                'end_time' => '15:00',
                'location' => 'Ruang Serbaguna Lantai 1',
                'person_in_charge' => 'Rizky Pratama',
                'status' => Activity::STATUS_SELESAI,
                'description' => 'Pengenalan fitur pencatatan, kalender, dan pelaporan kegiatan pada EVENTRA.',
            ],
            [
                'code' => 'EVT-2026-006',
                'name' => 'Evaluasi Anggaran Triwulan',
                'category_id' => $categories['Rapat']->id,
                'activity_date' => $today->copy()->subDays(7)->toDateString(),
                'start_time' => '09:30',
                'end_time' => '12:00',
                'location' => 'Ruang Rapat Pimpinan',
                'person_in_charge' => 'Hendra Kusuma',
                'status' => Activity::STATUS_SELESAI,
                'description' => 'Evaluasi realisasi anggaran kegiatan triwulan berjalan.',
            ],
            [
                'code' => 'EVT-2026-007',
                'name' => 'Kunjungan Lapangan & Monitoring Mitra',
                'category_id' => $categories['Lainnya']->id,
                'activity_date' => $today->copy()->addDays(1)->toDateString(),
                'start_time' => '14:00',
                'end_time' => '16:30',
                'location' => 'Kantor Mitra Wilayah Timur',
                'person_in_charge' => 'Nadia Putri',
                'status' => Activity::STATUS_DIBATALKAN,
                'description' => 'Ditunda menunggu konfirmasi jadwal dari pihak mitra.',
            ],
        ];

        foreach ($activitiesData as $activityData) {
            Activity::query()->firstOrCreate(
                ['code' => $activityData['code']],
                $activityData
            );
        }
    }
}
