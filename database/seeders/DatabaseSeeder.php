<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportMarketingRecord;
use App\Models\TransportMarketingParty;
use App\Models\TransportMarketingCash;
use App\Models\TransportMarketingCrew;
use App\Models\TransportMarketingSupply;
use App\Models\TransportMarketingDiary;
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
                'name' => 'Nimbusline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000490',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-marketing.test'],
            [
                'name' => 'Amara Boateng Nimbusline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000004901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-marketing.test'],
            [
                'name' => 'Chika Osei Nimbusline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000004902',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusline',
            'legal_name' => 'Nimbusline Transport Marketing',
            'tagline' => 'Transport Marketing in Nairobi',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '590 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000490',
            'company_email' => 'hello@transport-marketing.test',
            'whatsapp' => '25400000490',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'NIMB-0490',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportMarketingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Marketing record 1 · Amara Boateng Nimbusline · Nimbusline'],
            [
                'unit_code' => 'Transport Marketing record 1 · Amara Boateng Nimbusline · Nimbusline',
                'plate_no' => 'Nairobi Plate 1',
                'delivered' => true,
                'due_on' => '2026-12-05',
                'channel_name' => 'Amara Boateng Nimbusline',
                'sequence_no' => 42
            ]
        );
        TransportMarketingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Marketing record 2 · Chika Osei Nimbusline · Nimbusline'],
            [
                'unit_code' => 'Transport Marketing record 2 · Chika Osei Nimbusline · Nimbusline',
                'plate_no' => 'Nairobi Plate 2',
                'delivered' => false,
                'due_on' => '2026-12-06',
                'channel_name' => 'Chika Osei Nimbusline',
                'sequence_no' => 47
            ]
        );
        TransportMarketingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Marketing record 3 · Kwame Boateng Nimbusline · Nimbusline'],
            [
                'unit_code' => 'Transport Marketing record 3 · Kwame Boateng Nimbusline · Nimbusline',
                'plate_no' => 'Nairobi Plate 3',
                'delivered' => true,
                'due_on' => '2026-12-07',
                'channel_name' => 'Kwame Boateng Nimbusline',
                'sequence_no' => 52
            ]
        );
        TransportMarketingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Marketing record 4 · Amina Osei Nimbusline · Nimbusline'],
            [
                'unit_code' => 'Transport Marketing record 4 · Amina Osei Nimbusline · Nimbusline',
                'plate_no' => 'Nairobi Plate 4',
                'delivered' => false,
                'due_on' => '2026-12-08',
                'channel_name' => 'Amina Osei Nimbusline',
                'sequence_no' => 57
            ]
        );
        TransportMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Marketing party 1 · Jelani Boateng Nimbusline · Nimbusline'],
            [
                'account_name' => 'Transport Marketing party 1 · Jelani Boateng Nimbusline · Nimbusline',
                'contact_name' => 'Jelani Boateng Nimbusline',
                'credit_ok' => true,
                'priority_band' => 'low',
                'money_amount' => 4561.00,
                'handler_name' => 'Jelani Boateng Nimbusline'
            ]
        );
        TransportMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Marketing party 2 · Zuri Osei Nimbusline · Nimbusline'],
            [
                'account_name' => 'Transport Marketing party 2 · Zuri Osei Nimbusline · Nimbusline',
                'contact_name' => 'Zuri Osei Nimbusline',
                'credit_ok' => false,
                'priority_band' => 'normal',
                'money_amount' => 4585.00,
                'handler_name' => 'Zuri Osei Nimbusline'
            ]
        );
        TransportMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Marketing party 3 · Kofi Boateng Nimbusline · Nimbusline'],
            [
                'account_name' => 'Transport Marketing party 3 · Kofi Boateng Nimbusline · Nimbusline',
                'contact_name' => 'Kofi Boateng Nimbusline',
                'credit_ok' => true,
                'priority_band' => 'high',
                'money_amount' => 4609.00,
                'handler_name' => 'Kofi Boateng Nimbusline'
            ]
        );
        TransportMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Marketing party 4 · Ayo Osei Nimbusline · Nimbusline'],
            [
                'account_name' => 'Transport Marketing party 4 · Ayo Osei Nimbusline · Nimbusline',
                'contact_name' => 'Ayo Osei Nimbusline',
                'credit_ok' => false,
                'priority_band' => 'urgent',
                'money_amount' => 4633.00,
                'handler_name' => 'Ayo Osei Nimbusline'
            ]
        );
        TransportMarketingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Marketing cash 1 · Imani Boateng Nimbusline · Nimbusline'],
            [
                'money_title' => 'Transport Marketing cash 1 · Imani Boateng Nimbusline · Nimbusline',
                'payer_name' => 'Imani Boateng Nimbusline',
                'net_amount' => 4572.00,
                'paid_amount' => 4572.00,
                'reference_code' => 'Nairobi Reference 1',
                'receipt_sent' => true
            ]
        );
        TransportMarketingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Marketing cash 2 · Thabo Osei Nimbusline · Nimbusline'],
            [
                'money_title' => 'Transport Marketing cash 2 · Thabo Osei Nimbusline · Nimbusline',
                'payer_name' => 'Thabo Osei Nimbusline',
                'net_amount' => 4596.00,
                'paid_amount' => 4596.00,
                'reference_code' => 'Nairobi Reference 2',
                'receipt_sent' => false
            ]
        );
        TransportMarketingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Marketing cash 3 · Nia Boateng Nimbusline · Nimbusline'],
            [
                'money_title' => 'Transport Marketing cash 3 · Nia Boateng Nimbusline · Nimbusline',
                'payer_name' => 'Nia Boateng Nimbusline',
                'net_amount' => 4620.00,
                'paid_amount' => 4620.00,
                'reference_code' => 'Nairobi Reference 3',
                'receipt_sent' => true
            ]
        );
        TransportMarketingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Marketing cash 4 · Sefu Osei Nimbusline · Nimbusline'],
            [
                'money_title' => 'Transport Marketing cash 4 · Sefu Osei Nimbusline · Nimbusline',
                'payer_name' => 'Sefu Osei Nimbusline',
                'net_amount' => 4644.00,
                'paid_amount' => 4644.00,
                'reference_code' => 'Nairobi Reference 4',
                'receipt_sent' => false
            ]
        );
        TransportMarketingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Marketing crew 1 · Amara Boateng Nimbusline · Nimbusline'],
            [
                'crew_name' => 'Transport Marketing crew 1 · Amara Boateng Nimbusline · Nimbusline',
                'role_title' => 'Nairobi Role title 1',
                'hired_on' => '2026-12-05',
                'hours_week' => 42,
                'overtime_ok' => true,
                'crew_note' => 'Transport Marketing crew 1 · Amara Boateng Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4583.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        TransportMarketingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Marketing crew 2 · Chika Osei Nimbusline · Nimbusline'],
            [
                'crew_name' => 'Transport Marketing crew 2 · Chika Osei Nimbusline · Nimbusline',
                'role_title' => 'Nairobi Role title 2',
                'hired_on' => '2026-12-06',
                'hours_week' => 47,
                'overtime_ok' => false,
                'crew_note' => 'Transport Marketing crew 2 · Chika Osei Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4607.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        TransportMarketingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Marketing crew 3 · Kwame Boateng Nimbusline · Nimbusline'],
            [
                'crew_name' => 'Transport Marketing crew 3 · Kwame Boateng Nimbusline · Nimbusline',
                'role_title' => 'Nairobi Role title 3',
                'hired_on' => '2026-12-07',
                'hours_week' => 52,
                'overtime_ok' => true,
                'crew_note' => 'Transport Marketing crew 3 · Kwame Boateng Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4631.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        TransportMarketingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Marketing crew 4 · Amina Osei Nimbusline · Nimbusline'],
            [
                'crew_name' => 'Transport Marketing crew 4 · Amina Osei Nimbusline · Nimbusline',
                'role_title' => 'Nairobi Role title 4',
                'hired_on' => '2026-12-08',
                'hours_week' => 57,
                'overtime_ok' => false,
                'crew_note' => 'Transport Marketing crew 4 · Amina Osei Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4655.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        TransportMarketingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Marketing supply 1 · Jelani Boateng Nimbusline · Nimbusline'],
            [
                'supplier_name' => 'Transport Marketing supply 1 · Jelani Boateng Nimbusline · Nimbusline',
                'item_name' => 'Jelani Boateng Nimbusline',
                'next_delivery' => '2026-12-05',
                'contact_name' => 'Jelani Boateng Nimbusline',
                'contract_until' => '2026-12-05',
                'currency_code' => 'Nairobi Currency 1'
            ]
        );
        TransportMarketingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Marketing supply 2 · Zuri Osei Nimbusline · Nimbusline'],
            [
                'supplier_name' => 'Transport Marketing supply 2 · Zuri Osei Nimbusline · Nimbusline',
                'item_name' => 'Zuri Osei Nimbusline',
                'next_delivery' => '2026-12-06',
                'contact_name' => 'Zuri Osei Nimbusline',
                'contract_until' => '2026-12-06',
                'currency_code' => 'Nairobi Currency 2'
            ]
        );
        TransportMarketingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Marketing supply 3 · Kofi Boateng Nimbusline · Nimbusline'],
            [
                'supplier_name' => 'Transport Marketing supply 3 · Kofi Boateng Nimbusline · Nimbusline',
                'item_name' => 'Kofi Boateng Nimbusline',
                'next_delivery' => '2026-12-07',
                'contact_name' => 'Kofi Boateng Nimbusline',
                'contract_until' => '2026-12-07',
                'currency_code' => 'Nairobi Currency 3'
            ]
        );
        TransportMarketingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Marketing supply 4 · Ayo Osei Nimbusline · Nimbusline'],
            [
                'supplier_name' => 'Transport Marketing supply 4 · Ayo Osei Nimbusline · Nimbusline',
                'item_name' => 'Ayo Osei Nimbusline',
                'next_delivery' => '2026-12-08',
                'contact_name' => 'Ayo Osei Nimbusline',
                'contract_until' => '2026-12-08',
                'currency_code' => 'Nairobi Currency 4'
            ]
        );
        TransportMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Marketing diary 1 · Imani Boateng Nimbusline · Nimbusline'],
            [
                'entry_title' => 'Transport Marketing diary 1 · Imani Boateng Nimbusline · Nimbusline',
                'happened_on' => '2026-12-05',
                'severity' => 'info',
                'minutes_spent' => 42,
                'public_flag' => true,
                'diary_note' => 'Transport Marketing diary 1 · Imani Boateng Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4605.00 KES. It belongs on the Diary · Nimbusline book and is not reused by another application.'
            ]
        );
        TransportMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Marketing diary 2 · Thabo Osei Nimbusline · Nimbusline'],
            [
                'entry_title' => 'Transport Marketing diary 2 · Thabo Osei Nimbusline · Nimbusline',
                'happened_on' => '2026-12-06',
                'severity' => 'watch',
                'minutes_spent' => 47,
                'public_flag' => false,
                'diary_note' => 'Transport Marketing diary 2 · Thabo Osei Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4629.00 KES. It belongs on the Diary · Nimbusline book and is not reused by another application.'
            ]
        );
        TransportMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Marketing diary 3 · Nia Boateng Nimbusline · Nimbusline'],
            [
                'entry_title' => 'Transport Marketing diary 3 · Nia Boateng Nimbusline · Nimbusline',
                'happened_on' => '2026-12-07',
                'severity' => 'act',
                'minutes_spent' => 52,
                'public_flag' => true,
                'diary_note' => 'Transport Marketing diary 3 · Nia Boateng Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4653.00 KES. It belongs on the Diary · Nimbusline book and is not reused by another application.'
            ]
        );
        TransportMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Marketing diary 4 · Sefu Osei Nimbusline · Nimbusline'],
            [
                'entry_title' => 'Transport Marketing diary 4 · Sefu Osei Nimbusline · Nimbusline',
                'happened_on' => '2026-12-08',
                'severity' => 'stop',
                'minutes_spent' => 57,
                'public_flag' => false,
                'diary_note' => 'Transport Marketing diary 4 · Sefu Osei Nimbusline · Nimbusline is a transport row for Nimbusline in Nairobi, Kenya. The amount on this row is 4677.00 KES. It belongs on the Diary · Nimbusline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-marketing-open'],
            [
                'title' => 'How Nimbusline opens Transport Marketing',
                'excerpt' => 'In Nairobi, Nimbusline runs Transport Marketing as the daily book of the fleet, from the first quote to the paid invoice.',
                'body' => 'Nimbusline in Nairobi runs Transport Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-marketing-monday'],
            [
                'title' => 'Transport Marketing Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport Marketing, then Money · Nimbusline, then Diary · Nimbusline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
