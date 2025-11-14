<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentProofUploaded;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $rooms = Room::where('status', 'available')->orderBy('name')->get();
        $selectedRoomId = $request->input('room_id');
        return view('booking.create', compact('rooms', 'selectedRoomId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id'   => ['required', 'exists:rooms,id'],
            'check_in'  => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests'    => ['required', 'integer', 'min:1'],
        ]);

        $room = Room::findOrFail($data['room_id']);

        if ((int)$data['guests'] > (int)$room->capacity) {
            throw ValidationException::withMessages([
                'guests' => "Jumlah tamu melebihi kapasitas kamar ({$room->capacity}).",
            ]);
        }

        $checkIn  = Carbon::parse($data['check_in'])->startOfDay();
        $checkOut = Carbon::parse($data['check_out'])->startOfDay();

        $isOverlap = Transaction::where('room_id', $room->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in', '<', $checkOut)
                  ->where('check_out', '>', $checkIn);
            })
            ->exists();

        if ($isOverlap) {
            throw ValidationException::withMessages([
                'check_in'  => 'Kamar tidak tersedia pada rentang tanggal yang dipilih.',
                'check_out' => 'Kamar tidak tersedia pada rentang tanggal yang dipilih.',
            ]);
        }

        $nights = $checkIn->diffInDays($checkOut);
        if ($nights < 1) {
            throw ValidationException::withMessages([
                'check_out' => 'Minimal menginap 1 malam.',
            ]);
        }

        $totalPrice = $nights * (int)$room->price;

        $trx = Transaction::create([
            'user_id'     => Auth::id(),
            'room_id'     => $room->id,
            'check_in'    => $checkIn->toDateString(),
            'check_out'   => $checkOut->toDateString(),
            'guests'      => (int)$data['guests'],
            'total_price' => $totalPrice,
            'status'      => 'pending',
        ]);

        return redirect()
            ->route('user.booking.payment', $trx)
            ->with('status', "Booking berhasil dibuat (#{$trx->id}). Silakan unggah bukti pembayaran.");
    }

    public function payment(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }
        $transaction->load('room');
        return view('booking.payment', compact('transaction'));
    }

    public function uploadPayment(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'], // maks 5MB
        ]);

        // Simpan file ke storage publik
        $path = $data['proof']->store('payments', 'public');

        $transaction->update([
            'payment_proof_path'  => $path,
            'payment_uploaded_at' => now(),
            // status tetap 'pending' sesuai kebutuhan
        ]);

        // Hapus blok pengiriman email ke admin:
        // $adminEmail = env('ADMIN_EMAIL', config('mail.from.address'));
        // if ($adminEmail) {
        //     Mail::to($adminEmail)->send(new PaymentProofUploaded($transaction));
        // }

        return redirect()
            ->route('user.booking.payment', $transaction)
            ->with('status', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }
}