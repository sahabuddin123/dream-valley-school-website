<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;

class ClearSettingsCache extends Command
{
    protected $signature = 'settings:clear';
    protected $description = 'Clear settings cache';

    public function handle()
    {
        Setting::clearCache();
        $this->info('Settings cache cleared.');
        return 0;
    }
}
