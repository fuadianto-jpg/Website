<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Batch;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Invoice;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class ParticipantExampleSeeder extends Seeder
{
    public function run(): void
    {
        $participantRole = Role::findOrCreate('Participant');
        
        // Find an active batch, or create one if none exists
        $batch = Batch::where('status', 'active')->first();
        if (!$batch) {
            $batch = Batch::create([
                'method' => 'Ultrasonic',
                'level' => 'Level II',
                'start_date' => '2026-09-05',
                'end_date' => '2026-09-15',
                'location' => 'Jakarta Training Center',
                'price' => 4500000.00,
                'quota' => 10,
                'status' => 'active',
            ]);
        }

        $participantsData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'phone' => '081234567810',
                'company_name' => 'PT Pertamina',
            ],
            [
                'name' => 'Aditya Wijaya',
                'email' => 'aditya@gmail.com',
                'phone' => '081298765411',
                'company_name' => 'PT PLN Persero',
            ],
            [
                'name' => 'Rina Amalia',
                'email' => 'rina@gmail.com',
                'phone' => '082134567812',
                'company_name' => 'PT Antam Tbk',
            ]
        ];

        foreach ($participantsData as $data) {
            // Check if user exists
            $user = User::where('email', $data['email'])->first();
            if (!$user) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => bcrypt('password123'),
                ]);
            }
            $user->assignRole($participantRole);

            $participant = Participant::where('user_id', $user->id)->first();
            if (!$participant) {
                $participant = Participant::create([
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'company_name' => $data['company_name'],
                    'ktp_path' => 'documents/cv/dummy_cv.pdf',
                    'document_path' => 'documents/ijazah/dummy_ijazah.pdf',
                    'photo_path' => 'documents/photo/dummy_photo.jpg',
                ]);
            }

            // Create registration if not registered in this batch
            $registration = Registration::where('participant_id', $participant->id)
                ->where('batch_id', $batch->id)
                ->first();
                
            if (!$registration) {
                $registration = Registration::create([
                    'participant_id' => $participant->id,
                    'batch_id' => $batch->id,
                    'registration_number' => 'REG-' . date('Ymd') . '-' . sprintf('%04d', rand(1, 9999)),
                    'status' => 'lunas',
                    'passing_status' => 'menunggu',
                ]);

                Invoice::create([
                    'registration_id' => $registration->id,
                    'invoice_number' => 'INV-' . date('Y') . '-' . sprintf('%05d', rand(1, 99999)),
                    'amount' => $batch->price,
                    'status' => 'paid',
                ]);
            } else {
                // Force status to lunas so they appear in active participants
                $registration->update([
                    'status' => 'lunas'
                ]);
            }
        }
    }
}
