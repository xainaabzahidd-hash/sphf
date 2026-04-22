<?php

namespace App\Exports;

use App\Models\MeDashboard;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MeieExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Return all MeDashboard records with related data.
     */
    public function collection()
    {
        return MeDashboard::with([
            'zone',
            'division',
            'district',
            'tehsil'
        ])->get();
    }

    /**
     * CSV headers.
     */
    public function headings(): array
    {
        return [
            'ID',
            'SR No',
            'Scheme ID',
            'Zone',
            'Division',
            'District',
            'Tehsil',
            'Financial Year',
            'Survey Date',
            'Survey Type',
            'Intervention',
            'Scheme Name',
            'Latitude',
            'Longitude',
            'Status of Watercourse Improvement',
            'Category',
            'Type',
            'Head',
            'Middle',
            'Tail',
            'Male',
            'Female',
            'Coordinates',
            'Phase',
            'Survey Date 2',
            'Team No',
            'Created At',
            'Updated At',
        ];
    }

    /**
     * Map MeDashboard model to CSV row.
     */
    public function map($data): array
    {
        return [
            $data->id,
            $data->sr_no,
            $data->scheme_id,
            $data->zone?->zone_name ?? '',
            $data->division?->division_name ?? '',
            $data->district?->district_name ?? '',
            $data->tehsil?->tehsil_name ?? '',
            $data->financial_year,
            $data->survey_date,
            $data->survey_type,
            $data->intervention,
            $data->scheme_name,
            $data->latitude,
            $data->longitude,
            $data->status_of_watercourse_improvement,
            $data->category,
            $data->type,
            $data->head,
            $data->middle,
            $data->tail,
            $data->male,
            $data->female,
            $data->coordinates,
            $data->phase,
            $data->survey_date_2,
            $data->team_no,
            $data->created_at,
            $data->updated_at,
        ];
    }
}
