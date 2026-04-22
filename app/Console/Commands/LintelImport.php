<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\SimpleExcel\SimpleExcelReader;
use App\Models\Lintel;

class LintelImport extends Command
{
    protected $signature = 'lintels:import {file}';
    protected $description = 'Import lintel data from Excel/CSV file';

    private string $errorLog;

    public function handle()
    {
        $file = $this->argument('file');

        if (!is_file($file)) {
            $this->error("❌ File not found: {$file}");
            return Command::FAILURE;
        }

        $this->errorLog = storage_path('logs/lintel_errors.csv');
        file_put_contents($this->errorLog, "row,error\n");

        $this->info('⏳ Starting Lintel Import...');

        $rows = SimpleExcelReader::create($file)
            ->useDelimiter(',')
            ->getRows();

        $count = 0;
        $imported = 0;

        DB::beginTransaction();

        try {
            foreach ($rows as $row) {
                $count++;

                if ($this->isBlankRow($row)) {
                    continue;
                }

                try {
                    Lintel::updateOrCreate(
                        ['uuid' => $this->s($row['UUID'] ?? null)],
                        [
                            'district'         => $this->s($row['District'] ?? ''),
                            'tehsil'           => $this->s($row['Tehsil'] ?? ''),
                            'village'          => $this->s($row['Deh'] ?? $row['Village/ Deh'] ?? ''),
                            'ip_name'          => $this->s($row['IP-Name'] ?? ''),
                            'residence'        => $this->s($row['Place of Residence'] ?? ''),
                            'latitude'         => $this->num($row['Latitude'] ?? null),
                            'longitude'        => $this->num($row['Longitude'] ?? null),
                            'beneficiary_name' => $this->s($row['Name of Beneficiary'] ?? $row['Name of the Beneficiary'] ?? ''),
                            'cnic'             => $this->s($row['CNIC'] ?? ''),
                        ]
                    );

                    $imported++;

                    if ($imported % 100 === 0) {
                        $this->info("✔ {$imported} rows imported...");
                    }
                } catch (\Throwable $e) {
                    file_put_contents(
                        $this->errorLog,
                        "{$count},\"" . str_replace('"', '""', $e->getMessage()) . "\"\n",
                        FILE_APPEND
                    );
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('❌ Import aborted');
            $this->error($e->getMessage());
            return Command::FAILURE;
        }

        $this->info("✅ Import completed. Total imported: {$imported}");
        $this->line("📄 Error log: {$this->errorLog}");

        return Command::SUCCESS;
    }

    /* ---------------- Helpers ---------------- */

    private function isBlankRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') return false;
        }
        return true;
    }

    private function s($v): ?string
    {
        if ($v === null) return null;
        return trim(preg_replace('/\s+/', ' ', (string) $v));
    }

    private function num($v): ?float
    {
        if ($v === null) return null;
        $v = str_replace([',', ' '], '', (string) $v);
        return is_numeric($v) ? (float) $v : null;
    }
}
