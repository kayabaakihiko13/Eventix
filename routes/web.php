<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrewAuthController;
use App\Http\Controllers\CrewController;
use App\Http\Controllers\CrewTransactionController;
use App\Http\Controllers\ProofController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth('web')->check()) {
        $user = auth('web')->user();

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard');
    }

    if (auth('crew')->check()) {
        return redirect()->route('crew.dashboard');
    }

    return view('index');
})->name('home');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman bukti pembayaran privat (pemilik transaksi & crew)
Route::get('/transactions/{transaction}/proof', [ProofController::class, 'show'])->name('transactions.proof.show');
Route::get('/transactions/{transaction}/proof/file', [ProofController::class, 'file'])->name('transactions.proof.file');

Route::middleware('guest:web')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.store');

    // middleware for user
    Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserAuthController::class, 'login'])->name('login.store');

    Route::get('/register', [UserAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserAuthController::class, 'register'])->name('register.store');

});

// Login crew (verifikasi pembayaran)
Route::get('/crew/login', [CrewAuthController::class, 'showLogin'])->name('crew.login');
Route::post('/crew/login', [CrewAuthController::class, 'login'])->name('crew.login.store');

Route::middleware('crew')->prefix('crew')->name('crew.')->group(function () {
    Route::get('/dashboard', [CrewTransactionController::class, 'index'])->name('dashboard');
    Route::patch('/transactions/{transaction}', [CrewTransactionController::class, 'update'])->name('transactions.update');
});

Route::middleware('auth:web')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        $redirect = $request->user()->isAdmin() ? 'admin.dashboard' : 'dashboard';

        return redirect()->route($redirect)->with('status', 'Email berhasil diverifikasi.');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Link verifikasi sudah dikirim ulang.');
    })->middleware('throttle:6,1')->name('verification.send');
});

Route::middleware(['auth:web', 'user', 'verified'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/tickets/{ticket}', [UserController::class, 'showTicket'])->name('user.tickets.show');

    // Katalog & detail tiket
    Route::get('/tickets', [TransactionController::class, 'catalog'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [TransactionController::class, 'create'])->name('tickets.show');

    // Transaksi (order) user
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    // Unggah / ganti bukti pembayaran (sub-resource transaksi)
    Route::put('/transactions/{transaction}/proof', [TransactionController::class, 'uploadProof'])->name('transactions.proof.update');
});

Route::middleware(['auth:web', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // CRUD crew
    Route::get('/crews', [CrewController::class, 'index'])->name('crews.index');
    Route::post('/crews', [CrewController::class, 'store'])->name('crews.store');
    Route::put('/crews/{crew_id}', [CrewController::class, 'update'])->name('crews.update');
    Route::delete('/crews/{crew_id}', [CrewController::class, 'destroy'])->name('crews.destroy');

    // CRUD tiket (jenis, harga, stock, status)
    Route::resource('tickets', TicketController::class)->except(['show']);
});
