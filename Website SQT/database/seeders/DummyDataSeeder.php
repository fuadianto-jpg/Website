<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('PRAGMA foreign_keys=OFF;');

        // =========================================================
        // 4 BATCH (sesuai kondisi: upcoming, active, completed, recert)
        // =========================================================
        $batches = [
            [
                'id' => 101,
                'batch_type' => 'certification',
                'method' => 'MT',
                'bundle_methods' => null,
                'training_dates' => json_encode(['2026-06-10', '2026-06-11', '2026-06-12']),
                'level' => 'Level I',
                'start_date' => '2026-06-10',
                'end_date' => '2026-06-15',
                'location' => 'Gedung BPPT, Jakarta',
                'price' => 3500000,
                'quota' => 15,
                'status' => 'Upcoming',
                'lecture' => 'Dr. Budi Santoso',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 102,
                'batch_type' => 'certification',
                'method' => 'PT',
                'bundle_methods' => null,
                'training_dates' => json_encode(['2026-05-20', '2026-05-21', '2026-05-22']),
                'level' => 'Level II',
                'start_date' => '2026-05-20',
                'end_date' => '2026-05-25',
                'location' => 'Politeknik Negeri Bandung',
                'price' => 4500000,
                'quota' => 10,
                'status' => 'Ongoing',
                'lecture' => 'Ir. Siti Rahayu, M.T.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 103,
                'batch_type' => 'certification',
                'method' => 'UT',
                'bundle_methods' => null,
                'training_dates' => json_encode(['2026-04-01', '2026-04-02', '2026-04-03']),
                'level' => 'Level I',
                'start_date' => '2026-04-01',
                'end_date' => '2026-04-07',
                'location' => 'ITS Surabaya',
                'price' => 3800000,
                'quota' => 12,
                'status' => 'Completed',
                'lecture' => 'Prof. Ahmad Fauzi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 104,
                'batch_type' => 'recertification',
                'method' => 'RT',
                'bundle_methods' => null,
                'training_dates' => json_encode(['2026-07-01', '2026-07-02']),
                'level' => 'Level I',
                'start_date' => '2026-07-01',
                'end_date' => '2026-07-03',
                'location' => 'Balai Latihan Kerja Medan',
                'price' => 2800000,
                'quota' => 8,
                'status' => 'Upcoming',
                'lecture' => 'Dr. Rizky Pratama',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('batches')->insert($batches);

        // =========================================================
        // 10 USERS + PARTICIPANTS
        // =========================================================
        $participants = [
            ['name' => 'Ahmad Rifai',       'phone' => '081234567801', 'company' => 'PT Baja Nusantara',    'email' => 'ahmad.rifai@example.com'],
            ['name' => 'Dewi Kusuma',       'phone' => '081234567802', 'company' => 'PT Krakatau Steel',    'email' => 'dewi.kusuma@example.com'],
            ['name' => 'Hendra Wijaya',     'phone' => '081234567803', 'company' => 'CV Maju Jaya',         'email' => 'hendra.wijaya@example.com'],
            ['name' => 'Sari Anggraini',    'phone' => '081234567804', 'company' => 'PT Industri Makmur',   'email' => 'sari.anggraini@example.com'],
            ['name' => 'Budi Setiawan',     'phone' => '081234567805', 'company' => 'PT Pertamina',         'email' => 'budi.setiawan@example.com'],
            ['name' => 'Fitria Handayani',  'phone' => '081234567806', 'company' => 'PT PLN',               'email' => 'fitria.handayani@example.com'],
            ['name' => 'Rendi Kurniawan',   'phone' => '081234567807', 'company' => 'PT Wijaya Karya',      'email' => 'rendi.kurniawan@example.com'],
            ['name' => 'Novia Sari',        'phone' => '081234567808', 'company' => 'PT Waskita Karya',     'email' => 'novia.sari@example.com'],
            ['name' => 'Dimas Prabowo',     'phone' => '081234567809', 'company' => 'PT Astra Internasional','email' => 'dimas.prabowo@example.com'],
            ['name' => 'Laila Rahmawati',   'phone' => '081234567810', 'company' => 'PT Aneka Tambang',     'email' => 'laila.rahmawati@example.com'],
        ];

        $userIds = [];
        $participantIds = [];

        foreach ($participants as $i => $p) {
            $userId = DB::table('users')->insertGetId([
                'name' => $p['name'],
                'email' => $p['email'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $userIds[] = $userId;

            // Assign 'Participant' role via model_has_roles
            $roleId = DB::table('roles')->where('name', 'Participant')->value('id');
            if ($roleId) {
                DB::table('model_has_roles')->insert([
                    'role_id' => $roleId,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $userId,
                ]);
            }

            $participantId = DB::table('participants')->insertGetId([
                'user_id' => $userId,
                'name' => $p['name'],
                'phone' => $p['phone'],
                'company_name' => $p['company'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $participantIds[] = $participantId;
        }

        // =========================================================
        // REGISTRATIONS dengan berbagai status sesuai alur:
        //
        // Alur: daftar → verifikasi dok → bayar → verifikasi bayar
        //       → masuk batch → ujian → lulus/tidak lulus
        // =========================================================

        $invoiceCounter = 1001;
        $registrationCounter = 2001;
        $certCounter = 3001;

        // Helper untuk buat nomor registrasi
        $regNum = function() use (&$registrationCounter) {
            return 'REG/' . date('Y') . '/' . str_pad($registrationCounter++, 5, '0', STR_PAD_LEFT);
        };
        $invNum = function() use (&$invoiceCounter) {
            return 'INV/' . date('Y') . '/' . str_pad($invoiceCounter++, 5, '0', STR_PAD_LEFT);
        };
        $certNum = function() use (&$certCounter) {
            return 'CERT/NDT/' . date('Y') . '/' . str_pad($certCounter++, 5, '0', STR_PAD_LEFT);
        };

        // ─────────────────────────────────────────────────────────
        // BATCH 103 (COMPLETED - UT Level I) → Peserta 1-4 → sudah lulus/tidak lulus
        // ─────────────────────────────────────────────────────────

        // Peserta 1: LULUS - skor 85, sertifikat sudah ada
        $r1 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[0],
            'batch_id' => 103,
            'registration_type' => 'certification',
            'method' => 'UT',
            'level' => 'Level I',
            'registration_number' => $regNum(),
            'payment_type' => 'perusahaan',
            'status' => 'lunas',
            'passing_status' => 'lulus',
            'attendance_completed' => 1,
            'score' => 85,
            'shade_of_grey_score' => 7,
            'color_blindness_score' => 98,
            'near_vision_score' => 1,
            'near_vision_corrected' => 0,
            'certificate_number' => $certNum(),
            'created_at' => '2026-03-25 09:00:00',
            'updated_at' => '2026-04-08 15:00:00',
        ]);
        $inv1 = DB::table('invoices')->insertGetId([
            'registration_id' => $r1,
            'participant_id' => $participantIds[0],
            'invoice_number' => $invNum(),
            'amount' => 3800000,
            'status' => 'paid',
            'created_at' => '2026-03-25 09:10:00',
            'updated_at' => '2026-03-28 10:00:00',
        ]);
        DB::table('registrations')->where('id', $r1)->update(['invoice_id' => $inv1]);

        // Peserta 2: LULUS - skor 78
        $r2 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[1],
            'batch_id' => 103,
            'registration_type' => 'certification',
            'method' => 'UT',
            'level' => 'Level I',
            'registration_number' => $regNum(),
            'payment_type' => 'pribadi',
            'status' => 'lunas',
            'passing_status' => 'lulus',
            'attendance_completed' => 1,
            'score' => 78,
            'shade_of_grey_score' => 8,
            'color_blindness_score' => 95,
            'near_vision_score' => 1,
            'near_vision_corrected' => 0,
            'certificate_number' => $certNum(),
            'created_at' => '2026-03-26 10:00:00',
            'updated_at' => '2026-04-08 15:00:00',
        ]);
        $inv2 = DB::table('invoices')->insertGetId([
            'registration_id' => $r2,
            'participant_id' => $participantIds[1],
            'invoice_number' => $invNum(),
            'amount' => 3800000,
            'status' => 'paid',
            'created_at' => '2026-03-26 10:10:00',
            'updated_at' => '2026-03-29 11:00:00',
        ]);
        DB::table('registrations')->where('id', $r2)->update(['invoice_id' => $inv2]);

        // Peserta 3: TIDAK LULUS - skor 55
        $r3 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[2],
            'batch_id' => 103,
            'registration_type' => 'certification',
            'method' => 'UT',
            'level' => 'Level I',
            'registration_number' => $regNum(),
            'payment_type' => 'perusahaan',
            'status' => 'lunas',
            'passing_status' => 'tidak_lulus',
            'attendance_completed' => 1,
            'score' => 55,
            'shade_of_grey_score' => 6,
            'color_blindness_score' => 90,
            'near_vision_score' => 2,
            'near_vision_corrected' => 1,
            'certificate_number' => null,
            'created_at' => '2026-03-27 08:00:00',
            'updated_at' => '2026-04-08 15:00:00',
        ]);
        $inv3 = DB::table('invoices')->insertGetId([
            'registration_id' => $r3,
            'participant_id' => $participantIds[2],
            'invoice_number' => $invNum(),
            'amount' => 3800000,
            'status' => 'paid',
            'created_at' => '2026-03-27 08:10:00',
            'updated_at' => '2026-03-30 09:00:00',
        ]);
        DB::table('registrations')->where('id', $r3)->update(['invoice_id' => $inv3]);

        // Peserta 4: LULUS - skor 91
        $r4 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[3],
            'batch_id' => 103,
            'registration_type' => 'certification',
            'method' => 'UT',
            'level' => 'Level I',
            'registration_number' => $regNum(),
            'payment_type' => 'pribadi',
            'status' => 'lunas',
            'passing_status' => 'lulus',
            'attendance_completed' => 1,
            'score' => 91,
            'shade_of_grey_score' => 9,
            'color_blindness_score' => 99,
            'near_vision_score' => 1,
            'near_vision_corrected' => 0,
            'certificate_number' => $certNum(),
            'created_at' => '2026-03-28 09:00:00',
            'updated_at' => '2026-04-08 15:00:00',
        ]);
        $inv4 = DB::table('invoices')->insertGetId([
            'registration_id' => $r4,
            'participant_id' => $participantIds[3],
            'invoice_number' => $invNum(),
            'amount' => 3800000,
            'status' => 'paid',
            'created_at' => '2026-03-28 09:10:00',
            'updated_at' => '2026-03-31 10:00:00',
        ]);
        DB::table('registrations')->where('id', $r4)->update(['invoice_id' => $inv4]);

        // ─────────────────────────────────────────────────────────
        // BATCH 102 (ONGOING - PT Level II) → Peserta 5-7 → sudah lunas, dalam proses ujian
        // ─────────────────────────────────────────────────────────

        // Peserta 5: Sudah lunas, hadir, belum ada hasil ujian
        $r5 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[4],
            'batch_id' => 102,
            'registration_type' => 'certification',
            'method' => 'PT',
            'level' => 'Level II',
            'registration_number' => $regNum(),
            'payment_type' => 'perusahaan',
            'status' => 'lunas',
            'passing_status' => 'pending',
            'attendance_completed' => 1,
            'score' => null,
            'shade_of_grey_score' => 8,
            'color_blindness_score' => 96,
            'near_vision_score' => 1,
            'near_vision_corrected' => 0,
            'created_at' => '2026-05-05 10:00:00',
            'updated_at' => '2026-05-20 08:00:00',
        ]);
        $inv5 = DB::table('invoices')->insertGetId([
            'registration_id' => $r5,
            'participant_id' => $participantIds[4],
            'invoice_number' => $invNum(),
            'amount' => 4500000,
            'status' => 'paid',
            'created_at' => '2026-05-05 10:15:00',
            'updated_at' => '2026-05-08 11:00:00',
        ]);
        DB::table('registrations')->where('id', $r5)->update(['invoice_id' => $inv5]);

        // Peserta 6: Sudah lunas, belum hadir
        $r6 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[5],
            'batch_id' => 102,
            'registration_type' => 'certification',
            'method' => 'PT',
            'level' => 'Level II',
            'registration_number' => $regNum(),
            'payment_type' => 'pribadi',
            'status' => 'lunas',
            'passing_status' => 'pending',
            'attendance_completed' => 0,
            'score' => null,
            'created_at' => '2026-05-06 11:00:00',
            'updated_at' => '2026-05-09 09:00:00',
        ]);
        $inv6 = DB::table('invoices')->insertGetId([
            'registration_id' => $r6,
            'participant_id' => $participantIds[5],
            'invoice_number' => $invNum(),
            'amount' => 4500000,
            'status' => 'paid',
            'created_at' => '2026-05-06 11:15:00',
            'updated_at' => '2026-05-09 09:00:00',
        ]);
        DB::table('registrations')->where('id', $r6)->update(['invoice_id' => $inv6]);

        // Peserta 7: Invoice belum dibayar (menunggu pembayaran)
        $r7 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[6],
            'batch_id' => 102,
            'registration_type' => 'certification',
            'method' => 'PT',
            'level' => 'Level II',
            'registration_number' => $regNum(),
            'payment_type' => 'perusahaan',
            'status' => 'menunggu_pembayaran',
            'passing_status' => 'pending',
            'attendance_completed' => 0,
            'score' => null,
            'created_at' => '2026-05-10 14:00:00',
            'updated_at' => '2026-05-10 14:00:00',
        ]);
        $inv7 = DB::table('invoices')->insertGetId([
            'registration_id' => $r7,
            'participant_id' => $participantIds[6],
            'invoice_number' => $invNum(),
            'amount' => 4500000,
            'status' => 'unpaid',
            'created_at' => '2026-05-10 14:05:00',
            'updated_at' => '2026-05-10 14:05:00',
        ]);
        DB::table('registrations')->where('id', $r7)->update(['invoice_id' => $inv7]);

        // ─────────────────────────────────────────────────────────
        // BATCH 101 (UPCOMING - MT Level I) → Peserta 8-9 → menunggu verifikasi dokumen
        // ─────────────────────────────────────────────────────────

        // Peserta 8: Baru daftar, menunggu verifikasi dokumen
        $r8 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[7],
            'batch_id' => 101,
            'registration_type' => 'certification',
            'method' => 'MT',
            'level' => 'Level I',
            'registration_number' => $regNum(),
            'payment_type' => 'perusahaan',
            'status' => 'menunggu_verifikasi',
            'passing_status' => 'pending',
            'attendance_completed' => 0,
            'score' => null,
            'created_at' => '2026-05-30 09:00:00',
            'updated_at' => '2026-05-30 09:00:00',
        ]);
        $inv8 = DB::table('invoices')->insertGetId([
            'registration_id' => $r8,
            'participant_id' => $participantIds[7],
            'invoice_number' => $invNum(),
            'amount' => 3500000,
            'status' => 'unpaid',
            'created_at' => '2026-05-30 09:05:00',
            'updated_at' => '2026-05-30 09:05:00',
        ]);
        DB::table('registrations')->where('id', $r8)->update(['invoice_id' => $inv8]);

        // Peserta 9: Mendaftar dengan metode pilihan sendiri (belum assign batch)
        $r9 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[8],
            'batch_id' => null,
            'registration_type' => 'certification',
            'proposed_date' => '2026-07-01',
            'method' => 'MT',
            'level' => 'Level I',
            'registration_number' => $regNum(),
            'payment_type' => 'pribadi',
            'status' => 'menunggu_verifikasi',
            'passing_status' => 'pending',
            'attendance_completed' => 0,
            'score' => null,
            'created_at' => '2026-05-31 13:00:00',
            'updated_at' => '2026-05-31 13:00:00',
        ]);
        $inv9 = DB::table('invoices')->insertGetId([
            'registration_id' => $r9,
            'participant_id' => $participantIds[8],
            'invoice_number' => $invNum(),
            'amount' => 3500000,
            'status' => 'unpaid',
            'created_at' => '2026-05-31 13:05:00',
            'updated_at' => '2026-05-31 13:05:00',
        ]);
        DB::table('registrations')->where('id', $r9)->update(['invoice_id' => $inv9]);

        // ─────────────────────────────────────────────────────────
        // BATCH 104 (UPCOMING - RT Recertification) → Peserta 10 → Recertification
        // ─────────────────────────────────────────────────────────

        // Peserta 10: Recertification - sudah punya sertifikat sebelumnya
        $r10 = DB::table('registrations')->insertGetId([
            'participant_id' => $participantIds[9],
            'batch_id' => 104,
            'registration_type' => 'recertification',
            'method' => 'RT',
            'level' => 'Level I',
            'registration_number' => $regNum(),
            'payment_type' => 'perusahaan',
            'status' => 'lunas',
            'passing_status' => 'pending',
            'attendance_completed' => 0,
            'score' => null,
            'initial_training_start' => '2021-03-01',
            'initial_training_end' => '2021-03-07',
            'previous_training_note' => 'Sertifikasi awal dari BPMIGAS, Jakarta 2021',
            'created_at' => '2026-06-01 08:00:00',
            'updated_at' => '2026-06-03 10:00:00',
        ]);
        $inv10 = DB::table('invoices')->insertGetId([
            'registration_id' => $r10,
            'participant_id' => $participantIds[9],
            'invoice_number' => $invNum(),
            'amount' => 2800000,
            'status' => 'paid',
            'created_at' => '2026-06-01 08:10:00',
            'updated_at' => '2026-06-03 10:00:00',
        ]);
        DB::table('registrations')->where('id', $r10)->update(['invoice_id' => $inv10]);

        DB::statement('PRAGMA foreign_keys=ON;');

        $this->command->info('✅ Dummy data created successfully!');
        $this->command->info('   - 4 Batches (MT Level I, PT Level II, UT Level I, RT Recert)');
        $this->command->info('   - 10 Participants with users (password: password)');
        $this->command->info('   - 10 Registrations with various statuses:');
        $this->command->info('     • 3 Lulus (Batch UT completed)');
        $this->command->info('     • 1 Tidak Lulus (Batch UT completed)');
        $this->command->info('     • 2 Lunas/Ongoing (Batch PT Level II)');
        $this->command->info('     • 1 Menunggu Pembayaran (Batch PT Level II)');
        $this->command->info('     • 2 Menunggu Verifikasi Dokumen (Batch MT upcoming)');
        $this->command->info('     • 1 Recertification Lunas (Batch RT upcoming)');
    }
}
