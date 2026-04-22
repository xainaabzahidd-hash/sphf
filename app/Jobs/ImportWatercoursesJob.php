<?php

namespace App\Jobs;

use App\Models\Import;
use App\Services\WatercourseImporter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportWatercoursesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $importId;

    public function __construct(int $importId)
    {
        $this->importId = $importId;
        $this->queue = 'imports';
    }

    public function handle(): void
    {
        $import = Import::find($this->importId);
        if (!$import) return;

        $import->update(['status' => 'Processing']);

        try {
            $service = new WatercourseImporter();
            $result = $service->import(storage_path('app/'.$import->file_path), $import);

            $import->update([
                'status' => 'Completed',
                'processed_rows' => $result['processed'] ?? 0,
            ]);
        } catch (\Throwable $e) {
            $import->update([
                'status' => 'Failed',
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
