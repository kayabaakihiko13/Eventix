<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Models\Tickets;
use App\Models\Transactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CrewTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transactions::with(['user', 'ticket'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('transaction_id')
            ->get();

        $pendingCount = $transactions
            ->filter(fn ($transaction) => $transaction->status === TransactionStatus::Pending)
            ->count();
        $paidCount = $transactions
            ->filter(fn ($transaction) => $transaction->status === TransactionStatus::Paid)
            ->count();
        $cancelledCount = $transactions
            ->filter(fn ($transaction) => $transaction->status === TransactionStatus::Cancelled)
            ->count();

        return view('crew.dashboard', compact(
            'transactions',
            'pendingCount',
            'paidCount',
            'cancelledCount'
        ));
    }

    public function update(Request $request, Transactions $transaction)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    TransactionStatus::Paid->value,
                    TransactionStatus::Cancelled->value,
                ]),
            ],
        ]);

        abort_if($transaction->status !== TransactionStatus::Pending, 422, 'Status transaksi tidak valid.');

        if ($validated['status'] === TransactionStatus::Cancelled->value) {
            $transaction->update(['status' => TransactionStatus::Cancelled]);

            return back()->with('success', 'Transaksi ditolak.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction = Transactions::whereKey($transaction->transaction_id)->lockForUpdate()->firstOrFail();
            $ticket = Tickets::whereKey($transaction->ticket_id)->lockForUpdate()->firstOrFail();

            abort_if($ticket->stock < $transaction->jumlah_tiket, 422, 'Stok tiket tidak mencukupi.');

            $ticket->decrement('stock', $transaction->jumlah_tiket);
            $transaction->update(['status' => TransactionStatus::Paid]);
        });

        return back()->with('success', 'Pembayaran diverifikasi, tiket aktif.');
    }
}
