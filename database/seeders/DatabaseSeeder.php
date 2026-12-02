<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantEventPlannerRecord;
use App\Models\RestaurantEventPlannerParty;
use App\Models\RestaurantEventPlannerCash;
use App\Models\RestaurantEventPlannerCrew;
use App\Models\RestaurantEventPlannerSupply;
use App\Models\RestaurantEventPlannerDiary;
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
                'name' => 'Amberdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000113',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-event-planner.test'],
            [
                'name' => 'Elena Keller Amberdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000001131',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-event-planner.test'],
            [
                'name' => 'Jonas Lind Amberdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000001132',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberdesk',
            'legal_name' => 'Amberdesk Restaurant Event Planner',
            'tagline' => 'Restaurant Event Planner in Stockholm',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '213 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000113',
            'company_email' => 'hello@restaurant-event-planner.test',
            'whatsapp' => '4600000113',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'AMBE-0113',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantEventPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Event Planner record 1 · Elena Keller Amberdesk · Amberdesk'],
            [
                'ticket_no' => 'Restaurant Event Planner record 1 · Elena Keller Amberdesk · Amberdesk',
                'table_code' => 'Stockholm Table 1',
                'cover_count' => 25,
                'channel_name' => 'Elena Keller Amberdesk',
                'window_end' => '2026-12-06 08:15:00',
                'condition_note' => 'Restaurant Event Planner record 1 · Elena Keller Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2187.00 SEK. It belongs on the Restaurant Event Planner book and is not reused by another application.'
            ]
        );
        RestaurantEventPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Event Planner record 2 · Jonas Lind Amberdesk · Amberdesk'],
            [
                'ticket_no' => 'Restaurant Event Planner record 2 · Jonas Lind Amberdesk · Amberdesk',
                'table_code' => 'Stockholm Table 2',
                'cover_count' => 30,
                'channel_name' => 'Jonas Lind Amberdesk',
                'window_end' => '2026-12-07 09:15:00',
                'condition_note' => 'Restaurant Event Planner record 2 · Jonas Lind Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2211.00 SEK. It belongs on the Restaurant Event Planner book and is not reused by another application.'
            ]
        );
        RestaurantEventPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Event Planner record 3 · Ines Keller Amberdesk · Amberdesk'],
            [
                'ticket_no' => 'Restaurant Event Planner record 3 · Ines Keller Amberdesk · Amberdesk',
                'table_code' => 'Stockholm Table 3',
                'cover_count' => 35,
                'channel_name' => 'Ines Keller Amberdesk',
                'window_end' => '2026-12-08 10:15:00',
                'condition_note' => 'Restaurant Event Planner record 3 · Ines Keller Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2235.00 SEK. It belongs on the Restaurant Event Planner book and is not reused by another application.'
            ]
        );
        RestaurantEventPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Event Planner record 4 · Hugo Lind Amberdesk · Amberdesk'],
            [
                'ticket_no' => 'Restaurant Event Planner record 4 · Hugo Lind Amberdesk · Amberdesk',
                'table_code' => 'Stockholm Table 4',
                'cover_count' => 40,
                'channel_name' => 'Hugo Lind Amberdesk',
                'window_end' => '2026-12-09 11:15:00',
                'condition_note' => 'Restaurant Event Planner record 4 · Hugo Lind Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2259.00 SEK. It belongs on the Restaurant Event Planner book and is not reused by another application.'
            ]
        );
        RestaurantEventPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Event Planner party 1 · Greta Keller Amberdesk · Amberdesk'],
            [
                'guest_name' => 'Restaurant Event Planner party 1 · Greta Keller Amberdesk · Amberdesk',
                'favourite_dish' => 'Stockholm Favourite dish 1',
                'cover_count' => 25,
                'guest_note' => 'Restaurant Event Planner party 1 · Greta Keller Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2198.00 SEK. It belongs on the Accounts · Restaurant Event Planner book and is not reused by another application.',
                'opened_on' => '2026-12-06',
                'window_end' => '2026-12-06 08:15:00'
            ]
        );
        RestaurantEventPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Event Planner party 2 · Luca Lind Amberdesk · Amberdesk'],
            [
                'guest_name' => 'Restaurant Event Planner party 2 · Luca Lind Amberdesk · Amberdesk',
                'favourite_dish' => 'Stockholm Favourite dish 2',
                'cover_count' => 30,
                'guest_note' => 'Restaurant Event Planner party 2 · Luca Lind Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2222.00 SEK. It belongs on the Accounts · Restaurant Event Planner book and is not reused by another application.',
                'opened_on' => '2026-12-07',
                'window_end' => '2026-12-07 09:15:00'
            ]
        );
        RestaurantEventPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Event Planner party 3 · Freya Keller Amberdesk · Amberdesk'],
            [
                'guest_name' => 'Restaurant Event Planner party 3 · Freya Keller Amberdesk · Amberdesk',
                'favourite_dish' => 'Stockholm Favourite dish 3',
                'cover_count' => 35,
                'guest_note' => 'Restaurant Event Planner party 3 · Freya Keller Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2246.00 SEK. It belongs on the Accounts · Restaurant Event Planner book and is not reused by another application.',
                'opened_on' => '2026-12-08',
                'window_end' => '2026-12-08 10:15:00'
            ]
        );
        RestaurantEventPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Event Planner party 4 · Mateo Lind Amberdesk · Amberdesk'],
            [
                'guest_name' => 'Restaurant Event Planner party 4 · Mateo Lind Amberdesk · Amberdesk',
                'favourite_dish' => 'Stockholm Favourite dish 4',
                'cover_count' => 40,
                'guest_note' => 'Restaurant Event Planner party 4 · Mateo Lind Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2270.00 SEK. It belongs on the Accounts · Restaurant Event Planner book and is not reused by another application.',
                'opened_on' => '2026-12-09',
                'window_end' => '2026-12-09 11:15:00'
            ]
        );
        RestaurantEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Event Planner cash 1 · Clara Keller Amberdesk · Amberdesk'],
            [
                'money_title' => 'Restaurant Event Planner cash 1 · Clara Keller Amberdesk · Amberdesk',
                'due_on' => '2026-12-06',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'currency_code' => 'Stockholm Currency 1',
                'late_fee' => 2209.00
            ]
        );
        RestaurantEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Event Planner cash 2 · Soren Lind Amberdesk · Amberdesk'],
            [
                'money_title' => 'Restaurant Event Planner cash 2 · Soren Lind Amberdesk · Amberdesk',
                'due_on' => '2026-12-07',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'currency_code' => 'Stockholm Currency 2',
                'late_fee' => 2233.00
            ]
        );
        RestaurantEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Event Planner cash 3 · Petra Keller Amberdesk · Amberdesk'],
            [
                'money_title' => 'Restaurant Event Planner cash 3 · Petra Keller Amberdesk · Amberdesk',
                'due_on' => '2026-12-08',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'currency_code' => 'Stockholm Currency 3',
                'late_fee' => 2257.00
            ]
        );
        RestaurantEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Event Planner cash 4 · Nolan Lind Amberdesk · Amberdesk'],
            [
                'money_title' => 'Restaurant Event Planner cash 4 · Nolan Lind Amberdesk · Amberdesk',
                'due_on' => '2026-12-09',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'currency_code' => 'Stockholm Currency 4',
                'late_fee' => 2281.00
            ]
        );
        RestaurantEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Event Planner crew 1 · Elena Keller Amberdesk · Amberdesk'],
            [
                'crew_name' => 'Restaurant Event Planner crew 1 · Elena Keller Amberdesk · Amberdesk',
                'phone_no' => 'Stockholm Phone 1',
                'hired_on' => '2026-12-06',
                'skill_name' => 'Elena Keller Amberdesk',
                'review_on' => '2026-12-06',
                'badge_code' => 'Stockholm Badge 1'
            ]
        );
        RestaurantEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Event Planner crew 2 · Jonas Lind Amberdesk · Amberdesk'],
            [
                'crew_name' => 'Restaurant Event Planner crew 2 · Jonas Lind Amberdesk · Amberdesk',
                'phone_no' => 'Stockholm Phone 2',
                'hired_on' => '2026-12-07',
                'skill_name' => 'Jonas Lind Amberdesk',
                'review_on' => '2026-12-07',
                'badge_code' => 'Stockholm Badge 2'
            ]
        );
        RestaurantEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Event Planner crew 3 · Ines Keller Amberdesk · Amberdesk'],
            [
                'crew_name' => 'Restaurant Event Planner crew 3 · Ines Keller Amberdesk · Amberdesk',
                'phone_no' => 'Stockholm Phone 3',
                'hired_on' => '2026-12-08',
                'skill_name' => 'Ines Keller Amberdesk',
                'review_on' => '2026-12-08',
                'badge_code' => 'Stockholm Badge 3'
            ]
        );
        RestaurantEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Event Planner crew 4 · Hugo Lind Amberdesk · Amberdesk'],
            [
                'crew_name' => 'Restaurant Event Planner crew 4 · Hugo Lind Amberdesk · Amberdesk',
                'phone_no' => 'Stockholm Phone 4',
                'hired_on' => '2026-12-09',
                'skill_name' => 'Hugo Lind Amberdesk',
                'review_on' => '2026-12-09',
                'badge_code' => 'Stockholm Badge 4'
            ]
        );
        RestaurantEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Event Planner supply 1 · Greta Keller Amberdesk · Amberdesk'],
            [
                'supplier_name' => 'Restaurant Event Planner supply 1 · Greta Keller Amberdesk · Amberdesk',
                'last_cost' => 2231.00,
                'preferred' => true,
                'contact_name' => 'Greta Keller Amberdesk',
                'quality_ok' => true,
                'tax_number' => 'Stockholm Tax number 1'
            ]
        );
        RestaurantEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Event Planner supply 2 · Luca Lind Amberdesk · Amberdesk'],
            [
                'supplier_name' => 'Restaurant Event Planner supply 2 · Luca Lind Amberdesk · Amberdesk',
                'last_cost' => 2255.00,
                'preferred' => false,
                'contact_name' => 'Luca Lind Amberdesk',
                'quality_ok' => false,
                'tax_number' => 'Stockholm Tax number 2'
            ]
        );
        RestaurantEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Event Planner supply 3 · Freya Keller Amberdesk · Amberdesk'],
            [
                'supplier_name' => 'Restaurant Event Planner supply 3 · Freya Keller Amberdesk · Amberdesk',
                'last_cost' => 2279.00,
                'preferred' => true,
                'contact_name' => 'Freya Keller Amberdesk',
                'quality_ok' => true,
                'tax_number' => 'Stockholm Tax number 3'
            ]
        );
        RestaurantEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Event Planner supply 4 · Mateo Lind Amberdesk · Amberdesk'],
            [
                'supplier_name' => 'Restaurant Event Planner supply 4 · Mateo Lind Amberdesk · Amberdesk',
                'last_cost' => 2303.00,
                'preferred' => false,
                'contact_name' => 'Mateo Lind Amberdesk',
                'quality_ok' => false,
                'tax_number' => 'Stockholm Tax number 4'
            ]
        );
        RestaurantEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Event Planner diary 1 · Clara Keller Amberdesk · Amberdesk'],
            [
                'entry_title' => 'Restaurant Event Planner diary 1 · Clara Keller Amberdesk · Amberdesk',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => true,
                'entry_body' => 'Restaurant Event Planner diary 1 · Clara Keller Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2242.00 SEK. It belongs on the Diary · Amberdesk book and is not reused by another application.',
                'minutes_spent' => 25,
                'cost_impact' => 2242.00
            ]
        );
        RestaurantEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Event Planner diary 2 · Soren Lind Amberdesk · Amberdesk'],
            [
                'entry_title' => 'Restaurant Event Planner diary 2 · Soren Lind Amberdesk · Amberdesk',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => false,
                'entry_body' => 'Restaurant Event Planner diary 2 · Soren Lind Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2266.00 SEK. It belongs on the Diary · Amberdesk book and is not reused by another application.',
                'minutes_spent' => 30,
                'cost_impact' => 2266.00
            ]
        );
        RestaurantEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Event Planner diary 3 · Petra Keller Amberdesk · Amberdesk'],
            [
                'entry_title' => 'Restaurant Event Planner diary 3 · Petra Keller Amberdesk · Amberdesk',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => true,
                'entry_body' => 'Restaurant Event Planner diary 3 · Petra Keller Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2290.00 SEK. It belongs on the Diary · Amberdesk book and is not reused by another application.',
                'minutes_spent' => 35,
                'cost_impact' => 2290.00
            ]
        );
        RestaurantEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Event Planner diary 4 · Nolan Lind Amberdesk · Amberdesk'],
            [
                'entry_title' => 'Restaurant Event Planner diary 4 · Nolan Lind Amberdesk · Amberdesk',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => false,
                'entry_body' => 'Restaurant Event Planner diary 4 · Nolan Lind Amberdesk · Amberdesk is a restaurant row for Amberdesk in Stockholm, Sweden. The amount on this row is 2314.00 SEK. It belongs on the Diary · Amberdesk book and is not reused by another application.',
                'minutes_spent' => 40,
                'cost_impact' => 2314.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-event-planner-open'],
            [
                'title' => 'How Amberdesk opens Restaurant Event Planner',
                'excerpt' => 'Restaurant Event Planner is the operating desk Amberdesk uses in Stockholm for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Amberdesk in Stockholm runs Restaurant Event Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-event-planner-monday'],
            [
                'title' => 'Restaurant Event Planner Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Event Planner, then Money · Amberdesk, then Diary · Amberdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
