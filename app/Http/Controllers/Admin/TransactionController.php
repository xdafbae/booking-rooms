<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $query = Transaction::query()->with(['user', 'room'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('admin.transactions.index', compact('transactions', 'status'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'room']);

        return view('admin.transactions.show', compact('transaction'));
    }

    public function confirm(Transaction $transaction)
    {
        if ($transaction->status === 'confirmed') {
            return back()->with('status', "Transaksi #{$transaction->id} sudah dikonfirmasi.");
        }

        $transaction->update([
            'status' => 'confirmed',
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('status', "Transaksi #{$transaction->id} dikonfirmasi.");
    }

    public function reject(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($transaction->status === 'rejected') {
            return back()->with('status', "Transaksi #{$transaction->id} sudah ditolak.");
        }

        $transaction->update([
            'status' => 'rejected',
            'verified_at' => now(),
            'rejection_reason' => $data['reason'] ?? null,
        ]);

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('status', "Transaksi #{$transaction->id} ditolak.");
    }
}