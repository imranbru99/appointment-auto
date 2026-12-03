<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AppointmentAutoRecord;
use App\Models\AppointmentAutoParty;
use App\Models\AppointmentAutoCash;
use App\Models\AppointmentAutoCrew;
use App\Models\AppointmentAutoSupply;
use App\Models\AppointmentAutoDiary;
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
                'name' => 'Ivoryloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000735',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@appointment-auto.test'],
            [
                'name' => 'Elena Silva Ivoryloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000007351',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@appointment-auto.test'],
            [
                'name' => 'Jonas Horvat Ivoryloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000007352',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivoryloft',
            'legal_name' => 'Ivoryloft Appointment Auto',
            'tagline' => 'Appointment Auto in Sydney',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '835 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000735',
            'company_email' => 'hello@appointment-auto.test',
            'whatsapp' => '6100000735',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'IVOR-0735',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AppointmentAutoRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Auto record 1 · Elena Silva Ivoryloft · Ivoryloft'],
            [
                'visit_title' => 'Appointment Auto record 1 · Elena Silva Ivoryloft · Ivoryloft',
                'booked_for' => '2026-12-07 08:15:00',
                'visit_fee' => 4405.00,
                'odometer_km' => 17,
                'due_on' => '2026-12-07',
                'quantity_count' => 17
            ]
        );
        AppointmentAutoRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Auto record 2 · Jonas Horvat Ivoryloft · Ivoryloft'],
            [
                'visit_title' => 'Appointment Auto record 2 · Jonas Horvat Ivoryloft · Ivoryloft',
                'booked_for' => '2026-12-08 09:15:00',
                'visit_fee' => 4429.00,
                'odometer_km' => 22,
                'due_on' => '2026-12-08',
                'quantity_count' => 22
            ]
        );
        AppointmentAutoRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Auto record 3 · Ines Silva Ivoryloft · Ivoryloft'],
            [
                'visit_title' => 'Appointment Auto record 3 · Ines Silva Ivoryloft · Ivoryloft',
                'booked_for' => '2026-12-09 10:15:00',
                'visit_fee' => 4453.00,
                'odometer_km' => 27,
                'due_on' => '2026-12-09',
                'quantity_count' => 27
            ]
        );
        AppointmentAutoRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Auto record 4 · Hugo Horvat Ivoryloft · Ivoryloft'],
            [
                'visit_title' => 'Appointment Auto record 4 · Hugo Horvat Ivoryloft · Ivoryloft',
                'booked_for' => '2026-12-10 11:15:00',
                'visit_fee' => 4477.00,
                'odometer_km' => 32,
                'due_on' => '2026-12-10',
                'quantity_count' => 32
            ]
        );
        AppointmentAutoParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Auto party 1 · Greta Silva Ivoryloft · Ivoryloft'],
            [
                'account_name' => 'Appointment Auto party 1 · Greta Silva Ivoryloft · Ivoryloft',
                'contact_name' => 'Greta Silva Ivoryloft',
                'due_on' => '2026-12-07',
                'priority_band' => 'low',
                'money_amount' => 4416.00,
                'handler_name' => 'Greta Silva Ivoryloft'
            ]
        );
        AppointmentAutoParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Auto party 2 · Luca Horvat Ivoryloft · Ivoryloft'],
            [
                'account_name' => 'Appointment Auto party 2 · Luca Horvat Ivoryloft · Ivoryloft',
                'contact_name' => 'Luca Horvat Ivoryloft',
                'due_on' => '2026-12-08',
                'priority_band' => 'normal',
                'money_amount' => 4440.00,
                'handler_name' => 'Luca Horvat Ivoryloft'
            ]
        );
        AppointmentAutoParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Auto party 3 · Freya Silva Ivoryloft · Ivoryloft'],
            [
                'account_name' => 'Appointment Auto party 3 · Freya Silva Ivoryloft · Ivoryloft',
                'contact_name' => 'Freya Silva Ivoryloft',
                'due_on' => '2026-12-09',
                'priority_band' => 'high',
                'money_amount' => 4464.00,
                'handler_name' => 'Freya Silva Ivoryloft'
            ]
        );
        AppointmentAutoParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Auto party 4 · Mateo Horvat Ivoryloft · Ivoryloft'],
            [
                'account_name' => 'Appointment Auto party 4 · Mateo Horvat Ivoryloft · Ivoryloft',
                'contact_name' => 'Mateo Horvat Ivoryloft',
                'due_on' => '2026-12-10',
                'priority_band' => 'urgent',
                'money_amount' => 4488.00,
                'handler_name' => 'Mateo Horvat Ivoryloft'
            ]
        );
        AppointmentAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Appointment Auto cash 1 · Clara Silva Ivoryloft · Ivoryloft'],
            [
                'payer_name' => 'Appointment Auto cash 1 · Clara Silva Ivoryloft · Ivoryloft',
                'tax_amount' => 4427.00,
                'reference_code' => 'Sydney Reference 1',
                'receipt_sent' => true,
                'late_fee' => 4427.00,
                'money_note' => 'Appointment Auto cash 1 · Clara Silva Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4427.00 AUD. It belongs on the Money · Ivoryloft book and is not reused by another application.'
            ]
        );
        AppointmentAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Appointment Auto cash 2 · Soren Horvat Ivoryloft · Ivoryloft'],
            [
                'payer_name' => 'Appointment Auto cash 2 · Soren Horvat Ivoryloft · Ivoryloft',
                'tax_amount' => 4451.00,
                'reference_code' => 'Sydney Reference 2',
                'receipt_sent' => false,
                'late_fee' => 4451.00,
                'money_note' => 'Appointment Auto cash 2 · Soren Horvat Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4451.00 AUD. It belongs on the Money · Ivoryloft book and is not reused by another application.'
            ]
        );
        AppointmentAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Appointment Auto cash 3 · Petra Silva Ivoryloft · Ivoryloft'],
            [
                'payer_name' => 'Appointment Auto cash 3 · Petra Silva Ivoryloft · Ivoryloft',
                'tax_amount' => 4475.00,
                'reference_code' => 'Sydney Reference 3',
                'receipt_sent' => true,
                'late_fee' => 4475.00,
                'money_note' => 'Appointment Auto cash 3 · Petra Silva Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4475.00 AUD. It belongs on the Money · Ivoryloft book and is not reused by another application.'
            ]
        );
        AppointmentAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Appointment Auto cash 4 · Nolan Horvat Ivoryloft · Ivoryloft'],
            [
                'payer_name' => 'Appointment Auto cash 4 · Nolan Horvat Ivoryloft · Ivoryloft',
                'tax_amount' => 4499.00,
                'reference_code' => 'Sydney Reference 4',
                'receipt_sent' => false,
                'late_fee' => 4499.00,
                'money_note' => 'Appointment Auto cash 4 · Nolan Horvat Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4499.00 AUD. It belongs on the Money · Ivoryloft book and is not reused by another application.'
            ]
        );
        AppointmentAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Appointment Auto crew 1 · Elena Silva Ivoryloft · Ivoryloft'],
            [
                'role_title' => 'Appointment Auto crew 1 · Elena Silva Ivoryloft · Ivoryloft',
                'hours_week' => 17,
                'skill_name' => 'Elena Silva Ivoryloft',
                'crew_note' => 'Appointment Auto crew 1 · Elena Silva Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4438.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Elena Silva Ivoryloft',
                'language_name' => 'Elena Silva Ivoryloft'
            ]
        );
        AppointmentAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Appointment Auto crew 2 · Jonas Horvat Ivoryloft · Ivoryloft'],
            [
                'role_title' => 'Appointment Auto crew 2 · Jonas Horvat Ivoryloft · Ivoryloft',
                'hours_week' => 22,
                'skill_name' => 'Jonas Horvat Ivoryloft',
                'crew_note' => 'Appointment Auto crew 2 · Jonas Horvat Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4462.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Jonas Horvat Ivoryloft',
                'language_name' => 'Jonas Horvat Ivoryloft'
            ]
        );
        AppointmentAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Appointment Auto crew 3 · Ines Silva Ivoryloft · Ivoryloft'],
            [
                'role_title' => 'Appointment Auto crew 3 · Ines Silva Ivoryloft · Ivoryloft',
                'hours_week' => 27,
                'skill_name' => 'Ines Silva Ivoryloft',
                'crew_note' => 'Appointment Auto crew 3 · Ines Silva Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4486.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Ines Silva Ivoryloft',
                'language_name' => 'Ines Silva Ivoryloft'
            ]
        );
        AppointmentAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Appointment Auto crew 4 · Hugo Horvat Ivoryloft · Ivoryloft'],
            [
                'role_title' => 'Appointment Auto crew 4 · Hugo Horvat Ivoryloft · Ivoryloft',
                'hours_week' => 32,
                'skill_name' => 'Hugo Horvat Ivoryloft',
                'crew_note' => 'Appointment Auto crew 4 · Hugo Horvat Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4510.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Hugo Horvat Ivoryloft',
                'language_name' => 'Hugo Horvat Ivoryloft'
            ]
        );
        AppointmentAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Appointment Auto supply 1 · Greta Silva Ivoryloft · Ivoryloft'],
            [
                'item_name' => 'Appointment Auto supply 1 · Greta Silva Ivoryloft · Ivoryloft',
                'min_order' => 17,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Silva Ivoryloft',
                'supply_note' => 'Appointment Auto supply 1 · Greta Silva Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4449.00 AUD. It belongs on the Suppliers · Appointment Auto book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 1'
            ]
        );
        AppointmentAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Appointment Auto supply 2 · Luca Horvat Ivoryloft · Ivoryloft'],
            [
                'item_name' => 'Appointment Auto supply 2 · Luca Horvat Ivoryloft · Ivoryloft',
                'min_order' => 22,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Horvat Ivoryloft',
                'supply_note' => 'Appointment Auto supply 2 · Luca Horvat Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4473.00 AUD. It belongs on the Suppliers · Appointment Auto book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 2'
            ]
        );
        AppointmentAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Appointment Auto supply 3 · Freya Silva Ivoryloft · Ivoryloft'],
            [
                'item_name' => 'Appointment Auto supply 3 · Freya Silva Ivoryloft · Ivoryloft',
                'min_order' => 27,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Silva Ivoryloft',
                'supply_note' => 'Appointment Auto supply 3 · Freya Silva Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4497.00 AUD. It belongs on the Suppliers · Appointment Auto book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 3'
            ]
        );
        AppointmentAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Appointment Auto supply 4 · Mateo Horvat Ivoryloft · Ivoryloft'],
            [
                'item_name' => 'Appointment Auto supply 4 · Mateo Horvat Ivoryloft · Ivoryloft',
                'min_order' => 32,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Horvat Ivoryloft',
                'supply_note' => 'Appointment Auto supply 4 · Mateo Horvat Ivoryloft · Ivoryloft is a automotive row for Ivoryloft in Sydney, Australia. The amount on this row is 4521.00 AUD. It belongs on the Suppliers · Appointment Auto book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 4'
            ]
        );
        AppointmentAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Appointment Auto diary 1 · Clara Silva Ivoryloft · Ivoryloft'],
            [
                'owner_name' => 'Appointment Auto diary 1 · Clara Silva Ivoryloft · Ivoryloft',
                'location_name' => 'Clara Silva Ivoryloft',
                'severity' => 'info',
                'minutes_spent' => 17,
                'cost_impact' => 4460.00,
                'happened_at' => '2026-12-07 08:15:00'
            ]
        );
        AppointmentAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Appointment Auto diary 2 · Soren Horvat Ivoryloft · Ivoryloft'],
            [
                'owner_name' => 'Appointment Auto diary 2 · Soren Horvat Ivoryloft · Ivoryloft',
                'location_name' => 'Soren Horvat Ivoryloft',
                'severity' => 'watch',
                'minutes_spent' => 22,
                'cost_impact' => 4484.00,
                'happened_at' => '2026-12-08 09:15:00'
            ]
        );
        AppointmentAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Appointment Auto diary 3 · Petra Silva Ivoryloft · Ivoryloft'],
            [
                'owner_name' => 'Appointment Auto diary 3 · Petra Silva Ivoryloft · Ivoryloft',
                'location_name' => 'Petra Silva Ivoryloft',
                'severity' => 'act',
                'minutes_spent' => 27,
                'cost_impact' => 4508.00,
                'happened_at' => '2026-12-09 10:15:00'
            ]
        );
        AppointmentAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Appointment Auto diary 4 · Nolan Horvat Ivoryloft · Ivoryloft'],
            [
                'owner_name' => 'Appointment Auto diary 4 · Nolan Horvat Ivoryloft · Ivoryloft',
                'location_name' => 'Nolan Horvat Ivoryloft',
                'severity' => 'stop',
                'minutes_spent' => 32,
                'cost_impact' => 4532.00,
                'happened_at' => '2026-12-10 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'appointment-auto-open'],
            [
                'title' => 'How Ivoryloft opens Appointment Auto',
                'excerpt' => 'Ivoryloft\'s Appointment Auto is the automotive record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Ivoryloft in Sydney runs Appointment Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'appointment-auto-monday'],
            [
                'title' => 'Appointment Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Appointment Auto, then Money · Ivoryloft, then Diary · Ivoryloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
