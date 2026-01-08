<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ShowDatabase extends Command
{
    protected $signature = 'show:db';
    protected $description = 'Show database tables and details';

    public function handle()
    {
        $tables = DB::select('SHOW TABLES');
        $this->info("Tables in the database:");
        foreach ($tables as $table) {
            $this->line("- " . array_values((array) $table)[0]);
        }
    }
}
