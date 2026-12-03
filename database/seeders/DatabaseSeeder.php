<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SoftwareCompanyProjectRecord;
use App\Models\SoftwareCompanyProjectParty;
use App\Models\SoftwareCompanyProjectCash;
use App\Models\SoftwareCompanyProjectCrew;
use App\Models\SoftwareCompanyProjectSupply;
use App\Models\SoftwareCompanyProjectDiary;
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
                'name' => 'Cedarhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97100000853',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@software-company-project.test'],
            [
                'name' => 'Omar Nasser Cedarhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+971000008531',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@software-company-project.test'],
            [
                'name' => 'Layla Khan Cedarhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+971000008532',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarhall',
            'legal_name' => 'Cedarhall Software Company Project',
            'tagline' => 'Software Company Project in Dubai',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'currency' => 'AED',
            'address' => '953 Sheikh Zayed Road, Dubai, United Arab Emirates',
            'timezone' => 'Asia/Dubai',
            'locale' => 'en_AE',
            'company_phone' => '+97100000853',
            'company_email' => 'hello@software-company-project.test',
            'whatsapp' => '97100000853',
            'service_area' => 'Dubai, United Arab Emirates',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'CEDA-0853',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SoftwareCompanyProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Software Company Project record 1 · Omar Nasser Cedarhall · Cedarhall'],
            [
                'job_code' => 'Software Company Project record 1 · Omar Nasser Cedarhall · Cedarhall',
                'client_name' => 'Omar Nasser Cedarhall',
                'job_state' => 'lead',
                'job_title' => 'Dubai Job title 1',
                'external_ref' => 'Dubai External reference 1',
                'sequence_no' => 45
            ]
        );
        SoftwareCompanyProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Software Company Project record 2 · Layla Khan Cedarhall · Cedarhall'],
            [
                'job_code' => 'Software Company Project record 2 · Layla Khan Cedarhall · Cedarhall',
                'client_name' => 'Layla Khan Cedarhall',
                'job_state' => 'active',
                'job_title' => 'Dubai Job title 2',
                'external_ref' => 'Dubai External reference 2',
                'sequence_no' => 50
            ]
        );
        SoftwareCompanyProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Software Company Project record 3 · Hassan Nasser Cedarhall · Cedarhall'],
            [
                'job_code' => 'Software Company Project record 3 · Hassan Nasser Cedarhall · Cedarhall',
                'client_name' => 'Hassan Nasser Cedarhall',
                'job_state' => 'hold',
                'job_title' => 'Dubai Job title 3',
                'external_ref' => 'Dubai External reference 3',
                'sequence_no' => 55
            ]
        );
        SoftwareCompanyProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Software Company Project record 4 · Yara Khan Cedarhall · Cedarhall'],
            [
                'job_code' => 'Software Company Project record 4 · Yara Khan Cedarhall · Cedarhall',
                'client_name' => 'Yara Khan Cedarhall',
                'job_state' => 'closed',
                'job_title' => 'Dubai Job title 4',
                'external_ref' => 'Dubai External reference 4',
                'sequence_no' => 60
            ]
        );
        SoftwareCompanyProjectParty::query()->updateOrCreate(
            ['account_name' => 'Software Company Project party 1 · Karim Nasser Cedarhall · Cedarhall'],
            [
                'account_name' => 'Software Company Project party 1 · Karim Nasser Cedarhall · Cedarhall',
                'contact_name' => 'Karim Nasser Cedarhall',
                'money_amount' => 1858.00,
                'external_ref' => 'Dubai External reference 1',
                'source_name' => 'Karim Nasser Cedarhall',
                'sequence_no' => 45
            ]
        );
        SoftwareCompanyProjectParty::query()->updateOrCreate(
            ['account_name' => 'Software Company Project party 2 · Hiba Khan Cedarhall · Cedarhall'],
            [
                'account_name' => 'Software Company Project party 2 · Hiba Khan Cedarhall · Cedarhall',
                'contact_name' => 'Hiba Khan Cedarhall',
                'money_amount' => 1882.00,
                'external_ref' => 'Dubai External reference 2',
                'source_name' => 'Hiba Khan Cedarhall',
                'sequence_no' => 50
            ]
        );
        SoftwareCompanyProjectParty::query()->updateOrCreate(
            ['account_name' => 'Software Company Project party 3 · Samir Nasser Cedarhall · Cedarhall'],
            [
                'account_name' => 'Software Company Project party 3 · Samir Nasser Cedarhall · Cedarhall',
                'contact_name' => 'Samir Nasser Cedarhall',
                'money_amount' => 1906.00,
                'external_ref' => 'Dubai External reference 3',
                'source_name' => 'Samir Nasser Cedarhall',
                'sequence_no' => 55
            ]
        );
        SoftwareCompanyProjectParty::query()->updateOrCreate(
            ['account_name' => 'Software Company Project party 4 · Dina Khan Cedarhall · Cedarhall'],
            [
                'account_name' => 'Software Company Project party 4 · Dina Khan Cedarhall · Cedarhall',
                'contact_name' => 'Dina Khan Cedarhall',
                'money_amount' => 1930.00,
                'external_ref' => 'Dubai External reference 4',
                'source_name' => 'Dina Khan Cedarhall',
                'sequence_no' => 60
            ]
        );
        SoftwareCompanyProjectCash::query()->updateOrCreate(
            ['reference_code' => 'Software Company Project cash 1 · Rashid Nasser Cedarhall · Cedarhall'],
            [
                'reference_code' => 'Software Company Project cash 1 · Rashid Nasser Cedarhall · Cedarhall',
                'currency_code' => 'Dubai Currency 1',
                'money_note' => 'Software Company Project cash 1 · Rashid Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1869.00 AED. It belongs on the Money · Cedarhall book and is not reused by another application.',
                'due_on' => '2026-12-17',
                'tax_amount' => 1869.00,
                'method_name' => 'cash'
            ]
        );
        SoftwareCompanyProjectCash::query()->updateOrCreate(
            ['reference_code' => 'Software Company Project cash 2 · Salma Khan Cedarhall · Cedarhall'],
            [
                'reference_code' => 'Software Company Project cash 2 · Salma Khan Cedarhall · Cedarhall',
                'currency_code' => 'Dubai Currency 2',
                'money_note' => 'Software Company Project cash 2 · Salma Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1893.00 AED. It belongs on the Money · Cedarhall book and is not reused by another application.',
                'due_on' => '2026-12-18',
                'tax_amount' => 1893.00,
                'method_name' => 'card'
            ]
        );
        SoftwareCompanyProjectCash::query()->updateOrCreate(
            ['reference_code' => 'Software Company Project cash 3 · Farid Nasser Cedarhall · Cedarhall'],
            [
                'reference_code' => 'Software Company Project cash 3 · Farid Nasser Cedarhall · Cedarhall',
                'currency_code' => 'Dubai Currency 3',
                'money_note' => 'Software Company Project cash 3 · Farid Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1917.00 AED. It belongs on the Money · Cedarhall book and is not reused by another application.',
                'due_on' => '2026-12-19',
                'tax_amount' => 1917.00,
                'method_name' => 'transfer'
            ]
        );
        SoftwareCompanyProjectCash::query()->updateOrCreate(
            ['reference_code' => 'Software Company Project cash 4 · Amira Khan Cedarhall · Cedarhall'],
            [
                'reference_code' => 'Software Company Project cash 4 · Amira Khan Cedarhall · Cedarhall',
                'currency_code' => 'Dubai Currency 4',
                'money_note' => 'Software Company Project cash 4 · Amira Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1941.00 AED. It belongs on the Money · Cedarhall book and is not reused by another application.',
                'due_on' => '2026-12-20',
                'tax_amount' => 1941.00,
                'method_name' => 'credit'
            ]
        );
        SoftwareCompanyProjectCrew::query()->updateOrCreate(
            ['language_name' => 'Software Company Project crew 1 · Omar Nasser Cedarhall · Cedarhall'],
            [
                'language_name' => 'Software Company Project crew 1 · Omar Nasser Cedarhall · Cedarhall',
                'hourly_rate' => 1880.00,
                'hours_week' => 45,
                'active_crew' => true,
                'review_on' => '2026-12-17',
                'crew_note' => 'Software Company Project crew 1 · Omar Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1880.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectCrew::query()->updateOrCreate(
            ['language_name' => 'Software Company Project crew 2 · Layla Khan Cedarhall · Cedarhall'],
            [
                'language_name' => 'Software Company Project crew 2 · Layla Khan Cedarhall · Cedarhall',
                'hourly_rate' => 1904.00,
                'hours_week' => 50,
                'active_crew' => false,
                'review_on' => '2026-12-18',
                'crew_note' => 'Software Company Project crew 2 · Layla Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1904.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectCrew::query()->updateOrCreate(
            ['language_name' => 'Software Company Project crew 3 · Hassan Nasser Cedarhall · Cedarhall'],
            [
                'language_name' => 'Software Company Project crew 3 · Hassan Nasser Cedarhall · Cedarhall',
                'hourly_rate' => 1928.00,
                'hours_week' => 55,
                'active_crew' => true,
                'review_on' => '2026-12-19',
                'crew_note' => 'Software Company Project crew 3 · Hassan Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1928.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectCrew::query()->updateOrCreate(
            ['language_name' => 'Software Company Project crew 4 · Yara Khan Cedarhall · Cedarhall'],
            [
                'language_name' => 'Software Company Project crew 4 · Yara Khan Cedarhall · Cedarhall',
                'hourly_rate' => 1952.00,
                'hours_week' => 60,
                'active_crew' => false,
                'review_on' => '2026-12-20',
                'crew_note' => 'Software Company Project crew 4 · Yara Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1952.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectSupply::query()->updateOrCreate(
            ['tax_number' => 'Software Company Project supply 1 · Karim Nasser Cedarhall · Cedarhall'],
            [
                'tax_number' => 'Software Company Project supply 1 · Karim Nasser Cedarhall · Cedarhall',
                'pack_qty' => 45,
                'preferred' => true,
                'min_order' => 45,
                'contract_until' => '2026-12-17',
                'supply_note' => 'Software Company Project supply 1 · Karim Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1891.00 AED. It belongs on the Suppliers · Software Company Project book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectSupply::query()->updateOrCreate(
            ['tax_number' => 'Software Company Project supply 2 · Hiba Khan Cedarhall · Cedarhall'],
            [
                'tax_number' => 'Software Company Project supply 2 · Hiba Khan Cedarhall · Cedarhall',
                'pack_qty' => 50,
                'preferred' => false,
                'min_order' => 50,
                'contract_until' => '2026-12-18',
                'supply_note' => 'Software Company Project supply 2 · Hiba Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1915.00 AED. It belongs on the Suppliers · Software Company Project book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectSupply::query()->updateOrCreate(
            ['tax_number' => 'Software Company Project supply 3 · Samir Nasser Cedarhall · Cedarhall'],
            [
                'tax_number' => 'Software Company Project supply 3 · Samir Nasser Cedarhall · Cedarhall',
                'pack_qty' => 55,
                'preferred' => true,
                'min_order' => 55,
                'contract_until' => '2026-12-19',
                'supply_note' => 'Software Company Project supply 3 · Samir Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1939.00 AED. It belongs on the Suppliers · Software Company Project book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectSupply::query()->updateOrCreate(
            ['tax_number' => 'Software Company Project supply 4 · Dina Khan Cedarhall · Cedarhall'],
            [
                'tax_number' => 'Software Company Project supply 4 · Dina Khan Cedarhall · Cedarhall',
                'pack_qty' => 60,
                'preferred' => false,
                'min_order' => 60,
                'contract_until' => '2026-12-20',
                'supply_note' => 'Software Company Project supply 4 · Dina Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1963.00 AED. It belongs on the Suppliers · Software Company Project book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectDiary::query()->updateOrCreate(
            ['location_name' => 'Software Company Project diary 1 · Rashid Nasser Cedarhall · Cedarhall'],
            [
                'location_name' => 'Software Company Project diary 1 · Rashid Nasser Cedarhall · Cedarhall',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => true,
                'severity' => 'info',
                'public_flag' => true,
                'diary_note' => 'Software Company Project diary 1 · Rashid Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1902.00 AED. It belongs on the Diary · Cedarhall book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectDiary::query()->updateOrCreate(
            ['location_name' => 'Software Company Project diary 2 · Salma Khan Cedarhall · Cedarhall'],
            [
                'location_name' => 'Software Company Project diary 2 · Salma Khan Cedarhall · Cedarhall',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => false,
                'severity' => 'watch',
                'public_flag' => false,
                'diary_note' => 'Software Company Project diary 2 · Salma Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1926.00 AED. It belongs on the Diary · Cedarhall book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectDiary::query()->updateOrCreate(
            ['location_name' => 'Software Company Project diary 3 · Farid Nasser Cedarhall · Cedarhall'],
            [
                'location_name' => 'Software Company Project diary 3 · Farid Nasser Cedarhall · Cedarhall',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => true,
                'severity' => 'act',
                'public_flag' => true,
                'diary_note' => 'Software Company Project diary 3 · Farid Nasser Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1950.00 AED. It belongs on the Diary · Cedarhall book and is not reused by another application.'
            ]
        );
        SoftwareCompanyProjectDiary::query()->updateOrCreate(
            ['location_name' => 'Software Company Project diary 4 · Amira Khan Cedarhall · Cedarhall'],
            [
                'location_name' => 'Software Company Project diary 4 · Amira Khan Cedarhall · Cedarhall',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => false,
                'severity' => 'stop',
                'public_flag' => false,
                'diary_note' => 'Software Company Project diary 4 · Amira Khan Cedarhall · Cedarhall is a local business row for Cedarhall in Dubai, United Arab Emirates. The amount on this row is 1974.00 AED. It belongs on the Diary · Cedarhall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'software-company-project-open'],
            [
                'title' => 'How Cedarhall opens Software Company Project',
                'excerpt' => 'Open Cedarhall when the desk in Dubai needs Software Company Project handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Cedarhall in Dubai runs Software Company Project from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'software-company-project-monday'],
            [
                'title' => 'Software Company Project Monday checklist',
                'category' => 'local business',
                'body' => 'Open Software Company Project, then Money · Cedarhall, then Diary · Cedarhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
