<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleBackupRecord;
use App\Models\WholesaleBackupParty;
use App\Models\WholesaleBackupCash;
use App\Models\WholesaleBackupCrew;
use App\Models\WholesaleBackupSupply;
use App\Models\WholesaleBackupDiary;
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
                'name' => 'Mapledock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000809',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-backup.test'],
            [
                'name' => 'Omar Aziz Mapledock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000008091',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-backup.test'],
            [
                'name' => 'Layla Hassan Mapledock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000008092',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Mapledock',
            'legal_name' => 'Mapledock Wholesale Backup',
            'tagline' => 'Wholesale Backup in Doha',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '909 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000809',
            'company_email' => 'hello@wholesale-backup.test',
            'whatsapp' => '97400000809',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'MAPL-0809',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleBackupRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Backup record 1 · Omar Aziz Mapledock · Mapledock'],
            [
                'order_no' => 'Wholesale Backup record 1 · Omar Aziz Mapledock · Mapledock',
                'account_name' => 'Omar Aziz Mapledock',
                'channel_name' => 'Omar Aziz Mapledock',
                'money_amount' => 1011.00,
                'handler_name' => 'Omar Aziz Mapledock',
                'renewal_on' => '2026-12-27'
            ]
        );
        WholesaleBackupRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Backup record 2 · Layla Hassan Mapledock · Mapledock'],
            [
                'order_no' => 'Wholesale Backup record 2 · Layla Hassan Mapledock · Mapledock',
                'account_name' => 'Layla Hassan Mapledock',
                'channel_name' => 'Layla Hassan Mapledock',
                'money_amount' => 1035.00,
                'handler_name' => 'Layla Hassan Mapledock',
                'renewal_on' => '2026-12-01'
            ]
        );
        WholesaleBackupRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Backup record 3 · Hassan Aziz Mapledock · Mapledock'],
            [
                'order_no' => 'Wholesale Backup record 3 · Hassan Aziz Mapledock · Mapledock',
                'account_name' => 'Hassan Aziz Mapledock',
                'channel_name' => 'Hassan Aziz Mapledock',
                'money_amount' => 1059.00,
                'handler_name' => 'Hassan Aziz Mapledock',
                'renewal_on' => '2026-12-02'
            ]
        );
        WholesaleBackupRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Backup record 4 · Yara Hassan Mapledock · Mapledock'],
            [
                'order_no' => 'Wholesale Backup record 4 · Yara Hassan Mapledock · Mapledock',
                'account_name' => 'Yara Hassan Mapledock',
                'channel_name' => 'Yara Hassan Mapledock',
                'money_amount' => 1083.00,
                'handler_name' => 'Yara Hassan Mapledock',
                'renewal_on' => '2026-12-03'
            ]
        );
        WholesaleBackupParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Backup party 1 · Karim Aziz Mapledock · Mapledock'],
            [
                'account_name' => 'Wholesale Backup party 1 · Karim Aziz Mapledock · Mapledock',
                'contact_name' => 'Karim Aziz Mapledock',
                'channel_name' => 'Karim Aziz Mapledock',
                'window_end' => '2026-12-27 08:15:00',
                'tax_amount' => 1022.00,
                'external_ref' => 'Doha External reference 1'
            ]
        );
        WholesaleBackupParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Backup party 2 · Hiba Hassan Mapledock · Mapledock'],
            [
                'account_name' => 'Wholesale Backup party 2 · Hiba Hassan Mapledock · Mapledock',
                'contact_name' => 'Hiba Hassan Mapledock',
                'channel_name' => 'Hiba Hassan Mapledock',
                'window_end' => '2026-12-01 09:15:00',
                'tax_amount' => 1046.00,
                'external_ref' => 'Doha External reference 2'
            ]
        );
        WholesaleBackupParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Backup party 3 · Samir Aziz Mapledock · Mapledock'],
            [
                'account_name' => 'Wholesale Backup party 3 · Samir Aziz Mapledock · Mapledock',
                'contact_name' => 'Samir Aziz Mapledock',
                'channel_name' => 'Samir Aziz Mapledock',
                'window_end' => '2026-12-02 10:15:00',
                'tax_amount' => 1070.00,
                'external_ref' => 'Doha External reference 3'
            ]
        );
        WholesaleBackupParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Backup party 4 · Dina Hassan Mapledock · Mapledock'],
            [
                'account_name' => 'Wholesale Backup party 4 · Dina Hassan Mapledock · Mapledock',
                'contact_name' => 'Dina Hassan Mapledock',
                'channel_name' => 'Dina Hassan Mapledock',
                'window_end' => '2026-12-03 11:15:00',
                'tax_amount' => 1094.00,
                'external_ref' => 'Doha External reference 4'
            ]
        );
        WholesaleBackupCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Backup cash 1 · Rashid Aziz Mapledock · Mapledock'],
            [
                'currency_code' => 'Wholesale Backup cash 1 · Rashid Aziz Mapledock · Mapledock',
                'approved_flag' => true,
                'issued_on' => '2026-12-27',
                'tax_amount' => 1033.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-27'
            ]
        );
        WholesaleBackupCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Backup cash 2 · Salma Hassan Mapledock · Mapledock'],
            [
                'currency_code' => 'Wholesale Backup cash 2 · Salma Hassan Mapledock · Mapledock',
                'approved_flag' => false,
                'issued_on' => '2026-12-01',
                'tax_amount' => 1057.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-01'
            ]
        );
        WholesaleBackupCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Backup cash 3 · Farid Aziz Mapledock · Mapledock'],
            [
                'currency_code' => 'Wholesale Backup cash 3 · Farid Aziz Mapledock · Mapledock',
                'approved_flag' => true,
                'issued_on' => '2026-12-02',
                'tax_amount' => 1081.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-02'
            ]
        );
        WholesaleBackupCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Backup cash 4 · Amira Hassan Mapledock · Mapledock'],
            [
                'currency_code' => 'Wholesale Backup cash 4 · Amira Hassan Mapledock · Mapledock',
                'approved_flag' => false,
                'issued_on' => '2026-12-03',
                'tax_amount' => 1105.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-03'
            ]
        );
        WholesaleBackupCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Backup crew 1 · Omar Aziz Mapledock · Mapledock'],
            [
                'station_name' => 'Wholesale Backup crew 1 · Omar Aziz Mapledock · Mapledock',
                'overtime_ok' => true,
                'badge_code' => 'Doha Badge 1',
                'crew_note' => 'Wholesale Backup crew 1 · Omar Aziz Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1044.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'shift_name' => 'open',
                'hours_week' => 91
            ]
        );
        WholesaleBackupCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Backup crew 2 · Layla Hassan Mapledock · Mapledock'],
            [
                'station_name' => 'Wholesale Backup crew 2 · Layla Hassan Mapledock · Mapledock',
                'overtime_ok' => false,
                'badge_code' => 'Doha Badge 2',
                'crew_note' => 'Wholesale Backup crew 2 · Layla Hassan Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1068.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'shift_name' => 'mid',
                'hours_week' => 6
            ]
        );
        WholesaleBackupCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Backup crew 3 · Hassan Aziz Mapledock · Mapledock'],
            [
                'station_name' => 'Wholesale Backup crew 3 · Hassan Aziz Mapledock · Mapledock',
                'overtime_ok' => true,
                'badge_code' => 'Doha Badge 3',
                'crew_note' => 'Wholesale Backup crew 3 · Hassan Aziz Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1092.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'shift_name' => 'close',
                'hours_week' => 11
            ]
        );
        WholesaleBackupCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Backup crew 4 · Yara Hassan Mapledock · Mapledock'],
            [
                'station_name' => 'Wholesale Backup crew 4 · Yara Hassan Mapledock · Mapledock',
                'overtime_ok' => false,
                'badge_code' => 'Doha Badge 4',
                'crew_note' => 'Wholesale Backup crew 4 · Yara Hassan Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1116.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'shift_name' => 'night',
                'hours_week' => 16
            ]
        );
        WholesaleBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Backup supply 1 · Karim Aziz Mapledock · Mapledock'],
            [
                'sku_code' => 'Wholesale Backup supply 1 · Karim Aziz Mapledock · Mapledock',
                'contact_name' => 'Karim Aziz Mapledock',
                'min_order' => 91,
                'warehouse_name' => 'Karim Aziz Mapledock',
                'supply_note' => 'Wholesale Backup supply 1 · Karim Aziz Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1055.00 QAR. It belongs on the Suppliers · Wholesale Backup book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 1'
            ]
        );
        WholesaleBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Backup supply 2 · Hiba Hassan Mapledock · Mapledock'],
            [
                'sku_code' => 'Wholesale Backup supply 2 · Hiba Hassan Mapledock · Mapledock',
                'contact_name' => 'Hiba Hassan Mapledock',
                'min_order' => 6,
                'warehouse_name' => 'Hiba Hassan Mapledock',
                'supply_note' => 'Wholesale Backup supply 2 · Hiba Hassan Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1079.00 QAR. It belongs on the Suppliers · Wholesale Backup book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 2'
            ]
        );
        WholesaleBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Backup supply 3 · Samir Aziz Mapledock · Mapledock'],
            [
                'sku_code' => 'Wholesale Backup supply 3 · Samir Aziz Mapledock · Mapledock',
                'contact_name' => 'Samir Aziz Mapledock',
                'min_order' => 11,
                'warehouse_name' => 'Samir Aziz Mapledock',
                'supply_note' => 'Wholesale Backup supply 3 · Samir Aziz Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1103.00 QAR. It belongs on the Suppliers · Wholesale Backup book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 3'
            ]
        );
        WholesaleBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Backup supply 4 · Dina Hassan Mapledock · Mapledock'],
            [
                'sku_code' => 'Wholesale Backup supply 4 · Dina Hassan Mapledock · Mapledock',
                'contact_name' => 'Dina Hassan Mapledock',
                'min_order' => 16,
                'warehouse_name' => 'Dina Hassan Mapledock',
                'supply_note' => 'Wholesale Backup supply 4 · Dina Hassan Mapledock · Mapledock is a wholesale row for Mapledock in Doha, Qatar. The amount on this row is 1127.00 QAR. It belongs on the Suppliers · Wholesale Backup book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 4'
            ]
        );
        WholesaleBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Backup diary 1 · Rashid Aziz Mapledock · Mapledock'],
            [
                'owner_name' => 'Wholesale Backup diary 1 · Rashid Aziz Mapledock · Mapledock',
                'location_name' => 'Rashid Aziz Mapledock',
                'follow_up_on' => '2026-12-27',
                'witness_name' => 'Rashid Aziz Mapledock',
                'minutes_spent' => 91,
                'public_flag' => true
            ]
        );
        WholesaleBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Backup diary 2 · Salma Hassan Mapledock · Mapledock'],
            [
                'owner_name' => 'Wholesale Backup diary 2 · Salma Hassan Mapledock · Mapledock',
                'location_name' => 'Salma Hassan Mapledock',
                'follow_up_on' => '2026-12-01',
                'witness_name' => 'Salma Hassan Mapledock',
                'minutes_spent' => 6,
                'public_flag' => false
            ]
        );
        WholesaleBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Backup diary 3 · Farid Aziz Mapledock · Mapledock'],
            [
                'owner_name' => 'Wholesale Backup diary 3 · Farid Aziz Mapledock · Mapledock',
                'location_name' => 'Farid Aziz Mapledock',
                'follow_up_on' => '2026-12-02',
                'witness_name' => 'Farid Aziz Mapledock',
                'minutes_spent' => 11,
                'public_flag' => true
            ]
        );
        WholesaleBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Backup diary 4 · Amira Hassan Mapledock · Mapledock'],
            [
                'owner_name' => 'Wholesale Backup diary 4 · Amira Hassan Mapledock · Mapledock',
                'location_name' => 'Amira Hassan Mapledock',
                'follow_up_on' => '2026-12-03',
                'witness_name' => 'Amira Hassan Mapledock',
                'minutes_spent' => 16,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-backup-open'],
            [
                'title' => 'How Mapledock opens Wholesale Backup',
                'excerpt' => 'Wholesale Backup is the operating desk Mapledock uses in Doha for wholesale work: customers, stock, money, and the people on the warehouse.',
                'body' => 'Mapledock in Doha runs Wholesale Backup from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-backup-monday'],
            [
                'title' => 'Wholesale Backup Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Backup, then Money · Mapledock, then Diary · Mapledock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
