<?php

namespace Database\Seeders;

use App\Models\ClassmeetEvent;
use App\Models\Classmeet;
use App\Models\ClassmeetRegistration;
use App\Models\HomeroomTeacher;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superadminRole = Role::firstOrCreate(['slug' => 'superadmin'], ['name' => 'Superadmin']);
        $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
        $studentRole = Role::firstOrCreate(['slug' => 'student'], ['name' => 'Student']);
        $homeroomRole = Role::firstOrCreate(['slug' => 'homeroom_teacher'], ['name' => 'Wali Kelas']);

        $classA = SchoolClass::firstOrCreate(['name' => 'X IPA 1'], ['grade_level' => '10']);
        $classB = SchoolClass::firstOrCreate(['name' => 'X IPA 2'], ['grade_level' => '10']);

        $superadmin = User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@classmeet.local',
                'phone_number' => '081111111111',
                'role_id' => $superadminRole->id,
                'level' => 'highest',
                'password' => Hash::make('12345'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Sekolah',
                'email' => 'admin@classmeet.local',
                'phone_number' => '082222222222',
                'role_id' => $adminRole->id,
                'level' => 'staff',
                'password' => Hash::make('12345'),
            ]
        );

        $homeroom = User::updateOrCreate(
            ['username' => 'walikelas'],
            [
                'name' => 'Wali Kelas X IPA 1',
                'email' => 'walikelas@classmeet.local',
                'phone_number' => '083333333333',
                'role_id' => $homeroomRole->id,
                'level' => 'teacher',
                'password' => Hash::make('12345'),
            ]
        );

        $student1 = User::updateOrCreate(
            ['username' => 'siswa1'],
            [
                'name' => 'Andi Siswa',
                'email' => 'andi@classmeet.local',
                'phone_number' => '084444444441',
                'class_id' => $classA->id,
                'role_id' => $studentRole->id,
                'level' => 'student',
                'password' => Hash::make('12345'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'siswa2'],
            [
                'name' => 'Budi Siswa',
                'email' => 'budi@classmeet.local',
                'phone_number' => '084444444442',
                'class_id' => $classA->id,
                'role_id' => $studentRole->id,
                'level' => 'student',
                'password' => Hash::make('12345'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'siswa3'],
            [
                'name' => 'Cici Siswa',
                'email' => 'cici@classmeet.local',
                'phone_number' => '084444444443',
                'class_id' => $classB->id,
                'role_id' => $studentRole->id,
                'level' => 'student',
                'password' => Hash::make('12345'),
            ]
        );

        HomeroomTeacher::firstOrCreate([
            'teacher_id' => $homeroom->id,
            'class_id' => $classA->id,
        ]);

        $classmeet = Classmeet::firstOrCreate(
            ['name' => 'Classmeet Kenaikan Kelas 2026'],
            [
                'start_date' => now()->addDays(12)->toDateString(),
                'end_date' => now()->addDays(14)->toDateString(),
                'is_active' => true,
                'created_by' => $superadmin->id,
            ]
        );

        $event = ClassmeetEvent::updateOrCreate(
            ['title' => 'Futsal Antar Kelas'],
            [
                'classmeet_id' => $classmeet->id,
                'description' => 'Turnamen futsal classmeet tingkat sekolah.',
                'event_date' => now()->addDays(14)->toDateString(),
                'start_time' => '08:00',
                'end_time' => '10:00',
                'registration_start_date' => now()->toDateString(),
                'registration_end_date' => now()->addDays(10)->toDateString(),
                'location' => 'Lapangan Utama',
                'status' => 'open',
                'created_by' => $superadmin->id,
            ]
        );

        ClassmeetRegistration::firstOrCreate([
            'event_id' => $event->id,
            'student_id' => $student1->id,
        ], [
            'registered_at' => now(),
        ]);

        Setting::firstOrCreate([], [
            'website_name' => 'Classmeet Manager',
            'address' => 'Jl. Pendidikan No. 1',
            'contact_phone' => '021-123456',
            'contact_email' => 'info@classmeet.local',
            'support_info' => 'Hubungi admin untuk bantuan teknis.',
        ]);
    }
}
