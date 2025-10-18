<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Admin;
use App\Http\Middleware\HasCompanyContext; 
use App\Livewire\Admin\Departments\Index;
use App\Livewire\Admin\Departments\Create;
use App\Livewire\Admin\Departments\Edit;


Route::get('/', function ()  {
    return view('welcome');
 })->name('home');

//  Route::get('/', function ()  {
//     return view('welcome');
//  })->name('home');



Route::middleware(['auth', 'verified'])->group( function (){

        Route::get('/dashboard', Admin\Dashboard::class)->name('dashboard');

 Route::prefix('companies')->name('companies.')->group(function () {
        Route::get('/', Admin\Companies\Index::class)->name('index');
        Route::get('/create', Admin\Companies\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Companies\Edit::class)->name('edit');

    });

// Route::middleware(['company.context'])->group(function () {    

     Route::prefix('designations')->name('designations.')->group(function () {
        Route::get('/', Admin\Designations\Index::class)->name('index');
        Route::get('/create', Admin\Designations\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Designations\Edit::class)->name('edit');

    });


      Route::prefix('departments')->name('departments.')->group(function () {
        Route::get('/', Admin\Departments\Index::class)->name('index');
        Route::get('/create', Admin\Departments\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Departments\Edit::class)->name('edit');

    });

     Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', Admin\Payments\Index::class)->name('index');
        Route::get('/create', Admin\Payments\Show::class)->name('show');
    });
     Route::prefix('contracts')->name('contracts.')->group(function () {
        Route::get('/', Admin\Contracts\Index::class)->name('index');
        Route::get('/create', Admin\Contracts\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Contracts\Edit::class)->name('edit');

    });

     Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', Admin\Payroll\Index::class)->name('index');
        Route::get('/create', Admin\Payroll\Show::class)->name('show');
    });

       
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/', Admin\Employees\Index::class)->name('index');
        Route::get('/create', Admin\Employees\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Employees\Edit::class)->name('edit');
    });

    Route::prefix('departments')->name('departments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\DepartmentController::class, 'create'])->name('create');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\DepartmentController::class, 'edit'])->name('edit');
    });

    Route::prefix('designations')->name('designations.')->group(function () {
        Route::get('/', Admin\Designations\Index::class)->name('index');
        Route::get('/create', Admin\Designations\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Designations\Edit::class)->name('edit');
    });

    Route::prefix('contracts')->name('contracts.')->group(function () {
        Route::get('/', Admin\Contracts\Index::class)->name('index');
        Route::get('/create', Admin\Contracts\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Contracts\Edit::class)->name('edit');
    });

    Route::prefix('payrolls')->name('payrolls.')->group(function () {
        Route::get('/', Admin\Payroll\Index::class)->name('index');
        Route::get('{id}/show', Admin\Payroll\Show::class)->name('Show');
        
    });

    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', Admin\Payments\Index::class)->name('index');
        Route::get('{id}/show', Admin\Payments\Show::class)->name('Show');
        
    });

    });
   


// }
// );



Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

require __DIR__.'/auth.php';
