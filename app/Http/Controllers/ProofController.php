<?php

namespace App\Http\Controllers;

use App\Models\Transactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProofController extends Controller
{
    public function show(Request $request, Transactions $transaction)
    {
        $this->authorizeAccess($request, $transaction);

        abort_unless(
            $transaction->bukti_pembayaran && Storage::disk('local')->exists($transaction->bukti_pembayaran),
            404
        );

        $transaction->load('ticket');

        $isCrew = auth('crew')->check();

        return view('transactions.proof', [
            'transaction' => $transaction,
            'isCrew' => $isCrew,
            'backUrl' => $isCrew
                ? route('crew.dashboard')
                : route('transactions.show', $transaction),
            'backLabel' => $isCrew
                ? 'Kembali ke Verifikasi Transaksi'
                : 'Kembali ke Detail Transaksi',
            'isPdf' => strtolower(pathinfo($transaction->bukti_pembayaran, PATHINFO_EXTENSION)) === 'pdf',
        ]);
    }

    public function file(Request $request, Transactions $transaction)
    {
        $this->authorizeAccess($request, $transaction);

        $path = $transaction->bukti_pembayaran;
        $disk = Storage::disk('local');

        abort_unless($path && $disk->exists($path), 404);

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $extension = in_array($extension, ['jpg', 'jpeg', 'png', 'pdf'], true) ? $extension : 'bin';

        return $disk->response($path, 'bukti-pembayaran.'.$extension, [
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    private function authorizeAccess(Request $request, Transactions $transaction): void
    {
        if (auth('crew')->check()) {
            return;
        }

        $webUser = auth('web')->user();

        abort_unless(
            $webUser && (int) $transaction->user_id === (int) $webUser->user_id,
            403
        );
    }
}
