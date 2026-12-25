<?php

namespace App\Http\Controllers;

use App\Models\Tickets;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tickets = $this->mockTickets($user);
        $transactions = $this->mockTransactions();

        $nextEvents = Tickets::where('status', true)
            ->where('stock', '>', 0)
            ->orderBy('ticket_id')
            ->take(3)
            ->get();

        $paidTransactions = collect($transactions)->where('status', 'Lunas');

        return view('user.dashboard', [
            'user' => $user,
            'tickets' => $tickets,
            'transactions' => $transactions,
            'nextEvents' => $nextEvents,
            'ticketsCount' => count($tickets),
            'activeTicketsCount' => collect($tickets)->where('status', 'Aktif')->count(),
            'transactionsCount' => count($transactions),
            'totalSpent' => 'Rp '.number_format($paidTransactions->sum('total_value'), 0, ',', '.'),
        ]);
    }

    public function showTicket(Request $request, string $ticket): View
    {
        $user = $request->user();
        $selectedTicket = collect($this->mockTickets($user))->firstWhere('ticket_id', $ticket);

        abort_if($selectedTicket === null, 404);

        return view('user.tickets.show', [
            'user' => $user,
            'ticket' => $selectedTicket,
        ]);
    }

    private function mockTickets($user): array
    {
        $holder = trim(($user->firstname ?? '').' '.($user->lastname ?? '')) ?: $user->username;

        return [
            [
                'ticket_id' => 'EVX-2027-0042',
                'title' => 'Neon Night Festival 2027',
                'category' => 'Musik',
                'day' => '20',
                'month' => 'FEB',
                'date' => 'Sabtu, 20 Februari 2027',
                'time' => '19:00 WIB',
                'venue' => 'Gelora Bung Karno',
                'city' => 'Jakarta',
                'address' => 'Jl. Pintu Satu Senayan, Gelora, Jakarta Pusat',
                'ticket_type' => 'Festival / GA',
                'price' => 'Rp 149.000',
                'status' => 'Aktif',
                'holder' => $holder,
                'order_id' => 'TRX-2027-0001',
                'gate' => 'Gate A - Pintu Utara',
                'seat' => 'Festival Area (Standing)',
            ],
            [
                'ticket_id' => 'EVX-2027-0107',
                'title' => 'Soundwave Music Fest',
                'category' => 'Festival',
                'day' => '06',
                'month' => 'MAR',
                'date' => 'Sabtu, 6 Maret 2027',
                'time' => '15:00 WIB',
                'venue' => 'Lapangan Gasibu',
                'city' => 'Bandung',
                'address' => 'Jl. Diponegoro, Citarum, Bandung',
                'ticket_type' => 'Regular',
                'price' => 'Rp 199.000',
                'status' => 'Aktif',
                'holder' => $holder,
                'order_id' => 'TRX-2027-0002',
                'gate' => 'Gate B - Registrasi',
                'seat' => 'Regular Area',
            ],
            [
                'ticket_id' => 'EVX-2027-0215',
                'title' => 'Startup & Creative Summit',
                'category' => 'Seminar',
                'day' => '28',
                'month' => 'MAR',
                'date' => 'Minggu, 28 Maret 2027',
                'time' => '09:00 WIB',
                'venue' => 'ICE BSD',
                'city' => 'Tangerang',
                'address' => 'Jl. BSD Raya Utama, Pagedangan, Tangerang',
                'ticket_type' => 'Reguler',
                'price' => 'Rp 99.000',
                'status' => 'Terpakai',
                'holder' => $holder,
                'order_id' => 'TRX-2027-0003',
                'gate' => 'Main Hall - Lobby',
                'seat' => 'Row C / No. 12',
            ],
        ];
    }

    private function mockTransactions(): array
    {
        return [
            [
                'order_id' => 'TRX-2027-0001',
                'title' => 'Neon Night Festival 2027',
                'detail' => '2 tiket - Festival / GA',
                'method' => 'BCA Virtual Account',
                'status' => 'Lunas',
                'total' => 'Rp 298.000',
                'total_value' => 298000,
                'date' => '12 Jan 2027',
            ],
            [
                'order_id' => 'TRX-2027-0002',
                'title' => 'Soundwave Music Fest',
                'detail' => '1 tiket - Regular',
                'method' => 'QRIS',
                'status' => 'Lunas',
                'total' => 'Rp 199.000',
                'total_value' => 199000,
                'date' => '18 Jan 2027',
            ],
            [
                'order_id' => 'TRX-2027-0003',
                'title' => 'Startup & Creative Summit',
                'detail' => '1 tiket - Reguler',
                'method' => 'GoPay',
                'status' => 'Menunggu',
                'total' => 'Rp 99.000',
                'total_value' => 99000,
                'date' => '22 Jan 2027',
            ],
        ];
    }
}
