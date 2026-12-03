<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FileSharingClinicRecord;
use App\Models\FileSharingClinicParty;
use App\Models\FileSharingClinicCash;
use App\Models\FileSharingClinicCrew;
use App\Models\FileSharingClinicSupply;
use App\Models\FileSharingClinicDiary;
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
                'name' => 'Amberandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000313',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@file-sharing-clinic.test'],
            [
                'name' => 'Hana Park Amberandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000003131',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@file-sharing-clinic.test'],
            [
                'name' => 'Kenji Kim Amberandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000003132',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberandco',
            'legal_name' => 'Amberandco File Sharing Clinic',
            'tagline' => 'File Sharing Clinic in Shanghai',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '413 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000313',
            'company_email' => 'hello@file-sharing-clinic.test',
            'whatsapp' => '8600000313',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'AMBE-0313',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FileSharingClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'File Sharing Clinic record 1 · Hana Park Amberandco · Amberandco'],
            [
                'chart_no' => 'File Sharing Clinic record 1 · Hana Park Amberandco · Amberandco',
                'clinician_name' => 'Hana Park Amberandco',
                'fee_amount' => 1187.00,
                'opened_on' => '2026-12-17',
                'priority_band' => 'low',
                'approved_flag' => true
            ]
        );
        FileSharingClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'File Sharing Clinic record 2 · Kenji Kim Amberandco · Amberandco'],
            [
                'chart_no' => 'File Sharing Clinic record 2 · Kenji Kim Amberandco · Amberandco',
                'clinician_name' => 'Kenji Kim Amberandco',
                'fee_amount' => 1211.00,
                'opened_on' => '2026-12-18',
                'priority_band' => 'normal',
                'approved_flag' => false
            ]
        );
        FileSharingClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'File Sharing Clinic record 3 · Mei Park Amberandco · Amberandco'],
            [
                'chart_no' => 'File Sharing Clinic record 3 · Mei Park Amberandco · Amberandco',
                'clinician_name' => 'Mei Park Amberandco',
                'fee_amount' => 1235.00,
                'opened_on' => '2026-12-19',
                'priority_band' => 'high',
                'approved_flag' => true
            ]
        );
        FileSharingClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'File Sharing Clinic record 4 · Sora Kim Amberandco · Amberandco'],
            [
                'chart_no' => 'File Sharing Clinic record 4 · Sora Kim Amberandco · Amberandco',
                'clinician_name' => 'Sora Kim Amberandco',
                'fee_amount' => 1259.00,
                'opened_on' => '2026-12-20',
                'priority_band' => 'urgent',
                'approved_flag' => false
            ]
        );
        FileSharingClinicParty::query()->updateOrCreate(
            ['patient_name' => 'File Sharing Clinic party 1 · Minh Park Amberandco · Amberandco'],
            [
                'patient_name' => 'File Sharing Clinic party 1 · Minh Park Amberandco · Amberandco',
                'chart_no' => 'Shanghai Chart 1',
                'visit_count' => 45,
                'next_visit' => '2026-12-17',
                'patient_note' => 'File Sharing Clinic party 1 · Minh Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1198.00 CNY. It belongs on the Accounts · File Sharing Clinic book and is not reused by another application.',
                'priority_band' => 'low'
            ]
        );
        FileSharingClinicParty::query()->updateOrCreate(
            ['patient_name' => 'File Sharing Clinic party 2 · Aya Kim Amberandco · Amberandco'],
            [
                'patient_name' => 'File Sharing Clinic party 2 · Aya Kim Amberandco · Amberandco',
                'chart_no' => 'Shanghai Chart 2',
                'visit_count' => 50,
                'next_visit' => '2026-12-18',
                'patient_note' => 'File Sharing Clinic party 2 · Aya Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1222.00 CNY. It belongs on the Accounts · File Sharing Clinic book and is not reused by another application.',
                'priority_band' => 'normal'
            ]
        );
        FileSharingClinicParty::query()->updateOrCreate(
            ['patient_name' => 'File Sharing Clinic party 3 · Wei Park Amberandco · Amberandco'],
            [
                'patient_name' => 'File Sharing Clinic party 3 · Wei Park Amberandco · Amberandco',
                'chart_no' => 'Shanghai Chart 3',
                'visit_count' => 55,
                'next_visit' => '2026-12-19',
                'patient_note' => 'File Sharing Clinic party 3 · Wei Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1246.00 CNY. It belongs on the Accounts · File Sharing Clinic book and is not reused by another application.',
                'priority_band' => 'high'
            ]
        );
        FileSharingClinicParty::query()->updateOrCreate(
            ['patient_name' => 'File Sharing Clinic party 4 · Haruto Kim Amberandco · Amberandco'],
            [
                'patient_name' => 'File Sharing Clinic party 4 · Haruto Kim Amberandco · Amberandco',
                'chart_no' => 'Shanghai Chart 4',
                'visit_count' => 60,
                'next_visit' => '2026-12-20',
                'patient_note' => 'File Sharing Clinic party 4 · Haruto Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1270.00 CNY. It belongs on the Accounts · File Sharing Clinic book and is not reused by another application.',
                'priority_band' => 'urgent'
            ]
        );
        FileSharingClinicCash::query()->updateOrCreate(
            ['reference_code' => 'File Sharing Clinic cash 1 · Linh Park Amberandco · Amberandco'],
            [
                'reference_code' => 'File Sharing Clinic cash 1 · Linh Park Amberandco · Amberandco',
                'currency_code' => 'Shanghai Currency 1',
                'issued_on' => '2026-12-17',
                'net_amount' => 1209.00,
                'tax_amount' => 1209.00,
                'money_state' => 'draft'
            ]
        );
        FileSharingClinicCash::query()->updateOrCreate(
            ['reference_code' => 'File Sharing Clinic cash 2 · Jiwoo Kim Amberandco · Amberandco'],
            [
                'reference_code' => 'File Sharing Clinic cash 2 · Jiwoo Kim Amberandco · Amberandco',
                'currency_code' => 'Shanghai Currency 2',
                'issued_on' => '2026-12-18',
                'net_amount' => 1233.00,
                'tax_amount' => 1233.00,
                'money_state' => 'sent'
            ]
        );
        FileSharingClinicCash::query()->updateOrCreate(
            ['reference_code' => 'File Sharing Clinic cash 3 · An Park Amberandco · Amberandco'],
            [
                'reference_code' => 'File Sharing Clinic cash 3 · An Park Amberandco · Amberandco',
                'currency_code' => 'Shanghai Currency 3',
                'issued_on' => '2026-12-19',
                'net_amount' => 1257.00,
                'tax_amount' => 1257.00,
                'money_state' => 'partial'
            ]
        );
        FileSharingClinicCash::query()->updateOrCreate(
            ['reference_code' => 'File Sharing Clinic cash 4 · Riku Kim Amberandco · Amberandco'],
            [
                'reference_code' => 'File Sharing Clinic cash 4 · Riku Kim Amberandco · Amberandco',
                'currency_code' => 'Shanghai Currency 4',
                'issued_on' => '2026-12-20',
                'net_amount' => 1281.00,
                'tax_amount' => 1281.00,
                'money_state' => 'paid'
            ]
        );
        FileSharingClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'File Sharing Clinic crew 1 · Hana Park Amberandco · Amberandco'],
            [
                'phone_no' => 'File Sharing Clinic crew 1 · Hana Park Amberandco · Amberandco',
                'hours_week' => 45,
                'overtime_ok' => true,
                'crew_note' => 'File Sharing Clinic crew 1 · Hana Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1220.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Hana Park Amberandco',
                'shift_name' => 'open'
            ]
        );
        FileSharingClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'File Sharing Clinic crew 2 · Kenji Kim Amberandco · Amberandco'],
            [
                'phone_no' => 'File Sharing Clinic crew 2 · Kenji Kim Amberandco · Amberandco',
                'hours_week' => 50,
                'overtime_ok' => false,
                'crew_note' => 'File Sharing Clinic crew 2 · Kenji Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1244.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Kenji Kim Amberandco',
                'shift_name' => 'mid'
            ]
        );
        FileSharingClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'File Sharing Clinic crew 3 · Mei Park Amberandco · Amberandco'],
            [
                'phone_no' => 'File Sharing Clinic crew 3 · Mei Park Amberandco · Amberandco',
                'hours_week' => 55,
                'overtime_ok' => true,
                'crew_note' => 'File Sharing Clinic crew 3 · Mei Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1268.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Mei Park Amberandco',
                'shift_name' => 'close'
            ]
        );
        FileSharingClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'File Sharing Clinic crew 4 · Sora Kim Amberandco · Amberandco'],
            [
                'phone_no' => 'File Sharing Clinic crew 4 · Sora Kim Amberandco · Amberandco',
                'hours_week' => 60,
                'overtime_ok' => false,
                'crew_note' => 'File Sharing Clinic crew 4 · Sora Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1292.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Sora Kim Amberandco',
                'shift_name' => 'night'
            ]
        );
        FileSharingClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'File Sharing Clinic supply 1 · Minh Park Amberandco · Amberandco'],
            [
                'sku_code' => 'File Sharing Clinic supply 1 · Minh Park Amberandco · Amberandco',
                'last_cost' => 1231.00,
                'quality_ok' => true,
                'supply_note' => 'File Sharing Clinic supply 1 · Minh Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1231.00 CNY. It belongs on the Suppliers · File Sharing Clinic book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 1',
                'currency_code' => 'Shanghai Currency 1'
            ]
        );
        FileSharingClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'File Sharing Clinic supply 2 · Aya Kim Amberandco · Amberandco'],
            [
                'sku_code' => 'File Sharing Clinic supply 2 · Aya Kim Amberandco · Amberandco',
                'last_cost' => 1255.00,
                'quality_ok' => false,
                'supply_note' => 'File Sharing Clinic supply 2 · Aya Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1255.00 CNY. It belongs on the Suppliers · File Sharing Clinic book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 2',
                'currency_code' => 'Shanghai Currency 2'
            ]
        );
        FileSharingClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'File Sharing Clinic supply 3 · Wei Park Amberandco · Amberandco'],
            [
                'sku_code' => 'File Sharing Clinic supply 3 · Wei Park Amberandco · Amberandco',
                'last_cost' => 1279.00,
                'quality_ok' => true,
                'supply_note' => 'File Sharing Clinic supply 3 · Wei Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1279.00 CNY. It belongs on the Suppliers · File Sharing Clinic book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 3',
                'currency_code' => 'Shanghai Currency 3'
            ]
        );
        FileSharingClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'File Sharing Clinic supply 4 · Haruto Kim Amberandco · Amberandco'],
            [
                'sku_code' => 'File Sharing Clinic supply 4 · Haruto Kim Amberandco · Amberandco',
                'last_cost' => 1303.00,
                'quality_ok' => false,
                'supply_note' => 'File Sharing Clinic supply 4 · Haruto Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1303.00 CNY. It belongs on the Suppliers · File Sharing Clinic book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 4',
                'currency_code' => 'Shanghai Currency 4'
            ]
        );
        FileSharingClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'File Sharing Clinic diary 1 · Linh Park Amberandco · Amberandco'],
            [
                'attachment_ref' => 'File Sharing Clinic diary 1 · Linh Park Amberandco · Amberandco',
                'next_step' => 'Shanghai Next step 1',
                'diary_note' => 'File Sharing Clinic diary 1 · Linh Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1242.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.',
                'happened_at' => '2026-12-17 08:15:00',
                'follow_up_on' => '2026-12-17',
                'entry_body' => 'File Sharing Clinic diary 1 · Linh Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1242.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.'
            ]
        );
        FileSharingClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'File Sharing Clinic diary 2 · Jiwoo Kim Amberandco · Amberandco'],
            [
                'attachment_ref' => 'File Sharing Clinic diary 2 · Jiwoo Kim Amberandco · Amberandco',
                'next_step' => 'Shanghai Next step 2',
                'diary_note' => 'File Sharing Clinic diary 2 · Jiwoo Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1266.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.',
                'happened_at' => '2026-12-18 09:15:00',
                'follow_up_on' => '2026-12-18',
                'entry_body' => 'File Sharing Clinic diary 2 · Jiwoo Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1266.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.'
            ]
        );
        FileSharingClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'File Sharing Clinic diary 3 · An Park Amberandco · Amberandco'],
            [
                'attachment_ref' => 'File Sharing Clinic diary 3 · An Park Amberandco · Amberandco',
                'next_step' => 'Shanghai Next step 3',
                'diary_note' => 'File Sharing Clinic diary 3 · An Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1290.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.',
                'happened_at' => '2026-12-19 10:15:00',
                'follow_up_on' => '2026-12-19',
                'entry_body' => 'File Sharing Clinic diary 3 · An Park Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1290.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.'
            ]
        );
        FileSharingClinicDiary::query()->updateOrCreate(
            ['attachment_ref' => 'File Sharing Clinic diary 4 · Riku Kim Amberandco · Amberandco'],
            [
                'attachment_ref' => 'File Sharing Clinic diary 4 · Riku Kim Amberandco · Amberandco',
                'next_step' => 'Shanghai Next step 4',
                'diary_note' => 'File Sharing Clinic diary 4 · Riku Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1314.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.',
                'happened_at' => '2026-12-20 11:15:00',
                'follow_up_on' => '2026-12-20',
                'entry_body' => 'File Sharing Clinic diary 4 · Riku Kim Amberandco · Amberandco is a healthcare row for Amberandco in Shanghai, China. The amount on this row is 1314.00 CNY. It belongs on the Diary · Amberandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'file-sharing-clinic-open'],
            [
                'title' => 'How Amberandco opens File Sharing Clinic',
                'excerpt' => 'File Sharing Clinic is the operating desk Amberandco uses in Shanghai for healthcare work: customers, stock, money, and the people on the clinic.',
                'body' => 'Amberandco in Shanghai runs File Sharing Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'file-sharing-clinic-monday'],
            [
                'title' => 'File Sharing Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open File Sharing Clinic, then Money · Amberandco, then Diary · Amberandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
