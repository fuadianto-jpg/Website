<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Batch;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Invoice;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('The development seeder contains demo accounts and must not run in production.');
        }

        // 1. Create Roles
        $this->call(RoleSeeder::class);
        $superadminRole = Role::findByName('Superadmin', 'web');
        $trainingRole = Role::findByName('Admin Training', 'web');
        $financeRole = Role::findByName('Admin Keuangan', 'web');
        $participantRole = Role::findByName('Participant', 'web');

        // 2. Create Admin Users
        $superadmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@saranaqt.web.id',
            'password' => bcrypt('password'),
        ]);
        $superadmin->assignRole($superadminRole);

        $trainingAdmin = User::create([
            'name' => 'Admin Training',
            'email' => 'training@saranaqt.web.id',
            'password' => bcrypt('password'),
        ]);
        $trainingAdmin->assignRole($trainingRole);

        $financeAdmin = User::create([
            'name' => 'Admin Keuangan',
            'email' => 'finance@certindt.com',
            'password' => bcrypt('password'),
        ]);
        $financeAdmin->assignRole($financeRole);

        // 3. Create Dummy Batches matching Landing Page design
        $batchMT = Batch::create([
            'method' => 'Magnetic Particle',
            'level' => 'Level II',
            'start_date' => '2026-08-12',
            'end_date' => '2026-08-16',
            'location' => 'Jakarta Training Center',
            'price' => 3500000.00,
            'quota' => 15,
            'status' => 'active',
            'batch_type' => 'certification',
        ]);

        $batchPT = Batch::create([
            'method' => 'Liquid Penetrant',
            'level' => 'Level II',
            'start_date' => '2026-08-20',
            'end_date' => '2026-08-24',
            'location' => 'Surabaya Facility',
            'price' => 3000000.00,
            'quota' => 12,
            'status' => 'active',
            'batch_type' => 'certification',
        ]);

        $batchUT = Batch::create([
            'method' => 'Ultrasonic',
            'level' => 'Level II',
            'start_date' => '2026-09-05',
            'end_date' => '2026-09-15',
            'location' => 'Jakarta Training Center',
            'price' => 4500000.00,
            'quota' => 10,
            'status' => 'active',
            'batch_type' => 'certification',
        ]);

        $batchRT = Batch::create([
            'method' => 'Radiography',
            'level' => 'Level II',
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-10',
            'location' => 'Bandung Facility',
            'price' => 5000000.00,
            'quota' => 20,
            'status' => 'active',
            'batch_type' => 'certification',
        ]);

        $batchUTG = Batch::create([
            'method' => 'UT Thickness',
            'level' => 'Level II',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-05',
            'location' => 'Balikpapan Base',
            'price' => 3200000.00,
            'quota' => 10,
            'status' => 'active',
            'batch_type' => 'certification',
        ]);

        // Recertification Batches
        $batchRecertUT = Batch::create([
            'method' => 'Ultrasonic',
            'level' => 'Level II',
            'start_date' => '2026-08-01', // August 2026
            'end_date' => '2026-08-31',
            'location' => 'Balikpapan Base',
            'price' => 1500000.00,
            'quota' => 50,
            'status' => 'active',
            'batch_type' => 'recertification',
        ]);

        $batchRecertMT = Batch::create([
            'method' => 'Magnetic Particle',
            'level' => 'Level II',
            'start_date' => '2026-08-01', // August 2026
            'end_date' => '2026-08-31',
            'location' => 'Balikpapan Base',
            'price' => 1200000.00,
            'quota' => 50,
            'status' => 'active',
            'batch_type' => 'recertification',
        ]);

        // Bundle Batch: MT + PT (sold as one package)
        $batchBundleMTPT = Batch::create([
            'method' => 'Magnetic Particle & Liquid Penetrant',
            'bundle_methods' => ['Magnetic Particle', 'Liquid Penetrant'],
            'level' => 'Level II',
            'start_date' => '2026-09-15',
            'end_date' => '2026-09-20',
            'location' => 'Jakarta Training Center',
            'price' => 5500000.00,
            'quota' => 15,
            'status' => 'active',
            'batch_type' => 'certification',
        ]);

        // 4. Create Dummy Participants
        $participantsData = [
            [
                'name' => 'Sarah Jenkins',
                'email' => 'sarah@example.com',
                'phone' => '081234567890',
                'company_name' => 'PT Petro Gas',
                'batch' => $batchUT,
                'reg_type' => 'certification',
                'reg_status' => 'menunggu_verifikasi',
                'inv_status' => 'unpaid',
            ],
            [
                'name' => 'Michael Chang',
                'email' => 'michael@example.com',
                'phone' => '081298765432',
                'company_name' => 'PT Astra Heavy',
                'batch' => $batchMT,
                'reg_type' => 'certification',
                'reg_status' => 'menunggu_verifikasi',
                'inv_status' => 'unpaid',
            ],
            [
                'name' => 'David O Connor',
                'email' => 'david@example.com',
                'phone' => '082134567811',
                'company_name' => 'PT Ocean Rig',
                'batch' => $batchPT,
                'reg_type' => 'certification',
                'reg_status' => 'menunggu_verifikasi_pembayaran',
                'inv_status' => 'pending',
                'payment_proof' => 'payments/dummy_proof.png',
            ],
            [
                'name' => 'Elena Rostova',
                'email' => 'elena@example.com',
                'phone' => '085734567800',
                'company_name' => 'PT Chevron Indo',
                'batch' => $batchRecertUT,
                'reg_type' => 'recertification',
                'reg_status' => 'lunas',
                'inv_status' => 'paid',
                'score_general' => 80,
                'score_specific' => 85,
                'score_practical' => 90,
                'score' => 85,
                'passing_status' => 'lulus',
                'cert_num' => '0001/UT/R/26', // Updated format, R for recertification
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'phone' => '08111223344',
                'company_name' => 'PT Krakatau Steel',
                'batch' => $batchRT,
                'reg_type' => 'certification',
                'reg_status' => 'lunas',
                'inv_status' => 'paid',
                // Paid, but not yet graded so admin can explore grading
            ],
            [
                'name' => 'Rina Wati',
                'email' => 'rina@example.com',
                'phone' => '089988776655',
                'company_name' => 'Pertamina',
                'batch' => $batchUTG,
                'reg_type' => 'certification',
                'reg_status' => 'lunas',
                'inv_status' => 'paid',
                // Ready for grading
            ],
            [
                'name' => 'Joko Anwar',
                'email' => 'joko@example.com',
                'phone' => '08123123123',
                'company_name' => 'PT Dirgantara',
                'batch' => $batchMT,
                'reg_type' => 'certification',
                'reg_status' => 'completed',
                'inv_status' => 'paid',
                'score_general' => 60,
                'score_specific' => 50,
                'score_practical' => 55,
                'score' => 55,
                'passing_status' => 'tidak_lulus',
                // Failed, no cert
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'phone' => '081122334455',
                'company_name' => 'PT PLN',
                'batch' => $batchPT,
                'reg_type' => 'certification',
                'reg_status' => 'menunggu_pembayaran',
                'inv_status' => 'unpaid',
            ],
            [
                'name' => 'Antonius',
                'email' => 'anton@example.com',
                'phone' => '082233445566',
                'company_name' => 'PT Waskita',
                'batch' => $batchUT,
                'reg_type' => 'certification',
                'reg_status' => 'menunggu_verifikasi_pembayaran',
                'inv_status' => 'pending',
                'payment_proof' => 'payments/dummy_proof_2.png',
            ],
            [
                'name' => 'Wahyu Hidayat',
                'email' => 'wahyu@example.com',
                'phone' => '085566778899',
                'company_name' => 'PT PAL',
                'batch' => $batchRT,
                'reg_type' => 'certification',
                'reg_status' => 'lunas',
                'inv_status' => 'paid',
                'score_general' => 95,
                'score_specific' => 95,
                'score_practical' => 90,
                'score' => 93,
                'passing_status' => 'lulus',
                'cert_num' => '0002/RT/N/26',
            ]
        ];

        foreach ($participantsData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt('password'),
            ]);
            $user->assignRole($participantRole);

            $participant = Participant::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'company_name' => $data['company_name'],
                'ktp_path' => 'documents/cv/dummy_cv.pdf',
                'document_path' => 'documents/ijazah/dummy_ijazah.pdf',
                'photo_path' => 'documents/photo/dummy_photo.jpg',
            ]);

            $registration = Registration::create([
                'participant_id' => $participant->id,
                'batch_id' => $data['batch']->id,
                'method' => $data['batch']->method,
                'level' => $data['batch']->level,
                'registration_type' => $data['reg_type'],
                'registration_number' => 'REG-' . date('Ymd') . '-' . sprintf('%04d', rand(1, 9999)),
                'status' => $data['reg_status'],
                'score_general' => $data['score_general'] ?? null,
                'score_specific' => $data['score_specific'] ?? null,
                'score_practical' => $data['score_practical'] ?? null,
                'score' => $data['score'] ?? null,
                'passing_status' => $data['passing_status'] ?? 'pending',
                'certificate_number' => $data['cert_num'] ?? null,
            ]);

            $invoice = Invoice::create([
                'registration_id' => $registration->id,
                'participant_id' => $participant->id,
                'invoice_number' => 'INV-' . date('Y') . '-' . sprintf('%05d', rand(1, 99999)),
                'amount' => $data['batch']->price,
                'status' => $data['inv_status'],
                'proof_of_payment_path' => $data['payment_proof'] ?? null,
            ]);

            $registration->update(['invoice_id' => $invoice->id]);
        }

        // === Bundle Participant: Agus Riyanto (MT+PT bundle) ===
        $bundleUser = User::create([
            'name' => 'Agus Riyanto',
            'email' => 'agus@example.com',
            'password' => bcrypt('password'),
        ]);
        $bundleUser->assignRole($participantRole);

        $bundleParticipant = Participant::create([
            'user_id' => $bundleUser->id,
            'name' => 'Agus Riyanto',
            'phone' => '081345678901',
            'company_name' => 'PT Pertamina Drilling',
            'ktp_path' => 'documents/cv/dummy_cv.pdf',
            'document_path' => 'documents/ijazah/dummy_ijazah.pdf',
            'photo_path' => 'documents/photo/dummy_photo.jpg',
        ]);

        // Create 2 separate registrations for the bundle (one per method)
        $regMT = Registration::create([
            'participant_id' => $bundleParticipant->id,
            'batch_id' => $batchBundleMTPT->id,
            'registration_type' => 'certification',
            'registration_number' => 'REG-' . date('Ymd') . '-B001',
            'method' => 'Magnetic Particle',
            'level' => 'Level II',
            'status' => 'lunas',
            'passing_status' => 'pending',
        ]);

        $regPT = Registration::create([
            'participant_id' => $bundleParticipant->id,
            'batch_id' => $batchBundleMTPT->id,
            'registration_type' => 'certification',
            'registration_number' => 'REG-' . date('Ymd') . '-B002',
            'method' => 'Liquid Penetrant',
            'level' => 'Level II',
            'status' => 'lunas',
            'passing_status' => 'pending',
        ]);

        // One invoice for the entire bundle
        $bundleInvoice = Invoice::create([
            'registration_id' => $regMT->id,
            'participant_id' => $bundleParticipant->id,
            'invoice_number' => 'INV-' . date('Y') . '-B0001',
            'amount' => $batchBundleMTPT->price,
            'status' => 'paid',
        ]);

        $regMT->update(['invoice_id' => $bundleInvoice->id]);
        $regPT->update(['invoice_id' => $bundleInvoice->id]);
    }
}
