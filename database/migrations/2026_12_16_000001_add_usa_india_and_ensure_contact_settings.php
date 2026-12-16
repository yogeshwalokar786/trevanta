<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('settings')) {
            $contactSettings = [
                ['key' => 'contact_email',   'value' => 'info@trevanta.com', 'group' => 'contact', 'type' => 'email', 'label' => 'Primary General Inquiry Email'],
                ['key' => 'rfp_email',       'value' => 'info@trevanta.com', 'group' => 'contact', 'type' => 'email', 'label' => 'Study RFP / Proposals Email'],
                ['key' => 'safety_email',    'value' => 'safety@trevanta.com', 'group' => 'contact', 'type' => 'email', 'label' => '24/7 Safety & Pharmacovigilance Email'],
                ['key' => 'phone_na',        'value' => '+1 (514) 934-0805', 'group' => 'contact', 'type' => 'text', 'label' => 'Corporate HQ Hotline'],
                ['key' => 'phone_safety',    'value' => '+1 (800) 577-7233', 'group' => 'contact', 'type' => 'text', 'label' => '24/7 SAE & Safety Reporting Hotline'],
                ['key' => 'operating_hours', 'value' => 'Mon–Fri, 8:30 AM – 6:00 PM EST', 'group' => 'contact', 'type' => 'text', 'label' => 'Corporate Operating Hours'],
                ['key' => 'address_hq',      'value' => '4492 Sainte-Catherine St W, Westmount, QC H3Z 1R7, Canada', 'group' => 'addresses', 'type' => 'textarea', 'label' => 'Corporate Global HQ (Montreal, Canada)'],

                // USA Regional Office
                ['key' => 'phone_usa',       'value' => '+1 (631) 672-0856', 'group' => 'contact', 'type' => 'text', 'label' => 'USA Phone Number'],
                ['key' => 'usa_email',       'value' => 'info@trevanta.com', 'group' => 'contact', 'type' => 'email', 'label' => 'USA Office Email'],
                ['key' => 'address_usa',     'value' => '8 Sophomore, New York, USA', 'group' => 'addresses', 'type' => 'textarea', 'label' => 'USA Office Address'],

                // India Regional Office
                ['key' => 'phone_india',     'value' => '7219002090', 'group' => 'contact', 'type' => 'text', 'label' => 'India Phone Number'],
                ['key' => 'india_email',     'value' => 'info@trevanta.com', 'group' => 'contact', 'type' => 'email', 'label' => 'India Office Email'],
                ['key' => 'address_india',   'value' => 'Sai Yash Residence, Plot No. 33/A, Flat No. 401, Vijay / Narendra Nagar, Nagpur, Maharashtra – 440015', 'group' => 'addresses', 'type' => 'textarea', 'label' => 'India Office Address'],
            ];

            foreach ($contactSettings as $item) {
                $existing = DB::table('settings')->where('key', $item['key'])->first();
                if (!$existing) {
                    DB::table('settings')->insert(array_merge($item, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]));
                } elseif (empty(trim((string) $existing->value)) && !empty($item['value'])) {
                    DB::table('settings')->where('key', $item['key'])->update([
                        'value'      => $item['value'],
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('settings')) {
            DB::table('settings')->whereIn('key', [
                'phone_usa', 'usa_email', 'address_usa',
                'phone_india', 'india_email', 'address_india',
            ])->delete();
        }
    }
};
