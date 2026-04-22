<?php

namespace App\Http\Controllers;

use App\Exports\DashboardExport;
use App\Exports\FinancialProgressExport;
use App\Exports\MeieDatasetExport;
use App\Exports\MeieExport;
use App\Exports\NwmcExport;
use App\Exports\PllDatasetExport;
use App\Exports\PllExport;
use App\Exports\WatercourseDatasetExport;
use App\Exports\WatercourseExport;
use App\Exports\WatercourseStuckupExport;
use App\Exports\WSTDatasetExport;
use App\Exports\WstExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Excel;

class WatercouseExportController extends Controller
{
    protected $excel;

    public function __construct(Excel $excel)
    {
        $this->excel = $excel;
    }
    public function exportWatercourse()
    {

        try {
            return $this->excel->download(new WatercourseExport, 'watercourse.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }


    public function exportWst()
    {
        try {
            return $this->excel->download(new WstExport, 'wst.csv');;
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }

    public function exportPll()
    {
        try {
            return $this->excel->download(new PllExport, 'pll.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }

    public function exportNwmc()
    {
        try {
            return $this->excel->download(new NwmcExport, 'nwmc.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }


    public function exportMeie()
    {
        try {
            return $this->excel->download(new MeieExport, 'meie.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }


    public function exportWcDataset()
    {
        try {
            return $this->excel->download(new WatercourseDatasetExport, 'wcDataset.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }

    public function exportWcStuckup()
    {
        try {
            return $this->excel->download(new WatercourseStuckupExport, 'wcStuckup.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }

    public function exportWstStuckup()
    {
        try {
            return $this->excel->download(new WSTDatasetExport, 'wstDataset.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }

    public function exportMeieDataset()
    {
        try {
            return $this->excel->download(new MeieDatasetExport, 'meieDataset.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }

     public function exportfinancialProgress()
    {
        try {
            return $this->excel->download(new FinancialProgressExport, 'financialProgress.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }
    
     public function exportDashboard()
    {
        try {
            return $this->excel->download(new DashboardExport, 'dashboard.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }

         public function exportPllDataset()
    {
        try {
            return $this->excel->download(new PllDatasetExport, 'pllDataset.csv');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
        }
    }
    
}
