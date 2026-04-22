<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class WcReset extends Command
{
    protected $signature = 'wc:reset';
    protected $description = 'FK-safe truncate of all WC-related tables (admin + dependent)';

    public function handle()
    {
        $this->warn('⚠️ This will DELETE all WC-related data (including admin).');
        if (! $this->confirm('Type "yes" to continue')) {
            $this->info('Aborted.');
            return Command::SUCCESS;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Dependent tables first (adjust if you have more)
        $tables = [
            'verified_data',
            'milestone_payments',
            'technical_sanctions',
            'irrigation_sources',
            'water_user_associations',
            'watercourses',
            // admin last
            'tehsils',
            'districts',
            'divisions',
            'zones',
            // lookups
            'type_of_irrigation',
            'type_of_lining',
        ];

        foreach ($tables as $tbl) {
            try {
                DB::table($tbl)->truncate();
                $this->line("Truncated: {$tbl}");
            } catch (\Throwable $e) {
                $this->error("Skip/Failed truncating {$tbl}: ".$e->getMessage());
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->info('✅ Reset complete.');
        return Command::SUCCESS;
    }
}
