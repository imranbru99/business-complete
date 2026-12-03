<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessCompleteRecord;
use App\Models\BusinessCompleteParty;
use App\Models\BusinessCompleteCash;
use App\Models\BusinessCompleteCrew;
use App\Models\BusinessCompleteSupply;
use App\Models\BusinessCompleteDiary;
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
                'name' => 'Juniperwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000986',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-complete.test'],
            [
                'name' => 'Elena Rossi Juniperwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000009861',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-complete.test'],
            [
                'name' => 'Jonas Berg Juniperwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000009862',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperwest',
            'legal_name' => 'Juniperwest Business Complete',
            'tagline' => 'Business Complete in Amsterdam',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '1086 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000986',
            'company_email' => 'hello@business-complete.test',
            'whatsapp' => '3100000986',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'JUNI-0986',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessCompleteRecord::query()->updateOrCreate(
            ['job_title' => 'Business Complete record 1 · Elena Rossi Juniperwest · Juniperwest'],
            [
                'job_title' => 'Business Complete record 1 · Elena Rossi Juniperwest · Juniperwest',
                'booked_for' => '2026-12-15 08:15:00',
                'due_on' => '2026-12-15',
                'priority_band' => 'low',
                'location_name' => 'Elena Rossi Juniperwest',
                'quantity_count' => 88
            ]
        );
        BusinessCompleteRecord::query()->updateOrCreate(
            ['job_title' => 'Business Complete record 2 · Jonas Berg Juniperwest · Juniperwest'],
            [
                'job_title' => 'Business Complete record 2 · Jonas Berg Juniperwest · Juniperwest',
                'booked_for' => '2026-12-16 09:15:00',
                'due_on' => '2026-12-16',
                'priority_band' => 'normal',
                'location_name' => 'Jonas Berg Juniperwest',
                'quantity_count' => 3
            ]
        );
        BusinessCompleteRecord::query()->updateOrCreate(
            ['job_title' => 'Business Complete record 3 · Ines Rossi Juniperwest · Juniperwest'],
            [
                'job_title' => 'Business Complete record 3 · Ines Rossi Juniperwest · Juniperwest',
                'booked_for' => '2026-12-17 10:15:00',
                'due_on' => '2026-12-17',
                'priority_band' => 'high',
                'location_name' => 'Ines Rossi Juniperwest',
                'quantity_count' => 8
            ]
        );
        BusinessCompleteRecord::query()->updateOrCreate(
            ['job_title' => 'Business Complete record 4 · Hugo Berg Juniperwest · Juniperwest'],
            [
                'job_title' => 'Business Complete record 4 · Hugo Berg Juniperwest · Juniperwest',
                'booked_for' => '2026-12-18 11:15:00',
                'due_on' => '2026-12-18',
                'priority_band' => 'urgent',
                'location_name' => 'Hugo Berg Juniperwest',
                'quantity_count' => 13
            ]
        );
        BusinessCompleteParty::query()->updateOrCreate(
            ['account_name' => 'Business Complete party 1 · Greta Rossi Juniperwest · Juniperwest'],
            [
                'account_name' => 'Business Complete party 1 · Greta Rossi Juniperwest · Juniperwest',
                'phone_no' => 'Amsterdam Phone 1',
                'city_name' => 'Greta Rossi Juniperwest',
                'window_start' => '2026-12-15 08:15:00',
                'approved_flag' => true,
                'condition_note' => 'Business Complete party 1 · Greta Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4385.00 EUR. It belongs on the Accounts · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteParty::query()->updateOrCreate(
            ['account_name' => 'Business Complete party 2 · Luca Berg Juniperwest · Juniperwest'],
            [
                'account_name' => 'Business Complete party 2 · Luca Berg Juniperwest · Juniperwest',
                'phone_no' => 'Amsterdam Phone 2',
                'city_name' => 'Luca Berg Juniperwest',
                'window_start' => '2026-12-16 09:15:00',
                'approved_flag' => false,
                'condition_note' => 'Business Complete party 2 · Luca Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4409.00 EUR. It belongs on the Accounts · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteParty::query()->updateOrCreate(
            ['account_name' => 'Business Complete party 3 · Freya Rossi Juniperwest · Juniperwest'],
            [
                'account_name' => 'Business Complete party 3 · Freya Rossi Juniperwest · Juniperwest',
                'phone_no' => 'Amsterdam Phone 3',
                'city_name' => 'Freya Rossi Juniperwest',
                'window_start' => '2026-12-17 10:15:00',
                'approved_flag' => true,
                'condition_note' => 'Business Complete party 3 · Freya Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4433.00 EUR. It belongs on the Accounts · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteParty::query()->updateOrCreate(
            ['account_name' => 'Business Complete party 4 · Mateo Berg Juniperwest · Juniperwest'],
            [
                'account_name' => 'Business Complete party 4 · Mateo Berg Juniperwest · Juniperwest',
                'phone_no' => 'Amsterdam Phone 4',
                'city_name' => 'Mateo Berg Juniperwest',
                'window_start' => '2026-12-18 11:15:00',
                'approved_flag' => false,
                'condition_note' => 'Business Complete party 4 · Mateo Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4457.00 EUR. It belongs on the Accounts · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteCash::query()->updateOrCreate(
            ['money_title' => 'Business Complete cash 1 · Clara Rossi Juniperwest · Juniperwest'],
            [
                'money_title' => 'Business Complete cash 1 · Clara Rossi Juniperwest · Juniperwest',
                'payer_name' => 'Clara Rossi Juniperwest',
                'chase_on' => '2026-12-15',
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Business Complete cash 1 · Clara Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4396.00 EUR. It belongs on the Money · Juniperwest book and is not reused by another application.'
            ]
        );
        BusinessCompleteCash::query()->updateOrCreate(
            ['money_title' => 'Business Complete cash 2 · Soren Berg Juniperwest · Juniperwest'],
            [
                'money_title' => 'Business Complete cash 2 · Soren Berg Juniperwest · Juniperwest',
                'payer_name' => 'Soren Berg Juniperwest',
                'chase_on' => '2026-12-16',
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Business Complete cash 2 · Soren Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4420.00 EUR. It belongs on the Money · Juniperwest book and is not reused by another application.'
            ]
        );
        BusinessCompleteCash::query()->updateOrCreate(
            ['money_title' => 'Business Complete cash 3 · Petra Rossi Juniperwest · Juniperwest'],
            [
                'money_title' => 'Business Complete cash 3 · Petra Rossi Juniperwest · Juniperwest',
                'payer_name' => 'Petra Rossi Juniperwest',
                'chase_on' => '2026-12-17',
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Business Complete cash 3 · Petra Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4444.00 EUR. It belongs on the Money · Juniperwest book and is not reused by another application.'
            ]
        );
        BusinessCompleteCash::query()->updateOrCreate(
            ['money_title' => 'Business Complete cash 4 · Nolan Berg Juniperwest · Juniperwest'],
            [
                'money_title' => 'Business Complete cash 4 · Nolan Berg Juniperwest · Juniperwest',
                'payer_name' => 'Nolan Berg Juniperwest',
                'chase_on' => '2026-12-18',
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Business Complete cash 4 · Nolan Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4468.00 EUR. It belongs on the Money · Juniperwest book and is not reused by another application.'
            ]
        );
        BusinessCompleteCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Complete crew 1 · Elena Rossi Juniperwest · Juniperwest'],
            [
                'crew_name' => 'Business Complete crew 1 · Elena Rossi Juniperwest · Juniperwest',
                'shift_name' => 'open',
                'hourly_rate' => 4407.00,
                'hours_week' => 88,
                'review_on' => '2026-12-15',
                'overtime_ok' => true
            ]
        );
        BusinessCompleteCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Complete crew 2 · Jonas Berg Juniperwest · Juniperwest'],
            [
                'crew_name' => 'Business Complete crew 2 · Jonas Berg Juniperwest · Juniperwest',
                'shift_name' => 'mid',
                'hourly_rate' => 4431.00,
                'hours_week' => 3,
                'review_on' => '2026-12-16',
                'overtime_ok' => false
            ]
        );
        BusinessCompleteCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Complete crew 3 · Ines Rossi Juniperwest · Juniperwest'],
            [
                'crew_name' => 'Business Complete crew 3 · Ines Rossi Juniperwest · Juniperwest',
                'shift_name' => 'close',
                'hourly_rate' => 4455.00,
                'hours_week' => 8,
                'review_on' => '2026-12-17',
                'overtime_ok' => true
            ]
        );
        BusinessCompleteCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Complete crew 4 · Hugo Berg Juniperwest · Juniperwest'],
            [
                'crew_name' => 'Business Complete crew 4 · Hugo Berg Juniperwest · Juniperwest',
                'shift_name' => 'night',
                'hourly_rate' => 4479.00,
                'hours_week' => 13,
                'review_on' => '2026-12-18',
                'overtime_ok' => false
            ]
        );
        BusinessCompleteSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Complete supply 1 · Greta Rossi Juniperwest · Juniperwest'],
            [
                'supplier_name' => 'Business Complete supply 1 · Greta Rossi Juniperwest · Juniperwest',
                'sku_code' => 'Amsterdam Supplier SKU 1',
                'last_cost' => 4418.00,
                'lead_days' => 88,
                'contract_until' => '2026-12-15',
                'supply_note' => 'Business Complete supply 1 · Greta Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4418.00 EUR. It belongs on the Suppliers · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Complete supply 2 · Luca Berg Juniperwest · Juniperwest'],
            [
                'supplier_name' => 'Business Complete supply 2 · Luca Berg Juniperwest · Juniperwest',
                'sku_code' => 'Amsterdam Supplier SKU 2',
                'last_cost' => 4442.00,
                'lead_days' => 3,
                'contract_until' => '2026-12-16',
                'supply_note' => 'Business Complete supply 2 · Luca Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4442.00 EUR. It belongs on the Suppliers · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Complete supply 3 · Freya Rossi Juniperwest · Juniperwest'],
            [
                'supplier_name' => 'Business Complete supply 3 · Freya Rossi Juniperwest · Juniperwest',
                'sku_code' => 'Amsterdam Supplier SKU 3',
                'last_cost' => 4466.00,
                'lead_days' => 8,
                'contract_until' => '2026-12-17',
                'supply_note' => 'Business Complete supply 3 · Freya Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4466.00 EUR. It belongs on the Suppliers · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Complete supply 4 · Mateo Berg Juniperwest · Juniperwest'],
            [
                'supplier_name' => 'Business Complete supply 4 · Mateo Berg Juniperwest · Juniperwest',
                'sku_code' => 'Amsterdam Supplier SKU 4',
                'last_cost' => 4490.00,
                'lead_days' => 13,
                'contract_until' => '2026-12-18',
                'supply_note' => 'Business Complete supply 4 · Mateo Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4490.00 EUR. It belongs on the Suppliers · Business Complete book and is not reused by another application.'
            ]
        );
        BusinessCompleteDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Complete diary 1 · Clara Rossi Juniperwest · Juniperwest'],
            [
                'entry_title' => 'Business Complete diary 1 · Clara Rossi Juniperwest · Juniperwest',
                'happened_at' => '2026-12-15 08:15:00',
                'location_name' => 'Clara Rossi Juniperwest',
                'cost_impact' => 4429.00,
                'next_step' => 'Amsterdam Next step 1',
                'diary_note' => 'Business Complete diary 1 · Clara Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4429.00 EUR. It belongs on the Diary · Juniperwest book and is not reused by another application.'
            ]
        );
        BusinessCompleteDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Complete diary 2 · Soren Berg Juniperwest · Juniperwest'],
            [
                'entry_title' => 'Business Complete diary 2 · Soren Berg Juniperwest · Juniperwest',
                'happened_at' => '2026-12-16 09:15:00',
                'location_name' => 'Soren Berg Juniperwest',
                'cost_impact' => 4453.00,
                'next_step' => 'Amsterdam Next step 2',
                'diary_note' => 'Business Complete diary 2 · Soren Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4453.00 EUR. It belongs on the Diary · Juniperwest book and is not reused by another application.'
            ]
        );
        BusinessCompleteDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Complete diary 3 · Petra Rossi Juniperwest · Juniperwest'],
            [
                'entry_title' => 'Business Complete diary 3 · Petra Rossi Juniperwest · Juniperwest',
                'happened_at' => '2026-12-17 10:15:00',
                'location_name' => 'Petra Rossi Juniperwest',
                'cost_impact' => 4477.00,
                'next_step' => 'Amsterdam Next step 3',
                'diary_note' => 'Business Complete diary 3 · Petra Rossi Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4477.00 EUR. It belongs on the Diary · Juniperwest book and is not reused by another application.'
            ]
        );
        BusinessCompleteDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Complete diary 4 · Nolan Berg Juniperwest · Juniperwest'],
            [
                'entry_title' => 'Business Complete diary 4 · Nolan Berg Juniperwest · Juniperwest',
                'happened_at' => '2026-12-18 11:15:00',
                'location_name' => 'Nolan Berg Juniperwest',
                'cost_impact' => 4501.00,
                'next_step' => 'Amsterdam Next step 4',
                'diary_note' => 'Business Complete diary 4 · Nolan Berg Juniperwest · Juniperwest is a local business row for Juniperwest in Amsterdam, Netherlands. The amount on this row is 4501.00 EUR. It belongs on the Diary · Juniperwest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-complete-open'],
            [
                'title' => 'How Juniperwest opens Business Complete',
                'excerpt' => 'In Amsterdam, Juniperwest runs Business Complete as the daily book of the desk, from the first quote to the paid invoice.',
                'body' => 'Juniperwest in Amsterdam runs Business Complete from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-complete-monday'],
            [
                'title' => 'Business Complete Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Complete, then Money · Juniperwest, then Diary · Juniperwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
