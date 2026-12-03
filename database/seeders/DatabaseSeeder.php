<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingEventPlannerRecord;
use App\Models\ManufacturingEventPlannerParty;
use App\Models\ManufacturingEventPlannerCash;
use App\Models\ManufacturingEventPlannerCrew;
use App\Models\ManufacturingEventPlannerSupply;
use App\Models\ManufacturingEventPlannerDiary;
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
                'name' => 'Mapleforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97100000209',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-event-planner.test'],
            [
                'name' => 'Omar Aziz Mapleforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+971000002091',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-event-planner.test'],
            [
                'name' => 'Layla Hassan Mapleforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+971000002092',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Mapleforge',
            'legal_name' => 'Mapleforge Manufacturing Event Planner',
            'tagline' => 'Manufacturing Event Planner in Dubai',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'currency' => 'AED',
            'address' => '309 Sheikh Zayed Road, Dubai, United Arab Emirates',
            'timezone' => 'Asia/Dubai',
            'locale' => 'en_AE',
            'company_phone' => '+97100000209',
            'company_email' => 'hello@manufacturing-event-planner.test',
            'whatsapp' => '97100000209',
            'service_area' => 'Dubai, United Arab Emirates',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'MAPL-0209',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingEventPlannerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Event Planner record 1 · Omar Aziz Mapleforge · Mapleforge'],
            [
                'work_order_no' => 'Manufacturing Event Planner record 1 · Omar Aziz Mapleforge · Mapleforge',
                'batch_code' => 'Dubai Batch 1',
                'qty_good' => 31,
                'opened_on' => '2026-12-21',
                'priority_band' => 'low',
                'renewal_on' => '2026-12-21'
            ]
        );
        ManufacturingEventPlannerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Event Planner record 2 · Layla Hassan Mapleforge · Mapleforge'],
            [
                'work_order_no' => 'Manufacturing Event Planner record 2 · Layla Hassan Mapleforge · Mapleforge',
                'batch_code' => 'Dubai Batch 2',
                'qty_good' => 36,
                'opened_on' => '2026-12-22',
                'priority_band' => 'normal',
                'renewal_on' => '2026-12-22'
            ]
        );
        ManufacturingEventPlannerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Event Planner record 3 · Hassan Aziz Mapleforge · Mapleforge'],
            [
                'work_order_no' => 'Manufacturing Event Planner record 3 · Hassan Aziz Mapleforge · Mapleforge',
                'batch_code' => 'Dubai Batch 3',
                'qty_good' => 41,
                'opened_on' => '2026-12-23',
                'priority_band' => 'high',
                'renewal_on' => '2026-12-23'
            ]
        );
        ManufacturingEventPlannerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Event Planner record 4 · Yara Hassan Mapleforge · Mapleforge'],
            [
                'work_order_no' => 'Manufacturing Event Planner record 4 · Yara Hassan Mapleforge · Mapleforge',
                'batch_code' => 'Dubai Batch 4',
                'qty_good' => 46,
                'opened_on' => '2026-12-24',
                'priority_band' => 'urgent',
                'renewal_on' => '2026-12-24'
            ]
        );
        ManufacturingEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Event Planner party 1 · Karim Aziz Mapleforge · Mapleforge'],
            [
                'account_name' => 'Manufacturing Event Planner party 1 · Karim Aziz Mapleforge · Mapleforge',
                'contact_name' => 'Karim Aziz Mapleforge',
                'city_name' => 'Karim Aziz Mapleforge',
                'due_on' => '2026-12-21',
                'channel_name' => 'Karim Aziz Mapleforge',
                'approved_flag' => true
            ]
        );
        ManufacturingEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Event Planner party 2 · Hiba Hassan Mapleforge · Mapleforge'],
            [
                'account_name' => 'Manufacturing Event Planner party 2 · Hiba Hassan Mapleforge · Mapleforge',
                'contact_name' => 'Hiba Hassan Mapleforge',
                'city_name' => 'Hiba Hassan Mapleforge',
                'due_on' => '2026-12-22',
                'channel_name' => 'Hiba Hassan Mapleforge',
                'approved_flag' => false
            ]
        );
        ManufacturingEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Event Planner party 3 · Samir Aziz Mapleforge · Mapleforge'],
            [
                'account_name' => 'Manufacturing Event Planner party 3 · Samir Aziz Mapleforge · Mapleforge',
                'contact_name' => 'Samir Aziz Mapleforge',
                'city_name' => 'Samir Aziz Mapleforge',
                'due_on' => '2026-12-23',
                'channel_name' => 'Samir Aziz Mapleforge',
                'approved_flag' => true
            ]
        );
        ManufacturingEventPlannerParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Event Planner party 4 · Dina Hassan Mapleforge · Mapleforge'],
            [
                'account_name' => 'Manufacturing Event Planner party 4 · Dina Hassan Mapleforge · Mapleforge',
                'contact_name' => 'Dina Hassan Mapleforge',
                'city_name' => 'Dina Hassan Mapleforge',
                'due_on' => '2026-12-24',
                'channel_name' => 'Dina Hassan Mapleforge',
                'approved_flag' => false
            ]
        );
        ManufacturingEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Event Planner cash 1 · Rashid Aziz Mapleforge · Mapleforge'],
            [
                'payer_name' => 'Manufacturing Event Planner cash 1 · Rashid Aziz Mapleforge · Mapleforge',
                'due_on' => '2026-12-21',
                'net_amount' => 4033.00,
                'paid_amount' => 4033.00,
                'approved_flag' => true,
                'money_note' => 'Manufacturing Event Planner cash 1 · Rashid Aziz Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4033.00 AED. It belongs on the Money · Mapleforge book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Event Planner cash 2 · Salma Hassan Mapleforge · Mapleforge'],
            [
                'payer_name' => 'Manufacturing Event Planner cash 2 · Salma Hassan Mapleforge · Mapleforge',
                'due_on' => '2026-12-22',
                'net_amount' => 4057.00,
                'paid_amount' => 4057.00,
                'approved_flag' => false,
                'money_note' => 'Manufacturing Event Planner cash 2 · Salma Hassan Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4057.00 AED. It belongs on the Money · Mapleforge book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Event Planner cash 3 · Farid Aziz Mapleforge · Mapleforge'],
            [
                'payer_name' => 'Manufacturing Event Planner cash 3 · Farid Aziz Mapleforge · Mapleforge',
                'due_on' => '2026-12-23',
                'net_amount' => 4081.00,
                'paid_amount' => 4081.00,
                'approved_flag' => true,
                'money_note' => 'Manufacturing Event Planner cash 3 · Farid Aziz Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4081.00 AED. It belongs on the Money · Mapleforge book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Event Planner cash 4 · Amira Hassan Mapleforge · Mapleforge'],
            [
                'payer_name' => 'Manufacturing Event Planner cash 4 · Amira Hassan Mapleforge · Mapleforge',
                'due_on' => '2026-12-24',
                'net_amount' => 4105.00,
                'paid_amount' => 4105.00,
                'approved_flag' => false,
                'money_note' => 'Manufacturing Event Planner cash 4 · Amira Hassan Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4105.00 AED. It belongs on the Money · Mapleforge book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Event Planner crew 1 · Omar Aziz Mapleforge · Mapleforge'],
            [
                'role_title' => 'Manufacturing Event Planner crew 1 · Omar Aziz Mapleforge · Mapleforge',
                'hourly_rate' => 4044.00,
                'hired_on' => '2026-12-21',
                'active_crew' => true,
                'skill_name' => 'Omar Aziz Mapleforge',
                'crew_note' => 'Manufacturing Event Planner crew 1 · Omar Aziz Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4044.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Event Planner crew 2 · Layla Hassan Mapleforge · Mapleforge'],
            [
                'role_title' => 'Manufacturing Event Planner crew 2 · Layla Hassan Mapleforge · Mapleforge',
                'hourly_rate' => 4068.00,
                'hired_on' => '2026-12-22',
                'active_crew' => false,
                'skill_name' => 'Layla Hassan Mapleforge',
                'crew_note' => 'Manufacturing Event Planner crew 2 · Layla Hassan Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4068.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Event Planner crew 3 · Hassan Aziz Mapleforge · Mapleforge'],
            [
                'role_title' => 'Manufacturing Event Planner crew 3 · Hassan Aziz Mapleforge · Mapleforge',
                'hourly_rate' => 4092.00,
                'hired_on' => '2026-12-23',
                'active_crew' => true,
                'skill_name' => 'Hassan Aziz Mapleforge',
                'crew_note' => 'Manufacturing Event Planner crew 3 · Hassan Aziz Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4092.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Event Planner crew 4 · Yara Hassan Mapleforge · Mapleforge'],
            [
                'role_title' => 'Manufacturing Event Planner crew 4 · Yara Hassan Mapleforge · Mapleforge',
                'hourly_rate' => 4116.00,
                'hired_on' => '2026-12-24',
                'active_crew' => false,
                'skill_name' => 'Yara Hassan Mapleforge',
                'crew_note' => 'Manufacturing Event Planner crew 4 · Yara Hassan Mapleforge · Mapleforge is a manufacturing row for Mapleforge in Dubai, United Arab Emirates. The amount on this row is 4116.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.'
            ]
        );
        ManufacturingEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Event Planner supply 1 · Karim Aziz Mapleforge · Mapleforge'],
            [
                'item_name' => 'Manufacturing Event Planner supply 1 · Karim Aziz Mapleforge · Mapleforge',
                'pack_qty' => 31,
                'next_delivery' => '2026-12-21',
                'min_order' => 31,
                'quality_ok' => true,
                'currency_code' => 'Dubai Currency 1'
            ]
        );
        ManufacturingEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Event Planner supply 2 · Hiba Hassan Mapleforge · Mapleforge'],
            [
                'item_name' => 'Manufacturing Event Planner supply 2 · Hiba Hassan Mapleforge · Mapleforge',
                'pack_qty' => 36,
                'next_delivery' => '2026-12-22',
                'min_order' => 36,
                'quality_ok' => false,
                'currency_code' => 'Dubai Currency 2'
            ]
        );
        ManufacturingEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Event Planner supply 3 · Samir Aziz Mapleforge · Mapleforge'],
            [
                'item_name' => 'Manufacturing Event Planner supply 3 · Samir Aziz Mapleforge · Mapleforge',
                'pack_qty' => 41,
                'next_delivery' => '2026-12-23',
                'min_order' => 41,
                'quality_ok' => true,
                'currency_code' => 'Dubai Currency 3'
            ]
        );
        ManufacturingEventPlannerSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Event Planner supply 4 · Dina Hassan Mapleforge · Mapleforge'],
            [
                'item_name' => 'Manufacturing Event Planner supply 4 · Dina Hassan Mapleforge · Mapleforge',
                'pack_qty' => 46,
                'next_delivery' => '2026-12-24',
                'min_order' => 46,
                'quality_ok' => false,
                'currency_code' => 'Dubai Currency 4'
            ]
        );
        ManufacturingEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Event Planner diary 1 · Rashid Aziz Mapleforge · Mapleforge'],
            [
                'owner_name' => 'Manufacturing Event Planner diary 1 · Rashid Aziz Mapleforge · Mapleforge',
                'witness_name' => 'Rashid Aziz Mapleforge',
                'minutes_spent' => 31,
                'public_flag' => true,
                'next_step' => 'Dubai Next step 1',
                'happened_on' => '2026-12-21'
            ]
        );
        ManufacturingEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Event Planner diary 2 · Salma Hassan Mapleforge · Mapleforge'],
            [
                'owner_name' => 'Manufacturing Event Planner diary 2 · Salma Hassan Mapleforge · Mapleforge',
                'witness_name' => 'Salma Hassan Mapleforge',
                'minutes_spent' => 36,
                'public_flag' => false,
                'next_step' => 'Dubai Next step 2',
                'happened_on' => '2026-12-22'
            ]
        );
        ManufacturingEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Event Planner diary 3 · Farid Aziz Mapleforge · Mapleforge'],
            [
                'owner_name' => 'Manufacturing Event Planner diary 3 · Farid Aziz Mapleforge · Mapleforge',
                'witness_name' => 'Farid Aziz Mapleforge',
                'minutes_spent' => 41,
                'public_flag' => true,
                'next_step' => 'Dubai Next step 3',
                'happened_on' => '2026-12-23'
            ]
        );
        ManufacturingEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Event Planner diary 4 · Amira Hassan Mapleforge · Mapleforge'],
            [
                'owner_name' => 'Manufacturing Event Planner diary 4 · Amira Hassan Mapleforge · Mapleforge',
                'witness_name' => 'Amira Hassan Mapleforge',
                'minutes_spent' => 46,
                'public_flag' => false,
                'next_step' => 'Dubai Next step 4',
                'happened_on' => '2026-12-24'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-event-planner-open'],
            [
                'title' => 'How Mapleforge opens Manufacturing Event Planner',
                'excerpt' => 'Manufacturing Event Planner is the operating desk Mapleforge uses in Dubai for manufacturing work: customers, stock, money, and the people on the plant.',
                'body' => 'Mapleforge in Dubai runs Manufacturing Event Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-event-planner-monday'],
            [
                'title' => 'Manufacturing Event Planner Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Event Planner, then Money · Mapleforge, then Diary · Mapleforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
