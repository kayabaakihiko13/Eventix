<?php

namespace App\Http\Controllers;

use App\Enums\TicketType;
use App\Enums\TransactionStatus;
use App\Models\Tickets;
use App\Models\Transactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function catalog()
    {
        $tickets = Tickets::where('status', true)
            ->orderBy('ticket_id')
            ->get();

        return view('user.tickets.index', compact('tickets'));
    }

    public function index(Request $request)
    {
        $ticketId = $request->integer('ticket_id');

        $transactions = $request->user()
            ->transactions()
            ->with('ticket')
            ->when($ticketId > 0, fn ($query) => $query->where('ticket_id', $ticketId))
            ->orderByDesc('transaction_id')
            ->get();

        return view('user.transactions.index', [
            'transactions' => $transactions,
            'ticketId' => $ticketId > 0 ? $ticketId : null,
        ]);
    }

    public function create(Tickets $ticket)
    {
        abort_unless($ticket->status, 404);

        return view('user.transactions.create', compact('ticket'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => ['required', 'integer', 'exists:tickets,ticket_id'],
            'jumlah_tiket' => ['required', 'integer', 'min:1'],
            'asal_universitas' => ['nullable', 'string', 'max:255'],
            'nomor_mahasiswa' => ['nullable', 'string', 'max:50'],
        ]);

        $transaction = DB::transaction(function () use ($validated, $request) {
            $ticket = Tickets::whereKey($validated['ticket_id'])->lockForUpdate()->firstOrFail();

            abort_unless($ticket->status, 422, 'Tiket sedang tidak aktif.');
            abort_if($ticket->stock < $validated['jumlah_tiket'], 422, 'Stok tiket tidak mencukupi.');

            $isStudent = $ticket->jenis === TicketType::Student;

            if ($isStudent) {
                abort_if(
                    empty($validated['asal_universitas']) || empty($validated['nomor_mahasiswa']),
                    422,
                    'Asal universitas dan nomor mahasiswa wajib diisi untuk tiket Student.'
                );
            }

            $hargaSatuan = $ticket->harga;
            $subtotal = $hargaSatuan * $validated['jumlah_tiket'];

            do {
                $kodeBooking = 'TRX-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
            } while (Transactions::where('kode_booking', $kodeBooking)->exists());

            return Transactions::create([
                'user_id' => $request->user()->user_id,
                'ticket_id' => $ticket->ticket_id,
                'promo_id' => null,
                'kode_booking' => $kodeBooking,
                'tanggal_pemesanan' => now()->toDateString(),
                'jumlah_tiket' => $validated['jumlah_tiket'],
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
                'diskon' => 0,
                'total_bayar' => $subtotal,
                'asal_universitas' => $isStudent ? $validated['asal_universitas'] : null,
                'nomor_mahasiswa' => $isStudent ? $validated['nomor_mahasiswa'] : null,
                'status' => TransactionStatus::Pending,
            ]);
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi dibuat. Silakan unggah bukti pembayaran.');
    }

    public function show(Request $request, Transactions $transaction)
    {
        abort_if((int) $transaction->user_id !== (int) $request->user()->user_id, 403);

        $transaction->load('ticket');

        return view('user.transactions.show', compact('transaction'));
    }

    public function uploadProof(Request $request, Transactions $transaction)
    {
        abort_if((int) $transaction->user_id !== (int) $request->user()->user_id, 403);
        abort_if($transaction->status !== TransactionStatus::Pending, 422, 'Transaksi tidak bisa diubah.');

        $request->validate([
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti', 'local');

        if ($transaction->bukti_pembayaran) {
            Storage::disk('local')->delete($transaction->bukti_pembayaran);
        }

        $transaction->update(['bukti_pembayaran' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah, menunggu verifikasi admin.');
    }
}
