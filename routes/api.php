<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\FinancialProgessController;
use App\Http\Controllers\forgetPasswordController;
use App\Http\Controllers\GetImportFileController;
use App\Http\Controllers\GISController;
use App\Http\Controllers\ImportMEIEController;
use App\Http\Controllers\ImportNWMCController;
use App\Http\Controllers\ImportPllController;
use App\Http\Controllers\ImportWatercourseController;
use App\Http\Controllers\ImportWSTController;
use App\Http\Controllers\IrrigationController;
use App\Http\Controllers\LiningController;
use App\Http\Controllers\MEIEController;
use App\Http\Controllers\NWMCController;
use App\Http\Controllers\PLLController;
use App\Http\Controllers\PLLDashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TehsilController;
use App\Http\Controllers\WatercourseController;
use App\Http\Controllers\WatercouseExportController;
use App\Http\Controllers\WCStuckupController;
use App\Http\Controllers\WSTController;
use App\Http\Controllers\WSTDashboardController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\ImportReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/forgot-password', [forgetPasswordController::class, 'sendResetLink']);
Route::post('/reset-password', [forgetPasswordController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {

    // Zone Routes
    Route::prefix('zone')->group(function () {
        Route::post('/add', [ZoneController::class, 'addZone']);
        Route::get('/list', [ZoneController::class, 'listZone']);
        Route::post('/update/{id}', [ZoneController::class, 'updateZone']);
        Route::delete('/delete/{id}', [ZoneController::class, 'deleteZone']);
    });

    // -------Division Routes
    Route::prefix('division')->group(function () {
        Route::post('/add', [DivisionController::class, 'addDivision']);
        Route::get('/list', [DivisionController::class, 'listDivision']);
        Route::post('/update/{id}', [DivisionController::class, 'updateDivision']);
        Route::delete('/delete/{id}', [DivisionController::class, 'deleteDivision']);
    });

    // District Routes
    Route::prefix('district')->group(function () {
        Route::post('/add', [DistrictController::class, 'addDistrict']);
        Route::get('/list', [DistrictController::class, 'listDistrict']);
        Route::post('/update/{id}', [DistrictController::class, 'updateDistrict']);
        Route::delete('/delete/{id}', [DistrictController::class, 'deleteDistrict']);
    });

    //  Tehsil Routes
    Route::prefix('tehsil')->group(function () {
        Route::post('/add', [TehsilController::class, 'addTehsil']);
        Route::get('/list', [TehsilController::class, 'listTehsil']);
        Route::post('/update/{id}', [TehsilController::class, 'updateTehsil']);
        Route::delete('/delete/{id}', [TehsilController::class, 'deleteTehsil']);
    });

    //  Type of lining
    Route::prefix('lining')->group(function () {
        Route::post('/add', [LiningController::class, 'addLining']);
        Route::get('/list', [LiningController::class, 'listLining']);
        Route::post('/update/{id}', [LiningController::class, 'updateLining']);
        Route::delete('/delete/{id}', [LiningController::class, 'deleteLining']);
    });

    //  Type of irrigation
    Route::prefix('irrigation')->group(function () {
        Route::post('/add', [IrrigationController::class, 'addIrrigation']);
        Route::get('/list', [IrrigationController::class, 'listIrrigation']);
        Route::post('/update/{id}', [IrrigationController::class, 'updateIrrigation']);
        Route::delete('/delete/{id}', [IrrigationController::class, 'deleteIrrigation']);
        Route::get('/sources', [IrrigationController::class, 'getCanals']);
    });

    // Dashboard Api
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/dashboard/watercourse', [DashboardController::class, 'watercourseDashboard']);
    Route::get('/dashboard/wst', [DashboardController::class, 'WSTDashboard']);
    Route::get('/dashboard/pll', [PLLDashboardController::class, 'pllDashboardWithFilters']);

    Route::prefix('wst')->group(function () {
        Route::post('/add', [WSTController::class, 'store']);
        Route::get('/list', [WSTController::class, 'list']);
        Route::get('/fetchById/{id}', [WSTController::class, 'getWSTById']);
        Route::delete('/delete/{id}', [WSTController::class, 'deleteWst']);
        Route::put('/update/{id}', [WstController::class, 'update']);
    });

    Route::prefix('watercourses')->group(function () {
        Route::post('/add', [WatercourseController::class, 'store']);
        Route::get('/list', [WatercourseController::class, 'list']);
        Route::get('/fetchById/{id}', [WatercourseController::class, 'getWatercourseById']);
        Route::delete('/delete/{id}', [WatercourseController::class, 'deleteWatercourse']);
    });

    Route::prefix('pll')->group(function () {
        Route::post('/add', [PLLController::class, 'store']);
        Route::get('/list', [PLLController::class, 'list']);
        Route::get('/fetchById/{id}', [PLLController::class, 'getPLLById']);
        Route::delete('/delete/{id}', [PllController::class, 'deletePll']);
    });

    // wc and wst dashboard target/acheive

    Route::get('/wcTarget', [DashboardController::class, 'wcTarget']);
    Route::get('/wstTarget', [DashboardController::class, 'wstTarget']);

    // wc released amount
    Route::get('/wc/released-amount/', [DashboardController::class, 'wcReleasedAmountChartData']);

    // wc lining type
    Route::get('/wc/liningType/', [DashboardController::class, 'wcLiningType']);
    Route::get('/wc/liningTypePer/', [DashboardController::class, 'wcliningTypePercentage']);

    // wst monthly comparion
    Route::get('/wst/comparision/', [WSTDashboardController::class, 'wstMonthWiseComp']);


    // wst released amount
    Route::get('/wst/releasedAmount/', [WSTDashboardController::class, 'wstReleasedAmountChartData']);

    // GIS
    Route::get('/gis/markers', [GISController::class, 'getWatercourseMarkers']);
    Route::get('/gis/watercourse/{id}', [GISController::class, 'getSpecificWatercourse']);

    Route::get('/gis/wst/markers', [GISController::class, 'getWSTMarkers']);
    Route::get('/gis/wst/{id}', [GISController::class, 'getSpecificWST']);


    // filter
    Route::get('/dashboard/new/watercourse', [DashboardController::class, 'watercourseDashboardWithFilters']);

    Route::get('watercourse/list', [DashboardController::class, 'getWcList']);

    Route::get('financial-progress', [FinancialProgessController::class, 'overallFundRelease']);



    // separate wc apis

    Route::prefix('watercourses')->group(function () {
        Route::post('/add/wc', [WatercourseController::class, 'storeWC']);
        Route::post('/{watercourse_id}/wua', [WatercourseController::class, 'storeWUA']);
        Route::post('/{watercourse_id}/technical-sanction', [WatercourseController::class, 'storeTechnicalSanction']);
        Route::post('/{watercourse_id}/milestone-payment', [WatercourseController::class, 'storeMilestonePayment']);
        Route::post('/{watercourse_id}/verified-data', [WatercourseController::class, 'storeVerifiedData']);

        // update
        Route::post('/{watercourse_id}/update/wc', [WatercourseController::class, 'updateWC']);
        Route::post('/{watercourse_id}/wua/{wua_id}/update', [WatercourseController::class, 'updateWUA']);
        Route::post('/{watercourse_id}/technical-sanction/{ts_id}/update', [WatercourseController::class, 'updateTechnicalSanction']);
        Route::post('/{watercourse_id}/milestone-payment/{mp_id}/update', [WatercourseController::class, 'updateMilestonePayment']);
        Route::post('/{watercourse_id}/verified-data/{vd_id}/update', [WatercourseController::class, 'updateVerifiedData']);

        //  single-field fast update
        Route::patch(
            '/{watercourse_id}/status',
            [WatercourseController::class, 'updateStatus']
        );
    });


    // separte Api for wst
    Route::prefix('wst')->group(function () {
        Route::post('/add', [WSTController::class, 'storeWST']);
        Route::post('/{wst_id}/wua', [WSTController::class, 'storeWUA']);
        Route::post('/{wst_id}/technical-sanction', [WSTController::class, 'storeTechnicalSanction']);
        Route::post('/{wst_id}/milestone-payment', [WSTController::class, 'storeMilestonePayment']);
        Route::post('/{wst_id}/verified-data', [WSTController::class, 'storeVerifiedData']);

        // update
        Route::post('/{wst_id}/update', [WSTController::class, 'updateWST']);
        Route::post('/{wst_id}/wua/{wua_id}/update', [WSTController::class, 'updateWUA']);
        Route::post('/{wst_id}/technical-sanction/{ts_id}/update', [WSTController::class, 'updateTechnicalSanction']);
        Route::post('/{wst_id}/milestone-payment/{mp_id}/update', [WSTController::class, 'updateMilestonePayment']);
        Route::post('/{wst_id}/verified-data/{vd_id}/update', [WSTController::class, 'updateVerifiedData']);

        Route::patch(
            '/{wst_id}/status',
            [WSTController::class, 'updateStatus']
        );
    });

    // separate Api for pll
    Route::prefix('pll')->group(function () {
        Route::post('/identification', [PLLController::class, 'storeIdentification']);
        Route::post('/payment/{pll}', [PLLController::class, 'storePayment']);

        Route::post('/identification/{pll}/update', [PLLController::class, 'updateIdentification']);
        Route::post('/payment/{pll}/update', [PLLController::class, 'updatePayment']);

        // single-field fast update
        Route::patch(
            '/{pll_id}/status',
            [PLLController::class, 'updateStatus']
        );
        Route::get('/dataSet', [PLLController::class, 'pllDataset']);
    });

    // MEIE routes

    Route::prefix('meie')->group(function () {
        Route::get('/fetch', [MEIEController::class, 'fetchMEIE']);
        Route::get('/dataSet', [MEIEController::class, 'fetchMEDashboardTable']);
    });

    // NWMC tab routes
    Route::prefix('nwmc')->group(function () {
        Route::get('/fetch', [NWMCController::class, 'fetchNWMC']);
    });

    Route::get('wstFilters', [WSTDashboardController::class, 'WSTDashboardCombined']);


    // WC Stuckups Dataset
    Route::get('wc-stuckup', [WCStuckupController::class, 'getStuckUpPayments']);

    // Import WC,WST,PLL,NWMC
    Route::post('/import/reports', [ImportReportController::class, 'importCsv']);

    Route::post('/import/watercourse', [ImportWatercourseController::class, 'importCsv']);
    Route::post('/import/wst', [ImportWSTController::class, 'importCsv']);
    Route::post('/import/pll', [ImportPllController::class, 'importCsv']);
    Route::post('/import/nwmc', [ImportNWMCController::class, 'importCsv']);
    Route::post('/import/meie', [ImportMEIEController::class, 'importCsv']);

    // get Import files 
    Route::get('/import/files', [GetImportFileController::class, 'getImportFiles']);

    // Export 
    Route::get('/export-watercourse', [WatercouseExportController::class, 'exportWatercourse'])->name('export.watercourse');
    Route::get('/export-wst', [WatercouseExportController::class, 'exportWst'])->name('export.wst');
    Route::get('/export-pll', [WatercouseExportController::class, 'exportPll'])->name('export.pll');
    Route::get('/export-nwmc', [WatercouseExportController::class, 'exportNwmc'])->name('export.nwmc');
    Route::get('/export-meie', [WatercouseExportController::class, 'exportMeie'])->name('export.meie');

    Route::get('/export-wcdataset', [WatercouseExportController::class, 'exportWcDataset'])->name('export.wcdataset');
    Route::get('/export-wcstuckup', [WatercouseExportController::class, 'exportWcStuckup'])->name('export.wcstuckup');
    Route::get('/export-wstdataset', [WatercouseExportController::class, 'exportWstStuckup'])->name('export.wststuckup');
    Route::get('/export-meieDataset', [WatercouseExportController::class, 'exportMeieDataset'])->name('export.meieDataset');
    Route::get('/export-financialProgress', [WatercouseExportController::class, 'exportfinancialProgress'])->name('export.financialProgress');
    Route::get('/export-dashboard', [WatercouseExportController::class, 'exportDashboard'])->name('export.dashboard');

    Route::get('/export-plldataset', [WatercouseExportController::class, 'exportPllDataset'])->name('export.plldataset');


    //  financial year
    Route::get('/financial-years/list', [WSTDashboardController::class, 'getFinancialYear']);
    Route::get('/meie/scheme_name/list', [MEIEController::class, 'getWCWSTNames']);
    Route::get('/wc/status/list', [GISController::class, 'getWCNames']);
    // status, canal , search
    Route::get('/wst/filter/list', [WSTDashboardController::class, 'getfilterlist']);

    //report
    // Route::get('/reports/json', [ReportController::class, 'json'])->name('report.json');



    // filters of related wc
    Route::get('/watercourse/filters', [DashboardController::class, 'getWatercourseFilters']);
    Route::get('/wst/filters', [DashboardController::class, 'getWstFilters']);
    Route::get('/pll/filters', [DashboardController::class, 'getPllFilters']);
    Route::get('/nwmc/filters', [DashboardController::class, 'getNwmcFilters']);
    Route::get('/meie/filters', [DashboardController::class, 'getMeieFilters']);


    Route::get('/watercourse/district-fy-summary', [DashboardController::class, 'watercourseDistrictFYSummary']);
    Route::get('/wst/district-summary', [WSTDashboardController::class, 'getDistrictSummary']);
    Route::get('/pll/district-fy-summary', [PLLDashboardController::class, 'pllDistrictFYSummary']);

    Route::get('/dashboard/district-wise', [DashboardController::class, 'dashboardDistrictWiseModal']);

    //  Financial Progress District wise
    Route::get('/watercourse/district-fp-summary', [DashboardController::class, 'watercourseFinancialProgress']);
    Route::get('/wst/district-fp-summary', [DashboardController::class, 'wstFinancialProgress']);
    Route::get('/pll/district-fp-summary', [PLLDashboardController::class, 'pllFinancialProgressDistrictWise']);



    //  GIS ROOF

    Route::get('/gis/{component}/markers', [GISController::class, 'getComponentMarkers']);
    // Route::get('/gis/{component}/{id}', [GISController::class, 'getSpecificComponent']);


    // Route::get('/gis/filters', [GISController::class, 'getGISFilters']);
    Route::get('/gis/roof/{id}', [GISController::class, 'getSpecificComponent']);
    Route::get('/gis/plinth/{id}', [GISController::class, 'getSpecificComponent']);
    Route::get('/gis/lintel/{id}', [GISController::class, 'getSpecificComponent']);

    Route::get('/gis/filters', [GISController::class, 'getFilters']);
});
