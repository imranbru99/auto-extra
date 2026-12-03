<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AutoExtraRecord;
use App\Models\AutoExtraParty;
use App\Models\AutoExtraCash;
use App\Models\AutoExtraCrew;
use App\Models\AutoExtraSupply;
use App\Models\AutoExtraDiary;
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
                'name' => 'Quietpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000915',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@auto-extra.test'],
            [
                'name' => 'Hana Tan Quietpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000009151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@auto-extra.test'],
            [
                'name' => 'Kenji Pham Quietpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000009152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietpoint',
            'legal_name' => 'Quietpoint Auto Extra',
            'tagline' => 'Auto Extra in Jakarta',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '1015 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000915',
            'company_email' => 'hello@auto-extra.test',
            'whatsapp' => '6200000915',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'QUIE-0915',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AutoExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Auto Extra record 1 · Hana Tan Quietpoint · Quietpoint'],
            [
                'job_title' => 'Auto Extra record 1 · Hana Tan Quietpoint · Quietpoint',
                'booked_for' => '2026-12-25 08:15:00',
                'charge_amt' => 3025.00,
                'channel_name' => 'Hana Tan Quietpoint',
                'money_amount' => 3025.00,
                'condition_note' => 'Auto Extra record 1 · Hana Tan Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3025.00 IDR. It belongs on the Auto Extra book and is not reused by another application.'
            ]
        );
        AutoExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Auto Extra record 2 · Kenji Pham Quietpoint · Quietpoint'],
            [
                'job_title' => 'Auto Extra record 2 · Kenji Pham Quietpoint · Quietpoint',
                'booked_for' => '2026-12-26 09:15:00',
                'charge_amt' => 3049.00,
                'channel_name' => 'Kenji Pham Quietpoint',
                'money_amount' => 3049.00,
                'condition_note' => 'Auto Extra record 2 · Kenji Pham Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3049.00 IDR. It belongs on the Auto Extra book and is not reused by another application.'
            ]
        );
        AutoExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Auto Extra record 3 · Mei Tan Quietpoint · Quietpoint'],
            [
                'job_title' => 'Auto Extra record 3 · Mei Tan Quietpoint · Quietpoint',
                'booked_for' => '2026-12-27 10:15:00',
                'charge_amt' => 3073.00,
                'channel_name' => 'Mei Tan Quietpoint',
                'money_amount' => 3073.00,
                'condition_note' => 'Auto Extra record 3 · Mei Tan Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3073.00 IDR. It belongs on the Auto Extra book and is not reused by another application.'
            ]
        );
        AutoExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Auto Extra record 4 · Sora Pham Quietpoint · Quietpoint'],
            [
                'job_title' => 'Auto Extra record 4 · Sora Pham Quietpoint · Quietpoint',
                'booked_for' => '2026-12-01 11:15:00',
                'charge_amt' => 3097.00,
                'channel_name' => 'Sora Pham Quietpoint',
                'money_amount' => 3097.00,
                'condition_note' => 'Auto Extra record 4 · Sora Pham Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3097.00 IDR. It belongs on the Auto Extra book and is not reused by another application.'
            ]
        );
        AutoExtraParty::query()->updateOrCreate(
            ['account_name' => 'Auto Extra party 1 · Minh Tan Quietpoint · Quietpoint'],
            [
                'account_name' => 'Auto Extra party 1 · Minh Tan Quietpoint · Quietpoint',
                'phone_no' => 'Jakarta Phone 1',
                'city_name' => 'Minh Tan Quietpoint',
                'account_note' => 'Auto Extra party 1 · Minh Tan Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3036.00 IDR. It belongs on the Accounts · Auto Extra book and is not reused by another application.',
                'owner_name' => 'Minh Tan Quietpoint',
                'money_amount' => 3036.00
            ]
        );
        AutoExtraParty::query()->updateOrCreate(
            ['account_name' => 'Auto Extra party 2 · Aya Pham Quietpoint · Quietpoint'],
            [
                'account_name' => 'Auto Extra party 2 · Aya Pham Quietpoint · Quietpoint',
                'phone_no' => 'Jakarta Phone 2',
                'city_name' => 'Aya Pham Quietpoint',
                'account_note' => 'Auto Extra party 2 · Aya Pham Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3060.00 IDR. It belongs on the Accounts · Auto Extra book and is not reused by another application.',
                'owner_name' => 'Aya Pham Quietpoint',
                'money_amount' => 3060.00
            ]
        );
        AutoExtraParty::query()->updateOrCreate(
            ['account_name' => 'Auto Extra party 3 · Wei Tan Quietpoint · Quietpoint'],
            [
                'account_name' => 'Auto Extra party 3 · Wei Tan Quietpoint · Quietpoint',
                'phone_no' => 'Jakarta Phone 3',
                'city_name' => 'Wei Tan Quietpoint',
                'account_note' => 'Auto Extra party 3 · Wei Tan Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3084.00 IDR. It belongs on the Accounts · Auto Extra book and is not reused by another application.',
                'owner_name' => 'Wei Tan Quietpoint',
                'money_amount' => 3084.00
            ]
        );
        AutoExtraParty::query()->updateOrCreate(
            ['account_name' => 'Auto Extra party 4 · Haruto Pham Quietpoint · Quietpoint'],
            [
                'account_name' => 'Auto Extra party 4 · Haruto Pham Quietpoint · Quietpoint',
                'phone_no' => 'Jakarta Phone 4',
                'city_name' => 'Haruto Pham Quietpoint',
                'account_note' => 'Auto Extra party 4 · Haruto Pham Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3108.00 IDR. It belongs on the Accounts · Auto Extra book and is not reused by another application.',
                'owner_name' => 'Haruto Pham Quietpoint',
                'money_amount' => 3108.00
            ]
        );
        AutoExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Auto Extra cash 1 · Linh Tan Quietpoint · Quietpoint'],
            [
                'currency_code' => 'Auto Extra cash 1 · Linh Tan Quietpoint · Quietpoint',
                'late_fee' => 3047.00,
                'approved_flag' => true,
                'tax_amount' => 3047.00,
                'chase_on' => '2026-12-25',
                'receipt_sent' => true
            ]
        );
        AutoExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Auto Extra cash 2 · Jiwoo Pham Quietpoint · Quietpoint'],
            [
                'currency_code' => 'Auto Extra cash 2 · Jiwoo Pham Quietpoint · Quietpoint',
                'late_fee' => 3071.00,
                'approved_flag' => false,
                'tax_amount' => 3071.00,
                'chase_on' => '2026-12-26',
                'receipt_sent' => false
            ]
        );
        AutoExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Auto Extra cash 3 · An Tan Quietpoint · Quietpoint'],
            [
                'currency_code' => 'Auto Extra cash 3 · An Tan Quietpoint · Quietpoint',
                'late_fee' => 3095.00,
                'approved_flag' => true,
                'tax_amount' => 3095.00,
                'chase_on' => '2026-12-27',
                'receipt_sent' => true
            ]
        );
        AutoExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Auto Extra cash 4 · Riku Pham Quietpoint · Quietpoint'],
            [
                'currency_code' => 'Auto Extra cash 4 · Riku Pham Quietpoint · Quietpoint',
                'late_fee' => 3119.00,
                'approved_flag' => false,
                'tax_amount' => 3119.00,
                'chase_on' => '2026-12-01',
                'receipt_sent' => false
            ]
        );
        AutoExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Auto Extra crew 1 · Hana Tan Quietpoint · Quietpoint'],
            [
                'badge_code' => 'Auto Extra crew 1 · Hana Tan Quietpoint · Quietpoint',
                'crew_note' => 'Auto Extra crew 1 · Hana Tan Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3058.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Hana Tan Quietpoint',
                'language_name' => 'Hana Tan Quietpoint',
                'hours_week' => 17,
                'overtime_ok' => true
            ]
        );
        AutoExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Auto Extra crew 2 · Kenji Pham Quietpoint · Quietpoint'],
            [
                'badge_code' => 'Auto Extra crew 2 · Kenji Pham Quietpoint · Quietpoint',
                'crew_note' => 'Auto Extra crew 2 · Kenji Pham Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3082.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Kenji Pham Quietpoint',
                'language_name' => 'Kenji Pham Quietpoint',
                'hours_week' => 22,
                'overtime_ok' => false
            ]
        );
        AutoExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Auto Extra crew 3 · Mei Tan Quietpoint · Quietpoint'],
            [
                'badge_code' => 'Auto Extra crew 3 · Mei Tan Quietpoint · Quietpoint',
                'crew_note' => 'Auto Extra crew 3 · Mei Tan Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3106.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Mei Tan Quietpoint',
                'language_name' => 'Mei Tan Quietpoint',
                'hours_week' => 27,
                'overtime_ok' => true
            ]
        );
        AutoExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Auto Extra crew 4 · Sora Pham Quietpoint · Quietpoint'],
            [
                'badge_code' => 'Auto Extra crew 4 · Sora Pham Quietpoint · Quietpoint',
                'crew_note' => 'Auto Extra crew 4 · Sora Pham Quietpoint · Quietpoint is a local business row for Quietpoint in Jakarta, Indonesia. The amount on this row is 3130.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Sora Pham Quietpoint',
                'language_name' => 'Sora Pham Quietpoint',
                'hours_week' => 32,
                'overtime_ok' => false
            ]
        );
        AutoExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Auto Extra supply 1 · Minh Tan Quietpoint · Quietpoint'],
            [
                'supplier_name' => 'Auto Extra supply 1 · Minh Tan Quietpoint · Quietpoint',
                'item_name' => 'Minh Tan Quietpoint',
                'sku_code' => 'Jakarta Supplier SKU 1',
                'pack_qty' => 17,
                'min_order' => 17,
                'quality_ok' => true
            ]
        );
        AutoExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Auto Extra supply 2 · Aya Pham Quietpoint · Quietpoint'],
            [
                'supplier_name' => 'Auto Extra supply 2 · Aya Pham Quietpoint · Quietpoint',
                'item_name' => 'Aya Pham Quietpoint',
                'sku_code' => 'Jakarta Supplier SKU 2',
                'pack_qty' => 22,
                'min_order' => 22,
                'quality_ok' => false
            ]
        );
        AutoExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Auto Extra supply 3 · Wei Tan Quietpoint · Quietpoint'],
            [
                'supplier_name' => 'Auto Extra supply 3 · Wei Tan Quietpoint · Quietpoint',
                'item_name' => 'Wei Tan Quietpoint',
                'sku_code' => 'Jakarta Supplier SKU 3',
                'pack_qty' => 27,
                'min_order' => 27,
                'quality_ok' => true
            ]
        );
        AutoExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Auto Extra supply 4 · Haruto Pham Quietpoint · Quietpoint'],
            [
                'supplier_name' => 'Auto Extra supply 4 · Haruto Pham Quietpoint · Quietpoint',
                'item_name' => 'Haruto Pham Quietpoint',
                'sku_code' => 'Jakarta Supplier SKU 4',
                'pack_qty' => 32,
                'min_order' => 32,
                'quality_ok' => false
            ]
        );
        AutoExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Auto Extra diary 1 · Linh Tan Quietpoint · Quietpoint'],
            [
                'entry_title' => 'Auto Extra diary 1 · Linh Tan Quietpoint · Quietpoint',
                'happened_on' => '2026-12-25',
                'happened_at' => '2026-12-25 08:15:00',
                'closed_flag' => true,
                'severity' => 'info',
                'cost_impact' => 3080.00
            ]
        );
        AutoExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Auto Extra diary 2 · Jiwoo Pham Quietpoint · Quietpoint'],
            [
                'entry_title' => 'Auto Extra diary 2 · Jiwoo Pham Quietpoint · Quietpoint',
                'happened_on' => '2026-12-26',
                'happened_at' => '2026-12-26 09:15:00',
                'closed_flag' => false,
                'severity' => 'watch',
                'cost_impact' => 3104.00
            ]
        );
        AutoExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Auto Extra diary 3 · An Tan Quietpoint · Quietpoint'],
            [
                'entry_title' => 'Auto Extra diary 3 · An Tan Quietpoint · Quietpoint',
                'happened_on' => '2026-12-27',
                'happened_at' => '2026-12-27 10:15:00',
                'closed_flag' => true,
                'severity' => 'act',
                'cost_impact' => 3128.00
            ]
        );
        AutoExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Auto Extra diary 4 · Riku Pham Quietpoint · Quietpoint'],
            [
                'entry_title' => 'Auto Extra diary 4 · Riku Pham Quietpoint · Quietpoint',
                'happened_on' => '2026-12-01',
                'happened_at' => '2026-12-01 11:15:00',
                'closed_flag' => false,
                'severity' => 'stop',
                'cost_impact' => 3152.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'auto-extra-open'],
            [
                'title' => 'How Quietpoint opens Auto Extra',
                'excerpt' => 'Quietpoint keeps Auto Extra on one screen so a local business team in Jakarta can see jobs, stock, and cash together.',
                'body' => 'Quietpoint in Jakarta runs Auto Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'auto-extra-monday'],
            [
                'title' => 'Auto Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Auto Extra, then Money · Quietpoint, then Diary · Quietpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
