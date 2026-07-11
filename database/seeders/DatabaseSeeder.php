<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\Schedule;
use App\Models\Medicine;
use App\Models\Visit;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Models\Bill;
use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@rs.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        $staff = User::create([
            'name' => 'Staff Resepsionis',
            'email' => 'staff@rs.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'phone' => '081234567891',
        ]);

        $polis = [
            ['name' => 'Poli Umum', 'code' => 'UMUM', 'description' => 'Pelayanan kesehatan umum', 'location' => 'Lantai 1'],
            ['name' => 'Poli Anak', 'code' => 'ANAK', 'description' => 'Pelayanan kesehatan anak', 'location' => 'Lantai 2'],
            ['name' => 'Poli Gigi', 'code' => 'GIGI', 'description' => 'Pelayanan kesehatan gigi dan mulut', 'location' => 'Lantai 1'],
            ['name' => 'Poli Mata', 'code' => 'MATA', 'description' => 'Pelayanan kesehatan mata', 'location' => 'Lantai 2'],
        ];
        foreach ($polis as $p) Polyclinic::create($p);

        $doctorUsers = [];
        $doctorsData = [
            ['name' => 'Dr. Budi Santoso', 'specialization' => 'Dokter Umum', 'email' => 'budi@rs.com'],
            ['name' => 'Dr. Ani Wulandari', 'specialization' => 'Dokter Anak', 'email' => 'ani@rs.com'],
            ['name' => 'Dr. Cahyo Nugroho', 'specialization' => 'Dokter Gigi', 'email' => 'cahyo@rs.com'],
            ['name' => 'Dr. Dewi Kusuma', 'specialization' => 'Dokter Mata', 'email' => 'dewi@rs.com'],
        ];
        foreach ($doctorsData as $i => $d) {
            $u = User::create([
                'name' => $d['name'], 'email' => $d['email'],
                'password' => Hash::make('password'), 'role' => 'doctor', 'phone' => '08123456789' . ($i + 2),
            ]);
            $doctorUsers[] = Doctor::create([
                'license_number' => 'DOC-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'name' => $d['name'], 'specialization' => $d['specialization'],
                'phone' => $u->phone, 'email' => $d['email'],
                'address' => 'Jl. Sehat No. ' . ($i + 1) . ', Jakarta',
                'user_id' => $u->id,
            ]);
        }

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($doctorUsers as $i => $doctor) {
            foreach ($days as $day) {
                Schedule::create([
                    'doctor_id' => $doctor->id,
                    'polyclinic_id' => (($i + 1) % 4) + 1,
                    'day' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '16:00:00',
                    'quota' => 20,
                    'is_active' => true,
                ]);
            }
        }

        $patientUsers = [];
        $patientsData = [
            ['name' => 'Ahmad Fauzi', 'gender' => 'male', 'category' => 'regular'],
            ['name' => 'Siti Aminah', 'gender' => 'female', 'category' => 'bpjs'],
            ['name' => 'Rudi Hartono', 'gender' => 'male', 'category' => 'vip'],
            ['name' => 'Dewi Lestari', 'gender' => 'female', 'category' => 'regular'],
            ['name' => 'Bambang Surya', 'gender' => 'male', 'category' => 'bpjs'],
        ];
        foreach ($patientsData as $i => $p) {
            $u = User::create([
                'name' => $p['name'], 'email' => 'pasien' . ($i + 1) . '@rs.com',
                'password' => Hash::make('password'), 'role' => 'patient',
                'phone' => '08129876543' . $i,
            ]);
            $patientUsers[] = Patient::create([
                'medical_record_number' => 'RM-' . str_pad($i + 1, 6, '0', STR_PAD_LEFT),
                'name' => $p['name'], 'nik' => '3175' . rand(1000000000000, 9999999999999),
                'birth_date' => Carbon::now()->subYears(rand(18, 65))->subDays(rand(0, 365)),
                'gender' => $p['gender'], 'address' => 'Jl. Sehat No. ' . ($i + 10) . ', Jakarta',
                'phone' => $u->phone, 'email' => $u->email,
                'blood_type' => ['A', 'B', 'O', 'AB'][rand(0, 3)],
                'allergies' => $i === 1 ? 'Penisilin' : ($i === 3 ? 'Debu' : null),
                'category' => $p['category'], 'user_id' => $u->id,
            ]);
        }

        $medicinesData = [
            ['code' => 'OBT-001', 'name' => 'Paracetamol 500mg', 'type' => 'Tablet', 'unit' => 'Strip', 'price' => 15000, 'stock' => 100, 'min_stock' => 20],
            ['code' => 'OBT-002', 'name' => 'Amoxicillin 500mg', 'type' => 'Kapsul', 'unit' => 'Strip', 'price' => 25000, 'stock' => 80, 'min_stock' => 15],
            ['code' => 'OBT-003', 'name' => 'Ibuprofen 200mg', 'type' => 'Tablet', 'unit' => 'Strip', 'price' => 20000, 'stock' => 60, 'min_stock' => 10],
            ['code' => 'OBT-004', 'name' => 'Cetirizine 10mg', 'type' => 'Tablet', 'unit' => 'Strip', 'price' => 18000, 'stock' => 12, 'min_stock' => 15],
            ['code' => 'OBT-005', 'name' => 'Vitamin C 1000mg', 'type' => 'Tablet', 'unit' => 'Botol', 'price' => 30000, 'stock' => 50, 'min_stock' => 10],
        ];
        foreach ($medicinesData as $m) Medicine::create($m);

        foreach ($patientUsers as $patient) {
            $visitDate = Carbon::now()->subDays(rand(0, 30));
            $poly = Polyclinic::inRandomOrder()->first();
            $sched = Schedule::where('polyclinic_id', $poly->id)->inRandomOrder()->first();
            $doctor = Doctor::find($sched->doctor_id);
            $visit = Visit::create([
                'visit_number' => 'VST-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT) . '-' . $visitDate->format('Ymd'),
                'patient_id' => $patient->id, 'doctor_id' => $doctor->id,
                'polyclinic_id' => $poly->id, 'schedule_id' => $sched->id,
                'visit_date' => $visitDate, 'status' => 'completed',
                'queue_number' => rand(1, 20),
                'complaint' => 'Sakit ' . ['kepala', 'perut', 'dada', 'gigi', 'mata'][rand(0, 4)],
                'type' => $patient->category, 'notes' => null,
            ]);

            $mr = MedicalRecord::create([
                'visit_id' => $visit->id, 'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'complaint' => $visit->complaint,
                'diagnosis' => 'Diagnosa ' . ['A00', 'B01', 'C02', 'D03', 'E04'][rand(0, 4)],
                'action' => 'Pemberian obat dan istirahat', 'notes' => null,
            ]);

            Prescription::create([
                'medical_record_id' => $mr->id, 'medicine_id' => Medicine::inRandomOrder()->first()->id,
                'quantity' => rand(1, 3), 'dosage' => '3x1 sehari',
                'instructions' => 'Setelah makan', 'price' => 15000,
            ]);

            $total = rand(50000, 300000);
            Bill::create([
                'visit_id' => $visit->id, 'bill_number' => 'BILL-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT) . '-' . $visitDate->format('Ymd'),
                'total_amount' => $total, 'discount' => 0, 'final_amount' => $total,
                'status' => 'paid', 'payment_method' => ['cash', 'transfer'][rand(0, 1)],
                'paid_at' => $visitDate, 'processed_by' => $staff->id,
            ]);
        }

        foreach ($patientUsers as $patient) {
            FollowUp::create([
                'patient_id' => $patient->id, 'visit_id' => $patient->visits()->first()->id,
                'doctor_id' => $patient->visits()->first()->doctor_id, 'staff_id' => $staff->id,
                'follow_up_date' => Carbon::now()->addDays(rand(7, 30)),
                'notes' => 'Kontrol ulang untuk evaluasi', 'status' => 'pending',
            ]);
        }
    }
}
