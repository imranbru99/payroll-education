<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PayrollEducationRecord;
use App\Models\PayrollEducationParty;
use App\Models\PayrollEducationCash;
use App\Models\PayrollEducationCrew;
use App\Models\PayrollEducationSupply;
use App\Models\PayrollEducationDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Harborroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000352',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payroll-education.test'],
            [
                'name' => 'Amara Mensah Harborroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000003521',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payroll-education.test'],
            [
                'name' => 'Chika Nkrumah Harborroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000003522',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborroom',
            'legal_name' => 'Harborroom Payroll Education',
            'tagline' => 'Payroll Education in Nairobi',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '452 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000352',
            'company_email' => 'hello@payroll-education.test',
            'whatsapp' => '25400000352',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'HARB-0352',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PayrollEducationRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Education record 1 · Amara Mensah Harborroom · Harborroom'],
            [
                'pay_period' => 'Payroll Education record 1 · Amara Mensah Harborroom · Harborroom',
                'worker_name' => 'Amara Mensah Harborroom',
                'gross_pay' => 1928.00,
                'paid_on' => '2026-12-02',
                'pay_note' => 'Payroll Education record 1 · Amara Mensah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 1928.00 KES. It belongs on the Payroll Education book and is not reused by another application.',
                'handler_name' => 'Amara Mensah Harborroom'
            ]
        );
        PayrollEducationRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Education record 2 · Chika Nkrumah Harborroom · Harborroom'],
            [
                'pay_period' => 'Payroll Education record 2 · Chika Nkrumah Harborroom · Harborroom',
                'worker_name' => 'Chika Nkrumah Harborroom',
                'gross_pay' => 1952.00,
                'paid_on' => '2026-12-03',
                'pay_note' => 'Payroll Education record 2 · Chika Nkrumah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 1952.00 KES. It belongs on the Payroll Education book and is not reused by another application.',
                'handler_name' => 'Chika Nkrumah Harborroom'
            ]
        );
        PayrollEducationRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Education record 3 · Kwame Mensah Harborroom · Harborroom'],
            [
                'pay_period' => 'Payroll Education record 3 · Kwame Mensah Harborroom · Harborroom',
                'worker_name' => 'Kwame Mensah Harborroom',
                'gross_pay' => 1976.00,
                'paid_on' => '2026-12-04',
                'pay_note' => 'Payroll Education record 3 · Kwame Mensah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 1976.00 KES. It belongs on the Payroll Education book and is not reused by another application.',
                'handler_name' => 'Kwame Mensah Harborroom'
            ]
        );
        PayrollEducationRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Education record 4 · Amina Nkrumah Harborroom · Harborroom'],
            [
                'pay_period' => 'Payroll Education record 4 · Amina Nkrumah Harborroom · Harborroom',
                'worker_name' => 'Amina Nkrumah Harborroom',
                'gross_pay' => 2000.00,
                'paid_on' => '2026-12-05',
                'pay_note' => 'Payroll Education record 4 · Amina Nkrumah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 2000.00 KES. It belongs on the Payroll Education book and is not reused by another application.',
                'handler_name' => 'Amina Nkrumah Harborroom'
            ]
        );
        PayrollEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Payroll Education party 1 · Jelani Mensah Harborroom · Harborroom'],
            [
                'learner_name' => 'Payroll Education party 1 · Jelani Mensah Harborroom · Harborroom',
                'guardian_name' => 'Jelani Mensah Harborroom',
                'attendance_pct' => 84,
                'enrolled_on' => '2026-12-02',
                'open_balance' => 1939.00,
                'external_ref' => 'Nairobi External reference 1'
            ]
        );
        PayrollEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Payroll Education party 2 · Zuri Nkrumah Harborroom · Harborroom'],
            [
                'learner_name' => 'Payroll Education party 2 · Zuri Nkrumah Harborroom · Harborroom',
                'guardian_name' => 'Zuri Nkrumah Harborroom',
                'attendance_pct' => 89,
                'enrolled_on' => '2026-12-03',
                'open_balance' => 1963.00,
                'external_ref' => 'Nairobi External reference 2'
            ]
        );
        PayrollEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Payroll Education party 3 · Kofi Mensah Harborroom · Harborroom'],
            [
                'learner_name' => 'Payroll Education party 3 · Kofi Mensah Harborroom · Harborroom',
                'guardian_name' => 'Kofi Mensah Harborroom',
                'attendance_pct' => 4,
                'enrolled_on' => '2026-12-04',
                'open_balance' => 1987.00,
                'external_ref' => 'Nairobi External reference 3'
            ]
        );
        PayrollEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Payroll Education party 4 · Ayo Nkrumah Harborroom · Harborroom'],
            [
                'learner_name' => 'Payroll Education party 4 · Ayo Nkrumah Harborroom · Harborroom',
                'guardian_name' => 'Ayo Nkrumah Harborroom',
                'attendance_pct' => 9,
                'enrolled_on' => '2026-12-05',
                'open_balance' => 2011.00,
                'external_ref' => 'Nairobi External reference 4'
            ]
        );
        PayrollEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Payroll Education cash 1 · Imani Mensah Harborroom · Harborroom'],
            [
                'currency_code' => 'Payroll Education cash 1 · Imani Mensah Harborroom · Harborroom',
                'approved_flag' => true,
                'money_note' => 'Payroll Education cash 1 · Imani Mensah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 1950.00 KES. It belongs on the Money · Harborroom book and is not reused by another application.',
                'issued_on' => '2026-12-02',
                'method_name' => 'cash',
                'chase_on' => '2026-12-02'
            ]
        );
        PayrollEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Payroll Education cash 2 · Thabo Nkrumah Harborroom · Harborroom'],
            [
                'currency_code' => 'Payroll Education cash 2 · Thabo Nkrumah Harborroom · Harborroom',
                'approved_flag' => false,
                'money_note' => 'Payroll Education cash 2 · Thabo Nkrumah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 1974.00 KES. It belongs on the Money · Harborroom book and is not reused by another application.',
                'issued_on' => '2026-12-03',
                'method_name' => 'card',
                'chase_on' => '2026-12-03'
            ]
        );
        PayrollEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Payroll Education cash 3 · Nia Mensah Harborroom · Harborroom'],
            [
                'currency_code' => 'Payroll Education cash 3 · Nia Mensah Harborroom · Harborroom',
                'approved_flag' => true,
                'money_note' => 'Payroll Education cash 3 · Nia Mensah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 1998.00 KES. It belongs on the Money · Harborroom book and is not reused by another application.',
                'issued_on' => '2026-12-04',
                'method_name' => 'transfer',
                'chase_on' => '2026-12-04'
            ]
        );
        PayrollEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Payroll Education cash 4 · Sefu Nkrumah Harborroom · Harborroom'],
            [
                'currency_code' => 'Payroll Education cash 4 · Sefu Nkrumah Harborroom · Harborroom',
                'approved_flag' => false,
                'money_note' => 'Payroll Education cash 4 · Sefu Nkrumah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 2022.00 KES. It belongs on the Money · Harborroom book and is not reused by another application.',
                'issued_on' => '2026-12-05',
                'method_name' => 'credit',
                'chase_on' => '2026-12-05'
            ]
        );
        PayrollEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Payroll Education crew 1 · Amara Mensah Harborroom · Harborroom'],
            [
                'phone_no' => 'Payroll Education crew 1 · Amara Mensah Harborroom · Harborroom',
                'hired_on' => '2026-12-02',
                'station_name' => 'Amara Mensah Harborroom',
                'skill_name' => 'Amara Mensah Harborroom',
                'emergency_name' => 'Amara Mensah Harborroom',
                'hourly_rate' => 1961.00
            ]
        );
        PayrollEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Payroll Education crew 2 · Chika Nkrumah Harborroom · Harborroom'],
            [
                'phone_no' => 'Payroll Education crew 2 · Chika Nkrumah Harborroom · Harborroom',
                'hired_on' => '2026-12-03',
                'station_name' => 'Chika Nkrumah Harborroom',
                'skill_name' => 'Chika Nkrumah Harborroom',
                'emergency_name' => 'Chika Nkrumah Harborroom',
                'hourly_rate' => 1985.00
            ]
        );
        PayrollEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Payroll Education crew 3 · Kwame Mensah Harborroom · Harborroom'],
            [
                'phone_no' => 'Payroll Education crew 3 · Kwame Mensah Harborroom · Harborroom',
                'hired_on' => '2026-12-04',
                'station_name' => 'Kwame Mensah Harborroom',
                'skill_name' => 'Kwame Mensah Harborroom',
                'emergency_name' => 'Kwame Mensah Harborroom',
                'hourly_rate' => 2009.00
            ]
        );
        PayrollEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Payroll Education crew 4 · Amina Nkrumah Harborroom · Harborroom'],
            [
                'phone_no' => 'Payroll Education crew 4 · Amina Nkrumah Harborroom · Harborroom',
                'hired_on' => '2026-12-05',
                'station_name' => 'Amina Nkrumah Harborroom',
                'skill_name' => 'Amina Nkrumah Harborroom',
                'emergency_name' => 'Amina Nkrumah Harborroom',
                'hourly_rate' => 2033.00
            ]
        );
        PayrollEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Payroll Education supply 1 · Jelani Mensah Harborroom · Harborroom'],
            [
                'tax_number' => 'Payroll Education supply 1 · Jelani Mensah Harborroom · Harborroom',
                'currency_code' => 'Nairobi Currency 1',
                'pack_qty' => 84,
                'last_cost' => 1972.00,
                'next_delivery' => '2026-12-02',
                'quality_ok' => true
            ]
        );
        PayrollEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Payroll Education supply 2 · Zuri Nkrumah Harborroom · Harborroom'],
            [
                'tax_number' => 'Payroll Education supply 2 · Zuri Nkrumah Harborroom · Harborroom',
                'currency_code' => 'Nairobi Currency 2',
                'pack_qty' => 89,
                'last_cost' => 1996.00,
                'next_delivery' => '2026-12-03',
                'quality_ok' => false
            ]
        );
        PayrollEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Payroll Education supply 3 · Kofi Mensah Harborroom · Harborroom'],
            [
                'tax_number' => 'Payroll Education supply 3 · Kofi Mensah Harborroom · Harborroom',
                'currency_code' => 'Nairobi Currency 3',
                'pack_qty' => 4,
                'last_cost' => 2020.00,
                'next_delivery' => '2026-12-04',
                'quality_ok' => true
            ]
        );
        PayrollEducationSupply::query()->updateOrCreate(
            ['tax_number' => 'Payroll Education supply 4 · Ayo Nkrumah Harborroom · Harborroom'],
            [
                'tax_number' => 'Payroll Education supply 4 · Ayo Nkrumah Harborroom · Harborroom',
                'currency_code' => 'Nairobi Currency 4',
                'pack_qty' => 9,
                'last_cost' => 2044.00,
                'next_delivery' => '2026-12-05',
                'quality_ok' => false
            ]
        );
        PayrollEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Education diary 1 · Imani Mensah Harborroom · Harborroom'],
            [
                'owner_name' => 'Payroll Education diary 1 · Imani Mensah Harborroom · Harborroom',
                'follow_up_on' => '2026-12-02',
                'closed_flag' => true,
                'entry_body' => 'Payroll Education diary 1 · Imani Mensah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 1983.00 KES. It belongs on the Diary · Harborroom book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Imani Mensah Harborroom'
            ]
        );
        PayrollEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Education diary 2 · Thabo Nkrumah Harborroom · Harborroom'],
            [
                'owner_name' => 'Payroll Education diary 2 · Thabo Nkrumah Harborroom · Harborroom',
                'follow_up_on' => '2026-12-03',
                'closed_flag' => false,
                'entry_body' => 'Payroll Education diary 2 · Thabo Nkrumah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 2007.00 KES. It belongs on the Diary · Harborroom book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Thabo Nkrumah Harborroom'
            ]
        );
        PayrollEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Education diary 3 · Nia Mensah Harborroom · Harborroom'],
            [
                'owner_name' => 'Payroll Education diary 3 · Nia Mensah Harborroom · Harborroom',
                'follow_up_on' => '2026-12-04',
                'closed_flag' => true,
                'entry_body' => 'Payroll Education diary 3 · Nia Mensah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 2031.00 KES. It belongs on the Diary · Harborroom book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Nia Mensah Harborroom'
            ]
        );
        PayrollEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Education diary 4 · Sefu Nkrumah Harborroom · Harborroom'],
            [
                'owner_name' => 'Payroll Education diary 4 · Sefu Nkrumah Harborroom · Harborroom',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => false,
                'entry_body' => 'Payroll Education diary 4 · Sefu Nkrumah Harborroom · Harborroom is a education row for Harborroom in Nairobi, Kenya. The amount on this row is 2055.00 KES. It belongs on the Diary · Harborroom book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Sefu Nkrumah Harborroom'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payroll-education-open'],
            [
                'title' => 'How Harborroom opens Payroll Education',
                'excerpt' => 'For education in Nairobi, Harborroom uses Payroll Education instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Harborroom in Nairobi runs Payroll Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payroll-education-monday'],
            [
                'title' => 'Payroll Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Payroll Education, then Money · Harborroom, then Diary · Harborroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
