<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\Api\ApiTicketController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Member routes
Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/member/support', [SupportController::class, 'index'])->name('member.support');
    Route::get('/member/dashboard', [TicketController::class, 'index'])->name('member.dashboard');
    Route::get('/support/create', [SupportController::class, 'create'])->name('support.create');
    Route::post('/support/create', [SupportController::class, 'store'])->name('support.store');
    Route::get('/api/member/tickets/list', [ApiTicketController::class, 'getTicketsList'])
            ->name('api.member.tickets.list');

});

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/ticket', [TicketController::class, 'index'])->name('admin.ticket');
    Route::get('/admin/tickets/list', [TicketController::class, 'getAllTickets'])
    ->name('admin.tickets.list');
  
    Route::get('/admin/tickets/{id}', [TicketController::class, 'show'])
    ->name('admin.tickets.show');
});