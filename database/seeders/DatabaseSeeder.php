<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupplierManagerHotelRecord;
use App\Models\SupplierManagerHotelParty;
use App\Models\SupplierManagerHotelCash;
use App\Models\SupplierManagerHotelCrew;
use App\Models\SupplierManagerHotelSupply;
use App\Models\SupplierManagerHotelDiary;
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
                'name' => 'Metromill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000569',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supplier-manager-hotel.test'],
            [
                'name' => 'Elena Costa Metromill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000005691',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supplier-manager-hotel.test'],
            [
                'name' => 'Jonas Moreau Metromill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000005692',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metromill',
            'legal_name' => 'Metromill Supplier Manager Hotel',
            'tagline' => 'Supplier Manager Hotel in Madrid',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '669 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000569',
            'company_email' => 'hello@supplier-manager-hotel.test',
            'whatsapp' => '3400000569',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'METR-0569',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupplierManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Supplier Manager Hotel record 1 · Elena Costa Metromill · Metromill'],
            [
                'folio_no' => 'Supplier Manager Hotel record 1 · Elena Costa Metromill · Metromill',
                'room_code' => 'Madrid Room 1',
                'checked_in' => true,
                'due_on' => '2026-12-03',
                'balance_due' => 1251.00,
                'condition_note' => 'Supplier Manager Hotel record 1 · Elena Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1251.00 EUR. It belongs on the Supplier Manager Hotel book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Supplier Manager Hotel record 2 · Jonas Moreau Metromill · Metromill'],
            [
                'folio_no' => 'Supplier Manager Hotel record 2 · Jonas Moreau Metromill · Metromill',
                'room_code' => 'Madrid Room 2',
                'checked_in' => false,
                'due_on' => '2026-12-04',
                'balance_due' => 1275.00,
                'condition_note' => 'Supplier Manager Hotel record 2 · Jonas Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1275.00 EUR. It belongs on the Supplier Manager Hotel book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Supplier Manager Hotel record 3 · Ines Costa Metromill · Metromill'],
            [
                'folio_no' => 'Supplier Manager Hotel record 3 · Ines Costa Metromill · Metromill',
                'room_code' => 'Madrid Room 3',
                'checked_in' => true,
                'due_on' => '2026-12-05',
                'balance_due' => 1299.00,
                'condition_note' => 'Supplier Manager Hotel record 3 · Ines Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1299.00 EUR. It belongs on the Supplier Manager Hotel book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Supplier Manager Hotel record 4 · Hugo Moreau Metromill · Metromill'],
            [
                'folio_no' => 'Supplier Manager Hotel record 4 · Hugo Moreau Metromill · Metromill',
                'room_code' => 'Madrid Room 4',
                'checked_in' => false,
                'due_on' => '2026-12-06',
                'balance_due' => 1323.00,
                'condition_note' => 'Supplier Manager Hotel record 4 · Hugo Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1323.00 EUR. It belongs on the Supplier Manager Hotel book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Supplier Manager Hotel party 1 · Greta Costa Metromill · Metromill'],
            [
                'guest_name' => 'Supplier Manager Hotel party 1 · Greta Costa Metromill · Metromill',
                'folio_no' => 'Madrid Folio 1',
                'nights' => 31,
                'due_on' => '2026-12-03',
                'quantity_count' => 31,
                'renewal_on' => '2026-12-03'
            ]
        );
        SupplierManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Supplier Manager Hotel party 2 · Luca Moreau Metromill · Metromill'],
            [
                'guest_name' => 'Supplier Manager Hotel party 2 · Luca Moreau Metromill · Metromill',
                'folio_no' => 'Madrid Folio 2',
                'nights' => 36,
                'due_on' => '2026-12-04',
                'quantity_count' => 36,
                'renewal_on' => '2026-12-04'
            ]
        );
        SupplierManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Supplier Manager Hotel party 3 · Freya Costa Metromill · Metromill'],
            [
                'guest_name' => 'Supplier Manager Hotel party 3 · Freya Costa Metromill · Metromill',
                'folio_no' => 'Madrid Folio 3',
                'nights' => 41,
                'due_on' => '2026-12-05',
                'quantity_count' => 41,
                'renewal_on' => '2026-12-05'
            ]
        );
        SupplierManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Supplier Manager Hotel party 4 · Mateo Moreau Metromill · Metromill'],
            [
                'guest_name' => 'Supplier Manager Hotel party 4 · Mateo Moreau Metromill · Metromill',
                'folio_no' => 'Madrid Folio 4',
                'nights' => 46,
                'due_on' => '2026-12-06',
                'quantity_count' => 46,
                'renewal_on' => '2026-12-06'
            ]
        );
        SupplierManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Hotel cash 1 · Clara Costa Metromill · Metromill'],
            [
                'money_title' => 'Supplier Manager Hotel cash 1 · Clara Costa Metromill · Metromill',
                'due_on' => '2026-12-03',
                'tax_amount' => 1273.00,
                'paid_amount' => 1273.00,
                'receipt_sent' => true,
                'money_note' => 'Supplier Manager Hotel cash 1 · Clara Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1273.00 EUR. It belongs on the Money · Metromill book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Hotel cash 2 · Soren Moreau Metromill · Metromill'],
            [
                'money_title' => 'Supplier Manager Hotel cash 2 · Soren Moreau Metromill · Metromill',
                'due_on' => '2026-12-04',
                'tax_amount' => 1297.00,
                'paid_amount' => 1297.00,
                'receipt_sent' => false,
                'money_note' => 'Supplier Manager Hotel cash 2 · Soren Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1297.00 EUR. It belongs on the Money · Metromill book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Hotel cash 3 · Petra Costa Metromill · Metromill'],
            [
                'money_title' => 'Supplier Manager Hotel cash 3 · Petra Costa Metromill · Metromill',
                'due_on' => '2026-12-05',
                'tax_amount' => 1321.00,
                'paid_amount' => 1321.00,
                'receipt_sent' => true,
                'money_note' => 'Supplier Manager Hotel cash 3 · Petra Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1321.00 EUR. It belongs on the Money · Metromill book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Hotel cash 4 · Nolan Moreau Metromill · Metromill'],
            [
                'money_title' => 'Supplier Manager Hotel cash 4 · Nolan Moreau Metromill · Metromill',
                'due_on' => '2026-12-06',
                'tax_amount' => 1345.00,
                'paid_amount' => 1345.00,
                'receipt_sent' => false,
                'money_note' => 'Supplier Manager Hotel cash 4 · Nolan Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1345.00 EUR. It belongs on the Money · Metromill book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Hotel crew 1 · Elena Costa Metromill · Metromill'],
            [
                'crew_name' => 'Supplier Manager Hotel crew 1 · Elena Costa Metromill · Metromill',
                'hourly_rate' => 1284.00,
                'hours_week' => 31,
                'station_name' => 'Elena Costa Metromill',
                'overtime_ok' => true,
                'crew_note' => 'Supplier Manager Hotel crew 1 · Elena Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1284.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Hotel crew 2 · Jonas Moreau Metromill · Metromill'],
            [
                'crew_name' => 'Supplier Manager Hotel crew 2 · Jonas Moreau Metromill · Metromill',
                'hourly_rate' => 1308.00,
                'hours_week' => 36,
                'station_name' => 'Jonas Moreau Metromill',
                'overtime_ok' => false,
                'crew_note' => 'Supplier Manager Hotel crew 2 · Jonas Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1308.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Hotel crew 3 · Ines Costa Metromill · Metromill'],
            [
                'crew_name' => 'Supplier Manager Hotel crew 3 · Ines Costa Metromill · Metromill',
                'hourly_rate' => 1332.00,
                'hours_week' => 41,
                'station_name' => 'Ines Costa Metromill',
                'overtime_ok' => true,
                'crew_note' => 'Supplier Manager Hotel crew 3 · Ines Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1332.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Hotel crew 4 · Hugo Moreau Metromill · Metromill'],
            [
                'crew_name' => 'Supplier Manager Hotel crew 4 · Hugo Moreau Metromill · Metromill',
                'hourly_rate' => 1356.00,
                'hours_week' => 46,
                'station_name' => 'Hugo Moreau Metromill',
                'overtime_ok' => false,
                'crew_note' => 'Supplier Manager Hotel crew 4 · Hugo Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1356.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        SupplierManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Hotel supply 1 · Greta Costa Metromill · Metromill'],
            [
                'supplier_name' => 'Supplier Manager Hotel supply 1 · Greta Costa Metromill · Metromill',
                'pack_qty' => 31,
                'contact_name' => 'Greta Costa Metromill',
                'warehouse_name' => 'Greta Costa Metromill',
                'supply_note' => 'Supplier Manager Hotel supply 1 · Greta Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1295.00 EUR. It belongs on the Suppliers · Supplier Manager Hotel book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 1'
            ]
        );
        SupplierManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Hotel supply 2 · Luca Moreau Metromill · Metromill'],
            [
                'supplier_name' => 'Supplier Manager Hotel supply 2 · Luca Moreau Metromill · Metromill',
                'pack_qty' => 36,
                'contact_name' => 'Luca Moreau Metromill',
                'warehouse_name' => 'Luca Moreau Metromill',
                'supply_note' => 'Supplier Manager Hotel supply 2 · Luca Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1319.00 EUR. It belongs on the Suppliers · Supplier Manager Hotel book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 2'
            ]
        );
        SupplierManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Hotel supply 3 · Freya Costa Metromill · Metromill'],
            [
                'supplier_name' => 'Supplier Manager Hotel supply 3 · Freya Costa Metromill · Metromill',
                'pack_qty' => 41,
                'contact_name' => 'Freya Costa Metromill',
                'warehouse_name' => 'Freya Costa Metromill',
                'supply_note' => 'Supplier Manager Hotel supply 3 · Freya Costa Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1343.00 EUR. It belongs on the Suppliers · Supplier Manager Hotel book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 3'
            ]
        );
        SupplierManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Hotel supply 4 · Mateo Moreau Metromill · Metromill'],
            [
                'supplier_name' => 'Supplier Manager Hotel supply 4 · Mateo Moreau Metromill · Metromill',
                'pack_qty' => 46,
                'contact_name' => 'Mateo Moreau Metromill',
                'warehouse_name' => 'Mateo Moreau Metromill',
                'supply_note' => 'Supplier Manager Hotel supply 4 · Mateo Moreau Metromill · Metromill is a hospitality row for Metromill in Madrid, Spain. The amount on this row is 1367.00 EUR. It belongs on the Suppliers · Supplier Manager Hotel book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 4'
            ]
        );
        SupplierManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Hotel diary 1 · Clara Costa Metromill · Metromill'],
            [
                'entry_title' => 'Supplier Manager Hotel diary 1 · Clara Costa Metromill · Metromill',
                'location_name' => 'Clara Costa Metromill',
                'follow_up_on' => '2026-12-03',
                'witness_name' => 'Clara Costa Metromill',
                'minutes_spent' => 31,
                'next_step' => 'Madrid Next step 1'
            ]
        );
        SupplierManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Hotel diary 2 · Soren Moreau Metromill · Metromill'],
            [
                'entry_title' => 'Supplier Manager Hotel diary 2 · Soren Moreau Metromill · Metromill',
                'location_name' => 'Soren Moreau Metromill',
                'follow_up_on' => '2026-12-04',
                'witness_name' => 'Soren Moreau Metromill',
                'minutes_spent' => 36,
                'next_step' => 'Madrid Next step 2'
            ]
        );
        SupplierManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Hotel diary 3 · Petra Costa Metromill · Metromill'],
            [
                'entry_title' => 'Supplier Manager Hotel diary 3 · Petra Costa Metromill · Metromill',
                'location_name' => 'Petra Costa Metromill',
                'follow_up_on' => '2026-12-05',
                'witness_name' => 'Petra Costa Metromill',
                'minutes_spent' => 41,
                'next_step' => 'Madrid Next step 3'
            ]
        );
        SupplierManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Hotel diary 4 · Nolan Moreau Metromill · Metromill'],
            [
                'entry_title' => 'Supplier Manager Hotel diary 4 · Nolan Moreau Metromill · Metromill',
                'location_name' => 'Nolan Moreau Metromill',
                'follow_up_on' => '2026-12-06',
                'witness_name' => 'Nolan Moreau Metromill',
                'minutes_spent' => 46,
                'next_step' => 'Madrid Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supplier-manager-hotel-open'],
            [
                'title' => 'How Metromill opens Supplier Manager Hotel',
                'excerpt' => 'Supplier Manager Hotel is the operating desk Metromill uses in Madrid for hospitality work: customers, stock, money, and the people on the hotel.',
                'body' => 'Metromill in Madrid runs Supplier Manager Hotel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supplier-manager-hotel-monday'],
            [
                'title' => 'Supplier Manager Hotel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Supplier Manager Hotel, then Money · Metromill, then Diary · Metromill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
