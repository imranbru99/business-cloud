<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessCloudRecord;
use App\Models\BusinessCloudParty;
use App\Models\BusinessCloudCash;
use App\Models\BusinessCloudCrew;
use App\Models\BusinessCloudSupply;
use App\Models\BusinessCloudDiary;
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
                'name' => 'Anchorwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000977',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-cloud.test'],
            [
                'name' => 'Mateo Almeida Anchorwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000009771',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-cloud.test'],
            [
                'name' => 'Sofia Costa Anchorwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000009772',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchorwest',
            'legal_name' => 'Anchorwest Business Cloud',
            'tagline' => 'Business Cloud in Buenos Aires',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '1077 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000977',
            'company_email' => 'hello@business-cloud.test',
            'whatsapp' => '5400000977',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'ANCH-0977',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessCloudRecord::query()->updateOrCreate(
            ['job_title' => 'Business Cloud record 1 · Mateo Almeida Anchorwest · Anchorwest'],
            [
                'job_title' => 'Business Cloud record 1 · Mateo Almeida Anchorwest · Anchorwest',
                'booked_for' => '2026-12-06 08:15:00',
                'due_on' => '2026-12-06',
                'owner_name' => 'Mateo Almeida Anchorwest',
                'balance_due' => 4203.00,
                'condition_note' => 'Business Cloud record 1 · Mateo Almeida Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4203.00 ARS. It belongs on the Business Cloud book and is not reused by another application.'
            ]
        );
        BusinessCloudRecord::query()->updateOrCreate(
            ['job_title' => 'Business Cloud record 2 · Sofia Costa Anchorwest · Anchorwest'],
            [
                'job_title' => 'Business Cloud record 2 · Sofia Costa Anchorwest · Anchorwest',
                'booked_for' => '2026-12-07 09:15:00',
                'due_on' => '2026-12-07',
                'owner_name' => 'Sofia Costa Anchorwest',
                'balance_due' => 4227.00,
                'condition_note' => 'Business Cloud record 2 · Sofia Costa Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4227.00 ARS. It belongs on the Business Cloud book and is not reused by another application.'
            ]
        );
        BusinessCloudRecord::query()->updateOrCreate(
            ['job_title' => 'Business Cloud record 3 · Camila Almeida Anchorwest · Anchorwest'],
            [
                'job_title' => 'Business Cloud record 3 · Camila Almeida Anchorwest · Anchorwest',
                'booked_for' => '2026-12-08 10:15:00',
                'due_on' => '2026-12-08',
                'owner_name' => 'Camila Almeida Anchorwest',
                'balance_due' => 4251.00,
                'condition_note' => 'Business Cloud record 3 · Camila Almeida Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4251.00 ARS. It belongs on the Business Cloud book and is not reused by another application.'
            ]
        );
        BusinessCloudRecord::query()->updateOrCreate(
            ['job_title' => 'Business Cloud record 4 · Andre Costa Anchorwest · Anchorwest'],
            [
                'job_title' => 'Business Cloud record 4 · Andre Costa Anchorwest · Anchorwest',
                'booked_for' => '2026-12-09 11:15:00',
                'due_on' => '2026-12-09',
                'owner_name' => 'Andre Costa Anchorwest',
                'balance_due' => 4275.00,
                'condition_note' => 'Business Cloud record 4 · Andre Costa Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4275.00 ARS. It belongs on the Business Cloud book and is not reused by another application.'
            ]
        );
        BusinessCloudParty::query()->updateOrCreate(
            ['account_name' => 'Business Cloud party 1 · Lucia Almeida Anchorwest · Anchorwest'],
            [
                'account_name' => 'Business Cloud party 1 · Lucia Almeida Anchorwest · Anchorwest',
                'phone_no' => 'Buenos Aires Phone 1',
                'city_name' => 'Lucia Almeida Anchorwest',
                'quantity_count' => 79,
                'window_end' => '2026-12-06 08:15:00',
                'renewal_on' => '2026-12-06'
            ]
        );
        BusinessCloudParty::query()->updateOrCreate(
            ['account_name' => 'Business Cloud party 2 · Diego Costa Anchorwest · Anchorwest'],
            [
                'account_name' => 'Business Cloud party 2 · Diego Costa Anchorwest · Anchorwest',
                'phone_no' => 'Buenos Aires Phone 2',
                'city_name' => 'Diego Costa Anchorwest',
                'quantity_count' => 84,
                'window_end' => '2026-12-07 09:15:00',
                'renewal_on' => '2026-12-07'
            ]
        );
        BusinessCloudParty::query()->updateOrCreate(
            ['account_name' => 'Business Cloud party 3 · Valentina Almeida Anchorwest · Anchorwest'],
            [
                'account_name' => 'Business Cloud party 3 · Valentina Almeida Anchorwest · Anchorwest',
                'phone_no' => 'Buenos Aires Phone 3',
                'city_name' => 'Valentina Almeida Anchorwest',
                'quantity_count' => 89,
                'window_end' => '2026-12-08 10:15:00',
                'renewal_on' => '2026-12-08'
            ]
        );
        BusinessCloudParty::query()->updateOrCreate(
            ['account_name' => 'Business Cloud party 4 · Noah Costa Anchorwest · Anchorwest'],
            [
                'account_name' => 'Business Cloud party 4 · Noah Costa Anchorwest · Anchorwest',
                'phone_no' => 'Buenos Aires Phone 4',
                'city_name' => 'Noah Costa Anchorwest',
                'quantity_count' => 4,
                'window_end' => '2026-12-09 11:15:00',
                'renewal_on' => '2026-12-09'
            ]
        );
        BusinessCloudCash::query()->updateOrCreate(
            ['money_title' => 'Business Cloud cash 1 · Isabella Almeida Anchorwest · Anchorwest'],
            [
                'money_title' => 'Business Cloud cash 1 · Isabella Almeida Anchorwest · Anchorwest',
                'payer_name' => 'Isabella Almeida Anchorwest',
                'paid_amount' => 4225.00,
                'money_state' => 'draft',
                'late_fee' => 4225.00,
                'money_note' => 'Business Cloud cash 1 · Isabella Almeida Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4225.00 ARS. It belongs on the Money · Anchorwest book and is not reused by another application.'
            ]
        );
        BusinessCloudCash::query()->updateOrCreate(
            ['money_title' => 'Business Cloud cash 2 · Leo Costa Anchorwest · Anchorwest'],
            [
                'money_title' => 'Business Cloud cash 2 · Leo Costa Anchorwest · Anchorwest',
                'payer_name' => 'Leo Costa Anchorwest',
                'paid_amount' => 4249.00,
                'money_state' => 'sent',
                'late_fee' => 4249.00,
                'money_note' => 'Business Cloud cash 2 · Leo Costa Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4249.00 ARS. It belongs on the Money · Anchorwest book and is not reused by another application.'
            ]
        );
        BusinessCloudCash::query()->updateOrCreate(
            ['money_title' => 'Business Cloud cash 3 · Maya Almeida Anchorwest · Anchorwest'],
            [
                'money_title' => 'Business Cloud cash 3 · Maya Almeida Anchorwest · Anchorwest',
                'payer_name' => 'Maya Almeida Anchorwest',
                'paid_amount' => 4273.00,
                'money_state' => 'partial',
                'late_fee' => 4273.00,
                'money_note' => 'Business Cloud cash 3 · Maya Almeida Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4273.00 ARS. It belongs on the Money · Anchorwest book and is not reused by another application.'
            ]
        );
        BusinessCloudCash::query()->updateOrCreate(
            ['money_title' => 'Business Cloud cash 4 · Owen Costa Anchorwest · Anchorwest'],
            [
                'money_title' => 'Business Cloud cash 4 · Owen Costa Anchorwest · Anchorwest',
                'payer_name' => 'Owen Costa Anchorwest',
                'paid_amount' => 4297.00,
                'money_state' => 'paid',
                'late_fee' => 4297.00,
                'money_note' => 'Business Cloud cash 4 · Owen Costa Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4297.00 ARS. It belongs on the Money · Anchorwest book and is not reused by another application.'
            ]
        );
        BusinessCloudCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Cloud crew 1 · Mateo Almeida Anchorwest · Anchorwest'],
            [
                'crew_name' => 'Business Cloud crew 1 · Mateo Almeida Anchorwest · Anchorwest',
                'role_title' => 'Buenos Aires Role title 1',
                'skill_name' => 'Mateo Almeida Anchorwest',
                'review_on' => '2026-12-06',
                'overtime_ok' => true,
                'language_name' => 'Mateo Almeida Anchorwest'
            ]
        );
        BusinessCloudCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Cloud crew 2 · Sofia Costa Anchorwest · Anchorwest'],
            [
                'crew_name' => 'Business Cloud crew 2 · Sofia Costa Anchorwest · Anchorwest',
                'role_title' => 'Buenos Aires Role title 2',
                'skill_name' => 'Sofia Costa Anchorwest',
                'review_on' => '2026-12-07',
                'overtime_ok' => false,
                'language_name' => 'Sofia Costa Anchorwest'
            ]
        );
        BusinessCloudCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Cloud crew 3 · Camila Almeida Anchorwest · Anchorwest'],
            [
                'crew_name' => 'Business Cloud crew 3 · Camila Almeida Anchorwest · Anchorwest',
                'role_title' => 'Buenos Aires Role title 3',
                'skill_name' => 'Camila Almeida Anchorwest',
                'review_on' => '2026-12-08',
                'overtime_ok' => true,
                'language_name' => 'Camila Almeida Anchorwest'
            ]
        );
        BusinessCloudCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Cloud crew 4 · Andre Costa Anchorwest · Anchorwest'],
            [
                'crew_name' => 'Business Cloud crew 4 · Andre Costa Anchorwest · Anchorwest',
                'role_title' => 'Buenos Aires Role title 4',
                'skill_name' => 'Andre Costa Anchorwest',
                'review_on' => '2026-12-09',
                'overtime_ok' => false,
                'language_name' => 'Andre Costa Anchorwest'
            ]
        );
        BusinessCloudSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Cloud supply 1 · Lucia Almeida Anchorwest · Anchorwest'],
            [
                'supplier_name' => 'Business Cloud supply 1 · Lucia Almeida Anchorwest · Anchorwest',
                'sku_code' => 'Buenos Aires Supplier SKU 1',
                'pack_qty' => 79,
                'lead_days' => 79,
                'tax_number' => 'Buenos Aires Tax number 1',
                'currency_code' => 'Buenos Aires Currency 1'
            ]
        );
        BusinessCloudSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Cloud supply 2 · Diego Costa Anchorwest · Anchorwest'],
            [
                'supplier_name' => 'Business Cloud supply 2 · Diego Costa Anchorwest · Anchorwest',
                'sku_code' => 'Buenos Aires Supplier SKU 2',
                'pack_qty' => 84,
                'lead_days' => 84,
                'tax_number' => 'Buenos Aires Tax number 2',
                'currency_code' => 'Buenos Aires Currency 2'
            ]
        );
        BusinessCloudSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Cloud supply 3 · Valentina Almeida Anchorwest · Anchorwest'],
            [
                'supplier_name' => 'Business Cloud supply 3 · Valentina Almeida Anchorwest · Anchorwest',
                'sku_code' => 'Buenos Aires Supplier SKU 3',
                'pack_qty' => 89,
                'lead_days' => 89,
                'tax_number' => 'Buenos Aires Tax number 3',
                'currency_code' => 'Buenos Aires Currency 3'
            ]
        );
        BusinessCloudSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Cloud supply 4 · Noah Costa Anchorwest · Anchorwest'],
            [
                'supplier_name' => 'Business Cloud supply 4 · Noah Costa Anchorwest · Anchorwest',
                'sku_code' => 'Buenos Aires Supplier SKU 4',
                'pack_qty' => 4,
                'lead_days' => 4,
                'tax_number' => 'Buenos Aires Tax number 4',
                'currency_code' => 'Buenos Aires Currency 4'
            ]
        );
        BusinessCloudDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Cloud diary 1 · Isabella Almeida Anchorwest · Anchorwest'],
            [
                'entry_title' => 'Business Cloud diary 1 · Isabella Almeida Anchorwest · Anchorwest',
                'happened_at' => '2026-12-06 08:15:00',
                'location_name' => 'Isabella Almeida Anchorwest',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'Business Cloud diary 1 · Isabella Almeida Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4258.00 ARS. It belongs on the Diary · Anchorwest book and is not reused by another application.',
                'witness_name' => 'Isabella Almeida Anchorwest'
            ]
        );
        BusinessCloudDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Cloud diary 2 · Leo Costa Anchorwest · Anchorwest'],
            [
                'entry_title' => 'Business Cloud diary 2 · Leo Costa Anchorwest · Anchorwest',
                'happened_at' => '2026-12-07 09:15:00',
                'location_name' => 'Leo Costa Anchorwest',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Business Cloud diary 2 · Leo Costa Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4282.00 ARS. It belongs on the Diary · Anchorwest book and is not reused by another application.',
                'witness_name' => 'Leo Costa Anchorwest'
            ]
        );
        BusinessCloudDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Cloud diary 3 · Maya Almeida Anchorwest · Anchorwest'],
            [
                'entry_title' => 'Business Cloud diary 3 · Maya Almeida Anchorwest · Anchorwest',
                'happened_at' => '2026-12-08 10:15:00',
                'location_name' => 'Maya Almeida Anchorwest',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Business Cloud diary 3 · Maya Almeida Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4306.00 ARS. It belongs on the Diary · Anchorwest book and is not reused by another application.',
                'witness_name' => 'Maya Almeida Anchorwest'
            ]
        );
        BusinessCloudDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Cloud diary 4 · Owen Costa Anchorwest · Anchorwest'],
            [
                'entry_title' => 'Business Cloud diary 4 · Owen Costa Anchorwest · Anchorwest',
                'happened_at' => '2026-12-09 11:15:00',
                'location_name' => 'Owen Costa Anchorwest',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Business Cloud diary 4 · Owen Costa Anchorwest · Anchorwest is a local business row for Anchorwest in Buenos Aires, Argentina. The amount on this row is 4330.00 ARS. It belongs on the Diary · Anchorwest book and is not reused by another application.',
                'witness_name' => 'Owen Costa Anchorwest'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-cloud-open'],
            [
                'title' => 'How Anchorwest opens Business Cloud',
                'excerpt' => 'Business Cloud is the operating desk Anchorwest uses in Buenos Aires for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Anchorwest in Buenos Aires runs Business Cloud from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-cloud-monday'],
            [
                'title' => 'Business Cloud Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Cloud, then Money · Anchorwest, then Diary · Anchorwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
