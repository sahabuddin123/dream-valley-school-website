<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $rows = [
            ['key' => 'turnstile_enabled', 'value' => '0'],
            ['key' => 'turnstile_site_key', 'value' => ''],
            ['key' => 'turnstile_secret_key', 'value' => ''],
        ];

        foreach ($rows as $row) {
            DB::table('settings')->updateOrInsert(
                ['key' => $row['key']],
                ['value' => $row['value'], 'updated_at' => $now, 'created_at' => $now]
            );
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', [
            'turnstile_enabled',
            'turnstile_site_key',
            'turnstile_secret_key',
        ])->delete();
    }
};
