<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Batch;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Invoice;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DummyParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $participantRole = Role::where('name', 'Participant')->first();
        
        // Get available batches
        $batches = Batch::all();
        
        if ($batches->isEmpty()) {
            $this->command->error('No batches found! Please seed batches first.');
            return;
        }

        $participants = [
            [
                'name'         => 'Ahmad Fauzi',
                'email'        => 'ahmad.fauzi@example.com',
                'phone'        => '081234000001',
                'company'      => 'PT Pertamina EP',
                'reg_status'   => 'menunggu_verifikasi',
                'inv_status'   => 'unpaid',
            ],
            [
                'name'         => 'Dewi Rahayu',
                'email'        => 'dewi.rahayu@example.com',
                'phone'        => '081234000002',
                'company'      => 'PT PLN Persero',
                'reg_status'   => 'menunggu_pembayaran',
                'inv_status'   => 'unpaid',
            ],
            [
                'name'         => 'Hendra Gunawan',
                'email'        => 'hendra.gunawan@example.com',
                'phone'        => '081234000003',
                'company'      => 'PT Pupuk Kalimantan',
                'reg_status'   => 'menunggu_verifikasi_pembayaran',
                'inv_status'   => 'pending',
                'payment_proof'=> 'payments/dummy_proof.png',
            ],
            [
                'name'         => 'Lia Andriani',
                'email'        => 'lia.andriani@example.com',
                'phone'        => '081234000004',
                'company'      => 'PT Total Petrochemical',
                'reg_status'   => 'lunas',
                'inv_status'   => 'paid',
            ],
            [
                'name'         => 'Rudi Hermawan',
                'email'        => 'rudi.hermawan@example.com',
                'phone'        => '081234000005',
                'company'      => 'PT Aneka Tambang',
                'reg_status'   => 'lunas',
                'inv_status'   => 'paid',
                'score_general'  => 82,
                'score_specific' => 88,
                'score_practical'=> 85,
                'score'          => 85,
                'passing_status' => 'lulus',
            ],
            [
                'name'         => 'Yuni Astuti',
                'email'        => 'yuni.astuti@example.com',
                'phone'        => '081234000006',
                'company'      => 'PT Semen Indonesia',
                'reg_status'   => 'lunas',
                'inv_status'   => 'paid',
                'score_general'  => 55,
                'score_specific' => 60,
                'score_practical'=> 58,
                'score'          => 58,
                'passing_status' => 'tidak_lulus',
            ],
            [
                'name'         => 'Bambang Supriyanto',
                'email'        => 'bambang.s@example.com',
                'phone'        => '081234000007',
                'company'      => 'PT Krakatau Posco',
                'reg_status'   => 'menunggu_verifikasi',
                'inv_status'   => 'unpaid',
            ],
            [
                'name'         => 'Indah Permatasari',
                'email'        => 'indah.permata@example.com',
                'phone'        => '081234000008',
                'company'      => 'PT Chevron Pacific',
                'reg_status'   => 'lunas',
                'inv_status'   => 'paid',
                'score_general'  => 91,
                'score_specific' => 93,
                'score_practical'=> 89,
                'score'          => 91,
                'passing_status' => 'lulus',
                'cert_num'       => 'CNDT-2026-0099',
            ],
            [
                'name'         => 'Fajar Nugroho',
                'email'        => 'fajar.nugroho@example.com',
                'phone'        => '081234000009',
                'company'      => 'PT Wika Beton',
                'reg_status'   => 'menunggu_verifikasi_pembayaran',
                'inv_status'   => 'pending',
                'payment_proof'=> 'payments/dummy_proof.png',
            ],
            [
                'name'         => 'Sri Wahyuni',
                'email'        => 'sri.wahyuni@example.com',
                'phone'        => '081234000010',
                'company'      => 'PT Adaro Energy',
                'reg_status'   => 'lunas',
                'inv_status'   => 'paid',
            ],
        ];

        $batchList = $batches->values();

        foreach ($participants as $i => $data) {
            // Skip if user email already exists
            if (User::where('email', $data['email'])->exists()) {
                $this->command->warn("Skipping {$data['email']} - already exists.");
                continue;
            }

            $batch = $batchList[$i % $batchList->count()];

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => bcrypt('password'),
            ]);

            if ($participantRole) {
                $user->assignRole($participantRole);
            }

            $participant = Participant::create([
                'user_id'       => $user->id,
                'name'          => $data['name'],
                'phone'         => $data['phone'],
                'company_name'  => $data['company'],
                'ktp_path'      => 'documents/cv/dummy_cv.pdf',
                'document_path' => 'documents/ijazah/dummy_ijazah.pdf',
                'photo_path'    => 'documents/photo/dummy_photo.jpg',
            ]);

            $registration = Registration::create([
                'participant_id'      => $participant->id,
                'batch_id'            => $batch->id,
                'method'              => $batch->method,
                'level'               => $batch->level,
                'registration_type'   => $batch->batch_type === 'recertification' ? 'recertification' : 'certification',
                'registration_number' => 'REG-' . date('Ymd') . '-' . sprintf('%04d', rand(1000, 9999)),
                'status'              => $data['reg_status'],
                'score_general'       => $data['score_general'] ?? null,
                'score_specific'      => $data['score_specific'] ?? null,
                'score_practical'     => $data['score_practical'] ?? null,
                'score'               => $data['score'] ?? null,
                'passing_status'      => $data['passing_status'] ?? 'pending',
                'certificate_number'  => $data['cert_num'] ?? null,
            ]);

            $invoice = Invoice::create([
                'registration_id'        => $registration->id,
                'participant_id'         => $participant->id,
                'invoice_number'         => 'INV-' . date('Y') . '-' . sprintf('%05d', rand(10000, 99999)),
                'amount'                 => $batch->price,
                'status'                 => $data['inv_status'],
                'proof_of_payment_path'  => $data['payment_proof'] ?? null,
            ]);

            $registration->update(['invoice_id' => $invoice->id]);

            $this->command->info("✓ Created participant: {$data['name']}");
        }

        $this->command->info('Done! 10 dummy participants created.');
    }
}
