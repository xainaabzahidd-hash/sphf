<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Demo1Controller;
use App\Http\Controllers\Demo2Controller;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\PLLDashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SamplingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WSTDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', function () {
    return redirect('/login');
});

// Only authenticated users can access anything inside this group
// Route::middleware(['auth'])->group(function () {
//     Route::get('/home', function () {
//         // Use your Metronic Demo3 layout here
//         return view('pages.demo3.index');
//     })->name('home');
// });
// Demo 1 routes
Route::get('/demo1', function () {
    return view('pages.demo1.index');
});

// Demo 2 routes
Route::get('/demo2', function () {
    return view('pages.demo2.index');
});

// Demo 3 routes
Route::get('/demo3', function () {
    return view('pages.demo3.index');
});

// Demo 4 routes
Route::get('/demo4', function () {
    return view('pages.demo4.index');
});

// Demo 5 routes
Route::get('/demo5', function () {
    return view('pages.demo5.index');
});

// Demo 6 routes
Route::get('/demo6', function () {
    return view('pages.demo6.index');
});

// Demo 7 routes
Route::get('/demo7', function () {
    return view('pages.demo7.index');
});

// Demo 8 routes
Route::get('/demo8', function () {
    return view('pages.demo8.index');
});

// Demo 9 routes
Route::get('/demo9', function () {
    return view('pages.demo9.index');
})->name('demo9.index');

Route::get('/demo9/profile', function () {
    return view('pages.demo9.profile');
})->name('demo9.profile');

// Demo 10 routes
Route::get('/demo10', function () {
    return view('pages.demo10.index');
});



Route::middleware(['auth'])->group(function () {
    //dasboard Routes
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::group(['middleware' => ['can:dashboard']], function () {
            Route::get('/', function () {
                return view('pages.dashboard.dashboard');
            })->name('index');
        });

        Route::group(['middleware' => ['can:financial progress']], function () {
            Route::get('/financial-progress', function () {
                return view('pages.dashboard.financial');
            })->name('financial');
        });
    });

    //gis dashboard Routes
    Route::prefix('gis-dashboard')->name('gis.')->group(function () {

        Route::group(['middleware' => ['can:wc gis dashboard']], function () {
            Route::get('/', function () {
                return view('pages.gis-dashboard.gis-dashboard');
            })->name('index');

            Route::get('/watercourses', function () {
                return view('pages.gis-dashboard.watercourses');
            })->name('watercourses');
        });

        Route::group(['middleware' => ['can:wst gis dashboard']], function () {
            Route::get('/water-storage-tank', function () {
                return view('pages.gis-dashboard.water-storage-tank');
            })->name('waterStorageTank');
        });
    });


    //watercourses Routes
    Route::prefix('watercourses')->name('watercourses.')->group(function () {

        Route::group(['middleware' => ['can:watercourse']], function () {
            Route::get('/', function () {
                return view('pages.watercourses.watercourses');
            })->name('index');

            Route::group(['middleware' => ['can:watercourse stuckups']], function () {
                Route::get('/stuck-ups', function () {
                    return view('pages.watercourses.stuck-ups');
                })->name('stuckUps');
            });

            Route::group(['middleware' => ['can:watercourse dataset']], function () {
                Route::get('/dataset', function () {
                    return view('pages.watercourses.dataset');
                })->name('dataset');
            });
        });
    });



    //wst Routes
    Route::prefix('wst')->name('wst.')->group(function () {
        Route::group(['middleware' => ['can:wst']], function () {
            Route::get('/', function () {
                return view('pages.wst.wst');
            })->name('index');
        });

        Route::get('/dataset', function () {
            Route::group(['middleware' => ['can:wst dataset']], function () {
                return view('pages.wst.dataset');
            })->name('dataset');
        });
    });


    //pll Routes
    // PLL routes
    Route::middleware(['can:pll'])->group(function () {
        Route::get('/pll', function () {
            return view('pages.pll.pll');
        })->name('pll.index');
    });

    // PLL dataset route (separate permission)
    Route::middleware(['can:pll dataset'])->group(function () {
        Route::get('/pll/dataset', function () {
            return view('pages.pll.dataset');
        })->name('pll.dataset');
    });




    Route::prefix('meie')->name('meie.')->group(function () {
        Route::group(['middleware' => ['can:meie']], function () {
            Route::get('/', function () {
                return view('pages.meie.meie'); // main MEIE page
            })->name('index');

            Route::get('/dataset', function () {
                return view('pages.meie.dataset'); // page with your DataTable
            })->middleware('can:meie dataset')->name('dataset');
        });
    });



    //nwmc Routes
    Route::group(['middleware' => ['auth', 'can:nwmc']], function () {
        Route::get('/nwmc', function () {
            return view('pages.nwmc.nwmc');
        })->name('nwmc.index');
    });






    // admin forms

    // Route::get('/zone', function () {
    //     return view('admin-forms.zone');
    // })->name('zone.index');


    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::get('/get-division/{zone_id}', [UserController::class, 'getDivision']);
    Route::get('/get-districts/{division_id}', [UserController::class, 'getDistricts']);
    Route::get('/get-tehsils/{district_id}', [UserController::class, 'getTehsils']);

    // Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');
    Route::post('/roles/assign-permissions', [RoleController::class, 'assignPermission'])->name('roles.assign');
    Route::get('/roles/{id}/permissions', [RoleController::class, 'getRolePermissions']);

    Route::prefix('admin-form')->group(function () {

        Route::get('/zone', function () {
            return view('admin-forms.zone');
        })->name('zone.index');

        Route::get('/division', function () {
            return view('admin-forms.division');
        })->name('division.index');

        Route::get('/district', function () {
            return view('admin-forms.district');
        })->name('district.index');

        Route::get('/tehsil', function () {
            return view('admin-forms.tehsil');
        })->name('tehsil.index');

        Route::get('/lining-type', function () {
            return view('admin-forms.lining-type');
        })->name('lining-type.index');

        Route::get('/irrigation-source', function () {
            return view('admin-forms.irrigation-source');
        })->name('irrigation-source.index');

        Route::get('/watercourse', function () {
            return view('admin-forms.watercourse');
        })->name('watercourse.index');

        Route::get('/wst', function () {
            return view('admin-forms.wst');
        })->name('admin.wst.index');

        Route::get('/pll', function () {
            return view('admin-forms.pll');
        })->name('admin.pll.index');

        Route::get('/import', function () {
            return view('admin-forms.importFile');
        })->name('admin.import.index');
    });

     Route::get('/RBMF', function () {
            return view('pages.rbmf');
        })->name('RBMF.index');

        Route::get('/GRM', function () {
            return view('pages.grm');
        })->name('GRM.index');
         Route::get('/progress-dashboard', function () {
            return view('pages.progress-dashboard');
        })->name('progress-dashboard.index');

         Route::get('/meie-dashboard', [ReportController::class, 'meieIndex'])->name('meie-dashboard.index');


    // reports route
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::get('/reports/view/{report}', [ReportController::class, 'view'])->name('reports.view');
    Route::get('/reports/download/{report}', [ReportController::class, 'download'])->name('reports.download');
    Route::get('/admin/reports', [ReportController::class, 'adminIndex'])->name('AdminReports.index');
    Route::post('/admin/reports/store', [ReportController::class, 'store'])->name('reports.add');
    Route::get('/admin/reports/edit/{report}', [ReportController::class, 'edit'])->name('reports.edit');
    Route::post('/admin/reports/update/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('/admin/reports/delete/{report}', [ReportController::class, 'destroy'])->name('reports.delete');

//sampling tool route
    Route::get('/sampling', [SamplingController::class, 'index'])->name('sampling.index');
});

//import data routes below
// Route::get('/imports/watercourses', [ImportController::class, 'index'])->name('imports.index');
// Route::post('/imports/watercourses', [ImportController::class, 'upload'])->name('imports.upload');


// Route::get('/imports/watercourses', [ImportController::class, 'index'])->name('imports.index');
// Route::post('/imports/watercourses', [ImportController::class, 'upload'])->name('imports.upload');


Route::middleware(['auth'])->group(function () {
    Route::get('/watercourses/dataset', [DashboardController::class, 'wcDataSet'])->name('watercourses.dataset');
    Route::middleware(['auth'])->group(function () {
        Route::get('/wst/dataset', [DashboardController::class, 'wstDataSet'])->name('wst.dataset');

        // wst dashboard financial progress
        Route::get('/wst', [WSTDashboardController::class, 'wstFinancialProgress'])->name('wst.index');

        Route::get('/pll', [PLLDashboardController::class, 'pllFinancialProgress'])->name('pll.index');
    });

    //  export csv
    Route::get('/export-sample-csv', [ExportController::class, 'downloadSample'])->name('export.sample');

    Route::get('/reports', [ReportController::class, 'index'])->name('report.index');
    Route::get('/reports/view/{file}', [ReportController::class, 'view'])->name('reports.view');
    Route::get('/reports/download/{file}', [ReportController::class, 'download'])->name('reports.download');

    Route::post('/edit-profile/{user}', [UserController::class, 'EditProfile'])->name('edit.profile');
});

