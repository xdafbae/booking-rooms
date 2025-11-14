<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\FacilityController;
use Illuminate\Support\Facades\Route;
use App\Models\Room;
use Illuminate\Http\Request;
// Tambahkan impor yang benar:
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BookingController;
// Tambahkan impor controller transaksi admin:
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\AdminReportController;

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
    return view('landing');
});

// Rute publik daftar & detail kamar
Route::get('/rooms', function (Request $request) {
    $perPage = (int)$request->input('per_page', 12) ?: 12;

    // Ambil daftar tipe unik untuk dropdown filter
    $types = Room::query()->select('type')->distinct()->pluck('type')->filter()->values();

    $query = Room::query()
        ->with('photos')
        ->where('status', 'available');

    // Filter: tanggal (placeholder, belum ada booking, tetap filter status available)
    $checkIn = $request->input('check_in');
    $checkOut = $request->input('check_out');
    // Jika nanti ada tabel booking, logika ketersediaan berdasar rentang tanggal ditambahkan di sini.

    // Filter: tipe kamar
    $type = trim((string)$request->input('type'));
    if ($type !== '') {
        $query->where('type', $type);
    }

    // Filter: harga min/max
    $priceMin = $request->filled('price_min') ? (int)$request->input('price_min') : null;
    $priceMax = $request->filled('price_max') ? (int)$request->input('price_max') : null;
    if ($priceMin !== null) {
        $query->where('price', '>=', $priceMin);
    }
    if ($priceMax !== null) {
        $query->where('price', '<=', $priceMax);
    }

    $rooms = $query->orderByDesc('created_at')
        ->paginate($perPage)
        ->withQueryString();

    $filters = [
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'type' => $type,
        'price_min' => $priceMin,
        'price_max' => $priceMax,
        'per_page' => $perPage,
    ];

    return view('rooms.index', compact('rooms', 'filters', 'types'));
})->name('rooms.index');

Route::get('/rooms/{room}', function (Room $room) {
    $room->load('photos');
    return view('rooms.show', compact('room'));
})->name('rooms.show');

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [AdminDashboardController::class,  'index'])->name('dashboard');

    // Rooms CRUD
    Route::resource('rooms', RoomController::class)->names('rooms');

    // Facilities CRUD
    Route::resource('facilities', FacilityController::class)->names('facilities');

    // Users management
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggleActive');

    // Tambah: Verifikasi Transaksi Booking
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::patch('transactions/{transaction}/confirm', [TransactionController::class, 'confirm'])->name('transactions.confirm');
    Route::patch('transactions/{transaction}/reject', [TransactionController::class, 'reject'])->name('transactions.reject');
    // Laporan (Admin)
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/excel', [AdminReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('reports/export/pdf', [AdminReportController::class, 'exportPdf'])->name('reports.export.pdf');
});

Route::middleware(['auth', 'isUser'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Booking form & simpan transaksi
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

    // Pembayaran: upload bukti transfer
    Route::get('/booking/{transaction}/payment', [BookingController::class, 'payment'])
        ->name('booking.payment');
    Route::post('/booking/{transaction}/payment', [BookingController::class, 'uploadPayment'])
        ->name('booking.uploadPayment');
});

// Override dashboard Breeze: redirect berdasarkan role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login');
    }
    return $user->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
